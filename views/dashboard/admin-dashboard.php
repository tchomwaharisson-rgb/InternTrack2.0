<?php
// Ensure all variables are defined with default values
$stats = $stats ?? [];
$pendingUsers = $pendingUsers ?? [];
$recentActivities = $recentActivities ?? [];
$notifications = $notifications ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - InternTrack</title>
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
                <a href="./dashboard/admin-dashboard.php" class="nav-item active">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="../admin/users.php" class="nav-item">
                    <span class="nav-icon">👥</span> Users
                </a>
                <a href="../admin/reports.php" class="nav-item">
                    <span class="nav-icon">📈</span> Reports
                </a>
                <a href="../admin/settings.php" class="nav-item">
                    <span class="nav-icon">⚙️</span> Settings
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
                    <h1>Admin Dashboard</h1>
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
                        <h4>Total Users</h4>
                        <p class="status-text"><?= $stats['total_users'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">🎓</div>
                    <div class="status-info">
                        <h4>Interns</h4>
                        <p class="status-text"><?= $stats['total_interns'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">👨‍🏫</div>
                    <div class="status-info">
                        <h4>Supervisors</h4>
                        <p class="status-text"><?= $stats['total_supervisors'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">⏳</div>
                    <div class="status-info">
                        <h4>Pending Registrations</h4>
                        <p class="status-text"><?= $stats['pending_registrations'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">⏱️</div>
                    <div class="status-info">
                        <h4>Today's Logs</h4>
                        <p class="status-text"><?= $stats['today_logs'] ?? 0 ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">🏖️</div>
                    <div class="status-info">
                        <h4>Pending Leave</h4>
                        <p class="status-text"><?= $stats['pending_leave'] ?? 0 ?></p>
                    </div>
                </div>
            </div>

            <!-- Pending Registrations -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 30px;">
                <h3 style="margin-bottom: 16px;">Pending Registrations</h3>
                <?php if (!empty($pendingUsers)): ?>
                    <div style="display: grid; gap: 12px;">
                        <?php foreach ($pendingUsers as $user): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f9fafb; border-radius: 8px; flex-wrap: wrap; gap: 12px;">
                                <div>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
                                    <div style="font-size: 14px; color: #6b7280;"><?= htmlspecialchars($user['email']) ?> - <?= ucfirst($user['role']) ?></div>
                                    <?php if (!empty($user['additional_info'])): ?>
                                        <div style="font-size: 12px; color: #6b7280;"><?= htmlspecialchars($user['additional_info']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <button class="btn btn-success" style="padding: 6px 12px; font-size: 12px;" onclick="approveUser(<?= $user['id'] ?>)">Approve</button>
                                    <button class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" onclick="rejectUser(<?= $user['id'] ?>)">Reject</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #6b7280; text-align: center;">✅ No pending registrations</p>
                <?php endif; ?>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3>Recent Activity</h3>
                <div class="activity-timeline">
                    <?php if (!empty($recentActivities)): ?>
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-time"><?= date('H:i', strtotime($activity['created_at'])) ?></div>
                                <div class="activity-content">
                                    <span class="activity-type"><?= ucfirst($activity['action']) ?></span>
                                    <span class="activity-description">
                                        <?= htmlspecialchars($activity['user_name'] ?? 'Unknown User') ?> - 
                                        <?= htmlspecialchars($activity['entity'] ?? '') ?>
                                        <?php if (!empty($activity['details'])): ?>
                                            <span style="font-size: 12px; color: #6b7280;">(<?= htmlspecialchars($activity['details']) ?>)</span>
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

        function approveUser(userId) {
            if (confirm('Approve this user?')) {
                fetch('../../api/admin.php?action=approve-user', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to approve user');
                    }
                })
                .catch(error => {
                    alert('An error occurred: ' + error.message);
                });
            }
        }

        function rejectUser(userId) {
            if (confirm('Reject this user?')) {
                fetch('../../api/admin.php?action=reject-user', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to reject user');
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