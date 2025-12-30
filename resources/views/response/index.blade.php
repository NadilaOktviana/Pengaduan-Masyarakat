<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: white;
            background-color: #B06161; /* Warna latar belakang diubah ke #B06161 */
        }
</style>
<body>


    @if (session('logout'))
        <div class="alert alert-success text-center " role="alert">
            {{ session('logout') }}
        </div>
    @endif

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">Pengaduan Masyarakat</a>
            @if (Auth::check())
                <a class="navbar-brand" href="{{ route('logout') }}">Logout</a>
            @endif
        </div>
    </nav>
    <div class="d-flex justify-content-center">
        <div class="card w-75 my-3">
            <div class="m-3 d-flex justify-content-end pt-2">
                <div class="dropdown">
                    <button class="btn btn-success  dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Export (.xlxs)
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li>
                            {{-- <form action="{{ route('report.excel') }}" method="POST" class="dropdown-item">
                            @csrf
                            <button type="submit" class="btn p-0">Semua data</button>
                        </form> --}}

                        </li>
                        <li><button class="dropdown-item btn" href="#" data-bs-toggle="modal"
                                data-bs-target="#modalExport">Berdasarkan Tanggal</button></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Gambar & Pengirim</th>
                            <th scope="col">Lokasi dan Tanggal</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Jumlah Vote</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report as $report)
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <img class="me-3 rounded-circle" src="{{ asset('storage/' . $report->image) }}"
                                            data-bs-toggle="modal" data-bs-target="#imageModal"
                                            data-image="{{ asset('storage/' . $report->image) }}" alt="Gambar"
                                            width="50" height="50">
                                        <p>{{ $report->user->email ?? 'Tidak diketahui' }}</p>
                                    </div>
                                </td>
                                <td>{{ $report['province'] }}, {{ $report->created_at->format('d F Y') }}</td>
                                {{--  membatasi jumlah karakter dalam sebuah string. --}}
                                <td>{{ \Illuminate\Support\Str::limit($report->description, 30) }}</td>
                                <td>{{ collect($report->voting)->count() }}</td>
                                <td class="dropdown">
                                    <form action="{{-- route('response.create', $report->id) --}}" method="GET">
                                        <button
                                            class="btn btn-gray btn-sm dropdown-toggle fw-medium text-primary-emphasis"
                                            type="button" data-bs-toggle="modal" data-bs-target="#tindakLanjutModal"
                                            data-id="{{ $report->id }}" aria-expanded="false">Aksi</button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#">Tindak Lanjut</a></li>
                                        </ul>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- IMAGE --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Detail Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body mb-3 text-center">
                    <img id="modalImage" src="" alt="Detail Gambar" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup
                </div>
            </div>
        </div>
    </div>

    <!-- Tindak Lanjut -->
    <div class="modal fade" id="tindakLanjutModal" tabindex="-1" aria-labelledby="tindakLanjutModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{-- route('response.store') --}}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tindakLanjutModalLabel">Tindak Lanjut Laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="report_id" id="reportId" value="">
                        <div class="mb-3">
                            <label for="response" class="form-label">Pilih Status</label>
                            <select class="form-select" name="response_status" id="response" required>
                                <option value="REJECT">Tolak</option>
                                <option value="ON_PROCESS">Proses Penyelesaian/Perbaikan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Buat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        const imageModal = document.getElementById('imageModal');
        imageModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // Tombol yang membuka modal
            const imageUrl = button.getAttribute('data-image'); // Ambil URL gambar dari atribut data-image
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl; // Setel atribut src gambar di modal
        });

        // Modal Tindak Lanjut
        const tindakLanjutModal = document.getElementById('tindakLanjutModal');
        tindakLanjutModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // Tombol yang membuka modal
            const reportId = button.getAttribute('data-id'); // Ambil ID laporan
            const inputReportId = document.getElementById('reportId');
            inputReportId.value = reportId; // Setel ID laporan ke input tersembunyi
        });
    </script>
</body>

</html>
