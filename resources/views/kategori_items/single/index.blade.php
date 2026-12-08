@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('kategori-items')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori Item</div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="140">Kode</th>
                            <td width="10">:</td>
                            <td>{{$data->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                    </table>

                    <h6 class="mt-3">Daftar Master Items pada Kategori Ini:</h6>
                    @if($data->masterItems->count())
                        <ul class="list-group mb-3">
                            @foreach($data->masterItems as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $item->kode }} - {{ $item->nama }}</span>
                                    <a href="{{ url('master-items/view/' . $item->kode) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Belum ada item pada kategori ini.</p>
                    @endif

                    <a class="btn btn-info" href="{{url('kategori-items/form/edit')}}/{{$data->id}}">Edit</a>
                    <a class="btn btn-outline-danger" href="{{url('kategori-items/pdf')}}/{{$data->kode}}">Download PDF</a>
                    <a class="btn btn-danger" href="{{url('kategori-items/delete')}}/{{$data->id}}" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
