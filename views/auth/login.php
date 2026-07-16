<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InternTrack</title>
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
                <h2>Welcome Back</h2>
                <p class="auth-subtitle">Sign in to your account to continue</p>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['error']) ?>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?= htmlspecialchars($_SESSION['success']) ?>
                        <?php unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="../../api/auth.php?action=login" method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter your email" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Enter your password" class="form-control">
                        <div class="password-toggle" onclick="togglePassword()">
                            <span class="eye-icon">👁️</span>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="./forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="./register.php">Register here</a></p>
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
        function togglePassword() {
            const password = document.getElementById('password');
            const eye = document.querySelector('.eye-icon');
            if (password.type === 'password') {
                password.type = 'text';
                eye.textContent = '🙈';
            } else {
                password.type = 'password';
                eye.textContent = '👁️';
            }
        }
    </script>
</body>
</html>