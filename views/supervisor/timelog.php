<?php
// Ensure variables are defined
$interns = $interns ?? [];
$logs = $logs ?? [];
$date = $date ?? date('Y-m-d');
$internId = $internId ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Logs - InternTrack</title>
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
                <a href="../dashboard/supervisor-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="./interns.php" class="nav-item">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="./timelogs.php" class="nav-item active">
                    <span class="nav-icon">⏱️</span> Time Logs
                </a>
                <a href="./approvals.php" class="nav-item">
                    <span class="nav-icon">✅</span> Approvals
                </a>
                <a href="./goals.php" class="nav-item">
                    <span class="nav-icon">🎯</span> Goals
                </a>
                <a href="./chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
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
                    <h1>Time Logs</h1>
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

            <!-- Filters -->
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px;">
                <form method="GET" action="./timelogs.php" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: end;">
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">Date</label>
                        <input type="date" id="date" name="date" value="<?= $date ?>" class="form-control">
                    </div>
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">Intern</label>
                        <select id="intern_id" name="intern_id" class="form-control">
                            <option value="">All Interns</option>
                            <?php foreach ($interns as $intern): ?>
                                <option value="<?= $intern['id'] ?>" <?= ($internId == $intern['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($intern['full_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="./timelogs.php" class="btn btn-secondary">Reset</a>
                </form>
            </div>

            <!-- Time Logs Table -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow-x: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <h3>Time Logs</h3>
                    <div style="font-size: 14px; color: #6b7280;">
                        Showing <?= count($logs) ?> log(s) for <?= $date ?>
                    </div>
                </div>

                <?php if (!empty($logs)): ?>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f9fafb; text-align: left;">
                                <th style="padding: 12px 16px;">Intern</th>
                                <th style="padding: 12px 16px;">Clock In</th>
                                <th style="padding: 12px 16px;">Clock Out</th>
                                <th style="padding: 12px 16px;">Total Hours</th>
                                <th style="padding: 12px 16px;">Break</th>
                                <th style="padding: 12px 16px;">Status</th>
                                <th style="padding: 12px 16px;">Approved</th>
                                <th style="padding: 12px 16px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 12px 16px; font-weight: 500;">
                                        <?= htmlspecialchars($log['first_name'] ?? '') . ' ' . htmlspecialchars($log['last_name'] ?? '') ?>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?= $log['clock_in'] ? date('H:i', strtotime($log['clock_in'])) : '-' ?>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?= $log['clock_out'] ? date('H:i', strtotime($log['clock_out'])) : '-' ?>
                                    </td>
                                    <td style="padding: 12px 16px; font-weight: 600;">
                                        <?= $log['total_hours'] ? round($log['total_hours'], 2) . 'h' : '-' ?>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?= $log['break_duration'] ? round($log['break_duration'], 0) . 'm' : '-' ?>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <span class="badge" style="background: <?= 
                                            $log['status'] === 'clocked_in' ? '#16A34A' : 
                                            ($log['status'] === 'on_break' ? '#F59E0B' : 
                                            ($log['status'] === 'clocked_out' ? '#6B7280' : '#9CA3AF')) 
                                        ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                            <?= ucfirst(str_replace('_', ' ', $log['status'])) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?php if ($log['approved']): ?>
                                            <span class="badge" style="background: #16A34A; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">✅ Approved</span>
                                        <?php else: ?>
                                            <span class="badge" style="background: #F59E0B; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">⏳ Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <?php if (!$log['approved'] && $log['status'] === 'clocked_out'): ?>
                                            <button class="btn btn-success" style="padding: 4px 12px; font-size: 12px;" 
                                                    onclick="approveLog(<?= $log['id'] ?>)">Approve</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px 20px; color: #6b7280;">
                        <div style="font-size: 48px; margin-bottom: 16px;">📋</div>
                        <p>No time logs found for <?= $date ?></p>
                        <?php if ($internId): ?>
                            <p style="font-size: 14px;">Try selecting a different date or intern</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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

        function approveLog(logId) {
            if (confirm('Approve this time log?')) {
                fetch('../../api/timelog.php?action=approve', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ time_log_id: logId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to approve time log');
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