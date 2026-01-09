<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Accept session or explicit user_id for compatibility
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
} else {
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['user_id'])) {
        $user_id = intval($input['user_id']);
    }
}

if (empty($user_id)) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$delete_sql = 'DELETE FROM user_recipe_views WHERE user_id = ?';
$stmt = mysqli_prepare($conn, $delete_sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . mysqli_error($conn)]);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);

$affected = mysqli_stmt_affected_rows($stmt);

echo json_encode(['success' => true, 'message' => 'Recent views cleared', 'deleted' => $affected]);

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>