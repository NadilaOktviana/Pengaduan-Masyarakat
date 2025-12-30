@extends('layouts.layouts')
@section('content')



    <div class="container mt-5">
        @if ($reports->isEmpty())
            <!-- Jika tidak ada laporan -->
            <div class="no-data">
                <p>Belum ada laporan yang Anda buat.</p>
            </div>
        @else
            <!-- Menampilkan laporan -->
            @foreach ($reports as $report)

                <div class="card">
                    <div class="card-header">
                        Laporan : {{ $report->role }} ({{ $report->created_at->format('d M Y') }})
                    </div>
                    <div class="card-body">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="tabContent{{ $report->id }}" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="data-tab-{{ $report->id }}" data-bs-toggle="tab" data-bs-target="#data-{{ $report->id }}" type="button" role="tab" aria-controls="data-{{ $report->id }}" aria-selected="true">Data</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="gambar-tab-{{ $report->id }}" data-bs-toggle="tab" data-bs-target="#gambar-{{ $report->id }}" type="button" role="tab" aria-controls="gambar-{{ $report->id }}" aria-selected="false">Gambar</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="status-tab-{{ $report->id }}" data-bs-toggle="tab" data-bs-target="#status-{{ $report->id }}" type="button" role="tab" aria-controls="status-{{ $report->id }}" aria-selected="false">Status</button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="tabContent{{ $report->id }}">
                            <!-- Data Tab -->
                            <div class="tab-pane fade show active p-3" id="data-{{ $report->id }}" role="tabpanel" aria-labelledby="data-tab-{{ $report->id }}">
                                <p><strong>Deskripsi :</strong> {{ $report->description }}</p>
                                <p><strong>Lokasi :</strong> {{ $report->village }}, {{ $report->subdistrict }}, {{ $report->regency }}, {{ $report->province }}</p>
                            </div>
                            <!-- Gambar Tab -->
                            <div class="tab-pane fade p-3" id="gambar-{{ $report->id }}" role="tabpanel" aria-labelledby="gambar-tab-{{ $report->id }}">
                                @if ($report->image)
                                    <img src="{{ asset('storage/' . $report->image) }}" alt="Gambar Laporan" class="img-fluid rounded">
                                @else
                                    <p>Tidak ada gambar untuk laporan ini.</p>
                                @endif
                            </div>
                            <!-- Status Tab -->
                            <div class="tab-pane fade p-3" id="status-{{ $report->id }}" role="tabpanel" aria-labelledby="status-tab-{{ $report->id }}">
                                <p><strong>Status Voting:</strong>
                                    @if ($report->voting >= 1)
                                        <span class="badge bg-success">Populer ({{ $report->voting }} Votes)</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Diketahui</span>
                                    @endif
                                </p>
                                <p><strong>Jumlah Viewers :</strong> {{ $report->viewers }}</p>
                            </div>
                                <div class="card-body text-center">
                                    <p class="text-danger fw-bold">Apakah Anda yakin ingin menghapus laporan tersebut?</p>
                                    <form action="{{route('report.destroy', $report->id)}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                        </div>
                    </div>
                </div>


            @endforeach
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection
