<?php
require_once '../includes/auth.php';
require_once '../models/Notification.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';
$notification = new Notification();

switch ($action) {
    case 'get-unread':
        $result = $notification->getUnreadByUser($_SESSION['user_id']);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'get-count':
        $count = $notification->getUnreadCount($_SESSION['user_id']);
        echo json_encode(['success' => true, 'count' => $count]);
        break;
        
    case 'mark-read':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $id = $_POST['id'] ?? '';
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Notification ID required']);
            break;
        }
        
        $result = $notification->markAsRead($id);
        echo json_encode(['success' => $result]);
        break;
        
    case 'mark-all-read':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $result = $notification->markAllAsRead($_SESSION['user_id']);
        echo json_encode(['success' => $result]);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
}