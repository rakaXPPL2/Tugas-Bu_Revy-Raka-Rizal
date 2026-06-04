<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);

// Get active tasks
$query_active = "SELECT COUNT(*) as aktif FROM tasks WHERE kelas = '{$murid['kelas']}' AND deadline > NOW()";
$result_active = mysqli_query($conn, $query_active);
$active_stat = mysqli_fetch_assoc($result_active);

// Get deadline soon (next 3 days)
$query_deadline = "SELECT COUNT(*) as mendekati FROM tasks WHERE kelas = '{$murid['kelas']}' AND deadline > NOW() AND deadline < DATE_ADD(NOW(), INTERVAL 3 DAY)";
$result_deadline = mysqli_query($conn, $query_deadline);
$deadline_stat = mysqli_fetch_assoc($result_deadline);

// Get total tasks
$query_total = "SELECT COUNT(*) as total FROM tasks WHERE kelas = '{$murid['kelas']}'";
$result_total = mysqli_query($conn, $query_total);
$total_stat = mysqli_fetch_assoc($result_total);

// Get submitted tasks
$query_submitted = "SELECT COUNT(*) as submitted FROM task_submissions WHERE murid_id = $murid_id AND submitted_at IS NOT NULL";
$result_submitted = mysqli_query($conn, $query_submitted);
$submitted_stat = mysqli_fetch_assoc($result_submitted);

// Greeting message
$hour = date('H');
if ($hour < 12) {
    $greeting = "Selamat Pagi";
} elseif ($hour < 17) {
    $greeting = "Selamat Siang";
} else {
    $greeting = "Selamat Malam";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Dashboard Murid</title>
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
                <span class="profile-name"><?php echo $murid['nama']; ?></span>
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
                    <?php if (!empty($murid['foto_profil'])): ?>
                        <img src="../../assets/uploads/<?php echo $murid['foto_profil']; ?>" alt="<?php echo $murid['nama']; ?>">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="profile-info">
                    <p class="profile-label">Nama Murid</p>
                    <h1 class="profile-name"><?php echo $murid['nama']; ?></h1>
                </div>
                <div class="notif-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="notif-badge">1</span>
                </div>
            </div>
            <p class="header-subtitle"><?php echo $greeting . " - " . $murid['kelas']; ?></p>
        </div>

        <!-- Active Tasks Stats -->
        <div class="active-tasks-card">
            <div class="active-header">
                <h2>Tugas Aktif</h2>
                <p class="active-stats"><strong><?php echo $active_stat['aktif']; ?></strong> Aktif / <strong><?php echo $deadline_stat['mendekati']; ?></strong> Deadline Hari ini</p>
            </div>
            
            <div class="quick-stats">
                <div class="quick-stat">
                    <div class="stat-icon" style="background: rgba(99, 179, 237, 0.1);">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#63b3ed" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div class="stat-detail">
                        <p class="stat-label">Sisa</p>
                        <p class="stat-value"><?php echo $total_stat['total'] - $submitted_stat['submitted']; ?></p>
                        <p class="stat-sublabel">Kelas</p>
                    </div>
                </div>

                <div class="quick-stat">
                    <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2">
                            <path d="M12 2v20m10-10H2"/><circle cx="12" cy="12" r="10"/>
                        </svg>
                    </div>
                    <div class="stat-detail">
                        <p class="stat-label">Mendekati</p>
                        <p class="stat-value"><?php echo $deadline_stat['mendekati']; ?></p>
                        <p class="stat-sublabel">Deadline</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Tasks -->
        <div class="section">
            <h2>Tugas</h2>
            <div class="tasks-list">
                <?php
                $query = "SELECT * FROM tasks WHERE kelas = '{$murid['kelas']}' AND deadline > NOW() ORDER BY deadline ASC LIMIT 5";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($task = mysqli_fetch_assoc($result)) {
                        $query_status = "SELECT status FROM task_submissions WHERE task_id = {$task['id']} AND murid_id = $murid_id";
                        $result_status = mysqli_query($conn, $query_status);
                        $submission = mysqli_fetch_assoc($result_status);
                        
                        $status_text = $submission ? ($submission['status'] == 'tepat_waktu' ? 'Sudah Dikumpulkan' : 'Perlu Dikumpulkan') : 'Belum Dikumpulkan';
                        $status_color = $submission ? ($submission['status'] == 'tepat_waktu' ? 'success' : 'warning') : 'danger';
                        
                        // Count submitted for progress
                        $query_count = "SELECT COUNT(*) as total, SUM(CASE WHEN submitted_at IS NOT NULL THEN 1 ELSE 0 END) as submitted FROM task_submissions WHERE task_id = {$task['id']}";
                        $count_result = mysqli_query($conn, $query_count);
                        $count_data = mysqli_fetch_assoc($count_result);
                        
                        // Calculate statuses
                        $submitted = $count_data['submitted'] ?? 0;
                        $in_progress = max(0, ($count_data['total'] ?? 0) - $submitted);
                        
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
                    echo '<p style="text-align: center; color: #999; padding: 30px;">Tidak ada tugas aktif</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Chat Bubble -->
    <div class="chat-bubble" onclick="openChat()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <span class="chat-label">Chat Guru</span>
    </div>

    <!-- Chat Modal -->
    <div id="chatModal" class="chat-modal" style="display:none;">
        <div class="chat-container">
            <div class="chat-header">
                <h3>Chat dengan Guru</h3>
                <button class="chat-close" onclick="closeChat()">×</button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <!-- Messages akan dimuat di sini -->
            </div>
            <form class="chat-form" onsubmit="sendMessage(event)">
                <input type="text" id="chatInput" placeholder="Tulis pesan..." required>
                <button type="submit">Kirim</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
