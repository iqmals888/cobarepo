@extends('layout')

@section('content')
<h2>Tambah Data Novel</h2>

<form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Cover Novel</label>
        <input type="file" name="cover" class="form-control">
    </div>
    <div class="mb-3">
        <label>Nama Novel</label>
        <input type="text" name="nama" class="form-control">
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control">
    </div>
    <div class="mb-3">
        <label>Genre</label>
        <select name="genre" class="form-select">
            <option value="">-- Pilih Genre --</option>
            <option>Romance</option>
            <option>Fantasi</option>
            <option>Misteri</option>
            <option>Horor</option>
            <option>Fiksi Ilmiah</option>
            <option>Drama</option>
            <option>Komedi</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Review</label>
        <textarea name="review" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
