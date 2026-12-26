<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';
if(user()){header('Location: ../../../index.php');exit;}
$pageTitle='Connexion';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Connexion</h1><form class="form" method="post" action="../backend/login.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Email</label><input type="email" name="email" required>
<label>Mot de passe</label><input type="password" name="password" required>
<button class="btn">Se connecter</button><p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p></form>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
