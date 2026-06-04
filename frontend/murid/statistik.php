<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);

// Get statistics
$query_tepat = "SELECT COUNT(*) as count FROM task_submissions WHERE murid_id = $murid_id AND status = 'tepat_waktu'";
$query_telat = "SELECT COUNT(*) as count FROM task_submissions WHERE murid_id = $murid_id AND status = 'telat'";
// Get total tasks for this class
$query_total_tasks = "SELECT COUNT(*) as count FROM tasks WHERE kelas = '{$murid['kelas']}'";

$tepat = mysqli_fetch_assoc(mysqli_query($conn, $query_tepat))['count'];
$telat = mysqli_fetch_assoc(mysqli_query($conn, $query_telat))['count'];
$total_tasks = mysqli_fetch_assoc(mysqli_query($conn, $query_total_tasks))['count'];

// Belum dikumpulkan = Total tugas - (tepat + telat)
$belum = $total_tasks - ($tepat + $telat);
if ($belum < 0) $belum = 0;

$total = $total_tasks;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - Dashboard Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <li><a href="statistik.php" class="nav-link active">Statistik</a></li>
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
            <h1>Statistik Pengumpulan Tugas</h1>
            <p>Pantau performa pengumpulan tugas Anda</p>
        </div>

        <!-- Stats Overview -->
        <div class="stats-container">
            <div class="stat-card" style="border-left: 5px solid #10b981;">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Tepat Waktu</p>
                    <p class="stat-value"><?php echo $tepat; ?></p>
                </div>
            </div>

            <div class="stat-card" style="border-left: 5px solid #f59e0b;">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Telat</p>
                    <p class="stat-value"><?php echo $telat; ?></p>
                </div>
            </div>

            <div class="stat-card" style="border-left: 5px solid #ef4444;">
                <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2">
                        <path d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Belum Dikumpulkan</p>
                    <p class="stat-value"><?php echo $belum; ?></p>
                </div>
            </div>

            <div class="stat-card" style="border-left: 5px solid #8b5cf6;">
                <div class="stat-icon" style="background: rgba(139, 92, 246, 0.1);">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <path d="M7 10h3M7 14h10M7 18h3"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <p class="stat-label">Total Tugas</p>
                    <p class="stat-value"><?php echo $total; ?></p>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-container">
            <!-- Pie Chart -->
            <div class="chart-box">
                <h2>Distribusi Status Pengumpulan</h2>
                <canvas id="pieChart"></canvas>
            </div>

            <!-- Bar Chart -->
            <div class="chart-box">
                <h2>Perbandingan Status</h2>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- History -->
        <div class="section">
            <h2>Riwayat Pengumpulan</h2>
            <div class="table-responsive">
                <table class="submissions-table">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Status</th>
                            <th>Dikumpulkan Pada</th>
                            <th>Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT ts.*, t.judul, u.nama FROM task_submissions ts 
                                 JOIN tasks t ON ts.task_id = t.id
                                 JOIN users u ON t.guru_id = u.id
                                 WHERE ts.murid_id = $murid_id AND ts.submitted_at IS NOT NULL
                                 ORDER BY ts.submitted_at DESC";
                        $result = mysqli_query($conn, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'];
                            $status_label = $row['status'] == 'tepat_waktu' ? 'Tepat Waktu' : 'Telat';
                            ?>
                            <tr>
                                <td><?php echo $row['judul']; ?></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status_label; ?></span></td>
                                <td><?php echo formatDate($row['submitted_at']); ?></td>
                                <td><?php echo $row['nama']; ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Pie Chart
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Tepat Waktu', 'Telat', 'Belum Dikumpulkan'],
                datasets: [{
                    data: [<?php echo $tepat; ?>, <?php echo $telat; ?>, <?php echo $belum; ?>],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14
                            },
                            padding: 20
                        }
                    }
                }
            }
        });

        // Bar Chart
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Tepat Waktu', 'Telat', 'Belum Dikumpulkan'],
                datasets: [{
                    label: 'Jumlah',
                    data: [<?php echo $tepat; ?>, <?php echo $telat; ?>, <?php echo $belum; ?>],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
