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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $year = $_GET['year'] ?? '';
    $dept = $_GET['department'] ?? '';
    $status = $_GET['status'] ?? '';

    $where = "WHERE 1";
    if ($year) $where .= " AND year='$year'";
    if ($dept) $where .= " AND department='$dept'";
    if ($status) $where .= " AND status='$status'";

    $res = $conn->query("SELECT * FROM student_fees $where");

    $data = [];
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $paid = $_POST['paid_amount'];

    $conn->query("UPDATE student_fees SET paid_amount=$paid WHERE id=$id");

    $conn->query("UPDATE student_fees
        SET status =
        CASE
          WHEN paid_amount >= total_fee THEN 'Paid'
          WHEN paid_amount >= total_fee * 0.4 THEN 'Partial'
          ELSE 'Pending'
        END
    ");

    echo json_encode(["status" => "updated"]);
}
