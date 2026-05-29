<?php
session_start();
// Afficher les messages d'erreur/succès de la session
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['error']);
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Portail Hajj 2026</title>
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
    <a href="index.php">Accueil</a>                      
    <a href="informations.php">Informations</a>  
    <a href="resultats.php">Résultats</a>                   
    <a href="connexion.php" class="active">Connexion</a>                  
    <a href="inscription.php" class="btn-inscription">Inscription</a>  
  </div>
</nav>

<div class="login-page">
  <div class="login-card">

    <div class="login-header">
      <div class="login-icon"></div>
      <h2>Connexion</h2>
      <p>Accédez à votre espace personnel Hajj 2026</p>
    </div>

    <!-- AFFICHER LES MESSAGES D'ERREUR PHP -->
    <?php if ($error): ?>
      <div class="alert alert-error" style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:20px;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success" style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:20px;">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <form action="traitement/login.php" method="POST" onsubmit="return verifierConnexion()">
      <div class="form-group">
        <label>NIN (Numéro d'Identification National)</label>
        <input type="text" id="nin" name="nin" placeholder="Entrez votre NIN">
      </div>

      <div class="form-group">
        <label>Mot de passe</label>
        <input type="password" id="mdp" name="password" placeholder="••••••••">
      </div>

      <button type="submit" class="btn-submit">Se connecter</button>
    </form>

    <p class="login-footer-text">
      Pas encore inscrit ?
      <a href="inscription.php">Créer un compte</a>
    </p>

  </div>
</div>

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

<script src="js/login-validation.js"></script>
</body>
</html>