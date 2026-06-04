<?php
header('Content-Type: application/json');
include '../backend/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'get_contacts') {
    // Get contacts list untuk user
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    
    if ($role === 'guru') {
        $query = "SELECT DISTINCT u.id, u.nama, u.kelas, u.foto_profil,
            (SELECT pesan FROM chats WHERE (pengirim_id = u.id AND penerima_id = $user_id) 
             OR (pengirim_id = $user_id AND penerima_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_message,
            (SELECT created_at FROM chats WHERE (pengirim_id = u.id AND penerima_id = $user_id) 
             OR (pengirim_id = $user_id AND penerima_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_time
        FROM users u
        WHERE u.role = 'murid' AND (u.id IN 
            (SELECT pengirim_id FROM chats WHERE penerima_id = $user_id) OR 
            u.id IN (SELECT penerima_id FROM chats WHERE pengirim_id = $user_id))
        ORDER BY last_time DESC";
    } else {
        $query = "SELECT DISTINCT u.id, u.nama, u.kelas, u.foto_profil,
            (SELECT pesan FROM chats WHERE (pengirim_id = u.id AND penerima_id = $user_id) 
             OR (pengirim_id = $user_id AND penerima_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_message,
            (SELECT created_at FROM chats WHERE (pengirim_id = u.id AND penerima_id = $user_id) 
             OR (pengirim_id = $user_id AND penerima_id = u.id) 
             ORDER BY created_at DESC LIMIT 1) as last_time
        FROM users u
        WHERE u.role = 'guru' AND (u.id IN 
            (SELECT pengirim_id FROM chats WHERE penerima_id = $user_id) OR 
            u.id IN (SELECT penerima_id FROM chats WHERE pengirim_id = $user_id))
        ORDER BY last_time DESC";
    }
    
    $result = mysqli_query($conn, $query);
    $contacts = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $contacts]);
}

elseif ($action === 'get_messages') {
    // Get messages dengan contact tertentu
    $user_id = $_SESSION['user_id'];
    $contact_id = isset($_GET['contact_id']) ? intval($_GET['contact_id']) : 0;
    
    $query = "SELECT c.id, c.pengirim_id, c.penerima_id, c.pesan, c.created_at,
                u.nama, u.foto_profil
              FROM chats c
              LEFT JOIN users u ON c.pengirim_id = u.id
              WHERE (c.pengirim_id = $user_id AND c.penerima_id = $contact_id) 
                 OR (c.pengirim_id = $contact_id AND c.penerima_id = $user_id)
              ORDER BY c.created_at ASC";
    
    $result = mysqli_query($conn, $query);
    $messages = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $messages]);
}

elseif ($action === 'send_message') {
    // Send new message
    $user_id = $_SESSION['user_id'];
    $penerima_id = isset($_POST['penerima_id']) ? intval($_POST['penerima_id']) : 0;
    $pesan = isset($_POST['pesan']) ? $_POST['pesan'] : '';
    
    if (empty($pesan)) {
        echo json_encode(['status' => 'error', 'message' => 'Pesan tidak boleh kosong']);
        exit;
    }
    
    $pesan = mysqli_real_escape_string($conn, $pesan);
    
    $query = "INSERT INTO chats (pengirim_id, penerima_id, pesan, created_at) 
              VALUES ($user_id, $penerima_id, '$pesan', NOW())";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Pesan terkirim']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengirim pesan']);
    }
}

elseif ($action === 'get_unread_count') {
    // Get unread message count
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT COUNT(*) as count FROM chats WHERE penerima_id = $user_id";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    
    echo json_encode(['status' => 'success', 'unread' => $data['count']]);
}

?>
