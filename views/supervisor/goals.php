<?php
// Data is passed from SupervisorController
$interns = $interns ?? [];
$goals = $goals ?? [];
$selectedInternId = $selectedInternId ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goal Management - InternTrack</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/dark-mode.css">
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
        .intern-selector {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }
        .intern-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .intern-tab {
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid #e5e7eb;
            background: white;
            transition: all 0.3s;
            font-weight: 500;
        }
        .intern-tab:hover {
            border-color: #DC2626;
        }
        .intern-tab.active {
            border-color: #DC2626;
            background: #FEF2F2;
            color: #DC2626;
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
                <a href="/dashboard/supervisor-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="/supervisor/interns.php" class="nav-item">
                    <span class="nav-icon">👥</span> My Interns
                </a>
                <a href="/supervisor/timelogs.php" class="nav-item">
                    <span class="nav-icon">⏱️</span> Time Logs
                </a>
                <a href="/supervisor/approvals.php" class="nav-item">
                    <span class="nav-icon">✅</span> Approvals
                </a>
                <a href="/supervisor/goals.php" class="nav-item active">
                    <span class="nav-icon">🎯</span> Goals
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
                    <h1>Goal Management</h1>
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

            <!-- Intern Selector -->
            <div class="intern-selector">
                <h4 style="margin-bottom: 12px;">Select Intern</h4>
                <div class="intern-tabs">
                    <?php foreach ($interns as $intern): ?>
                        <a href="/supervisor/goals.php?intern_id=<?= $intern['id'] ?>" 
                           class="intern-tab <?= ($selectedInternId == $intern['id']) ? 'active' : '' ?>">
                            <?= htmlspecialchars($intern['full_name']) ?>
                        </a>
                    <?php endforeach; ?>
                    <?php if (empty($interns)): ?>
                        <p style="color: #6b7280;">No interns assigned to you yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($selectedInternId && !empty($goals)): ?>
                <!-- Goal Statistics -->
                <?php 
                $total = count($goals);
                $completed = array_filter($goals, function($g) { return $g['status'] === 'completed'; });
                $inProgress = array_filter($goals, function($g) { return $g['status'] === 'in_progress'; });
                $pending = array_filter($goals, function($g) { return $g['status'] === 'pending'; });
                ?>
                <div class="goal-stats">
                    <div class="stat-box">
                        <div class="number"><?= $total ?></div>
                        <div class="label">Total Goals</div>
                    </div>
                    <div class="stat-box">
                        <div class="number completed"><?= count($completed) ?></div>
                        <div class="label">Completed</div>
                    </div>
                    <div class="stat-box">
                        <div class="number in-progress"><?= count($inProgress) ?></div>
                        <div class="label">In Progress</div>
                    </div>
                    <div class="stat-box">
                        <div class="number"><?= count($pending) ?></div>
                        <div class="label">Pending</div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Goals List -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                    <h3>
                        <?php if ($selectedInternId): ?>
                            Goals for <?= htmlspecialchars($interns[array_search($selectedInternId, array_column($interns, 'id'))]['full_name'] ?? 'Intern') ?>
                        <?php else: ?>
                            Select an intern to view their goals
                        <?php endif; ?>
                    </h3>
                    <?php if ($selectedInternId): ?>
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
                    <?php endif; ?>
                </div>

                <?php if ($selectedInternId && !empty($goals)): ?>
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
                                            <span style="margin-left: 16px;">👤 <?= htmlspecialchars($goal['intern_name'] ?? '') ?></span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill <?= $goal['status'] == 'completed' ? 'completed' : '' ?>" style="width: <?= $goal['progress'] ?? 0 ?>%;"></div>
                                        </div>
                                        <div style="font-size: 14px; color: #6b7280; margin-top: 4px;">
                                            Progress: <?= $goal['progress'] ?? 0 ?>%
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <?php if ($goal['status'] != 'completed' && $goal['status'] != 'cancelled'): ?>
                                            <button class="btn btn-secondary" style="padding: 4px 12px; font-size: 12px;" onclick="updateStatus(<?= $goal['id'] ?>, 'in_progress')">Mark In Progress</button>
                                            <button class="btn btn-success" style="padding: 4px 12px; font-size: 12px;" onclick="updateStatus(<?= $goal['id'] ?>, 'completed')">Complete</button>
                                        <?php endif; ?>
                                        <?php if ($goal['status'] != 'cancelled'): ?>
                                            <button class="btn btn-danger" style="padding: 4px 12px; font-size: 12px;" onclick="updateStatus(<?= $goal['id'] ?>, 'cancelled')">Cancel</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif ($selectedInternId): ?>
                    <p style="color: #6b7280; text-align: center; padding: 40px 0;">
                        No goals set for this intern yet.
                    </p>
                <?php else: ?>
                    <p style="color: #6b7280; text-align: center; padding: 40px 0;">
                        Please select an intern from the tabs above to manage their goals.
                    </p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Goal Modal -->
    <div id="addGoalModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; display: none; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 12px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
            <h3 style="margin-bottom: 16px;">Create New Goal</h3>
            <form action="/supervisor/goals.php?action=create" method="POST">
                <input type="hidden" name="intern_id" value="<?= $selectedInternId ?>">
                <div class="form-group">
                    <label for="title">Goal Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required placeholder="Enter goal title">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3" placeholder="Describe the goal"></textarea>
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
                    <button type="submit" class="btn btn-primary">Create Goal</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addGoalModal').style.display='none'">Cancel</button>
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

        function updateStatus(goalId, status) {
            if (confirm('Are you sure you want to mark this goal as ' + status.replace('_', ' ') + '?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/supervisor/goals.php?action=update-status';
                
                const goalInput = document.createElement('input');
                goalInput.type = 'hidden';
                goalInput.name = 'goal_id';
                goalInput.value = goalId;
                form.appendChild(goalInput);
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = status;
                form.appendChild(statusInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('addGoalModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>