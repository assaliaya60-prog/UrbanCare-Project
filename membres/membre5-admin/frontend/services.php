<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);
$rows=$pdo->query("SELECT * FROM services ORDER BY nom")->fetchAll();$pageTitle='Services';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Gestion des services</h1><form class="form" method="post" action="../backend/gerer_services.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Nom du service</label><input name="nom" required><label>Description</label><textarea name="description"></textarea><button class="btn">Ajouter le service</button></form>
<div class="panel"><?php foreach($rows as $r): ?><p><strong><?= e($r['nom']) ?></strong> — <?= e($r['description']) ?> (<?= $r['actif']?'Actif':'Inactif' ?>)</p><?php endforeach; ?></div>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
