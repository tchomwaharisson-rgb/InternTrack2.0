<?php
require_once './config/database.php';

class Admin {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT a.*, u.* 
                FROM admins a
                JOIN users u ON a.user_id = u.id
                WHERE a.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    public function getByUserId($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT a.*, u.* 
                FROM admins a
                JOIN users u ON a.user_id = u.id
                WHERE a.user_id = ?
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO admins (user_id, role_level)
                VALUES (?, ?)
            ");
            $stmt->execute([
                $data['user_id'],
                $data['role_level'] ?? 'admin'
            ]);
            
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE admins SET ";
            $updates = [];
            $params = [];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id' && $key !== 'user_id') {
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
            return false;
        }
    }
    
    public function getAllAdmins() {
        try {
            $stmt = $this->db->prepare("
                SELECT a.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as full_name,
                       u.email, u.status, u.last_login
                FROM admins a
                JOIN users u ON a.user_id = u.id
                ORDER BY u.created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function getStats() {
        try {
            $stats = [];
            
            // Total users
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM users");
            $stmt->execute();
            $stats['total_users'] = $stmt->fetch()['total'];
            
            // Total interns
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM interns");
            $stmt->execute();
            $stats['total_interns'] = $stmt->fetch()['total'];
            
            // Total supervisors
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM supervisors");
            $stmt->execute();
            $stats['total_supervisors'] = $stmt->fetch()['total'];
            
            // Pending registrations
            $stmt = $this->db->prepare("SELECT COUNT(*) as pending FROM users WHERE status = 'pending'");
            $stmt->execute();
            $stats['pending_registrations'] = $stmt->fetch()['pending'];
            
            // Total time logs today
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM time_logs WHERE DATE(clock_in) = CURDATE()");
            $stmt->execute();
            $stats['today_logs'] = $stmt->fetch()['total'];
            
            // Pending leave requests
            $stmt = $this->db->prepare("SELECT COUNT(*) as pending FROM leave_requests WHERE status = 'pending'");
            $stmt->execute();
            $stats['pending_leave'] = $stmt->fetch()['pending'];
            
            return $stats;
        } catch(PDOException $e) {
            error_log("Get stats failed: " . $e->getMessage());
            return [
                'total_users' => 0,
                'total_interns' => 0,
                'total_supervisors' => 0,
                'pending_registrations' => 0,
                'today_logs' => 0,
                'pending_leave' => 0
            ];
        }
    }
    
    public function getRecentActivities($limit = 10) {
        try {
            $stmt = $this->db->prepare("
                SELECT al.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as user_name
                FROM audit_logs al
                JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get recent activities failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function approveUser($userId) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch(PDOException $e) {
            error_log("Approve user failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function rejectUser($userId) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch(PDOException $e) {
            error_log("Reject user failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function deleteUser($userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$userId]);
        } catch(PDOException $e) {
            error_log("Delete user failed: " . $e->getMessage());
            return false;
        }
    }
}