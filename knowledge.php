<?php
require_once 'config.php';
if (!isLoggedIn()) redirect('login.php');

$articles = $pdo->query("SELECT * FROM knowledge_base WHERE status = 'published' ORDER BY views DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilgi Bankası - Destek Talep</title>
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
        .card-dark{background:var(--card);border:1px solid rgba(255,255,255,0.06);border-radius:14px;padding:20px;margin-bottom:16px;cursor:pointer;transition:all 0.2s}
        .card-dark:hover{border-color:rgba(255,255,255,0.15);transform:translateY(-2px)}
        .menu-toggle{display:none;background:none;border:none;color:#fff;font-size:24px;cursor:pointer}
        @media(max-width:992px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:translateX(0)}.main-content{margin-left:0}.menu-toggle{display:block}}
    </style>
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header"><h2>🎫 Destek Talep</h2><small>v1.0.0</small></div>
        <nav class="sidebar-menu">
            <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="new_ticket.php"><i class="bi bi-plus-circle"></i> Yeni Talep</a>
            <a href="knowledge.php" class="active"><i class="bi bi-book"></i> Bilgi Bankası</a>
            <a href="logout.php" style="margin-top:20px;"><i class="bi bi-box-arrow-left"></i> Çıkış</a>
        </nav>
    </aside>
    <main class="main-content">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
        <h1 style="margin-bottom:30px;"><i class="bi bi-book"></i> Bilgi Bankası</h1>
        <div class="row g-3">
            <?php foreach ($articles as $article): ?>
            <div class="col-md-6">
                <div class="card-dark">
                    <h5 style="font-size:16px;margin-bottom:8px;"><?= sanitize($article['title']) ?></h5>
                    <p style="color:rgba(255,255,255,0.5);font-size:13px;line-height:1.6;"><?= sanitize(substr($article['content'], 0, 150)) ?>...</p>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
                        <span style="background:rgba(59,130,246,0.15);color:#3b82f6;padding:4px 10px;border-radius:6px;font-size:11px;"><?= $article['category'] ?></span>
                        <span style="color:rgba(255,255,255,0.3);font-size:12px;"><i class="bi bi-eye"></i> <?= $article['views'] ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
