<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'guru') {
    redirect('../../index.php');
}

$guru_id = $_SESSION['user_id'];
$task_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get task details
$query = "SELECT * FROM tasks WHERE id = $task_id AND guru_id = $guru_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    redirect('task.php');
}

$task = mysqli_fetch_assoc($result);
$guru = getUserData($guru_id);

// Get all submissions
$query_submissions = "SELECT ts.*, u.nama, u.kelas FROM task_submissions ts 
                      JOIN users u ON ts.murid_id = u.id 
                      WHERE ts.task_id = $task_id 
                      ORDER BY ts.submitted_at DESC";
$result_submissions = mysqli_query($conn, $query_submissions);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - Dashboard Guru</title>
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
                <li><a href="home.php" class="nav-link">Home</a></li>
                <li><a href="task.php" class="nav-link active">Task</a></li>
                <li><a href="statistik.php" class="nav-link">Statistik</a></li>
            </ul>

            <div class="nav-profile">
                <span class="profile-name"><?php echo $guru['nama']; ?></span>
                <a href="../../backend/logout.php" class="nav-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <a href="task.php" style="color: var(--primary); text-decoration: none; font-size: 14px; margin-bottom: 20px; display: inline-block;">← Kembali ke Tugas</a>
            <h1><?php echo $task['judul']; ?></h1>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
            <!-- Task Info -->
            <div class="info-card">
                <h2>Informasi Tugas</h2>
                
                <div class="info-item">
                    <label>Deskripsi</label>
                    <p><?php echo nl2br($task['deskripsi']); ?></p>
                </div>

                <div class="info-item">
                    <label>Kelas</label>
                    <p><?php echo $task['kelas']; ?></p>
                </div>

                <div class="info-item">
                    <label>Deadline</label>
                    <p><?php echo formatDate($task['deadline']); ?> - <?php echo formatTime($task['deadline']); ?></p>
                </div>

                <div class="info-item">
                    <label>Tipe Tugas</label>
                    <p><?php echo $task['tipe_tugas'] == 'foto' ? 'Pengumpulan Foto' : 'Online'; ?></p>
                </div>

                <?php if ($task['foto_instruksi']): ?>
                    <div class="info-item">
                        <label>Foto Instruksi</label>
                        <img src="../../assets/uploads/<?php echo $task['foto_instruksi']; ?>" alt="Instruksi" style="max-width: 100%; border-radius: 10px;">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Submissions List -->
            <div class="submissions-section">
                <h2>Pengumpulan Murid</h2>
                <div style="margin-top: 20px;">
                    <?php
                    if (mysqli_num_rows($result_submissions) > 0) {
                        while ($submission = mysqli_fetch_assoc($result_submissions)) {
                            $status_class = $submission['status'];
                            $status_label = $submission['status'] == 'tepat_waktu' ? 'Tepat Waktu' : ($submission['status'] == 'telat' ? 'Telat' : 'Belum');
                            ?>
                            <div class="submission-item">
                                <div class="submission-header">
                                    <div>
                                        <h3><?php echo $submission['nama']; ?></h3>
                                        <p style="font-size: 13px; color: #999;"><?php echo $submission['kelas']; ?></p>
                                    </div>
                                    <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_label; ?></span>
                                </div>

                                <?php if ($submission['file_path']): ?>
                                    <div class="submission-file">
                                        <img src="../../assets/uploads/<?php echo $submission['file_path']; ?>" alt="Pengumpulan">
                                    </div>
                                <?php endif; ?>

                                <?php if ($submission['deskripsi']): ?>
                                    <div class="submission-desc">
                                        <label>Deskripsi:</label>
                                        <p><?php echo nl2br($submission['deskripsi']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if ($submission['submitted_at']): ?>
                                    <div class="submission-date">
                                        Dikumpulkan: <?php echo formatDate($submission['submitted_at']); ?> - <?php echo formatTime($submission['submitted_at']); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="submission-date" style="color: #ef4444;">
                                        Belum dikumpulkan
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p style="text-align: center; color: #999; padding: 40px;">Belum ada pengumpulan</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <style>
        .info-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid var(--gray-light);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .info-card h2 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
        }

        .info-item {
            margin-bottom: 20px;
        }

        .info-item label {
            display: block;
            font-weight: 600;
            color: var(--primary);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-item p {
            color: #1f2937;
            font-size: 14px;
            line-height: 1.6;
        }

        .submissions-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid var(--gray-light);
        }

        .submissions-section h2 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
        }

        .submission-item {
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .submission-item:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .submission-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .submission-header h3 {
            font-size: 16px;
            margin: 0;
            color: #1f2937;
        }

        .submission-file {
            margin-bottom: 15px;
        }

        .submission-file img {
            max-width: 100%;
            border-radius: 10px;
            max-height: 300px;
            object-fit: cover;
        }

        .submission-desc {
            background: #f9fafb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .submission-desc label {
            font-weight: 600;
            color: #1f2937;
            font-size: 13px;
            margin-bottom: 8px;
            display: block;
        }

        .submission-desc p {
            color: #6b7280;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .submission-date {
            font-size: 12px;
            color: #999;
            font-style: italic;
        }

        @media (max-width: 768px) {
            [style*="display: grid; grid-template-columns: 1fr 2fr"] {
                grid-template-columns: 1fr !important;
            }

            .info-card {
                position: static;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
