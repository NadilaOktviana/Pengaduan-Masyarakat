<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jumlah Pengaduan dan Tanggapan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 50px;
        }

        .floating-buttons {
            position: fixed;
            bottom: 20px;
            right: 20px;
        }

        .floating-buttons button {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            padding: 15px;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }

        .floating-buttons button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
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

    <div class="container">
        <h1 class="text-center mb-5">Jumlah Pengaduan dan Tanggapan</h1>
        <canvas id="myChart" width="400" height="185"></canvas>
    </div>

    <div class="floating-buttons gap-4">
        <a href="{{ route('staff.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-exclamation"></i> Manage Staff
        </a>
    </div>


    <div id="chartData"
         data-report-count="{{ $reportCount }}"
         data-response-count="{{ $responseCount }}">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil data dari elemen HTML
            const chartData = document.getElementById('chartData');
            const reportCount = parseInt(chartData.getAttribute('data-report-count')) || 0;
            const responseCount = parseInt(chartData.getAttribute('data-response-count')) || 0;

            // Konfigurasi data Chart.js
            const ctx = document.getElementById('myChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Pengaduan', 'Tanggapan'],
                    datasets: [{
                        label: 'Jumlah',
                        data: [reportCount, responseCount],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(255, 99, 132, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
