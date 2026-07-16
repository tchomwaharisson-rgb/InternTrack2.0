<?php
require_once './models/User.php';
require_once './includes/validation.php';
require_once './includes/functions.php';

class AuthController {
    private $user;
    
    public function __construct() {
        $this->user = new User();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator($_POST);
            $rules = ValidationRules::login();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /login.php');
                exit();
            }
            
            $result = $this->user->login($_POST['email'], $_POST['password']);
            
            if ($result['success']) {
                // Redirect based on role
                switch ($result['role']) {
                    case 'intern':
                        header('Location: /dashboard/intern-dashboard.php');
                        break;
                    case 'supervisor':
                        header('Location: /dashboard/supervisor-dashboard.php');
                        break;
                    case 'admin':
                        header('Location: /dashboard/admin-dashboard.php');
                        break;
                    default:
                        header('Location: /login.php');
                }
                exit();
            } else {
                $_SESSION['error'] = $result['message'];
                header('Location: /login.php');
                exit();
            }
        }
        
        // Show login page
        require_once 'views/auth/login.php';
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator($_POST);
            $rules = ValidationRules::registration();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /register.php?role=' . $_POST['role']);
                exit();
            }
            
            $result = $this->user->register($_POST);
            
            if ($result['success']) {
                $_SESSION['success'] = 'Registration successful! Please wait for admin approval.';
                header('Location: /login.php');
                exit();
            } else {
                $_SESSION['error'] = $result['message'];
                header('Location: /register.php?role=' . $_POST['role']);
                exit();
            }
        }
        
        // Show registration page
        $role = $_GET['role'] ?? 'intern';
        require_once 'views/auth/register.php';
    }
    
    public function logout() {
        $result = $this->user->logout();
        header('Location: /login.php');
        exit();
    }
    
    public function verifyEmail() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['error'] = 'Invalid verification token';
            header('Location: /login.php');
            exit();
        }
        
        $result = $this->user->verifyEmail($token);
        
        if ($result['success']) {
            $_SESSION['success'] = 'Email verified successfully! You can now login.';
        } else {
            $_SESSION['error'] = $result['message'];
        }
        
        header('Location: /login.php');
        exit();
    }
    
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $validator = new Validator(['email' => $email]);
            $rules = ValidationRules::passwordReset();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /forgot-password.php');
                exit();
            }
            
            $result = $this->user->requestPasswordReset($email);
            
            if ($result['success']) {
                $_SESSION['success'] = 'Password reset link sent to your email.';
            } else {
                $_SESSION['error'] = $result['message'];
            }
            
            header('Location: /forgot-password.php');
            exit();
        }
        
        require_once 'views/auth/forgot-password.php';
    }
    
    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['error'] = 'Invalid reset token';
            header('Location: /login.php');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $validator = new Validator($_POST);
            $rules = ValidationRules::passwordUpdate();
            
            if (!$validator->validate($rules)) {
                $_SESSION['error'] = $validator->getFirstError();
                header('Location: /reset-password.php?token=' . $token);
                exit();
            }
            
            $result = $this->user->resetPassword($token, $_POST['new_password']);
            
            if ($result['success']) {
                $_SESSION['success'] = 'Password reset successful! You can now login.';
                header('Location: /login.php');
                exit();
            } else {
                $_SESSION['error'] = $result['message'];
                header('Location: /reset-password.php?token=' . $token);
                exit();
            }
        }
        
        require_once 'views/auth/reset-password.php';
    }
}