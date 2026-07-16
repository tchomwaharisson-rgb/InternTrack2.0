<?php
// Ensure variables are defined
$reportData = $reportData ?? [];
$type = $_GET['type'] ?? 'overview';
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-t');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - InternTrack</title>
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
                <a href="./admin/reports.php" class="nav-item active">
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

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                    <h1>Reports</h1>
                </div>
                <div class="header-right">
                    <span class="user-greeting">Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?></span>
                    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
                </div>
            </header>

            <!-- Report Filters -->
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 24px;">
                <form method="GET" action="./reports.php" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: end;">
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">Report Type</label>
                        <select name="type" class="form-control">
                            <option value="overview" <?= ($type === 'overview') ? 'selected' : '' ?>>Overview</option>
                            <option value="attendance" <?= ($type === 'attendance') ? 'selected' : '' ?>>Attendance</option>
                            <option value="leave" <?= ($type === 'leave') ? 'selected' : '' ?>>Leave</option>
                            <option value="performance" <?= ($type === 'performance') ? 'selected' : '' ?>>Performance</option>
                            <option value="intern-hours" <?= ($type === 'intern-hours') ? 'selected' : '' ?>>Intern Hours</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">Start Date</label>
                        <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control">
                    </div>
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">End Date</label>
                        <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control">
                    </div>
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 4px;">Export Format</label>
                        <select name="format" class="form-control">
                            <option value="html">HTML</option>
                            <option value="csv">CSV</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                    <button type="submit" name="export" value="1" class="btn btn-secondary">Export</button>
                </form>
            </div>

            <!-- Report Content -->
            <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow-x: auto;">
                <h3 style="margin-bottom: 16px;"><?= ucfirst($type) ?> Report</h3>
                <p style="color: #6b7280; margin-bottom: 16px;">
                    Period: <?= date('M d, Y', strtotime($startDate)) ?> - 
                    <?= date('M d, Y', strtotime($endDate)) ?>
                </p>

                <?php if (!empty($reportData)): ?>
                    <?php if ($type === 'overview' && isset($reportData['overview'])): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
                            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #DC2626;"><?= $reportData['overview']['total_users'] ?? 0 ?></div>
                                <div style="font-size: 14px; color: #6b7280;">Total Users</div>
                            </div>
                            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #16A34A;"><?= $reportData['overview']['total_interns'] ?? 0 ?></div>
                                <div style="font-size: 14px; color: #6b7280;">Interns</div>
                            </div>
                            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #F59E0B;"><?= $reportData['overview']['total_supervisors'] ?? 0 ?></div>
                                <div style="font-size: 14px; color: #6b7280;">Supervisors</div>
                            </div>
                            <div style="background: #f9fafb; padding: 16px; border-radius: 8px; text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #DC2626;"><?= round($reportData['overview']['total_hours'] ?? 0, 1) ?>h</div>
                                <div style="font-size: 14px; color: #6b7280;">Total Hours</div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Table Display -->
                    <?php 
                    $data = [];
                    if (isset($reportData[$type])) {
                        $data = $reportData[$type];
                    } elseif (isset($reportData['overview']) && $type === 'overview') {
                        $data = [$reportData['overview']];
                    }
                    ?>
                    
                    <?php if (!empty($data)): ?>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f9fafb; text-align: left;">
                                    <?php if (is_array($data) && count($data) > 0 && is_array($data[0])): ?>
                                        <?php foreach (array_keys($data[0]) as $header): ?>
                                            <th style="padding: 12px 16px;"><?= ucfirst(str_replace('_', ' ', $header)) ?></th>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (is_array($data) && count($data) > 0 && isset($data[0]) && is_array($data[0])): ?>
                                    <?php foreach ($data as $row): ?>
                                        <tr style="border-bottom: 1px solid #e5e7eb;">
                                            <?php foreach ($row as $value): ?>
                                                <td style="padding: 12px 16px;">
                                                    <?php 
                                                    if (is_numeric($value) && !is_int($value) && strpos($value, '.') !== false) {
                                                        echo number_format($value, 2);
                                                    } elseif (is_numeric($value)) {
                                                        echo $value;
                                                    } else {
                                                        echo htmlspecialchars($value);
                                                    }
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" style="padding: 24px; text-align: center; color: #6b7280;">No data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="color: #6b7280;">No data available for this report type</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p style="color: #6b7280;">No data available. Please generate a report.</p>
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