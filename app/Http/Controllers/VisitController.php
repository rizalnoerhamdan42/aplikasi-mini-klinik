<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisitModel;
use App\Models\PatientModel;
use App\Models\RoomModel;
use App\Models\EmployeeModel;

class VisitController extends Controller
{

    public function index(Request $request)
{
    $search    = $request->get('search');
    $patientId = $request->get('patient_id'); // ambil dari dropdown

    $visits = VisitModel::with(['patient', 'room', 'doctor'])
        ->when($search, function ($query, $search) {
            $query->where('registration_number', 'like', "%$search%")
                ->orWhereHas('patient', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('nik', 'like', "%$search%");
                })
                ->orWhereHas('doctor', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })
                ->orWhereHas('room', function ($q) use ($search) {
                    $q->where('room', 'like', "%$search%");
                });
        })
        ->when($patientId, function ($query, $patientId) {
            $query->where('fk_id_patient', $patientId);
        })
        ->orderBy('visit_date', 'desc')
        ->paginate(10);

    $patients = PatientModel::orderBy('name', 'asc')->get();

    if ($request->ajax()) {
        return view('visits.table', compact('visits'))->render();
    }

    return view('visits.list', compact('visits', 'patients'));
    }



    public function create()
    {
        $patients  = PatientModel::orderBy('name', 'asc')->get();
        $rooms     = RoomModel::orderBy('room', 'asc')->get();
        $doctors   = EmployeeModel::whereHas('employeeType', function($q) {
            $q->where('employee_type', 'Dokter');
        })->get();

        return view('visits.create', compact('patients', 'rooms', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_id_patient' => 'required|exists:m_patients,id_patient',
            'fk_id_room'    => 'required|exists:m_rooms,id_room',
            'fk_id_employee'=> 'required|exists:m_employees,id_employee',
            'visit_date'    => 'required|date',
            'complaint'      => 'required|string|min:5',
             
        ], [
            'fk_id_patient.required' => 'Kolom pasien wajib diisi.',
            'fk_id_patient.exists'   => 'Pasien yang dipilih tidak ditemukan.',
            'fk_id_room.required'    => 'Kolom ruangan wajib diisi.',
            'fk_id_room.exists'      => 'Ruangan yang dipilih tidak ditemukan.',
            'fk_id_employee.required'=> 'Kolom karyawan wajib diisi.',
            'fk_id_employee.exists'  => 'Karyawan yang dipilih tidak ditemukan.',
            'visit_date.required'    => 'Kolom tanggal kunjungan wajib diisi.',
            'visit_date.date'        => 'Kolom tanggal kunjungan harus berupa tanggal yang valid.',
            'complaint.required'     => 'Kolom keluhan wajib diisi.',
            'complaint.min'          => 'Kolom keluhan harus memiliki minimal 5 karakter.',
        ]);

        // Ambil kunjungan terakhir pasien
        $lastVisit = VisitModel::where('fk_id_patient', $request->fk_id_patient)
            ->orderByDesc('visit_date')
            ->first();

        // Jika ada kunjungan terakhir, lakukan pengecekan
        if ($lastVisit && ($lastVisit->fk_id_exit_status == 3 || empty($lastVisit->exit_date))) {
            return redirect()
                ->back()
                ->withErrors(['fk_id_patient' => 'Pasien tidak dapat didaftarkan karena kunjungan terakhir belum selesai.'])
                ->withInput();
        }

        // Generate nomor registrasi (maksimal 32 digit)
        $registrationNumber = now()->format('YmdHisv');
        if (strlen($registrationNumber) > 32) {
            return redirect()
                ->back()
                ->withErrors(['registration_number' => 'Nomor registrasi melebihi 32 digit.'])
                ->withInput();
        }

        // Simpan kunjungan baru
        VisitModel::create([
            'fk_id_patient'        => $request->fk_id_patient,
            'fk_id_room'           => $request->fk_id_room,
            'fk_id_employee'       => $request->fk_id_employee,
            'visit_date'           => $request->visit_date,
            'complaint'            => $request->complaint,
            'registration_number'  => $registrationNumber,
        ]);

        return redirect()->route('visit.create')->with('success', 'Kunjungan berhasil didaftarkan!');
    }



     public function destroy($id)
    {
        try {
            $visit = VisitModel::findOrFail($id);
            $visit->delete();

            return response()->json(['success' => 'Data kunjungan berhasil dihapus.']);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }



    public function edit($id)
    {
        $visit    = VisitModel::findOrFail($id);
        $patients = PatientModel::all();
        $rooms    = RoomModel::all();
        $doctors  = EmployeeModel::whereHas('employeeType', function($q){
            $q->where('employee_type', 'Dokter');
        })->get();

        return view('visits.create', compact('visit','patients','rooms','doctors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fk_id_patient'   => 'required|integer',
            'fk_id_room'      => 'required|integer',
            'fk_id_employee'  => 'required|integer',
            'visit_date'      => 'required|date',
            'complaint'       => 'required|string',
        ]);

        $visit = VisitModel::findOrFail($id);
        $visit->update($request->all());
        return redirect()->route('visit.create')->with('success', 'Kunjungan berhasil diperbarui');
    }



}