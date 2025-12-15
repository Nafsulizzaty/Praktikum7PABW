@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @csrf
        <div>
            <label for="file" class="form-label">Upload Berkas</label>
            <input type="file" name="file" id="file" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Upload</button>
    </form>

    @php
        $files = App\Models\Upload::all();
    @endphp

    <h3 class="mt-4">Daftar File</h3>
    <ul>
        @foreach($files as $file)
            <li>
                {{ $file->filename }} -
                <a href="{{ asset('storage/' . $file->filepath) }}" target="_blank">Lihat</a>
            </li>
        @endforeach
    </ul>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
@endsection
