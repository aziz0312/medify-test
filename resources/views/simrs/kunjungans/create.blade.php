@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <a href="{{ route('kunjungans.index') }}" class="btn btn-secondary mb-2">Kembali</a>
            <div class="card">
                <div class="card-header">Pendaftaran Kunjungan Pasien</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('kunjungans.store') }}">
                        @csrf
                        @if($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
                        @endif

                        <div class="mb-2">
                            <label class="form-label">Pasien</label>
                            <select name="pasien_id" class="form-select" required>
                                <option value="">-- Pilih Pasien --</option>
                                @foreach($pasiens as $p)
                                    <option value="{{ $p->id }}" @selected(old('pasien_id', $selectedPasienId) == $p->id)>
                                        {{ $p->no_rm }} - {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Poli Tujuan</label>
                                <select name="poli_id" class="form-select" required>
                                    <option value="">-- Pilih Poli --</option>
                                    @foreach($polis as $poli)
                                        <option value="{{ $poli->id }}" @selected(old('poli_id') == $poli->id)>{{ $poli->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Dokter Pemeriksa</label>
                                <select name="dokter_id" class="form-select" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    @foreach($dokters as $dokter)
                                        <option value="{{ $dokter->id }}" @selected(old('dokter_id') == $dokter->id)>
                                            {{ $dokter->nama }} ({{ $dokter->poli->nama ?? $dokter->spesialis }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Tanggal Kunjungan</label>
                            <input type="date" name="tanggal_kunjungan" class="form-control" required value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keluhan Awal</label>
                            <textarea name="keluhan" class="form-control" rows="2">{{ old('keluhan') }}</textarea>
                        </div>

                        <button class="btn btn-primary">Daftarkan Kunjungan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
