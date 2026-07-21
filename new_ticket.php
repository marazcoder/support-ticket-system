<?php
require_once 'config.php';
if (!isLoggedIn()) redirect('login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $ticketCode = generateTicketCode();

    $stmt = $pdo->prepare("INSERT INTO tickets (ticket_code, subject, message, category, priority, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$ticketCode, $subject, $message, $category, $priority, $_SESSION['user_id']]);

    $ticketId = $pdo->lastInsertId();

    // İlk mesajı ekle
    $stmt = $pdo->prepare("INSERT INTO messages (ticket_id, user_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$ticketId, $_SESSION['user_id'], $message]);

    setFlash('success', 'Talep başarıyla oluşturuldu!');
    redirect("ticket.php?id=$ticketId");
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Talep - Destek Talep Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--bg:#0f172a;--sidebar:#1e293b;--card:rgba(255,255,255,0.03)}
        body{background:var(--bg);color:#fff;font-family:'Segoe UI',sans-serif}
        .sidebar{position:fixed;left:0;top:0;bottom:0;width:260px;background:var(--sidebar);border-right:1px solid rgba(255,255,255,0.06);padding:20px 0;z-index:100}
        .sidebar-header{padding:0 20px 20px;border-bottom:1px solid rgba(255,255,255,0.06)}
        .sidebar-header h2{font-size:18px;margin:0}
        .sidebar-menu{padding:15px 0}
        .sidebar-menu a{display:flex;align-items:center;gap:12px;padding:10px 20px;color:rgba(255,255,255,0.5);text-decoration:none;font-size:14px;border-left:3px solid transparent}
        .sidebar-menu a:hover,.sidebar-menu a.active{color:#fff;background:rgba(255,255,255,0.05);border-left-color:#3b82f6}
        .sidebar-menu a i{font-size:18px;width:20px;text-align:center}
        .main-content{margin-left:260px;padding:30px}
        .card-dark{background:var(--card);border:1px solid rgba(255,255,255,0.06);border-radius:14px;overflow:hidden}
        .form-control,.form-select{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:10px}
        .form-control:focus,.form-select:focus{background:rgba(255,255,255,0.12);border-color:#3b82f6;color:#fff}
        .form-select option{background:#1e293b}
        .form-label{color:rgba(255,255,255,0.6);font-size:13px}
        textarea.form-control{min-height:150px}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);border:none;border-radius:10px;padding:12px 30px}
        .menu-toggle{display:none;background:none;border:none;color:#fff;font-size:24px;cursor:pointer}
        @media(max-width:992px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:translateX(0)}.main-content{margin-left:0}.menu-toggle{display:block}}
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header"><h2>🎫 Destek Talep</h2><small>v1.0.0</small></div>
        <nav class="sidebar-menu">
            <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="new_ticket.php" class="active"><i class="bi bi-plus-circle"></i> Yeni Talep</a>
            <a href="knowledge.php"><i class="bi bi-book"></i> Bilgi Bankası</a>
            <a href="logout.php" style="margin-top:20px;"><i class="bi bi-box-arrow-left"></i> Çıkış</a>
        </nav>
    </aside>
    <main class="main-content">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
        <h1 style="margin-bottom:30px;">Yeni Destek Talebi</h1>

        <?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" style="border-radius:10px;"><?= $flash['msg'] ?><button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="card-dark">
            <div class="card-body p-4">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Konu</label><input type="text" class="form-control" name="subject" placeholder="Talebinizin konusu" required></div>
                        <div class="col-md-6"><label class="form-label">Kategori</label>
                            <select class="form-select" name="category">
                                <option value="genel">Genel</option>
                                <option value="teknik">Teknik Destek</option>
                                <option value="fatura">Fatura</option>
                                <option value="hesap">Hesap</option>
                                <option value="oneri">Öneri</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Öncelik</label>
                            <select class="form-select" name="priority">
                                <option value="dusuk">Düşük</option>
                                <option value="orta" selected>Orta</option>
                                <option value="yuksek">Yüksek</option>
                                <option value="acil">Acil</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Mesajınız</label><textarea class="form-control" name="message" placeholder="Sorununuzu detaylı açıklayın..." required></textarea></div>
                        <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Talep Oluştur</button></div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
