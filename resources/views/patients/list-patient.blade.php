@extends('layouts/contentNavbarLayout')

@section('title', 'Daftar Pasien')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Pasien</h5>
            </div>

            <div class="card-body">
                {{-- Search & Tambah Pasien --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="w-50">
                        <input type="text" id="search" class="form-control" placeholder="Cari pasien...">
                    </div>
                    <div>
                        <a href="{{ route('patient.create') }}" class="btn btn-primary">
                            + Tambah Pasien
                        </a>
                    </div>
                </div>

                {{-- Tabel Pasien --}}
                <div id="patient-table">
                    @include('patients.table', ['patients' => $patients])
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert + Ajax --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('keyup', '#search', function () {
            var query = $(this).val();
            $.ajax({
                url: "{{ route('patient.list-patient') }}",
                type: "GET",
                data: { 'search': query },
                success: function (data) {
                    $('#patient-table').html(data);
                }
            });
        });

        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            let url = "{{ url('/patient') }}/" + id;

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
                            $('#patient-table').load(location.href + " #patient-table");
                        }
                    });
                }
            });
        }); 
    </script>




@endsection