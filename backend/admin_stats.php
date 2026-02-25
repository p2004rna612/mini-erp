<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";

$total_students = $conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'];

$collected = $conn->query("SELECT SUM(paid_amount) AS s FROM student_fees")->fetch_assoc()['s'];
$pending = $conn->query("SELECT SUM(balance) AS s FROM student_fees")->fetch_assoc()['s'];

$paid_count = $conn->query("SELECT COUNT(*) AS c FROM student_fees WHERE status='Paid'")->fetch_assoc()['c'];
$pending_count = $conn->query("SELECT COUNT(*) AS c FROM student_fees WHERE status!='Paid'")->fetch_assoc()['c'];

$paid_percent = round(($paid_count / ($paid_count + $pending_count)) * 100);

echo json_encode([
  "total_students" => $total_students,
  "collected" => $collected,
  "pending" => $pending,
  "paid_percent" => $paid_percent,
  "paid_count" => $paid_count,
  "pending_count" => $pending_count
]);
