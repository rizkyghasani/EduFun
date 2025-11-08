@php
use Illuminate\Support\Str;
use Carbon\Carbon;
@endphp

@extends('layouts.main')

@section('title', 'Knowledge Hub for IT Students')

@section('content')

    <div class="row mb-5 mt-4"> 
        <div class="col-md-12">
            <img src="https://picsum.photos/1200/400?random=10" class="img-fluid rounded shadow-sm" alt="IT Education Banner">
        </div>
    </div>

    <div class="row justify-content-center mb-4">
        @if ($posts->count())
            {{-- Mengambil 2 artikel pertama untuk layout khusus --}}
            @foreach ($posts->take(2) as $key => $post)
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
                                        <p class="card-text small mb-0">Beserta Pengertian dan Cara Kerjanya</p>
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
            @if ($posts->count() > 2)
                <div class="col-lg-10 mb-4 mt-4">
                    <h3 class="mb-3 text-center">Artikel Lainnya</h3>
                    <div class="row">
                        @foreach ($posts->skip(2) as $post) {{-- Lewati 2 artikel pertama --}}
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">{{ $post->title }}</h5>
                                        <span class="badge bg-secondary mb-3">{{ $post->category }}</span>
                                        <p class="card-text text-muted small">
                                            Ditulis oleh: {{ $post->writer }} | Tanggal: {{ Carbon::parse($post->created_at)->format('d M Y') }}
                                        </p>
                                        <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                                        <div class="d-flex justify-content-end mt-auto">
                                            <a href="/post/{{ $post->slug }}" class="btn btn-dark btn-sm">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="col-lg-10">
                <div class="alert alert-info text-center" role="alert">
                    Belum ada artikel yang dipublikasikan saat ini.
                </div>
            </div>
        @endif
    </div>

@endsection