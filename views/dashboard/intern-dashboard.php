<?php
// Ensure all variables are defined with default values
$todayLog = $todayLog ?? null;
$unreadMessages = $unreadMessages ?? 0;
$pendingRequests = $pendingRequests ?? [];
$weeklySummary = $weeklySummary ?? [];
$goals = $goals ?? [];
$goalStats = $goalStats ?? null;
$notifications = $notifications ?? [];
$stats = $stats ?? [];
$supervisor = $supervisor ?? null;
$leaveRequests = $leaveRequests ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intern Dashboard - InternTrack</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>InternTrack</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="./dashboard/intern-dashboard.php" class="nav-item active">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="../intern/profile.php" class="nav-item">
                    <span class="nav-icon">👤</span> Profile
                </a>
                <a href="../intern/timelog.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Tracking
                </a>
                <a href="../intern/chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
                    <?php if ($unreadMessages > 0): ?>
                        <span class="badge badge-danger"><?= $unreadMessages ?></span>
                    <?php endif; ?>
                </a>
                <a href="../intern/leave.php" class="nav-item">
                    <span class="nav-icon">🏖️</span> Leave Requests
                    <?php if (!empty($pendingRequests)): ?>
                        <span class="badge badge-warning"><?= count($pendingRequests) ?></span>
                    <?php endif; ?>
                </a>
                <a href="../intern/goals.php" class="nav-item">
                    <span class="nav-icon">🎯</span> Goals
                </a>
                <a href="../../api/auth.php?action=logout" class="nav-item logout">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                    <h1>Dashboard</h1>
                </div>
                <div class="header-right">
                    <span class="user-greeting">Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?></span>
                    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
                </div>
            </header>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Status Cards -->
                <div class="status-cards">
                    <div class="status-card <?= $todayLog ? $todayLog['status'] : 'not-started' ?>">
                        <div class="status-icon">
                            <?php if (!$todayLog): ?>
                                <span>⏰</span>
                            <?php elseif ($todayLog['status'] === 'clocked_in'): ?>
                                <span>🟢</span>
                            <?php elseif ($todayLog['status'] === 'on_break'): ?>
                                <span>🔵</span>
                            <?php else: ?>
                                <span>🔴</span>
                            <?php endif; ?>
                        </div>
                        <div class="status-info">
                            <h4>Current Status</h4>
                            <p class="status-text">
                                <?php if (!$todayLog): ?>
                                    Not Clocked In
                                <?php elseif ($todayLog['status'] === 'clocked_in'): ?>
                                    Working
                                <?php elseif ($todayLog['status'] === 'on_break'): ?>
                                    On Break
                                <?php else: ?>
                                    Clocked Out
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <div class="status-card">
                        <div class="status-icon">⏱️</div>
                        <div class="status-info">
                            <h4>Today's Hours</h4>
                            <p class="status-text">
                                <?= $todayLog && $todayLog['clock_out'] 
                                    ? round($todayLog['total_hours'], 2) . 'h' 
                                    : 'In Progress' ?>
                            </p>
                        </div>
                    </div>

                    <div class="status-card">
                        <div class="status-icon">💬</div>
                        <div class="status-info">
                            <h4>Unread Messages</h4>
                            <p class="status-text"><?= $unreadMessages ?></p>
                        </div>
                    </div>

                    <div class="status-card">
                        <div class="status-icon">🏖️</div>
                        <div class="status-info">
                            <h4>Pending Leave</h4>
                            <p class="status-text"><?= count($pendingRequests) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="action-buttons">
                        <?php if (!$todayLog || $todayLog['status'] === 'clocked_out'): ?>
                            <button class="btn btn-primary" onclick="clockIn()">Clock In</button>
                        <?php elseif ($todayLog['status'] === 'clocked_in'): ?>
                            <button class="btn btn-warning" onclick="startBreak()">Start Break</button>
                            <button class="btn btn-danger" onclick="clockOut()">Clock Out</button>
                        <?php elseif ($todayLog['status'] === 'on_break'): ?>
                            <button class="btn btn-success" onclick="endBreak()">End Break</button>
                        <?php endif; ?>
                        <a href="../intern/leave.php" class="btn btn-secondary">Request Leave</a>
                        <a href="../intern/chat.php" class="btn btn-secondary">Send Message</a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="recent-activity">
                    <h3>Recent Activity</h3>
                    <div class="activity-timeline">
                        <?php if (!empty($weeklySummary)): ?>
                            <?php foreach (array_slice($weeklySummary, 0, 7) as $day): ?>
                                <div class="activity-item">
                                    <div class="activity-time"><?= date('D M d', strtotime($day['date'])) ?></div>
                                    <div class="activity-content">
                                        <span class="activity-type">Work Day</span>
                                        <span class="activity-description">
                                            <?= round($day['total_hours'] ?? 0, 2) ?> hours worked
                                            <?php if (!empty($day['total_break_duration'])): ?>
                                                (Break: <?= round($day['total_break_duration'], 2) ?> min)
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="activity-item">
                                <div class="activity-content">
                                    <span class="activity-description">No recent activity</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
        }

        // Check for saved theme preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }

        function clockIn() {
            fetch('../../api/timelog.php?action=clock-in', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ intern_id: <?= $_SESSION['role_id'] ?> })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to clock in');
                }
            })
            .catch(error => {
                alert('An error occurred: ' + error.message);
            });
        }

        function startBreak() {
            if (confirm('Start your break?')) {
                fetch('../../api/timelog.php?action=start-break', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ intern_id: <?= $_SESSION['role_id'] ?> })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to start break');
                    }
                })
                .catch(error => {
                    alert('An error occurred: ' + error.message);
                });
            }
        }

        function endBreak() {
            if (confirm('End your break?')) {
                fetch('../../api/timelog.php?action=end-break', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ intern_id: <?= $_SESSION['role_id'] ?> })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to end break');
                    }
                })
                .catch(error => {
                    alert('An error occurred: ' + error.message);
                });
            }
        }

        function clockOut() {
            if (confirm('Clock out for the day?')) {
                fetch('../../api/timelog.php?action=clock-out', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ intern_id: <?= $_SESSION['role_id'] ?> })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to clock out');
                    }
                })
                .catch(error => {
                    alert('An error occurred: ' + error.message);
                });
            }
        }
    </script>
</body>
</html>