<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_login();
$q=$pdo->prepare("SELECT * FROM utilisateurs WHERE id=?");$q->execute([user()['id']]);$u=$q->fetch();
$pageTitle='Mon profil';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Mon profil</h1><form class="form" method="post" action="../backend/update_profile.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Nom</label><input name="nom" value="<?= e($u['nom']) ?>" required>
<label>Email</label><input value="<?= e($u['email']) ?>" disabled>
<label>Téléphone</label><input name="telephone" value="<?= e($u['telephone']) ?>">
<button class="btn">Enregistrer</button></form><?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
