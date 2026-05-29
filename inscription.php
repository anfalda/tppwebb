<?php
session_start();
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - Portail Hajj 2026</title>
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
    <a href="connexion.php">Connexion</a>                  
    <a href="inscription.php" class="btn-inscription">Inscription</a>  
  </div>
</nav>

<div class="inscription-layout">

  <!-- Sidebar -->
  <div class="inscription-sidebar">
    <div class="sidebar-tag">Officiel</div>
    <h2>Portail d'Inscription Hajj 2026.</h2>
    <p>Rejoignez le tirage au sort national pour le pèlerinage aux Lieux Saints. Une démarche sécurisée, transparente et simplifiée pour votre voyage spirituel.</p>
    <div class="sidebar-img"></div>
  </div>

  <!-- FORMULAIRE -->
  <div class="inscription-form-area">

    <form action="traitement/register.php" method="POST" onsubmit="return validateInscription()">

      <h2 class="form-title">Création de votre dossier</h2>
      <p class="form-subtitle">Veuillez renseigner vos informations personnelles avec exactitude, telles qu'elles figurent sur vos documents officiels.</p>

      <!-- AFFICHER LES ERREURS PHP -->
      <?php if (!empty($errors)): ?>
        <div class="error-box" style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:20px;">
          <?php foreach ($errors as $error): ?>
            <p style="margin:5px 0">• <?php echo htmlspecialchars($error); ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Identité Civile -->
      <div class="form-section-header">
        <div class="section-icon">👤</div>
        <h3>Identité Civile</h3>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Nom</label>
          <input type="text" id="nom" name="nom" placeholder="Entrez votre nom">
        </div>
        <div class="form-group">
          <label>Prénom</label>
          <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom">
        </div>
      </div>
      <div class="form-row full">
        <div class="form-group">
          <label>Numéro d'Identification National (NIN)</label>
          <input type="text" id="nin" name="nin" placeholder="18 chiffres de votre carte nationale">
          <span style="font-size:11px; color:var(--gray-text); font-style:italic;">Ce numéro est essentiel pour la validation de votre dossier.</span>
        </div>
      </div>

      <!-- Filiation & État Civil -->
      <div class="form-section-header">
        <div class="section-icon">👥</div>
        <h3>Filiation &amp; État Civil</h3>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Nom du Père</label>
          <input type="text" id="nomPere" name="nomPere" placeholder="Nom du père">
        </div>
        <div class="form-group">
          <label>Nom du Grand-Père</label>
          <input type="text" id="nomGrandPere" name="nomGrandPere" placeholder="Nom du grand-père">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Nom de la Mère</label>
          <input type="text" id="nomMere" name="nomMere" placeholder="Nom complet de la mère">
        </div>
        <div class="form-group">
          <label>Prénom de la Mère</label>
          <input type="text" id="prenomMere" name="prenomMere" placeholder="Prénom de la mère">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Date de Naissance</label>
          <input type="date" id="dateNaissance" name="dateNaissance">
        </div>
      </div>

      <!-- Coordonnées & Sécurité -->
      <div class="form-section-header">
        <div class="section-icon">📍</div>
        <h3>Coordonnées &amp; Sécurité</h3>
      </div>
      <div class="form-row full">
        <div class="form-group">
          <label>Adresse de Résidence</label>
          <input type="text" id="adresse" name="adresse" placeholder="Rue, cité, commune, wilaya">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="email" name="email" placeholder="votre@email.com">
        </div>
        <div class="form-group">
          <label>Numéro de Téléphone</label>
          <input type="tel" id="telephone" name="telephone" placeholder="0551122334">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Mot de Passe</label>
          <input type="password" id="password" name="password" placeholder="••••••••">
        </div>
        <div class="form-group">
          <label>Confirmer le Mot de Passe</label>
          <input type="password" id="confirmPassword" name="confirmPassword" placeholder="••••••••">
        </div>
      </div>

      <!-- Alert -->
      <div class="alert-warn">
        <div class="alert-icon">ℹ️</div>
        <div>
          <div class="alert-title">Vérification Requise</div>
          <div class="alert-desc">Veuillez vous assurer que le NIN comporte exactement 18 chiffres.</div>
        </div>
      </div>

      <!-- Checkbox -->
      <div class="checkbox-row">
        <input type="checkbox" id="accept" name="accept">
        <label for="accept">J'atteste sur l'honneur de l'exactitude des informations fournies ci-dessus et j'accepte les conditions générales du tirage au sort Hajj 2026.</label>
      </div>

      <button type="submit" class="btn-submit">Soumettre ma Demande</button>

    </form>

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

<script src="js/user-validation.js"></script>
</body>
</html>