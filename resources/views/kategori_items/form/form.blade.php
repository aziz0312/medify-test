<form method="POST">
    @csrf
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($method == 'edit')
    <div class="form-group mb-2">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" readonly value="{{$kategori->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group mb-2">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required value="{{ old('nama', $kategori->nama ?? '') }}">
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
