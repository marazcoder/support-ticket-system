<?php
require_once 'config.php';
if (isLoggedIn()) redirect('index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password']) && $user['status'] === 'active') {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        redirect('index.php');
    } else {
        $error = 'Geçersiz e-posta veya şifre.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş - Destek Talep Sistemi</title>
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
        .btn-login{background:linear-gradient(135deg,#3b82f6,#2563eb);border:none;border-radius:10px;padding:12px;font-weight:600;width:100%}
        .btn-login:hover{background:linear-gradient(135deg,#2563eb,#1d4ed8)}
        .links{text-align:center;margin-top:20px;font-size:13px}
        .links a{color:#3b82f6;text-decoration:none}
        .demo-info{margin-top:20px;padding:12px;background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.2);border-radius:10px;color:rgba(255,255,255,0.6);font-size:12px}
        .demo-info strong{color:#3b82f6}
        .alert{border-radius:10px;font-size:13px}
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <div class="icon">🎫</div>
            <h1>Destek Talep Sistemi</h1>
            <p>Hesabınıza giriş yapın</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label">E-posta</label><input type="email" class="form-control" name="email" required></div>
            <div class="mb-3"><label class="form-label">Şifre</label><input type="password" class="form-control" name="password" required></div>
            <button type="submit" class="btn btn-login btn-primary">Giriş Yap</button>
        </form>
        <div class="links">Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></div>
        <div class="demo-info"><strong>Demo:</strong> admin@example.com / password</div>
    </div>
</body>
</html>
