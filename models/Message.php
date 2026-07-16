<?php
require_once './config/database.php';

class Message {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function sendMessage($senderId, $receiverId, $message) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO messages (sender_id, receiver_id, message)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$senderId, $receiverId, $message]);
            
            $messageId = $this->db->lastInsertId();
            
            // Create notification for receiver
            $this->createMessageNotification($senderId, $receiverId, $messageId);
            
            return ['success' => true, 'message' => 'Message sent', 'message_id' => $messageId];
            
        } catch(PDOException $e) {
            error_log("Send message failed: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to send message'];
        }
    }
    
    public function getConversation($userId1, $userId2, $limit = 50, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM messages 
                WHERE (sender_id = ? AND receiver_id = ?) 
                OR (sender_id = ? AND receiver_id = ?)
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$userId1, $userId2, $userId2, $userId1, $limit, $offset]);
            $messages = $stmt->fetchAll();
            
            // Mark messages as read
            $this->markMessagesAsRead($userId1, $userId2);
            
            return array_reverse($messages);
        } catch(PDOException $e) {
            error_log("Get conversation failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function getUnreadCount($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count FROM messages 
                WHERE receiver_id = ? AND is_read = FALSE
            ");
            $stmt->execute([$userId]);
            $result = $stmt->fetch();
            return $result ? $result['count'] : 0;
        } catch(PDOException $e) {
            error_log("Get unread count failed: " . $e->getMessage());
            return 0;
        }
    }
    
    public function getConversations($userId) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    CASE 
                        WHEN sender_id = ? THEN receiver_id 
                        ELSE sender_id 
                    END as other_user_id,
                    MAX(created_at) as last_message_time,
                    COUNT(CASE WHEN is_read = FALSE AND receiver_id = ? THEN 1 END) as unread_count
                FROM messages 
                WHERE sender_id = ? OR receiver_id = ?
                GROUP BY other_user_id
                ORDER BY last_message_time DESC
            ");
            $stmt->execute([$userId, $userId, $userId, $userId]);
            $conversations = $stmt->fetchAll();
            
            // Get user details for each conversation
            foreach ($conversations as &$conv) {
                $stmt = $this->db->prepare("SELECT id, first_name, last_name, email FROM users WHERE id = ?");
                $stmt->execute([$conv['other_user_id']]);
                $conv['user'] = $stmt->fetch();
            }
            
            return $conversations;
        } catch(PDOException $e) {
            error_log("Get conversations failed: " . $e->getMessage());
            return [];
        }
    }
    
    public function markMessagesAsRead($userId, $otherUserId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE messages 
                SET is_read = TRUE, read_at = NOW()
                WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE
            ");
            $stmt->execute([$otherUserId, $userId]);
            return true;
        } catch(PDOException $e) {
            error_log("Mark messages as read failed: " . $e->getMessage());
            return false;
        }
    }
    
    private function createMessageNotification($senderId, $receiverId, $messageId) {
        try {
            // Get sender info
            $stmt = $this->db->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
            $stmt->execute([$senderId]);
            $sender = $stmt->fetch();
            
            if ($sender) {
                $stmt = $this->db->prepare("
                    INSERT INTO notifications (user_id, type, title, message, link)
                    VALUES (?, 'message', 'New Message', ?, ?)
                ");
                $message = "New message from {$sender['first_name']} {$sender['last_name']}";
                $link = "/chat.php?user=" . $senderId;
                $stmt->execute([$receiverId, $message, $link]);
            }
        } catch(PDOException $e) {
            error_log("Create message notification failed: " . $e->getMessage());
        }
    }
}