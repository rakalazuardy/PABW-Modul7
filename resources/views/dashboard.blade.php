@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-semibold fs-4 text-dark">
            {{ __('Dashboard') }}
        </h2>
    </div>

    {{-- Form Upload --}}
    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @csrf
        <div class="mb-3">
            <label for="file" class="form-label fw-medium">Upload</label>
            <input 
                type="file" 
                name="file" 
                id="file" 
                class="form-control"
            >
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Upload
            </button>
        </div>
    </form>

    {{-- Ambil data file dari model --}}
    @php
        use App\Models\Upload;
        $files = Upload::all();
    @endphp

    {{-- Daftar File --}}
    <div class="mt-5">
        <h3 class="fw-semibold fs-5">Daftar File</h3>
        @if ($files->count() > 0)
            <ul class="mt-3 ps-3">
                @foreach ($files as $file)
                    <li class="mb-1">
                        {{ $file->filename }} — 
                        <a 
                            href="{{ asset('storage/' . $file->filepath) }}" 
                            class="link-primary text-decoration-underline"
                            target="_blank"
                        >
                            Lihat
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted mt-2">Belum ada file yang diunggah.</p>
        @endif
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success mt-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
</div>
@endsection




{{-- @extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Dashboard</div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                        You are logged in!
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection --}}

{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}