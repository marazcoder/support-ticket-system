<?php
require_once 'config.php';
if (isLoggedIn()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $full_name = sanitize($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($password) < 6) { $error = 'Şifre en az 6 karakter olmalı.'; }
    elseif ($password !== $password2) { $error = 'Şifreler eşleşmiyor.'; }
    else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) { $error = 'Bu e-posta veya kullanıcı adı zaten kayıtlı.'; }
        else {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $full_name]);
            setFlash('success', 'Kayıt başarılı! Giriş yapabilirsiniz.');
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt - Destek Talep Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,#0f172a,#1e293b);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .login-card{background:rgba(255,255,255,0.05);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:40px;width:100%;max-width:420px}
        .header{text-align:center;margin-bottom:30px}
        .header .icon{font-size:48px;margin-bottom:10px}
        .header h1{color:#fff;font-size:22px;margin-bottom:4px}
        .header p{color:rgba(255,255,255,0.4);font-size:13px}
        .form-label{color:rgba(255,255,255,0.6);font-size:13px}
        .form-control{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:10px;padding:12px 16px}
        .form-control:focus{background:rgba(255,255,255,0.12);border-color:#3b82f6;color:#fff;box-shadow:0 0 0 3px rgba(59,130,246,0.2)}
        .btn-login{background:linear-gradient(135deg,#22c55e,#16a34a);border:none;border-radius:10px;padding:12px;font-weight:600;width:100%}
        .btn-login:hover{background:linear-gradient(135deg,#16a34a,#15803d)}
        .links{text-align:center;margin-top:20px;font-size:13px}
        .links a{color:#3b82f6;text-decoration:none}
        .alert{border-radius:10px;font-size:13px}
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <div class="icon">📝</div>
            <h1>Kayıt Ol</h1>
            <p>Yeni bir hesap oluşturun</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label">Ad Soyad</label><input type="text" class="form-control" name="full_name" required></div>
            <div class="mb-3"><label class="form-label">Kullanıcı Adı</label><input type="text" class="form-control" name="username" required></div>
            <div class="mb-3"><label class="form-label">E-posta</label><input type="email" class="form-control" name="email" required></div>
            <div class="mb-3"><label class="form-label">Şifre (min 6 karakter)</label><input type="password" class="form-control" name="password" required></div>
            <div class="mb-3"><label class="form-label">Şifre Tekrar</label><input type="password" class="form-control" name="password2" required></div>
            <button type="submit" class="btn btn-login btn-success">Kayıt Ol</button>
        </form>
        <div class="links">Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a></div>
    </div>
</body>
</html>
