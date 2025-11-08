@extends('layouts.main')

@section('title', $post->title)

@section('content')
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="mb-3">{{ $post->title }}</h1>
            <img src="https://picsum.photos/900/400?random={{ $post->id }}" class="img-fluid rounded mb-4" alt="Ilustrasi Post">

            <p class="text-muted small mb-4">
                Ditulis oleh: {{ $post->writer }} | Diposting pada: {{ \Carbon\Carbon::parse($post->created_at)->format('d M Y') }} | Kategori: {{ $post->category }}
            </p>

            <article class="my-3 fs-5">
                {!! nl2br(e($post->body)) !!} 
            </article>

            <a href="/" class="btn btn-secondary mt-5"><i class="bi bi-arrow-left"></i> Kembali ke Home</a>
        </div>
    </div>
@endsection