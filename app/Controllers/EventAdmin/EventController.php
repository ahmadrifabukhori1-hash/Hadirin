<?php

namespace App\Controllers\EventAdmin;

use App\Controllers\BaseController;
use App\Entities\Event;
use App\Services\EventService;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class EventController extends BaseController
{
    private EventService $events;

    public function __construct()
    {
        $this->events = new EventService();
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    private function ownedOrFail(int $id): Event
    {
        $event = $this->events->getOwned($id, $this->userId());

        if ($event === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $event;
    }

    public function index()
    {
        return view('event_admin/events/index', [
            'events' => $this->events->listFor($this->userId()),
        ]);
    }

    public function new()
    {
        return view('event_admin/events/form', [
            'event'  => null,
            'action' => site_url('events'),
            'title'  => 'Tambah Acara',
        ]);
    }

    public function create(): RedirectResponse
    {
        $result = $this->events->create($this->userId(), $this->request->getPost());

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? []);
        }

        return redirect()->to('/events/' . $result['event']->id)->with('success', 'Acara berhasil dibuat.');
    }

    public function show(int $id)
    {
        $event  = $this->ownedOrFail($id);
        $report = (new ReportService())->eventReport($id, $this->userId());

        return view('event_admin/events/show', [
            'event'  => $event,
            'report' => $report,
        ]);
    }

    public function edit(int $id)
    {
        $event = $this->ownedOrFail($id);

        return view('event_admin/events/form', [
            'event'  => $event,
            'action' => site_url('events/' . $id . '/update'),
            'title'  => 'Ubah Acara',
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $result = $this->events->update($id, $this->userId(), $this->request->getPost());

        if (! $result['success']) {
            if (isset($result['errors']['event'])) {
                throw PageNotFoundException::forPageNotFound();
            }

            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? []);
        }

        return redirect()->to('/events/' . $id)->with('success', 'Acara berhasil diperbarui.');
    }

    public function archive(int $id): RedirectResponse
    {
        $result = $this->events->archive($id, $this->userId());

        if (! $result['success']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return redirect()->to('/events')->with('success', 'Acara diarsipkan.');
    }
}
