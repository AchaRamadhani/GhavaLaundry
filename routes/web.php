<?php

use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TrackingController;

$router->get('home', [HomeController::class, 'index']);
$router->get('login', [AuthController::class, 'login']);
$router->post('login', [AuthController::class, 'authenticate']);
$router->get('logout', [AuthController::class, 'logout']);
$router->get('tracking', [TrackingController::class, 'index']);
$router->get('install', [InstallController::class, 'index']);

$router->get('dashboard', [DashboardController::class, 'index']);
$router->get('pelanggan', [PelangganController::class, 'index']);
$router->post('pelanggan_store', [PelangganController::class, 'store']);
$router->post('pelanggan_delete', [PelangganController::class, 'destroy']);
$router->get('paket', [PaketController::class, 'index']);
$router->post('paket_store', [PaketController::class, 'store']);
$router->post('paket_delete', [PaketController::class, 'destroy']);
$router->get('transaksi', [AdminTransaksiController::class, 'index']);
$router->get('transaksi_form', [AdminTransaksiController::class, 'create']);
$router->post('transaksi_store', [AdminTransaksiController::class, 'store']);
$router->post('transaksi_status', [AdminTransaksiController::class, 'updateStatus']);
$router->post('transaksi_delete', [AdminTransaksiController::class, 'destroy']);
