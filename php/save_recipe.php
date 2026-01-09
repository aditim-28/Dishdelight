<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Read input
$data = json_decode(file_get_contents('php://input'), true);
$recipe_id = isset($data['recipe_id']) ? intval($data['recipe_id']) : 0;

// Accept session or explicit user_id for compatibility with frontend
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

if (empty($recipe_id)) {
    echo json_encode(['success' => false, 'message' => 'Recipe ID required']);
    exit;
}

// Check if already saved
$check_sql = "SELECT id FROM user_favorites WHERE user_id = ? AND recipe_id = ?";
$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, 'ii', $user_id, $recipe_id);
mysqli_stmt_execute($stmt);
$check_result = mysqli_stmt_get_result($stmt);

if (mysqli_fetch_assoc($check_result)) {
    echo json_encode(['success' => false, 'message' => 'Recipe already saved']);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}
mysqli_stmt_close($stmt);

// Save recipe
$insert_sql = "INSERT INTO user_favorites (user_id, recipe_id) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $insert_sql);
mysqli_stmt_bind_param($stmt, 'ii', $user_id, $recipe_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Recipe saved successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save recipe: ' . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
