<?php
require_once './config/database.php';

class Notification {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function create($userId, $type, $title, $message, $link = null) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO notifications (user_id, type, title, message, link)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$userId, $type, $title, $message, $link]);
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function getByUser($userId, $limit = 20) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM notifications 
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$userId, $limit]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function getUnreadByUser($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM notifications 
                WHERE user_id = ? AND is_read = FALSE
                ORDER BY created_at DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    public function getUnreadCount($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count 
                FROM notifications 
                WHERE user_id = ? AND is_read = FALSE
            ");
            $stmt->execute([$userId]);
            return $stmt->fetch()['count'];
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function markAsRead($id) {
        try {
            $stmt = $this->db->prepare("
                UPDATE notifications 
                SET is_read = TRUE, read_at = NOW()
                WHERE id = ?
            ");
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function markAllAsRead($userId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE notifications 
                SET is_read = TRUE, read_at = NOW()
                WHERE user_id = ? AND is_read = FALSE
            ");
            return $stmt->execute([$userId]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM notifications WHERE id = ?");
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function deleteAll($userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM notifications WHERE user_id = ?");
            return $stmt->execute([$userId]);
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function createClockInAlert($internId, $supervisorId) {
        try {
            // Get intern info
            $stmt = $this->db->prepare("
                SELECT CONCAT(u.first_name, ' ', u.last_name) as name
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.id = ?
            ");
            $stmt->execute([$internId]);
            $intern = $stmt->fetch();
            
            if ($intern) {
                $title = "Intern Clocked In";
                $message = "{$intern['name']} has clocked in for the day.";
                return $this->create($supervisorId, 'clock_in', $title, $message, '/supervisor/timelogs.php');
            }
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function createBreakAlert($internId, $supervisorId, $duration) {
        try {
            $stmt = $this->db->prepare("
                SELECT CONCAT(u.first_name, ' ', u.last_name) as name
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.id = ?
            ");
            $stmt->execute([$internId]);
            $intern = $stmt->fetch();
            
            if ($intern) {
                $title = "Long Break Alert";
                $message = "{$intern['name']} has been on break for {$duration} minutes.";
                return $this->create($supervisorId, 'alert', $title, $message, '/supervisor/timelogs.php');
            }
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function createLeaveRequestAlert($internId, $supervisorId) {
        try {
            $stmt = $this->db->prepare("
                SELECT CONCAT(u.first_name, ' ', u.last_name) as name
                FROM interns i
                JOIN users u ON i.user_id = u.id
                WHERE i.id = ?
            ");
            $stmt->execute([$internId]);
            $intern = $stmt->fetch();
            
            if ($intern) {
                $title = "New Leave Request";
                $message = "{$intern['name']} has requested leave.";
                return $this->create($supervisorId, 'leave', $title, $message, '/supervisor/approvals.php');
            }
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function createMessageAlert($senderId, $receiverId) {
        try {
            $stmt = $this->db->prepare("
                SELECT CONCAT(first_name, ' ', last_name) as name
                FROM users
                WHERE id = ?
            ");
            $stmt->execute([$senderId]);
            $sender = $stmt->fetch();
            
            if ($sender) {
                $title = "New Message";
                $message = "You have a new message from {$sender['name']}.";
                return $this->create($receiverId, 'message', $title, $message, '/chat.php');
            }
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function createReminder($userId, $message) {
        try {
            $title = "Reminder";
            return $this->create($userId, 'reminder', $title, $message);
        } catch(PDOException $e) {
            return false;
        }
    }
}