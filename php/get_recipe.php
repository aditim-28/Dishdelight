<?php
require_once 'config.php';

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Recipe ID required']);
    exit;
}

$sql = "SELECT * FROM recipes WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($recipe = mysqli_fetch_assoc($result)) {
    echo json_encode(['success' => true, 'recipe' => $recipe]);
} else {
    echo json_encode(['success' => false, 'message' => 'Recipe not found']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
