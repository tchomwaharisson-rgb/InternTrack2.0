<?php
// Ensure the variable is defined
$leaveRequests = $leaveRequests ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Requests - InternTrack</title>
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
                <a href="./timelog.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Tracking
                </a>
                <a href="./chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
                </a>
                <a href="./leave.php" class="nav-item active">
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
                    <h1>Leave Requests</h1>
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

            <div style="max-width: 900px; margin: 0 auto;">
                <!-- New Leave Request Form -->
                <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px;">
                    <h3 style="margin-bottom: 16px;">Request Leave</h3>
                    <form method="POST" action="./leave.php">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" id="start_date" name="start_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" id="end_date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="type">Leave Type</label>
                            <select id="type" name="type" class="form-control" required>
                                <option value="vacation">Vacation</option>
                                <option value="sick">Sick Leave</option>
                                <option value="personal">Personal</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reason">Reason</label>
                            <textarea id="reason" name="reason" class="form-control" rows="3" placeholder="Briefly explain the reason for leave..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </form>
                </div>

                <!-- Leave Requests List -->
                <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3 style="margin-bottom: 16px;">My Leave Requests</h3>
                    <?php if (!empty($leaveRequests)): ?>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background: #f9fafb; text-align: left;">
                                        <th style="padding: 12px 16px;">Dates</th>
                                        <th style="padding: 12px 16px;">Type</th>
                                        <th style="padding: 12px 16px;">Status</th>
                                        <th style="padding: 12px 16px;">Reason</th>
                                        <th style="padding: 12px 16px;">Comments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($leaveRequests as $request): ?>
                                        <tr style="border-bottom: 1px solid #e5e7eb;">
                                            <td style="padding: 12px 16px;">
                                                <?= date('M d', strtotime($request['start_date'])) ?> - 
                                                <?= date('M d, Y', strtotime($request['end_date'])) ?>
                                            </td>
                                            <td style="padding: 12px 16px;"><?= ucfirst($request['type']) ?></td>
                                            <td style="padding: 12px 16px;">
                                                <span class="badge" style="background: <?= 
                                                    $request['status'] === 'approved' ? '#16A34A' : 
                                                    ($request['status'] === 'pending' ? '#F59E0B' : '#DC2626') 
                                                ?>; color: white;">
                                                    <?= ucfirst($request['status']) ?>
                                                </span>
                                            </td>
                                            <td style="padding: 12px 16px;"><?= htmlspecialchars($request['reason'] ?? '-') ?></td>
                                            <td style="padding: 12px 16px;"><?= htmlspecialchars($request['comments'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 20px 0;">
                            No leave requests found
                        </p>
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