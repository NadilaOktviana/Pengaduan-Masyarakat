@extends('layouts.layout')

@section('content')
<style>

</style>


    <div class="container">
        <h2 class="judul">Buat Laporan</h2>
        <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if (Session::get('success'))
                <div class="alert alert-success"> {{ Session::get('success') }} </div>
            @endif
            @if ($errors->any())
                <ul class="alert alert-danger p-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="province">Provinsi</label>
                        <select class="form-control" id="province" name="province" required>
                            <option value="">Pilih Provinsi</option>
                            <!-- Data provinsi akan dimuat melalui JavaScript -->
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="regency">Kota/Kabupaten</label>
                        <select class="form-control" id="regency" name="regency" required>
                            <option value="">Pilih Kota/Kabupaten</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="subdistrict">Kecamatan</label>
                        <select class="form-control" id="subdistrict" name="subdistrict" required>
                            <option value="">Pilih Kecamatan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="village">Desa/Kelurahan</label>
                        <select class="form-control" id="village" name="village" required>
                            <option value="">Pilih Desa/Kelurahan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="report_type">Tipe Laporan</label>
                        <select class="form-control" id="report_type" name="type" required>
                            <option value="">Pilih Tipe Laporan</option>
                            <option value="KEJAHATAN">Kejahatan</option>
                            <option value="PEMBANGUNAN">Pembangunan</option>
                            <option value="SOSIAL">Sosial</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="image">Gambar Pendukung</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="description">Detail Keluhan</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Tuliskan detail keluhan Anda..." required></textarea>
            </div>

            <div class="form-group mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input @error('statement') is-invalid @enderror"
                        name="statement" value="1" required>
                    <small class="form-check-label" for="statement">
                        Saya menyatakan bahwa semua informasi yang saya berikan adalah benar dan akurat.
                    </small>
                    @error('statement')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group mb-0 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>

            </div>
        </form>
        @csrf
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Load provinces
            $.ajax({
                url: 'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json',
                type: 'GET',
                success: function(response) {
                    response.forEach(function(province) {
                        $('#province').append(
                            `<option value="${province.name}" data-id="${province.id}">${province.name}</option>`
                        );
                    });
                },
                error: function() {
                    alert('Gagal memuat data provinsi.');
                }
            });

            $('#province').change(function() {
                const provinceId = $(this).find(':selected').data('id');
                $('#regency').empty().append('<option value="">Pilih Kota/Kabupaten</option>');
                if (provinceId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`,
                        type: 'GET',
                        success: function(response) {
                            response.forEach(function(regency) {
                                $('#regency').append(
                                    `<option value="${regency.name}" data-id="${regency.id}">${regency.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Gagal memuat data kota/kabupaten.');
                        }
                    });
                }
            });

            $('#regency').change(function() {
                const regencyId = $(this).find(':selected').data('id');
                $('#subdistrict').empty().append('<option value="">Pilih Kecamatan</option>');
                if (regencyId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/districts/${regencyId}.json`,
                        type: 'GET',
                        success: function(response) {
                            response.forEach(function(subdistrict) {
                                $('#subdistrict').append(
                                    `<option value="${subdistrict.name}" data-id="${subdistrict.id}">${subdistrict.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Gagal memuat data kecamatan.');
                        }
                    });
                }
            });

            $('#subdistrict').change(function() {
                const subdistrictId = $(this).find(':selected').data('id');
                $('#village').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                if (subdistrictId) {
                    $.ajax({
                        url: `https://www.emsifa.com/api-wilayah-indonesia/api/villages/${subdistrictId}.json`,
                        type: 'GET',
                        success: function(response) {
                            response.forEach(function(village) {
                                $('#village').append(
                                    `<option value="${village.name}">${village.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Gagal memuat data desa/kelurahan.');
                        }
                    });
                }
            });
        });
    </script>
@endsection

@push('styles')
    <style>
        .container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .judul {
            color: #fff;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: bold;
        }

        .btn-primary {
            padding: 10px 20px;
            border-radius: 5px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            color: #fff;
        }
    </style>
@endpush
