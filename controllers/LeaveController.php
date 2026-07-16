<?php
require_once './models/LeaveRequest.php';
require_once './includes/auth.php';
require_once './includes/validation.php';

class LeaveController {
    private $leaveRequest;
    
    public function __construct() {
        $this->leaveRequest = new LeaveRequest();
    }
    
    public function create() {
        requireLogin();
        requireRole('intern');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $validator = new Validator($_POST);
        $rules = ValidationRules::leaveRequest();
        
        if (!$validator->validate($rules)) {
            echo json_encode(['success' => false, 'message' => $validator->getFirstError()]);
            return;
        }
        
        $internId = $_SESSION['role_id'];
        $result = $this->leaveRequest->create(
            $internId,
            $_POST['start_date'],
            $_POST['end_date'],
            $_POST['reason'] ?? '',
            $_POST['type'] ?? 'personal'
        );
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function getRequests() {
        requireLogin();
        requireRole('intern');
        
        $internId = $_SESSION['role_id'];
        $result = $this->leaveRequest->getRequests($internId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function getPending() {
        requireLogin();
        requireRole('supervisor');
        
        $supervisorId = $_SESSION['role_id'];
        $result = $this->leaveRequest->getPendingRequests($supervisorId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function review() {
        requireLogin();
        requireRole('supervisor');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $requestId = $_POST['request_id'] ?? '';
        $status = $_POST['status'] ?? '';
        $comments = $_POST['comments'] ?? '';
        
        if (empty($requestId) || empty($status)) {
            echo json_encode(['success' => false, 'message' => 'Request ID and status required']);
            return;
        }
        
        if (!in_array($status, ['approved', 'rejected'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            return;
        }
        
        $result = $this->leaveRequest->review($requestId, $_SESSION['user_id'], $status, $comments);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}