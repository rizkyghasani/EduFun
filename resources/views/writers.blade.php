@extends('layouts.main')

@section('title', 'Our Writers')

@section('content')

    <h1 class="mb-4">Daftar Penulis EduFun</h1>

    <div class="row">
        @foreach ($writers as $writer)
            <div class="col-md-4 mb-4">
                <div class="card text-center shadow-sm h-100">
                    <div class="card-body">
                        <img src="https://i.pravatar.cc/100?u={{ urlencode($writer['slug']) }}" class="rounded-circle mb-3 border border-3 p-1" alt="{{ $writer['name'] }}">
                        <h5 class="card-title">{{ $writer['name'] }}</h5>
                        <p class="card-text text-muted small">{{ $writer['role'] }}</p>
                        
                        <a href="{{ route('writer.posts', ['writer_name' => $writer['slug']]) }}" class="btn btn-primary btn-sm mt-2">
                            Lihat Profil
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection