<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use App\Models\DoctorAvailability;
use Illuminate\Http\Request;

class DoctorProfileController extends Controller
{
    // Show doctor profile form
    public function edit()
    {
        $profile = auth()->user()->doctorProfile;
        return view('doctor.profile', compact('profile'));
    }

    // Update doctor profile
    public function update(Request $request)
    {
        $request->validate([
            'specialization' => 'required|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'phone' => 'nullable|string|max:20'
        ]);

        DoctorProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $request->only('specialization', 'experience', 'phone')
        );

        return back()->with('success', 'Profile updated successfully!');
    }

    // Show availability list
    public function availability()
    {
        $availabilities = auth()->user()->availabilities;
        return view('doctor.availability', compact('availabilities'));
    }

    // Store new availability
    public function storeAvailability(Request $request)
    {
        $request->validate([
            'day' => 'required|string|max:20',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        DoctorAvailability::create([
            'doctor_id' => auth()->id(), // Ensure doctor_id references user_id
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return back()->with('success', 'Availability added successfully!');
    }

    // Optional: Doctor dashboard
    public function dashboard()
    {
        $appointments = auth()->user()->appointments()->latest()->take(10)->get();
        return view('doctor.dashboard', compact('appointments'));
    }
}
