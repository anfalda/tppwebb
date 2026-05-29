<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireLogin();

$userNin = $_SESSION['user']['nin'];

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM user WHERE nin = ?");
$stmt->bind_param("s", $userNin);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon Profil - Espace Pèlerin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-layout">
  <aside class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-brand">Ministère du Hajj</div>
      <div class="sidebar-subtitle">Tableau de bord</div>
    </div>
    <nav class="sidebar-nav">
      <a href="espace-profil.php" class="nav-item active">
        <span class="nav-icon">👤</span> Mon Profil
      </a>
      <a href="espace-tirage.php" class="nav-item">
        <span class="nav-icon">🎲</span> Participer au tirage
      </a>
      <a href="espace-notifications.php" class="nav-item">
        <span class="nav-icon">🔔</span> Notifications
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="traitement/logout.php" class="nav-item">
        <span class="nav-icon">↩</span> Déconnexion
      </a>
    </div>
  </aside>

  <div class="topbar">
    <div class="topbar-left"></div>
    <div class="topbar-right">
      <div class="topbar-user">
        <div class="avatar"><?php echo substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1); ?></div>
        <span><?php echo $user['prenom'] . ' ' . $user['nom']; ?></span>
      </div>
    </div>
  </div>

  <main class="main-content">
    <div class="page-header">
      <div>
        <h1>Mon Profil</h1>
        <p>Consultez et gérez vos informations personnelles</p>
      </div>
    </div>

    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <div class="profile-layout">
      <div class="profile-main">
        <div class="profile-card">
          <div class="card-header">
            <h3>Informations Personnelles</h3>
            <span class="dossier-badge"><?php echo $user['etat_compte']; ?></span>
          </div>
          <div class="info-grid">
            <div class="info-item">
              <label>Nom Complet</label>
              <div class="value"><?php echo $user['prenom'] . ' ' . $user['nom']; ?></div>
            </div>
            <div class="info-item">
              <label>NIN</label>
              <div class="value"><?php echo $user['nin']; ?></div>
            </div>
            <div class="info-item">
              <label>Date de Naissance</label>
              <div class="value"><?php echo date('d/m/Y', strtotime($user['date_naiss'])); ?></div>
            </div>
            <div class="info-item full">
              <label>Adresse</label>
              <div class="value"><?php echo $user['adresse']; ?></div>
            </div>
          </div>
        </div>

        <div class="profile-card">
          <h3>Coordonnées</h3>
          <div class="contact-grid">
            <div class="contact-item">
              <span class="contact-icon">✉️</span>
              <div class="contact-info">
                <label>Email</label>
                <span><?php echo $user['email']; ?></span>
              </div>
            </div>
            <div class="contact-item">
              <span class="contact-icon">📞</span>
              <div class="contact-info">
                <label>Téléphone</label>
                <span><?php echo $user['tel']; ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="page-footer">
      <p>© 2026 Ministère des Affaires Religieuses et des Wakfs. Portail du Pèlerin.</p>
    </div>
  </main>
</div>

</body>
</html>