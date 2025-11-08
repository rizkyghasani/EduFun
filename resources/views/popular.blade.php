@php
use Illuminate\Support\Str;
use Carbon\Carbon;
@endphp

@extends('layouts.main')

@section('title', 'Popular Articles')

@section('content')

    <h1 class="mb-4">Popular</h1>
    
    
    @if ($posts->count())
        <div class="row justify-content-center mt-5">
            @foreach ($posts as $post)
                <div class="col-lg-10 mb-4">
                    <div class="card shadow-sm border-0" style="min-height: 200px;">
                        <div class="row g-0">
                            
                            {{-- RANKING (Dihitung manual untuk simulasi) --}}
                            @php
                                // Hitung peringkat global (Rank 1, 2, 3 di Halaman 1; Rank 4, 5, 6 di Halaman 2)
                                $globalRank = (($currentPage - 1) * 3) + $loop->iteration;
                                $rankColor = $globalRank <= 3 ? 'bg-warning' : 'bg-primary';
                            @endphp
                            
                            <div class="col-md-4">
                                <div style="background-image: url('https://picsum.photos/400/250?random={{ $post->id }}'); 
                                            background-size: cover; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; color: white; border-radius: 0.375rem 0 0 0.375rem;">
                                    <div style="background-color: rgba(0, 0, 0, 0.5); padding: 1rem;">
                                        <h5 class="card-title mb-1">RANK #{{ $globalRank }}</h5>
                                        <p class="card-text small mb-0">{{ $post->title }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column justify-content-between h-100">
                                    <div>
                                        <span class="badge {{ $rankColor }} mb-2">Peringkat #{{ $globalRank }}</span>
                                        <h4 class="card-title mb-2">{{ $post->title }}</h4>
                                        <p class="card-text text-muted small mb-1">
                                            Kategori: {{ $post->category }} | Penulis: {{ $post->writer }}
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
        
        {{-- PAGINATION MANUAL --}}
        <div class="row justify-content-center my-5">
            <div class="col-lg-10">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        @for ($i = 1; $i <= $totalPages; $i++)
                            <li class="page-item @if ($i == $currentPage) active @endif">
                                <a class="page-link" href="{{ route('popular', ['page' => $i]) }}"> Page {{ $i }}</a>
                            </li>
                        @endfor
                    </ul>
                </nav>
            </div>
        </div>
        
    @else
        <div class="alert alert-info text-center mt-5" role="alert">
            Belum ada data populer yang tersedia.
        </div>
    @endif
    
@endsection