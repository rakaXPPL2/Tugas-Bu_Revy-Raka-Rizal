<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);
$error = '';
$success = '';

// Handle task submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'])) {
    $task_id = $_POST['task_id'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Check if already submitted
    $check = mysqli_query($conn, "SELECT id FROM task_submissions WHERE task_id = $task_id AND murid_id = $murid_id");
    
    $file_path = '';
    if (!empty($_FILES['file']['name'])) {
        $target_dir = "../../assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_path = $file_name;
        }
    }
    
    // Hitung status berdasarkan deadline saat ini
    $task_query = mysqli_query($conn, "SELECT deadline FROM tasks WHERE id = $task_id");
    $task = mysqli_fetch_assoc($task_query);
    $status = strtotime($task['deadline']) > time() ? 'tepat_waktu' : 'telat';
    
    if (mysqli_num_rows($check) > 0) {
        // Update submission dengan status yang diperbarui
        $query = "UPDATE task_submissions SET file_path = '$file_path', deskripsi = '$deskripsi', status = '$status', submitted_at = NOW() WHERE task_id = $task_id AND murid_id = $murid_id";
    } else {
        // Create new submission
        $query = "INSERT INTO task_submissions (task_id, murid_id, file_path, deskripsi, status, submitted_at) 
                  VALUES ($task_id, $murid_id, '$file_path', '$deskripsi', '$status', NOW())";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = 'Tugas berhasil dikumpulkan!';
    } else {
        $error = 'Gagal mengumpulkan tugas';
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task - Dashboard Murid</title>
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
                <span class="profile-name"><?php echo $murid['nama']; ?></span>
                <a href="../../backend/logout.php" class="nav-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <h1>Daftar Tugas</h1>
            <p>Kumpulkan tugas sesuai deadline yang ditentukan</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Tasks Grid - 2 Columns -->
        <div class="tasks-grid-2col">
            <?php
            $query = "SELECT * FROM tasks WHERE kelas = '{$murid['kelas']}' ORDER BY deadline ASC";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                while ($task = mysqli_fetch_assoc($result)) {
                    $query_status = "SELECT * FROM task_submissions WHERE task_id = {$task['id']} AND murid_id = $murid_id";
                    $result_status = mysqli_query($conn, $query_status);
                    $submission = mysqli_fetch_assoc($result_status);
                    
                    $is_passed = strtotime($task['deadline']) < time();
                    $status_class = $submission ? $submission['status'] : 'belum';
                    $status_text = $submission ? ($submission['status'] == 'tepat_waktu' ? 'Tepat Waktu' : 'Telat') : 'Belum Dikumpulkan';
                    ?>
                    <div class="task-card-2col <?php echo $is_passed ? 'passed' : ''; ?>" onclick="openTaskModal(<?php echo $task['id']; ?>, '<?php echo htmlspecialchars(addslashes($task['judul'])); ?>', '<?php echo htmlspecialchars(addslashes($task['deskripsi'])); ?>', '<?php echo htmlspecialchars($task['foto_instruksi']); ?>', '<?php echo $task['deadline']; ?>', '<?php echo $task['tipe_tugas']; ?>')">
                        <div class="task-card-body">
                            <div class="task-header-2col">
                                <h3><?php echo $task['judul']; ?></h3>
                                <span class="status-badge-2col <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                            </div>
                            
                            <p class="task-desc-2col"><?php echo substr($task['deskripsi'], 0, 100); ?>...</p>
                            
                            <div class="task-info-2col">
                                <div class="info-item-2col">
                                    <span class="info-label">Deadline:</span>
                                    <span class="info-value"><?php echo formatDate($task['deadline']); ?></span>
                                </div>
                                <div class="info-item-2col">
                                    <span class="info-label">Tipe:</span>
                                    <span class="info-value"><?php echo $task['tipe_tugas'] == 'foto' ? 'Foto' : 'Online'; ?></span>
                                </div>
                            </div>
                            
                            <button class="btn-detail-task">Lihat Deskripsi Lengkap</button>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p style="text-align: center; color: #999; padding: 40px; grid-column: 1/-1;">Tidak ada tugas untuk kelas Anda</p>';
            }
            ?>
        </div>
    </div>

    <!-- Modal untuk Detail Tugas -->
    <div id="taskModal" class="task-modal">
        <div class="task-modal-content">
            <div class="task-modal-header">
                <h2 id="modalTitle"></h2>
                <button class="modal-close" onclick="closeTaskModal()">&times;</button>
            </div>
            <div class="task-modal-body">
                <div class="modal-description">
                    <h3>Deskripsi Tugas</h3>
                    <p id="modalDescription"></p>
                    <div id="modalImageContainer" style="display: none; margin-top: 20px;">
                        <p style="font-weight: 600; margin-bottom: 10px;">Foto Instruksi/Soal:</p>
                        <img id="modalImage" src="" alt="Instruksi" style="max-width: 100%; border-radius: 10px;">
                    </div>
                </div>
                <div class="modal-info">
                    <div class="modal-info-item">
                        <label>Deadline</label>
                        <p id="modalDeadline"></p>
                    </div>
                    <div class="modal-info-item">
                        <label>Tipe Tugas</label>
                        <p id="modalType"></p>
                    </div>
                </div>
            </div>
            <div class="task-modal-footer">
                <a id="submitLink" href="#" class="btn btn-primary">Kumpulkan Tugas</a>
                <button class="btn btn-secondary" onclick="closeTaskModal()">Tutup</button>
            </div>
    </div>

    <script src="script.js"></script>
    <script>
        function openTaskModal(taskId, title, description, imageFile, deadline, taskType) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalDescription').textContent = description;
            
            // Handle image
            const imageContainer = document.getElementById('modalImageContainer');
            if (imageFile && imageFile.trim() !== '') {
                imageContainer.style.display = 'block';
                document.getElementById('modalImage').src = '../../assets/uploads/' + imageFile;
            } else {
                imageContainer.style.display = 'none';
            }
            
            // Format deadline
            const deadlineDate = new Date(deadline);
            const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('modalDeadline').textContent = deadlineDate.toLocaleDateString('id-ID', options);
            
            // Task type
            document.getElementById('modalType').textContent = taskType === 'foto' ? 'Pengumpulan Foto' : 'Online';
            
            // Submit link
            document.getElementById('submitLink').href = 'detail_task.php?id=' + taskId;
            
            // Show modal
            const modal = document.getElementById('taskModal');
            modal.classList.add('show');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function closeTaskModal() {
            const modal = document.getElementById('taskModal');
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('taskModal');
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeTaskModal();
                }
            });
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTaskModal();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
