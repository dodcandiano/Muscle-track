<?php
require_once 'includes/auth.php';

// Se estiver logado, redirecionar para dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>

