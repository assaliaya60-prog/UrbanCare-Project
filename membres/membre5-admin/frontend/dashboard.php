<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);
$stats=$pdo->query("SELECT COUNT(*) total,SUM(statut='recu') recu,SUM(statut='en_cours') en_cours,SUM(statut='resolu') resolu,SUM(statut='rejete') rejete FROM signalements")->fetch();
$cats=$pdo->query("SELECT categorie,COUNT(*) total FROM signalements GROUP BY categorie ORDER BY total DESC")->fetchAll();
$districts=$pdo->query("SELECT quartier,COUNT(*) total FROM signalements GROUP BY quartier ORDER BY total DESC")->fetchAll();
$pageTitle='Administration';require __DIR__.'/../../../shared/includes/header.php'; ?>
<h1>Tableau de bord administrateur</h1><div class="cards">
<?php foreach(['total'=>'Total','recu'=>'Reçus','en_cours'=>'En cours','resolu'=>'Résolus','rejete'=>'Rejetés'] as $k=>$label): ?><div class="card"><p><?= $label ?></p><div class="stat"><?= (int)($stats[$k]??0) ?></div></div><?php endforeach; ?></div>
<div class="grid-two"><section class="panel"><h2>Par catégorie</h2><?php foreach($cats as $c): ?><p><?= e($c['categorie']) ?> <strong><?= (int)$c['total'] ?></strong></p><?php endforeach; ?></section>
<section class="panel"><h2>Par quartier</h2><?php foreach($districts as $d): ?><p><?= e($d['quartier']) ?> <strong><?= (int)$d['total'] ?></strong></p><?php endforeach; ?></section></div>
<p class="actions"><a class="btn" href="utilisateurs.php">Gérer les utilisateurs</a><a class="btn" href="services.php">Gérer les services</a></p>
<?php require __DIR__.'/../../../shared/includes/footer.php'; ?>
