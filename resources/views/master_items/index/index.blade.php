@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <a href="{{url('master-items/form/new')}}" class="btn btn-secondary">+ Master Items Baru</a>
                <div class="d-flex gap-2">
                    <a href="{{url('master-items/excel')}}" id="btn-export-excel" class="btn btn-outline-success">Download Excel</a>
                    <a href="{{url('master-items/pdf')}}" id="btn-export-pdf" class="btn btn-outline-danger">Download PDF</a>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Daftar Master Items</div>

                <div class="card-body">
                    @include('master_items.index.filter')
                    @include('master_items.index.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@include('master_items.index.js')
@endsection
