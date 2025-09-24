<?php
class Database {
    private $db_file = __DIR__ . '/../database/muscle_track.db';
    private $pdo;
    
    public function __construct() {
        try {
            // Criar diretório do banco se não existir
            $db_dir = dirname($this->db_file);
            if (!is_dir($db_dir)) {
                mkdir($db_dir, 0755, true);
            }
            
            $this->pdo = new PDO('sqlite:' . $this->db_file);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Criar tabelas se não existirem
            $this->createTables();
        } catch (PDOException $e) {
            die('Erro na conexão com o banco de dados: ' . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    private function createTables() {
        // Tabela de usuários
        $sql_users = "
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(20),
            birth_date DATE,
            height DECIMAL(5,2),
            weight DECIMAL(5,2),
            goal TEXT,
            experience_level VARCHAR(50),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Tabela de treinos
        $sql_workouts = "
        CREATE TABLE IF NOT EXISTS workouts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            date DATE NOT NULL,
            duration INTEGER DEFAULT 0,
            progress INTEGER DEFAULT 0,
            status VARCHAR(50) DEFAULT 'planejado',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // Tabela de exercícios
        $sql_exercises = "
        CREATE TABLE IF NOT EXISTS exercises (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            workout_id INTEGER NOT NULL,
            name VARCHAR(100) NOT NULL,
            muscle_group VARCHAR(50),
            sets INTEGER DEFAULT 0,
            reps INTEGER DEFAULT 0,
            weight DECIMAL(5,2) DEFAULT 0,
            rest_time INTEGER DEFAULT 60,
            notes TEXT,
            order_index INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (workout_id) REFERENCES workouts(id) ON DELETE CASCADE
        )";
        
        // Tabela de progresso
        $sql_progress = "
        CREATE TABLE IF NOT EXISTS progress (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            date DATE NOT NULL,
            weight DECIMAL(5,2),
            body_fat DECIMAL(5,2),
            muscle_mass DECIMAL(5,2),
            notes TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        // Tabela de sessões
        $sql_sessions = "
        CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(255) PRIMARY KEY,
            user_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            expires_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )";
        
        try {
            $this->pdo->exec($sql_users);
            $this->pdo->exec($sql_workouts);
            $this->pdo->exec($sql_exercises);
            $this->pdo->exec($sql_progress);
            $this->pdo->exec($sql_sessions);
        } catch (PDOException $e) {
            die('Erro ao criar tabelas: ' . $e->getMessage());
        }
    }
}
?>

