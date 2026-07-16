<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - InternTrack</title>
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
                <a href="../dashboard/admin-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="./admin/users.php" class="nav-item">
                    <span class="nav-icon">👥</span> Users
                </a>
                <a href="./admin/reports.php" class="nav-item">
                    <span class="nav-icon">📈</span> Reports
                </a>
                <a href="./admin/settings.php" class="nav-item active">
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
                    <h1>System Settings</h1>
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

            <form method="POST" action="./settings.php">
                <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3 style="margin-bottom: 16px;">General Settings</h3>
                    
                    <div class="form-group">
                        <label for="max_break_duration">Maximum Break Duration (minutes)</label>
                        <input type="number" id="max_break_duration" name="settings[max_break_duration]" 
                               value="<?= htmlspecialchars($settings['max_break_duration'] ?? 120) ?>" 
                               class="form-control" min="0" max="240">
                        <small style="color: #6b7280;">Maximum allowed break duration in minutes</small>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="work_hours_start">Work Hours Start</label>
                            <input type="time" id="work_hours_start" name="settings[work_hours_start]" 
                                   value="<?= htmlspecialchars($settings['work_hours_start'] ?? '08:00') ?>" 
                                   class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="work_hours_end">Work Hours End</label>
                            <input type="time" id="work_hours_end" name="settings[work_hours_end]" 
                                   value="<?= htmlspecialchars($settings['work_hours_end'] ?? '17:00') ?>" 
                                   class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="auto_clock_out_reminder">Auto Clock-Out Reminder (minutes before)</label>
                        <input type="number" id="auto_clock_out_reminder" name="settings[auto_clock_out_reminder]" 
                               value="<?= htmlspecialchars($settings['auto_clock_out_reminder'] ?? 30) ?>" 
                               class="form-control" min="0" max="120">
                        <small style="color: #6b7280;">Remind interns to clock out before end of work hours</small>
                    </div>

                    <div class="form-group">
                        <label for="max_clock_in_late">Maximum Clock-In Late (minutes)</label>
                        <input type="number" id="max_clock_in_late" name="settings[max_clock_in_late]" 
                               value="<?= htmlspecialchars($settings['max_clock_in_late'] ?? 60) ?>" 
                               class="form-control" min="0" max="180">
                        <small style="color: #6b7280;">Maximum minutes allowed to clock in late</small>
                    </div>

                    <hr style="margin: 24px 0;">

                    <h3 style="margin-bottom: 16px;">Email Settings</h3>

                    <div class="form-group">
                        <label for="smtp_host">SMTP Host</label>
                        <input type="text" id="smtp_host" name="settings[smtp_host]" 
                               value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>" 
                               class="form-control" placeholder="smtp.gmail.com">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="smtp_port">SMTP Port</label>
                            <input type="number" id="smtp_port" name="settings[smtp_port]" 
                                   value="<?= htmlspecialchars($settings['smtp_port'] ?? 587) ?>" 
                                   class="form-control" placeholder="587">
                        </div>
                        <div class="form-group">
                            <label for="smtp_encryption">Encryption</label>
                            <select id="smtp_encryption" name="settings[smtp_encryption]" class="form-control">
                                <option value="tls" <?= ($settings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                <option value="none" <?= ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="smtp_username">SMTP Username</label>
                        <input type="text" id="smtp_username" name="settings[smtp_username]" 
                               value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>" 
                               class="form-control" placeholder="your-email@gmail.com">
                    </div>

                    <div class="form-group">
                        <label for="smtp_password">SMTP Password</label>
                        <input type="password" id="smtp_password" name="settings[smtp_password]" 
                               value="<?= htmlspecialchars($settings['smtp_password'] ?? '') ?>" 
                               class="form-control" placeholder="••••••••">
                        <small style="color: #6b7280;">Leave blank to keep current password</small>
                    </div>

                    <hr style="margin: 24px 0;">

                    <h3 style="margin-bottom: 16px;">System Maintenance</h3>

                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <button type="button" class="btn btn-secondary" onclick="backupDatabase()">
                            📥 Backup Database
                        </button>
                        <button type="button" class="btn btn-warning" onclick="clearCache()">
                            🗑️ Clear Cache
                        </button>
                        <button type="button" class="btn btn-danger" onclick="resetSystem()">
                            ⚠️ Reset System
                        </button>
                    </div>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">Save Settings</button>
                </div>
            </form>
        </main>
    </div>

    <script>
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
        function toggleTheme() { document.body.classList.toggle('dark-mode'); }

        function backupDatabase() {
            if (confirm('Create a backup of the database?')) {
                window.location.href = '../../api/admin.php?action=backup';
            }
        }

        function clearCache() {
            if (confirm('Clear system cache?')) {
                fetch('/api/admin.php?action=clear-cache', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) alert('Cache cleared successfully!');
                    else alert('Failed to clear cache.');
                });
            }
        }

        function resetSystem() {
            if (confirm('WARNING: This will reset all system settings to default. Continue?')) {
                if (confirm('Are you absolutely sure?')) {
                    fetch('../../api/admin.php?action=reset-system', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('System reset successfully!');
                            location.reload();
                        } else {
                            alert('Failed to reset system.');
                        }
                    });
                }
            }
        }
    </script>
</body>
</html>