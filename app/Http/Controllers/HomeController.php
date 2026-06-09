<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('public/home', ['showLoginModal' => false], 'public');
    }
}
