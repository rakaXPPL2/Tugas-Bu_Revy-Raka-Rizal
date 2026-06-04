<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'guru') {
    redirect('../../index.php');
}

$guru_id = $_SESSION['user_id'];
$guru = getUserData($guru_id);

// Get statistics
$query_tasks = "SELECT COUNT(*) as total_tasks FROM tasks WHERE guru_id = $guru_id";
$result_tasks = mysqli_query($conn, $query_tasks);
$tasks_stat = mysqli_fetch_assoc($result_tasks);

$query_submissions = "SELECT COUNT(*) as total_submissions FROM task_submissions WHERE task_id IN (SELECT id FROM tasks WHERE guru_id = $guru_id)";
$result_submissions = mysqli_query($conn, $query_submissions);
$submissions_stat = mysqli_fetch_assoc($result_submissions);

$query_tepat = "SELECT COUNT(*) as tepat_waktu FROM task_submissions WHERE task_id IN (SELECT id FROM tasks WHERE guru_id = $guru_id) AND status = 'tepat_waktu'";
$result_tepat = mysqli_query($conn, $query_tepat);
$tepat_stat = mysqli_fetch_assoc($result_tepat);

// Greeting message
$hour = date('H');
if ($hour < 12) {
    $greeting = "Selamat Pagi";
} elseif ($hour < 17) {
    $greeting = "Selamat Siang";
} else {
    $greeting = "Selamat Malam";
}

$mapel = !empty($guru['kelas']) ? $guru['kelas'] : 'Mapel';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="blur-bg"></div>
    <div class="blur-bg2"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <svg width="32" height="32" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#63b3ed;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#4299e1;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect x="10" y="10" width="80" height="80" fill="url(#grad1)" rx="15"/>
                    <circle cx="50" cy="35" r="12" fill="white"/>
                    <path d="M 30 60 Q 50 50 70 60" stroke="white" stroke-width="3" fill="none" stroke-linecap="round"/>
                </svg>
                <span>Task Master</span>
            </div>

            <ul class="nav-menu">
                <li><a href="home.php" class="nav-link active">Home</a></li>
                <li><a href="task.php" class="nav-link">Task</a></li>
                <li><a href="statistik.php" class="nav-link">Statistik</a></li>
                <li><a href="profile.php" class="nav-link">Profile</a></li>
            </ul>

            <div class="nav-profile">
                <span class="profile-name"><?php echo $guru['nama']; ?></span>
                <a href="../../backend/logout.php" class="nav-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Profile Header -->
        <div class="home-header">
            <div class="profile-section">
                <div class="profile-avatar">
                    <?php if (!empty($guru['foto_profil'])): ?>
                        <img src="../../assets/uploads/<?php echo $guru['foto_profil']; ?>" alt="<?php echo $guru['nama']; ?>">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="profile-info">
                    <p class="profile-label">Nama Guru</p>
                    <h1 class="profile-name"><?php echo $guru['nama']; ?></h1>
                </div>
            </div>
            <p class="header-subtitle"><?php echo $greeting . " - Produktif"; ?> | <?php echo $mapel; ?></p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card" style="border-left: 5px solid #63b3ed;">
                <div class="stat-icon" style="background: rgba(99, 179, 237, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#63b3ed" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <path d="M7 10h3M7 14h10M7 18h3"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Total Tugas</p>
                    <p class="stat-value"><?php echo $tasks_stat['total_tasks']; ?></p>
                </div>
            </div>

            <div class="stat-card" style="border-left: 5px solid #a855f7;">
                <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Total Pengumpulan</p>
                    <p class="stat-value"><?php echo $submissions_stat['total_submissions']; ?></p>
                </div>
            </div>

            <div class="stat-card" style="border-left: 5px solid #10b981;">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Tepat Waktu</p>
                    <p class="stat-value"><?php echo $tepat_stat['tepat_waktu']; ?></p>
                </div>
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="section">
            <h2>Tugas Terbaru</h2>
            <div class="recent-tasks">
                <?php
                $query = "SELECT * FROM tasks WHERE guru_id = $guru_id ORDER BY created_at DESC LIMIT 5";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($task = mysqli_fetch_assoc($result)) {
                        $query_count = "SELECT COUNT(*) as submitted FROM task_submissions WHERE task_id = {$task['id']} AND submitted_at IS NOT NULL";
                        $result_count = mysqli_query($conn, $query_count);
                        $count = mysqli_fetch_assoc($result_count);
                        
                        $query_total = "SELECT COUNT(*) as total FROM task_submissions WHERE task_id = {$task['id']}";
                        $result_total = mysqli_query($conn, $query_total);
                        $total = mysqli_fetch_assoc($result_total);
                        
                        // Format deadline
                        $deadline_time = strtotime($task['deadline']);
                        $now = time();
                        $diff_days = ceil(($deadline_time - $now) / (60 * 60 * 24));
                        
                        if ($diff_days < 0) {
                            $deadline_display = 'Expired';
                        } elseif ($diff_days == 0) {
                            $deadline_display = 'Hari ini, ' . date('H:i', $deadline_time);
                        } elseif ($diff_days == 1) {
                            $deadline_display = 'Besok, ' . date('H:i', $deadline_time);
                        } else {
                            $deadline_display = $diff_days . ' hari, ' . date('H:i', $deadline_time);
                        }
                        
                        $submitted = $count['submitted'] ?? 0;
                        $in_progress = max(0, ($total['total'] ?? 0) - $submitted);
                        ?>
                        <div class="task-item-home">
                            <div class="task-header">
                                <div class="task-header-left">
                                    <h3 class="task-title"><?php echo $task['judul']; ?></h3>
                                    <span class="task-class"><?php echo $task['kelas']; ?></span>
                                </div>
                                <div class="task-header-right">
                                    <p class="task-deadline"><?php echo $deadline_display; ?></p>
                                </div>
                            </div>
                            
                            <div class="progress-bars-container">
                                <div class="progress-bar-item submitted" style="flex: <?php echo $submitted; ?>;"></div>
                                <div class="progress-bar-item in-progress" style="flex: <?php echo $in_progress; ?>;"></div>
                            </div>
                            
                            <div class="task-stats">
                                <span class="stat-item submitted-stat">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #10b981;">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <?php echo $submitted; ?> Siswa
                                </span>
                                <span class="stat-item in-progress-stat">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #f59e0b;">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <?php echo $in_progress; ?> Sedang mengerjakan
                                </span>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p style="text-align: center; color: #999; padding: 30px;">Belum ada tugas</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Chat Bubble -->
    <a href="chat.php" class="chat-bubble">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <span class="chat-label">Chat Murid</span>
    </a>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
