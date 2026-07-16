<?php
require_once '../includes/auth.php';
require_once '../models/Message.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';
$message = new Message();

switch ($action) {
    case 'send':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $receiverId = $_POST['receiver_id'] ?? '';
        $messageText = $_POST['message'] ?? '';
        
        if (empty($receiverId) || empty($messageText)) {
            echo json_encode(['success' => false, 'message' => 'Receiver and message required']);
            break;
        }
        
        $result = $message->sendMessage($_SESSION['user_id'], $receiverId, $messageText);
        echo json_encode($result);
        break;
        
    case 'get-conversation':
        $otherUserId = $_GET['user_id'] ?? '';
        
        if (empty($otherUserId)) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            break;
        }
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        $result = $message->getConversation($_SESSION['user_id'], $otherUserId, $limit, $offset);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'get-conversations':
        $result = $message->getConversations($_SESSION['user_id']);
        echo json_encode(['success' => true, 'data' => $result]);
        break;
        
    case 'get-unread-count':
        $result = $message->getUnreadCount($_SESSION['user_id']);
        echo json_encode(['success' => true, 'count' => $result]);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
}