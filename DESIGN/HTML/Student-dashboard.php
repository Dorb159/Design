<?php
include $_SERVER['DOCUMENT_ROOT'] . '/SAD/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];
$s_id = $_SESSION['s_id'];

// Get user data
$user_query = "SELECT * FROM users WHERE id = '$user_id' LIMIT 1";
$user_result = mysqli_query($con, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Get enrolled courses count
$enrolled_query = "SELECT COUNT(*) as count FROM enrollments WHERE student_id = '$user_id' AND status = 'enrolled'";
$enrolled_result = mysqli_query($con, $enrolled_query);
$enrolled_count = mysqli_fetch_assoc($enrolled_result)['count'];

// Get notifications count
$notif_query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = '$user_id' AND is_read = 0";
$notif_result = mysqli_query($con, $notif_query);
$notif_count = mysqli_fetch_assoc($notif_result)['count'];

// Get recent announcements
$announcements_query = "SELECT a.*, u.fullname as posted_by_name 
                        FROM announcements a 
                        JOIN users u ON a.posted_by = u.id 
                        WHERE a.status = 'active' AND (a.target_role = 'all' OR a.target_role = 'student')
                        ORDER BY a.created_at DESC LIMIT 5";
$announcements_result = mysqli_query($con, $announcements_query);

// Get initials for avatar
$names = explode(',', $fullname);
$initials = strtoupper(substr($names[0], 0, 1));
if (isset($names[1])) {
    $first = trim($names[1]);
    $initials .= strtoupper(substr($first, 0, 1));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>St. Cecilia's College - Student Portal</title>
    <link rel="stylesheet" href="/DESIGN/CSS/ywa.css">
</head>
<body>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-toggle" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <nav class="nav-menu">
            <ul>
                <li class="nav-item">
                    <a href="login.php" class="nav-link active">
                        <span class="nav-icon">🏠</span>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#profile" class="nav-link">
                        <span class="nav-icon">👤</span>
                        <span>User Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#grades" class="nav-link">
                        <span class="nav-icon">📊</span>
                        <span>View Grades</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#schedule" class="nav-link">
                        <span class="nav-icon">📅</span>
                        <span>Class Schedule</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#financial" class="nav-link">
                        <span class="nav-icon">💰</span>
                        <span>Financial Aid</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#messages" class="nav-link">
                        <span class="nav-icon">💬</span>
                        <span>Messages</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#announcements" class="nav-link">
                        <span class="nav-icon">📢</span>
                        <span>Announcements</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-left">
            <div class="logo">
                <div class="logo-img">SCC</div>
                <span class="logo-text">St. Cecilia's College</span>
            </div>
        </div>

        <div class="topbar-right">
            <div class="settings-container">
                <button class="settings-btn" id="settingsBtn" onclick="toggleSettings()">⚙️</button>
                <div class="settings-dropdown" id="settingsDropdown">
                    <a href="#account">
                        <span class="dropdown-icon">👤</span>
                        <span>Account Information</span>
                    </a>
                    <a href="#alerts">
                        <span class="dropdown-icon">🔔</span>
                        <span>Alert and Notification</span>
                    </a>
                    <a href="#logout">
                        <span class="dropdown-icon">🚪</span>
                        <span>Log Out</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT START -->
    <main class="main-content">

        <div class="topbar">
            <div>
                <h1>Welcome, <?php echo $fullname ?? 'Student'; ?>!</h1>
                <p style="color: var(--gray-500); margin-top: 0.25rem;">
                    Student ID: <?php echo $s_id; ?>
                </p>
            </div>
            <div class="user-info">
                <?php if ($notif_count > 0): ?>
                    <span class="badge badge-danger">
                        <?php echo $notif_count; ?> New
                    </span>
                <?php endif; ?>
                <div class="user-avatar"><?php echo $initials; ?></div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Enrolled Courses</h3>
                <div class="stat-value"><?php echo $enrolled_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Current Semester</h3>
                <div class="stat-value">2026-1</div>
            </div>
            <div class="stat-card">
                <h3>Notifications</h3>
                <div class="stat-value"><?php echo $notif_count; ?></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Announcements</h3>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($announcements_result) > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php while ($announcement = mysqli_fetch_assoc($announcements_result)): ?>
                            <div style="padding: 1rem; background: var(--gray-100); border-radius: 8px; border-left: 4px solid var(--accent);">
                                <h4 style="margin-bottom: 0.5rem; color: var(--primary);">
                                    <?php echo htmlspecialchars($announcement['title']); ?>
                                </h4>
                                <p style="color: var(--gray-700); margin-bottom: 0.5rem;">
                                    <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                                </p>
                                <small style="color: var(--gray-500);">
                                    Posted by <?php echo htmlspecialchars($announcement['posted_by_name']); ?> • 
                                    <?php echo date('M d, Y', strtotime($announcement['created_at'])); ?>
                                </small>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p style="color: var(--gray-500); text-align: center; padding: 2rem;">
                        No announcements at this time.
                    </p>
                <?php endif; ?>
            </div>
        </div>

    <script>
        // Toggle Settings Dropdown
        function toggleSettings() {
            const dropdown = document.getElementById('settingsDropdown');
            const btn = document.getElementById('settingsBtn');
            
            dropdown.classList.toggle('active');
            btn.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const settingsContainer = document.querySelector('.settings-container');
            const dropdown = document.getElementById('settingsDropdown');
            const btn = document.getElementById('settingsBtn');
            
            if (!settingsContainer.contains(e.target)) {
                dropdown.classList.remove('active');
                btn.classList.remove('active');
            }
        });

        // Toggle Sidebar on Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Active Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Close settings dropdown when clicking a link
        document.querySelectorAll('.settings-dropdown a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('settingsDropdown').classList.remove('active');
                document.getElementById('settingsBtn').classList.remove('active');
            });
        });

        // Close sidebar on mobile when clicking content
        document.querySelector('.main-content').addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('active');
            }
        });
    </script>
</body>
</html>