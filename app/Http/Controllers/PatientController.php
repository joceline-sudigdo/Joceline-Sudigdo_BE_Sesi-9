<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController
{
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = uniqid('patient_') . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/patients', $filename);
            $data['photo'] = 'patients/' . $filename;
        }

        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->hasFile('photo')) {
            if ($patient->photo) {
                Storage::delete('public/' . $patient->photo);
            }

            $file = $request->file('photo');
            $filename = uniqid('patient_') . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/patients', $filename);
            $data['photo'] = 'patients/' . $filename;
        }

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        if ($patient->photo) {
            Storage::delete('public/' . $patient->photo);
        }

        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Pasien berhasil dihapus.');
    }
}