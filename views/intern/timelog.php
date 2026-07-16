<?php
// Data passed from InternController
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Tracking - InternTrack</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>InternTrack</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="../dashboard/intern-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="./profile.php" class="nav-item">
                    <span class="nav-icon">👤</span> Profile
                </a>
                <a href="./timelog.php" class="nav-item active">
                    <span class="nav-icon">⏱️</span> Time Tracking
                </a>
                <a href="./chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
                </a>
                <a href="./leave.php" class="nav-item">
                    <span class="nav-icon">🏖️</span> Leave Requests
                </a>
                <a href="./goals.php" class="nav-item">
                    <span class="nav-icon">🎯</span> Goals
                </a>
                <a href="../../api/auth.php?action=logout" class="nav-item logout">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                    <h1>Time Tracking</h1>
                </div>
                <div class="header-right">
                    <span class="user-greeting">Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?></span>
                    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
                </div>
            </header>

            <div id="tracker-data" data-intern-id="<?= $_SESSION['role_id'] ?>"></div>

            <div style="max-width: 800px; margin: 0 auto;">
                <!-- Current Status -->
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px; text-align: center;">
                    <div style="font-size: 14px; color: #6b7280; margin-bottom: 8px;">Current Status</div>
                    <div class="current-status" style="font-size: 32px; font-weight: 700; margin-bottom: 8px;">Not Started</div>
                    <div style="font-size: 14px; color: #6b7280;">
                        Clock In: <span class="clock-in-time">-</span> | 
                        Clock Out: <span class="clock-out-time">-</span>
                    </div>
                    <div style="margin-top: 16px; display: flex; justify-content: center; gap: 24px;">
                        <div>
                            <div style="font-size: 12px; color: #6b7280;">Today's Hours</div>
                            <div class="total-hours" style="font-size: 24px; font-weight: 700;">0.00h</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #6b7280;">Break Duration</div>
                            <div class="break-duration" style="font-size: 24px; font-weight: 700;">0h 0m</div>
                        </div>
                    </div>
                </div>

                <!-- Time Tracking Timer -->
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px; text-align: center;">
                    <div style="display: flex; justify-content: center; gap: 40px; margin-bottom: 20px;">
                        <div>
                            <div style="font-size: 12px; color: #6b7280;">Work Timer</div>
                            <div class="work-timer" style="font-size: 28px; font-weight: 700; color: #4F46E5;">00h 00m</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #6b7280;">Break Timer</div>
                            <div class="break-timer" style="font-size: 28px; font-weight: 700; color: #F59E0B;">00h 00m</div>
                        </div>
                    </div>
                    <div class="time-actions">
                        <!-- Buttons will be dynamically added by JavaScript -->
                    </div>
                </div>

                <!-- Weekly Summary -->
                <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3 style="margin-bottom: 16px;">Weekly Summary</h3>
                    <div id="weekly-summary">
                        <!-- Will be populated by JavaScript -->
                        <p style="color: #6b7280;">Loading...</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/timelog.js"></script>
    <script>
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
        function toggleTheme() { document.body.classList.toggle('dark-mode'); }
    </script>
</body>
</html>