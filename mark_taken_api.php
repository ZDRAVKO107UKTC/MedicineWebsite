<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'functions.php';

require_device_key();

if (!isset($_POST['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
    exit();
}

$conn->execute_query(
    "UPDATE medicine_routines SET is_taken = 1, taken_at = ?, status = 'taken' WHERE id = ?",
    [date('Y-m-d H:i:s'), (int)$_POST['id']]
);
echo json_encode(['status' => 'ok', 'message' => 'Updated']);
