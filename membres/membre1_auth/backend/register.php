<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}verify_csrf();
$nom=trim($_POST['nom']??'');$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$tel=trim($_POST['telephone']??'');$pass=$_POST['password']??'';
if($nom===''||!$email||strlen($pass)<8){flash('Vérifiez les informations (mot de passe : 8 caractères minimum).','error');header('Location: ../frontend/register.php');exit;}
try{$q=$pdo->prepare("INSERT INTO utilisateurs(nom,email,telephone,password,role) VALUES(?,?,?,?, 'declarant')");$q->execute([$nom,$email,$tel,password_hash($pass,PASSWORD_DEFAULT)]);flash('Compte créé. Connectez-vous.');header('Location: ../frontend/login.php');}
catch(PDOException $e){flash('Cet email est déjà utilisé.','error');header('Location: ../frontend/register.php');}exit;
