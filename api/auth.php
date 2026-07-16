<?php
require_once '../includes/auth.php';
require_once '../models/User.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$user = new User();

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Email and password required']);
            break;
        }
        
        $result = $user->login($email, $password);
        echo json_encode($result);
        break;
        
    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
        }
        
        $data = [
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'role' => $_POST['role'] ?? 'intern',
            'school_name' => $_POST['school_name'] ?? '',
            'school_year' => $_POST['school_year'] ?? '',
            'field_of_study' => $_POST['field_of_study'] ?? '',
            'department' => $_POST['department'] ?? '',
            'position' => $_POST['position'] ?? ''
        ];
        
        $result = $user->register($data);
        echo json_encode($result);
        break;
        
    case 'logout':
        $result = $user->logout();
        echo json_encode($result);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Action not found']);
}