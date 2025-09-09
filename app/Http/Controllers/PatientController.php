<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientModel;
use App\Models\GenderModel;

class PatientController extends Controller
{

     public function index(Request $request)
    {
        $search = $request->get('search');

        $patients = PatientModel::when($search, function($query, $search) {
                $query->where('name', 'like', "%$search%")
                      ->orWhere('nik', 'like', "%$search%");
            })
            ->orderBy('name', 'asc')
            ->paginate(10);

        if ($request->ajax()) {
            return view('patients.table', compact('patients'))->render();
        }

        return view('patients.list', compact('patients'));
    }

    
    public function create()
    {
        $genders = GenderModel::all();
        return view('patients.create', compact('genders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:64',
            'nik'                   => 'required|digits:16|unique:m_patients,nik',
            'birth_date'            => 'required|date',
            'phone'                 => 'required|string|max:16|unique:m_patients,phone',
            'address'               => 'required|string',
            'fk_id_gender'          => 'required|exists:m_genders,id_gender',
            'medical_record_number' => 'digits:6|unique:m_patients,medical_record_number',

        ], [
            'name.required'         => 'Nama pasien wajib diisi.',
            'nik.required'          => 'NIK wajib diisi.',
            'nik.digits'            => 'NIK harus 16 digit angka.',
            'nik.unique'            => 'NIK sudah terdaftar.',
            'birth_date.required'   => 'Tanggal lahir wajib diisi.',
            'birth_date.date'       => 'Format tanggal lahir tidak valid.',
            'phone.required'        => 'Nomor telepon wajib diisi.',
            'phone.unique'          => 'Nomor telepon telah terdaftar.',
            'phone.max'             => 'Nomor telepon maksimal 16 karakter.',
            'address.required'      => 'Alamat wajib diisi.',
            'fk_id_gender.required' => 'Jenis kelamin wajib dipilih.',
            'fk_id_gender.exists'   => 'Jenis kelamin tidak valid.',
        ]);

        // Generate medical_record_number (unik 6 digit angka)
        do {
            $mrn = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (PatientModel::where('medical_record_number', $mrn)->exists());

        PatientModel::create([
            'name'                  => $request->name,
            'nik'                   => $request->nik,
            'birth_date'            => $request->birth_date,
            'phone'                 => $request->phone,
            'address'               => $request->address,
            'medical_record_number' => $mrn,
            'fk_id_gender'          => $request->fk_id_gender,
        ]);

        return redirect()->back()->with('success', 'Pasien berhasil ditambahkan.');
    }


    public function destroy($id)
    {
        $patient = PatientModel::findOrFail($id);
        $patient->delete();

        return response()->json(['success' => 'Data berhasil dihapus']);
    }


    public function edit($id)
    {
        $patient = PatientModel::findOrFail($id);
        $genders = GenderModel::all();

        return view('patients.create', compact('patient', 'genders'));
    }


    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:16|unique:' . (new PatientModel)->getTable() . ',nik,' . $id . ',' . (new PatientModel)->getKeyName(),
            'fk_id_gender' => 'required',
            'birth_date' => 'required|date',
            'phone' => 'required|string|max:16',
            'address' => 'required|string',
        ]);

        $patient = PatientModel::findOrFail($id);
        $patient->update($request->all());
        
        return redirect()->route('patient.create')->with('success', 'Data pasien berhasil diperbarui.');
    }

}