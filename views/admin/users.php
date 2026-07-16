<?php
$users = $users ?? [];
$supervisors = $supervisors ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - InternTrack</title>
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
                <a href="../dashboard/admin-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="./admin/users.php" class="nav-item active">
                    <span class="nav-icon">👥</span> Users
                </a>
                <a href="./admin/reports.php" class="nav-item">
                    <span class="nav-icon">📈</span> Reports
                </a>
                <a href="./admin/settings.php" class="nav-item">
                    <span class="nav-icon">⚙️</span> Settings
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
                    <h1>User Management</h1>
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
            <div class="status-cards" style="margin-bottom: 30px;">
                <?php 
                $totalUsers = count($users);
                $pendingUsers = array_filter($users, function($u) { return $u['status'] === 'pending'; });
                $activeUsers = array_filter($users, function($u) { return $u['status'] === 'active'; });
                ?>
                <div class="status-card">
                    <div class="status-icon">👥</div>
                    <div class="status-info">
                        <h4>Total Users</h4>
                        <p class="status-text"><?= $totalUsers ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">⏳</div>
                    <div class="status-info">
                        <h4>Pending Approval</h4>
                        <p class="status-text"><?= count($pendingUsers) ?></p>
                    </div>
                </div>
                <div class="status-card">
                    <div class="status-icon">✅</div>
                    <div class="status-info">
                        <h4>Active Users</h4>
                        <p class="status-text"><?= count($activeUsers) ?></p>
                    </div>
                </div>
            </div>

            <!-- User Table -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow-x: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                    <h3>All Users</h3>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button class="btn btn-primary" onclick="document.getElementById('addUserModal').style.display='block'">
                            + Add User
                        </button>
                        <input type="text" id="searchUsers" placeholder="Search users..." style="padding: 8px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;">
                    </div>
                </div>
                
                <table class="data-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9fafb; text-align: left;">
                            <th style="padding: 12px 16px;">User</th>
                            <th style="padding: 12px 16px;">Email</th>
                            <th style="padding: 12px 16px;">Role</th>
                            <th style="padding: 12px 16px;">Status</th>
                            <th style="padding: 12px 16px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 12px 16px;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #DC2626; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px;">
                                                <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div style="font-weight: 600;"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
                                                <div style="font-size: 12px; color: #6b7280;">Joined: <?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 16px;"><?= htmlspecialchars($user['email']) ?></td>
                                    <td style="padding: 12px 16px;">
                                        <span class="badge" style="background: <?= $user['role'] === 'admin' ? '#DC2626' : ($user['role'] === 'supervisor' ? '#16A34A' : '#F59E0B'); ?>; color: white;">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <span class="badge" style="background: <?= $user['status'] === 'active' ? '#16A34A' : ($user['status'] === 'pending' ? '#F59E0B' : '#6B7280'); ?>; color: white;">
                                            <?= ucfirst($user['status']) ?>
                                        </span>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            <?php if ($user['status'] === 'pending'): ?>
                                                <button class="btn btn-success" style="padding: 6px 12px; font-size: 12px;" 
                                                        onclick="approveUser(<?= $user['id'] ?>)">Approve</button>
                                                <button class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" 
                                                        onclick="rejectUser(<?= $user['id'] ?>)">Reject</button>
                                            <?php endif; ?>
                                            <button class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;" 
                                                    onclick="editUser(<?= $user['id'] ?>)">Edit</button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <button class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;" 
                                                        onclick="deleteUser(<?= $user['id'] ?>)">Delete</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="padding: 24px; text-align: center; color: #6b7280;">No users found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
        }

        function approveUser(userId) {
            if (confirm('Are you sure you want to approve this user?')) {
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
            if (confirm('Are you sure you want to reject this user?')) {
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

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                fetch('../../api/admin.php?action=delete-user', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: userId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Failed to delete user');
                    }
                })
                .catch(error => {
                    alert('An error occurred: ' + error.message);
                });
            }
        }

        function editUser(userId) {
            // Implement edit user modal or redirect
            alert('Edit user functionality will be implemented. User ID: ' + userId);
        }

        // Search functionality
        document.getElementById('searchUsers')?.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('.data-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchText) ? '' : 'none';
            });
        });
    </script>
</body>
</html>