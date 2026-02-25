<?php
include "db.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Accept both JSON and FormData
$data = json_decode(file_get_contents("php://input"), true);

$username = $_POST['username'] ?? ($data['username'] ?? '');
$password = $_POST['password'] ?? ($data['password'] ?? '');
$role     = $_POST['role'] ?? ($data['role'] ?? '');

if (!$username || !$password || !$role) {
    echo json_encode(["status" => "fail", "message" => "Missing fields"]);
    exit;
}

/* ================= ADMIN / FACULTY ================= */
if ($role === "admin" || $role === "faculty") {

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=? AND role=?");
    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        echo json_encode([
            "status" => "success",
            "role" => $role,
            "username" => $username
        ]);
    } else {
        echo json_encode(["status" => "fail"]);
    }
    exit;
}

/* ================= STUDENT ================= */
if ($role === "student") {

    // Student exists?
    $stmt = $conn->prepare("SELECT username FROM students WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    // Password = USN (for demo system)
    if ($res->num_rows === 1 && $password === $username) {
        echo json_encode([
            "status" => "success",
            "role" => "student",
            "username" => $username
        ]);
    } else {
        echo json_encode(["status" => "fail"]);
    }
    exit;
}

echo json_encode(["status" => "fail"]);
