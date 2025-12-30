@extends('layouts.layouts')
@section('content')
    <div class="d-flex justify-content-between">
        <div class="content w-100 p-5
        <div class="card-body" style="flex-grow: 1; background-color: #B06161; color: white; padding: 20px;">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <form class="d-flex mb-3 w-100" role="search" action="{{ route('report.article') }}" method="GET">
                <select id="province" class="form-select" name="province">
                    <option value="">Semua Provinsi</option>
                </select>
                <button id="searchButton" class="btn btn-dark">Search</button>
            </form>

            <!-- Tampilkan laporan dalam bentuk Card -->
            @foreach ($report as $item)
                <div class="card mb-4 shadow-sm" style="max-width: 100%; display: flex; flex-direction: row;">
                    <!-- Gambar Pengaduan di sebelah kiri, Kotak -->
                    <div
                        style="width: 150px; height: 150px; display: flex; justify-content: center; align-items: center; padding: 10px; flex-shrink: 0;">
                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                style="width: 100%; height: 100%; object-fit: cover;" alt="Image">
                        @else
                            <img src="https://via.placeholder.com/150" style="width: 100%; height: 100%; object-fit: cover;"
                                alt="Image placeholder">
                        @endif
                    </div>

                    <!-- Body Card di sebelah kanan, memanjang ke kanan -->
                    <div class="card-body" style="flex-grow: 1;">
                        <h5 class="card-title fw-bold text-primary">
                            <a href="{{ route('report.show', $item->id) }}" class="text-primary">
                                {{ $item->description }}
                            </a>

                        </h5>

                        <!-- Email Pengirim -->
                        <p class="card-text text-muted">
                            {{ $item->user->email ?? 'Email tidak tersedia' }}
                        </p>

                        <!-- Tanggal Kirim -->
                        <p class="card-text text-muted">
                            <i class="far fa-calendar-alt me-2"></i>
                            {{ $item->created_at->format('d F Y') }}
                        </p>

                        <!-- Vote dan Views dalam satu baris -->
                        <div class="d-flex justify-content-start align-items-center">
                            <!-- Vote -->
                            <form action="{{ route('report.vote', $item->id) }}" method="post">
                                @csrf
                                @if (in_array($item->id, session('voted_reports', [])))
                                    <button type="submit" class="me-2">
                                        <i class="fas fa-thumbs-up"></i>
                                    </button>
                                @else
                                    <button type="submit" class="me-2">
                                        <i class="far fa-thumbs-up"></i>
                                    </button>
                                @endif
                            </form>
                            <strong>{{ $item->voting }}</strong>
                            <span class="d-flex align-items-center ms-3">
                                <i class="fas fa-eye me-2"></i> <!-- Ikon view -->
                                <strong>{{ $item->viewers}}</strong>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Jika data kosong -->
            @if ($report->isEmpty())
                <div class="alert alert-warning">
                    <p class="mb-0">Belum ada laporan yang tersedia.</p>
                </div>
            @endif
        </div>

        <!-- Informasi Pembuatan Pengaduan -->
        <div class="card m-5">
            <div class="card-header d-flex align-items-center border-bottom">
                <span class="avatar text-bg-black bg-['#ac0a0a'] fs-5"><i class="fa-solid fa-info"></i></span>
                <div class="ms-3">
                    <h6 class="mb-0 fs-sm">Informasi Pembuatan Pengaduan</h6>
                </div>
            </div>
            <div class="card-body">
                <ol class="ps-2 fs-sm">
                    <li>1. Pengaduan bisa dibuat hanya jika Anda telah membuat akun sebelumnya.</li>
                    <li>2. Keseluruhan data pada pengaduan bernilai <strong>BENAR</strong> dan <strong>DAPAT DIPERTANGGUNG
                            JAWABKAN</strong>.</li>
                    <li>3. Seluruh bagian data perlu diisi.</li>
                    <li>4. Pengaduan Anda akan ditanggapi dalam 2x24 Jam.</li>
                    <li>5. Periksa tanggapan Kami pada Dashboard setelah Anda Login.</li>
                    <li>6. Pembuatan pengaduan dapat dilakukan pada halaman berikut:
                        <a href="{{ route('report.create') }}" class="text-primary">Ikuti Tautan</a>
                    </li>
                </ol>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $.ajax({
                method: "GET",
                url: "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json",
                dataType: "json",

                success: function(response) {
                    let dropdown = $("#province");
                    dropdown.empty();
                    dropdown.append('<option value="" selected disabled>Pilih</option>');
                    response.forEach(function(province) {
                        dropdown.append(
                            `<option value="${province.name}" data-id="${province.id}">${province.name}</option>`
                        );
                    });
                },

                error: function(error) {
                    console.error("Terjadi kesalahan:", error);
                    alert("Gagal memuat data province. Silakan coba lagi.");
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const voteButtons = document.querySelectorAll('.btn-vote');

            voteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const reportId = this.getAttribute('data-id');

                    fetch(`/report/vote/${reportId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => response.))
                        .then(data => {
                            if (data.success) {
                                alert('Vote berhasil!');
                                location.reload();
                            } else {
                                alert('Vote gagal!');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan!');
                        });
                });
            });
        });
    </script>
@endsection


