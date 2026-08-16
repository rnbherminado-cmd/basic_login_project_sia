<?php
header('Content-Type: application/json');
require '../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$fname = trim($input['fname'] ?? '');
$mname = trim($input['mname'] ?? '');
$lname = trim($input['lname'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if ($fname === '' || $lname === '' || $email === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'First name, last name, email, and password are required']);
    exit;
}

// Validate email format
if (strpos($email, '@') === false) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate password length
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}

// Check if email exists
$stmt = $connection->prepare('SELECT cre_id FROM credential WHERE cre_email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->fetch_assoc()) {
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    exit;
}

// Insert into student table
$studentStmt = $connection->prepare('INSERT INTO student (stud_fname, stud_mname, stud_lname) VALUES (?, ?, ?)');
$studentStmt->bind_param('sss', $fname, $mname, $lname);
$studentStmt->execute();
$stud_id = $connection->insert_id;

// Insert into credential table
$hash = password_hash($password, PASSWORD_DEFAULT);
$credStmt = $connection->prepare('INSERT INTO credential (cre_email, cre_password, stud_id) VALUES (?, ?, ?)');
$credStmt->bind_param('ssi', $email, $hash, $stud_id);
$credStmt->execute();

echo json_encode(['success' => true, 'message' => 'Account created']);
