<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $edit = isset($_GET['edit']) ? Pelanggan::find($_GET['edit']) : null;
        $rows = Pelanggan::all();
        $this->view('admin/pelanggan/index', compact('rows', 'edit'), 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Pelanggan::save($_POST);
        flash('Data pelanggan berhasil disimpan.');
        $this->redirect('pelanggan');
    }

    public function destroy(): void
    {
        $this->requireAdmin();
        Pelanggan::delete($_POST['id']);
        flash('Pelanggan berhasil dihapus.');
        $this->redirect('pelanggan');
    }
}
