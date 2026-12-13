<?php

namespace App\Controllers\EventAdmin;

use App\Controllers\BaseController;
use App\Entities\Event;
use App\Services\EventService;
use App\Services\GuestbookService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class GuestController extends BaseController
{
    private EventService $events;
    private GuestbookService $guestbook;

    public function __construct()
    {
        $this->events    = new EventService();
        $this->guestbook = new GuestbookService();
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    private function ownedEventOrFail(int $eventId): Event
    {
        $event = $this->events->getOwned($eventId, $this->userId());

        if ($event === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $event;
    }

    public function index(int $eventId)
    {
        $event   = $this->ownedEventOrFail($eventId);
        $keyword = trim((string) $this->request->getGet('q'));
        $sort    = trim((string) $this->request->getGet('sort'));
        $village = trim((string) $this->request->getGet('village'));
        $result  = $this->guestbook->paginateGuests($eventId, $this->userId(), $keyword, 50, $sort !== '' ? $sort : 'name', $village !== '' ? $village : null);

        if ($result === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/guests/index', [
            'event'    => $event,
            'guests'   => $result['guests'],
            'pager'    => $result['pager'],
            'villages' => $result['villages'],
            'sort'     => $result['sort'],
            'village'  => $village,
            'keyword'  => $keyword,
        ]);
    }

    public function new(int $eventId)
    {
        return view('event_admin/guests/form', [
            'event'  => $this->ownedEventOrFail($eventId),
            'guest'  => null,
            'action' => site_url('events/' . $eventId . '/guests'),
            'title'  => 'Catat Tamu',
        ]);
    }

    public function create(int $eventId): RedirectResponse
    {
        $this->ownedEventOrFail($eventId);

        $gifts = $this->collectGifts();
        $result = $this->guestbook->addGuest($eventId, $this->userId(), $this->request->getPost(), $gifts);

        if (! $result['success']) {
            if (isset($result['errors']['event'])) {
                throw PageNotFoundException::forPageNotFound();
            }

            return redirect()->back()->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('duplicate', ! empty($result['duplicate']));
        }

        return redirect()->to('/events/' . $eventId . '/guests')->with('success', 'Tamu berhasil dicatat.');
    }

    public function show(int $id)
    {
        $found = $this->guestbook->findGuest($id, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/guests/show', [
            'event' => $this->ownedEventOrFail((int) $found['guest']->event_id),
            'guest' => $found['guest'],
            'gifts' => $found['gifts'],
        ]);
    }

    /**
     * Saran teks (desa dan nama barang) dari riwayat ketikan user yang login, dalam JSON.
     */
    public function suggestions()
    {
        return $this->response->setJSON($this->guestbook->suggestions($this->userId()));
    }

    /**
     * Potongan HTML detail tamu untuk jendela melayang (dimuat lewat fetch).
     */
    public function modal(int $id)
    {
        $found = $this->guestbook->findGuest($id, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/guests/_detail', [
            'guest' => $found['guest'],
            'gifts' => $found['gifts'],
        ]);
    }

    public function edit(int $id)
    {
        $found = $this->guestbook->findGuest($id, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/guests/form', [
            'event'  => $this->ownedEventOrFail((int) $found['guest']->event_id),
            'guest'  => $found['guest'],
            'action' => site_url('guests/' . $id . '/update'),
            'title'  => 'Ubah Tamu',
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $found = $this->guestbook->findGuest($id, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $result = $this->guestbook->updateGuest($id, $this->userId(), $this->request->getPost());

        if (! $result['success']) {
            return redirect()->back()->withInput()
                ->with('errors', $result['errors'] ?? [])
                ->with('duplicate', ! empty($result['duplicate']));
        }

        return redirect()->to('/guests/' . $id)->with('success', 'Data tamu diperbarui.');
    }

    /**
     * Ambil baris pemberian dari form, abaikan baris tanpa jenis.
     *
     * @return list<array<string, mixed>>
     */
    private function collectGifts(): array
    {
        $raw = $this->request->getPost('gifts');

        if (! is_array($raw)) {
            return [];
        }

        $rows = [];

        foreach ($raw as $row) {
            if (is_array($row) && trim((string) ($row['gift_type'] ?? '')) !== '') {
                $rows[] = $row;
            }
        }

        return $rows;
    }
}
