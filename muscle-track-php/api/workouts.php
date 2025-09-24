<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Tratar requisições OPTIONS (preflight)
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

// Validar sessão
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
            case 'list':
                $workouts = $workout->getUserWorkouts($user_id);
                echo json_encode(['success' => true, 'workouts' => $workouts]);
                break;
                
            case 'get':
                $workout_id = $_GET['id'] ?? '';
                if (empty($workout_id)) {
                    echo json_encode(['success' => false, 'message' => 'ID do treino é obrigatório']);
                    exit;
                }
                
                $workout_data = $workout->getById($workout_id, $user_id);
                if ($workout_data) {
                    $exercises = $exercise->getWorkoutExercises($workout_id);
                    $workout_data['exercises'] = $exercises;
                    echo json_encode(['success' => true, 'workout' => $workout_data]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Treino não encontrado']);
                }
                break;
                
            case 'stats':
                $stats = $workout->getUserStats($user_id);
                echo json_encode(['success' => true, 'stats' => $stats]);
                break;
                
            case 'recent':
                $days = $_GET['days'] ?? 7;
                $recent = $workout->getRecentWorkouts($user_id, $days);
                echo json_encode(['success' => true, 'workouts' => $recent]);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Ação não encontrada']);
                break;
        }
        break;
        
    case 'POST':
        if (!isset($input['name'])) {
            echo json_encode(['success' => false, 'message' => 'Nome do treino é obrigatório']);
            exit;
        }
        
        $result = $workout->create($user_id, $input);
        echo json_encode($result);
        break;
        
    case 'PUT':
        $workout_id = $_GET['id'] ?? '';
        if (empty($workout_id)) {
            echo json_encode(['success' => false, 'message' => 'ID do treino é obrigatório']);
            exit;
        }
        
        $result = $workout->update($workout_id, $user_id, $input);
        echo json_encode($result);
        break;
        
    case 'DELETE':
        $workout_id = $_GET['id'] ?? '';
        if (empty($workout_id)) {
            echo json_encode(['success' => false, 'message' => 'ID do treino é obrigatório']);
            exit;
        }
        
        $result = $workout->delete($workout_id, $user_id);
        echo json_encode($result);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Método não permitido']);
        break;
}
?>