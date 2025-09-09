<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Poli</th>
            <th>Dokter</th>
            <th>Keluhan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($visits as $index => $visit)
            <tr>
                <td>{{ \Carbon\Carbon::parse($visit->visit_date)->format('d-m-Y') }}</td>
                <td>{{ $visit->room->room ?? '-' }}</td>
                <td>{{ $visit->doctor->name ?? '-' }}</td>
                <td>{{ $visit->complaint }}</td>
                <td>
                    {{-- <a href="{{ route('/edit', $visit->id_visit) }}" class="btn btn-warning btn-sm">Edit</a> --}}
                    <a href="{{ route('visit.edit', $visit->id_visit) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $visit->id_visit }}">Delete</button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Belum ada data kunjungan</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-3">
    {!! $visits->links('vendor.pagination.bootstrap-5') !!}
</div>