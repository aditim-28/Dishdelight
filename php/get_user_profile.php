<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

// Support both session-auth and explicit user_id param for compatibility with frontend
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
} elseif (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
}

if (empty($user_id)) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get user info
$user_sql = "SELECT id, name, email, created_at FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    mysqli_close($conn);
    exit;
}

// Get saved recipes
$saved_sql = "SELECT r.* FROM recipes r 
              INNER JOIN user_favorites uf ON r.id = uf.recipe_id 
              WHERE uf.user_id = ? 
              ORDER BY uf.saved_at DESC";
$stmt = mysqli_prepare($conn, $saved_sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$saved_result = mysqli_stmt_get_result($stmt);

$saved_recipes = [];
while ($recipe = mysqli_fetch_assoc($saved_result)) {
    $saved_recipes[] = $recipe;
}
mysqli_stmt_close($stmt);

// Get viewed recipes
$viewed_sql = "SELECT r.* FROM recipes r 
               INNER JOIN user_recipe_views urv ON r.id = urv.recipe_id 
               WHERE urv.user_id = ? 
               ORDER BY urv.viewed_at DESC 
               LIMIT 10";
$stmt = mysqli_prepare($conn, $viewed_sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$viewed_result = mysqli_stmt_get_result($stmt);

$viewed_recipes = [];
while ($recipe = mysqli_fetch_assoc($viewed_result)) {
    $viewed_recipes[] = $recipe;
}
mysqli_stmt_close($stmt);

// Stats summary for UI
$stats = [
    'total_saved' => count($saved_recipes),
    'total_viewed' => count($viewed_recipes)
];

echo json_encode([
    'success' => true,
    'user' => $user,
    'stats' => $stats,
    'saved_recipes' => $saved_recipes,
    'viewed_recipes' => $viewed_recipes
]);

mysqli_close($conn);
?>
