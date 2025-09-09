@extends('layouts/contentNavbarLayout')

@section('title', isset($visit) ? 'Edit Kunjungan' : 'Tambah Kunjungan')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header {{ isset($visit) ? 'bg-warning' : 'bg-primary' }} text-white">
                <h5 class="mb-0">
                    {{ isset($visit) ? 'Form Edit Data Kunjungan Rawat Jalan' : 'Form Registrasi Kunjungan Rawat Jalan' }}
                </h5>
            </div>
            <div class="card-body">

                <form action="{{ isset($visit) ? route('visit.update', $visit->id_visit) : route('visit.store') }}"
                    method="POST">
                    @csrf
                    @if(isset($visit))
                        @method('PUT')
                    @endif

                    {{-- Pasien --}}
                    <div class="mb-3" style="margin-top:20px">
                        <label class="form-label">Pasien <span class="text-danger">*</span></label>
                        <select name="fk_id_patient" class="form-select @error('fk_id_patient') is-invalid @enderror">
                            <option value="">-- Pilih Pasien --</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id_patient }}" {{ old('fk_id_patient', $visit->fk_id_patient ?? '') == $p->id_patient ? 'selected' : '' }}>
                                    {{ $p->name }} - NIK. {{ $p->nik }}
                                </option>
                            @endforeach
                        </select>
                        @error('fk_id_patient') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Poli --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label class="form-label">Poli <span class="text-danger">*</span></label>
                        <select name="fk_id_room" class="form-select @error('fk_id_room') is-invalid @enderror">
                            <option value="">-- Pilih Poli --</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id_room }}" {{ old('fk_id_room', $visit->fk_id_room ?? '') == $r->id_room ? 'selected' : '' }}>
                                    {{ $r->room }}
                                </option>
                            @endforeach
                        </select>
                        @error('fk_id_room') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Dokter --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label class="form-label">Dokter <span class="text-danger">*</span></label>
                        <select name="fk_id_employee" class="form-select @error('fk_id_employee') is-invalid @enderror">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($doctors as $d)
                                <option value="{{ $d->id_employee }}" {{ old('fk_id_employee', $visit->fk_id_employee ?? '') == $d->id_employee ? 'selected' : '' }}>
                                    {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('fk_id_employee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="visit_date"
                            value="{{ old('visit_date', isset($visit) ? \Carbon\Carbon::parse($visit->visit_date)->format('Y-m-d') : '') }}"
                            class="form-control @error('visit_date') is-invalid @enderror">
                        @error('visit_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Keluhan --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                        <textarea name="complaint" class="form-control @error('complaint') is-invalid @enderror"
                            rows="3">{{ old('complaint', $visit->complaint ?? '') }}</textarea>
                        @error('complaint') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-end" style="margin-top:25px">
                        @if (isset($visit))
                            <a href="{{ route('visit.index') }}" class="btn btn-secondary me-2">Kembali</a>
                        @else
                            <button type="reset" class="btn btn-secondary me-2">Batal</button>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            {{ isset($visit) ? 'Update' : 'Simpan' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- SweetAlert jika berhasil --}}
    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6',
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('visit.index') }}";
                    }
                });
            });
        </script>
    @endif


    {{-- SweetAlert jika berhasil --}}


@endsection