<?php

namespace App\Http\Controllers;

use App\Models\PaketLaundry;
use App\Models\Pelanggan;
use App\Models\Transaksi;

class AdminTransaksiController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $rows = Transaksi::all();
        $this->view('admin/transaksi/index', compact('rows'), 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $pelanggan = Pelanggan::all();
        $paket = PaketLaundry::all();
        $this->view('admin/transaksi/create', compact('pelanggan', 'paket'), 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Transaksi::save($_POST, $_SESSION['admin']);
        flash('Transaksi berhasil disimpan.');
        $this->redirect('transaksi');
    }

    public function updateStatus(): void
    {
        $this->requireAdmin();
        Transaksi::updateStatus($_POST['no_nota'], $_POST['status_cucian']);
        flash('Status cucian diperbarui.');
        $this->redirect('transaksi');
    }

    public function destroy(): void
    {
        $this->requireAdmin();
        Transaksi::delete($_POST['id']);
        flash('Transaksi berhasil dihapus.');
        $this->redirect('transaksi');
    }
}
