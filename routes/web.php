<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', \App\Livewire\AttendanceIndex::class);
Route::get('/trial', function () {
    return (new \App\Services\WorkingHoursCalculator([
        [    
            "nik" => "1297",
            "nama" => "SITI MUKAROMAH",
            "cccode" => "BCL1",
            "date" => "8/6/2024",
            "shift" => "SH1",
            "scan" => "8/6/2024 7:30",
            "status" => "CUTI",
            "job" => "ID04",
        ],
        [
            "nik" => "1298",
            "nama" => "SITI MAIMUNAH",
            "cccode" => "BCL1",
            "date" => "8/6/2024",
            "shift" => "SH1",
            "scan" => "8/6/2024 7:30",
            "status" => "IJIN KHUSUS",
            "job" => "ID04",
        ],
    ]))->processWorkingHours();
});

Route::get('/manhours', \App\Livewire\ManhourIndex::class);

Route::get('/sales', \App\Livewire\Sales\Index::class);
Route::get('/home', \App\Livewire\Home::class);