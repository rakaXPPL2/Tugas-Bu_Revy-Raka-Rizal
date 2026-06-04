<?php
include './backend/config.php';

if (isLoggedIn()) {
    redirect('./index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $kelas = isset($_POST['kelas']) ? mysqli_real_escape_string($conn, $_POST['kelas']) : '';

    // Check email sudah ada
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = 'Email sudah terdaftar';
    } else {
        $query = "INSERT INTO users (nama, email, password, role, kelas) VALUES ('$nama', '$email', '$password', '$role', '$kelas')";
        if (mysqli_query($conn, $query)) {
            $success = 'Pendaftaran berhasil! Silakan login.';
        } else {
            $error = 'Pendaftaran gagal';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .blur-bg {
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(99, 179, 237, 0.3);
            border-radius: 50%;
            filter: blur(80px);
            top: -200px;
            left: -100px;
            z-index: 0;
        }

        .blur-bg2 {
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(168, 85, 247, 0.2);
            border-radius: 50%;
            filter: blur(80px);
            bottom: -150px;
            right: -100px;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #1a1a2e;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #999;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #63b3ed;
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.1);
        }

        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(231, 76, 60, 0.1);
            border-radius: 8px;
            text-align: center;
        }

        .success {
            color: #27ae60;
            font-size: 14px;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(39, 174, 96, 0.1);
            border-radius: 8px;
            text-align: center;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #63b3ed 0%, #4299e1 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 179, 237, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .login-link a {
            color: #63b3ed;
            text-decoration: none;
            font-weight: 600;
        }

        .role-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .role-option {
            display: flex;
            align-items: center;
        }

        .role-option input[type="radio"] {
            width: auto;
            margin-right: 8px;
        }

        #kelasInput {
            display: none;
        }
    </style>
</head>
<body>
    <div class="blur-bg"></div>
    <div class="blur-bg2"></div>

    <div class="container">
        <div class="header">
            <h1>Daftar Akun</h1>
            <p class="subtitle">Buat akun untuk mulai menggunakan Task Management</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Pilih Role</label>
                <div class="role-group">
                    <div class="role-option">
                        <input type="radio" id="guru" name="role" value="guru" required onchange="toggleKelas()">
                        <label for="guru" style="margin: 0;">Guru</label>
                    </div>
                    <div class="role-option">
                        <input type="radio" id="murid" name="role" value="murid" required onchange="toggleKelas()">
                        <label for="murid" style="margin: 0;">Murid</label>
                    </div>
                </div>
            </div>

            <div class="form-group" id="kelasInput">
                <label>Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: X PPL 2">
            </div>

            <button type="submit" class="btn-register">Daftar</button>

            <div class="login-link">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </div>
        </form>
    </div>

    <script>
        function toggleKelas() {
            const murid = document.getElementById('murid').checked;
            const kelasInput = document.getElementById('kelasInput');
            kelasInput.style.display = murid ? 'block' : 'none';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
