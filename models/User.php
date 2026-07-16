<?php
require_once './config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function register($data) {
        try {
            // Check if email exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$data['email']]);
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
            
            // Insert user
            $hashedPassword = hashPassword($data['password']);
            $token = generateRandomString();
            
            $stmt = $this->db->prepare("
                INSERT INTO users (email, password, first_name, last_name, role, status, verification_token)
                VALUES (?, ?, ?, ?, ?, 'pending', ?)
            ");
            
            $stmt->execute([
                $data['email'],
                $hashedPassword,
                $data['first_name'],
                $data['last_name'],
                $data['role'],
                $token
            ]);
            
            $userId = $this->db->lastInsertId();
            
            // Create role-specific record
            if ($data['role'] === 'intern') {
                $stmt = $this->db->prepare("INSERT INTO interns (user_id, school_name, school_year, field_of_study) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $userId,
                    $data['school_name'] ?? '',
                    $data['school_year'] ?? '',
                    $data['field_of_study'] ?? ''
                ]);
            } elseif ($data['role'] === 'supervisor') {
                $stmt = $this->db->prepare("INSERT INTO supervisors (user_id, department, position) VALUES (?, ?, ?)");
                $stmt->execute([
                    $userId,
                    $data['department'] ?? '',
                    $data['position'] ?? ''
                ]);
            } elseif ($data['role'] === 'admin') {
                $stmt = $this->db->prepare("INSERT INTO admins (user_id) VALUES (?)");
                $stmt->execute([$userId]);
            }
            
            // Send verification email
            sendVerificationEmail($data['email'], $data['first_name'], $token);
            
            return ['success' => true, 'message' => 'Registration successful. Please check your email to verify your account.', 'user_id' => $userId];
            
        } catch(PDOException $e) {
            error_log("Registration failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function login($email, $password) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, 
                       CASE 
                           WHEN u.role = 'intern' THEN i.id 
                           WHEN u.role = 'supervisor' THEN s.id 
                           WHEN u.role = 'admin' THEN a.id 
                       END as role_id
                FROM users u
                LEFT JOIN interns i ON u.id = i.user_id
                LEFT JOIN supervisors s ON u.id = s.user_id
                LEFT JOIN admins a ON u.id = a.user_id
                WHERE u.email = ?
            ");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }
            
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Account is not active. Please wait for admin approval.'];
            }
            
            if (!verifyPassword($password, $user['password'])) {
                return ['success' => false, 'message' => 'Invalid password'];
            }
            
            // Update last login
            $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['role_id'] = $user['role_id'];
            
            return ['success' => true, 'message' => 'Login successful', 'role' => $user['role']];
            
        } catch(PDOException $e) {
            error_log("Login failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
        }
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function verifyEmail($token) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET is_verified = TRUE, verification_token = NULL WHERE verification_token = ?");
            $stmt->execute([$token]);
            return ['success' => true, 'message' => 'Email verified successfully'];
        } catch(PDOException $e) {
            error_log("Verify email failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Verification failed: ' . $e->getMessage()];
        }
    }
    
    public function requestPasswordReset($email) {
        try {
            $stmt = $this->db->prepare("SELECT id, first_name FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return ['success' => false, 'message' => 'Email not found'];
            }
            
            $token = generateRandomString();
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $stmt = $this->db->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
            $stmt->execute([$token, $expiry, $user['id']]);
            
            // Send email with reset link
            sendPasswordResetEmail($email, $user['first_name'], $token);
            
            return ['success' => true, 'message' => 'Password reset link sent to your email'];
            
        } catch(PDOException $e) {
            error_log("Request password reset failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }
    
    public function resetPassword($token, $newPassword) {
        try {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
            $stmt->execute([$token]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return ['success' => false, 'message' => 'Invalid or expired token'];
            }
            
            $hashedPassword = hashPassword($newPassword);
            $stmt = $this->db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
            $stmt->execute([$hashedPassword, $user['id']]);
            
            return ['success' => true, 'message' => 'Password reset successful'];
            
        } catch(PDOException $e) {
            error_log("Reset password failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed: ' . $e->getMessage()];
        }
    }
    
    public function getUserById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, 
                       CASE 
                           WHEN u.role = 'intern' THEN i.* 
                           WHEN u.role = 'supervisor' THEN s.* 
                           WHEN u.role = 'admin' THEN a.* 
                       END as role_data
                FROM users u
                LEFT JOIN interns i ON u.id = i.user_id
                LEFT JOIN supervisors s ON u.id = s.user_id
                LEFT JOIN admins a ON u.id = a.user_id
                WHERE u.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Get user by id failed: " . $e->getMessage());
            return null;
        }
    }
    
    public function getAllUsers() {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, 
                       CASE 
                           WHEN u.role = 'intern' THEN i.school_name 
                           WHEN u.role = 'supervisor' THEN s.department 
                           ELSE NULL 
                       END as additional_info
                FROM users u
                LEFT JOIN interns i ON u.id = i.user_id
                LEFT JOIN supervisors s ON u.id = s.user_id
                ORDER BY u.created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get all users failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE users SET ";
            $updates = [];
            $params = [];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id') {
                    $updates[] = "$key = ?";
                    $params[] = $value;
                }
            }
            
            $sql .= implode(', ', $updates);
            $sql .= " WHERE id = ?";
            $params[] = $id;
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            error_log("Update user failed: " . $e->getMessage());
            return false;
        }
    }
}