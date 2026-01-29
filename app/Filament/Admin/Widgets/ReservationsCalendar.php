<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Resources\Reservations\Schemas\ReservationForm;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Guava\Calendar\Enums\CalendarViewType;
use Guava\Calendar\Filament\Actions\CreateAction;
use Guava\Calendar\Filament\Actions\DeleteAction;
use Guava\Calendar\Filament\Actions\EditAction;
use Guava\Calendar\Filament\Actions\ViewAction;
use Guava\Calendar\Filament\CalendarWidget;
use Guava\Calendar\ValueObjects\DateSelectInfo;
use Guava\Calendar\ValueObjects\EventClickInfo;
use Guava\Calendar\ValueObjects\EventDropInfo;
use Guava\Calendar\ValueObjects\EventResizeInfo;
use Guava\Calendar\ValueObjects\FetchInfo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ReservationsCalendar extends CalendarWidget implements HasForms
{
    use InteractsWithForms;

    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.admin.widgets.reservations-calendar';

    protected CalendarViewType $calendarView = CalendarViewType::TimeGridWeek;

    protected ?string $locale = 'es';

    protected bool $dateClickEnabled = false;

    protected bool $dateSelectEnabled = true;

    protected bool $eventClickEnabled = true;

    protected bool $eventDragEnabled = true;

    protected bool $eventResizeEnabled = true;

    protected ?string $defaultEventClickAction = 'view';

    public ?int $resourceFilter = null;

    public ?int $serviceFilter = null;

    protected function getForms(): array
    {
        return [
            'filtersForm',
        ];
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Fieldset::make(__('filament.Filters'))
                    ->schema([
                        Select::make('resourceFilter')
                            ->label(__('filament.Resource'))
                            ->options(Resource::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                            ->placeholder(__('filament.All Resources'))
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state) {
                                $this->resourceFilter = $state;
                                $this->refreshRecords();
                            })
                            ->columnSpan(1),
                        Select::make('serviceFilter')
                            ->label(__('filament.Service'))
                            ->options(Service::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                            ->placeholder(__('filament.All Services'))
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state) {
                                $this->serviceFilter = $state;
                                $this->refreshRecords();
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ])
            ->state([
                'resourceFilter' => $this->resourceFilter,
                'serviceFilter' => $this->serviceFilter,
            ]);
    }

    public function mount(): void
    {
        $this->filtersForm->fill([
            'resourceFilter' => $this->resourceFilter,
            'serviceFilter' => $this->serviceFilter,
        ]);
    }

    protected function getEvents(FetchInfo $info): Collection|array|Builder
    {
        $query = Reservation::query()
            ->where('start', '>=', $info->start)
            ->where('end', '<=', $info->end)
            ->with(['user', 'resource', 'service']);

        if ($this->resourceFilter) {
            $query->where('resource_id', $this->resourceFilter);
        }

        if ($this->serviceFilter) {
            $query->where('service_id', $this->serviceFilter);
        }

        return $query;
    }

    public function reservationSchema(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return ReservationForm::configure($schema);
    }

    public function createReservationAction(): CreateAction
    {
        return $this->createAction(Reservation::class)
            ->label(__('filament.Create Reservation'))
            ->modalHeading(__('filament.Create Reservation'))
            ->fillForm(function (?DateSelectInfo $dateSelect): array {
                if ($dateSelect) {
                    return [
                        'start' => $dateSelect->start->format('Y-m-d H:i:s'),
                        'end' => $dateSelect->end->format('Y-m-d H:i:s'),
                    ];
                }

                return [];
            });
    }

    public function viewAction(): ViewAction
    {
        return ViewAction::make('view')
            ->model(Reservation::class);
    }

    public function editAction(): EditAction
    {
        return EditAction::make('edit')
            ->model(Reservation::class);
    }

    public function deleteAction(): DeleteAction
    {
        return DeleteAction::make('delete')
            ->model(Reservation::class);
    }

    protected function getDateSelectContextMenuActions(): array
    {
        return [
            $this->createReservationAction(),
        ];
    }

    protected function getEventClickContextMenuActions(): array
    {
        return [
            $this->viewAction(),
            $this->editAction(),
            $this->deleteAction(),
        ];
    }

    protected function onDateSelect(DateSelectInfo $info): void
    {
        $this->mountAction('createReservation');
    }

    protected function onEventClick(EventClickInfo $info, Model $event, ?string $action = null): void
    {
        if ($action === null) {
            $action = $this->defaultEventClickAction;
        }

        $this->mountAction($action, $event);
    }

    public function onEventDrop(EventDropInfo $info, Model $event): bool
    {
        if (! $event instanceof Reservation) {
            return false;
        }

        $newStart = $info->event->getStart();
        $newEnd = $info->event->getEnd();

        if (! $newStart || ! $newEnd) {
            return false;
        }

        try {
            $availabilityService = app(\App\Services\AvailabilityService::class);
            $resource = $event->resource;

            if ($availabilityService->hasOverlappingReservations($resource, $newStart, $newEnd, $event->id)) {
                \Filament\Notifications\Notification::make()
                    ->title(__('filament.Resource not available'))
                    ->body(__('filament.The resource is already reserved at the selected time'))
                    ->danger()
                    ->send();

                return false;
            }

            if ($availabilityService->hasUserOverlappingReservations($event->user, $newStart, $newEnd, $event->id)) {
                \Filament\Notifications\Notification::make()
                    ->title(__('filament.User not available'))
                    ->body(__('filament.The user already has a reservation at the selected time'))
                    ->danger()
                    ->send();

                return false;
            }

            $event->update([
                'start' => $newStart->format('Y-m-d H:i:s'),
                'end' => $newEnd->format('Y-m-d H:i:s'),
            ]);

            $this->refreshRecords();

            \Filament\Notifications\Notification::make()
                ->title(__('filament.Reservation updated'))
                ->success()
                ->send();

            return true;
        } catch (\Exception $e) {
            \Filament\Notifications\Notification::make()
                ->title(__('filament.Error'))
                ->body($e->getMessage())
                ->danger()
                ->send();

            return false;
        }
    }

    public function onEventResize(EventResizeInfo $info, Model $event): bool
    {
        if (! $event instanceof Reservation) {
            return false;
        }

        $newStart = $info->event->getStart();
        $newEnd = $info->event->getEnd();

        if (! $newStart || ! $newEnd) {
            return false;
        }

        try {
            $availabilityService = app(\App\Services\AvailabilityService::class);
            $resource = $event->resource;

            if ($availabilityService->hasOverlappingReservations($resource, $newStart, $newEnd, $event->id)) {
                \Filament\Notifications\Notification::make()
                    ->title(__('filament.Resource not available'))
                    ->body(__('filament.The resource is already reserved at the selected time'))
                    ->danger()
                    ->send();

                return false;
            }

            if ($availabilityService->hasUserOverlappingReservations($event->user, $newStart, $newEnd, $event->id)) {
                \Filament\Notifications\Notification::make()
                    ->title(__('filament.User not available'))
                    ->body(__('filament.The user already has a reservation at the selected time'))
                    ->danger()
                    ->send();

                return false;
            }

            $event->update([
                'start' => $newStart->format('Y-m-d H:i:s'),
                'end' => $newEnd->format('Y-m-d H:i:s'),
            ]);

            $this->refreshRecords();

            \Filament\Notifications\Notification::make()
                ->title(__('filament.Reservation updated'))
                ->success()
                ->send();

            return true;
        } catch (\Exception $e) {
            \Filament\Notifications\Notification::make()
                ->title(__('filament.Error'))
                ->body($e->getMessage())
                ->danger()
                ->send();

            return false;
        }
    }
}
