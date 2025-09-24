<?php
session_start();
require_once 'classes/User.php';

// Verifica se usuário está logado
if (!isset($_SESSION['user_id']) || !isset($_SESSION['session_id'])) {
    header('Location: login.php');
    exit();
}

$user = new User();
$message = '';
$message_type = '';

// Valida a sessão
$session_data = $user->validateSession($_SESSION['session_id']);
if (!$session_data) {
    header('Location: logout.php');
    exit();
}

// Busca dados do usuário
$user_data = $user->getUserById($_SESSION['user_id']);
if (!$user_data) {
    $message = 'Erro ao carregar dados do usuário';
    $message_type = 'error';
}

// Processa o formulário de atualização
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    
    // Validações básicas
    if (empty($name) || empty($email)) {
        $message = 'Nome e email são obrigatórios';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Email inválido';
        $message_type = 'error';
    } else {
        // Chama o método updateProfile
        $result = $user->updateProfile($_SESSION['user_id'], $name, $email, $bio);
        
        if ($result['success']) {
            $message = $result['message'];
            $message_type = 'success';
            // Atualiza os dados do usuário
            $user_data = $user->getUserById($_SESSION['user_id']);
        } else {
            $message = $result['message'];
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Sistema de Exercícios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }
        
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .links {
            text-align: center;
            margin-top: 20px;
        }
        
        .links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .links a:hover {
            text-decoration: underline;
        }
        
        .user-info {
            text-align: center;
            margin-bottom: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .user-info p {
            margin: 5px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Editar Perfil</h1>
        
        <div class="user-info">
            <p><strong>Usuário:</strong> <?php echo htmlspecialchars($user_data['name'] ?? ''); ?></p>
            <p><strong>Email atual:</strong> <?php echo htmlspecialchars($user_data['email'] ?? ''); ?></p>
            <p><strong>Membro desde:</strong> <?php echo date('d/m/Y', strtotime($user_data['created_at'] ?? '')); ?></p>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="name">Nome Completo:</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($user_data['name'] ?? ''); ?>" 
                       required placeholder="Digite seu nome">
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" 
                       required placeholder="seu@email.com">
            </div>
            
            <div class="form-group">
                <label for="bio">Bio (Opcional):</label>
                <textarea id="bio" name="bio" placeholder="Fale um pouco sobre você..."><?php echo htmlspecialchars($user_data['bio'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit">💾 Atualizar Perfil</button>
        </form>
        
        <div class="links">
            <a href="dashboard.php">← Voltar para o Dashboard</a> | 
            <a href="logout.php">🚪 Sair</a>
        </div>
    </div>
</body>
</html>