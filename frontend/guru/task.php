<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'guru') {
    redirect('../../index.php');
}

$guru_id = $_SESSION['user_id'];
$guru = getUserData($guru_id);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $deadline = $_POST['deadline'];
    $tipe_tugas = $_POST['tipe_tugas'];
    
    // Handle file upload
    $foto_instruksi = '';
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../../assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $file_name = time() . '_' . basename($_FILES['foto']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto_instruksi = $file_name;
        }
    }
    
    $query = "INSERT INTO tasks (guru_id, judul, deskripsi, kelas, deadline, tipe_tugas, foto_instruksi) 
              VALUES ($guru_id, '$judul', '$deskripsi', '$kelas', '$deadline', '$tipe_tugas', '$foto_instruksi')";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Tugas berhasil dibuat!';
    } else {
        $error = 'Gagal membuat tugas';
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task - Dashboard Guru</title>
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
        <!-- Header -->
        <div class="header-section">
            <h1>Kelola Tugas</h1>
            <p>Buat dan pantau tugas untuk murid Anda</p>
        </div>

        <div class="task-page">
            <!-- Create Task Form -->
            <div class="create-task-section">
                <h2>Buat Tugas Baru</h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="create-form">
                    <div class="form-group">
                        <label>Judul Tugas</label>
                        <input type="text" name="judul" placeholder="Contoh: Tugas UI Dashboard" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Tugas</label>
                        <textarea name="deskripsi" placeholder="Jelaskan instruksi tugas sisini" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Impor Foto (Opsional)</label>
                        <div class="file-upload">
                            <input type="file" id="foto" name="foto" accept="image/*">
                            <div class="upload-area">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#63b3ed" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <p>Tambahkan foto instruksi / soal</p>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Deadline</label>
                            <input type="datetime-local" name="deadline" required>
                        </div>

                        <div class="form-group">
                            <label>Kelas</label>
                            <select name="kelas" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X PPL 1">X PPL 1</option>
                                <option value="X PPL 2">X PPL 2</option>
                                <option value="X TKJ">X TKJ</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipe Tugas</label>
                            <select name="tipe_tugas" required>
                                <option value="foto">Pengumpulan Foto</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Tugas</button>
                </form>
            </div>

            <!-- Tasks List -->
            <div class="tasks-list-section">
                <h2>Daftar Tugas</h2>
                <div class="tasks-grid">
                    <?php
                    $query = "SELECT * FROM tasks WHERE guru_id = $guru_id ORDER BY created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($task = mysqli_fetch_assoc($result)) {
                            $query_count = "SELECT COUNT(*) as submitted FROM task_submissions WHERE task_id = {$task['id']} AND submitted_at IS NOT NULL";
                            $result_count = mysqli_query($conn, $query_count);
                            $count = mysqli_fetch_assoc($result_count);
                            
                            $deadline_time = strtotime($task['deadline']);
                            $now = time();
                            $is_passed = $deadline_time < $now ? 'passed' : 'active';
                            ?>
                            <div class="task-card <?php echo $is_passed; ?>">
                                <div class="task-card-header">
                                    <h3><?php echo $task['judul']; ?></h3>
                                    <span class="task-type"><?php echo $task['tipe_tugas']; ?></span>
                                </div>
                                <p class="task-desc"><?php echo substr($task['deskripsi'], 0, 60); ?>...</p>
                                <div class="task-meta">
                                    <span><?php echo $task['kelas']; ?></span>
                                    <span><?php echo formatDate($task['deadline']); ?></span>
                                </div>
                                <div class="task-stats">
                                    <span><?php echo $count['submitted']; ?> Pengumpulan</span>
                                </div>
                                <div class="task-actions">
                                    <a href="detail_task.php?id=<?php echo $task['id']; ?>" class="btn-small">Lihat Detail</a>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p style="text-align: center; color: #999; padding: 30px; grid-column: 1/-1;">Belum ada tugas. Buat tugas baru di atas.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
