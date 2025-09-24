<?php
require_once 'includes/auth.php';
require_once 'classes/User.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    
    if (empty($email) || empty($password)) {
        $error = 'Email e senha são obrigatórios';
    } elseif ($action === 'register' && empty($name)) {
        $error = 'Nome é obrigatório para cadastro';
    } elseif (strlen($password) < 6) {
        $error = 'A senha deve ter pelo menos 6 caracteres';
    } else {
        $user = new User();
        
        if ($action === 'register') {
            $result = $user->register($name, $email, $password);
            if ($result['success']) {
                $success = 'Conta criada com sucesso! Faça login para continuar.';
            } else {
                $error = $result['message'];
            }
        } else {
            $result = $user->login($email, $password);
            if ($result['success']) {
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['user_name'] = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                $_SESSION['session_id'] = $result['session_id'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}

$page_title = 'Login - MuscleTrack';
$body_class = 'login-page';
$hide_header = true;
$hide_navigation = true;
?>

<?php include 'includes/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <img src="assets/muscletrak_logo.png" alt="MuscleTrack Logo" class="login-logo">
            <h1 class="login-title" id="form-title">Entrar</h1>
            <p class="login-subtitle">Gerencie seus treinos de forma inteligente</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="auth-form">
            <input type="hidden" name="action" id="form-action" value="login">
            
            <div class="form-group" id="name-group" style="display: none;">
                <label for="name" class="form-label">Nome Completo</label>
                <input type="text" id="name" name="name" class="form-input" placeholder="Seu nome completo">
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="seu@email.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Mínimo 6 caracteres" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-full mb-4" id="submit-btn">
                Entrar
            </button>
        </form>
        
        <div class="text-center">
            <button type="button" class="btn btn-outline w-full" id="toggle-form">
                Não tem uma conta? Criar conta
            </button>
        </div>
        
        <div class="mt-6 p-4" style="background: var(--muscle-light-gray); border-radius: var(--radius-md);">
            <p class="text-center mb-2" style="font-size: 0.875rem; color: var(--muscle-gray);">
                <strong>Para demonstração, use:</strong>
            </p>
            <div class="text-center" style="font-size: 0.8rem; color: var(--muscle-gray);">
                <p>Email: demo@muscletrack.com</p>
                <p>Senha: demo123</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const formTitle = document.getElementById('form-title');
    const formAction = document.getElementById('form-action');
    const nameGroup = document.getElementById('name-group');
    const submitBtn = document.getElementById('submit-btn');
    const toggleBtn = document.getElementById('toggle-form');
    const nameInput = document.getElementById('name');
    
    let isLoginMode = true;
    
    toggleBtn.addEventListener('click', function() {
        isLoginMode = !isLoginMode;
        
        if (isLoginMode) {
            formTitle.textContent = 'Entrar';
            formAction.value = 'login';
            nameGroup.style.display = 'none';
            nameInput.required = false;
            submitBtn.textContent = 'Entrar';
            toggleBtn.textContent = 'Não tem uma conta? Criar conta';
        } else {
            formTitle.textContent = 'Criar Conta';
            formAction.value = 'register';
            nameGroup.style.display = 'block';
            nameInput.required = true;
            submitBtn.textContent = 'Criar Conta';
            toggleBtn.textContent = 'Já tem uma conta? Entrar';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>

