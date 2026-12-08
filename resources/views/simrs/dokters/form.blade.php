@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="{{ route('dokters.index') }}" class="btn btn-secondary mb-2">Kembali</a>
            <div class="card">
                <div class="card-header">{{ $dokter ? 'Edit Dokter' : 'Tambah Dokter Baru' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ $dokter ? route('dokters.update', $dokter) : route('dokters.store') }}">
                        @csrf
                        @if($dokter) @method('PUT') @endif

                        @if($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
                        @endif

                        @if($dokter)
                            <div class="mb-2">
                                <label class="form-label">Kode Dokter</label>
                                <input type="text" class="form-control" readonly value="{{ $dokter->kode }}">
                            </div>
                        @endif

                        <div class="mb-2">
                            <label class="form-label">Nama Dokter</label>
                            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $dokter->nama ?? '') }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Spesialis</label>
                            <input type="text" name="spesialis" class="form-control" required value="{{ old('spesialis', $dokter->spesialis ?? '') }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Poli</label>
                            <select name="poli_id" class="form-select">
                                <option value="">-- Pilih Poli --</option>
                                @foreach($polis as $poli)
                                    <option value="{{ $poli->id }}" @selected(old('poli_id', $dokter->poli_id ?? '') == $poli->id)>{{ $poli->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $dokter->no_hp ?? '') }}">
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
