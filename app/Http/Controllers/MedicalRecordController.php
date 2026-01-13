<?php
namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    // Doctor: add medical record
    public function create(User $patient)
    {
        return view('medical_records.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'diagnosis' => 'required',
            'file' => 'nullable|mimes:pdf,jpg,png|max:2048'
        ]);

        $path = null;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('medical_records', 'public');
        }

        MedicalRecord::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => auth()->id(),
            'diagnosis' => $request->diagnosis,
            'notes' => $request->notes,
            'file' => $path,
        ]);

        return redirect()->back()->with('success', 'Medical record added');
    }

    // Patient: view own records
    public function patientRecords()
    {
        $records = MedicalRecord::where('patient_id', auth()->id())->get();
        return view('medical_records.patient', compact('records'));
    }
}
