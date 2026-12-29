<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'functions.php';

require_device_key();

$next = $conn->query("SELECT id, scheduled_at FROM medicine_routines WHERE is_taken = 0 ORDER BY scheduled_at ASC LIMIT 1")->fetch_assoc();
echo json_encode($next ?: ['status' => 'none']);
?>
