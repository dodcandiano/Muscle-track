<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Tratar requisições OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../classes/User.php';

$user = new User();
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST':
        $action = $_GET['action'] ?? '';
        
        switch ($action) {
            case 'register':
                if (!isset($input['name']) || !isset($input['email']) || !isset($input['password'])) {
                    echo json_encode(['success' => false, 'message' => 'Nome, email e senha são obrigatórios']);
                    exit;
                }
                
                if (strlen($input['password']) < 6) {
                    echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres']);
                    exit;
                }
                
                $result = $user->register($input['name'], $input['email'], $input['password']);
                echo json_encode($result);
                break;
                
            case 'login':
                if (!isset($input['email']) || !isset($input['password'])) {
                    echo json_encode(['success' => false, 'message' => 'Email e senha são obrigatórios']);
                    exit;
                }
                
                $result = $user->login($input['email'], $input['password']);
                echo json_encode($result);
                break;
                
            case 'logout':
                $session_id = $_GET['session_id'] ?? '';
                if (empty($session_id)) {
                    echo json_encode(['success' => false, 'message' => 'Session ID é obrigatório']);
                    exit;
                }
                
                $result = $user->logout($session_id);
                echo json_encode(['success' => $result, 'message' => $result ? 'Logout realizado com sucesso' : 'Erro ao fazer logout']);
                break;
                
            case 'validate':
                $session_id = $_GET['session_id'] ?? '';
                if (empty($session_id)) {
                    echo json_encode(['success' => false, 'message' => 'Session ID é obrigatório']);
                    exit;
                }
                
                $session = $user->validateSession($session_id);
                if ($session) {
                    echo json_encode([
                        'success' => true,
                        'user' => [
                            'id' => $session['user_id'],
                            'name' => $session['name'],
                            'email' => $session['email']
                        ]
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Sessão inválida ou expirada']);
                }
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Ação não encontrada']);
                break;
        }
        break;
        
    case 'GET':
        $action = $_GET['action'] ?? '';
        $session_id = $_GET['session_id'] ?? '';
        
        if (empty($session_id)) {
            echo json_encode(['success' => false, 'message' => 'Session ID é obrigatório']);
            exit;
        }
        
        $session = $user->validateSession($session_id);
        if (!$session) {
            echo json_encode(['success' => false, 'message' => 'Sessão inválida ou expirada']);
            exit;
        }
        
        switch ($action) {
            case 'profile':
                $profile = $user->getUserById($session['user_id']);
                if ($profile) {
                    echo json_encode(['success' => true, 'user' => $profile]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Usuário não encontrado']);
                }
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Ação não encontrada']);
                break;
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Método não permitido']);
        break;
}
?>

