<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Total counts
        $totalPatients = User::whereHas('role', fn($q) => $q->where('name', 'patient'))->count();
        $totalDoctors = User::whereHas('role', fn($q) => $q->where('name', 'doctor'))->count();
        $totalAppointments = Appointment::count();

        // Appointments count by status
        $appointmentsByStatus = Appointment::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalDoctors',
            'totalAppointments',
            'appointmentsByStatus'
        ));
    }
}
