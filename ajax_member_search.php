<?php
require_once "includes/db.php";
require_once "includes/auth.php";
requireLogin();

$keyword = trim($_GET["q"] ?? "");

if (strlen($keyword) < 1) {
    echo json_encode([]);
    exit;
}

$like = "%" . $keyword . "%";
$stmt = $conn->prepare("
    SELECT m.member_id, u.full_name, u.email
    FROM members m
    JOIN users u ON m.user_id = u.user_id
    WHERE u.full_name LIKE ?
    ORDER BY u.full_name
    LIMIT 10
");
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();

$members = [];
while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

header("Content-Type: application/json");
echo json_encode($members);
$stmt->close();
?>
