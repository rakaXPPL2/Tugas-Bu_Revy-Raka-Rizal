<?php
include '../../backend/config.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'murid') {
    redirect('../../index.php');
}

$murid_id = $_SESSION['user_id'];
$murid = getUserData($murid_id);

// Get list of guru yang pernah chat dengan murid ini
$query = "SELECT DISTINCT u.id, u.nama, u.kelas, u.foto_profil,
    (SELECT pesan FROM chats WHERE (pengirim_id = u.id AND penerima_id = $murid_id) 
     OR (pengirim_id = $murid_id AND penerima_id = u.id) 
     ORDER BY created_at DESC LIMIT 1) as last_message,
    (SELECT created_at FROM chats WHERE (pengirim_id = u.id AND penerima_id = $murid_id) 
     OR (pengirim_id = $murid_id AND penerima_id = u.id) 
     ORDER BY created_at DESC LIMIT 1) as last_time
FROM users u
WHERE u.role = 'guru' AND (u.id IN 
    (SELECT pengirim_id FROM chats WHERE penerima_id = $murid_id) OR 
    u.id IN (SELECT penerima_id FROM chats WHERE pengirim_id = $murid_id))
ORDER BY last_time DESC";

$result = mysqli_query($conn, $query);
$chat_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get all guru for starting new chat
$query_guru = "SELECT id, nama, kelas, foto_profil FROM users WHERE role = 'guru' ORDER BY nama";
$result_guru = mysqli_query($conn, $query_guru);
$all_guru = mysqli_fetch_all($result_guru, MYSQLI_ASSOC);

// Get unread count
$query_unread = "SELECT COUNT(*) as unread FROM chats WHERE penerima_id = $murid_id AND pengirim_id != $murid_id";
$result_unread = mysqli_query($conn, $query_unread);
$unread_data = mysqli_fetch_assoc($result_unread);
$unread_count = $unread_data['unread'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Dashboard Murid</title>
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
        <!-- Chat Container -->
        <div class="chat-page-container">
            <!-- Chat List Sidebar -->
            <div class="chat-list-sidebar">
                <div class="chat-header">
                    <h2>Obrolan</h2>
                    <span class="school-info">SMKN 1 GARUT</span>
                </div>

                <!-- Tabs -->
                <div class="chat-tabs">
                    <button class="chat-tab active" data-tab="chat">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                        Chat
                    </button>
                    <button class="chat-tab" data-tab="notif">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        Notifikasi
                    </button>
                </div>

                <!-- Search Box -->
                <div class="chat-search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchChat" placeholder="Cari pesan guru..." class="search-input">
                </div>

                <!-- Chat List -->
                <div class="chat-conversations" id="chatList">
                    <?php if (count($chat_list) > 0): ?>
                        <?php foreach ($chat_list as $chat): ?>
                            <div class="chat-item" data-guru-id="<?php echo $chat['id']; ?>">
                                <div class="chat-avatar">
                                    <?php if (!empty($chat['foto_profil'])): ?>
                                        <img src="../../assets/uploads/<?php echo $chat['foto_profil']; ?>" alt="<?php echo $chat['nama']; ?>">
                                    <?php else: ?>
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div class="chat-info">
                                    <h4><?php echo $chat['nama']; ?></h4>
                                    <p class="chat-class"><?php echo $chat['kelas']; ?></p>
                                    <p class="chat-preview"><?php echo substr($chat['last_message'], 0, 50); ?>...</p>
                                </div>
                                <span class="chat-time"><?php echo $chat['last_time'] ? (time() - strtotime($chat['last_time']) < 3600 ? 'sekarang' : date('H:i', strtotime($chat['last_time']))) : ''; ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; color: #999; padding: 30px;">Belum ada percakapan</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Chat Window -->
            <div class="chat-window">
                <div class="chat-empty-state">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="empty-icon">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    <p>Pilih percakapan untuk memulai chat</p>
                </div>
            </div>
        </div>
    </div>

    <script src="chat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
