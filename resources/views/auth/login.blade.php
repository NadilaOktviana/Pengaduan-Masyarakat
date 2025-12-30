<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Masyarakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: white;
            background-color: #B06161; /* Warna latar belakang diubah ke #B06161 */
        }

        .floating-buttons {
            position: fixed;
            right: 20px;
            bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .floating-buttons a {
            background: #3C3D37;
            color: white;
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="flex h-screen">
        <!-- Form Login Section -->
        @if (Session('success'))
            <div class="alert alert-success"> {{ Session('success') }}</div>
        @endif

        @if (Session('failed'))
            <div class="alert alert-danger">{{ Session('failed') }}</div>
        @endif
        
        @if (Session::get('logout'))
            <div class="alert alert-primary">{{ Session('logout') }}</div>
        @endif



        <div class="w-1/2 flex flex-col justify-center px-16 text-white">
            <h1 class="text-5xl font-bold mb-6">Login</h1>
            <!-- bagian form-->
            <form action="{{ route('login.form') }}" method="POST" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-toggle">
                        <input type="password" name="password" id="password" class="form-control" required>
                        <span class="toggle-password" onclick="showPassword()" id="toggleIcon">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                    {{-- <small class="text-muted"><a href="{{ route('password.request') }}">Lupa password?</a></small> --}}
                </div>

                <div id="confirm-password-section" class="form-group d-none">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>

                <button type="submit" name="action" value="login" class="btn btn-primary btn-login">Login</button>
                <button type="submit" name="action" value="register" class="btn text-primary btn-register mt-2">Register</button>
            </form>
        </div>

        <!-- Image Section -->
        <div class="w-1/2 flex items-center justify-center bg-white opacity-50">
            <img src="{{ url('asset/foto depan.jpg') }}" alt="Gambar Pengaduan" class="w-full h-full object-cover">
        </div>
    </div>



    <script>
        const registerButton = document.querySelector('button[value="register"]');
        const loginButton = document.querySelector('button[value="login"]');
        const confirmPasswordSection = document.getElementById('confirm-password-section');

        // Show Confirm Password only for Register
        registerButton.addEventListener('click', function () {
            confirmPasswordSection.classList.remove('d-none');
        });

        loginButton.addEventListener('click', function () {
            confirmPasswordSection.classList.add('d-none');
        });

        function showPassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon').querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'bi bi-eye';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'bi bi-eye-slash';
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
</body>

</html>
