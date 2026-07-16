<?php
require_once './models/Admin.php';
require_once './models/User.php';
require_once './models/Intern.php';
require_once './models/Supervisor.php';
require_once './includes/validation.php';
require_once './includes/functions.php';

class AdminController {
    private $admin;
    private $user;
    private $intern;
    private $supervisor;
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->admin = new Admin();
        $this->user = new User();
        $this->intern = new Intern();
        $this->supervisor = new Supervisor();
    }
    
    public function users() {
        requireLogin();
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $userId = $_POST['user_id'] ?? '';
            
            switch ($action) {
                case 'approve':
                    $result = $this->admin->approveUser($userId);
                    if ($result) {
                        $_SESSION['success'] = 'User approved successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to approve user.';
                    }
                    break;
                    
                case 'reject':
                    $result = $this->admin->rejectUser($userId);
                    if ($result) {
                        $_SESSION['success'] = 'User rejected successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to reject user.';
                    }
                    break;
                    
                case 'delete':
                    $result = $this->admin->deleteUser($userId);
                    if ($result) {
                        $_SESSION['success'] = 'User deleted successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to delete user.';
                    }
                    break;
                    
                case 'assign_supervisor':
                    $internId = $_POST['intern_id'] ?? '';
                    $supervisorId = $_POST['supervisor_id'] ?? '';
                    $result = $this->intern->assignSupervisor($internId, $supervisorId);
                    if ($result) {
                        $_SESSION['success'] = 'Supervisor assigned successfully!';
                    } else {
                        $_SESSION['error'] = 'Failed to assign supervisor.';
                    }
                    break;
            }
            
            header('Location: /admin/users.php');
            exit();
        }
        
        // Get all users - Changed to public method
        $users = $this->getAllUsers();
        $supervisors = $this->supervisor->getAll(['status' => 'active']);
        
        require_once 'views/admin/users.php';
    }
    
    // Changed from private to public
    public function getAllUsers() {
        try {
            $stmt = $this->db->prepare("
                SELECT u.*, 
                       CASE 
                           WHEN u.role = 'intern' THEN i.school_name 
                           WHEN u.role = 'supervisor' THEN s.department 
                           ELSE NULL 
                       END as additional_info,
                       CASE 
                           WHEN u.role = 'intern' THEN i.id 
                           WHEN u.role = 'supervisor' THEN s.id 
                           WHEN u.role = 'admin' THEN a.id 
                       END as role_id,
                       CASE 
                           WHEN u.role = 'intern' THEN i.rating 
                           WHEN u.role = 'supervisor' THEN s.rating 
                           ELSE NULL 
                       END as rating
                FROM users u
                LEFT JOIN interns i ON u.id = i.user_id
                LEFT JOIN supervisors s ON u.id = s.user_id
                LEFT JOIN admins a ON u.id = a.user_id
                ORDER BY u.created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            error_log("Get all users failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function reports() {
        requireLogin();
        requireRole('admin');
        
        $type = $_GET['type'] ?? 'overview';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');
        
        $reportData = $this->generateReport($type, $startDate, $endDate);
        
        require_once 'views/admin/reports.php';
    }
    
    private function generateReport($type, $startDate, $endDate) {
        $data = [];
        
        try {
            switch ($type) {
                case 'overview':
                    $stmt = $this->db->prepare("
                        SELECT 
                            COUNT(DISTINCT u.id) as total_users,
                            COUNT(DISTINCT CASE WHEN u.role = 'intern' THEN u.id END) as total_interns,
                            COUNT(DISTINCT CASE WHEN u.role = 'supervisor' THEN u.id END) as total_supervisors,
                            COUNT(DISTINCT tl.id) as total_time_logs,
                            COALESCE(SUM(tl.total_hours), 0) as total_hours,
                            COUNT(DISTINCT lr.id) as total_leave_requests
                        FROM users u
                        LEFT JOIN time_logs tl ON u.id = tl.intern_id
                        LEFT JOIN leave_requests lr ON u.id = lr.intern_id
                        WHERE u.status = 'active'
                    ");
                    $stmt->execute();
                    $data['overview'] = $stmt->fetch();
                    break;
                    
                case 'attendance':
                    $stmt = $this->db->prepare("
                        SELECT 
                            DATE(tl.clock_in) as date,
                            COUNT(DISTINCT tl.intern_id) as total_interns,
                            COUNT(tl.id) as total_clocks,
                            COALESCE(AVG(tl.total_hours), 0) as avg_hours,
                            SUM(CASE WHEN tl.clock_in IS NOT NULL AND tl.clock_out IS NULL THEN 1 ELSE 0 END) as still_working
                        FROM time_logs tl
                        WHERE DATE(tl.clock_in) BETWEEN ? AND ?
                        GROUP BY DATE(tl.clock_in)
                        ORDER BY date DESC
                    ");
                    $stmt->execute([$startDate, $endDate]);
                    $data['attendance'] = $stmt->fetchAll();
                    break;
                    
                case 'leave':
                    $stmt = $this->db->prepare("
                        SELECT 
                            lr.type,
                            COUNT(lr.id) as total,
                            SUM(CASE WHEN lr.status = 'pending' THEN 1 ELSE 0 END) as pending,
                            SUM(CASE WHEN lr.status = 'approved' THEN 1 ELSE 0 END) as approved,
                            SUM(CASE WHEN lr.status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                            COALESCE(AVG(DATEDIFF(lr.end_date, lr.start_date) + 1), 0) as avg_duration
                        FROM leave_requests lr
                        WHERE DATE(lr.created_at) BETWEEN ? AND ?
                        GROUP BY lr.type
                    ");
                    $stmt->execute([$startDate, $endDate]);
                    $data['leave'] = $stmt->fetchAll();
                    break;
                    
                case 'performance':
                    $stmt = $this->db->prepare("
                        SELECT 
                            CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                            COALESCE(i.rating, 0) as rating,
                            COUNT(tl.id) as days_worked,
                            COALESCE(SUM(tl.total_hours), 0) as total_hours,
                            COALESCE(AVG(tl.total_hours), 0) as avg_hours,
                            COUNT(CASE WHEN lr.status = 'approved' THEN 1 END) as leave_approved
                        FROM interns i
                        JOIN users u ON i.user_id = u.id
                        LEFT JOIN time_logs tl ON i.id = tl.intern_id
                        LEFT JOIN leave_requests lr ON i.id = lr.intern_id AND lr.status = 'approved'
                        WHERE DATE(tl.clock_in) BETWEEN ? AND ?
                        GROUP BY i.id
                        ORDER BY i.rating DESC
                    ");
                    $stmt->execute([$startDate, $endDate]);
                    $data['performance'] = $stmt->fetchAll();
                    break;
                    
                case 'intern-hours':
                    $stmt = $this->db->prepare("
                        SELECT 
                            CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                            COALESCE(SUM(tl.total_hours), 0) as total_hours,
                            COALESCE(AVG(tl.total_hours), 0) as avg_daily_hours,
                            COUNT(tl.id) as days_worked,
                            MIN(tl.clock_in) as earliest_clock,
                            MAX(tl.clock_out) as latest_clock
                        FROM interns i
                        JOIN users u ON i.user_id = u.id
                        LEFT JOIN time_logs tl ON i.id = tl.intern_id
                        WHERE DATE(tl.clock_in) BETWEEN ? AND ?
                        GROUP BY i.id
                        ORDER BY total_hours DESC
                    ");
                    $stmt->execute([$startDate, $endDate]);
                    $data['intern-hours'] = $stmt->fetchAll();
                    break;
            }
        } catch (PDOException $e) {
            error_log("Generate report failed: " . $e->getMessage());
            $data[$type] = [];
        }
        
        return $data;
    }
    
    public function settings() {
        requireLogin();
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $settings = $_POST['settings'] ?? [];
            
            foreach ($settings as $key => $value) {
                updateSystemSetting($key, $value);
            }
            
            $_SESSION['success'] = 'Settings updated successfully!';
            header('Location: /admin/settings.php');
            exit();
        }
        
        $settings = $this->getAllSettings();
        
        require_once 'views/admin/settings.php';
    }
    
    private function getAllSettings() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM system_settings");
            $stmt->execute();
            $results = $stmt->fetchAll();
            
            $settings = [];
            foreach ($results as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            
            return $settings;
        } catch(PDOException $e) {
            error_log("Get all settings failed: " . $e->getMessage());
            return [];
        }
    }
}