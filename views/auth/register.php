<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - InternTrack</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <h1>InternTrack</h1>
                    <p>Intern Management System</p>
                </div>
            </div>
            
            <div class="auth-body">
                <h2>Create Account</h2>
                <p class="auth-subtitle">Register as an <?= htmlspecialchars($_GET['role'] ?? 'Intern') ?></p>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['error']) ?>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="../../api/auth.php?action=register" method="POST" class="auth-form" data-validate>
                    <input type="hidden" name="role" value="<?= htmlspecialchars($_GET['role'] ?? 'intern') ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" required 
                                   placeholder="Enter first name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" required 
                                   placeholder="Enter last name" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter your email" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Create a password" class="form-control">
                        <small class="password-hint">Must be at least 8 characters with uppercase, lowercase, number and special character</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required 
                               placeholder="Confirm your password" class="form-control">
                    </div>
                    
                    <?php if ($_GET['role'] === 'intern'): ?>
                        <div class="form-group">
                            <label for="school_name">School/University</label>
                            <input type="text" id="school_name" name="school_name" required 
                                   placeholder="Enter your school name" class="form-control">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="school_year">School Year</label>
                                <input type="text" id="school_year" name="school_year" required 
                                       placeholder="e.g., 3rd Year" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="field_of_study">Field of Study</label>
                                <input type="text" id="field_of_study" name="field_of_study" required 
                                       placeholder="e.g., Computer Science" class="form-control">
                            </div>
                        </div>
                    <?php elseif ($_GET['role'] === 'supervisor'): ?>
                        <div class="form-group">
                            <label for="department">Department</label>
                            <input type="text" id="department" name="department" required 
                                   placeholder="Enter your department" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="position">Position</label>
                            <input type="text" id="position" name="position" required 
                                   placeholder="Enter your position" class="form-control">
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary btn-block">Register</button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="./login.php">Sign in</a></p>
                <div class="auth-role-links">
                    <a href="./register.php?role=intern">Intern Registration</a>
                    <span>|</span>
                    <a href="./register.php?role=supervisor">Supervisor Registration</a>
                </div>
                <div style="margin-top: 12px;">
                    <a href="../../index.php" style="color: #6b7280; font-size: 14px;">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const hint = this.nextElementSibling;
            
            if (password.length >= 8) {
                hint.style.color = '#10B981';
                hint.textContent = '✓ Strong password';
            } else {
                hint.style.color = '#EF4444';
                hint.textContent = 'Password must be at least 8 characters';
            }
        });
    </script>
</body>
</html>