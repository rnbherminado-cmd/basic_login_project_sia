<?php
session_start();
if (empty($_SESSION['stud_id'])) {
  header('Location: ../html/index.html');
  exit;
}

require 'config/db.php';

// Fetch student info
$stmt = $connection->prepare('
  SELECT stud_id, stud_fname, stud_mname, stud_lname
  FROM student
  WHERE stud_id = ?
');
$stmt->bind_param('i', $_SESSION['stud_id']);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
  session_destroy();
  header('Location: ../html/index.html');
  exit;
}

// Fetch student's subjects and schedule
$infoStmt = $connection->prepare('
  SELECT info_id, info_yearLvl, info_sub, info_time, info_course
  FROM information
  WHERE stud_id = ?
  ORDER BY info_time
');
$infoStmt->bind_param('i', $_SESSION['stud_id']);
$infoStmt->execute();
$infoResult = $infoStmt->get_result();
$courses = [];
while ($row = $infoResult->fetch_assoc()) {
  $courses[] = $row;
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Student Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f7fb;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #0b3b66;
      margin: 0 0 30px;
      border-bottom: 2px solid #0b74d1;
      padding-bottom: 10px;
    }

    .student-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 30px;
    }

    .info-card {
      background: #f0f5fa;
      padding: 15px;
      border-radius: 8px;
    }

    .label {
      font-weight: bold;
      color: #334155;
      font-size: 12px;
      text-transform: uppercase;
    }

    .value {
      font-size: 16px;
      color: #0b3b66;
      margin: 8px 0;
    }

    h2 {
      color: #0b3b66;
      margin-top: 30px;
      border-bottom: 2px solid #0b74d1;
      padding-bottom: 10px;
    }

    .schedule-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .schedule-table th {
      background: #0b74d1;
      color: white;
      padding: 12px;
      text-align: left;
    }

    .schedule-table td {
      padding: 12px;
      border-bottom: 1px solid #e6eef8;
    }

    .schedule-table tr:hover {
      background: #f9fbfd;
    }

    .logout {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #d9534f;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }

    .logout:hover {
      background: #c9302c;
    }

    .empty {
      color: #666;
      font-style: italic;
      padding: 20px;
      text-align: center;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($student['stud_fname'] . ' ' . $student['stud_lname']); ?>!</h1>

    <div class="student-info">
      <div class="info-card">
        <div class="label">Student ID</div>
        <div class="value"><?php echo $student['stud_id']; ?></div>
      </div>

      <div class="info-card">
        <div class="label">Username</div>
        <div class="value"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
      </div>

      <div class="info-card">
        <div class="label">Full Name</div>
        <div class="value">
          <?php
          $fullname = $student['stud_fname'];
          if ($student['stud_mname']) $fullname .= ' ' . $student['stud_mname'];
          $fullname .= ' ' . $student['stud_lname'];
          echo htmlspecialchars($fullname);
          ?>
        </div>
      </div>
    </div>

    <h2>Enrolled Subjects & Schedule</h2>
    <?php if (count($courses) > 0): ?>
      <table class="schedule-table">
        <thead>
          <tr>
            <th>Year Level</th>
            <th>Subject</th>
            <th>Time</th>
            <th>Course</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($courses as $course): ?>
            <tr>
              <td><?php echo $course['info_yearLvl']; ?> Year</td>
              <td><?php echo htmlspecialchars($course['info_sub']); ?></td>
              <td><?php echo htmlspecialchars($course['info_time']); ?></td>
              <td><?php echo htmlspecialchars($course['info_course']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="empty">No enrolled subjects yet.</div>
    <?php endif; ?>

    <a href="auth/logout.php" class="logout">Sign Out</a>
  </div>
</body>

</html>