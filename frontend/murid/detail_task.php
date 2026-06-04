<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);
$task_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Get task details
$query = "SELECT * FROM tasks WHERE id = $task_id AND kelas = '{$murid['kelas']}'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    redirect('task.php');
}

$task = mysqli_fetch_assoc($result);

// Get submission status
$query_submission = "SELECT * FROM task_submissions WHERE task_id = $task_id AND murid_id = $murid_id";
$result_submission = mysqli_query($conn, $query_submission);
$submission = mysqli_fetch_assoc($result_submission);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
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
        } else {
            $error = 'Gagal upload file';
        }
    }
    
    if (empty($error)) {
        // Hitung status berdasarkan deadline saat ini
        $status = strtotime($task['deadline']) > time() ? 'tepat_waktu' : 'telat';
        
        if ($submission) {
            // Update submission dengan status yang diperbarui
            if ($file_path) {
                $query = "UPDATE task_submissions SET file_path = '$file_path', deskripsi = '$deskripsi', status = '$status', submitted_at = NOW() WHERE id = {$submission['id']}";
            } else {
                $query = "UPDATE task_submissions SET deskripsi = '$deskripsi', status = '$status', submitted_at = NOW() WHERE id = {$submission['id']}";
            }
        } else {
            // Create new submission
            $query = "INSERT INTO task_submissions (task_id, murid_id, file_path, deskripsi, status, submitted_at) 
                      VALUES ($task_id, $murid_id, '$file_path', '$deskripsi', '$status', NOW())";
        }
        
        if (mysqli_query($conn, $query)) {
            $success = 'Tugas berhasil dikumpulkan!';
            // Refresh submission data
            $result_submission = mysqli_query($conn, $query_submission);
            $submission = mysqli_fetch_assoc($result_submission);
        } else {
            $error = 'Gagal mengumpulkan tugas';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - Dashboard Murid</title>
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
                <span class="profile-name"><?php echo $murid['nama']; ?></span>
                <a href="../../backend/logout.php" class="nav-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Task Header -->
        <div class="task-detail-header">
            <div class="task-detail-top">
                <a href="task.php" class="back-btn">←</a>
                <h1 class="task-detail-title"><?php echo $task['judul']; ?></h1>
            </div>
            <p class="task-detail-class"><?php echo $murid['kelas']; ?></p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Task Content Container -->
        <div class="task-detail-container">
            <!-- Left Column - Task Description -->
            <div class="task-description-section">
                <!-- Status Badge -->
                <?php
                $now = time();
                $deadline = strtotime($task['deadline']);
                $diff = $deadline - $now;
                $days = floor($diff / 86400);
                $hours = floor(($diff % 86400) / 3600);
                $is_urgent = ($days == 0 && $hours < 24) || $diff < 0;
                $status_text = '';
                
                if ($diff < 0) {
                    $status_text = '⏰ EXPIRED';
                    $is_urgent = true;
                } elseif ($days == 0 && $hours < 12) {
                    $status_text = '🔥 URGENT';
                    $is_urgent = true;
                }
                ?>
                <?php if ($status_text): ?>
                    <div class="status-badge-urgent" style="<?php echo $diff < 0 ? 'background: #fee2e2; color: #dc2626;' : 'background: #fef3c7; color: #d97706;'; ?>">
                        <?php echo $status_text; ?>
                    </div>
                <?php endif; ?>

                <!-- Deadline Info -->
                <div class="deadline-info">
                    <?php
                    $deadline_date = new DateTime($task['deadline']);
                    $now_date = new DateTime();
                    
                    if ($deadline_date->format('Y-m-d') == $now_date->format('Y-m-d')) {
                        $deadline_text = 'Hari ini, ' . $deadline_date->format('H:i');
                    } elseif ($deadline_date->format('Y-m-d') == $now_date->modify('+1 day')->format('Y-m-d')) {
                        $deadline_text = 'Besok, ' . $deadline_date->format('H:i');
                    } else {
                        $deadline_text = $deadline_date->format('d M Y, H:i');
                    }
                    ?>
                    <p><?php echo $deadline_text; ?></p>
                </div>

                <!-- Instructions Section -->
                <div class="instructions-section">
                    <h2>Instruksi</h2>
                    <p><?php echo nl2br(htmlspecialchars($task['deskripsi'])); ?></p>
                </div>

                <!-- Image Section -->
                <?php if ($task['foto_instruksi']): ?>
                    <div class="image-section">
                        <img id="taskImage" src="../../assets/uploads/<?php echo $task['foto_instruksi']; ?>" alt="Instruksi" class="task-image">
                        <button type="button" class="btn-view-attachment" onclick="openImageModal('../../assets/uploads/<?php echo $task['foto_instruksi']; ?>')">Lihat Lampiran</button>
                    </div>
                <?php endif; ?>

                <!-- Submission Status Info -->
                <?php if ($submission && $submission['status']): ?>
                    <div class="submission-status-info">
                        <p><strong>Status:</strong> <span class="status-badge <?php echo $submission['status']; ?>"><?php echo $submission['status'] == 'tepat_waktu' ? '✓ Tepat Waktu' : '⚠ Telat'; ?></span></p>
                        <p><strong>Dikumpulkan:</strong> <?php echo formatDate($submission['submitted_at']); ?> - <?php echo formatTime($submission['submitted_at']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column - Submission Form -->
            <div class="submission-section">
                <h2><?php echo $submission ? 'Edit Pengumpulan Tugas' : 'Kumpulkan Tugas'; ?></h2>
                
                <form method="POST" enctype="multipart/form-data" class="submission-form">
                    <div class="form-group">
                        <label>File Tugas <?php echo $task['tipe_tugas'] == 'foto' ? '(Foto)' : ''; ?> <span class="required">*</span></label>
                        <div class="file-upload-area">
                            <input type="file" id="file" name="file" accept="image/*" class="file-input">
                            <div class="upload-placeholder">
                                <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#63b3ed" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <p>Klik atau drag file ke sini</p>
                                <small>JPG, PNG (max 5MB)</small>
                            </div>
                        </div>
                        <?php if ($submission && $submission['file_path']): ?>
                            <div class="current-file">
                                <p><strong>File saat ini:</strong> <a href="../../assets/uploads/<?php echo $submission['file_path']; ?>" target="_blank" class="file-link">Lihat File</a></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Pengumpulan <span class="required">*</span></label>
                        <textarea name="deskripsi" rows="5" placeholder="Jelaskan tentang tugas yang Anda kumpulkan..." required class="textarea"><?php echo $submission ? htmlspecialchars($submission['deskripsi']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-submit">
                        <?php echo $submission ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="image-modal" onclick="closeImageModal(event)">
        <div class="image-modal-content" onclick="event.stopPropagation()">
            <button class="modal-close" onclick="closeImageModal()">&times;</button>
            <img id="modalImage" src="" alt="Lampiran" class="modal-image">
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // File upload preview
        const fileInput = document.getElementById('file');
        const uploadPlaceholder = document.querySelector('.upload-placeholder');
        
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        uploadPlaceholder.innerHTML = `
                            <img src="${event.target.result}" style="max-width: 100%; max-height: 200px; border-radius: 8px;">
                            <p style="margin-top: 10px; color: var(--success); font-weight: 600;">File dipilih ✓</p>
                        `;
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Drag and drop
            uploadPlaceholder.parentElement.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = 'var(--primary)';
                this.style.backgroundColor = 'rgba(99, 179, 237, 0.05)';
            });

            uploadPlaceholder.parentElement.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            });

            uploadPlaceholder.parentElement.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '';
                this.style.backgroundColor = '';
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }

        // Image modal
        function openImageModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageSrc;
            modal.classList.add('show');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal(event) {
            if (event && event.target !== event.currentTarget) return;
            const modal = document.getElementById('imageModal');
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });
    </script>
    <style>
        /* Task Detail Page Styles */
        .task-detail-header {
            margin-bottom: 25px;
            animation: fadeIn 0.6s ease-out;
        }

        .task-detail-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 8px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #1f2937;
            text-decoration: none;
            font-size: 24px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .back-btn:hover {
            background: var(--primary);
            color: white;
        }

        .task-detail-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .task-detail-class {
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
            margin: 0;
        }

        /* Status Badge */
        .status-badge-urgent {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* Deadline Info */
        .deadline-info {
            background: #f0f9ff;
            border-left: 4px solid var(--primary);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .deadline-info p {
            margin: 0;
            color: #1f2937;
            font-weight: 600;
            font-size: 16px;
        }

        /* Task Detail Container */
        .task-detail-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            animation: fadeIn 0.6s ease-out;
        }

        /* Description Section */
        .task-description-section {
            background: white;
            padding: 0;
            border-radius: 0;
        }

        .instructions-section {
            margin-bottom: 25px;
        }

        .instructions-section h2 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 12px 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .instructions-section p {
            color: #4b5563;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        /* Image Section */
        .image-section {
            margin-bottom: 30px;
        }

        .task-image {
            width: 100%;
            border: 2px dashed #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            background: #f9fafb;
            display: block;
            margin-bottom: 15px;
            max-height: 300px;
            object-fit: cover;
        }

        .btn-view-attachment {
            width: 100%;
            padding: 12px;
            background: #f0f9ff;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-view-attachment:hover {
            background: var(--primary);
            color: white;
        }

        /* Submission Status */
        .submission-status-info {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 15px;
            border-radius: 10px;
            margin-top: 30px;
        }

        .submission-status-info p {
            margin: 8px 0;
            color: #1f2937;
            font-size: 14px;
        }

        .submission-status-info strong {
            color: var(--success);
        }

        /* Submission Section */
        .submission-section {
            background: white;
            padding: 0;
        }

        .submission-section h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 20px 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .submission-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Form Group */
        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .required {
            color: var(--danger);
        }

        /* File Upload Area */
        .file-upload-area {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fafbfc;
            min-height: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(99, 179, 237, 0.03);
        }

        .file-input {
            display: none;
        }

        .upload-placeholder {
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .upload-placeholder svg {
            color: var(--primary);
        }

        .upload-placeholder p {
            color: #1f2937;
            font-weight: 600;
            font-size: 15px;
            margin: 0;
        }

        .upload-placeholder small {
            color: #6b7280;
            font-size: 12px;
            margin: 0;
        }

        .current-file {
            margin-top: 10px;
            padding: 10px;
            background: #f0fdf4;
            border-radius: 8px;
        }

        .current-file p {
            margin: 0;
            font-size: 13px;
            color: #15803d;
        }

        .file-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        /* Textarea */
        .textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            color: #1f2937;
            resize: vertical;
            transition: border-color 0.3s ease;
        }

        .textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.1);
        }

        .textarea::placeholder {
            color: #9ca3af;
        }

        /* Submit Button */
        .btn-submit {
            padding: 13px 24px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 179, 237, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Image Modal */
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-modal.show {
            opacity: 1;
        }

        .image-modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90vh;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            animation: fadeIn 0.3s ease;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 40px;
            height: 40px;
            background: rgba(0, 0, 0, 0.5);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 28px;
            cursor: pointer;
            z-index: 1001;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .modal-image {
            max-width: 100%;
            max-height: 90vh;
            display: block;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .task-detail-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .task-detail-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .task-detail-title {
                font-size: 24px;
            }

            .task-detail-container {
                gap: 20px;
            }

            .file-upload-area {
                padding: 20px;
                min-height: 140px;
            }

            .submission-form {
                gap: 15px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
