<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_role(['admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();$id=(int)($_POST['id']??0);$role=$_POST['role']??'';$active=isset($_POST['actif'])?1:0;
if(!in_array($role,['declarant','agent','admin'],true)||$id===user()['id']&&$role!=='admin'){flash('Modification invalide.','error');header('Location: ../frontend/utilisateurs.php');exit;}
$pdo->prepare("UPDATE utilisateurs SET role=?,actif=? WHERE id=?")->execute([$role,$active,$id]);flash('Utilisateur mis à jour.');header('Location: ../frontend/utilisateurs.php');exit;
