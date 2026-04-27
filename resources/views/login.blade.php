<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-color: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            background: #ffffff;
            overflow: hidden;
        }
        .login-sidebar {
            background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-area {
            padding: 3rem;
        }
        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 10px;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #10b981;
            background-color: #ffffff;
        }
        .btn-success {
            background-color: #10b981;
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-success:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="card login-card">
                    <div class="row g-0">
                        <div class="col-md-5 login-sidebar d-none d-md-flex">
                            <i class="bi bi-hdd-network text-success" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                            <h2 class="fw-bold mb-3">NetManage</h2>
                            <p class="text-white-50">Sistem pengelolaan perangkat jaringan modern yang dirancang untuk efisiensi dan kecepatan.</p>
                        </div>
                        <div class="col-md-7 login-form-area">
                            <h4 class="fw-bold mb-1">Selamat Datang 👋</h4>
                            <p class="text-muted mb-4 small">Silakan masuk ke akun Anda.</p>

                            <form action="{{ route('proses.login') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold text-dark">Username</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="username"
                                        name="username"
                                        placeholder="Ketik username Anda"
                                        required
                                    >
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold text-dark">Password</label>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        placeholder="Ketik password Anda"
                                    >
                                    <div class="form-text text-muted mt-2 small">
                                        *password diisi bebas aja karna tidak ada validasi
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    Masuk ke Dashboard
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
