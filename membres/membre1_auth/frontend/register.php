<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';
$pageTitle='Inscription';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Créer un compte</h1><form class="form" method="post" action="../backend/register.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Nom complet</label><input name="nom" required maxlength="100">
<label>Email</label><input type="email" name="email" required>
<label>Téléphone (facultatif)</label><input name="telephone">
<label>Mot de passe (8 caractères minimum)</label><input type="password" name="password" minlength="8" required>
<button class="btn">Créer mon compte</button></form>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
