<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - To Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f2f3;
            font-family: Arial, sans-serif;
        }
        .register-container {
            max-width: 400px;
            margin: 60px auto;
            padding: 0 12px;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Register</h3>

            @if($errors->any())
                <div class="alert theme-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn-solid theme-primary w-100">
                    Register
                </button>
            </form>

            <p class="text-center mt-3 mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
