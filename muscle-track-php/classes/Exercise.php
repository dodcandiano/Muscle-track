<?php
require_once __DIR__ . '/Database.php';

class Exercise {
    private $db;
    private $table = 'exercises';
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($workout_id, $data) {
        try {
            // Validações básicas
            if (empty($workout_id)) {
                return ['success' => false, 'message' => 'ID do treino é obrigatório'];
            }
            
            if (empty($data['name'])) {
                return ['success' => false, 'message' => 'Nome do exercício é obrigatório'];
            }
            
            $sql = "INSERT INTO {$this->table} (workout_id, name, muscle_group, sets, reps, weight, rest_time, notes, order_index) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                $workout_id,
                trim($data['name']),
                $data['muscle_group'] ?? '',
                $data['sets'] ?? 3,
                $data['reps'] ?? 10,
                $data['weight'] ?? 0,
                $data['rest_time'] ?? 60,
                $data['notes'] ?? '',
                $data['order_index'] ?? 0
            ]);
            
            if ($result) {
                // ATUALIZAR PROGRESSO E DURAÇÃO DO TREINO
                require_once 'Workout.php';
                $workout_class = new Workout();
                
                // Forçar recálculo da duração
                $new_duration = $workout_class->calculateWorkoutDuration($workout_id);
                error_log("Exercício criado - Duração recalculada: {$new_duration}min para treino {$workout_id}");
                
                // Forçar atualização do progresso
                $new_progress = $workout_class->updateWorkoutProgress($workout_id);
                error_log("Exercício criado - Progresso atualizado: {$new_progress}% para treino {$workout_id}");
                
                return [
                    'success' => true,
                    'message' => 'Exercício criado com sucesso',
                    'exercise_id' => $this->db->lastInsertId(),
                    'duration' => $new_duration,
                    'progress' => $new_progress
                ];
            }
            
            return ['success' => false, 'message' => 'Erro ao criar exercício'];
        } catch (PDOException $e) {
            error_log("Erro ao criar exercício: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function getWorkoutExercises($workout_id) {
        try {
            if (empty($workout_id)) {
                return [];
            }
            
            $sql = "SELECT * FROM {$this->table} WHERE workout_id = ? ORDER BY order_index ASC, id ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$workout_id]);
            
            $exercises = $stmt->fetchAll();
            
            // Garantir que todos os campos tenham valores padrão
            foreach ($exercises as &$exercise) {
                $exercise['sets'] = $exercise['sets'] ?? 3;
                $exercise['reps'] = $exercise['reps'] ?? 10;
                $exercise['weight'] = $exercise['weight'] ?? 0;
                $exercise['rest_time'] = $exercise['rest_time'] ?? 60;
                $exercise['muscle_group'] = $exercise['muscle_group'] ?? 'Geral';
            }
            
            return $exercises;
        } catch (PDOException $e) {
            error_log("Erro ao buscar exercícios do treino {$workout_id}: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            if (empty($id)) {
                return false;
            }
            
            $sql = "SELECT * FROM {$this->table} WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            
            $exercise = $stmt->fetch();
            
            if ($exercise) {
                // Garantir valores padrão
                $exercise['sets'] = $exercise['sets'] ?? 3;
                $exercise['reps'] = $exercise['reps'] ?? 10;
                $exercise['weight'] = $exercise['weight'] ?? 0;
                $exercise['rest_time'] = $exercise['rest_time'] ?? 60;
                $exercise['muscle_group'] = $exercise['muscle_group'] ?? 'Geral';
            }
            
            return $exercise;
        } catch (PDOException $e) {
            error_log("Erro ao buscar exercício {$id}: " . $e->getMessage());
            return false;
        }
    }
    
    public function update($id, $data) {
        try {
            if (empty($id)) {
                return ['success' => false, 'message' => 'ID do exercício é obrigatório'];
            }
            
            $fields = [];
            $values = [];
            
            $allowed_fields = ['name', 'muscle_group', 'sets', 'reps', 'weight', 'rest_time', 'notes', 'order_index'];
            
            foreach ($allowed_fields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "{$field} = ?";
                    
                    // Tratamento específico para cada campo
                    if ($field === 'name') {
                        $values[] = trim($data[$field]);
                    } elseif (in_array($field, ['sets', 'reps', 'rest_time'])) {
                        $values[] = intval($data[$field]);
                    } elseif ($field === 'weight') {
                        $values[] = floatval($data[$field]);
                    } else {
                        $values[] = $data[$field];
                    }
                }
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'Nenhum campo para atualizar'];
            }
            
            $values[] = $id;
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute($values)) {
                // ATUALIZAR PROGRESSO E DURAÇÃO DO TREINO
                $exercise_data = $this->getById($id);
                if ($exercise_data && isset($exercise_data['workout_id'])) {
                    require_once 'Workout.php';
                    $workout_class = new Workout();
                    
                    // Forçar recálculo da duração
                    $new_duration = $workout_class->calculateWorkoutDuration($exercise_data['workout_id']);
                    error_log("Exercício atualizado - Duração recalculada: {$new_duration}min para treino {$exercise_data['workout_id']}");
                    
                    // Forçar atualização do progresso
                    $new_progress = $workout_class->updateWorkoutProgress($exercise_data['workout_id']);
                    error_log("Exercício atualizado - Progresso atualizado: {$new_progress}% para treino {$exercise_data['workout_id']}");
                    
                    return [
                        'success' => true, 
                        'message' => 'Exercício atualizado com sucesso',
                        'duration' => $new_duration,
                        'progress' => $new_progress
                    ];
                }
                
                return ['success' => true, 'message' => 'Exercício atualizado com sucesso'];
            }
            
            return ['success' => false, 'message' => 'Erro ao atualizar exercício'];
        } catch (PDOException $e) {
            error_log("Erro ao atualizar exercício {$id}: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function delete($id) {
        try {
            if (empty($id)) {
                return ['success' => false, 'message' => 'ID do exercício é obrigatório'];
            }
            
            // Primeiro buscar o workout_id antes de deletar
            $exercise_data = $this->getById($id);
            $workout_id = $exercise_data ? $exercise_data['workout_id'] : null;
            
            $sql = "DELETE FROM {$this->table} WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute([$id])) {
                // ATUALIZAR PROGRESSO E DURAÇÃO DO TREINO
                if ($workout_id) {
                    require_once 'Workout.php';
                    $workout_class = new Workout();
                    
                    // Forçar recálculo da duração
                    $new_duration = $workout_class->calculateWorkoutDuration($workout_id);
                    error_log("Exercício excluído - Duração recalculada: {$new_duration}min para treino {$workout_id}");
                    
                    // Forçar atualização do progresso
                    $new_progress = $workout_class->updateWorkoutProgress($workout_id);
                    error_log("Exercício excluído - Progresso atualizado: {$new_progress}% para treino {$workout_id}");
                    
                    return [
                        'success' => true,
                        'message' => 'Exercício deletado com sucesso',
                        'duration' => $new_duration,
                        'progress' => $new_progress
                    ];
                }
                
                return ['success' => true, 'message' => 'Exercício deletado com sucesso'];
            }
            
            return ['success' => false, 'message' => 'Erro ao deletar exercício'];
        } catch (PDOException $e) {
            error_log("Erro ao excluir exercício {$id}: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function getByMuscleGroup($muscle_group) {
        try {
            if (empty($muscle_group)) {
                return [];
            }
            
            $sql = "SELECT DISTINCT name, muscle_group FROM {$this->table} WHERE muscle_group = ? ORDER BY name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$muscle_group]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao buscar exercícios por grupo muscular {$muscle_group}: " . $e->getMessage());
            return [];
        }
    }
    
    public function getMuscleGroups() {
        try {
            $sql = "SELECT DISTINCT muscle_group FROM {$this->table} WHERE muscle_group IS NOT NULL AND muscle_group != '' ORDER BY muscle_group";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $groups = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return $groups ?: [];
        } catch (PDOException $e) {
            error_log("Erro ao buscar grupos musculares: " . $e->getMessage());
            return [];
        }
    }
    
    public function reorderExercises($workout_id, $exercise_orders) {
        try {
            if (empty($workout_id) || empty($exercise_orders)) {
                return ['success' => false, 'message' => 'Workout ID e ordens são obrigatórios'];
            }
            
            $this->db->beginTransaction();
            
            foreach ($exercise_orders as $exercise_id => $order) {
                $sql = "UPDATE {$this->table} SET order_index = ? WHERE id = ? AND workout_id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([intval($order), $exercise_id, $workout_id]);
            }
            
            $this->db->commit();
            
            // Atualizar o treino após reordenar
            require_once 'Workout.php';
            $workout_class = new Workout();
            $workout_class->updateWorkoutProgress($workout_id);
            
            return ['success' => true, 'message' => 'Exercícios reordenados com sucesso'];
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Erro ao reordenar exercícios: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro ao reordenar exercícios: ' . $e->getMessage()];
        }
    }
    
    /**
     * Calcula a duração estimada de um exercício individual
     */
    public function calculateExerciseDuration($sets, $rest_time) {
        $sets = intval($sets) ?: 3;
        $rest_time = intval($rest_time) ?: 60;
        
        // 60 segundos por série (execução + preparação) + descanso entre séries
        $duration = ($sets * 60) + (($sets - 1) * $rest_time);
        return ceil($duration / 60); // Converter para minutos
    }
    
    /**
     * Busca exercícios com estatísticas
     */
    public function getExercisesWithStats($workout_id) {
        try {
            $exercises = $this->getWorkoutExercises($workout_id);
            
            $total_duration = 0;
            $total_exercises = count($exercises);
            
            foreach ($exercises as &$exercise) {
                $exercise['estimated_duration'] = $this->calculateExerciseDuration(
                    $exercise['sets'], 
                    $exercise['rest_time']
                );
                $total_duration += $exercise['estimated_duration'];
            }
            
            return [
                'exercises' => $exercises,
                'total_exercises' => $total_exercises,
                'total_duration' => $total_duration,
                'average_duration' => $total_exercises > 0 ? round($total_duration / $total_exercises, 1) : 0
            ];
        } catch (PDOException $e) {
            error_log("Erro ao buscar estatísticas dos exercícios: " . $e->getMessage());
            return [
                'exercises' => [],
                'total_exercises' => 0,
                'total_duration' => 0,
                'average_duration' => 0
            ];
        }
    }
}
?>