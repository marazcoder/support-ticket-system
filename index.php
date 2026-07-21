<?php
require_once 'config.php';
if (!isLoggedIn()) redirect('login.php');

$flash = getFlash();
$userId = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// İstatistikler
if (isAgent()) {
    $stats['open'] = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'acik'")->fetchColumn();
    $stats['pending'] = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'beklemede'")->fetchColumn();
    $stats['answered'] = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'yanıtlandı'")->fetchColumn();
    $stats['closed'] = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'kapatıldı'")->fetchColumn();
    $tickets = $pdo->query("SELECT t.*, u.full_name as user_name FROM tickets t JOIN users u ON t.user_id = u.id ORDER BY FIELD(t.priority, 'acil','yuksek','orta','dusuk'), t.created_at DESC LIMIT 20")->fetchAll();
} else {
    $stats['open'] = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'acik'");
    $stats['open']->execute([$userId]); $stats['open'] = $stats['open']->fetchColumn();
    $stats['pending'] = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'beklemede'");
    $stats['pending']->execute([$userId]); $stats['pending'] = $stats['pending']->fetchColumn();
    $stats['answered'] = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'yanıtlandı'");
    $stats['answered']->execute([$userId]); $stats['answered'] = $stats['answered']->fetchColumn();
    $stats['closed'] = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE user_id = ? AND status = 'kapatıldı'");
    $stats['closed']->execute([$userId]); $stats['closed'] = $stats['closed']->fetchColumn();
    $stmt = $pdo->prepare("SELECT t.*, u.full_name as user_name FROM tickets t JOIN users u ON t.user_id = u.id WHERE t.user_id = ? ORDER BY t.created_at DESC");
    $stmt->execute([$userId]); $tickets = $stmt->fetchAll();
}

$priorityColors = ['acil' => 'danger', 'yuksek' => 'warning', 'orta' => 'info', 'dusuk' => 'secondary'];
$statusColors = ['acik' => 'success', 'yanıtlandı' => 'primary', 'kapatıldı' => 'secondary', 'beklemede' => 'warning'];
$categories = ['genel' => 'Genel', 'teknik' => 'Teknik', 'fatura' => 'Fatura', 'hesap' => 'Hesap', 'oneri' => 'Öneri'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Destek Talep Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--bg:#0f172a;--sidebar:#1e293b;--card:rgba(255,255,255,0.03)}
        body{background:var(--bg);color:#fff;font-family:'Segoe UI',sans-serif}
        .sidebar{position:fixed;left:0;top:0;bottom:0;width:260px;background:var(--sidebar);border-right:1px solid rgba(255,255,255,0.06);padding:20px 0;z-index:100}
        .sidebar-header{padding:0 20px 20px;border-bottom:1px solid rgba(255,255,255,0.06)}
        .sidebar-header h2{font-size:18px;margin:0}
        .sidebar-header small{color:rgba(255,255,255,0.4);font-size:11px}
        .sidebar-menu{padding:15px 0}
        .sidebar-menu a{display:flex;align-items:center;gap:12px;padding:10px 20px;color:rgba(255,255,255,0.5);text-decoration:none;font-size:14px;border-left:3px solid transparent}
        .sidebar-menu a:hover,.sidebar-menu a.active{color:#fff;background:rgba(255,255,255,0.05);border-left-color:#3b82f6}
        .sidebar-menu a i{font-size:18px;width:20px;text-align:center}
        .main-content{margin-left:260px;padding:30px}
        .page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
        .page-header h1{font-size:24px}
        .stat-card{background:var(--card);border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:20px}
        .stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px}
        .stat-value{font-size:24px;font-weight:700}
        .stat-label{color:rgba(255,255,255,0.4);font-size:12px;text-transform:uppercase}
        .card-dark{background:var(--card);border:1px solid rgba(255,255,255,0.06);border-radius:14px;overflow:hidden}
        .card-header{background:transparent;border-bottom:1px solid rgba(255,255,255,0.06);padding:16px 20px;font-weight:600;display:flex;justify-content:space-between;align-items:center}
        .table-dark{--bs-table-bg:transparent;--bs-table-border-color:rgba(255,255,255,0.06)}
        .table-dark th{color:rgba(255,255,255,0.4);font-size:11px;text-transform:uppercase}
        .badge{font-weight:500;font-size:11px;padding:4px 10px;border-radius:6px}
        .btn{border-radius:8px}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);border:none}
        .menu-toggle{display:none;background:none;border:none;color:#fff;font-size:24px;cursor:pointer}
        @media(max-width:992px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:translateX(0)}.main-content{margin-left:0}.menu-toggle{display:block}}
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header"><h2>🎫 Destek Talep</h2><small>v1.0.0</small></div>
        <nav class="sidebar-menu">
            <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="new_ticket.php"><i class="bi bi-plus-circle"></i> Yeni Talep</a>
            <a href="knowledge.php"><i class="bi bi-book"></i> Bilgi Bankası</a>
            <?php if (isAgent()): ?>
            <a href="admin_tickets.php"><i class="bi bi-ticket-detailed"></i> Tüm Talepler</a>
            <a href="users.php"><i class="bi bi-people"></i> Kullanıcılar</a>
            <?php endif; ?>
            <a href="logout.php" style="margin-top:20px;"><i class="bi bi-box-arrow-left"></i> Çıkış</a>
        </nav>
    </aside>
    <main class="main-content">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>

        <div class="page-header">
            <h1>Hoş geldin, <?= sanitize($_SESSION['full_name']) ?></h1>
            <a href="new_ticket.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Yeni Talep</a>
        </div>

        <?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" style="border-radius:10px;"><?= $flash['msg'] ?><button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon" style="background:rgba(34,197,94,0.15);color:#22c55e"><i class="bi bi-folder-open"></i></div><div class="stat-value" style="color:#22c55e"><?= $stats['open'] ?></div><div class="stat-label">Açık</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon" style="background:rgba(245,158,11,0.15);color:#f59e0b"><i class="bi bi-hourglass-split"></i></div><div class="stat-value" style="color:#f59e0b"><?= $stats['pending'] ?></div><div class="stat-label">Beklemede</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon" style="background:rgba(59,130,246,0.15);color:#3b82f6"><i class="bi bi-check-circle"></i></div><div class="stat-value" style="color:#3b82f6"><?= $stats['answered'] ?></div><div class="stat-label">Yanıtlandı</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon" style="background:rgba(148,163,184,0.15);color:#94a3b8"><i class="bi bi-archive"></i></div><div class="stat-value"><?= $stats['closed'] ?></div><div class="stat-label">Kapatıldı</div></div></div>
        </div>

        <div class="card-dark">
            <div class="card-header"><span>Son Talepler</span><span style="color:rgba(255,255,255,0.4);font-size:12px;"><?= count($tickets) ?> talep</span></div>
            <div class="card-body p-0">
                <table class="table table-dark mb-0">
                    <thead><tr><th>#</th><th>Konu</th><th>Kategori</th><th>Öncelik</th><th>Durum</th><th>Tarih</th></tr></thead>
                    <tbody>
                        <?php foreach ($tickets as $t): ?>
                        <tr style="cursor:pointer" onclick="location.href='ticket.php?id=<?= $t['id'] ?>'">
                            <td><strong style="color:#3b82f6"><?= $t['ticket_code'] ?></strong></td>
                            <td><?= sanitize($t['subject']) ?></td>
                            <td><span class="badge bg-dark"><?= $categories[$t['category']] ?? $t['category'] ?></span></td>
                            <td><span class="badge bg-<?= $priorityColors[$t['priority']] ?>"><?= ucfirst($t['priority']) ?></span></td>
                            <td><span class="badge bg-<?= $statusColors[$t['status']] ?>"><?= ucfirst($t['status']) ?></span></td>
                            <td style="color:rgba(255,255,255,0.4);font-size:13px;"><?= timeAgo($t['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
