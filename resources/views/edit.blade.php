@extends('layout')

@section('content')
<h2>Edit Data Novel</h2>

<form action="{{ route('update', $novel->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Cover Novel</label><br>
        <img src="{{ asset('covers/'.$novel->cover) }}" width="100"><br>
        <input type="file" name="cover" class="form-control mt-2">
    </div>
    <div class="mb-3">
        <label>Nama Novel</label>
        <input type="text" name="nama" value="{{ $novel->nama }}" class="form-control">
    </div>
    <div class="mb-3">
    <label>Genre</label>
    <select name="genre" class="form-select">
        <option {{ $novel->genre == 'Romance' ? 'selected' : '' }}>Romance</option>
        <option {{ $novel->genre == 'Fantasi' ? 'selected' : '' }}>Fantasi</option>
        <option {{ $novel->genre == 'Misteri' ? 'selected' : '' }}>Misteri</option>
        <option {{ $novel->genre == 'Horor' ? 'selected' : '' }}>Horor</option>
        <option {{ $novel->genre == 'Fiksi Ilmiah' ? 'selected' : '' }}>Fiksi Ilmiah</option>
        <option {{ $novel->genre == 'Drama' ? 'selected' : '' }}>Drama</option>
        <option {{ $novel->genre == 'Komedi' ? 'selected' : '' }}>Komedi</option>
    </select>
</div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ $novel->penulis }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Review</label>
        <textarea name="review" class="form-control">{{ $novel->review }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Perbarui</button>
</form>
@endsection
