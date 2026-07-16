<?php
// Ensure variables are defined
$userData = $userData ?? null;
$internData = $internData ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - InternTrack</title>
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
                <a href="./profile.php" class="nav-item active">
                    <span class="nav-icon">👤</span> Profile
                </a>
                <a href="./timelog.php" class="nav-item">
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
                    <h1>My Profile</h1>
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

            <div style="max-width: 800px; margin: 0 auto;">
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <form method="POST" action="./profile.php" enctype="multipart/form-data">
                        <div style="display: flex; align-items: center; gap: 24px; margin-bottom: 30px;">
                            <div style="width: 100px; height: 100px; border-radius: 50%; background: #DC2626; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: 700; color: white;">
                                <?= strtoupper(substr($_SESSION['first_name'], 0, 1) . substr($_SESSION['last_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <h2 style="margin-bottom: 4px;"><?= htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) ?></h2>
                                <p style="color: #6b7280;"><?= htmlspecialchars($_SESSION['email']) ?></p>
                                <p style="color: #6b7280;">Role: <?= ucfirst($_SESSION['role']) ?></p>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($userData['first_name'] ?? '') ?>" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($userData['last_name'] ?? '') ?>" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($internData['phone'] ?? '') ?>" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3"><?= htmlspecialchars($internData['address'] ?? '') ?></textarea>
                        </div>

                        <hr style="margin: 24px 0;">

                        <h3 style="margin-bottom: 16px;">Academic Information</h3>

                        <div class="form-group">
                            <label for="school_name">School/University</label>
                            <input type="text" id="school_name" name="school_name" value="<?= htmlspecialchars($internData['school_name'] ?? '') ?>" class="form-control">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="school_year">School Year</label>
                                <input type="text" id="school_year" name="school_year" value="<?= htmlspecialchars($internData['school_year'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="field_of_study">Field of Study</label>
                                <input type="text" id="field_of_study" name="field_of_study" value="<?= htmlspecialchars($internData['field_of_study'] ?? '') ?>" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
                    </form>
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