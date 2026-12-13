<?php

namespace App\Controllers\EventAdmin;

use App\Controllers\BaseController;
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
        $userId = (int) session()->get('user_id');

        return view('event_admin/dashboard/index', [
            'data' => $this->reports->dashboardFor($userId),
        ]);
    }
}
