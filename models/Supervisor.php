<?php
require_once './config/database.php';

class Supervisor {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*, u.* 
                FROM supervisors s
                JOIN users u ON s.user_id = u.id
                WHERE s.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Get supervisor by id failed: " . $e->getMessage());
            return null;
        }
    }
    
    public function getByUserId($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*, u.* 
                FROM supervisors s
                JOIN users u ON s.user_id = u.id
                WHERE s.user_id = ?
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Get supervisor by user id failed: " . $e->getMessage());
            return null;
        }
    }
    
    public function getAll($filters = []) {
        try {
            $sql = "
                SELECT s.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as full_name,
                       COUNT(DISTINCT i.id) as intern_count
                FROM supervisors s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN interns i ON s.id = i.supervisor_id
                WHERE 1=1
            ";
            $params = [];
            
            if (isset($filters['status'])) {
                $sql .= " AND u.status = ?";
                $params[] = $filters['status'];
            }
            
            if (isset($filters['search'])) {
                $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
                $search = '%' . $filters['search'] . '%';
                $params[] = $search;
                $params[] = $search;
                $params[] = $search;
            }
            
            $sql .= " GROUP BY s.id ORDER BY u.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get all supervisors failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO supervisors (
                    user_id, department, position, phone, address, max_interns
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['user_id'],
                $data['department'] ?? null,
                $data['position'] ?? null,
                $data['phone'] ?? null,
                $data['address'] ?? null,
                $data['max_interns'] ?? 5
            ]);
            
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            error_log("Create supervisor failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE supervisors SET ";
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
            error_log("Update supervisor failed: " . $e->getMessage());
            return false;
        }
    }
    
    public function getAssignedInterns($supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT i.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as full_name,
                       u.email, u.profile_picture, u.status
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.supervisor_id = ? AND u.status = 'active'
                ORDER BY u.created_at DESC
            ");
            $stmt->execute([$supervisorId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get assigned interns failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getInternsCount($supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count 
                FROM interns 
                WHERE supervisor_id = ? AND user_id IN (SELECT id FROM users WHERE status = 'active')
            ");
            $stmt->execute([$supervisorId]);
            return $stmt->fetch()['count'] ?? 0;
        } catch(PDOException $e) {
            error_log("Get interns count failed: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getStats($supervisorId) {
        try {
            $stats = [];
            
            // Get total interns
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as total_interns 
                FROM interns 
                WHERE supervisor_id = ?
            ");
            $stmt->execute([$supervisorId]);
            $stats['total_interns'] = $stmt->fetch()['total_interns'] ?? 0;
            
            // Get pending approvals
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as pending_approvals 
                FROM leave_requests lr
                JOIN interns i ON lr.intern_id = i.id
                WHERE i.supervisor_id = ? AND lr.status = 'pending'
            ");
            $stmt->execute([$supervisorId]);
            $stats['pending_approvals'] = $stmt->fetch()['pending_approvals'] ?? 0;
            
            // Get unread messages
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as unread_messages 
                FROM messages 
                WHERE receiver_id = (SELECT user_id FROM supervisors WHERE id = ?) 
                AND is_read = FALSE
            ");
            $stmt->execute([$supervisorId]);
            $stats['unread_messages'] = $stmt->fetch()['unread_messages'] ?? 0;
            
            return $stats;
        } catch(PDOException $e) {
            error_log("Get supervisor stats failed: " . $e->getMessage());
            return [
                'total_interns' => 0,
                'pending_approvals' => 0,
                'unread_messages' => 0
            ];
        }
    }
    
    public function rate($supervisorId, $rating, $reviewerId) {
        try {
            $stmt = $this->db->prepare("UPDATE supervisors SET rating = ? WHERE id = ?");
            return $stmt->execute([$rating, $supervisorId]);
        } catch(PDOException $e) {
            error_log("Rate supervisor failed: " . $e->getMessage());
            return false;
        }
    }
}