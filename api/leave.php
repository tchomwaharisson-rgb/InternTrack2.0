<?php
require_once '../includes/auth.php';
require_once '../controllers/LeaveController.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';
$controller = new LeaveController();

switch ($action) {
    case 'create':
        $controller->create();
        break;
        
    case 'get-requests':
        $controller->getRequests();
        break;
        
    case 'get-pending':
        $controller->getPending();
        break;
        
    case 'review':
        $controller->review();
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
}