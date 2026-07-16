<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - InternTrack</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/dark-mode.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .chat-container {
            display: flex;
            height: calc(100vh - 180px);
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .chat-sidebar {
            width: 300px;
            border-right: 1px solid #e5e7eb;
            overflow-y: auto;
        }
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }
        .chat-input {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }
        .message {
            margin-bottom: 16px;
            max-width: 70%;
        }
        .message-own {
            margin-left: auto;
        }
        .message-content {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f3f4f6;
        }
        .message-own .message-content {
            background: #4F46E5;
            color: white;
        }
        .message-time {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
            display: block;
        }
        .message-own .message-time {
            color: rgba(255,255,255,0.7);
        }
        .chat-user {
            padding: 12px 16px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }
        .chat-user:hover {
            background: #f9fafb;
        }
        .chat-user.active {
            background: #eef2ff;
            border-left: 3px solid #4F46E5;
        }
        .chat-user-unread {
            background: #fef2f2;
        }
        .message-status {
            font-size: 12px;
            margin-left: 8px;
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
                <a href="../dashboard/supervisor-dashboard.php" class="nav-item">
                    <span class="nav-icon">📊</span> Dashboard
                </a>
                <a href="./interns.php" class="nav-item">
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
                <a href="./chat.php" class="nav-item active">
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
                    <h1>Chat</h1>
                </div>
                <div class="header-right">
                    <span class="user-greeting">Welcome, <?= htmlspecialchars($_SESSION['first_name']) ?></span>
                    <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
                </div>
            </header>

            <div id="chat-data" 
                 data-user-id="<?= $_SESSION['user_id'] ?>" 
                 data-other-user-id="<?= $otherUserId ?? '' ?>">
            </div>

            <div class="chat-container">
                <div class="chat-sidebar" id="chat-sidebar">
                    <div style="padding: 16px; font-weight: 600; border-bottom: 1px solid #e5e7eb;">
                        Conversations
                    </div>
                    <div id="conversations-list">
                        <p style="padding: 16px; color: #6b7280;">Loading...</p>
                    </div>
                </div>
                <div class="chat-main">
                    <div id="chat-header" style="padding: 16px; border-bottom: 1px solid #e5e7eb; font-weight: 600;">
                        Select a conversation to start chatting
                    </div>
                    <div class="chat-messages" id="chat-messages">
                        <p style="color: #6b7280; text-align: center; margin-top: 40px;">
                            Select a conversation from the sidebar
                        </p>
                    </div>
                    <div class="chat-input" id="chat-input" style="display: none;">
                        <form id="message-form" style="display: flex; gap: 12px;">
                            <textarea id="message-input" placeholder="Type a message..." 
                                      style="flex: 1; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; resize: none; font-family: inherit; font-size: 14px;"></textarea>
                            <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/chat.js"></script>
    <script>
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
        function toggleTheme() { document.body.classList.toggle('dark-mode'); }
    </script>
</body>
</html>