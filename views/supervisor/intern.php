<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Interns - InternTrack</title>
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
                <a href="/supervisor/interns.php" class="nav-item active">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="/supervisor/timelogs.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Logs
                </a>
                <a href="/supervisor/approvals.php" class="nav-item">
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
                    <h1>My Interns</h1>
                </div>
                <div class="header-right">
                    <span class="user-greeting">Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?></span>
                    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
                </div>
            </header>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                <?php foreach ($interns as $intern): ?>
                    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; background: #e5e7eb; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #4b5563;">
                                <?= strtoupper(substr($intern['full_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-weight: 600;"><?= htmlspecialchars($intern['full_name']) ?></div>
                                <div style="font-size: 14px; color: #6b7280;"><?= htmlspecialchars($intern['email']) ?></div>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 14px;">
                            <div><strong>Status:</strong> 
                                <span class="badge badge-<?= $intern['today_status'] === 'clocked_in' ? 'success' : ($intern['today_status'] === 'on_break' ? 'warning' : 'secondary') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $intern['today_status'] ?? 'Not Started')) ?>
                                </span>
                            </div>
                            <div><strong>Today:</strong> <?= $intern['today_hours'] ?>h</div>
                            <div><strong>School:</strong> <?= htmlspecialchars($intern['school_name'] ?? 'N/A') ?></div>
                            <div><strong>Field:</strong> <?= htmlspecialchars($intern['field_of_study'] ?? 'N/A') ?></div>
                        </div>
                        <div style="margin-top: 12px; display: flex; gap: 8px;">
                            <a href="/supervisor/timelogs.php?intern_id=<?= $intern['id'] ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">View Logs</a>
                            <a href="/supervisor/chat.php?user_id=<?= $intern['user_id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Chat</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
        function toggleTheme() { document.body.classList.toggle('dark-mode'); }
    </script>
</body>
</html>