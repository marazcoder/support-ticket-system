<?php
require_once 'config.php';
if (!isLoggedIn()) redirect('login.php');

$ticketId = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT t.*, u.full_name as user_name, a.full_name as agent_name FROM tickets t JOIN users u ON t.user_id = u.id LEFT JOIN users a ON t.assigned_to = a.id WHERE t.id = ?");
$stmt->execute([$ticketId]);
$ticket = $stmt->fetch();

if (!$ticket || (!isAgent() && $ticket['user_id'] != $_SESSION['user_id'])) {
    redirect('index.php');
}

// Mesaj gönderme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sanitize($_POST['message']);
    $isInternal = isset($_POST['is_internal']) ? 1 : 0;

    if (!empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (ticket_id, user_id, message, is_internal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$ticketId, $_SESSION['user_id'], $message, $isInternal]);

        // Durumu güncelle
        if (isAgent() && $ticket['user_id'] != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("UPDATE tickets SET status = 'yanıtlandı', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$ticketId]);
        }
    }

    // Durum değiştirme
    if (isset($_POST['change_status']) && isAgent()) {
        $stmt = $pdo->prepare("UPDATE tickets SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$_POST['new_status'], $ticketId]);
    }

    redirect("ticket.php?id=$ticketId");
}

// Mesajları getir
$stmt = $pdo->prepare("SELECT m.*, u.full_name, u.role FROM messages m JOIN users u ON m.user_id = u.id WHERE m.ticket_id = ? ORDER BY m.created_at ASC");
$stmt->execute([$ticketId]);
$messages = $stmt->fetchAll();

$priorityColors = ['acil' => 'danger', 'yuksek' => 'warning', 'orta' => 'info', 'dusuk' => 'secondary'];
$statusColors = ['acik' => 'success', 'yanıtlandı' => 'primary', 'kapatıldı' => 'secondary', 'beklemede' => 'warning'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($ticket['subject']) ?> - Destek Talep</title>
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
        .card-dark{background:var(--card);border:1px solid rgba(255,255,255,0.06);border-radius:14px}
        .ticket-header{padding:20px;border-bottom:1px solid rgba(255,255,255,0.06)}
        .ticket-meta{display:flex;gap:12px;flex-wrap:wrap;margin-top:10px}
        .message{padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.04)}
        .message:last-child{border:none}
        .message-author{display:flex;align-items:center;gap:10px;margin-bottom:8px}
        .avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;font-weight:600;font-size:13px;flex-shrink:0}
        .message-name{font-weight:600;font-size:14px}
        .message-role{font-size:11px;color:rgba(255,255,255,0.4)}
        .message-time{color:rgba(255,255,255,0.3);font-size:12px;margin-left:auto}
        .message-text{color:rgba(255,255,255,0.8);font-size:14px;line-height:1.6}
        .message-internal{background:rgba(245,158,11,0.05);border-left:3px solid #f59e0b}
        .reply-box{padding:20px;border-top:1px solid rgba(255,255,255,0.06)}
        .form-control{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:10px}
        .form-control:focus{background:rgba(255,255,255,0.12);border-color:#3b82f6;color:#fff}
        textarea.form-control{min-height:100px}
        .btn{border-radius:8px}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);border:none}
        .badge{font-weight:500;font-size:11px;padding:4px 10px;border-radius:6px}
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
            <a href="knowledge.php"><i class="bi bi-book"></i> Bilgi Bankası</a>
            <?php if (isAgent()): ?>
            <a href="admin_tickets.php"><i class="bi bi-ticket-detailed"></i> Tüm Talepler</a>
            <?php endif; ?>
            <a href="logout.php" style="margin-top:20px;"><i class="bi bi-box-arrow-left"></i> Çıkış</a>
        </nav>
    </aside>
    <main class="main-content">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>

        <div class="mb-3"><a href="index.php" style="color:rgba(255,255,255,0.5);text-decoration:none;font-size:14px;"><i class="bi bi-arrow-left"></i> Dashboard'a Dön</a></div>

        <div class="card-dark mb-4">
            <div class="ticket-header">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <div>
                        <h2 style="font-size:20px;margin-bottom:4px;"><?= sanitize($ticket['subject']) ?></h2>
                        <span style="color:rgba(255,255,255,0.4);font-size:13px;"><?= $ticket['ticket_code'] ?></span>
                    </div>
                    <?php if (isAgent()): ?>
                    <form method="POST" class="d-flex gap-2">
                        <select name="new_status" class="form-select form-select-sm" style="width:auto;background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.15);color:#fff;">
                            <option value="acik" <?= $ticket['status'] === 'acik' ? 'selected' : '' ?>>Açık</option>
                            <option value="beklemede" <?= $ticket['status'] === 'beklemede' ? 'selected' : '' ?>>Beklemede</option>
                            <option value="yanıtlandı" <?= $ticket['status'] === 'yanıtlandı' ? 'selected' : '' ?>>Yanıtlandı</option>
                            <option value="kapatıldı" <?= $ticket['status'] === 'kapatıldı' ? 'selected' : '' ?>>Kapatıldı</option>
                        </select>
                        <button type="submit" name="change_status" class="btn btn-sm btn-outline-light">Güncelle</button>
                    </form>
                    <?php endif; ?>
                </div>
                <div class="ticket-meta">
                    <span class="badge bg-<?= $priorityColors[$ticket['priority']] ?>"><?= ucfirst($ticket['priority']) ?></span>
                    <span class="badge bg-<?= $statusColors[$ticket['status']] ?>"><?= ucfirst($ticket['status']) ?></span>
                    <span style="color:rgba(255,255,255,0.4);font-size:12px;">Açan: <?= sanitize($ticket['user_name']) ?></span>
                    <?php if ($ticket['agent_name']): ?>
                    <span style="color:rgba(255,255,255,0.4);font-size:12px;">Sorumlu: <?= sanitize($ticket['agent_name']) ?></span>
                    <?php endif; ?>
                    <span style="color:rgba(255,255,255,0.3);font-size:12px;"><?= timeAgo($ticket['created_at']) ?></span>
                </div>
            </div>

            <?php foreach ($messages as $msg): ?>
            <div class="message <?= $msg['is_internal'] ? 'message-internal' : '' ?>">
                <div class="message-author">
                    <div class="avatar"><?= strtoupper(substr($msg['full_name'], 0, 1)) ?></div>
                    <div>
                        <span class="message-name"><?= sanitize($msg['full_name']) ?></span>
                        <span class="message-role"><?= $msg['role'] === 'admin' ? 'Admin' : ($msg['role'] === 'agent' ? 'Agent' : 'Kullanıcı') ?></span>
                    </div>
                    <span class="message-time"><?= timeAgo($msg['created_at']) ?></span>
                </div>
                <div class="message-text"><?= nl2br(sanitize($msg['message'])) ?></div>
            </div>
            <?php endforeach; ?>

            <?php if ($ticket['status'] !== 'kapatıldı'): ?>
            <div class="reply-box">
                <form method="POST">
                    <textarea class="form-control mb-3" name="message" placeholder="Yanıtınızı yazın..." required></textarea>
                    <div class="d-flex justify-content-between align-items-center">
                        <?php if (isAgent()): ?>
                        <label style="font-size:13px;color:rgba(255,255,255,0.5);">
                            <input type="checkbox" name="is_internal" value="1" style="margin-right:6px;"> Dahili not (sadece agent'lar görür)
                        </label>
                        <?php else: ?><div></div><?php endif; ?>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Gönder</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
