<?php
require_once __DIR__ . '/../config.php';

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function is_logged_in() { return !empty($_SESSION['user']); }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!is_logged_in()) { header('Location: login.php'); exit; }
}
function require_role($roles) {
    require_login();
    $roles = (array)$roles;
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit("Accès refusé : vous n'avez pas les autorisations nécessaires.");
    }
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!$sent || !hash_equals(csrf_token(), $sent)) {
            http_response_code(419);
            exit("Session expirée. Rechargez la page et réessayez.");
        }
    }
}
function flash($message, $type='success') { $_SESSION['flash'] = [$message, $type]; }
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        [$message, $type] = $_SESSION['flash'];
        echo '<div class="alert '.e($type).'">'.e($message).'</div>';
        unset($_SESSION['flash']);
    }
}
function notify_user($pdo, $userId, $message, $reportId=null) {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, signalement_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $reportId, $message]);
}
function upload_image($field, $folder) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException("Erreur lors de l'envoi du fichier.");
    if ($file['size'] > 5 * 1024 * 1024) throw new RuntimeException("Image trop volumineuse (maximum 5 Mo).");
    $info = getimagesize($file['tmp_name']);
    if ($info === false) throw new RuntimeException("Le fichier doit être une image valide.");
    $mime = $info['mime'] ?? '';
    $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($extensions[$mime])) throw new RuntimeException("Formats acceptés : JPG, PNG et WEBP.");
    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException("Impossible d'enregistrer l'image.");
    }
    return 'uploads/' . $folder . '/' . $name;
}
function status_label($status) {
    $labels = ['recu'=>'Reçu', 'valide'=>'Validé', 'en_cours'=>'En cours', 'resolu'=>'Résolu', 'rejete'=>'Rejeté'];
    return $labels[$status] ?? $status;
}
