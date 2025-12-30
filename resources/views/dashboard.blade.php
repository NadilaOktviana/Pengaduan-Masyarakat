@extends('layouts.layout')

@section('content')
    <!-- Left Content -->
    <div class="w-1/2 flex flex-col justify-center px-16 text-white">
        <h1 class="text-5xl font-bold mb-6">Pengaduan Masyarakat</h1>
        <p class="text-lg mb-8">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eligendi perspiciatis aut pariatur
            doloremque laborum quis in praesentium at, recusandae obcaecati dicta accusantium
            delectus asperiores illum minima veritatis iure quidem amet rerum fugit quaerat illo!
        </p>
        <a class="btn btn-dark px-6 py-2" href="{{ route('login') }}">
            BERGABUNG
        </a>
    </div>

    <!-- Right Content (Image Section) -->
    <div class="w-1/2 flex items-center justify-center bg-white opacity-50">
        <img src="{{ url('asset/foto depan.jpg') }}"
             alt="Gambar Pengaduan"
             class="w-full h-full object-cover">
    </div>
    </div>

    <div class="floating-buttons">
        <a href="/"><i class="fa-solid fa-user"></i></a>
        <a href="#"><i class="fa-solid fa-exclamation"></i></a>
        <a href="#"><i class="fa-solid fa-pen"></i></a>
    </div>
@endsection
