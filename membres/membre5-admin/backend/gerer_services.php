<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();$nom=trim($_POST['nom']??'');$desc=trim($_POST['description']??'');
if($nom===''){flash('Le nom est obligatoire.','error');header('Location: ../frontend/services.php');exit;}
$pdo->prepare("INSERT INTO services(nom,description) VALUES(?,?)")->execute([$nom,$desc]);flash('Service ajouté.');header('Location: ../frontend/services.php');exit;
