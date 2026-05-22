<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SISTEM SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; padding: 50px 40px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); width: 100%; max-width: 420px; }
        .form-control { background: #f8fafc; border: 2px solid #e2e8f0; padding: 14px; font-weight: 600; font-size: 14px; border-radius: 10px; }
        .form-control:focus { border-color: #4e73df; box-shadow: none; }
        .btn-login { background: #4e73df; color: white; padding: 14px; font-weight: 800; border-radius: 10px; width: 100%; letter-spacing: 1px; transition: all 0.3s; border: none; }
        .btn-login:hover { background: #224abe; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-5">
            <div style="width: 70px; height: 70px; background: rgba(78, 115, 223, 0.1); color: #4e73df; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 15px auto;"><i class="fa-solid fa-graduation-cap"></i></div>
            <h4 style="font-weight: 800; color: #1e293b;">PORTAL SIAKAD</h4>
            <p style="font-size: 13px; color: #64748b; font-weight: 600;">Silakan masukkan kredensial Anda</p>
        </div>
        <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label style="font-size: 11px; font-weight: 800; color: #858796; margin-bottom: 8px;">NOMOR INDUK MAHASISWA</label>
                <input type="text" class="form-control" placeholder="Contoh: 2026-ATMI-04" required>
            </div>
            <div class="mb-5">
                <label style="font-size: 11px; font-weight: 800; color: #858796; margin-bottom: 8px;">KATA SANDI</label>
                <input type="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">MASUK DASHBOARD <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i></button>
        </form>
    </div>
</body>
</html>