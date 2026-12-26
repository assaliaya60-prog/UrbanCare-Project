<?php
require_once __DIR__.'/../../../shared/config/database.php';require_once __DIR__.'/../../../shared/includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
verify_csrf();$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$pass=$_POST['password']??'';
$q=$pdo->prepare("SELECT id,nom,email,password,role,actif FROM utilisateurs WHERE email=?");$q->execute([$email?:'']);$u=$q->fetch();
if(!$u || !$u['actif'] || !password_verify($pass,$u['password'])){flash('Email ou mot de passe incorrect.','error');header('Location: ../frontend/login.php');exit;}
session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'nom'=>$u['nom'],'email'=>$u['email'],'role'=>$u['role']];
header('Location: ../../../index.php');exit;
