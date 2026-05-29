<?php
require_once 'includes/config.php';
require_once 'includes/session.php';

$id_annonce = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id_annonce) {
    header('Location: index.php');
    exit();
}

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM annonces WHERE id_annonce = ? AND actif = 1");
$stmt->bind_param("i", $id_annonce);
$stmt->execute();
$annonce = $stmt->get_result()->fetch_assoc();

if (!$annonce) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($annonce['titre']); ?> - Portail Hajj</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR (copiez exactement celle de index.php) -->
<nav>
  <div class="nav-logo">
    <div class="ar">وزارة الشؤون الدينية والأوقاف</div>
  </div>
  <div class="nav-links">
    <a href="index.php">Accueil</a>                      
    <a href="informations.php">Informations</a>  
    <a href="resultats.php">Résultats</a>                   
    <a href="connexion.php">Connexion</a>                  
    <a href="inscription.php" class="btn-inscription">Inscription</a>  
  </div>
</nav>

<main style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
  <article style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.05);">
    <div class="annonce-date" style="color: var(--green-main); font-weight: 600; margin-bottom: 10px;">
      <?php echo date('d M Y', strtotime($annonce['date_publication'])); ?>
    </div>
    <h1 style="font-family: ''Playfair Display'', serif; font-size: 32px; margin-bottom: 20px;">
      <?php echo htmlspecialchars($annonce['titre']); ?>
    </h1>
    <div style="font-size: 16px; line-height: 1.7; color: var(--text-mid);">
      <?php echo $annonce['contenu']; ?>
    </div>
    <div style="margin-top: 30px;">
      <a href="index.php" class="btn btn-outline-dark" style="display: inline-block; padding: 10px 20px; border: 2px solid #1a1a1a; border-radius: 6px; text-decoration: none; color: #1a1a1a;">← Retour à l'accueil</a>
    </div>
  </article>
</main>

<!-- Footer (copiez celui de index.php) -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo-text"><span class="ar">وزارة الشؤون الدينية والأوقاف</span></div>
      <p>Institution publique au service des citoyens pour l'organisation et la gestion des affaires religieuses et du Hajj.</p>
    </div>
    <div class="footer-col">
      <h4>Liens Utiles</h4>
      <a>Mentions Légales</a><a>Contact</a><a>Politique de Confidentialité</a><a>Aide</a>
    </div>
    <div class="footer-col">
      <h4>Suivez-nous</h4>
      <div class="footer-social">
        <a href="https://www.marw.dz" target="_blank" class="social-btn"><img src="https://cdn-icons-png.flaticon.com/512/841/841364.png" alt="Website"></a>
        <a href="https://www.facebook.com" target="_blank" class="social-btn"><img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook"></a>
        <a href="https://twitter.com" target="_blank" class="social-btn"><img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter"></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom"><p>© 2026 Ministère des Affaires Religieuses et des Wakfs. Tous droits réservés.</p></div>
</footer>

</body>
</html>