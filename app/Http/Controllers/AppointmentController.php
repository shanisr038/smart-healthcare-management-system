<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentStatusMail;
use Illuminate\Support\Facades\Mail;
use App\Models\DoctorAvailability;
use Carbon\Carbon;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Patient: view appointment form
    public function create()
    {
        // Doctors with availabilities
        $doctors = User::whereHas('role', fn($q) => $q->where('name', 'doctor'))
            ->with('availabilities')
            ->get();

        return view('appointments.create', compact('doctors'));
    }

    // Patient: store appointment
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $day = Carbon::parse($request->appointment_date)->format('l');

        $available = DoctorAvailability::where('doctor_id', $request->doctor_id)
            ->where('day', $day)
            ->where('start_time', '<=', $request->appointment_time)
            ->where('end_time', '>=', $request->appointment_time)
            ->exists();

        if (!$available) {
            return back()->withErrors(['time' => 'Doctor is not available at this time'])->withInput();
        }

        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['time' => 'This time slot is already booked'])->withInput();
        }

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Appointment booked successfully');
    }

    // Doctor: view appointments
    public function doctorAppointments()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->where('doctor_id', auth()->id())->get();
        return view('appointments.doctor', compact('appointments'));
    }

    // Doctor: update status
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed'
        ]);

        $appointment->update(['status' => $request->status]);

        // Send email notification
        if ($appointment->patient && $appointment->patient->email) {
            Mail::to($appointment->patient->email)->send(new AppointmentStatusMail($appointment));
        }

        return redirect()->back()->with('success', 'Appointment status updated & notification sent.');
    }

    // Patient dashboard
    public function patientDashboard()
    {
        $appointments = Appointment::with('doctor')->where('patient_id', auth()->id())->get();
        return view('patient.dashboard', compact('appointments'));
    }
}
