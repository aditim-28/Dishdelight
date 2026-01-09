<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$recipe_id = isset($data['recipe_id']) ? intval($data['recipe_id']) : 0;

if (empty($recipe_id)) {
    echo json_encode(['success' => false, 'message' => 'Recipe ID required']);
    exit;
}

// Accept session or explicit user_id for compatibility
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
} elseif (isset($data['user_id'])) {
    $user_id = intval($data['user_id']);
}

if (empty($user_id)) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$delete_sql = 'DELETE FROM user_favorites WHERE user_id = ? AND recipe_id = ?';
$stmt = mysqli_prepare($conn, $delete_sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . mysqli_error($conn)]);
    mysqli_close($conn);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ii', $user_id, $recipe_id);
mysqli_stmt_execute($stmt);

$affected = mysqli_stmt_affected_rows($stmt);

if ($affected > 0) {
    echo json_encode(['success' => true, 'message' => 'Recipe removed from saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Recipe was not saved or already removed']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>