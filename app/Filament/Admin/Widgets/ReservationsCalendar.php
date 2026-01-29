<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Resources\Reservations\Schemas\ReservationForm;
use App\Models\Reservation;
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

class ReservationsCalendar extends CalendarWidget
{
    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected CalendarViewType $calendarView = CalendarViewType::TimeGridWeek;

    protected bool $dateClickEnabled = false;

    protected bool $dateSelectEnabled = true;

    protected bool $eventClickEnabled = true;

    protected bool $eventDragEnabled = true;

    protected bool $eventResizeEnabled = true;

    protected ?string $defaultEventClickAction = 'view';

    protected function getEvents(FetchInfo $info): Collection|array|Builder
    {
        return Reservation::query()
            ->where('start', '>=', $info->start)
            ->where('end', '<=', $info->end)
            ->with(['user', 'resource', 'service']);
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

        if ($newStart && $newEnd) {
            $event->update([
                'start' => $newStart->format('Y-m-d H:i:s'),
                'end' => $newEnd->format('Y-m-d H:i:s'),
            ]);

            $this->refreshRecords();

            return true;
        }

        return false;
    }

    public function onEventResize(EventResizeInfo $info, Model $event): bool
    {
        if (! $event instanceof Reservation) {
            return false;
        }

        $newStart = $info->event->getStart();
        $newEnd = $info->event->getEnd();

        if ($newStart && $newEnd) {
            $event->update([
                'start' => $newStart->format('Y-m-d H:i:s'),
                'end' => $newEnd->format('Y-m-d H:i:s'),
            ]);

            $this->refreshRecords();

            return true;
        }

        return false;
    }
}
