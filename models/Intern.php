<?php
require_once './config/database.php';

class Intern {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT i.*, u.* 
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.id = ?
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
                SELECT i.*, u.* 
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.user_id = ?
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    public function getAll($filters = []) {
        try {
            $sql = "
                SELECT i.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as full_name,
                       CONCAT(su.first_name, ' ', su.last_name) as supervisor_name,
                       COUNT(tl.id) as total_logs
                FROM interns i
                JOIN users u ON i.user_id = u.id
                LEFT JOIN supervisors s ON i.supervisor_id = s.id
                LEFT JOIN users su ON s.user_id = su.id
                LEFT JOIN time_logs tl ON i.id = tl.intern_id
                WHERE 1=1
            ";
            $params = [];
            
            if (isset($filters['supervisor_id'])) {
                $sql .= " AND i.supervisor_id = ?";
                $params[] = $filters['supervisor_id'];
            }
            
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
            
            $sql .= " GROUP BY i.id ORDER BY u.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO interns (
                    user_id, supervisor_id, school_name, school_year, 
                    field_of_study, internship_duration, internship_start, 
                    internship_end, phone, address
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['user_id'],
                $data['supervisor_id'] ?? null,
                $data['school_name'] ?? null,
                $data['school_year'] ?? null,
                $data['field_of_study'] ?? null,
                $data['internship_duration'] ?? null,
                $data['internship_start'] ?? null,
                $data['internship_end'] ?? null,
                $data['phone'] ?? null,
                $data['address'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE interns SET ";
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
    
    public function assignSupervisor($internId, $supervisorId) {
        try {
            $stmt = $this->db->prepare("UPDATE interns SET supervisor_id = ? WHERE id = ?");
            return $stmt->execute([$supervisorId, $internId]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function getSupervisor($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT s.*, u.* 
                FROM supervisors s
                JOIN users u ON s.user_id = u.id
                WHERE s.id = (SELECT supervisor_id FROM interns WHERE id = ?)
            ");
            $stmt->execute([$internId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    public function getStats($internId) {
        try {
            $stats = [];
            
            // Get total hours
            $stmt = $this->db->prepare("
                SELECT SUM(total_hours) as total_hours, 
                       COUNT(*) as total_days,
                       AVG(total_hours) as avg_hours
                FROM time_logs 
                WHERE intern_id = ? AND clock_out IS NOT NULL
            ");
            $stmt->execute([$internId]);
            $stats['hours'] = $stmt->fetch();
            
            // Get pending leave requests
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as pending 
                FROM leave_requests 
                WHERE intern_id = ? AND status = 'pending'
            ");
            $stmt->execute([$internId]);
            $stats['pending_leave'] = $stmt->fetch()['pending'];
            
            // Get goals progress
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as total,
                       SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                FROM goals 
                WHERE intern_id = ?
            ");
            $stmt->execute([$internId]);
            $goals = $stmt->fetch();
            $stats['goals_total'] = $goals['total'];
            $stats['goals_completed'] = $goals['completed'];
            
            return $stats;
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function rate($internId, $rating, $reviewerId) {
        try {
            // Update intern rating
            $stmt = $this->db->prepare("
                UPDATE interns 
                SET rating = (rating * (SELECT COUNT(*) FROM ratings WHERE intern_id = ?) + ?) / (SELECT COUNT(*) FROM ratings WHERE intern_id = ?) + 1
                WHERE id = ?
            ");
            // For simplicity, we'll just set a new rating
            // In production, you'd want a proper rating system
            $stmt = $this->db->prepare("UPDATE interns SET rating = ? WHERE id = ?");
            return $stmt->execute([$rating, $internId]);
        } catch(PDOException $e) {
            return false;
        }
    }
}