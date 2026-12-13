<?php

namespace App\Services;

use App\Entities\Event;
use App\Entities\User;
use App\Models\EventModel;
use App\Models\GiftModel;
use App\Models\GuestModel;
use App\Models\UserModel;

/**
 * Mengumpulkan angka untuk dashboard dan laporan (hanya membaca, tidak mengubah data).
 */
class ReportService
{
    private UserModel $users;
    private EventModel $events;
    private GuestModel $guests;
    private GiftModel $gifts;

    public function __construct(
        ?UserModel $users = null,
        ?EventModel $events = null,
        ?GuestModel $guests = null,
        ?GiftModel $gifts = null
    ) {
        $this->users  = $users ?? new UserModel();
        $this->events = $events ?? new EventModel();
        $this->guests = $guests ?? new GuestModel();
        $this->gifts  = $gifts ?? new GiftModel();
    }

    /**
     * Statistik seluruh platform untuk dashboard Super Admin.
     *
     * @return array{total_users: int, total_events: int, latest_users: list<User>, latest_events: list<Event>}
     */
    public function platformOverview(): array
    {
        return [
            'total_users'   => $this->users->countByRole(User::ROLE_EVENT_ADMIN),
            'total_events'  => $this->events->countAllEvents(),
            'latest_users'  => $this->users->latest(5),
            'latest_events' => $this->events->latest(5),
        ];
    }

    /**
     * Ringkasan semua acara milik satu user untuk dashboard Event Admin.
     *
     * @return array{total_events: int, total_guest_records: int, total_visitors: int, total_money: float, total_items: int}
     */
    public function overviewFor(int $userId): array
    {
        $totals = [
            'total_events'        => 0,
            'total_guest_records' => 0,
            'total_visitors'      => 0,
            'total_money'         => 0.0,
            'total_items'         => 0,
        ];

        foreach ($this->events->findAllByUser($userId) as $event) {
            $eventId = (int) $event->id;

            $totals['total_events']++;
            $totals['total_guest_records'] += $this->guests->countByEvent($eventId);
            $totals['total_visitors']      += $this->guests->sumPeopleByEvent($eventId);
            $totals['total_money']         += $this->gifts->sumMoneyByEvent($eventId);
            $totals['total_items']         += $this->gifts->countNonMoneyByEvent($eventId);
        }

        return $totals;
    }

    /**
     * Semua data dashboard Event Admin: angka ringkasan, tamu terbaru, dan data grafik.
     *
     * @return array<string, mixed>
     */
    public function dashboardFor(int $userId): array
    {
        return [
            'totals'        => $this->overviewFor($userId),
            'latest_guests' => $this->guests->latestByUser($userId, 5),
            'arrivals'      => $this->guests->arrivalsByDayByUser($userId, 14),
        ];
    }

    /**
     * Laporan satu acara. Null jika acara bukan milik user.
     *
     * @return array<string, mixed>|null
     */
    public function eventReport(int $eventId, int $userId): ?array
    {
        $event = $this->events->findOwned($eventId, $userId);

        if ($event === null) {
            return null;
        }

        return [
            'event'               => $event,
            'total_guest_records' => $this->guests->countByEvent($eventId),
            'total_visitors'      => $this->guests->sumPeopleByEvent($eventId),
            'total_money'         => $this->gifts->sumMoneyByEvent($eventId),
            'total_non_money'     => $this->gifts->countNonMoneyByEvent($eventId),
            'summary_by_type'     => $this->gifts->summaryByEvent($eventId),
            'guests'              => $this->guests->findByEvent($eventId),
            'items'               => $this->gifts->findByEvent($eventId, 'item'),
            'gifts'               => $this->gifts->findByEvent($eventId),
            'latest_guests'       => $this->guests->latestByEvent($eventId, 5),
        ];
    }
}
