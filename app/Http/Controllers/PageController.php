<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Schedule;

class PageController extends Controller
{
    // Halaman utama: nampilin semua link aktif
    public function index()
    {
        $links = Link::active()->get();

        return view('public.index', compact('links'));
    }

    // Halaman schedule
    public function schedule()
    {
        $schedules = Schedule::upcoming()->get();

        return view('public.schedule', compact('schedules'));
    }
}
