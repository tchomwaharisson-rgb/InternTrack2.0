<?php
require_once './config/database.php';

class LeaveRequest {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($internId, $startDate, $endDate, $reason, $type = 'personal') {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO leave_requests (intern_id, start_date, end_date, reason, type)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$internId, $startDate, $endDate, $reason, $type]);
            
            $requestId = $this->db->lastInsertId();
            
            // Notify supervisor
            $this->notifySupervisor($internId, $requestId);
            
            return ['success' => true, 'message' => 'Leave request created', 'request_id' => $requestId];
            
        } catch(PDOException $e) {
            error_log("Create leave request failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create leave request'];
        }
    }
    
    public function getRequests($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT lr.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as reviewer_name
                FROM leave_requests lr
                LEFT JOIN users u ON lr.reviewed_by = u.id
                WHERE lr.intern_id = ?
                ORDER BY lr.created_at DESC
            ");
            $stmt->execute([$internId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get leave requests failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getPendingRequests($supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT lr.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                       i.school_name
                FROM leave_requests lr
                JOIN interns i ON lr.intern_id = i.id
                JOIN users u ON i.user_id = u.id
                WHERE i.supervisor_id = ? AND lr.status = 'pending'
                ORDER BY lr.created_at ASC
            ");
            $stmt->execute([$supervisorId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get pending requests failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRequestsForSupervisor($supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT lr.*, 
                       CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                       i.school_name
                FROM leave_requests lr
                JOIN interns i ON lr.intern_id = i.id
                JOIN users u ON i.user_id = u.id
                WHERE i.supervisor_id = ?
                ORDER BY lr.created_at DESC
            ");
            $stmt->execute([$supervisorId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get requests for supervisor failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function review($requestId, $reviewerId, $status, $comments = '') {
        try {
            $stmt = $this->db->prepare("
                UPDATE leave_requests 
                SET status = ?, reviewed_by = ?, comments = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$status, $reviewerId, $comments, $requestId]);
            
            // Notify intern
            $this->notifyIntern($requestId, $status);
            
            return ['success' => true, 'message' => 'Leave request reviewed'];
            
        } catch(PDOException $e) {
            error_log("Review leave request failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to review leave request'];
        }
    }
    
    private function notifySupervisor($internId, $requestId) {
        try {
            $stmt = $this->db->prepare("
                SELECT u.first_name, u.last_name, i.supervisor_id 
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.id = ?
            ");
            $stmt->execute([$internId]);
            $intern = $stmt->fetch();
            
            if ($intern && $intern['supervisor_id']) {
                $stmt = $this->db->prepare("
                    INSERT INTO notifications (user_id, type, title, message, link)
                    VALUES (?, 'leave', 'New Leave Request', ?, ?)
                ");
                $message = "{$intern['first_name']} {$intern['last_name']} has requested leave.";
                $link = "/supervisor/approvals.php";
                $stmt->execute([$intern['supervisor_id'], $message, $link]);
            }
        } catch(PDOException $e) {
            error_log("Notify supervisor failed: " . $e->getMessage());
        }
    }
    
    private function notifyIntern($requestId, $status) {
        try {
            $stmt = $this->db->prepare("
                SELECT lr.intern_id, u.id as user_id
                FROM leave_requests lr
                JOIN interns i ON lr.intern_id = i.id
                JOIN users u ON i.user_id = u.id
                WHERE lr.id = ?
            ");
            $stmt->execute([$requestId]);
            $intern = $stmt->fetch();
            
            if ($intern) {
                $statusText = ucfirst($status);
                $stmt = $this->db->prepare("
                    INSERT INTO notifications (user_id, type, title, message, link)
                    VALUES (?, 'leave', 'Leave Request ' . ?, ?, ?)
                ");
                $message = "Your leave request has been {$statusText}.";
                $link = "/intern/leave.php";
                $stmt->execute([$intern['user_id'], $statusText, $message, $link]);
            }
        } catch(PDOException $e) {
            error_log("Notify intern failed: " . $e->getMessage());
        }
    }
}