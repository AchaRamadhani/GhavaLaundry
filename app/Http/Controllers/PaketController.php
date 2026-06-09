<?php

namespace App\Http\Controllers;

use App\Models\PaketLaundry;

class PaketController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $edit = isset($_GET['edit']) ? PaketLaundry::find($_GET['edit']) : null;
        $rows = PaketLaundry::all();
        $this->view('admin/paket/index', compact('rows', 'edit'), 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        PaketLaundry::save($_POST);
        flash('Data paket berhasil disimpan.');
        $this->redirect('paket');
    }

    public function destroy(): void
    {
        $this->requireAdmin();
        PaketLaundry::delete($_POST['id']);
        flash('Paket berhasil dihapus.');
        $this->redirect('paket');
    }
}
