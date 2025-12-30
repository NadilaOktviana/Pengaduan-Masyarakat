@extends('layouts.layout')

@section('content')
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-black text-white p-4">
                        <h2 class="mb-0 d-flex align-items-center">
                            <i class="fas fa-file-alt me-3"></i>
                            Detail Laporan
                        </h2>
                    </div>
                    <div class="card-body p-4">
                        <div class="info-card bg-light p-4 rounded-4 shadow-sm">
                            <div class="row">
                                @if ($report->image)
                                    <div class="col-md-4">
                                        <div class="position-relative image-wrapper mb-4 mb-md-0">
                                            <img src="{{ asset('storage/' . $report->image) }}" class="img-fluid rounded-4 shadow"
                                                alt="Report Image" data-bs-toggle="modal" data-bs-target="#imageModal" style="width: 100%; max-height: 250px; object-fit: cover;">
                                            <div class="image-overlay" style="background: rgba(0,0,0,0.7);">
                                                <i class="fas fa-search-plus fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-{{ $report->image ? '8' : '12' }}">
                                    <div class="info-item mb-4 ">
                                        <h5 class="text-black mb-3">
                                            <i class="fas fa-tag me-2"></i>Tipe Kejadian
                                        </h5>
                                        <p class="fs-6 mb-0">{{ $report->type }}</p>
                                    </div>
                                    <div class="info-item mb-4">
                                        <h5 class="text-black mb-3">
                                            <i class="fas fa-calendar-alt me-2"></i>Tanggal Kejadian
                                        </h5>
                                        <p class="fs-6 mb-0">{{ $report->created_at->format('d F Y') }}</p>
                                    </div>
                                    <div class="info-item">
                                        <h5 class="text-black mb-3">
                                            <i class="fas fa-align-left me-2"></i>Deskripsi
                                        </h5>
                                        <p class="fs-6 mb-0">{{ $report->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{--bagian comment --}}
                        <div class="comments-section bg-white rounded-4 shadow p-4 mt-4">
                            <h4 class="d-flex align-items-center justify-content-between mb-4"
                                onclick="toggleCommentList()" style="cursor: pointer">
                                <span>
                                    <i class="fas fa-comments text-black me-2"></i>
                                    Diskusi
                                </span>
                                <i class="fas fa-chevron-down transition-transform"></i>
                            </h4>

                            <div id="commentList" class="animate__animated animate__fadeIn" style="display: none;">
                                @if ($report->comments->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="far fa-comment-dots fa-4x text-muted mb-3 pulse-animation"></i>
                                        <p class="text-muted h5">Belum ada diskusi</p>
                                    </div>
                                @else
                                    @foreach ($report->comments as $comment)
                                        <div class="comment-card mb-4">
                                            <div class="d-flex gap-3">
                                                <div class="comment-avatar">
                                                    <div class="rounded-circle bg-black text-white p-3">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                </div>
                                                <div class="comment-content flex-grow-1">
                                                    <div class="bg-light rounded-4 p-4">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <h6 class="text-black mb-0">{{$comment->user->email}}</h6>
                                                            <small class="text-muted">
                                                                {{ $comment->created_at->diffForHumans() }}
                                                            </small>
                                                        </div>
                                                        <p class="mb-0">{{ $comment->comment }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                <div class="add-comment mt-5">
                                    <h5 class="d-flex align-items-center justify-content-between mb-3"
                                        onclick="toggleCommentForm()" style="cursor: pointer">
                                        <span>
                                            <i class="fas fa-plus-circle text-black me-2"></i>
                                            Tambah Komentar
                                        </span>
                                        <i class="fas fa-chevron-down transition-transform"></i>
                                    </h5>
                                    <form id="commentForm" action="{{ route('report.storeComment', $report->id) }}"
                                        method="POST" class="animate__animated animate__fadeIn" style="display: none;">
                                        @csrf
                                        <div class="mb-3">
                                            <textarea name="comment" class="form-control rounded-4" rows="4"
                                                placeholder="Tulis komentar Anda..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-black rounded-pill px-4">
                                            <i class="fas fa-paper-plane me-2"></i>Kirim
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="info-section bg-white rounded-4 p-4">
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
            </div>
        </div>
    </div>

    <style>
        .image-wrapper {
            cursor: pointer;
            overflow: hidden;
            border-radius: 1rem;
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
            color: white;
        }

        .image-wrapper:hover .image-overlay {
            opacity: 1;
        }

        .transition-transform {
            transition: transform 0.3s;
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .comment-card {
            transition: transform 0.3s;
        }

        .comment-card:hover {
            transform: translateY(-5px);
        }

        .guide-item {
            transition: transform 0.3s;
        }

        .guide-item:hover {
            transform: translateX(10px);
        }

        .btn {
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .btn-black {
            background-color: black;
            color: white;
            border: none;
        }

        .btn-black:hover {
            background-color: #333;
        }
    </style>

    <script>
        function toggleCommentList() {
            const list = document.getElementById('commentList');
            const icon = event.currentTarget.querySelector('.fa-chevron-down');
            list.style.display = list.style.display === 'none' ? 'block' : 'none';
            icon.style.transform = list.style.display === 'none' ? 'rotate(0deg)' : 'rotate(180deg)';
        }

        function toggleCommentForm() {
            const form = document.getElementById('commentForm');
            const icon = event.currentTarget.querySelector('.fa-chevron-down');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
            icon.style.transform = form.style.display === 'none' ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    </script>
@endsection
