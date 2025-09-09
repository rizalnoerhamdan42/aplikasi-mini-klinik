<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>NIK</th>
            <th>Gender</th>
            <th>Tgl Lahir</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($patients as $index => $patient)
            <tr>
                <td>{{ $patients->firstItem() + $index }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->nik }}</td>
                <td>{{ $patient->gender->gender_initial ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($patient->birth_date)->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('patient.edit', $patient->id_patient) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $patient->id_patient }}">Delete</button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Tidak ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {!! $patients->links('vendor.pagination.bootstrap-5') !!}
</div>