<?php 
session_start(); 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | AVIDA Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 40px;
            padding: 60px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .brand-logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0369a1;
            letter-spacing: -1px;
            margin-bottom: 5px;
        }
        .brand-logo span { color: #0ea5e9; }
        .form-control {
            border-radius: 15px;
            padding: 14px 20px;
            border: 1px solid #e2e8f0;
            background: rgba(255, 255, 255, 0.5);
            margin-bottom: 20px;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
            border-color: #0ea5e9;
        }
        .btn-login {
            background: #0ea5e9;
            color: white;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s;
            box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.4);
        }
        .btn-login:hover {
            background: #0284c7;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.4);
        }
        .footer-text {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <div class="brand-logo">AVIDA<span>.</span></div>
    <p class="text-muted mb-5 fw-semibold">Discover Indonesia's Hidden Gems</p>
    
    <form method="POST" action="login_proses.php">
        <div class="text-start mb-1">
            <label class="small fw-bold text-dark ms-2 mb-1">Username</label>
        </div>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
        
        <div class="text-start mb-1">
            <label class="small fw-bold text-dark ms-2 mb-1">Password</label>
        </div>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        
        <button type="submit" name="login" class="btn btn-login mt-2">Masuk Sekarang</button>
    </form>

    <div class="footer-text">
        Belum punya akun? Hubungi Admin.
    </div>
</div>

</body>
</html>