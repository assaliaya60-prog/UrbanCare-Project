<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$nom=trim($_POST['nom']??'');$tel=trim($_POST['telephone']??'');
if($nom===''){flash('Le nom est obligatoire.','error');header('Location: ../frontend/profile.php');exit;}
$q=$pdo->prepare("UPDATE utilisateurs SET nom=?,telephone=? WHERE id=?");$q->execute([$nom,$tel,user()['id']]);$_SESSION['user']['nom']=$nom;
flash('Profil mis à jour.');header('Location: ../frontend/profile.php');exit;
