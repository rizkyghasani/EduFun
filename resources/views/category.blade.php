@php
use Illuminate\Support\Str;
use Carbon\Carbon;
@endphp

@extends('layouts.main')

@section('title', 'Category | ' . $title)

@section('content')

    <h1 class="mb-4">Kategori: {{ $title }}</h1>
    <p class="lead">Temukan materi mendalam di bidang {{ $title }}.</p>
    
    <hr>

    <div class="row justify-content-center mt-5">
        @if ($posts->count())
            @foreach ($posts as $post)
                <div class="col-lg-10 mb-4">
                    <div class="card shadow-sm border-0" style="min-height: 200px;">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <div style="background-image: url('https://picsum.photos/400/250?random={{ $post->id }}'); 
                                            background-size: cover; 
                                            background-position: center;
                                            height: 100%; 
                                            display: flex; 
                                            flex-direction: column; 
                                            justify-content: flex-end;
                                            color: white; 
                                            border-radius: 0.375rem 0 0 0.375rem;">
                                    <div style="background-color: rgba(0, 0, 0, 0.5); padding: 1rem;">
                                        <h5 class="card-title mb-1">{{ Str::limit($post->title, 25) }}</h5>
                                        <p class="card-text small mb-0">Materi Bidang {{ $title }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column justify-content-between h-100">
                                    <div>
                                        <h4 class="card-title mb-2">{{ $post->title }}</h4>
                                        <p class="card-text text-muted small mb-1">
                                            {{ Carbon::parse($post->created_at)->format('d M Y') }} by: {{ $post->writer }}
                                        </p>
                                        <p class="card-text">{{ Str::limit($post->excerpt, 150) }}</p>
                                    </div>
                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="/post/{{ $post->slug }}" class="btn btn-dark btn-sm">Read more...</a>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="col-lg-10">
            <div class="alert alert-warning text-center mt-5" role="alert">
                Maaf, belum ada materi yang tersedia untuk kategori {{ $title }} saat ini.
            </div>
        </div>
    @endif

@endsection