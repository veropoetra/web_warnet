<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $computers = [
        ['name' => 'PC-01', 'status' => 'aktif', 'user' => 'Andi', 'time' => 120, 'vip' => false],
        ['name' => 'PC-02', 'status' => 'idle', 'user' => '-', 'time' => 0, 'vip' => false],
        ['name' => 'PC-03', 'status' => 'aktif', 'user' => 'Budi', 'time' => 45, 'vip' => true],
        ['name' => 'PC-04', 'status' => 'aktif', 'user' => 'Sari', 'time' => 200, 'vip' => true],
    ];

    return view('dashboard', compact('computers'));
});
