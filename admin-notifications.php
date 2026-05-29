<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireAdmin();

// Récupérer toutes les notifications (pour l'admin)
$conn = getConnection();
$result = $conn->query("SELECT n.*, u.nom, u.prenom FROM notifications n JOIN user u ON n.nin = u.nin ORDER BY n.date_notification DESC LIMIT 50");
$allNotifications = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Notifications - Administration</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">🕌</div>
      <div class="logo-text">
        <div class="top">HAJJ SANCTUARY</div>
        <div class="sub">Administration</div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <a href="admin-utilisateurs.php" class="nav-item"><span class="nav-icon">👥</span> Utilisateurs</a>
      <a href="admin-tirages.php" class="nav-item"><span class="nav-icon">🎲</span> Tirages</a>
      <a href="admin-resultats.php" class="nav-item"><span class="nav-icon">✅</span> Résultats</a>
      <a href="admin-notifications.php" class="nav-item active"><span class="nav-icon">🔔</span> Notifications</a>
    </nav>
    <div class="sidebar-footer">
      <a href="traitement/logout.php" class="nav-item"><span class="nav-icon">↩</span> Déconnexion</a>
    </div>
  </aside>

  <div class="topbar">
    <h1 style="font-size:18px;margin:0">Notifications Centralisées</h1>
    <div class="topbar-right">
      <div class="admin-avatar"><div class="avatar">AD</div><span>Admin</span></div>
    </div>
  </div>

  <main class="main-content">
    <div class="notif-layout">
      <!-- Formulaire d'envoi -->
      <div class="compose-card">
        <div class="compose-header">Diffuser un nouveau message</div>
        
        <form action="traitement/envoyer-notification.php" method="POST">
          <div class="target-label">Destinataires Cibles</div>
          <div class="targets">
            <label class="target-btn">
              <input type="radio" name="target" value="all" checked> 👥 Tous
            </label>
            <label class="target-btn">
              <input type="radio" name="target" value="validated"> ✅ Validés
            </label>
            <label class="target-btn">
              <input type="radio" name="target" value="pending"> ⏳ En attente
            </label>
          </div>
          
          <div class="content-label">Contenu de la Notification</div>
          <textarea class="compose-textarea" name="message" placeholder="Saisissez votre message" required></textarea>
          
          <div class="compose-actions">
            <button type="submit" class="btn-send">Envoyer le message</button>
          </div>
        </form>
      </div>

      <!-- Historique -->
      <div class="history-header">
        <h2>Historique des envois</h2>
      </div>
      
      <div class="history-list">
        <?php foreach ($allNotifications as $notif): ?>
          <div class="history-item">
            <div class="hist-icon">📢</div>
            <div class="hist-body">
              <div class="hist-title"><?php echo htmlspecialchars(substr($notif['message'], 0, 50)); ?>...</div>
              <div class="hist-preview">À: <?php echo $notif['prenom'] . ' ' . $notif['nom']; ?></div>
              <div class="hist-meta">🕐 <?php echo date('d/m/Y H:i', strtotime($notif['date_notification'])); ?></div>
            </div>
            <div class="hist-stats">
              <span class="status-sent"><?php echo $notif['etat_notification']; ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="page-footer">
      <p>© 2026 Ministère des Affaires Religieuses et des Wakfs.</p>
    </div>
  </main>
</body>
</html>