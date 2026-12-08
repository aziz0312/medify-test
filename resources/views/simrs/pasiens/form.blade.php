@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <a href="{{ route('pasiens.index') }}" class="btn btn-secondary mb-2">Kembali</a>
            <div class="card">
                <div class="card-header">{{ $pasien ? 'Edit Data Pasien' : 'Daftar Pasien Baru' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ $pasien ? route('pasiens.update', $pasien) : route('pasiens.store') }}">
                        @csrf
                        @if($pasien) @method('PUT') @endif

                        @if($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
                        @endif

                        @if($pasien)
                            <div class="mb-2">
                                <label class="form-label">No. Rekam Medis</label>
                                <input type="text" class="form-control" readonly value="{{ $pasien->no_rm }}">
                            </div>
                        @endif

                        <div class="mb-2">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $pasien->nama ?? '') }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control" value="{{ old('nik', $pasien->nik ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir ?? '') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="L" @selected(old('jenis_kelamin', $pasien->jenis_kelamin ?? '') == 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin', $pasien->jenis_kelamin ?? '') == 'P')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $pasien->no_hp ?? '') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pasien->alamat ?? '') }}</textarea>
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
