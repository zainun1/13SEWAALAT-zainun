<form action="{{ route('kategori.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div style="color:red">
            {{ implode('', $errors->all(':message')) }}
        </div>
    @endif

    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama" value="{{ $data->nama }}" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>