<?php
// Ensure all variables are defined with default values
$interns = $interns ?? [];
$stats = $stats ?? [];
$unreadMessages = $unreadMessages ?? 0;
$todayLogs = $todayLogs ?? [];
$pendingLeave = $pendingLeave ?? [];
$pendingLeaveCount = $pendingLeaveCount ?? 0;
$notifications = $notifications ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard - InternTrack</title>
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
                <a href="./dashboard/supervisor-dashboard.php" class="nav-item active">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="../supervisor/interns.php" class="nav-item">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="../supervisor/timelogs.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Logs
                </a>
                <a href="../supervisor/approvals.php" class="nav-item">
                    <span class="nav-icon">✅</span> Approvals
                    <?php if ($pendingLeaveCount > 0): ?>
                        <span class="badge badge-danger"><?= $pendingLeaveCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="../supervisor/goals.php" class="nav-item">
                    <span class="nav-icon">🎯</span> Goals
                </a>
                <a href="../supervisor/chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
                    <?php if ($unreadMessages > 0): ?>
                        <span class="badge badge-danger"><?= $unreadMessages ?></span>
                    <?php endif; ?>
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
                    <h1>Supervisor Dashboard</h1>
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

            <!-- Stats Cards -->
            <div class="status-cards">
                <div class="status-card">
                    <div class="status-icon">👥</div>
                    <div class="status-info">
                        <h4>Assigned Interns</h4>
                        <p class="status-text"><?= $stats['total_interns'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">⏳</div>
                    <div class="status-info">
                        <h4>Pending Approvals</h4>
                        <p class="status-text"><?= $stats['pending_approvals'] ?? 0 ?></p>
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
                    <div class="status-icon">📈</div>
                    <div class="status-info">
                        <h4>Active Today</h4>
                        <p class="status-text">
                            <?php 
                            $activeCount = 0;
                            if (!empty($todayLogs)) {
                                foreach ($todayLogs as $log) {
                                    if ($log['status'] !== 'clocked_out') {
                                        $activeCount++;
                                    }
                                }
                            }
                            echo $activeCount;
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Interns Status -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 30px;">
                <h3 style="margin-bottom: 16px;">Interns Status Today</h3>
                <?php if (!empty($interns)): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px;">
                        <?php foreach ($interns as $intern): ?>
                            <?php 
                            // Get today's status for this intern
                            $todayLog = null;
                            if (!empty($todayLogs)) {
                                foreach ($todayLogs as $log) {
                                    if ($log['intern_id'] == $intern['id']) {
                                        $todayLog = $log;
                                        break;
                                    }
                                }
                            }
                            $status = $todayLog ? $todayLog['status'] : 'not_started';
                            $hours = $todayLog && $todayLog['clock_out'] ? round($todayLog['total_hours'], 1) : 0;
                            ?>
                            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; border-left: 4px solid <?= 
                                $status === 'clocked_in' ? '#16A34A' : 
                                ($status === 'on_break' ? '#F59E0B' : 
                                ($status === 'clocked_out' ? '#6B7280' : '#9CA3AF')) ?>;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-weight: 600;"><?= htmlspecialchars($intern['full_name']) ?></div>
                                        <div style="font-size: 14px; color: #6b7280;">
                                            Status: <?= ucfirst(str_replace('_', ' ', $status ?? 'Not Started')) ?>
                                        </div>
                                    </div>
                                    <div style="font-size: 14px; font-weight: 500;">
                                        <?= $hours > 0 ? $hours . 'h' : '-' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #6b7280; text-align: center; padding: 20px 0;">
                        No interns assigned to you yet.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3>Recent Activity</h3>
                <div class="activity-timeline">
                    <?php if (!empty($todayLogs)): ?>
                        <?php 
                        // Sort by clock_in time and get latest 10
                        usort($todayLogs, function($a, $b) {
                            return strtotime($b['clock_in']) - strtotime($a['clock_in']);
                        });
                        $recentLogs = array_slice($todayLogs, 0, 10);
                        ?>
                        <?php foreach ($recentLogs as $log): ?>
                            <div class="activity-item">
                                <div class="activity-time"><?= date('H:i', strtotime($log['clock_in'])) ?></div>
                                <div class="activity-content">
                                    <span class="activity-type">Clock In</span>
                                    <span class="activity-description">
                                        <?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?> clocked in
                                        <?php if ($log['clock_out']): ?>
                                            and clocked out at <?= date('H:i', strtotime($log['clock_out'])) ?>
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
    </script>
</body>
</html>