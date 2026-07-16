<?php
require_once './includes/auth.php';
require_once './models/Intern.php';
require_once './models/Supervisor.php';
require_once './models/Admin.php';
require_once './models/TimeLog.php';
require_once './models/Message.php';
require_once './models/LeaveRequest.php';
require_once './models/Goal.php';
require_once './models/Notification.php';

class DashboardController {
    private $intern;
    private $supervisor;
    private $admin;
    private $timeLog;
    private $message;
    private $leaveRequest;
    private $goal;
    private $notification;
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->intern = new Intern();
        $this->supervisor = new Supervisor();
        $this->admin = new Admin();
        $this->timeLog = new TimeLog();
        $this->message = new Message();
        $this->leaveRequest = new LeaveRequest();
        $this->goal = new Goal();
        $this->notification = new Notification();
    }
    
    public function internDashboard() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_SESSION['role_id'];
        $userId = $_SESSION['user_id'];
        
        // Get today's log
        $todayLog = $this->timeLog->getTodayLog($internId);
        
        // Get unread messages
        $unreadMessages = $this->message->getUnreadCount($userId);
        
        // Get leave requests
        $leaveRequests = $this->leaveRequest->getRequests($internId);
        $pendingRequests = array_filter($leaveRequests, function($req) {
            return $req['status'] === 'pending';
        });
        
        // Get goals
        $goals = $this->goal->getByIntern($internId);
        $goalStats = $this->goal->getStats($internId);
        
        // Get notifications
        $notifications = $this->notification->getUnreadByUser($userId);
        
        // Get weekly summary
        $weeklySummary = $this->timeLog->getWeeklySummary($internId);
        
        // Get stats
        $stats = $this->intern->getStats($internId);
        
        // Get supervisor info
        $supervisor = $this->intern->getSupervisor($internId);
        
        require_once 'views/dashboard/intern-dashboard.php';
    }
    
    public function supervisorDashboard() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        $userId = $_SESSION['user_id'];
        
        // Get assigned interns
        $interns = $this->supervisor->getAssignedInterns($supervisorId);
        
        // Get stats
        $stats = $this->supervisor->getStats($supervisorId);
        
        // Get unread messages
        $unreadMessages = $this->message->getUnreadCount($userId);
        
        // Get pending approvals
        $pendingLeave = $this->leaveRequest->getPendingRequests($supervisorId);
        
        // Get today's time logs for all interns
        $todayLogs = $this->timeLog->getInternsTimeLogs($supervisorId, date('Y-m-d'));
        
        // Get notifications
        $notifications = $this->notification->getUnreadByUser($userId);
        
        // Get pending leave count
        $pendingLeaveCount = count($pendingLeave);
        
        // Pass all variables to the view
        require_once 'views/dashboard/supervisor-dashboard.php';
    }
    
    public function adminDashboard() {
        requireLogin();
        requireRole('admin');
        
        $userId = $_SESSION['user_id'];
        
        // Get stats
        $stats = $this->admin->getStats();
        
        // Get pending users
        $pendingUsers = $this->getPendingUsers();
        
        // Get recent activities
        $recentActivities = $this->admin->getRecentActivities(10);
        
        // Get unread notifications
        $notifications = $this->notification->getUnreadByUser($userId);
        
        require_once 'views/dashboard/admin-dashboard.php';
    }
    
    private function getPendingUsers() {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, 
                       CASE 
                           WHEN u.role = 'intern' THEN i.school_name 
                           WHEN u.role = 'supervisor' THEN s.department 
                           ELSE NULL 
                       END as additional_info
                FROM users u
                LEFT JOIN interns i ON u.id = i.user_id
                LEFT JOIN supervisors s ON u.id = s.user_id
                WHERE u.status = 'pending'
                ORDER BY u.created_at DESC
                LIMIT 5
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get pending users failed: " . $e->getMessage());
            return [];
        }
    }
}