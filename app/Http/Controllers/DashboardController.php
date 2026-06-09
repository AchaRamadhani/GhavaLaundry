<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $cards = Transaksi::dashboardMetrics();
        $status = Transaksi::statusSummary();
        $chart = Transaksi::weeklyActivity();
        $recent = Transaksi::recent();

        $this->view('admin/dashboard', compact('cards', 'status', 'chart', 'recent'), 'admin');
    }
}
