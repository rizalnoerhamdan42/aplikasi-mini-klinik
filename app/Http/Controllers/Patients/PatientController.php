<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nik' => 'required|unique:m_patients,nik',
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
        ], [
            'nik.unique' => 'NIK sudah terdaftar, tidak bisa digunakan kembali.',
        ]);

        // Simpan data pasien
        Patient::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'birth_date' => $request->birth_date,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil ditambahkan!');
    }
}
