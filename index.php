<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accueil - Portail Hajj 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-logo">
    <div class="ar">وزارة الشؤون الدينية والأوقاف</div>
  </div>
  <div class="nav-links">
    <a href="index.php" class="active">Accueil</a>                      
    <a href="informations.php">Informations</a>  
    <a href="resultats.php">Résultats</a>                   
    <a href="connexion.php">Connexion</a>                  
    <a href="inscription.php" class="btn-inscription">Inscription</a>  
  </div>
</nav>

<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">Session Hajj 2026 / 1447H</div>
    <h1>Plateforme officielle de tirage au sort du Hajj</h1>
    <p>Accédez en toute transparence et sécurité aux services d'inscription et de suivi pour le pèlerinage aux lieux saints.</p>
    <div class="hero-btns">
      <a href="inscription.php" class="btn btn-white">Créer un compte</a>
      <a href="connexion.php" class="btn btn-outline-white">Se connecter</a>
    </div>
  </div>
</section>

<!--  marche -->
<section class="section">
  <h2 class="section-title">Comment ça marche</h2>
  <p class="section-sub">Un processus simplifié et numérisé pour garantir l'équité et la transparence à chaque étape de votre candidature.</p>
  <div class="steps-grid">
    <div class="step-card">
      <div class="step-icon">👤</div>
      <div class="step-num">1. Inscription</div>
      <div class="step-name">Inscription</div>
      <p class="step-desc">Créez votre profil en renseignant vos informations personnelles et les documents requis en toute sécurité.</p>
    </div>
    <div class="step-card featured">
      <div class="step-icon">✅</div>
      <div class="step-num">2. Validation</div>
      <div class="step-name">Validation</div>
      <p class="step-desc">Nos services vérifient l'éligibilité de votre dossier conformément aux régulations en vigueur pour la session actuelle.</p>
    </div>
    <div class="step-card">
      <div class="step-icon">🎯</div>
      <div class="step-num">3. Tirage</div>
      <div class="step-name">Tirage</div>
      <p class="step-desc">Participez au tirage au sort électronique centralisé sous supervision officielle.</p>
    </div>
  </div>
</section>

<!-- Annonces -->
<section class="annonces-section">
  <h2 class="section-title" style="margin-bottom: 8px;">Dernières Annonces</h2>
  <p class="section-sub">Restez informé des actualités et des dates clés du pèlerinage.</p>
  <div class="annonces-grid">
    <?php
    // Connexion à la BDD
    require_once 'includes/config.php';
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM annonces WHERE actif = 1 ORDER BY date_publication DESC LIMIT 3");
    while ($annonce = $result->fetch_assoc()):
    ?>
    <div class="annonce-card">
      <div class="annonce-img <?php echo $annonce['image_url']; ?>"></div>
      <div class="annonce-body">
        <div class="annonce-date"><?php echo date('d M Y', strtotime($annonce['date_publication'])); ?></div>
        <div class="annonce-title"><?php echo htmlspecialchars($annonce['titre']); ?></div>
        <p class="annonce-desc"><?php echo htmlspecialchars($annonce['description_courte']); ?></p>
        <a href="article.php?id=<?php echo $annonce['id_annonce']; ?>" class="annonce-link">Lire la suite →</a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</section>




<!-- Footer -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo-text">
        <span class="ar">وزارة الشؤون الدينية والأوقاف</span>
      </div>
      <p>Institution publique au service des citoyens pour l'organisation et la gestion des affaires religieuses et du Hajj.</p>
    </div>
    <div class="footer-col">
      <h4>Liens Utiles</h4>
      <a>Mentions Légales</a>
      <a>Contact</a>
      <a>Politique de Confidentialité</a>
      <a>Aide</a>
    </div>
    <div class="footer-col">
      <h4>Suivez-nous</h4>
     <div class="footer-social">
 <a href="https://www.marw.dz" target="_blank" class="social-btn">
  <img src="https://cdn-icons-png.flaticon.com/512/841/841364.png" alt="Website">
</a>

  <a href="https://www.facebook.com" target="_blank" class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
  </a>

  <a href="https://twitter.com" target="_blank" class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter">
  </a>
</div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 Ministère des Affaires Religieuses et des Wakfs. Tous droits réservés.</p>
  </div>
</footer>

</body>
</html>