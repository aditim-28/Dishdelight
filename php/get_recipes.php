<?php
require_once 'config.php';

header('Content-Type: application/json');

// Get all recipes with optional filters
$cuisine = isset($_GET['cuisine']) ? mysqli_real_escape_string($conn, $_GET['cuisine']) : '';
$dietary = isset($_GET['dietary']) ? mysqli_real_escape_string($conn, $_GET['dietary']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$time = isset($_GET['time']) ? intval($_GET['time']) : 0;

// Build MySQL query
$where = [];
$params = [];

if (!empty($cuisine)) {
    $where[] = "cuisine LIKE '%" . $cuisine . "%'";
}

if (!empty($dietary)) {
    $where[] = "dietary_tags LIKE '%" . $dietary . "%'";
}

if (!empty($search)) {
    $where[] = "(title LIKE '%" . $search . "%' OR description LIKE '%" . $search . "%' OR tags LIKE '%" . $search . "%')";
}

if ($time > 0) {
    $where[] = "total_time <= " . $time;
}

$sql = "SELECT * FROM recipes";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
// Order: vegan first, then vegetarian, then others, then by title
$sql .= " ORDER BY 
    CASE 
        WHEN dietary_tags LIKE '%vegan%' THEN 1
        WHEN dietary_tags LIKE '%vegetarian%' THEN 2
        ELSE 3
    END,
    title ASC";

$result = mysqli_query($conn, $sql);

if ($result) {
    $recipes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $recipes[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'recipes' => $recipes,
        'count' => count($recipes)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching recipes: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>
