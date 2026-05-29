<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireLogin();

$userNin = $_SESSION['user']['nin'];
$notifications = getUserNotifications($userNin);
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Notifications - Espace Pèlerin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-layout">
  <!-- SIDEBAR - GARDEZ IDENTIQUE -->
  <aside class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-brand">Ministère du Hajj</div>
      <div class="sidebar-subtitle">Tableau de bord</div>
    </div>
    <nav class="sidebar-nav">
      <a href="espace-profil.php" class="nav-item">
        <span class="nav-icon">👤</span> Mon Profil
      </a>
      <a href="espace-tirage.php" class="nav-item">
        <span class="nav-icon">🎲</span> Participer au tirage
      </a>
      <a href="espace-notifications.php" class="nav-item active">
        <span class="nav-icon">🔔</span> Notifications
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="traitement/logout.php" class="nav-item">
        <span class="nav-icon">↩</span> Déconnexion
      </a>
    </div>
  </aside>

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-left"></div>
    <div class="topbar-right">
      <div class="topbar-user">
        <div class="avatar"><?php echo substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1); ?></div>
        <span><?php echo $user['prenom'] . ' ' . $user['nom']; ?></span>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <main class="main-content">
    <h1>Notifications</h1>
    <p class="subtitle">Restez informé des actualités de votre dossier Hajj</p>

    <div class="notif-list">
      <?php if (empty($notifications)): ?>
        <div class="notif-card">
          <p>Aucune notification pour le moment</p>
        </div>
      <?php else: ?>
        <?php foreach ($notifications as $notif): ?>
          <div class="notif-card">
            <div class="notif-icon-wrap gold">📢</div>
            <div class="notif-body">
              <div class="notif-header">
                <div class="notif-title"><?php echo htmlspecialchars($notif['message']); ?></div>
                <span class="notif-time">
                  <?php 
                    $date = new DateTime($notif['date_notification']);
                    echo $date->format('d/m/Y H:i');
                  ?>
                </span>
              </div>
              <div class="notif-actions">
                <?php if ($notif['etat_notification'] == 'non_lue'): ?>
                  <span class="badge" style="background:#ff9800;color:white;padding:4px 8px;border-radius:4px;">Non lue</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </main>
</div>

</body>
</html>