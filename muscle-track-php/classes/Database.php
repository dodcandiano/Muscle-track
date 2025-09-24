<?php
if (!class_exists('Database')) {
    class Database {
        private $db_file;
        private $pdo;
        
        public function __construct() {
            $this->db_file = __DIR__ . '/../database/muscle_track.db';
            
            try {
                $db_dir = dirname($this->db_file);
                if (!is_dir($db_dir)) {
                    mkdir($db_dir, 0755, true);
                }
                
                $this->pdo = new PDO('sqlite:' . $this->db_file);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                $this->createTables();
            } catch (PDOException $e) {
                error_log('Erro Database: ' . $e->getMessage());
                throw new Exception('Erro na conexão com o banco de dados: ' . $e->getMessage());
            }
        }
        
        public function getConnection() {
            return $this->pdo;
        }
        
        private function createTables() {
            // ... (o mesmo código anterior, mas vou simplificar para garantir)
            $tables = [
                "CREATE TABLE IF NOT EXISTS users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )",
                
                "CREATE TABLE IF NOT EXISTS workouts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL,
                    name VARCHAR(100) NOT NULL,
                    description TEXT,
                    date DATE NOT NULL,
                    duration INTEGER DEFAULT 0,
                    progress INTEGER DEFAULT 0,
                    status VARCHAR(50) DEFAULT 'planejado',
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )",
                
                "CREATE TABLE IF NOT EXISTS exercises (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    workout_id INTEGER NOT NULL,
                    name VARCHAR(100) NOT NULL,
                    muscle_group VARCHAR(50),
                    sets INTEGER DEFAULT 3,
                    reps INTEGER DEFAULT 10,
                    weight DECIMAL(5,2) DEFAULT 0,
                    rest_time INTEGER DEFAULT 60,
                    notes TEXT,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (workout_id) REFERENCES workouts(id) ON DELETE CASCADE
                )",
                
                "CREATE TABLE IF NOT EXISTS sessions (
                    id VARCHAR(255) PRIMARY KEY,
                    user_id INTEGER NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    expires_at DATETIME NOT NULL,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                )"
            ];
            
            foreach ($tables as $sql) {
                try {
                    $this->pdo->exec($sql);
                } catch (PDOException $e) {
                    // Ignora erro se tabela já existe
                }
            }
            
            $this->createDemoUser();
        }
        
        private function createDemoUser() {
            try {
                $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM users");
                $result = $stmt->fetch();
                
                if ($result['count'] == 0) {
                    $hashed_password = password_hash('demo123', PASSWORD_DEFAULT);
                    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute(['Usuário Demo', 'demo@muscletrack.com', $hashed_password]);
                }
            } catch (PDOException $e) {
                // Ignora erro
            }
        }
    }
}
?>