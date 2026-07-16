<?php
require_once './models/Message.php';
require_once './includes/auth.php';
require_once './includes/validation.php';

class MessageController {
    private $message;
    private $db;
    
    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
        
        $this->message = new Message();
    }
    
    public function send() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $receiverId = $_POST['receiver_id'] ?? '';
        $messageText = $_POST['message'] ?? '';
        
        $validator = new Validator(['message' => $messageText]);
        $rules = ValidationRules::message();
        
        if (!$validator->validate($rules)) {
            echo json_encode(['success' => false, 'message' => $validator->getFirstError()]);
            return;
        }
        
        $result = $this->message->sendMessage($_SESSION['user_id'], $receiverId, $messageText);
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function getConversation() {
        requireLogin();
        
        $otherUserId = $_GET['user_id'] ?? '';
        if (empty($otherUserId)) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        $result = $this->message->getConversation($_SESSION['user_id'], $otherUserId, $limit, $offset);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function getConversations() {
        requireLogin();
        
        $result = $this->message->getConversations($_SESSION['user_id']);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $result]);
    }
    
    public function getUnreadCount() {
        requireLogin();
        
        $result = $this->message->getUnreadCount($_SESSION['user_id']);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'count' => $result]);
    }
    
    public function markRead() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        $otherUserId = $_POST['user_id'] ?? '';
        if (empty($otherUserId)) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }
        
        // Now this works because markMessagesAsRead is public
        $result = $this->message->markMessagesAsRead($_SESSION['user_id'], $otherUserId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => $result]);
    }
}