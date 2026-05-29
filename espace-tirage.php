<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireLogin();

$userNin = $_SESSION['user']['nin'];
$tirageActif = getActiveTirage();
$userHistory = getUserDrawHistory($userNin);
$alreadyRegistered = $tirageActif ? isAlreadyRegistered($userNin, $tirageActif['id_tirage']) : false;

// Récupérer les infos utilisateur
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
<title>Participer au Tirage - Espace Pèlerin</title>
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
      <a href="espace-tirage.php" class="nav-item ">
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
    <div class="hero-banner">
      <h1>Tirage au Sort Hajj 2026</h1>
      <p>Inscrivez-vous pour participer au tirage au sort national.</p>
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

    <div class="content-area">
      <div class="form-card">
        <h2>Formulaire d'inscription</h2>
        
        <?php if ($tirageActif): ?>
          <div class="status-badge">
            <span class="status-dot"></span> Inscriptions ouvertes
          </div>
          <div class="info-box">
            ⓘ Période d'inscription : du <?php echo date('d/m/Y', strtotime($tirageActif['date_ouverture_insc'])); ?> au <?php echo date('d/m/Y', strtotime($tirageActif['date_cloture_insc'])); ?>
          </div>
          
          <?php if ($alreadyRegistered): ?>
            <div class="alert alert-success">Vous êtes déjà inscrit à ce tirage !</div>
          <?php else: ?>
            <form action="traitement/inscription-tirage.php" method="POST">
              <div class="form-row">
                <div class="form-group">
                  <label>Nom Complet</label>
                  <input type="text" value="<?php echo $user['prenom'] . ' ' . $user['nom']; ?>" readonly>
                </div>
                <div class="form-group">
                  <label>NIN</label>
                  <input type="text" value="<?php echo $user['nin']; ?>" readonly>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label>Date de naissance</label>
                  <input type="text" value="<?php echo date('d/m/Y', strtotime($user['date_naiss'])); ?>" readonly>
                </div>
                <div class="form-group">
                  <label>Téléphone</label>
                  <input type="text" value="<?php echo $user['tel']; ?>" readonly>
                </div>
              </div>
              <button type="submit" class="btn-tirage" onclick="return confirm('Confirmer votre inscription ?')">S'inscrire au tirage →</button>
            </form>
          <?php endif; ?>
        <?php else: ?>
          <div class="alert alert-error">Aucune inscription ouverte pour le moment.</div>
        <?php endif; ?>
      </div>

      <!-- Historique -->
      <div class="process-card">
        <h3>📜 Historique de mes participations</h3>
        <?php if (empty($userHistory)): ?>
          <p>Aucune participation précédente</p>
        <?php else: ?>
          <?php foreach ($userHistory as $history): ?>
            <div class="process-step">
              <div class="step-circle"><?php echo date('Y', strtotime($history['date_tirage'])); ?></div>
              <div class="step-text">
                <h4>Session Hajj <?php echo date('Y', strtotime($history['date_tirage'])); ?></h4>
                <p>Statut: <span style="color:<?php echo $history['statut'] == 'gagne' ? '#2e7d32' : '#c94a4a'; ?>; font-weight:600;">
                  <?php echo $history['statut'] == 'gagne' ? '✓ SÉLECTIONNÉ' : '✗ Non sélectionné'; ?>
                </span></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="page-footer">
      <p>© 2026 Ministère des Affaires Religieuses et des Wakfs.</p>
    </div>
  </main>
</div>

</body>
</html>