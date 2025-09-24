<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Workout.php';
require_once __DIR__ . '/../classes/Exercise.php';

$user = new User();
$workout = new Workout();
$exercise = new Exercise();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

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

$user_id = $session['user_id'];

switch ($method) {
    case 'GET':
        $action = $_GET['action'] ?? 'list';
        
        switch ($action) {
            case 'get':
                $exercise_id = $_GET['id'] ?? '';
                if (empty($exercise_id)) {
                    echo json_encode(['success' => false, 'message' => 'ID do exercício é obrigatório']);
                    exit;
                }
                
                $exercise_data = $exercise->getById($exercise_id);
                if ($exercise_data) {
                    $workout_data = $workout->getById($exercise_data['workout_id'], $user_id);
                    if ($workout_data) {
                        echo json_encode(['success' => true, 'exercise' => $exercise_data]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
                }
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Ação não encontrada']);
                break;
        }
        break;
        
    case 'POST':
        if (!isset($input['workout_id']) || !isset($input['name'])) {
            echo json_encode(['success' => false, 'message' => 'ID do treino e nome do exercício são obrigatórios']);
            exit;
        }
        
        $workout_data = $workout->getById($input['workout_id'], $user_id);
        if (!$workout_data) {
            echo json_encode(['success' => false, 'message' => 'Treino não encontrado']);
            exit;
        }
        
        $result = $exercise->create($input['workout_id'], $input);
        echo json_encode($result);
        break;
        
    case 'PUT':
        $exercise_id = $_GET['id'] ?? '';
        if (empty($exercise_id)) {
            echo json_encode(['success' => false, 'message' => 'ID do exercício é obrigatório']);
            exit;
        }
        
        $exercise_data = $exercise->getById($exercise_id);
        if (!$exercise_data) {
            echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
            exit;
        }
        
        $workout_data = $workout->getById($exercise_data['workout_id'], $user_id);
        if (!$workout_data) {
            echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
            exit;
        }
        
        $result = $exercise->update($exercise_id, $input);
        echo json_encode($result);
        break;
        
    case 'DELETE':
        $exercise_id = $_GET['id'] ?? '';
        if (empty($exercise_id)) {
            echo json_encode(['success' => false, 'message' => 'ID do exercício é obrigatório']);
            exit;
        }
        
        $exercise_data = $exercise->getById($exercise_id);
        if (!$exercise_data) {
            echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
            exit;
        }
        
        $workout_data = $workout->getById($exercise_data['workout_id'], $user_id);
        if (!$workout_data) {
            echo json_encode(['success' => false, 'message' => 'Exercício não encontrado']);
            exit;
        }
        
        $result = $exercise->delete($exercise_id);
        echo json_encode($result);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Método não permitido']);
        break;
}
?>