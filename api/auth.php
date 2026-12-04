<?php
require_once __DIR__ . '/../config/db.php';

if (($_GET['action'] ?? '') === 'logout') {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_initials']);
    header('Location: ../index.php');
    exit;
}

header('Content-Type: application/json; charset=utf-8');
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';

if ($action === 'login') {
    $email = trim($input['email'] ?? '');
    $pass  = $input['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, full_name, avatar_initials, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_initials'] = $user['avatar_initials'];
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    exit;
}
