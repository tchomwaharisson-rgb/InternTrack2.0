<?php
require_once './config/database.php';

class TimeLog {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function clockIn($internId) {
        try {
            // Check if already clocked in today
            $stmt = $this->db->prepare("
                SELECT id FROM time_logs 
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE() AND status != 'clocked_out'
            ");
            $stmt->execute([$internId]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Already clocked in today'];
            }
            
            $stmt = $this->db->prepare("
                INSERT INTO time_logs (intern_id, clock_in, status)
                VALUES (?, NOW(), 'clocked_in')
            ");
            $stmt->execute([$internId]);
            
            $timeLogId = $this->db->lastInsertId();
            
            // Create notification for supervisor
            $this->createClockInNotification($internId);
            
            return ['success' => true, 'message' => 'Clock in successful', 'time_log_id' => $timeLogId];
            
        } catch(PDOException $e) {
            error_log("Clock in failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to clock in'];
        }
    }
    
    public function startBreak($internId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE time_logs 
                SET break_start = NOW(), status = 'on_break'
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE() AND status != 'clocked_out'
            ");
            $stmt->execute([$internId]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'No active clock in found'];
            }
            
            return ['success' => true, 'message' => 'Break started'];
            
        } catch(PDOException $e) {
            error_log("Start break failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to start break'];
        }
    }
    
    public function endBreak($internId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE time_logs 
                SET break_end = NOW(), 
                    break_duration = TIMESTAMPDIFF(MINUTE, break_start, NOW()),
                    status = 'clocked_in'
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE() AND status = 'on_break'
            ");
            $stmt->execute([$internId]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'No active break found'];
            }
            
            // Check if break duration exceeds limit
            $this->checkBreakDuration($internId);
            
            return ['success' => true, 'message' => 'Break ended'];
            
        } catch(PDOException $e) {
            error_log("End break failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to end break'];
        }
    }
    
    public function clockOut($internId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE time_logs 
                SET clock_out = NOW(), 
                    total_hours = TIMESTAMPDIFF(HOUR, clock_in, NOW()),
                    status = 'clocked_out'
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE() AND status != 'clocked_out'
            ");
            $stmt->execute([$internId]);
            
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'message' => 'No active clock in found'];
            }
            
            return ['success' => true, 'message' => 'Clock out successful'];
            
        } catch(PDOException $e) {
            error_log("Clock out failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to clock out'];
        }
    }
    
    public function getTodayLog($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM time_logs 
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE()
                ORDER BY id DESC LIMIT 1
            ");
            $stmt->execute([$internId]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            error_log("Get today log failed: " . $e->getMessage());
            return null;
        }
    }
    
    public function getTimeLogs($internId, $startDate = null, $endDate = null) {
        try {
            $sql = "SELECT * FROM time_logs WHERE intern_id = ?";
            $params = [$internId];
            
            if ($startDate && $endDate) {
                $sql .= " AND DATE(clock_in) BETWEEN ? AND ?";
                $params[] = $startDate;
                $params[] = $endDate;
            }
            
            $sql .= " ORDER BY clock_in DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get time logs failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getInternsTimeLogs($supervisorId, $date = null) {
        try {
            if (!$date) {
                $date = date('Y-m-d');
            }
            
            $stmt = $this->db->prepare("
                SELECT tl.*, u.first_name, u.last_name 
                FROM time_logs tl
                JOIN interns i ON tl.intern_id = i.id
                JOIN users u ON i.user_id = u.id
                WHERE i.supervisor_id = ? AND DATE(tl.clock_in) = ?
                ORDER BY tl.clock_in DESC
            ");
            $stmt->execute([$supervisorId, $date]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get interns time logs failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getWeeklySummary($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    DATE(clock_in) as date,
                    MIN(clock_in) as first_clock_in,
                    MAX(clock_out) as last_clock_out,
                    SUM(total_hours) as total_hours,
                    SUM(break_duration) as total_break_duration,
                    COUNT(*) as days_worked
                FROM time_logs 
                WHERE intern_id = ? 
                AND clock_in >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                GROUP BY DATE(clock_in)
                ORDER BY DATE(clock_in) DESC
            ");
            $stmt->execute([$internId]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get weekly summary failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function approveTimeLog($timeLogId, $supervisorId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE time_logs 
                SET approved = TRUE, approved_by = ?
                WHERE id = ?
            ");
            $stmt->execute([$supervisorId, $timeLogId]);
            
            return ['success' => true, 'message' => 'Time log approved'];
            
        } catch(PDOException $e) {
            error_log("Approve time log failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to approve time log'];
        }
    }
    
    private function createClockInNotification($internId) {
        try {
            // Get intern and supervisor info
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
                    INSERT INTO notifications (user_id, type, title, message)
                    VALUES (?, 'clock_in', 'Intern Clocked In', ?)
                ");
                $message = "Intern {$intern['first_name']} {$intern['last_name']} has clocked in.";
                $stmt->execute([$intern['supervisor_id'], $message]);
            }
        } catch(PDOException $e) {
            error_log("Create clock in notification failed: " . $e->getMessage());
        }
    }
    
    private function checkBreakDuration($internId) {
        try {
            $stmt = $this->db->prepare("
                SELECT break_duration FROM time_logs 
                WHERE intern_id = ? AND DATE(clock_in) = CURDATE()
                ORDER BY id DESC LIMIT 1
            ");
            $stmt->execute([$internId]);
            $log = $stmt->fetch();
            
            // Get max break duration from settings
            $stmt = $this->db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'max_break_duration'");
            $stmt->execute();
            $setting = $stmt->fetch();
            $maxBreak = $setting ? intval($setting['setting_value']) : 120;
            
            if ($log && $log['break_duration'] > $maxBreak) {
                // Create alert notification for supervisor
                $this->createBreakAlertNotification($internId, $log['break_duration']);
            }
        } catch(PDOException $e) {
            error_log("Check break duration failed: " . $e->getMessage());
        }
    }
    
    private function createBreakAlertNotification($internId, $duration) {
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
                    INSERT INTO notifications (user_id, type, title, message)
                    VALUES (?, 'alert', 'Long Break Alert', ?)
                ");
                $message = "{$intern['first_name']} {$intern['last_name']} took a break of {$duration} minutes.";
                $stmt->execute([$intern['supervisor_id'], $message]);
            }
        } catch(PDOException $e) {
            error_log("Create break alert notification failed: " . $e->getMessage());
        }
    }
}