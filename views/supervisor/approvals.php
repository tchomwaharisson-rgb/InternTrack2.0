<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approvals - InternTrack</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h2>InternTrack</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="/dashboard/supervisor-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="/supervisor/interns.php" class="nav-item">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="/supervisor/timelogs.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Logs
                </a>
                <a href="/supervisor/approvals.php" class="nav-item active">
                    <span class="nav-icon">✅</span> Approvals
                </a>
                <a href="/supervisor/chat.php" class="nav-item">
                    <span class="nav-icon">💬</span> Chat
                </a>
                <a href="/api/auth.php?action=logout" class="nav-item logout">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                    <h1>Leave Approvals</h1>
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

            <!-- Pending Requests -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px;">
                <h3 style="margin-bottom: 16px;">Pending Requests</h3>
                <?php if ($pendingRequests): ?>
                    <?php foreach ($pendingRequests as $request): ?>
                        <div style="padding: 16px; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap;">
                                <div>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($request['intern_name']) ?></div>
                                    <div style="font-size: 14px; color: #6b7280;">
                                        <?= date('M d', strtotime($request['start_date'])) ?> - 
                                        <?= date('M d, Y', strtotime($request['end_date'])) ?>
                                        (<?= ucfirst($request['type']) ?>)
                                    </div>
                                    <?php if ($request['reason']): ?>
                                        <div style="font-size: 14px; color: #6b7280; margin-top: 4px;">
                                            Reason: <?= htmlspecialchars($request['reason']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" action="/supervisor/approvals.php" style="display: flex; gap: 8px; margin-top: 8px;">
                                    <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                    <textarea name="comments" placeholder="Comments..." style="padding: 8px; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 14px; min-width: 150px;"></textarea>
                                    <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 8px 16px; font-size: 14px;">Approve</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 8px 16px; font-size: 14px;">Reject</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #6b7280;">No pending requests</p>
                <?php endif; ?>
            </div>

            <!-- All Requests -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 16px;">All Requests</h3>
                <?php if ($allRequests): ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f9fafb; text-align: left;">
                                    <th style="padding: 12px 16px;">Intern</th>
                                    <th style="padding: 12px 16px;">Dates</th>
                                    <th style="padding: 12px 16px;">Type</th>
                                    <th style="padding: 12px 16px;">Status</th>
                                    <th style="padding: 12px 16px;">Comments</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allRequests as $request): ?>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td style="padding: 12px 16px; font-weight: 500;"><?= htmlspecialchars($request['intern_name']) ?></td>
                                        <td style="padding: 12px 16px;">
                                            <?= date('M d', strtotime($request['start_date'])) ?> - 
                                            <?= date('M d, Y', strtotime($request['end_date'])) ?>
                                        </td>
                                        <td style="padding: 12px 16px;"><?= ucfirst($request['type']) ?></td>
                                        <td style="padding: 12px 16px;">
                                            <span class="badge badge-<?= $request['status'] ?>">
                                                <?= ucfirst($request['status']) ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px 16px;"><?= htmlspecialchars($request['comments'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #6b7280;">No requests found</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
        function toggleTheme() { document.body.classList.toggle('dark-mode'); }
    </script>
</body>
</html>