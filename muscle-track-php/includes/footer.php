    </main>
    
    <?php if (!isset($hide_navigation) || !$hide_navigation): ?>
    <nav class="bottom-navigation">
        <a href="dashboard.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
            <img src="assets/icon_dumbbell.png" alt="Treinos" class="nav-icon">
            <span class="nav-label">Treinos</span>
        </a>
        <a href="progress.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'progress.php') ? 'active' : ''; ?>">
            <img src="assets/icon_graph.png" alt="Progresso" class="nav-icon">
            <span class="nav-label">Progresso</span>
        </a>
        <a href="profile.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>">
            <img src="assets/icon_stopwatch.png" alt="Perfil" class="nav-icon">
            <span class="nav-label">Perfil</span>
        </a>
    </nav>
    <?php endif; ?>
    
    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
    
    <?php if (isset($additional_scripts)): ?>
        <?php foreach ($additional_scripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
</body>
</html>

