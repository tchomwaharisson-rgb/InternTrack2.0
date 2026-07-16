<?php
/**
 * Validation functions for the Intern Management System
 */

// Get database connection for validation
function getValidationDB() {
    try {
        require_once __DIR__ . '/../config/database.php';
        $database = new Database();
        return $database->getConnection();
    } catch (Exception $e) {
        error_log("Validation database connection failed: " . $e->getMessage());
        return null;
    }
}

class Validator {
    private $errors = [];
    private $data = [];
    private $validated = [];
    
    public function __construct($data = []) {
        $this->data = $data;
    }
    
    public function validate($rules) {
        $this->errors = [];
        $this->validated = [];
        
        foreach ($rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;
            
            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
            
            // If no errors, add to validated data
            if (!isset($this->errors[$field])) {
                $this->validated[$field] = $value;
            }
        }
        
        return empty($this->errors);
    }
    
    private function applyRule($field, $value, $rule) {
        // Check if rule has parameters
        $param = null;
        if (strpos($rule, ':') !== false) {
            list($rule, $param) = explode(':', $rule, 2);
        }
        
        switch ($rule) {
            case 'required':
                if ($this->isEmpty($value)) {
                    $this->addError($field, 'This field is required');
                }
                break;
                
            case 'required_if':
                $conditions = explode(',', $param);
                $otherField = $conditions[0];
                $otherValue = $conditions[1] ?? '';
                if (($this->data[$otherField] ?? '') == $otherValue && $this->isEmpty($value)) {
                    $this->addError($field, 'This field is required when ' . $otherField . ' is ' . $otherValue);
                }
                break;
                
            case 'required_unless':
                $conditions = explode(',', $param);
                $otherField = $conditions[0];
                $otherValue = $conditions[1] ?? '';
                if (($this->data[$otherField] ?? '') != $otherValue && $this->isEmpty($value)) {
                    $this->addError($field, 'This field is required unless ' . $otherField . ' is ' . $otherValue);
                }
                break;
                
            case 'email':
                if (!$this->isEmpty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, 'Invalid email address');
                }
                break;
                
            case 'min':
                if (!$this->isEmpty($value) && strlen($value) < $param) {
                    $this->addError($field, "Must be at least {$param} characters");
                }
                break;
                
            case 'max':
                if (!$this->isEmpty($value) && strlen($value) > $param) {
                    $this->addError($field, "Must be at most {$param} characters");
                }
                break;
                
            case 'min_value':
                if (!$this->isEmpty($value) && $value < $param) {
                    $this->addError($field, "Must be at least {$param}");
                }
                break;
                
            case 'max_value':
                if (!$this->isEmpty($value) && $value > $param) {
                    $this->addError($field, "Must be at most {$param}");
                }
                break;
                
            case 'numeric':
                if (!$this->isEmpty($value) && !is_numeric($value)) {
                    $this->addError($field, 'Must be a number');
                }
                break;
                
            case 'integer':
                if (!$this->isEmpty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
                    $this->addError($field, 'Must be an integer');
                }
                break;
                
            case 'float':
                if (!$this->isEmpty($value) && !is_numeric($value)) {
                    $this->addError($field, 'Must be a valid number');
                }
                break;
                
            case 'date':
                if (!$this->isEmpty($value) && !strtotime($value)) {
                    $this->addError($field, 'Invalid date format');
                }
                break;
                
            case 'after':
                if (!$this->isEmpty($value) && !$this->isEmpty($this->data[$param] ?? null)) {
                    if (strtotime($value) <= strtotime($this->data[$param])) {
                        $this->addError($field, "Must be after {$param}");
                    }
                }
                break;
                
            case 'after_today':
                if (!$this->isEmpty($value) && strtotime($value) <= strtotime('today')) {
                    $this->addError($field, "Must be after today");
                }
                break;
                
            case 'before':
                if (!$this->isEmpty($value) && !$this->isEmpty($this->data[$param] ?? null)) {
                    if (strtotime($value) >= strtotime($this->data[$param])) {
                        $this->addError($field, "Must be before {$param}");
                    }
                }
                break;
                
            case 'regex':
                if (!$this->isEmpty($value) && !preg_match('/' . $param . '/', $value)) {
                    $this->addError($field, 'Invalid format');
                }
                break;
                
            case 'in':
                if (!$this->isEmpty($value) && !in_array($value, explode(',', $param))) {
                    $this->addError($field, 'Invalid value');
                }
                break;
                
            case 'not_in':
                if (!$this->isEmpty($value) && in_array($value, explode(',', $param))) {
                    $this->addError($field, 'This value is not allowed');
                }
                break;
                
            case 'unique':
                if (!$this->isEmpty($value)) {
                    $this->validateUnique($field, $value, $param);
                }
                break;
                
            case 'unique_except':
                if (!$this->isEmpty($value)) {
                    $parts = explode(',', $param);
                    $table = $parts[0];
                    $exceptId = $parts[1] ?? null;
                    $this->validateUnique($field, $value, $table, $exceptId);
                }
                break;
                
            case 'exists':
                if (!$this->isEmpty($value)) {
                    $this->validateExists($field, $value, $param);
                }
                break;
                
            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($this->data[$confirmField] ?? null)) {
                    $this->addError($field, 'Confirmation does not match');
                }
                break;
                
            case 'password':
                if (!$this->isEmpty($value)) {
                    $this->validatePassword($field, $value);
                }
                break;
                
            case 'alpha':
                if (!$this->isEmpty($value) && !ctype_alpha(str_replace(' ', '', $value))) {
                    $this->addError($field, 'Must contain only letters');
                }
                break;
                
            case 'alpha_num':
                if (!$this->isEmpty($value) && !ctype_alnum(str_replace(' ', '', $value))) {
                    $this->addError($field, 'Must contain only letters and numbers');
                }
                break;
                
            case 'url':
                if (!$this->isEmpty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->addError($field, 'Invalid URL');
                }
                break;
                
            case 'ip':
                if (!$this->isEmpty($value) && !filter_var($value, FILTER_VALIDATE_IP)) {
                    $this->addError($field, 'Invalid IP address');
                }
                break;
                
            case 'phone':
                if (!$this->isEmpty($value) && !preg_match('/^[0-9+\-\s()]{7,20}$/', $value)) {
                    $this->addError($field, 'Invalid phone number');
                }
                break;
                
            case 'file':
                if (!$this->isEmpty($value) && isset($value['error'])) {
                    $this->validateFile($field, $value, $param);
                }
                break;
                
            case 'image':
                if (!$this->isEmpty($value) && isset($value['error'])) {
                    $this->validateImage($field, $value, $param);
                }
                break;
                
            case 'array':
                if (!$this->isEmpty($value) && !is_array($value)) {
                    $this->addError($field, 'Must be an array');
                }
                break;
                
            case 'boolean':
                if (!$this->isEmpty($value) && !in_array($value, [true, false, 0, 1, '0', '1', 'true', 'false'])) {
                    $this->addError($field, 'Must be true or false');
                }
                break;
        }
    }
    
    private function validateUnique($field, $value, $table, $exceptId = null) {
        $db = getValidationDB();
        if (!$db) return;
        
        try {
            $sql = "SELECT id FROM {$table} WHERE {$field} = ?";
            $params = [$value];
            
            if ($exceptId) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                $this->addError($field, 'This value already exists');
            }
        } catch (PDOException $e) {
            // Skip validation if database error
            error_log("Unique validation failed: " . $e->getMessage());
        }
    }
    
    private function validateExists($field, $value, $table) {
        $db = getValidationDB();
        if (!$db) return;
        
        try {
            $stmt = $db->prepare("SELECT id FROM {$table} WHERE id = ?");
            $stmt->execute([$value]);
            
            if ($stmt->rowCount() === 0) {
                $this->addError($field, 'Invalid selection');
            }
        } catch (PDOException $e) {
            // Skip validation if database error
            error_log("Exists validation failed: " . $e->getMessage());
        }
    }
    
    private function validatePassword($field, $value) {
        $errors = [];
        
        if (strlen($value) < 8) {
            $errors[] = 'At least 8 characters';
        }
        
        if (!preg_match('/[A-Z]/', $value)) {
            $errors[] = 'At least one uppercase letter';
        }
        
        if (!preg_match('/[a-z]/', $value)) {
            $errors[] = 'At least one lowercase letter';
        }
        
        if (!preg_match('/[0-9]/', $value)) {
            $errors[] = 'At least one number';
        }
        
        if (!preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $value)) {
            $errors[] = 'At least one special character';
        }
        
        if (!empty($errors)) {
            $this->addError($field, 'Password must contain: ' . implode(', ', $errors));
        }
    }
    
    private function validateFile($field, $value, $param) {
        $allowedTypes = explode(',', $param);
        $maxSize = 5 * 1024 * 1024; // 5MB default
        
        if ($value['error'] !== UPLOAD_ERR_OK) {
            $this->addError($field, 'File upload failed');
            return;
        }
        
        if ($value['size'] > $maxSize) {
            $this->addError($field, 'File size exceeds limit (5MB)');
        }
        
        $extension = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            $this->addError($field, 'File type not allowed');
        }
    }
    
    private function validateImage($field, $value, $param) {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB default
        
        if ($value['error'] !== UPLOAD_ERR_OK) {
            $this->addError($field, 'Image upload failed');
            return;
        }
        
        if ($value['size'] > $maxSize) {
            $this->addError($field, 'Image size exceeds limit (5MB)');
        }
        
        $extension = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedTypes)) {
            $this->addError($field, 'Image type not allowed');
        }
        
        // Check if it's actually an image
        $imageInfo = @getimagesize($value['tmp_name']);
        if ($imageInfo === false) {
            $this->addError($field, 'Invalid image file');
        }
    }
    
    private function isEmpty($value) {
        if ($value === null || $value === '') {
            return true;
        }
        if (is_array($value) && empty($value)) {
            return true;
        }
        return false;
    }
    
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function getFirstError($field = null) {
        if ($field) {
            return isset($this->errors[$field]) ? $this->errors[$field][0] : null;
        }
        
        foreach ($this->errors as $errors) {
            return $errors[0];
        }
        
        return null;
    }
    
    public function hasErrors() {
        return !empty($this->errors);
    }
    
    public function getValidated() {
        return $this->validated;
    }
    
    public function getErrorMessages() {
        $messages = [];
        foreach ($this->errors as $field => $errors) {
            foreach ($errors as $error) {
                $messages[] = ucfirst($field) . ': ' . $error;
            }
        }
        return $messages;
    }
    
    public function getErrorHtml() {
        if (empty($this->errors)) {
            return '';
        }
        
        $html = '<div class="alert alert-danger"><ul>';
        foreach ($this->errors as $field => $errors) {
            foreach ($errors as $error) {
                $html .= '<li>' . htmlspecialchars(ucfirst($field) . ': ' . $error) . '</li>';
            }
        }
        $html .= '</ul></div>';
        return $html;
    }
}

/**
 * Validation rules helper
 */
class ValidationRules {
    public static function registration() {
        return [
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|password',
            'password_confirmation' => 'required|confirmed',
            'first_name' => 'required|min:2|max:50|alpha',
            'last_name' => 'required|min:2|max:50|alpha',
            'role' => 'required|in:intern,supervisor',
            'school_name' => 'required_if:role,intern|max:100',
            'school_year' => 'required_if:role,intern|max:20',
            'field_of_study' => 'required_if:role,intern|max:100',
            'department' => 'required_if:role,supervisor|max:100',
            'position' => 'required_if:role,supervisor|max:100',
            'phone' => 'phone',
            'address' => 'max:255'
        ];
    }
    
    public static function login() {
        return [
            'email' => 'required|email',
            'password' => 'required'
        ];
    }
    
    public static function profile() {
        return [
            'first_name' => 'required|min:2|max:50|alpha',
            'last_name' => 'required|min:2|max:50|alpha',
            'phone' => 'phone|max:20',
            'address' => 'max:255',
            'school_name' => 'max:100',
            'school_year' => 'max:20',
            'field_of_study' => 'max:100'
        ];
    }
    
    public static function leaveRequest() {
        return [
            'start_date' => 'required|date|after_today',
            'end_date' => 'required|date|after:start_date',
            'reason' => 'max:500',
            'type' => 'required|in:vacation,sick,personal,other'
        ];
    }
    
    public static function goal() {
        return [
            'title' => 'required|min:3|max:200',
            'description' => 'max:500',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'in:pending,in_progress,completed,cancelled'
        ];
    }
    
    public static function timeLog() {
        return [
            'clock_in' => 'required|date',
            'clock_out' => 'date|after:clock_in',
            'break_start' => 'date|after:clock_in',
            'break_end' => 'date|after:break_start',
            'notes' => 'max:255'
        ];
    }
    
    public static function message() {
        return [
            'message' => 'required|min:1|max:1000',
            'receiver_id' => 'required|numeric|exists:users'
        ];
    }
    
    public static function passwordReset() {
        return [
            'email' => 'required|email|exists:users'
        ];
    }
    
    public static function passwordUpdate() {
        return [
            'current_password' => 'required',
            'new_password' => 'required|min:8|password',
            'new_password_confirmation' => 'required|confirmed'
        ];
    }
    
    public static function userUpdate() {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        return [
            'first_name' => 'required|min:2|max:50|alpha',
            'last_name' => 'required|min:2|max:50|alpha',
            'email' => 'required|email|unique_except:users,' . $id,
            'phone' => 'phone|max:20',
            'role' => 'required|in:intern,supervisor,admin',
            'status' => 'in:pending,active,inactive'
        ];
    }
    
    public static function systemSettings() {
        return [
            'max_break_duration' => 'numeric|min_value:0|max_value:240',
            'work_hours_start' => 'required',
            'work_hours_end' => 'required',
            'auto_clock_out_reminder' => 'numeric|min_value:0|max_value:120',
            'max_clock_in_late' => 'numeric|min_value:0|max_value:180',
            'smtp_host' => 'max:100',
            'smtp_port' => 'numeric|min_value:1|max_value:65535',
            'smtp_username' => 'max:100',
            'smtp_password' => 'max:100'
        ];
    }
    
    public static function supervisorAssignment() {
        return [
            'intern_id' => 'required|numeric|exists:interns',
            'supervisor_id' => 'required|numeric|exists:supervisors'
        ];
    }
}

/**
 * Sanitization helpers
 */
class Sanitizer {
    public static function sanitizeString($value) {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }
    
    public static function sanitizeEmail($value) {
        return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
    }
    
    public static function sanitizeNumber($value) {
        return filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }
    
    public static function sanitizeInteger($value) {
        return filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }
    
    public static function sanitizeUrl($value) {
        return filter_var(trim($value), FILTER_SANITIZE_URL);
    }
    
    public static function sanitizeText($value) {
        return strip_tags(trim($value));
    }
    
    public static function sanitizePhone($value) {
        return preg_replace('/[^0-9+\-\s()]/', '', $value);
    }
    
    public static function sanitizeArray($array) {
        $sanitized = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitizeString($value);
            }
        }
        return $sanitized;
    }
    
    public static function sanitizeInput($input, $type = 'string') {
        switch ($type) {
            case 'email':
                return self::sanitizeEmail($input);
            case 'number':
                return self::sanitizeNumber($input);
            case 'integer':
                return self::sanitizeInteger($input);
            case 'url':
                return self::sanitizeUrl($input);
            case 'text':
                return self::sanitizeText($input);
            case 'phone':
                return self::sanitizePhone($input);
            default:
                return self::sanitizeString($input);
        }
    }
    
    public static function sanitizeRequest($method = 'POST') {
        $data = $method === 'POST' ? $_POST : $_GET;
        return self::sanitizeArray($data);
    }
}

/**
 * Quick validation helper functions
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_phone($phone) {
    return preg_match('/^[0-9+\-\s()]{7,20}$/', $phone) === 1;
}

function validate_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function validate_ip($ip) {
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
}

function validate_date($date) {
    return strtotime($date) !== false;
}

function validate_alpha($value) {
    return ctype_alpha(str_replace(' ', '', $value));
}

function validate_alnum($value) {
    return ctype_alnum(str_replace(' ', '', $value));
}

function validate_numeric($value) {
    return is_numeric($value);
}

function validate_integer($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

function validate_float($value) {
    return is_numeric($value);
}

function validate_boolean($value) {
    return in_array($value, [true, false, 0, 1, '0', '1', 'true', 'false'], true);
}

function validate_between($value, $min, $max) {
    $len = strlen($value);
    return $len >= $min && $len <= $max;
}

function validate_min($value, $min) {
    return strlen($value) >= $min;
}

function validate_max($value, $max) {
    return strlen($value) <= $max;
}

function validate_min_value($value, $min) {
    return $value >= $min;
}

function validate_max_value($value, $max) {
    return $value <= $max;
}

function validate_in($value, $allowed) {
    return in_array($value, $allowed);
}

function validate_not_in($value, $notAllowed) {
    return !in_array($value, $notAllowed);
}

function validate_after($date, $afterDate) {
    return strtotime($date) > strtotime($afterDate);
}

function validate_before($date, $beforeDate) {
    return strtotime($date) < strtotime($beforeDate);
}