<?php
require_once '../includes/auth.php';
require_once '../models/TimeLog.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';
$timeLog = new TimeLog();

switch ($action) {
    case 'clock-in':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can clock in']);
            break;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->clockIn($internId);
        echo json_encode($result);
        break;
        
    case 'start-break':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can start break']);
            break;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->startBreak($internId);
        echo json_encode($result);
        break;
        
    case 'end-break':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can end break']);
            break;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->endBreak($internId);
        echo json_encode($result);
        break;
        
    case 'clock-out':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can clock out']);
            break;
        }
        
        $internId = $_POST['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->clockOut($internId);
        echo json_encode($result);
        break;
        
    case 'get-today':
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can view time logs']);
            break;
        }
        
        $internId = $_GET['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->getTodayLog($internId);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'get-weekly':
        if (!isIntern()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only interns can view time logs']);
            break;
        }
        
        $internId = $_GET['intern_id'] ?? $_SESSION['role_id'];
        $result = $timeLog->getWeeklySummary($internId);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'get-interns-logs':
        if (!isSupervisor() && !isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }
        
        $supervisorId = $_SESSION['role_id'];
        $date = $_GET['date'] ?? date('Y-m-d');
        $result = $timeLog->getInternsTimeLogs($supervisorId, $date);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'approve':
        if (!isSupervisor()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Only supervisors can approve time logs']);
            break;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $timeLogId = $_POST['time_log_id'] ?? '';
        if (empty($timeLogId)) {
            echo json_encode(['success' => false, 'message' => 'Time log ID required']);
            break;
        }
        
        $result = $timeLog->approveTimeLog($timeLogId, $_SESSION['user_id']);
        echo json_encode($result);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
}