@extends('layout')

@section('content')
<h2>Daftar Review Novel</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Nama Novel</th>
            <th>Penulis</th>
            <th>Genre</th>
            <th>Review</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($novels as $novel)
        <tr>
            <td><img src="{{ asset('covers/'.$novel->cover) }}" width="100"></td>
            <td>{{ $novel->nama }}</td>
            <td>{{ $novel->penulis }}</td>
            <td>{{ $novel->genre }}</td>
            <td>{{ $novel->review }}</td>
            <td>
                <a href="{{ route('edit', $novel->id) }}" class="btn btn-warning btn-sm">Update</a>
                <form action="{{ route('delete', $novel->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
