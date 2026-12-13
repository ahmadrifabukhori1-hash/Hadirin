<?php

namespace App\Controllers\EventAdmin;

use App\Controllers\BaseController;
use App\Services\GuestbookService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class GiftController extends BaseController
{
    private GuestbookService $guestbook;

    public function __construct()
    {
        $this->guestbook = new GuestbookService();
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }

    public function new(int $guestId)
    {
        $found = $this->guestbook->findGuest($guestId, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/gifts/form', [
            'guest'  => $found['guest'],
            'gift'   => null,
            'action' => site_url('guests/' . $guestId . '/gifts'),
            'title'  => 'Tambah Pemberian',
        ]);
    }

    public function create(int $guestId): RedirectResponse
    {
        $result = $this->guestbook->addGift($guestId, $this->userId(), $this->request->getPost());

        if (! $result['success']) {
            if (isset($result['errors']['guest'])) {
                throw PageNotFoundException::forPageNotFound();
            }

            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? []);
        }

        return redirect()->to('/guests/' . $guestId)->with('success', 'Pemberian ditambahkan.');
    }

    public function edit(int $id)
    {
        $gift = $this->guestbook->findGift($id, $this->userId());

        if ($gift === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $found = $this->guestbook->findGuest((int) $gift->guest_id, $this->userId());

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('event_admin/gifts/form', [
            'guest'  => $found['guest'],
            'gift'   => $gift,
            'action' => site_url('gifts/' . $id . '/update'),
            'title'  => 'Ubah Pemberian',
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $gift = $this->guestbook->findGift($id, $this->userId());

        if ($gift === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $result = $this->guestbook->updateGift($id, $this->userId(), $this->request->getPost());

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? []);
        }

        return redirect()->to('/guests/' . $gift->guest_id)->with('success', 'Pemberian diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $gift = $this->guestbook->findGift($id, $this->userId());

        if ($gift === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $guestId = (int) $gift->guest_id;
        $result = $this->guestbook->deleteGift($id, $this->userId());

        if (! $result['success']) {
            return redirect()->back()->with('errors', $result['errors'] ?? []);
        }

        return redirect()->to('/guests/' . $guestId)->with('success', 'Pemberian dihapus.');
    }
}
