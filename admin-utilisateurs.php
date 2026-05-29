<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireAdmin();

$users = getAllUsers();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Utilisateurs - Administration Hajj</title>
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
    <a href="admin-utilisateurs.php" class="nav-item active"><span class="nav-icon">👥</span> Utilisateurs</a>
    <a href="admin-tirages.php" class="nav-item"><span class="nav-icon">🎲</span> Tirages</a>
    <a href="admin-resultats.php" class="nav-item"><span class="nav-icon">✅</span> Résultats</a>
    <a href="admin-notifications.php" class="nav-item"><span class="nav-icon">🔔</span> Notifications</a>
  </nav>
  <div class="sidebar-footer">
    <a href="traitement/logout.php" class="nav-item"><span class="nav-icon">↩</span> Déconnexion</a>
  </div>
</aside>

<div class="topbar">
  <div class="topbar-title">GESTION DES UTILISATEURS - HAJJ</div>
  <div class="topbar-right">
    <div class="admin-avatar">
      <div class="avatar">AD</div>
      <span>Admin</span>
    </div>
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

  <div class="page-header">
    <h1>Registre des Candidats</h1>
    <p>Gérez les demandes de participation</p>
  </div>

  <div class="stats-row">
    <div class="stat-box">
      <div class="label">Total inscrits</div>
      <div class="val"><?php echo count($users); ?></div>
    </div>
    <div class="stat-box">
      <div class="label">En attente</div>
      <div class="val orange"><?php echo count(array_filter($users, function($u) { return $u['etat_compte'] == 'en_attente'; })); ?></div>
    </div>
  </div>

  <div class="table-wrap">
    <div class="table-header">
      <span>Nom du Pèlerin</span>
      <span>NIN</span>
      <span>Statut</span>
      <span>Actions</span>
    </div>
    
    <?php foreach ($users as $user): ?>
      <?php if ($user['role'] == 'admin') continue; ?>
      <div class="user-row">
        <div class="user-info">
          <div class="user-avatar"><?php echo substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1); ?></div>
          <div>
            <div class="user-name"><?php echo $user['prenom'] . ' ' . $user['nom']; ?></div>
            <div class="user-loc"><?php echo $user['email']; ?></div>
          </div>
        </div>
        <div class="nin"><?php echo $user['nin']; ?></div>
        <span class="status-pill pill-<?php echo $user['etat_compte'] == 'actif' ? 'verified' : ($user['etat_compte'] == 'en_attente' ? 'pending' : 'blocked'); ?>">
          <?php echo $user['etat_compte']; ?>
        </span>
        <div class="actions">
          <?php if ($user['etat_compte'] == 'en_attente'): ?>
            <form action="traitement/validation-compte.php" method="POST" style="display:inline;">
              <input type="hidden" name="nin" value="<?php echo $user['nin']; ?>">
              <input type="hidden" name="action" value="valider">
              <button type="submit" class="btn-validate">✓ Valider</button>
            </form>
          <?php endif; ?>
          
          <?php if ($user['etat_compte'] == 'actif'): ?>
            <form action="traitement/validation-compte.php" method="POST" style="display:inline;">
              <input type="hidden" name="nin" value="<?php echo $user['nin']; ?>">
              <input type="hidden" name="action" value="bloquer">
              <button type="submit" class="btn-block" onclick="return confirm('Bloquer cet utilisateur ?')">⊘ Bloquer</button>
            </form>
          <?php endif; ?>
          
          <?php if ($user['etat_compte'] == 'bloque'): ?>
            <form action="traitement/validation-compte.php" method="POST" style="display:inline;">
              <input type="hidden" name="nin" value="<?php echo $user['nin']; ?>">
              <input type="hidden" name="action" value="valider">
              <button type="submit" class="btn-validate">✓ Débloquer</button>
            </form>
          <?php endif; ?>
          
          <form action="traitement/validation-compte.php" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
            <input type="hidden" name="nin" value="<?php echo $user['nin']; ?>">
            <input type="hidden" name="action" value="supprimer">
            <button type="submit" class="btn-delete">🗑</button>
          </form>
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