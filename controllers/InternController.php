<?php
require_once './models/Intern.php';
require_once './models/User.php';
require_once './models/Goal.php';
require_once './models/LeaveRequest.php';
require_once './includes/validation.php';
require_once './includes/functions.php';

class InternController {
    private $intern;
    private $user;
    private $goal;
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->intern = new Intern();
        $this->user = new User();
        $this->goal = new Goal();
    }
    
    public function profile() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_SESSION['role_id'];
        $userId = $_SESSION['user_id'];
        
        // Get intern data
        $internData = $this->intern->getById($internId);
        
        // Get user data
        $userData = $this->user->getUserById($userId);
        
        // Handle POST request for updating profile
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator($_POST);
            $rules = ValidationRules::profile();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /intern/profile.php');
                exit();
            }
            
            // Update user
            try {
                $stmt = $this->db->prepare("UPDATE users SET first_name = ?, last_name = ? WHERE id = ?");
                $stmt->execute([$_POST['first_name'], $_POST['last_name'], $userId]);
            } catch (PDOException $e) {
                error_log("Update user failed: " . $e->getMessage());
                $_SESSION['error'] = 'Failed to update profile.';
                header('Location: /intern/profile.php');
                exit();
            }
            
            // Update intern
            try {
                $stmt = $this->db->prepare("
                    UPDATE interns 
                    SET phone = ?, address = ?, school_name = ?, school_year = ?, field_of_study = ? 
                    WHERE id = ?
                ");
                $stmt->execute([
                    $_POST['phone'] ?? '',
                    $_POST['address'] ?? '',
                    $_POST['school_name'] ?? '',
                    $_POST['school_year'] ?? '',
                    $_POST['field_of_study'] ?? '',
                    $internId
                ]);
            } catch (PDOException $e) {
                error_log("Update intern failed: " . $e->getMessage());
                $_SESSION['error'] = 'Failed to update profile.';
                header('Location: /intern/profile.php');
                exit();
            }
            
            $_SESSION['success'] = 'Profile updated successfully!';
            header('Location: /intern/profile.php');
            exit();
        }
        
        // Pass variables to the view
        require_once 'views/intern/profile.php';
    }
    
    public function timelog() {
        requireLogin();
        requireRole('intern');
        
        require_once 'views/intern/timelog.php';
    }
    
    public function leave() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_SESSION['role_id'];
        $leaveRequest = new LeaveRequest();
        
        // Handle POST request for creating leave
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator($_POST);
            $rules = ValidationRules::leaveRequest();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /intern/leave.php');
                exit();
            }
            
            $result = $leaveRequest->create(
                $internId,
                $_POST['start_date'],
                $_POST['end_date'],
                $_POST['reason'] ?? '',
                $_POST['type'] ?? 'personal'
            );
            
            if ($result['success']) {
                $_SESSION['success'] = 'Leave request submitted successfully!';
            } else {
                $_SESSION['error'] = $result['message'];
            }
            
            header('Location: /intern/leave.php');
            exit();
        }
        
        // Get leave requests for this intern
        $leaveRequests = $leaveRequest->getRequests($internId);
        
        require_once 'views/intern/leave.php';
    }
    
    public function chat() {
        requireLogin();
        requireRole('intern');
        
        $userId = $_SESSION['user_id'];
        $otherUserId = $_GET['user_id'] ?? null;
        
        // Get supervisor's user id
        $internData = $this->intern->getById($_SESSION['role_id']);
        $supervisor = $this->intern->getSupervisor($_SESSION['role_id']);
        $supervisorUserId = $supervisor ? $supervisor['user_id'] : null;
        
        // If no other user specified, default to supervisor
        if (!$otherUserId && $supervisorUserId) {
            $otherUserId = $supervisorUserId;
        }
        
        require_once 'views/intern/chat.php';
    }
    
    public function goals() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_SESSION['role_id'];
        
        // Get goals
        $goals = $this->goal->getByIntern($internId);
        $goalStats = $this->goal->getStats($internId);
        
        // Handle POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_GET['action'] ?? '';
            
            switch ($action) {
                case 'request':
                    $validator = new Validator($_POST);
                    $rules = ValidationRules::goal();
                    
                    if (!$validator->validate($rules)) {
                        $_SESSION['error'] = $validator->getFirstError();
                        header('Location: /intern/goals.php');
                        exit();
                    }
                    
                    // Get supervisor ID
                    $internData = $this->intern->getById($internId);
                    $supervisorId = $internData['supervisor_id'] ?? null;
                    
                    if (!$supervisorId) {
                        $_SESSION['error'] = 'No supervisor assigned. Please contact admin.';
                        header('Location: /intern/goals.php');
                        exit();
                    }
                    
                    $result = $this->goal->create([
                        'intern_id' => $internId,
                        'supervisor_id' => $supervisorId,
                        'title' => $_POST['title'],
                        'description' => $_POST['description'] ?? '',
                        'start_date' => $_POST['start_date'],
                        'end_date' => $_POST['end_date'],
                        'priority' => $_POST['priority'] ?? 'medium',
                        'status' => 'pending'
                    ]);
                    
                    if ($result) {
                        $_SESSION['success'] = 'Goal request submitted successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to submit goal request.';
                    }
                    
                    header('Location: /intern/goals.php');
                    exit();
                    
                case 'update-progress':
                    $goalId = $_POST['goal_id'] ?? '';
                    $progress = $_POST['progress'] ?? 0;
                    
                    if ($goalId) {
                        $result = $this->goal->updateProgress($goalId, $progress);
                        if ($result) {
                            $_SESSION['success'] = 'Progress updated successfully!';
                        } else {
                            $_SESSION['error'] = 'Failed to update progress.';
                        }
                    }
                    
                    header('Location: /intern/goals.php');
                    exit();
            }
        }
        
        require_once 'views/intern/goals.php';
    }
}