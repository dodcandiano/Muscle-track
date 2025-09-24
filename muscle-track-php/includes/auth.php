<?php
session_start();

function requireAuth() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['session_id'])) {
        header('Location: login.php');
        exit;
    }
    
    require_once __DIR__ . '/../classes/User.php';
    $user = new User();
    $session = $user->validateSession($_SESSION['session_id']);
    
    if (!$session) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    
    $_SESSION['user_name'] = $session['name'];
    $_SESSION['user_email'] = $session['email'];
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['session_id']);
}

function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit;
    }
}

function logout() {
    if (isset($_SESSION['session_id'])) {
        require_once __DIR__ . '/../classes/User.php';
        $user = new User();
        $user->logout($_SESSION['session_id']);
    }
    
    session_destroy();
    header('Location: login.php');
    exit;
}

function getCurrentUser() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? ''
    ];
}
?>