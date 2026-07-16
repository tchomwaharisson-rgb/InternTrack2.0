<?php
require_once './models/TimeLog.php';
require_once './includes/auth.php';
require_once './includes/validation.php';

class TimeLogController {
    private $timeLog;
    
    public function __construct() {
        $this->timeLog = new TimeLog();
    }
    
    public function clockIn() {
        requireLogin();
        requireRole('intern');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->clockIn($internId);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function startBreak() {
        requireLogin();
        requireRole('intern');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->startBreak($internId);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function endBreak() {
        requireLogin();
        requireRole('intern');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->endBreak($internId);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function clockOut() {
        requireLogin();
        requireRole('intern');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->clockOut($internId);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function getToday() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_GET['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->getTodayLog($internId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function getWeekly() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_GET['intern_id'] ?? $_SESSION['role_id'];
        $result = $this->timeLog->getWeeklySummary($internId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function getInternsLogs() {
        requireLogin();
        
        if (!isSupervisor() && !isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $supervisorId = $_SESSION['role_id'];
        $date = $_GET['date'] ?? date('Y-m-d');
        $result = $this->timeLog->getInternsTimeLogs($supervisorId, $date);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function approve() {
        requireLogin();
        requireRole('supervisor');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $timeLogId = $_POST['time_log_id'] ?? '';
        if (empty($timeLogId)) {
            echo json_encode(['success' => false, 'message' => 'Time log ID required']);
            return;
        }
        
        $result = $this->timeLog->approveTimeLog($timeLogId, $_SESSION['user_id']);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}