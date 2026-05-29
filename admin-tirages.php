<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireAdmin();

$tirages = getAllTirages();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Configuration Tirage - Administration</title>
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
    <a href="admin-tirages.php" class="nav-item active"><span class="nav-icon">🎲</span> Tirages</a>
    <a href="admin-resultats.php" class="nav-item"><span class="nav-icon">✅</span> Résultats</a>
    <a href="admin-notifications.php" class="nav-item"><span class="nav-icon">🔔</span> Notifications</a>
  </nav>
  <div class="sidebar-footer">
    <a href="traitement/logout.php" class="nav-item"><span class="nav-icon">↩</span> Déconnexion</a>
  </div>
</aside>

<div class="topbar">
  <div class="topbar-title">GESTION DES TIRAGES</div>
  <div class="topbar-right">
    <div class="admin-avatar"><div class="avatar">AD</div><span>Admin</span></div>
  </div>
</div>

<main class="main-content">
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

  <div class="section-label">Module de Gestion des Loteries</div>
  <h1>Configuration du Tirage Annuel</h1>

  <div class="config-main">
    <form action="traitement/parametrage-tirage.php" method="POST">
      <div class="config-section">
        <h2><span>1.</span> NOUVEAU TIRAGE</h2>
        <label class="field-label">Nombre de gagnants</label>
        <input type="number" name="nbr_gagnants" placeholder="Ex: 5000" min="1" required>
        <label class="field-label">Date du tirage</label>
        <input type="date" name="date_tirage" required>
        <label class="field-label">Date d'ouverture des inscriptions</label>
        <input type="date" name="date_ouverture" required>
        <label class="field-label">Date de clôture des inscriptions</label>
        <input type="date" name="date_cloture" required>
      </div>
      <div class="launch-section">
        <button type="submit" class="btn-launch">ENREGISTRER LA CONFIGURATION</button>
      </div>
    </form>
  </div>

  <div class="history-header">
    <h2>Historique des tirages</h2>
  </div>
  
  <div class="table-wrap">
    <div class="table-header">
      <span>Session</span>
      <span>Date tirage</span>
      <span>Inscriptions</span>
      <span>Places</span>
      <span>Statut</span>
      <span>Actions</span>
    </div>
    <?php foreach ($tirages as $tirage): ?>
      <div class="user-row">
        <div><strong>Hajj <?php echo date('Y', strtotime($tirage['date_tirage'])); ?></strong></div>
        <div><?php echo date('d/m/Y', strtotime($tirage['date_tirage'])); ?></div>
        <div>Du <?php echo date('d/m', strtotime($tirage['date_ouverture_insc'])); ?> au <?php echo date('d/m', strtotime($tirage['date_cloture_insc'])); ?></div>
        <div><?php echo $tirage['nbr_gagnants']; ?> places</div>
        <div><span class="status-pill pill-<?php echo $tirage['etat_tirage'] == 'effectue' ? 'verified' : 'pending'; ?>"><?php echo $tirage['etat_tirage']; ?></span></div>
        <div class="actions">
          <?php if ($tirage['etat_tirage'] != 'effectue' && $tirage['date_tirage'] <= date('Y-m-d')): ?>
            <form action="traitement/lancer-tirage.php" method="POST" onsubmit="return confirm('Lancer le tirage maintenant ?')">
              <input type="hidden" name="id_tirage" value="<?php echo $tirage['id_tirage']; ?>">
              <button type="submit" class="btn-validate">🎲 Lancer</button>
            </form>
          <?php else: ?>
            <span class="status-pill pill-<?php echo $tirage['etat_tirage'] == 'effectue' ? 'verified' : 'pending'; ?>">
              <?php echo $tirage['etat_tirage'] == 'effectue' ? 'Tiré' : 'En attente date'; ?>
            </span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="page-footer">
    <p>© 2026 Ministère des Affaires Religieuses et des Wakfs.</p>
  </div>
</main>

</body>
</html>