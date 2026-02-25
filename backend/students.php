<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

// GET → Fetch all students
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM students");
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);
    exit;
}

// POST → Add student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO students (name, course) VALUES ('$name','$course')");
    echo json_encode(["status" => "added"]);
    exit;
}

// PUT → Update student
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents("php://input"), $data);

    $id = $data['id'];
    $name = $data['name'];
    $course = $data['course'];

    $conn->query("UPDATE students SET name='$name', course='$course' WHERE id=$id");
    echo json_encode(["status" => "updated"]);
    exit;
}

// DELETE → Delete student
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM students WHERE id=$id");
    echo json_encode(["status" => "deleted"]);
    exit;
}
?>
