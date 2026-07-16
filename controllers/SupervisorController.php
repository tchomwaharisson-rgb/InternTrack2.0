<?php
require_once './models/Supervisor.php';
require_once './models/Intern.php';
require_once './models/User.php';
require_once './models/TimeLog.php';
require_once './models/LeaveRequest.php';
require_once './models/Goal.php';
require_once './includes/validation.php';
require_once './includes/functions.php';

class SupervisorController {
    private $supervisor;
    private $intern;
    private $user;
    private $timeLog;
    private $leaveRequest;
    private $goal;
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->supervisor = new Supervisor();
        $this->intern = new Intern();
        $this->user = new User();
        $this->timeLog = new TimeLog();
        $this->leaveRequest = new LeaveRequest();
        $this->goal = new Goal();
    }
    
    public function interns() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        
        // Get assigned interns
        $interns = $this->supervisor->getAssignedInterns($supervisorId);
        
        // Get today's status for each intern
        foreach ($interns as &$intern) {
            $todayLog = $this->timeLog->getTodayLog($intern['id']);
            $intern['today_status'] = $todayLog ? $todayLog['status'] : 'not_started';
            $intern['today_hours'] = $todayLog && $todayLog['clock_out'] ? 
                round($todayLog['total_hours'], 2) : 0;
        }
        
        require_once 'views/supervisor/interns.php';
    }
    
    public function timelogs() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        $date = $_GET['date'] ?? date('Y-m-d');
        $internId = $_GET['intern_id'] ?? null;
        
        // Get all interns for dropdown
        $interns = $this->supervisor->getAssignedInterns($supervisorId);
        
        // Get time logs
        $logs = [];
        if ($internId) {
            // Get specific intern's logs
            $logs = $this->timeLog->getTimeLogs($internId, $date, $date);
            $internData = $this->intern->getById($internId);
        } else {
            // Get all interns' logs for the date
            $logs = $this->timeLog->getInternsTimeLogs($supervisorId, $date);
        }
        
        // Pass variables to the view
        require_once 'views/supervisor/timelogs.php';
    }
    
    public function approvals() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        
        // Handle POST request for reviewing leave
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $requestId = $_POST['request_id'] ?? '';
            
            if ($action && $requestId) {
                $status = $action === 'approve' ? 'approved' : 'rejected';
                $result = $this->leaveRequest->review(
                    $requestId,
                    $_SESSION['user_id'],
                    $status,
                    $_POST['comments'] ?? ''
                );
                
                if ($result['success']) {
                    $_SESSION['success'] = 'Leave request ' . $status . ' successfully!';
                } else {
                    $_SESSION['error'] = $result['message'];
                }
            }
            
            header('Location: /supervisor/approvals.php');
            exit();
        }
        
        // Get pending requests
        $pendingRequests = $this->leaveRequest->getPendingRequests($supervisorId);
        
        // Get all requests
        $allRequests = $this->leaveRequest->getRequestsForSupervisor($supervisorId);
        
        require_once 'views/supervisor/approvals.php';
    }
    
    public function chat() {
        requireLogin();
        requireRole('supervisor');
        
        $userId = $_SESSION['user_id'];
        $otherUserId = $_GET['user_id'] ?? null;
        
        // If no other user specified, get first intern
        if (!$otherUserId) {
            $interns = $this->supervisor->getAssignedInterns($_SESSION['role_id']);
            if (!empty($interns)) {
                $otherUserId = $interns[0]['user_id'];
            }
        }
        
        require_once 'views/supervisor/chat.php';
    }
    
    public function goals() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        $internId = $_GET['intern_id'] ?? null;
        
        // Get all assigned interns
        $interns = $this->supervisor->getAssignedInterns($supervisorId);
        
        // If no intern selected, use the first one
        if (!$internId && !empty($interns)) {
            $internId = $interns[0]['id'];
        }
        
        // Get goals for the selected intern
        $goals = [];
        if ($internId) {
            $goals = $this->goal->getByIntern($internId);
        }
        
        // Handle POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_GET['action'] ?? '';
            
            switch ($action) {
                case 'create':
                    $validator = new Validator($_POST);
                    $rules = ValidationRules::goal();
                    
                    if (!$validator->validate($rules)) {
                        $_SESSION['error'] = $validator->getFirstError();
                        header('Location: /supervisor/goals.php?intern_id=' . $_POST['intern_id']);
                        exit();
                    }
                    
                    $result = $this->goal->create([
                        'intern_id' => $_POST['intern_id'],
                        'supervisor_id' => $supervisorId,
                        'title' => $_POST['title'],
                        'description' => $_POST['description'] ?? '',
                        'start_date' => $_POST['start_date'],
                        'end_date' => $_POST['end_date'],
                        'priority' => $_POST['priority'] ?? 'medium',
                        'status' => 'pending'
                    ]);
                    
                    if ($result) {
                        $_SESSION['success'] = 'Goal created successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to create goal.';
                    }
                    
                    header('Location: /supervisor/goals.php?intern_id=' . $_POST['intern_id']);
                    exit();
                    
                case 'update-status':
                    $goalId = $_POST['goal_id'] ?? '';
                    $status = $_POST['status'] ?? '';
                    
                    if ($goalId && $status) {
                        $result = $this->goal->updateStatus($goalId, $status);
                        if ($result) {
                            $_SESSION['success'] = 'Goal status updated successfully!';
                        } else {
                            $_SESSION['error'] = 'Failed to update goal status.';
                        }
                    }
                    
                    header('Location: /supervisor/goals.php?intern_id=' . ($_POST['intern_id'] ?? $internId));
                    exit();
            }
        }
        
        $selectedInternId = $internId;
        require_once 'views/supervisor/goals.php';
    }
}