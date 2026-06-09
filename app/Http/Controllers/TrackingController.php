<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class TrackingController extends Controller
{
    public function index(): void
    {
        $nota = trim($_GET['nota'] ?? '');
        $transaksi = null;
        $details = [];

        if ($nota !== '') {
            $transaksi = Transaksi::findForTracking($nota);
            $details = $transaksi ? Transaksi::details($nota) : [];
        }

        $this->view('tracking/index', compact('nota', 'transaksi', 'details'), 'admin');
    }
}
