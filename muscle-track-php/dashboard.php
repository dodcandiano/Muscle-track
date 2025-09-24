<?php
require_once 'includes/auth.php';
require_once 'classes/Workout.php';

requireAuth();

$workout = new Workout();
$user = getCurrentUser();

// Debug info
error_log("Dashboard - User ID: " . $user['id']);
error_log("Dashboard - Session ID: " . $_SESSION['session_id']);

// Buscar dados
$workouts = $workout->getUserWorkouts($user['id'], 10);
$stats = $workout->getUserStats($user['id']);

error_log("Dashboard - Workouts count: " . count($workouts));
error_log("Dashboard - Stats: " . print_r($stats, true));

$page_title = 'Treinos - MuscleTrack';
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-primary">Treinos</h1>
        <button class="btn btn-primary" onclick="createNewWorkout()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Novo Treino
        </button>
    </div>
    
    <!-- Stats -->
    <div class="stats-grid mb-6">
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['total_workouts']; ?></div>
            <div class="stat-label">Total de Treinos</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['completed_workouts']; ?></div>
            <div class="stat-label">Concluídos</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value"><?php echo $stats['completion_rate']; ?>%</div>
            <div class="stat-label">Taxa de Conclusão</div>
        </div>
    </div>

    <!-- Workouts List -->
    <div class="mb-6">
        <h2 class="mb-4">Seus Treinos</h2>
        
        <?php if (empty($workouts)): ?>
            <div class="card text-center p-6">
                <p class="text-muted mb-4">Nenhum treino encontrado</p>
                <button class="btn btn-primary" onclick="createNewWorkout()">Criar Primeiro Treino</button>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($workouts as $w): ?>
                    <div class="card cursor-pointer" onclick="viewWorkout(<?php echo $w['id']; ?>)">
                        <div class="card-body">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-lg font-semibold"><?php echo htmlspecialchars($w['name']); ?></h3>
                                    <p class="text-gray-600"><?php echo date('d/m/Y', strtotime($w['date'])); ?></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm 
                                    <?php echo $w['status'] === 'concluido' ? 'bg-green-100 text-green-800' : 
                                           ($w['status'] === 'em-andamento' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); ?>">
                                    <?php echo ucfirst($w['status']); ?>
                                </span>
                            </div>
                            
                            <div class="flex justify-between text-sm text-gray-600 mb-3">
                                <span><?php echo $w['exercise_count'] ?? 0; ?> exercícios</span>
                                <span><?php echo $w['duration']; ?> minutos</span>
                            </div>
                            
                            <div class="mb-2">
                                <div class="flex justify-between text-sm mb-1">
                                    <span>Progresso</span>
                                    <span class="font-semibold"><?php echo $w['progress']; ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: <?php echo $w['progress']; ?>%"></div>
                                </div>
                            </div>
                            
                            <div class="flex gap-2 mt-3">
                                <button class="btn btn-sm btn-outline" onclick="event.stopPropagation(); editWorkout(<?php echo $w['id']; ?>)">
                                    Editar
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="event.stopPropagation(); deleteWorkout(<?php echo $w['id']; ?>)">
                                    Excluir
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- New Workout Modal -->
<div id="newWorkoutModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Novo Treino</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form id="newWorkoutForm">
            <div class="modal-body">
                <div class="form-group">
                    <label for="workoutName" class="form-label">Nome do Treino</label>
                    <input type="text" id="workoutName" name="name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="workoutDate" class="form-label">Data</label>
                    <input type="date" id="workoutDate" name="date" class="form-input" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Criar</button>
            </div>
        </form>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    background-color: white;
    margin: 15% auto;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}
.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-align: center;
}
.stat-value {
    font-size: 2rem;
    font-weight: bold;
    color: #4A5568;
}
.stat-label {
    color: #718096;
    margin-top: 0.5rem;
}
.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
}
.btn-primary {
    background: #4299E1;
    color: white;
}
.btn-secondary {
    background: #A0AEC0;
    color: white;
}
.btn-outline {
    background: transparent;
    border: 1px solid #4299E1;
    color: #4299E1;
}
.btn-danger {
    background: #FC8181;
    color: white;
}
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
}
.form-group {
    margin-bottom: 1rem;
}
.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.form-input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #CBD5E0;
    border-radius: 4px;
}
</style>

<script>
function createNewWorkout() {
    document.getElementById('newWorkoutModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('newWorkoutModal').style.display = 'none';
}

function viewWorkout(id) {
    window.location.href = 'workout.php?id=' + id;
}

function editWorkout(id) {
    alert('Editar treino ' + id + ' - Funcionalidade em desenvolvimento');
}

function deleteWorkout(id) {
    if (confirm('Tem certeza que deseja excluir este treino?')) {
        fetch('api/workouts.php?id=' + id + '&session_id=<?php echo $_SESSION['session_id']; ?>', {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Treino excluído com sucesso!');
                location.reload();
            } else {
                alert('Erro: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao excluir treino: ' + error);
        });
    }
}

document.getElementById('newWorkoutForm').onsubmit = function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    fetch('api/workouts.php?session_id=<?php echo $_SESSION['session_id']; ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeModal();
            location.reload();
        } else {
            alert('Erro: ' + data.message);
        }
    })
    .catch(error => {
        alert('Erro ao criar treino: ' + error);
    });
};

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('newWorkoutModal');
    if (event.target === modal) {
        closeModal();
    }
}
</script>

<?php include 'includes/footer.php'; ?>