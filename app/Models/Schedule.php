<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $schedules = Schedule::all();

        // Jika tabel schedules di database masih kosong, isi data jadwal default agar halaman Home tetap berjalan
        if ($schedules->isEmpty()) {
            $schedules = collect([
                [
                    'day' => 'Sabtu',
                    'time' => '07.30 – 09.30 WIB',
                    'program' => 'Silat (Semua Usia)',
                    'coach' => 'Coach Isaac Abdika',
                    'location' => 'Aula Utama Golden Combat Sports',
                ],
                [
                    'day' => 'Kamis',
                    'time' => '16.30 – 18.00 WIB',
                    'program' => 'Silat (Pemula & Reguler)',
                    'coach' => 'Coach Isaac Abdika',
                    'location' => 'Aula Utama Golden Combat Sports',
                ],
            ]);
        }

        return view('pages.home', compact('schedules'));
    }