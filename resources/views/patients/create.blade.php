@extends('layouts/contentNavbarLayout')

@section('title', 'Tambah Pasien Baru')

@section('content')
    <div class="container">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Form Tambah Pasien</h5>
            </div>
            <div class="card-body">

                <form
                    action="{{ isset($patient) ? route('patient.update', $patient->id_patient) : route('patient.store') }}"
                    method="POST">
                    @csrf
                    @if(isset($patient))
                        @method('PUT')
                    @endif

                    {{-- Nama --}}
                    <div class="mb-3" style="margin-top:20px">
                        <label for="name" class="form-label">Nama<span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $patient->name ?? '') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror"
                            value="{{ old('nik', $patient->nik ?? '') }}" maxlength="16"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="d-flex">
                            @foreach($genders as $gender)
                                <div class="form-check me-3">
                                    <input class="form-check-input @error('fk_id_gender') is-invalid @enderror" type="radio"
                                        name="fk_id_gender" id="gender_{{ $gender->id_gender }}"
                                        value="{{ $gender->id_gender }}" {{ old('fk_id_gender', $patient->fk_id_gender ?? '') == $gender->id_gender ? 'checked' : '' }}>
                                    <label class="form-check-label" for="gender_{{ $gender->id_gender }}">
                                        {{ $gender->gender_initial }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('fk_id_gender') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label for="birth_date" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="birth_date" id="birth_date"
                            class="form-control @error('birth_date') is-invalid @enderror"
                            value="{{ old('birth_date', $patient->birth_date ?? '') }}">
                        @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $patient->phone ?? '') }}" maxlength="16"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3" style="margin-top:25px">
                        <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea name="address" id="address" rows="3"
                            class="form-control @error('address') is-invalid @enderror">{{ old('address', $patient->address ?? '') }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-end" style="margin-top:25px">
                        {{-- --}}
                        @if (isset($patient))
                            <a href="{{ route('patient.list-patient') }}" class="btn btn-secondary me-2">Kembali</a>
                        @else
                            <button type="reset" class="btn btn-secondary me-2">Batal</button>
                        @endif


                        <button type="submit" class="btn btn-primary">
                            {{ isset($patient) ? 'Update' : 'Simpan' }}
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
                        window.location.href = "{{ route('patient.list-patient') }}";
                    }
                });
            });
        </script>
    @endif
@endsection