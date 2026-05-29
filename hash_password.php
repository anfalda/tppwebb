<?php
// Fichier: hash_password.php - À SUPPRIMER APRÈS UTILISATION

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Mot de passe: " . $password . "<br>";
echo "Hash: " . $hash . "<br>";
echo "<hr>";
echo "Copiez ce hash dans phpMyAdmin:<br>";
echo "<strong>" . $hash . "</strong>";
?>