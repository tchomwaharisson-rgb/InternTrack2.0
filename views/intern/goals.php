<?php
// Data is passed from InternController
$goals = $goals ?? [];
$goalStats = $goalStats ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Goals - InternTrack</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .goal-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            border-left: 4px solid #DC2626;
            transition: all 0.3s;
            margin-bottom: 16px;
        }
        .goal-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .goal-card.completed {
            border-left-color: #16A34A;
        }
        .goal-card.in-progress {
            border-left-color: #F59E0B;
        }
        .goal-card.pending {
            border-left-color: #6B7280;
        }
        .goal-card.cancelled {
            border-left-color: #DC2626;
            opacity: 0.6;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
        }
        .progress-bar .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #DC2626, #991B1B);
            border-radius: 4px;
            transition: width 0.5s ease;
        }
        .progress-bar .progress-fill.completed {
            background: linear-gradient(90deg, #16A34A, #15803D);
        }
        .goal-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-box {
            background: white;
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .stat-box .number {
            font-size: 28px;
            font-weight: 700;
            color: #DC2626;
        }
        .stat-box .label {
            font-size: 14px;
            color: #6b7280;
        }
        .stat-box .number.completed {
            color: #16A34A;
        }
        .stat-box .number.in-progress {
            color: #F59E0B;
        }
    </style>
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
                <a href="./leave.php" class="nav-item">
                    <span class="nav-icon">🏖️</span> Leave Requests
                </a>
                <a href="./goals.php" class="nav-item active">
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
                    <h1>My Goals</h1>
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

            <!-- Goal Statistics -->
            <?php if ($goalStats): ?>
                <div class="goal-stats">
                    <div class="stat-box">
                        <div class="number"><?= $goalStats['total'] ?? 0 ?></div>
                        <div class="label">Total Goals</div>
                    </div>
                    <div class="stat-box">
                        <div class="number completed"><?= $goalStats['completed'] ?? 0 ?></div>
                        <div class="label">Completed</div>
                    </div>
                    <div class="stat-box">
                        <div class="number in-progress"><?= $goalStats['in_progress'] ?? 0 ?></div>
                        <div class="label">In Progress</div>
                    </div>
                    <div class="stat-box">
                        <div class="number"><?= $goalStats['pending'] ?? 0 ?></div>
                        <div class="label">Pending</div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Goals List -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                    <h3>My Goals</h3>
                    <div style="display: flex; gap: 8px;">
                        <select id="filterStatus" class="form-control" style="width: auto; padding: 8px 12px;" onchange="filterGoals()">
                            <option value="all">All Goals</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn btn-primary" onclick="document.getElementById('addGoalModal').style.display='block'">
                            + Add Goal
                        </button>
                    </div>
                </div>

                <?php if (!empty($goals)): ?>
                    <div id="goalsContainer">
                        <?php foreach ($goals as $goal): ?>
                            <div class="goal-card <?= $goal['status'] == 'completed' ? 'completed' : ($goal['status'] == 'in_progress' ? 'in-progress' : ($goal['status'] == 'pending' ? 'pending' : 'cancelled')) ?>" data-status="<?= $goal['status'] ?>">
                                <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 12px;">
                                    <div style="flex: 1;">
                                        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                            <h4 style="margin: 0;"><?= htmlspecialchars($goal['title']) ?></h4>
                                            <span class="badge" style="background: <?= $goal['status'] == 'completed' ? '#16A34A' : ($goal['status'] == 'in_progress' ? '#F59E0B' : ($goal['status'] == 'pending' ? '#6B7280' : '#DC2626')); ?>; color: white;">
                                                <?= ucfirst(str_replace('_', ' ', $goal['status'])) ?>
                                            </span>
                                            <span class="badge" style="background: <?= $goal['priority'] == 'high' ? '#DC2626' : ($goal['priority'] == 'medium' ? '#F59E0B' : '#16A34A'); ?>; color: white;">
                                                <?= ucfirst($goal['priority']) ?> Priority
                                            </span>
                                        </div>
                                        <?php if (!empty($goal['description'])): ?>
                                            <p style="margin-top: 8px; color: #6b7280;"><?= htmlspecialchars($goal['description']) ?></p>
                                        <?php endif; ?>
                                        <div style="font-size: 14px; color: #6b7280; margin-top: 8px;">
                                            <span>📅 <?= date('M d, Y', strtotime($goal['start_date'])) ?> - <?= date('M d, Y', strtotime($goal['end_date'])) ?></span>
                                            <span style="margin-left: 16px;">👤 Supervisor: <?= htmlspecialchars($goal['supervisor_name'] ?? 'N/A') ?></span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill <?= $goal['status'] == 'completed' ? 'completed' : '' ?>" style="width: <?= $goal['progress'] ?? 0 ?>%;"></div>
                                        </div>
                                        <div style="font-size: 14px; color: #6b7280; margin-top: 4px;">
                                            Progress: <?= $goal['progress'] ?? 0 ?>%
                                        </div>
                                    </div>
                                    <?php if ($goal['status'] != 'completed' && $goal['status'] != 'cancelled'): ?>
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            <button class="btn btn-secondary" style="padding: 4px 12px; font-size: 12px;" onclick="updateProgress(<?= $goal['id'] ?>)">
                                                Update Progress
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #6b7280; text-align: center; padding: 40px 0;">
                        No goals assigned yet. Your supervisor will set goals for you.
                    </p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Goal Modal -->
    <div id="addGoalModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; display: none; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 12px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <h3 style="margin-bottom: 16px;">Request New Goal</h3>
            <form action="./goals.php?action=request" method="POST">
                <div class="form-group">
                    <label for="title">Goal Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required placeholder="Enter goal title">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe your goal"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="end_date">End Date *</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" class="form-control">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 16px;">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addGoalModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Update Progress Modal -->
    <div id="updateProgressModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; display: none; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 12px; max-width: 400px; width: 90%;">
            <h3 style="margin-bottom: 16px;">Update Progress</h3>
            <form action="./goals.php?action=update-progress" method="POST">
                <input type="hidden" id="updateGoalId" name="goal_id">
                <div class="form-group">
                    <label for="progress">Progress (%)</label>
                    <input type="number" id="progress" name="progress" class="form-control" min="0" max="100" required placeholder="Enter progress percentage">
                </div>
                <div style="display: flex; gap: 12px; margin-top: 16px;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('updateProgressModal').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function toggleTheme() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
        }

        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }

        function filterGoals() {
            const status = document.getElementById('filterStatus').value;
            const goals = document.querySelectorAll('.goal-card');
            
            goals.forEach(goal => {
                if (status === 'all' || goal.dataset.status === status) {
                    goal.style.display = 'block';
                } else {
                    goal.style.display = 'none';
                }
            });
        }

        function updateProgress(goalId) {
            document.getElementById('updateGoalId').value = goalId;
            document.getElementById('updateProgressModal').style.display = 'flex';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addGoalModal');
            const updateModal = document.getElementById('updateProgressModal');
            if (event.target == addModal) {
                addModal.style.display = 'none';
            }
            if (event.target == updateModal) {
                updateModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>