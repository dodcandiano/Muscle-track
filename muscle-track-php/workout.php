<?php
require_once 'includes/auth.php';
require_once 'classes/Workout.php';
require_once 'classes/Exercise.php';

requireAuth();

$workout_class = new Workout();
$exercise_class = new Exercise();
$user = getCurrentUser();

$workout_id = $_GET['id'] ?? 0;
$workout = $workout_class->getById($workout_id, $user['id']);

if (!$workout) {
    header('Location: dashboard.php');
    exit;
}

$exercises = $exercise_class->getWorkoutExercises($workout_id);

// Recalcular duração sempre que a página carregar
$workout_class->calculateWorkoutDuration($workout_id);
$workout_class->updateWorkoutProgress($workout_id);

// Recarregar dados atualizados
$workout = $workout_class->getById($workout_id, $user['id']);
$exercises = $exercise_class->getWorkoutExercises($workout_id);

$page_title = $workout['name'] . ' - MuscleTrack';
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-primary mb-2"><?php echo htmlspecialchars($workout['name']); ?></h1>
            <p class="text-muted">
                <?php echo date('d/m/Y', strtotime($workout['date'])); ?> • 
                <span id="workoutDuration"><?php echo $workout['duration']; ?></span> min • 
                <span id="exercisesCount"><?php echo count($exercises); ?></span> exercícios
            </p>
        </div>
        <div class="flex gap-2">
            <button class="btn btn-secondary" onclick="goBack()">Voltar</button>
        </div>
    </div>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-2">Status</h3>
                <span class="status-badge status-<?php echo $workout['status']; ?>" id="workoutStatus">
                    <?php echo ucfirst($workout['status']); ?>
                </span>
                <div class="mt-3 flex gap-2">
                    <button class="btn btn-sm btn-outline" onclick="updateWorkoutStatus('planejado')">Planejar</button>
                    <button class="btn btn-sm btn-warning" onclick="updateWorkoutStatus('em-andamento')">Iniciar</button>
                    <button class="btn btn-sm btn-success" onclick="updateWorkoutStatus('concluido')">Concluir</button>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-2">Progresso</h3>
                <div class="flex justify-between mb-1">
                    <span>Progresso</span>
                    <span class="font-semibold" id="workoutProgress"><?php echo $workout['progress']; ?>%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                    <div class="bg-blue-500 h-2 rounded-full" id="progressBar" style="width: <?php echo $workout['progress']; ?>%"></div>
                </div>
                <p class="text-sm text-gray-600" id="exercisesInfo"><?php echo count($exercises); ?> exercícios</p>
            </div>
        </div>
    </div>
    
    <?php if (!empty($workout['description'])): ?>
    <div class="card mb-6">
        <div class="card-body">
            <h3 class="card-title mb-2">Descrição</h3>
            <p class="text-muted"><?php echo htmlspecialchars($workout['description']); ?></p>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Exercícios</h3>
            <button class="btn btn-primary btn-sm" onclick="showExerciseModal()" id="addExerciseBtn">
                + Adicionar Exercício
            </button>
        </div>
        <div class="card-body">
            <?php if (empty($exercises)): ?>
                <div class="text-center p-6">
                    <p class="text-muted mb-4">Nenhum exercício cadastrado</p>
                    <button class="btn btn-primary" onclick="showExerciseModal()">Adicionar Primeiro Exercício</button>
                </div>
            <?php else: ?>
                <div class="space-y-4" id="exercisesList">
                    <?php foreach ($exercises as $ex): ?>
                        <div class="exercise-item border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold"><?php echo htmlspecialchars($ex['name']); ?></h4>
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">
                                    <?php echo htmlspecialchars($ex['muscle_group'] ?? 'Geral'); ?>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-3">
                                <div>
                                    <span class="text-sm text-gray-600">Séries:</span>
                                    <div class="font-semibold"><?php echo $ex['sets']; ?></div>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600">Repetições:</span>
                                    <div class="font-semibold"><?php echo $ex['reps']; ?></div>
                                </div>
                                <?php if ($ex['weight'] > 0): ?>
                                <div>
                                    <span class="text-sm text-gray-600">Peso:</span>
                                    <div class="font-semibold"><?php echo $ex['weight']; ?> kg</div>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <span class="text-sm text-gray-600">Descanso:</span>
                                    <div class="font-semibold"><?php echo $ex['rest_time']; ?>s</div>
                                </div>
                            </div>
                            
                            <?php if (!empty($ex['notes'])): ?>
                            <div class="mb-3">
                                <span class="text-sm text-gray-600">Notas:</span>
                                <p class="text-sm"><?php echo htmlspecialchars($ex['notes']); ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-outline btn-sm" onclick="editExercise(<?php echo $ex['id']; ?>)" 
                                        data-exercise-id="<?php echo $ex['id']; ?>">
                                    Editar
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteExercise(<?php echo $ex['id']; ?>)">
                                    Excluir
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Exercise Modal -->
<div id="exerciseModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Novo Exercício</h3>
            <button class="modal-close" onclick="hideExerciseModal()">&times;</button>
        </div>
        <form id="exerciseForm">
            <input type="hidden" id="exerciseId" name="id">
            <input type="hidden" name="workout_id" value="<?php echo $workout_id; ?>">
            
            <div class="modal-body">
                <div class="form-group">
                    <label for="exerciseName" class="form-label">Nome do Exercício *</label>
                    <input type="text" id="exerciseName" name="name" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="exerciseMuscleGroup" class="form-label">Grupo Muscular</label>
                    <select id="exerciseMuscleGroup" name="muscle_group" class="form-input">
                        <option value="">Selecione...</option>
                        <option value="Peito">Peito</option>
                        <option value="Costas">Costas</option>
                        <option value="Pernas">Pernas</option>
                        <option value="Ombros">Ombros</option>
                        <option value="Bíceps">Bíceps</option>
                        <option value="Tríceps">Tríceps</option>
                        <option value="Abdômen">Abdômen</option>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="exerciseSets" class="form-label">Séries *</label>
                        <input type="number" id="exerciseSets" name="sets" class="form-input" min="1" value="3" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="exerciseReps" class="form-label">Repetições *</label>
                        <input type="number" id="exerciseReps" name="reps" class="form-input" min="1" value="10" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="exerciseWeight" class="form-label">Peso (kg)</label>
                        <input type="number" id="exerciseWeight" name="weight" class="form-input" min="0" step="0.5" value="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="exerciseRestTime" class="form-label">Descanso (seg)</label>
                        <input type="number" id="exerciseRestTime" name="rest_time" class="form-input" min="0" value="60">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="exerciseNotes" class="form-label">Notas</label>
                    <textarea id="exerciseNotes" name="notes" class="form-input" rows="3"></textarea>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="hideExerciseModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>

<style>
/* ... (mantenha o mesmo CSS anterior) ... */
</style>

<script>
const sessionId = '<?php echo $_SESSION['session_id']; ?>';
const workoutId = <?php echo $workout_id; ?>;
let currentExerciseId = null;
let workoutStatus = '<?php echo $workout['status']; ?>';

function goBack() {
    window.history.back();
}

function showExerciseModal(exerciseId = null) {
    // Verificar se o treino está concluído
    if (workoutStatus === 'concluido') {
        if (confirm('Este treino está marcado como concluído. Deseja reabri-lo para edição?')) {
            updateWorkoutStatus('em-andamento').then(() => {
                // Após reabrir, mostrar o modal
                actuallyShowExerciseModal(exerciseId);
            });
            return;
        } else {
            return; // Usuário cancelou
        }
    }
    
    actuallyShowExerciseModal(exerciseId);
}

function actuallyShowExerciseModal(exerciseId = null) {
    const modal = document.getElementById('exerciseModal');
    const title = document.getElementById('modalTitle');
    const form = document.getElementById('exerciseForm');
    
    if (exerciseId) {
        title.textContent = 'Editar Exercício';
        loadExerciseData(exerciseId);
    } else {
        title.textContent = 'Novo Exercício';
        form.reset();
        document.getElementById('exerciseId').value = '';
    }
    
    modal.style.display = 'block';
    currentExerciseId = exerciseId;
}

function hideExerciseModal() {
    document.getElementById('exerciseModal').style.display = 'none';
    document.getElementById('exerciseForm').reset();
    currentExerciseId = null;
}

async function loadExerciseData(exerciseId) {
    try {
        const response = await fetch(`api/exercises.php?action=get&id=${exerciseId}&session_id=${sessionId}`);
        const result = await response.json();
        
        if (result.success) {
            const exercise = result.exercise;
            document.getElementById('exerciseId').value = exercise.id;
            document.getElementById('exerciseName').value = exercise.name || '';
            document.getElementById('exerciseMuscleGroup').value = exercise.muscle_group || '';
            document.getElementById('exerciseSets').value = exercise.sets || 3;
            document.getElementById('exerciseReps').value = exercise.reps || 10;
            document.getElementById('exerciseWeight').value = exercise.weight || 0;
            document.getElementById('exerciseRestTime').value = exercise.rest_time || 60;
            document.getElementById('exerciseNotes').value = exercise.notes || '';
        } else {
            alert('Erro ao carregar exercício: ' + result.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao carregar exercício');
    }
}

function editExercise(exerciseId) {
    showExerciseModal(exerciseId);
}

async function deleteExercise(exerciseId) {
    if (workoutStatus === 'concluido') {
        if (!confirm('Este treino está concluído. Deseja reabri-lo para excluir o exercício?')) {
            return;
        }
        await updateWorkoutStatus('em-andamento');
    }
    
    if (confirm('Tem certeza que deseja excluir este exercício?')) {
        try {
            const response = await fetch(`api/exercises.php?id=${exerciseId}&session_id=${sessionId}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Exercício excluído com sucesso!');
                updateWorkoutDisplay(); // Atualizar display sem recarregar
            } else {
                alert('Erro ao excluir exercício: ' + result.message);
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao excluir exercício');
        }
    }
}

async function updateWorkoutStatus(status) {
    try {
        const data = { status: status };
        
        const response = await fetch(`api/workouts.php?id=${workoutId}&session_id=${sessionId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            workoutStatus = status;
            updateWorkoutDisplay();
            return true;
        } else {
            alert('Erro ao atualizar status: ' + result.message);
            return false;
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao atualizar status');
        return false;
    }
}

// Atualizar display sem recarregar a página
async function updateWorkoutDisplay() {
    try {
        const response = await fetch(`api/workouts.php?action=get&id=${workoutId}&session_id=${sessionId}`);
        const result = await response.json();
        
        if (result.success) {
            const workout = result.workout;
            
            // Atualizar elementos da página
            document.getElementById('workoutDuration').textContent = workout.duration;
            document.getElementById('workoutProgress').textContent = workout.progress + '%';
            document.getElementById('progressBar').style.width = workout.progress + '%';
            document.getElementById('workoutStatus').textContent = workout.status.charAt(0).toUpperCase() + workout.status.slice(1);
            document.getElementById('workoutStatus').className = 'status-badge status-' + workout.status;
            
            workoutStatus = workout.status;
            
            // Atualizar contador de exercícios
            document.getElementById('exercisesCount').textContent = result.workout.exercises?.length || 0;
            document.getElementById('exercisesInfo').textContent = (result.workout.exercises?.length || 0) + ' exercícios';
        }
    } catch (error) {
        console.error('Erro ao atualizar display:', error);
    }
}

// Form submission
document.getElementById('exerciseForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Convert number fields
    data.sets = parseInt(data.sets);
    data.reps = parseInt(data.reps);
    data.weight = parseFloat(data.weight);
    data.rest_time = parseInt(data.rest_time);
    
    try {
        const exerciseId = data.id;
        const url = exerciseId ? 
            `api/exercises.php?id=${exerciseId}&session_id=${sessionId}` :
            `api/exercises.php?session_id=${sessionId}`;
        
        const method = exerciseId ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Exercício salvo com sucesso!');
            hideExerciseModal();
            await updateWorkoutDisplay(); // Atualizar display
        } else {
            alert('Erro ao salvar exercício: ' + result.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao salvar exercício: ' + error.message);
    }
});

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('exerciseModal');
    if (event.target === modal) {
        hideExerciseModal();
    }
});

// Debug info
console.log('Workout ID:', workoutId);
console.log('Session ID:', sessionId);
console.log('Workout Status:', workoutStatus);
console.log('Exercises:', <?php echo count($exercises); ?>);
</script>

<?php include 'includes/footer.php'; ?>