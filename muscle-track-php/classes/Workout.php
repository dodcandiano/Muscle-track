<?php
require_once __DIR__ . '/Database.php';

class Workout {
    private $db;
    private $table = 'workouts';
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($user_id, $data) {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, name, description, date, duration, status) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                $user_id,
                $data['name'] ?? 'Novo Treino',
                $data['description'] ?? '',
                $data['date'] ?? date('Y-m-d'),
                $data['duration'] ?? 0,
                $data['status'] ?? 'planejado'
            ]);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Treino criado com sucesso',
                    'workout_id' => $this->db->lastInsertId()
                ];
            }
            
            return ['success' => false, 'message' => 'Erro ao criar treino'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function getUserWorkouts($user_id, $limit = 50) {
        try {
            $sql = "SELECT w.*, COUNT(e.id) as exercise_count 
                    FROM {$this->table} w 
                    LEFT JOIN exercises e ON w.id = e.workout_id 
                    WHERE w.user_id = ? 
                    GROUP BY w.id 
                    ORDER BY w.date DESC, w.created_at DESC 
                    LIMIT ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $limit]);
            
            $workouts = $stmt->fetchAll();
            
            // Garantir que todos os campos existem
            foreach ($workouts as &$workout) {
                $workout['exercise_count'] = $workout['exercise_count'] ?? 0;
                $workout['progress'] = $workout['progress'] ?? 0;
                $workout['duration'] = $workout['duration'] ?? 0;
                $workout['status'] = $workout['status'] ?? 'planejado';
            }
            
            return $workouts;
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getById($id, $user_id = null) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = ?";
            $params = [$id];
            
            if ($user_id) {
                $sql .= " AND user_id = ?";
                $params[] = $user_id;
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            $workout = $stmt->fetch();
            
            if ($workout) {
                // Garantir que todos os campos existem
                $workout['progress'] = $workout['progress'] ?? 0;
                $workout['duration'] = $workout['duration'] ?? 0;
                $workout['status'] = $workout['status'] ?? 'planejado';
            }
            
            return $workout;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function update($id, $user_id, $data) {
        try {
            $fields = [];
            $values = [];
            
            $allowed_fields = ['name', 'description', 'date', 'duration', 'progress', 'status'];
            
            foreach ($allowed_fields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "{$field} = ?";
                    $values[] = $data[$field];
                }
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'Nenhum campo para atualizar'];
            }
            
            $fields[] = "updated_at = CURRENT_TIMESTAMP";
            $values[] = $id;
            $values[] = $user_id;
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute($values)) {
                // Atualizar progresso automaticamente baseado no status
                if (isset($data['status'])) {
                    if ($data['status'] === 'concluido') {
                        $this->db->exec("UPDATE workouts SET progress = 100 WHERE id = $id");
                    } elseif ($data['status'] === 'planejado') {
                        $this->db->exec("UPDATE workouts SET progress = 0 WHERE id = $id");
                    } elseif ($data['status'] === 'em-andamento') {
                        // Recalcular progresso baseado em exercícios
                        $this->updateWorkoutProgress($id);
                    }
                }
                
                return ['success' => true, 'message' => 'Treino atualizado com sucesso'];
            }
            
            return ['success' => false, 'message' => 'Erro ao atualizar treino'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function delete($id, $user_id) {
        try {
            // Primeiro deletar os exercícios associados (cascade deveria funcionar, mas vamos garantir)
            $sql_delete_exercises = "DELETE FROM exercises WHERE workout_id = ?";
            $stmt_exercises = $this->db->prepare($sql_delete_exercises);
            $stmt_exercises->execute([$id]);
            
            // Agora deletar o treino
            $sql = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute([$id, $user_id])) {
                return ['success' => true, 'message' => 'Treino deletado com sucesso'];
            }
            
            return ['success' => false, 'message' => 'Erro ao deletar treino'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function getUserStats($user_id) {
        try {
            // Total de treinos
            $sql_total = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ?";
            $stmt = $this->db->prepare($sql_total);
            $stmt->execute([$user_id]);
            $total_workouts = $stmt->fetch()['total'];
            
            // Treinos concluídos
            $sql_completed = "SELECT COUNT(*) as completed FROM {$this->table} WHERE user_id = ? AND status = 'concluido'";
            $stmt = $this->db->prepare($sql_completed);
            $stmt->execute([$user_id]);
            $completed_workouts = $stmt->fetch()['completed'];
            
            // Progresso médio
            $sql_avg = "SELECT AVG(progress) as avg_progress FROM {$this->table} WHERE user_id = ?";
            $stmt = $this->db->prepare($sql_avg);
            $stmt->execute([$user_id]);
            $avg_progress = $stmt->fetch()['avg_progress'] ?? 0;
            
            // Tempo total de treino
            $sql_time = "SELECT SUM(duration) as total_time FROM {$this->table} WHERE user_id = ?";
            $stmt = $this->db->prepare($sql_time);
            $stmt->execute([$user_id]);
            $total_time = $stmt->fetch()['total_time'] ?? 0;
            
            return [
                'total_workouts' => (int) $total_workouts,
                'completed_workouts' => (int) $completed_workouts,
                'average_progress' => round($avg_progress, 1),
                'total_time_minutes' => (int) $total_time,
                'completion_rate' => $total_workouts > 0 ? round(($completed_workouts / $total_workouts) * 100, 1) : 0
            ];
        } catch (PDOException $e) {
            return [
                'total_workouts' => 0,
                'completed_workouts' => 0,
                'average_progress' => 0,
                'total_time_minutes' => 0,
                'completion_rate' => 0
            ];
        }
    }
    
    public function getRecentWorkouts($user_id, $days = 7) {
        try {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE user_id = ? AND date >= date('now', '-{$days} days') 
                    ORDER BY date DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            
            $workouts = $stmt->fetchAll();
            
            // Garantir que todos os campos existem
            foreach ($workouts as &$workout) {
                $workout['progress'] = $workout['progress'] ?? 0;
                $workout['duration'] = $workout['duration'] ?? 0;
                $workout['status'] = $workout['status'] ?? 'planejado';
            }
            
            return $workouts;
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function calculateWorkoutDuration($workout_id) {
        try {
            require_once 'Exercise.php';
            $exercise_class = new Exercise();
            $exercises = $exercise_class->getWorkoutExercises($workout_id);
            
            $total_duration = 0;
            
            foreach ($exercises as $exercise) {
                $sets = $exercise['sets'] ?? 3;
                $rest_time = $exercise['rest_time'] ?? 60;
                
                // Cálculo mais realista: 45 segundos por série + descanso entre séries
                $exercise_time = ($sets * 45) + (($sets - 1) * $rest_time);
                $total_duration += $exercise_time;
            }
            
            // Converter para minutos (arredondar para cima)
            $total_minutes = ceil($total_duration / 60);
            
            // Atualizar duração do treino
            $sql = "UPDATE workouts SET duration = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$total_minutes, $workout_id]);
            
            return $total_minutes;
            
        } catch (PDOException $e) {
            error_log("Erro ao calcular duração do treino {$workout_id}: " . $e->getMessage());
            return 0;
        }
    }
    
    public function updateWorkoutProgress($workout_id) {
        try {
            require_once 'Exercise.php';
            $exercise_class = new Exercise();
            $exercises = $exercise_class->getWorkoutExercises($workout_id);
            
            $workout_data = $this->getById($workout_id);
            
            // Se o treino está concluído, progresso = 100%
            if ($workout_data && $workout_data['status'] === 'concluido') {
                $progress = 100;
            } else {
                $total_exercises = count($exercises);
                
                if ($total_exercises === 0) {
                    $progress = 0;
                } else {
                    // Cada exercício contribui com uma parte do progresso
                    $progress_per_exercise = min(30, 100 / max(1, $total_exercises));
                    $progress = min(90, $progress_per_exercise * $total_exercises);
                    
                    // Se está em andamento, dar um boost no progresso
                    if ($workout_data && $workout_data['status'] === 'em-andamento') {
                        $progress = min(100, $progress + 20);
                    }
                }
            }
            
            // Atualizar progresso do treino
            $sql = "UPDATE workouts SET progress = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([round($progress), $workout_id]);
            
            return $progress;
            
        } catch (PDOException $e) {
            error_log("Erro ao atualizar progresso do treino {$workout_id}: " . $e->getMessage());
            return 0;
        }
    }
}
?>