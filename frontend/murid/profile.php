<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $no_absen = !empty($_POST['no_absen']) ? mysqli_real_escape_string($conn, $_POST['no_absen']) : 'NULL';
    
    // Handle foto upload
    $foto_profil = $murid['foto_profil'];
    if (!empty($_FILES['foto_profil']['name'])) {
        $target_dir = "../../assets/uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        // Delete old photo if exists
        if (!empty($murid['foto_profil']) && file_exists($target_dir . $murid['foto_profil'])) {
            unlink($target_dir . $murid['foto_profil']);
        }
        
        $file_name = 'murid_' . $murid_id . '_' . time() . '.jpg';
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
            $foto_profil = $file_name;
        } else {
            $error = 'Gagal upload foto';
        }
    }
    
    if (empty($error)) {
        $query = "UPDATE users SET nama = '$nama', email = '$email', kelas = '$kelas', no_absen = $no_absen, foto_profil = '$foto_profil' WHERE id = $murid_id";
        if (mysqli_query($conn, $query)) {
            $success = 'Profil berhasil diperbarui!';
            $murid = getUserData($murid_id);
        } else {
            $error = 'Gagal memperbarui profil';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Dashboard Murid</title>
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
                <li><a href="task.php" class="nav-link">Task</a></li>
                <li><a href="statistik.php" class="nav-link">Statistik</a></li>
                <li><a href="profile.php" class="nav-link active">Profile</a></li>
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
            <h1>Profil Murid</h1>
            <p>Lengkapi dan perbarui data profil Anda</p>
        </div>

        <div class="profile-page">
            <!-- Photo Section -->
            <div class="photo-section">
                <div class="photo-container">
                    <?php if (!empty($murid['foto_profil'])): ?>
                        <img src="../../assets/uploads/<?php echo $murid['foto_profil']; ?>" alt="<?php echo $murid['nama']; ?>" id="photoPreview">
                    <?php else: ?>
                        <div class="photo-placeholder" id="photoPreview">
                            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Form Section -->
            <div class="form-section">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="profile-form">
                    <div class="form-group">
                        <label>Foto Profil (Wajah)</label>
                        <div class="file-upload-profile">
                            <input type="file" id="fotoProfil" name="foto_profil" accept="image/*" onchange="previewPhoto(this)">
                            <label for="fotoProfil" class="upload-label">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#63b3ed" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
                                </svg>
                                <span>Klik untuk upload foto</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo $murid['nama']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $murid['email']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" value="<?php echo $murid['kelas']; ?>" placeholder="Contoh: X PPL 2" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Absen</label>
                        <input type="number" name="no_absen" min="1" value="<?php echo !empty($murid['no_absen']) ? $murid['no_absen'] : ''; ?>" placeholder="Nomor absen di kelas">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        function previewPhoto(input) {
            const photoPreview = document.getElementById('photoPreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <style>
        .profile-page {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--gray-light);
        }

        .photo-section {
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .photo-container {
            width: 280px;
            height: 280px;
            border-radius: 20px;
            overflow: hidden;
            background: var(--light);
            border: 3px solid var(--gray-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
        }

        .form-section {
            padding-top: 20px;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #1f2937;
            font-size: 14px;
        }

        .form-group input {
            padding: 12px;
            border: 2px solid var(--gray-light);
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.1);
        }

        .file-upload-profile {
            position: relative;
        }

        #fotoProfil {
            display: none;
        }

        .upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 30px;
            border: 2px dashed var(--gray-light);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-label:hover {
            border-color: var(--primary);
            background: rgba(99, 179, 237, 0.05);
        }

        .upload-label span {
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
        }

        .btn.btn-primary {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .profile-page {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .photo-section {
                justify-content: center;
            }

            .photo-container {
                width: 200px;
                height: 200px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
