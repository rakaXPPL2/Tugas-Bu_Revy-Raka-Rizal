<?php
include 'config.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$task_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get task details
$query = "SELECT * FROM tasks WHERE id = $task_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Task not found']);
    exit;
}

$task = mysqli_fetch_assoc($result);

// Check if user has access (must be in the same class)
$user = getUserData($user_id);
if ($user['kelas'] !== $task['kelas'] && $role !== 'guru') {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Format deadline
$deadline_time = strtotime($task['deadline']);
$now = time();
$diff_days = ceil(($deadline_time - $now) / (60 * 60 * 24));

if ($diff_days < 0) {
    $deadline_display = 'Expired - ' . date('H:i', $deadline_time);
    $urgent = true;
} elseif ($diff_days == 0) {
    $deadline_display = 'Hari ini, ' . date('H:i', $deadline_time);
    $urgent = true;
} elseif ($diff_days == 1) {
    $deadline_display = 'Besok, ' . date('H:i', $deadline_time);
    $urgent = false;
} else {
    $deadline_display = $diff_days . ' hari lagi, ' . date('H:i', $deadline_time);
    $urgent = false;
}

// Get submission status for student
$submission_status = null;
if ($role === 'murid') {
    $query_submission = "SELECT status FROM task_submissions WHERE task_id = $task_id AND murid_id = $user_id";
    $result_submission = mysqli_query($conn, $query_submission);
    if (mysqli_num_rows($result_submission) > 0) {
        $submission = mysqli_fetch_assoc($result_submission);
        $submission_status = $submission['status'];
    }
}

$response = [
    'success' => true,
    'task' => [
        'id' => $task['id'],
        'judul' => $task['judul'],
        'kelas' => $task['kelas'],
        'deskripsi' => nl2br($task['deskripsi']),
        'foto_instruksi' => $task['foto_instruksi'],
        'deadline' => $task['deadline'],
        'deadline_display' => $deadline_display,
        'urgent' => $urgent,
        'tipe_tugas' => $task['tipe_tugas'],
        'submission_status' => $submission_status
    ]
];

header('Content-Type: application/json');
echo json_encode($response);
?>
