<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'UrbanCare') ?> | UrbanCare</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if (!empty($useMap)): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-icon">⌖</span> UrbanCare</a>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="carte.php">Carte</a>
    <?php if (is_logged_in()): ?>
      <a href="mes_signalements.php">Mes signalements</a>
      <?php if (current_user()['role'] === 'agent'): ?><a href="agent.php">Espace agent</a><?php endif; ?>
      <?php if (current_user()['role'] === 'admin'): ?><a href="admin.php">Administration</a><?php endif; ?>
      <a href="profile.php">Mon profil</a>
      <a class="nav-cta" href="logout.php">Déconnexion</a>
    <?php else: ?>
      <a href="login.php">Connexion</a>
      <a class="nav-cta" href="register.php">S'inscrire</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
