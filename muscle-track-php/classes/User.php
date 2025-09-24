<?php
require_once __DIR__ . '/Database.php';

class User {
    private $db;
    private $table = 'users';
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function register($name, $email, $password) {
        try {
            if ($this->emailExists($email)) {
                return ['success' => false, 'message' => 'Email já está em uso'];
            }
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO {$this->table} (name, email, password) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute([$name, $email, $hashed_password])) {
                return [
                    'success' => true, 
                    'message' => 'Usuário registrado com sucesso',
                    'user_id' => $this->db->lastInsertId()
                ];
            }
            
            return ['success' => false, 'message' => 'Erro ao registrar usuário'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    public function login($email, $password) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$email]);
            
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $session_id = $this->createSession($user['id']);
                
                return [
                    'success' => true,
                    'message' => 'Login realizado com sucesso',
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email']
                    ],
                    'session_id' => $session_id
                ];
            }
            
            return ['success' => false, 'message' => 'Email ou senha incorretos'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
    
    private function emailExists($email, $exclude_user_id = null) {
        $sql = "SELECT id FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($exclude_user_id !== null) {
            $sql .= " AND id != ?";
            $params[] = $exclude_user_id;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
    
    private function createSession($user_id) {
        $session_id = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        $sql = "INSERT INTO sessions (id, user_id, expires_at) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$session_id, $user_id, $expires_at]);
        
        return $session_id;
    }
    
    public function validateSession($session_id) {
        try {
            $sql = "SELECT s.*, u.name, u.email 
                    FROM sessions s 
                    JOIN users u ON s.user_id = u.id 
                    WHERE s.id = ? AND s.expires_at > datetime('now')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$session_id]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function logout($session_id) {
        try {
            $sql = "DELETE FROM sessions WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$session_id]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function getUserById($id) {
        try {
            $sql = "SELECT id, name, email, bio, created_at FROM {$this->table} WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function updateProfile($user_id, $name, $email, $bio = null) {
        try {
            if ($this->emailExists($email, $user_id)) {
                return ['success' => false, 'message' => 'Email já está em uso por outro usuário'];
            }
            
            $sql = "UPDATE {$this->table} SET name = ?, email = ?";
            $params = [$name, $email];
            
            if ($bio !== null) {
                $sql .= ", bio = ?";
                $params[] = $bio;
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $user_id;
            
            $stmt = $this->db->prepare($sql);
            
            if ($stmt->execute($params)) {
                return [
                    'success' => true, 
                    'message' => 'Perfil atualizado com sucesso'
                ];
            }
            
            return ['success' => false, 'message' => 'Erro ao atualizar perfil'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
        }
    }
}
?>