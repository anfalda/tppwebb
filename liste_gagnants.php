<?php
require_once 'includes/config.php';
require_once 'includes/session.php';

$id_tirage = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id_tirage) {
    header('Location: resultats.php');
    exit();
}

$conn = getConnection();

// Récupérer le tirage
$tirage_stmt = $conn->prepare("SELECT * FROM tirage WHERE id_tirage = ?");
$tirage_stmt->bind_param("i", $id_tirage);
$tirage_stmt->execute();
$tirage = $tirage_stmt->get_result()->fetch_assoc();

if (!$tirage) {
    header('Location: resultats.php');
    exit();
}

// Nombre d'inscrits (candidats)
$inscrits_count = $conn->query("SELECT COUNT(*) as total FROM inscrits WHERE id_tirage = $id_tirage")->fetch_assoc()['total'];

// Nombre de gagnants
$gagnants_count = $conn->query("SELECT COUNT(*) as total FROM resultats WHERE id_tirage = $id_tirage")->fetch_assoc()['total'];

// Recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_condition = "";
if (!empty($search)) {
    $search_condition = "AND (u.nom LIKE '%$search%' OR u.prenom LIKE '%$search%' OR u.nin LIKE '%$search%')";
}

// Si le tirage a eu lieu, on affiche les gagnants ; sinon on affiche les inscrits
$is_done = ($tirage['etat_tirage'] == 'effectue');

if ($is_done) {
    $query = "SELECT u.nom, u.prenom, u.nin FROM resultats r JOIN user u ON r.nin = u.nin WHERE r.id_tirage = $id_tirage $search_condition ORDER BY u.nom, u.prenom";
} else {
    $query = "SELECT u.nom, u.prenom, u.nin FROM inscrits i JOIN user u ON i.nin = u.nin WHERE i.id_tirage = $id_tirage $search_condition ORDER BY u.nom, u.prenom";
}
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?php echo $is_done ? "Gagnants" : "Participants"; ?> - Hajj <?php echo date('Y', strtotime($tirage['date_tirage'])); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
  <div class="nav-logo"><div class="ar">وزارة الشؤون الدينية والأوقاف</div></div>
  <div class="nav-links">
    <a href="index.php">Accueil</a>
    <a href="informations.php">Informations</a>
    <a href="resultats.php">Résultats</a>
    <a href="connexion.php">Connexion</a>
    <a href="inscription.php" class="btn-inscription">Inscription</a>
  </div>
</nav>

<main style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
  <div class="sessions-card" style="background: white;">
    <div class="sessions-header">
      <h3>
        <?php echo $is_done ? "Liste des gagnants" : "Liste des participants"; ?>  
        – Hajj <?php echo date('Y', strtotime($tirage['date_tirage'])); ?>
      </h3>
      <div>
        <span style="background: var(--gray-light); padding: 4px 10px; border-radius: 20px; margin-right: 10px;">
          📊 <?php echo $inscrits_count; ?> inscrits
        </span>
        <?php if ($is_done): ?>
          <span style="background: var(--gold-light); padding: 4px 10px; border-radius: 20px;">
            🏆 <?php echo $gagnants_count; ?> gagnants
          </span>
        <?php endif; ?>
        <a href="resultats.php" style="margin-left: 15px; text-decoration: none;">← Retour</a>
      </div>
    </div>

    <!-- SEARCH BAR -->
    <div style="padding: 20px;">
      <div style="background: var(--gray-light); border-radius: 12px; padding: 16px;">
        <div class="search-label">Recherche</div>
        <div style="display: flex; gap: 12px;">
          <form method="GET" style="display: flex; gap: 12px; width: 100%;">
            <input type="hidden" name="id" value="<?php echo $id_tirage; ?>">
            <input type="text" name="search" placeholder="Nom, prénom ou NIN" value="<?php echo htmlspecialchars($search); ?>" style="flex:1; padding: 12px; border:1px solid var(--gray-mid); border-radius:8px;">
            <button type="submit" class="btn-green">🔍 Vérifier</button>
            <?php if(!empty($search)): ?>
              <a href="liste_gagnants.php?id=<?php echo $id_tirage; ?>" class="btn-outline-sm" style="padding: 12px 20px;">Annuler</a>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>

    <?php if($result->num_rows == 0): ?>
      <p style="padding: 20px; text-align: center;">
        <?php if(empty($search)): ?>
          <?php echo $is_done ? "Aucun gagnant enregistré pour cette session." : "Aucun participant inscrit pour cette session."; ?>
        <?php else: ?>
          Aucun résultat ne correspond à votre recherche.
        <?php endif; ?>
      </p>
    <?php else: ?>
      <table style="width:100%; border-collapse: collapse;">
        <thead style="background: var(--gray-light);">
          <tr><th style="padding: 12px;">N°</th><th>Nom complet</th><th>NIN</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while($row = $result->fetch_assoc()): ?>
          <tr style="border-top:1px solid var(--gray-mid);">
            <td style="padding: 12px;"><?php echo $i++; ?></td>
            <td style="padding: 12px;"><?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?></td>
            <td style="padding: 12px;"><?php echo $row['nin']; ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</main>

<footer>
  <!-- your footer here -->
</footer>

</body>
</html>