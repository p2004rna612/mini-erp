<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "minierp");

$username = $_GET['username'] ?? '';
if (!$username) {
    echo json_encode([]);
    exit;
}

/* ---------- STEP 1: detect academic year from USN ---------- */
/*
Example:
4PP25 -> 1st year
4PP24 -> 2nd year
4PP23 -> 3rd year
4PP22 -> 4th year
*/

$batch = intval(substr($username, 3, 2)); // gets 25,24,23...
$currentBatch = 25; // change this every academic year (2025-26)

$studentYear = ($currentBatch - $batch) + 1;
if ($studentYear < 1) $studentYear = 1;
if ($studentYear > 4) $studentYear = 4;

/* max semester allowed */
$maxSemAllowed = $studentYear * 2;

/* ---------- STEP 2: fetch records ---------- */
$sql = "
SELECT 
    subject,
    internal1,
    internal2,
    internal3,
    attendance,
    semester
FROM student_records
WHERE username = '$username'
ORDER BY semester+0
";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $sem = intval($row['semester']);

    /* ---------- STEP 3: hide marks beyond allowed semester ---------- */
    if ($sem > $maxSemAllowed) {
        $row['internal1'] = "";
        $row['internal2'] = "";
        $row['internal3'] = "";
        $row['attendance'] = "";
        $row['total'] = "";
    } else {
        $row['total'] = 
            intval($row['internal1']) +
            intval($row['internal2']) +
            intval($row['internal3']);
    }

    $data[] = $row;
}

echo json_encode($data);
