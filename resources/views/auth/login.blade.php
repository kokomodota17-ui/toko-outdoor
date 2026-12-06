<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Basecamp Gear Outdoor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white text-center py-3" style="background-color: #1b4332;">
                    <h5 class="mb-0 fw-bold">BASECAMP GEAR</h5>
                    <small>Sistem Informasi Toko Outdoor</small>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif
                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@outdoor.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="password123" required>
                        </div>
                        <button type="submit" class="btn w-100 text-white mb-3" style="background-color: #2d6a4f;">Masuk</button>
                    </form>
                    <div class="text-center small">
                        Belum punya akun Customer? <a href="{{ route('register') }}">Daftar di sini</a>
                    </div>
                    <hr>
                    <div class="small text-muted">
                        <strong>Akun Demo (Password: password123):</strong><br>
                        • Admin: <code>admin@outdoor.com</code><br>
                        • Kasir: <code>kasir@outdoor.com</code><br>
                        • Customer: <code>customer@outdoor.com</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>