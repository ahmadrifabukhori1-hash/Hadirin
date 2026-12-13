<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    private ReportService $reports;

    public function __construct()
    {
        $this->reports = new ReportService();
    }

    public function index()
    {
        return view('super_admin/dashboard', [
            'overview' => $this->reports->platformOverview(),
        ]);
    }

    /**
     * Semua acara di platform beserta nama pemiliknya (khusus Super Admin).
     */
    public function events()
    {
        $events = (new EventModel())
            ->select('events.*, users.name AS owner_name')
            ->join('users', 'users.id = events.user_id')
            ->orderBy('events.created_at', 'DESC')
            ->findAll();

        return view('super_admin/events', ['events' => $events]);
    }
}
