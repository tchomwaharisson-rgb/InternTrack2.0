<?php
require_once './config/database.php';

class Goal {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO goals (
                    intern_id, supervisor_id, title, description, 
                    start_date, end_date, status, priority
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['intern_id'],
                $data['supervisor_id'],
                $data['title'],
                $data['description'] ?? null,
                $data['start_date'],
                $data['end_date'],
                $data['status'] ?? 'pending',
                $data['priority'] ?? 'medium'
            ]);
            
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT g.*,
                       CONCAT(ui.first_name, ' ', ui.last_name) as intern_name,
                       CONCAT(us.first_name, ' ', us.last_name) as supervisor_name
                FROM goals g
                JOIN interns i ON g.intern_id = i.id
                JOIN users ui ON i.user_id = ui.id
                JOIN supervisors s ON g.supervisor_id = s.id
                JOIN users us ON s.user_id = us.id
                WHERE g.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
    
    public function getByIntern($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT g.*,
                       CONCAT(us.first_name, ' ', us.last_name) as supervisor_name
                FROM goals g
                JOIN supervisors s ON g.supervisor_id = s.id
                JOIN users us ON s.user_id = us.id
                WHERE g.intern_id = ?
                ORDER BY g.created_at DESC
            ");
            $stmt->execute([$internId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function getBySupervisor($supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT g.*,
                       CONCAT(ui.first_name, ' ', ui.last_name) as intern_name
                FROM goals g
                JOIN interns i ON g.intern_id = i.id
                JOIN users ui ON i.user_id = ui.id
                WHERE g.supervisor_id = ?
                ORDER BY g.created_at DESC
            ");
            $stmt->execute([$supervisorId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function update($id, $data) {
        try {
            $sql = "UPDATE goals SET ";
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
            return false;
        }
    }
    
    public function updateProgress($id, $progress) {
        try {
            $stmt = $this->db->prepare("UPDATE goals SET progress = ? WHERE id = ?");
            return $stmt->execute([$progress, $id]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->db->prepare("UPDATE goals SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM goals WHERE id = ?");
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function getStats($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    AVG(progress) as avg_progress
                FROM goals
                WHERE intern_id = ?
            ");
            $stmt->execute([$internId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }
}