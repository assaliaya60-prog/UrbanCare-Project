<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);header('Content-Type: application/json; charset=utf-8');
echo json_encode(['statuts'=>$pdo->query("SELECT statut,COUNT(*) total FROM signalements GROUP BY statut")->fetchAll(),'categories'=>$pdo->query("SELECT categorie,COUNT(*) total FROM signalements GROUP BY categorie")->fetchAll(),'quartiers'=>$pdo->query("SELECT quartier,COUNT(*) total FROM signalements GROUP BY quartier")->fetchAll()],JSON_UNESCAPED_UNICODE);
