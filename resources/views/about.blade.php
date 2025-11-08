@extends('layouts.main')

@section('title', 'About Us')

@section('content')

    <div class="container py-5">
        <div class="row justify-content-center">
            {{-- Menggunakan col-md-8 untuk membatasi lebar kolom konten --}}
            <div class="col-md-10 text-center"> 
                
                <h1 class="mb-5 display-5 fw-bold">About EduFun</h1>

                <p class="fs-5 mb-5 mx-auto" style="max-width: 800px;">
                    EduFun adalah perusahaan pendidikan berbasis teknologi asal Indonesia. EduFun menyediakan layanan akses pendidikan dalam format tulisan berbahasa Indonesia yang disajikan secara online melalui website.
                </p>

                <p class="fs-5 text-secondary mx-auto" style="max-width: 900px;">
                    Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna. EduFun hadir sebagai bentuk revolusi dari pendidikan di Indonesia dengan mengedepankan cara berpikir kritis, logis, rasional, dan sumber pengetahuan sains yang terintegrasi terhadap semua mahasiswa IT di Indonesia. EduFun bercita-cita mencetak generasi Indonesia yang memahami ilmu pengetahuan dan cinta belajar.
                </p>

            </div>
        </div>
    </div>

@endsection