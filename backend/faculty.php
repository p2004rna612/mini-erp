<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$username = $_GET['username'] ?? "";

// Step 1: get faculty department + subject
$info = $conn->query("SELECT * FROM faculty_info WHERE username='$username'");
$f = $info->fetch_assoc();

if (!$f) {
    echo json_encode(["subject" => null, "students" => []]);
    exit;
}

$department = $f['department'];
$subject = $f['subject'];


// ================== GET students ==================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $result = $conn->query("
        SELECT * FROM student_records 
        WHERE department='$department' 
        AND subject='$subject'
        ORDER BY username
    ");

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode([
        "subject" => $subject,
        "students" => $students
    ]);
    exit;
}


// ================== UPDATE marks ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $i1 = $_POST['internal1'];
    $i2 = $_POST['internal2'];
    $i3 = $_POST['internal3'];
    $att = $_POST['attendance'];

    $conn->query("
        UPDATE student_records 
        SET internal1='$i1', internal2='$i2', internal3='$i3', attendance='$att'
        WHERE id='$id'
    ");

    echo json_encode(["status" => "updated"]);
    exit;
}


// ================== DELETE record ==================
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM student_records WHERE id='$id'");
    echo json_encode(["status" => "deleted"]);
}
?>
