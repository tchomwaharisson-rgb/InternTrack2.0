<?php
// Ensure the variable is defined
$interns = $interns ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Interns - InternTrack</title>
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
                <a href="./interns.php" class="nav-item active">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="./timelogs.php" class="nav-item">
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
                    <h1>My Interns</h1>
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

            <?php if (!empty($interns)): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
                    <?php foreach ($interns as $intern): ?>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border: 1px solid #f3f4f6; transition: all 0.3s;">
                            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 12px;">
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #DC2626; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: white;">
                                    <?= strtoupper(substr($intern['full_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($intern['full_name']) ?></div>
                                    <div style="font-size: 14px; color: #6b7280;"><?= htmlspecialchars($intern['email']) ?></div>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 14px; margin-bottom: 12px;">
                                <div>
                                    <strong>Status:</strong> 
                                    <span class="badge" style="background: <?= 
                                        $intern['today_status'] === 'clocked_in' ? '#16A34A' : 
                                        ($intern['today_status'] === 'on_break' ? '#F59E0B' : 
                                        ($intern['today_status'] === 'clocked_out' ? '#6B7280' : '#9CA3AF')) 
                                    ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                        <?= ucfirst(str_replace('_', ' ', $intern['today_status'] ?? 'Not Started')) ?>
                                    </span>
                                </div>
                                <div><strong>Today:</strong> <?= $intern['today_hours'] ?>h</div>
                                <div><strong>School:</strong> <?= htmlspecialchars($intern['school_name'] ?? 'N/A') ?></div>
                                <div><strong>Field:</strong> <?= htmlspecialchars($intern['field_of_study'] ?? 'N/A') ?></div>
                            </div>
                            <div style="margin-top: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="./timelogs.php?intern_id=<?= $intern['id'] ?>" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px; flex: 1; text-align: center;">
                                    📊 View Logs
                                </a>
                                <a href="./chat.php?user_id=<?= $intern['user_id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px; flex: 1; text-align: center;">
                                    💬 Chat
                                </a>
                                <a href="./goals.php?intern_id=<?= $intern['id'] ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px; flex: 1; text-align: center; background: #F59E0B; border-color: #F59E0B;">
                                    🎯 Goals
                                </a>
                            </div>
                            <?php if (!empty($intern['rating']) && $intern['rating'] > 0): ?>
                                <div style="margin-top: 8px; font-size: 14px; color: #6b7280;">
                                    Rating: ⭐ <?= number_format($intern['rating'], 1) ?> / 5.0
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="background: white; padding: 60px 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); text-align: center;">
                    <div style="font-size: 64px; margin-bottom: 16px;">👥</div>
                    <h3 style="margin-bottom: 8px;">No Interns Assigned</h3>
                    <p style="color: #6b7280;">You don't have any interns assigned to you yet.</p>
                    <p style="color: #6b7280; font-size: 14px;">Contact the administrator to get interns assigned to you.</p>
                </div>
            <?php endif; ?>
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