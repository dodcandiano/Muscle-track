<?php
require_once 'includes/auth.php';
require_once 'classes/Workout.php';

requireAuth();

$workout = new Workout();
$user = getCurrentUser();

// Buscar dados para o progresso
$stats = $workout->getUserStats($user['id']);
$recent_workouts = $workout->getRecentWorkouts($user['id'], 30);

// Calcular dados para gráficos
$weekly_data = [];
$monthly_data = [];

// Agrupar treinos por semana (últimas 4 semanas)
for ($i = 3; $i >= 0; $i--) {
    $week_start = date('Y-m-d', strtotime("-{$i} weeks monday"));
    $week_end = date('Y-m-d', strtotime("-{$i} weeks sunday"));
    
    $week_workouts = array_filter($recent_workouts, function($w) use ($week_start, $week_end) {
        return $w['date'] >= $week_start && $w['date'] <= $week_end && $w['status'] === 'concluido';
    });
    
    $weekly_data[] = [
        'week' => 'Sem ' . (4 - $i),
        'workouts' => count($week_workouts),
        'total_time' => array_sum(array_column($week_workouts, 'duration'))
    ];
}

$page_title = 'Progresso - MuscleTrack';
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <!-- Header da página -->
    <div class="mb-6">
        <h1 class="text-primary mb-2">Progresso</h1>
        <p class="text-muted">Acompanhe sua evolução nos treinos</p>
    </div>
    
    <!-- Cards de estatísticas principais -->
    <div class="stats-grid">
        <div class="stat-card">
            <img src="assets/icon_dumbbell.png" alt="Total de Treinos" class="stat-icon">
            <div class="stat-value"><?php echo $stats['total_workouts']; ?></div>
            <div class="stat-label">Total de Treinos</div>
        </div>
        
        <div class="stat-card">
            <img src="assets/icon_stopwatch.png" alt="Tempo Total" class="stat-icon">
            <div class="stat-value"><?php echo floor($stats['total_time_minutes'] / 60); ?>h</div>
            <div class="stat-label">Tempo Total</div>
        </div>
        
        <div class="stat-card">
            <img src="assets/icon_graph.png" alt="Taxa de Conclusão" class="stat-icon">
            <div class="stat-value"><?php echo $stats['completion_rate']; ?>%</div>
            <div class="stat-label">Taxa de Conclusão</div>
        </div>
        
        <div class="stat-card">
            <img src="assets/icon_barbell.png" alt="Progresso Médio" class="stat-icon">
            <div class="stat-value"><?php echo $stats['average_progress']; ?>%</div>
            <div class="stat-label">Progresso Médio</div>
        </div>
    </div>
    
    <!-- Gráfico de treinos por semana -->
    <div class="card mb-6">
        <div class="card-header">
            <h3 class="card-title">Treinos por Semana</h3>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="weeklyChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Progresso detalhado -->
    <div class="grid grid-cols-1 gap-6">
        <!-- Metas e conquistas -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Metas e Conquistas</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 gap-4">
                    <div class="achievement-item">
                        <div class="achievement-icon">🏆</div>
                        <div>
                            <h4>Primeira Semana</h4>
                            <p class="text-muted">Complete 3 treinos em uma semana</p>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill" style="width: <?php echo min(100, (count(array_filter($recent_workouts, function($w) { return $w['date'] >= date('Y-m-d', strtotime('monday this week')); })) / 3) * 100); ?>%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="achievement-item">
                        <div class="achievement-icon">💪</div>
                        <div>
                            <h4>Consistência</h4>
                            <p class="text-muted">10 treinos concluídos</p>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill" style="width: <?php echo min(100, ($stats['completed_workouts'] / 10) * 100); ?>%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="achievement-item">
                        <div class="achievement-icon">⏱️</div>
                        <div>
                            <h4>Maratonista</h4>
                            <p class="text-muted">20 horas de treino</p>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill" style="width: <?php echo min(100, (($stats['total_time_minutes'] / 60) / 20) * 100); ?>%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="achievement-item">
                        <div class="achievement-icon">🎯</div>
                        <div>
                            <h4>Perfeccionista</h4>
                            <p class="text-muted">90% de taxa de conclusão</p>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill" style="width: <?php echo min(100, ($stats['completion_rate'] / 90) * 100); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Histórico recente -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Histórico Recente</h3>
            </div>
            <div class="card-body">
                <?php if (empty($recent_workouts)): ?>
                    <div class="text-center p-6">
                        <img src="assets/icon_graph.png" alt="Sem dados" style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.5;">
                        <p class="text-muted">Nenhum treino encontrado nos últimos 30 dias</p>
                    </div>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach (array_slice($recent_workouts, 0, 10) as $w): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker status-<?php echo str_replace(' ', '-', strtolower($w['status'])); ?>"></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <h4><?php echo htmlspecialchars($w['name']); ?></h4>
                                        <span class="timeline-date"><?php echo date('d/m/Y', strtotime($w['date'])); ?></span>
                                    </div>
                                    <div class="timeline-meta">
                                        <span class="workout-status status-<?php echo str_replace(' ', '-', strtolower($w['status'])); ?>">
                                            <?php echo ucfirst($w['status']); ?>
                                        </span>
                                        <span><?php echo $w['duration']; ?> min</span>
                                        <span><?php echo $w['progress']; ?>% concluído</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}

.achievement-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: var(--muscle-light-gray);
    border-radius: var(--radius-md);
}

.achievement-icon {
    font-size: 2rem;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--muscle-white);
    border-radius: 50%;
    flex-shrink: 0;
}

.achievement-item h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    color: var(--muscle-dark-gray);
}

.achievement-item p {
    margin: 0;
    font-size: 0.875rem;
}

.timeline {
    position: relative;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--muscle-border);
}

.timeline-item {
    position: relative;
    padding-left: 3rem;
    margin-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: 8px;
    top: 0.5rem;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--muscle-border);
    border: 3px solid var(--muscle-white);
}

.timeline-marker.status-concluido {
    background: #22543D;
}

.timeline-marker.status-em-andamento {
    background: var(--muscle-red);
}

.timeline-marker.status-planejado {
    background: var(--muscle-gray);
}

.timeline-content {
    background: var(--muscle-white);
    padding: 1rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--muscle-border);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.timeline-header h4 {
    margin: 0;
    font-size: 1rem;
    color: var(--muscle-dark-gray);
}

.timeline-date {
    font-size: 0.875rem;
    color: var(--muscle-gray);
}

.timeline-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.875rem;
    color: var(--muscle-gray);
}

@media (max-width: 768px) {
    .grid-cols-2 {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }
    
    .timeline-header {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .timeline-meta {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
}
</style>

<script>
// Gráfico simples com Canvas
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('weeklyChart');
    const ctx = canvas.getContext('2d');
    
    const data = <?php echo json_encode($weekly_data); ?>;
    const maxWorkouts = Math.max(...data.map(d => d.workouts), 5);
    
    // Configurações do gráfico
    const padding = 40;
    const chartWidth = canvas.width - (padding * 2);
    const chartHeight = canvas.height - (padding * 2);
    const barWidth = chartWidth / data.length * 0.6;
    const barSpacing = chartWidth / data.length * 0.4;
    
    // Limpar canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Desenhar barras
    data.forEach((item, index) => {
        const barHeight = (item.workouts / maxWorkouts) * chartHeight;
        const x = padding + (index * (barWidth + barSpacing));
        const y = canvas.height - padding - barHeight;
        
        // Barra
        ctx.fillStyle = '#C53030';
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Valor no topo da barra
        ctx.fillStyle = '#4A5568';
        ctx.font = '12px Roboto';
        ctx.textAlign = 'center';
        ctx.fillText(item.workouts, x + barWidth/2, y - 5);
        
        // Label no eixo X
        ctx.fillText(item.week, x + barWidth/2, canvas.height - padding + 20);
    });
    
    // Eixos
    ctx.strokeStyle = '#E2E8F0';
    ctx.lineWidth = 1;
    
    // Eixo Y
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, canvas.height - padding);
    ctx.stroke();
    
    // Eixo X
    ctx.beginPath();
    ctx.moveTo(padding, canvas.height - padding);
    ctx.lineTo(canvas.width - padding, canvas.height - padding);
    ctx.stroke();
    
    // Título do eixo Y
    ctx.fillStyle = '#4A5568';
    ctx.font = '12px Roboto';
    ctx.textAlign = 'center';
    ctx.save();
    ctx.translate(15, canvas.height / 2);
    ctx.rotate(-Math.PI / 2);
    ctx.fillText('Treinos', 0, 0);
    ctx.restore();
});
</script>

<?php include 'includes/footer.php'; ?>

