<?php

declare(strict_types=1);

namespace App\Filament\Resource\Widgets;

use App\Filament\Resource\Resources\Reservations\Schemas\ReservationForm;
use App\Models\Reservation;
use App\Models\Schedule;
use Guava\Calendar\Enums\CalendarViewType;
use Guava\Calendar\Filament\Actions\CreateAction;
use Guava\Calendar\Filament\Actions\DeleteAction;
use Guava\Calendar\Filament\Actions\EditAction;
use Guava\Calendar\Filament\Actions\ViewAction;
use Guava\Calendar\Filament\CalendarWidget;
use Guava\Calendar\ValueObjects\CalendarEvent;
use Guava\Calendar\ValueObjects\DateSelectInfo;
use Guava\Calendar\ValueObjects\EventClickInfo;
use Guava\Calendar\ValueObjects\EventDropInfo;
use Guava\Calendar\ValueObjects\EventResizeInfo;
use Guava\Calendar\ValueObjects\FetchInfo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ReservationsCalendar extends CalendarWidget
{
    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected CalendarViewType $calendarView = CalendarViewType::TimeGridWeek;

    protected ?string $locale = 'es';

    protected bool $dateClickEnabled = false;

    protected bool $dateSelectEnabled = true;

    protected bool $eventClickEnabled = true;

    protected bool $eventDragEnabled = true;

    protected bool $eventResizeEnabled = true;

    protected ?string $defaultEventClickAction = 'view';

    protected function getEvents(FetchInfo $info): Collection|array|Builder
    {
        $user = Auth::user();
        $resourceId = $user?->resource?->id;

        if (! $resourceId) {
            return [];
        }

        $reservations = Reservation::query()
            ->where('resource_id', $resourceId)
            ->where('start', '>=', $info->start)
            ->where('end', '<=', $info->end)
            ->with(['service', 'user'])
            ->get();

        $schedules = Schedule::query()
            ->where('resource_id', $resourceId)
            ->where('is_available', true)
            ->with(['resource', 'user'])
            ->get();

        $scheduleEvents = $this->convertSchedulesToEvents(
            $schedules,
            Carbon::instance($info->start),
            Carbon::instance($info->end)
        );

        return $reservations->concat($scheduleEvents);
    }

    protected function convertSchedulesToEvents(Collection $schedules, Carbon $start, Carbon $end): Collection
    {
        $events = collect();
        $currentDate = $start->copy()->startOfDay();

        while ($currentDate->lte($end)) {
            $dayOfWeek = $currentDate->dayOfWeek;

            foreach ($schedules as $schedule) {
                if ($schedule->day_of_week === $dayOfWeek && $schedule->is_available) {
                    $eventStart = $currentDate->copy()->setTimeFromTimeString($schedule->start_time->format('H:i'));
                    $eventEnd = $currentDate->copy()->setTimeFromTimeString($schedule->end_time->format('H:i'));

                    $events->push(
                        CalendarEvent::make($schedule)
                            ->title(__('filament.Schedule'))
                            ->start($eventStart)
                            ->end($eventEnd)
                            ->backgroundColor('#60a5fa')
                            ->textColor('#ffffff')
                            ->extendedProps([
                                'type' => 'schedule',
                                'day_of_week' => $schedule->day_of_week,
                                'schedule_id' => $schedule->id,
                                'date' => $currentDate->format('Y-m-d'),
                            ])
                    );
                }
            }

            $currentDate->addDay();
        }

        return $events;
    }

    public function reservationSchema(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return ReservationForm::configure($schema);
    }

    public function createReservationAction(): CreateAction
    {
        $user = Auth::user();
        $resourceId = $user?->resource?->id;

        return $this->createAction(Reservation::class)
            ->label(__('filament.Create Reservation'))
            ->modalHeading(__('filament.Create Reservation'))
            ->fillForm(function (?DateSelectInfo $dateSelect) use ($resourceId): array {
                $formData = [];

                if ($dateSelect) {
                    $formData['start'] = $dateSelect->start->format('Y-m-d H:i:s');
                    $formData['end'] = $dateSelect->end->format('Y-m-d H:i:s');
                }

                if ($resourceId) {
                    $formData['resource_id'] = $resourceId;
                }

                return $formData;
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
