<?php
require_once __DIR__ . '/../../include/db.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? '1';

if (!ctype_digit($id)) {
    http_response_code(400);
    echo json_encode([
        'error' => "SQLSTATE[22018]: invalid integer literal for reports.id: $id",
        'note' => 'Rejected before query execution.'
    ]);
    exit;
}

$stmt = db()->prepare('SELECT id, title, summary FROM reports WHERE id = ?');
$reportId = (int) $id;
$stmt->bind_param('i', $reportId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    http_response_code(404);
    echo json_encode(['error' => 'report not found']);
    exit;
}

echo json_encode($row);
?>
