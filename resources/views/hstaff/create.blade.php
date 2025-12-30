<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content-wrapper {
            max-width: 800px;
            width: 100%;
            margin-top: 50px;
        }

        .card {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            /* Menambahkan jarak antar card */
        }

        .card-header {
            background-color: #475355;
            color: #fff;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .card-body {
            padding: 20px;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-primary {
            background-color: #475355;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #8b0000;
        }

        .btn-warning {
            color: #fff;
            border: none;
        }

        .btn-danger {
            color: #fff;
            border: none;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }

        .btn-group button {
            margin-right: 5px;
        }

        .floating-buttons {
            position: absolute;
            top: 30%;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .floating-buttons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background-color: #ffffff;
            color: #475355;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .floating-buttons a:hover {
            background-color: #475355;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Tabel Daftar Staff -->
        <div class="card shadow-sm">
            <div class="card-header text-center">
                Daftar Staff
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="staffTable">
                            @foreach ($staffs as $staff)
                                <tr>
                                    <td>{{ $staff->email }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <form action="{{ route('staff.resetPassword', $staff) }}" method="POST"
                                                class="me-2">
                                                @csrf
                                                <button class="btn btn-warning btn-sm">
                                                    <i class="fas fa-key me-1"></i> Reset Password
                                                </button>
                                            </form>
                                            <form action="{{ route('staff.destroy', $staff) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Tambah Staff -->
        <div class="card shadow-sm">
            <div class="card-header text-center">
                Tambah Staff
            </div>
            <div class="card-body">
                <form action="{{ route('staff.store') }}" method="POST" id="staffForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
        <div class="floating-buttons gap-4">
            <a href="{{ route('staff.index') }}" class="btn btn-primary">
                <i class="fa-solid fa-exclamation"></i>
            </a>
        </div>
    </div>
    </div>

    @push('script')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
        <script>
            $(document).ready(function() {
                // Fetch provinces from API
                $.ajax({
                    url: 'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json',
                    type: 'GET',
                    success: function(response) {
                        console.log('Provinces:', response); // Debugging
                        response.forEach(function(province) {
                            $('#province').append( <
                                option value = "${province.name}"
                                data - id = "${province.id}" > $ {
                                    province.name
                                } < /option>
                            );
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Failed to fetch provinces:', error);
                    }
                });
            });
        </script>
    @endpush
</body>

</html>
