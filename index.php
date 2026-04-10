<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Perpustakaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    height: 100vh;
    background: linear-gradient(135deg, #cce0ff, #80bfff);
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Floating Glass Card */
.card {
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(20px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    border: none;
    overflow: hidden;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

/* Card Header */
.card-header {
    background: linear-gradient(90deg, #0066ff, #3399ff);
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
    text-align: center;
    padding: 1rem;
    border-bottom: none;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}

/* Inputs */
.form-control {
    border-radius: 50px;
    padding: 0.8rem 1.2rem;
    border: 1px solid rgba(255,255,255,0.3);
    background: rgba(255,255,255,0.2);
    color: #000;
    backdrop-filter: blur(10px);
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #0066ff;
    box-shadow: 0 0 15px rgba(0,102,255,0.5);
    background: rgba(255,255,255,0.3);
}

/* Buttons */
.btn-primary {
    border-radius: 50px;
    padding: 0.75rem;
    font-weight: 600;
    background: linear-gradient(90deg, #0066ff, #3399ff);
    border: none;
    color: #fff;
    transition: all 0.4s;
    box-shadow: 0 5px 15px rgba(0,102,255,0.4);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,102,255,0.6);
}

/* Outline button */
.btn-outline-primary {
    border-radius: 50px;
    border: 2px solid #0066ff;
    color: #0066ff;
    transition: all 0.3s;
}

.btn-outline-primary:hover {
    background: #0066ff;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,102,255,0.5);
}

.text-center a {
    font-size: 0.9rem;
}

.card-body {
    padding: 2rem;
}
</style>
</head>
<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card">
<div class="card-header">📚 Login Perpustakaan</div>
<div class="card-body">
<form action="auth/login.php" method="post">
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-primary w-100 mb-3">Login</button>
</form>
<div class="text-center">
    <a href="register.php" class="btn btn-outline-primary btn-sm">
        Daftar Sebagai Anggota
    </a>
</div>
</div>
</div>
</div>
</div>
</div>

</body>
</html>
