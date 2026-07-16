<?php
require_once './includes/auth.php';
require_once './includes/functions.php';

class ReportController {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function generate() {
        requireLogin();
        
        if (!isAdmin() && !isSupervisor()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $type = $_GET['type'] ?? 'attendance';
        $format = $_GET['format'] ?? 'html';
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');
        
        $data = $this->getReportData($type, $startDate, $endDate);
        
        switch ($format) {
            case 'csv':
                $this->exportCSV($data, $type);
                break;
            case 'pdf':
                $this->exportPDF($data, $type);
                break;
            default:
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'data' => $data]);
        }
    }
    
    private function getReportData($type, $startDate, $endDate) {
        switch ($type) {
            case 'attendance':
                return $this->getAttendanceReport($startDate, $endDate);
            case 'leave':
                return $this->getLeaveReport($startDate, $endDate);
            case 'performance':
                return $this->getPerformanceReport($startDate, $endDate);
            case 'intern-hours':
                return $this->getInternHoursReport($startDate, $endDate);
            default:
                return [];
        }
    }
    
    private function getAttendanceReport($startDate, $endDate) {
        try {
            $sql = "
                SELECT 
                    DATE(tl.clock_in) as date,
                    COUNT(DISTINCT tl.intern_id) as total_interns,
                    COUNT(tl.id) as total_clocks,
                    AVG(tl.total_hours) as avg_hours,
                    SUM(CASE WHEN tl.clock_out IS NOT NULL THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN tl.clock_out IS NULL THEN 1 ELSE 0 END) as ongoing
                FROM time_logs tl
                WHERE DATE(tl.clock_in) BETWEEN ? AND ?
                GROUP BY DATE(tl.clock_in)
                ORDER BY date DESC
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    private function getLeaveReport($startDate, $endDate) {
        try {
            $sql = "
                SELECT 
                    lr.type,
                    COUNT(lr.id) as total,
                    SUM(CASE WHEN lr.status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN lr.status = 'approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN lr.status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                    AVG(DATEDIFF(lr.end_date, lr.start_date) + 1) as avg_duration,
                    CONCAT(u.first_name, ' ', u.last_name) as intern_name
                FROM leave_requests lr
                JOIN interns i ON lr.intern_id = i.id
                JOIN users u ON i.user_id = u.id
                WHERE DATE(lr.created_at) BETWEEN ? AND ?
                GROUP BY lr.type, i.id
                ORDER BY total DESC
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    private function getPerformanceReport($startDate, $endDate) {
        try {
            $sql = "
                SELECT 
                    CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                    i.rating,
                    COUNT(tl.id) as days_worked,
                    SUM(tl.total_hours) as total_hours,
                    AVG(tl.total_hours) as avg_hours,
                    COUNT(CASE WHEN lr.status = 'approved' THEN 1 END) as leave_approved,
                    COUNT(CASE WHEN g.status = 'completed' THEN 1 END) as goals_completed,
                    COUNT(g.id) as total_goals
                FROM interns i
                JOIN users u ON i.user_id = u.id
                LEFT JOIN time_logs tl ON i.id = tl.intern_id AND DATE(tl.clock_in) BETWEEN ? AND ?
                LEFT JOIN leave_requests lr ON i.id = lr.intern_id AND lr.status = 'approved'
                LEFT JOIN goals g ON i.id = g.intern_id
                GROUP BY i.id
                ORDER BY i.rating DESC
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    private function getInternHoursReport($startDate, $endDate) {
        try {
            $sql = "
                SELECT 
                    CONCAT(u.first_name, ' ', u.last_name) as intern_name,
                    SUM(tl.total_hours) as total_hours,
                    AVG(tl.total_hours) as avg_daily_hours,
                    COUNT(tl.id) as days_worked,
                    MIN(tl.clock_in) as earliest_clock,
                    MAX(tl.clock_out) as latest_clock,
                    SUM(CASE WHEN DAYOFWEEK(tl.clock_in) = 1 THEN tl.total_hours ELSE 0 END) as sunday_hours,
                    SUM(CASE WHEN DAYOFWEEK(tl.clock_in) = 7 THEN tl.total_hours ELSE 0 END) as saturday_hours
                FROM interns i
                JOIN users u ON i.user_id = u.id
                JOIN time_logs tl ON i.id = tl.intern_id
                WHERE DATE(tl.clock_in) BETWEEN ? AND ?
                GROUP BY i.id
                ORDER BY total_hours DESC
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }
    
    private function exportCSV($data, $type) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $type . '_report.csv"');
        
        $output = fopen('php://output', 'w');
        
        if (!empty($data)) {
            // Add headers
            fputcsv($output, array_keys($data[0]));
            
            // Add data
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        
        fclose($output);
    }
    
    private function exportPDF($data, $type) {
        // For PDF export, you'd use a library like TCPDF or Dompdf
        // This is a simplified version that outputs HTML
        header('Content-Type: text/html');
        echo "<h1>" . ucfirst($type) . " Report</h1>";
        echo "<table border='1' cellpadding='5'>";
        
        if (!empty($data)) {
            // Headers
            echo "<tr>";
            foreach (array_keys($data[0]) as $header) {
                echo "<th>" . ucfirst(str_replace('_', ' ', $header)) . "</th>";
            }
            echo "</tr>";
            
            // Data
            foreach ($data as $row) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";
            }
        }
        
        echo "</table>";
    }
}