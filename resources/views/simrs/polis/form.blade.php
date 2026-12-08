@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <a href="{{ route('polis.index') }}" class="btn btn-secondary mb-2">Kembali</a>
            <div class="card">
                <div class="card-header">{{ $poli ? 'Edit Poli' : 'Tambah Poli Baru' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ $poli ? route('polis.update', $poli) : route('polis.store') }}">
                        @csrf
                        @if($poli) @method('PUT') @endif

                        @if($errors->any())
                            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
                        @endif

                        @if($poli)
                            <div class="mb-3">
                                <label class="form-label">Kode Poli</label>
                                <input type="text" class="form-control" readonly value="{{ $poli->kode }}">
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Nama Poli</label>
                            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $poli->nama ?? '') }}">
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
