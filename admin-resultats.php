<?php
require_once 'includes/config.php';
require_once 'includes/session.php';
requireAdmin();

$tirages = getAllTirages();
$selectedTirage = isset($_GET['id_tirage']) ? $_GET['id_tirage'] : ($tirages[0]['id_tirage'] ?? 0);
$resultats = $selectedTirage ? getTirageResults($selectedTirage) : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Résultats 2027 - Administration</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- SIDEBAR - GARDEZ IDENTIQUE -->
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
      <a href="admin-resultats.php" class="nav-item active"><span class="nav-icon">✅</span> Résultats</a>
      <a href="admin-notifications.php" class="nav-item"><span class="nav-icon">🔔</span> Notifications</a>
    </nav>
    <div class="sidebar-footer">
      <a href="traitement/logout.php" class="nav-item"><span class="nav-icon">↩</span> Déconnexion</a>
    </div>
  </aside>

  <div class="topbar">
    <div style="display:flex;align-items:center;gap:12px">
      <strong>RÉSULTATS OFFICIELS</strong>
      <select onchange="window.location.href='?id_tirage='+this.value">
        <?php foreach ($tirages as $t): ?>
          <option value="<?php echo $t['id_tirage']; ?>" <?php echo $selectedTirage == $t['id_tirage'] ? 'selected' : ''; ?>>
            Hajj <?php echo date('Y', strtotime($t['date_tirage'])); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="topbar-right">
      <div class="admin-avatar"><div class="avatar">AD</div><span>Admin</span></div>
    </div>
  </div>

  <main class="main-content">
    <div class="page-header">
      <h1>Liste des pèlerins sélectionnés</h1>
    </div>

    <div class="content-layout">
      <div class="results-list">
        <?php if (empty($resultats)): ?>
          <p>Aucun résultat pour ce tirage</p>
        <?php else: ?>
          <?php $i = 1; foreach ($resultats as $resultat): ?>
            <div class="result-card">
              <div class="result-num"><?php echo sprintf('%02d', $i++); ?></div>
              <div class="result-info">
                <div class="result-name"><?php echo htmlspecialchars($resultat['prenom'] . ' ' . $resultat['nom']); ?></div>
                <div class="result-location">📍 NIN: <?php echo $resultat['nin']; ?></div>
              </div>
              <div class="result-id">
                <div class="id-label">ID Dossier</div>
                <div class="id-val">#HJ-<?php echo $resultat['id_resultat']; ?></div>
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
</body>
</html>