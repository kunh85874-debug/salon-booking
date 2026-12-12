<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today()->toDateString();

        return view('dashboard', [
            'clientCount'  => Client::count(),
            'serviceCount' => Service::count(),
            'todayCount'   => Appointment::whereDate('appointment_date', $today)->count(),
            'pendingCount' => Appointment::where('status', 'pending')->count(),
            'todays'       => Appointment::with(['client', 'service'])
                ->whereDate('appointment_date', $today)
                ->orderBy('appointment_time')
                ->get(),
        ]);
    }
}
