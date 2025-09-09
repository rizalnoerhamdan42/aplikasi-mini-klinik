@extends('layouts/contentNavbarLayout')

@section('title', 'Daftar Kunjungan Pasien')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Kunjungan Pasien Rawat Jalan</h5>

            </div>
            <div class="card-body" style="margin-top: 20px">
                {{-- Search --}}
                <div class="d-flex justify-content-between mb-3">
                    <select id="patient-filter" class="form-select w-25">
                        <option value="">-- Pilih Pasien --</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id_patient }}">
                                {{ $patient->name }} ({{ $patient->nik }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tabel --}}
                <div id="visit-table">
                    @include('visits.table', ['visits' => $visits])
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert + Ajax --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // live search
        $(document).on('keyup', '#search', function () {
            var query = $(this).val();
            $.ajax({
                url: "{{ route('visit.index') }}",
                type: "GET",
                data: { 'search': query },
                success: function (data) {
                    $('#visit-table').html(data);
                }
            });
        });

        // delete with SweetAlert
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            let url = "{{ url('/visit') }}/" + id;

            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            Swal.fire('Terhapus!', res.success, 'success');
                            $('#visit-table').load(location.href + " #visit-table");
                            window.location.href = "{{ route('visit.index') }}";
                        }
                    });
                }
            });
        });


        $(document).on('change', '#patient-filter', function () {
            var patientId = $(this).val();
            //alert(patientId);
            $.ajax({
                url: "{{ route('visit.index') }}",
                type: "GET",
                data: { 'patient_id': patientId },
                success: function (data) {
                    $('#visit-table').html(data);
                }
            });
        });



    </script>
@endsection