<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternTrack - Intern Management System</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Landing Page - Red & White Theme */
        .landing-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
            padding: 80px 20px;
        }
        
        body.dark-mode .landing-hero {
            background: linear-gradient(135deg, #1A1A1A 0%, #2D0A0A 100%);
        }
        
        .landing-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .landing-content h1 {
            font-size: 48px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 16px;
            color: #1A1A1A;
        }
        
        body.dark-mode .landing-content h1 {
            color: white;
        }
        
        .landing-content h1 span {
            color: #DC2626;
        }
        
        .landing-content p {
            font-size: 18px;
            color: #6B7280;
            margin-bottom: 32px;
            line-height: 1.7;
        }
        
        body.dark-mode .landing-content p {
            color: #9CA3AF;
        }
        
        .landing-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        
        .landing-buttons .btn {
            padding: 14px 32px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary-landing {
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
            color: white;
        }
        
        .btn-primary-landing:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
        }
        
        .btn-outline-landing {
            border: 2px solid #DC2626;
            color: #DC2626;
            background: transparent;
        }
        
        .btn-outline-landing:hover {
            background: #DC2626;
            color: white;
            transform: translateY(-2px);
        }
        
        body.dark-mode .btn-outline-landing {
            border-color: #FCA5A5;
            color: #FCA5A5;
        }
        
        body.dark-mode .btn-outline-landing:hover {
            background: #DC2626;
            color: white;
        }
        
        .landing-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 40px;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: #374151;
        }
        
        body.dark-mode .feature-item {
            color: #D1D5DB;
        }
        
        .feature-item .icon {
            font-size: 20px;
        }
        
        .landing-illustration {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .illustration-box {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.1);
            width: 100%;
            max-width: 500px;
            border: 1px solid #FECACA;
        }
        
        body.dark-mode .illustration-box {
            background: #2D2D2D;
            border-color: #4A1A1A;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .illustration-box .feature-preview {
            display: grid;
            gap: 16px;
        }
        
        .preview-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: #FEF2F2;
            border-radius: 12px;
            transition: transform 0.3s;
        }
        
        body.dark-mode .preview-item {
            background: #1A1A1A;
        }
        
        .preview-item:hover {
            transform: translateX(8px);
        }
        
        .preview-icon {
            width: 48px;
            height: 48px;
            background: #DC2626;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        
        body.dark-mode .preview-icon {
            background: #DC2626;
        }
        
        .preview-text h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
            color: #1A1A1A;
        }
        
        body.dark-mode .preview-text h4 {
            color: white;
        }
        
        .preview-text p {
            font-size: 12px;
            color: #6B7280;
            margin: 0;
        }
        
        body.dark-mode .preview-text p {
            color: #9CA3AF;
        }
        
        /* Features Section - Red Theme */
        .features-section {
            padding: 80px 20px;
            background: white;
        }
        
        body.dark-mode .features-section {
            background: #1A1A1A;
        }
        
        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #FECACA;
            transition: all 0.3s;
            background: #FEF2F2;
        }
        
        body.dark-mode .feature-card {
            border-color: #4A1A1A;
            background: #2D2D2D;
        }
        
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.1);
            border-color: #DC2626;
        }
        
        body.dark-mode .feature-card:hover {
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.2);
        }
        
        .feature-card .icon {
            font-size: 40px;
            margin-bottom: 16px;
        }
        
        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1A1A1A;
        }
        
        body.dark-mode .feature-card h3 {
            color: white;
        }
        
        .feature-card p {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
        }
        
        body.dark-mode .feature-card p {
            color: #9CA3AF;
        }
        
        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 12px;
            color: #1A1A1A;
        }
        
        body.dark-mode .section-title {
            color: white;
        }
        
        .section-title span {
            color: #DC2626;
        }
        
        .section-subtitle {
            text-align: center;
            color: #6B7280;
            font-size: 18px;
            margin-bottom: 48px;
        }
        
        body.dark-mode .section-subtitle {
            color: #9CA3AF;
        }
        
        /* Stats Section - Red Theme */
        .stats-section {
            padding: 60px 20px;
            background: #FEF2F2;
        }
        
        body.dark-mode .stats-section {
            background: #1A1A1A;
        }
        
        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            text-align: center;
        }
        
        .stat-item .number {
            font-size: 48px;
            font-weight: 900;
            color: #DC2626;
            display: block;
        }
        
        .stat-item .label {
            font-size: 16px;
            color: #6B7280;
            margin-top: 4px;
        }
        
        body.dark-mode .stat-item .label {
            color: #9CA3AF;
        }
        
        /* CTA Section - Red Theme */
        .cta-section {
            padding: 80px 20px;
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
            color: white;
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
        }
        
        .cta-section p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 32px;
        }
        
        .cta-section .btn-white {
            background: white;
            color: #DC2626;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .cta-section .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .cta-section .btn-outline-white {
            border: 2px solid white;
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .cta-section .btn-outline-white:hover {
            background: white;
            color: #DC2626;
            transform: translateY(-2px);
        }
        
        /* Footer - Red Theme */
        .landing-footer {
            background: #1A1A1A;
            color: #9CA3AF;
            padding: 40px 20px;
        }
        
        .landing-footer h3 {
            color: white;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        
        .landing-footer h4 {
            color: white;
            margin-bottom: 12px;
        }
        
        .landing-footer a {
            color: #9CA3AF;
            text-decoration: none;
        }
        
        .landing-footer a:hover {
            color: #DC2626;
        }
        
        .landing-footer .footer-border {
            border-top: 1px solid #374151;
            margin-top: 32px;
            padding-top: 32px;
            text-align: center;
        }
        
        /* Navbar - Red Theme */
        .landing-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 16px 40px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #FECACA;
        }
        
        body.dark-mode .landing-nav {
            background: rgba(26, 26, 26, 0.95);
            border-bottom: 1px solid #4A1A1A;
        }
        
        .nav-brand {
            font-size: 24px;
            font-weight: 800;
            color: #DC2626;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #6B7280;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        body.dark-mode .nav-links a {
            color: #9CA3AF;
        }
        
        .nav-links a:hover {
            color: #DC2626;
        }
        
        .nav-links .btn-nav {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-nav-login {
            background: transparent;
            color: #DC2626;
            border: 2px solid #DC2626;
        }
        
        .btn-nav-login:hover {
            background: #DC2626;
            color: white;
        }
        
        .btn-nav-register {
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
            color: white;
        }
        
        .btn-nav-register:hover {
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }
        
        .theme-toggle-nav {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 4px;
            color: #DC2626;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .landing-container {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .landing-content h1 {
                font-size: 36px;
            }
            
            .landing-buttons {
                justify-content: center;
            }
            
            .landing-features {
                justify-items: center;
            }
            
            .illustration-box {
                max-width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .landing-content h1 {
                font-size: 28px;
            }
            
            .landing-features {
                grid-template-columns: 1fr;
            }
            
            .landing-buttons .btn {
                width: 100%;
                justify-content: center;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .landing-nav {
                padding: 12px 16px;
            }
            
            .nav-links a {
                font-size: 14px;
            }
            
            .nav-brand {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="landing-nav">
        <a href="./index.php" class="nav-brand">InternTrack</a>
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="#about">About</a>
            <button class="theme-toggle-nav" onclick="toggleTheme()" aria-label="Toggle theme">
                🌓
            </button>
            <a href="./views/auth/login.php" class="btn-nav btn-nav-login">Login</a>
            <a href="./views/auth/register.php" class="btn-nav btn-nav-register">Register</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="landing-hero" id="home">
        <div class="landing-container">
            <div class="landing-content">
                <h1>Streamline Your <span>Internship</span> Management</h1>
                <p>
                    InternTrack is a comprehensive web-based platform designed to automate 
                    intern management, time tracking, approvals, and communication between 
                    interns and supervisors.
                </p>
                
                <div class="landing-buttons">
                    <a href="./views/auth/register.php" class="btn btn-primary-landing">
                        🚀 Get Started
                    </a>
                    <a href="#features" class="btn btn-outline-landing">
                        Learn More →
                    </a>
                </div>
                
                <div class="landing-features">
                    <div class="feature-item">
                        <span class="icon">⏱️</span>
                        Real-time Tracking
                    </div>
                    <div class="feature-item">
                        <span class="icon">💬</span>
                        Instant Messaging
                    </div>
                    <div class="feature-item">
                        <span class="icon">📊</span>
                        Comprehensive Reports
                    </div>
                    <div class="feature-item">
                        <span class="icon">🔒</span>
                        Secure & Reliable
                    </div>
                </div>
            </div>
            
            <div class="landing-illustration">
                <div class="illustration-box">
                    <div class="feature-preview">
                        <div class="preview-item">
                            <div class="preview-icon">⏰</div>
                            <div class="preview-text">
                                <h4>Time Tracking</h4>
                                <p>Clock in/out with automatic hour calculation</p>
                            </div>
                        </div>
                        <div class="preview-item">
                            <div class="preview-icon">💬</div>
                            <div class="preview-text">
                                <h4>Real-time Chat</h4>
                                <p>Direct messaging between interns and supervisors</p>
                            </div>
                        </div>
                        <div class="preview-item">
                            <div class="preview-icon">✅</div>
                            <div class="preview-text">
                                <h4>Approval Workflow</h4>
                                <p>Streamlined leave and time log approvals</p>
                            </div>
                        </div>
                        <div class="preview-item">
                            <div class="preview-icon">📈</div>
                            <div class="preview-text">
                                <h4>Analytics</h4>
                                <p>Comprehensive reports and insights</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="about">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="number">500+</span>
                <span class="label">Active Users</span>
            </div>
            <div class="stat-item">
                <span class="number">1000+</span>
                <span class="label">Time Logs Daily</span>
            </div>
            <div class="stat-item">
                <span class="number">98%</span>
                <span class="label">Satisfaction Rate</span>
            </div>
            <div class="stat-item">
                <span class="number">24/7</span>
                <span class="label">Availability</span>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <h2 class="section-title">Everything You Need to <span>Manage Interns</span></h2>
        <p class="section-subtitle">A complete solution for internship management</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">👤</div>
                <h3>Intern Management</h3>
                <p>Register, update, and manage intern profiles with academic information and supervisor assignments.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">👨‍🏫</div>
                <h3>Supervisor Management</h3>
                <p>Manage supervisor profiles, assign interns, and track supervision workload efficiently.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">⏱️</div>
                <h3>Time Tracking</h3>
                <p>Clock in/out, manage breaks, and automatically calculate daily work hours with precision.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">✅</div>
                <h3>Approval Workflow</h3>
                <p>Review intern time logs, approve leave requests, and provide feedback with comments.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">💬</div>
                <h3>Real-time Communication</h3>
                <p>Private messaging between interns and supervisors for seamless collaboration.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">📊</div>
                <h3>Reporting & Analytics</h3>
                <p>Generate comprehensive reports on attendance, hours worked, and performance metrics.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">🎯</div>
                <h3>Goal Management</h3>
                <p>Set, track, and monitor intern goals and progress throughout the internship.</p>
            </div>
            
            <div class="feature-card">
                <div class="icon">🏖️</div>
                <h3>Leave Management</h3>
                <p>Request leave, approve or reject requests, and track leave history.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Ready to Get Started?</h2>
        <p>Join thousands of organizations already using InternTrack to streamline their internship programs.</p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="./views/auth/register.php" class="btn-white">🚀 Sign Up Now</a>
            <a href="./views/auth/login.php" class="btn-outline-white">🔑 Login</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px;">
            <div>
                <h3>InternTrack</h3>
                <p style="font-size: 14px; line-height: 1.6;">Streamlining internship management for organizations worldwide.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;"><a href="#features">Features</a></li>
                    <li style="margin-bottom: 8px;"><a href="./views/auth/register.php">Register</a></li>
                    <li style="margin-bottom: 8px;"><a href="./views/auth/login.php">Login</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;">📧 support@interntrack.com</li>
                    <li style="margin-bottom: 8px;">📞 +237 640 01 67 47</li>
                </ul>
            </div>
            <div>
                <h4>Legal</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 8px;"><a href="#">Privacy Policy</a></li>
                    <li style="margin-bottom: 8px;"><a href="#">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-border">
            &copy; <?= date('Y') ?> InternTrack. All rights reserved.
        </div>
    </footer>

    <script>
        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
        }

        // Check for saved theme preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Counter animation for stats
        document.addEventListener('DOMContentLoaded', function() {
            const stats = document.querySelectorAll('.stat-item .number');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = parseInt(entry.target.textContent.replace(/[^0-9]/g, ''));
                        animateNumber(entry.target, target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            stats.forEach(stat => observer.observe(stat));
        });

        function animateNumber(element, target) {
            let current = 0;
            const increment = target / 50;
            const steps = 50;
            const stepTime = 1500 / steps;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                if (target > 100) {
                    element.textContent = Math.round(current) + '+';
                } else {
                    element.textContent = Math.round(current) + '%';
                }
            }, stepTime);
        }
    </script>
</body>
</html>