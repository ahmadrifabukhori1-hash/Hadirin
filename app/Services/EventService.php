<?php

namespace App\Services;

use App\Entities\Event;
use App\Models\EventModel;

/**
 * Business logic untuk acara milik Event Admin.
 * Setiap method menerima $userId dari session; kepemilikan SELALU dicek di sini dan di query.
 */
class EventService
{
    private EventModel $events;

    public function __construct(?EventModel $events = null)
    {
        $this->events = $events ?? new EventModel();
    }

    /**
     * @return list<Event>
     */
    public function listFor(int $userId): array
    {
        return $this->events->findAllByUser($userId);
    }

    /**
     * Ambil acara hanya jika milik user; selain itu null (sama seperti tidak ada).
     */
    public function getOwned(int $eventId, int $userId): ?Event
    {
        return $this->events->findOwned($eventId, $userId);
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors?: array<string, string>, event?: Event}
     */
    public function create(int $userId, array $input): array
    {
        $data            = $this->pickFields($input);
        $data['status']  = $data['status'] !== '' ? $data['status'] : Event::STATUS_DRAFT;
        $data['user_id'] = $userId; // dari session, bukan dari form

        if ($this->events->insert($data) === false) {
            return ['success' => false, 'errors' => $this->events->errors()];
        }

        return [
            'success' => true,
            'event'   => $this->events->findOwned((int) $this->events->getInsertID(), $userId),
        ];
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors?: array<string, string>}
     */
    public function update(int $eventId, int $userId, array $input): array
    {
        $event = $this->events->findOwned($eventId, $userId);

        if ($event === null) {
            return $this->notFound();
        }

        $data = $this->pickFields($input);

        if ($data['status'] === '') {
            $data['status'] = $event->status;
        }

        if ($this->events->update($eventId, $data) === false) {
            return ['success' => false, 'errors' => $this->events->errors()];
        }

        return ['success' => true];
    }

    /**
     * @return array{success: bool, errors?: array<string, string>}
     */
    public function archive(int $eventId, int $userId): array
    {
        $event = $this->events->findOwned($eventId, $userId);

        if ($event === null) {
            return $this->notFound();
        }

        $this->events->update($eventId, ['status' => Event::STATUS_ARCHIVED]);

        return ['success' => true];
    }

    /**
     * Hanya kolom yang diizinkan dari form (user_id tidak termasuk).
     * Semua kolom selalu diisi karena Model hanya memvalidasi kolom yang ada di data.
     *
     * @param array<string, mixed> $input
     *
     * @return array<string, string>
     */
    private function pickFields(array $input): array
    {
        return [
            'name'        => trim((string) ($input['name'] ?? '')),
            'event_type'  => trim((string) ($input['event_type'] ?? '')),
            'event_date'  => trim((string) ($input['event_date'] ?? '')),
            'location'    => trim((string) ($input['location'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'status'      => trim((string) ($input['status'] ?? '')),
        ];
    }

    /**
     * @return array{success: false, errors: array<string, string>}
     */
    private function notFound(): array
    {
        return ['success' => false, 'errors' => ['event' => 'Acara tidak ditemukan.']];
    }
}
