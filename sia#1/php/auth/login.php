<?php
header('Content-Type: application/json');
require '../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
if ($email === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Provide email and password']);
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

$stmt = $connection->prepare('
  SELECT c.cre_id, c.cre_password, s.stud_id, s.stud_fname, s.stud_lname
  FROM credential c
  JOIN student s ON c.stud_id = s.stud_id
  WHERE c.cre_email = ?
  LIMIT 1
');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['cre_password'])) {
    echo json_encode(['success' => false, 'message' => 'Incorrect email or password']);
    exit;
}

session_start();
session_regenerate_id(true);
$_SESSION['stud_id'] = $user['stud_id'];
$_SESSION['username'] = $email;
$_SESSION['fullname'] = $user['stud_fname'] . ' ' . $user['stud_lname'];

echo json_encode(['success' => true, 'message' => 'Logged in']);
