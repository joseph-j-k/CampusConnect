<?php
include("../Assets/Connection/Connection.php");
include('Head.php');

// Ensure student login
if (!isset($_SESSION['sid'])) {
    ?>
    <script>
        alert("Please log in to view your attendance.");
        window.location = "Login.php";
    </script>
    <?php
    exit;
}

$student_id = $_SESSION['sid'];

// Get student details
$selStudent = "SELECT s.student_name, c.class_name, c.class_id 
               FROM tbl_student s 
               INNER JOIN tbl_class c ON s.class_id = c.class_id 
               WHERE s.student_id='$student_id'";
$resultStudent = $con->query($selStudent);
if (!$rowStudent = $resultStudent->fetch_assoc()) {
    echo "<p class='error'>Student not found.</p>";
    exit;
}
$student_name = $rowStudent['student_name'];
$class_id = $rowStudent['class_id'];
$class_name = $rowStudent['class_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Attendance</title>
<style>
/* Scoped styling - safe with Head/Footer */
body {
  background: linear-gradient(to right, #e3f2fd, #e8f0ff);
  font-family: 'Poppins', sans-serif;
}
.card {
  max-width: 900px;
  margin: 40px auto;
  padding: 25px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  animation: fadeInUp 0.6s ease-out;
}
.card h2 {
  text-align: center;
  margin-bottom: 15px;
  color: #2c3e50;
  font-weight: 600;
}
.card h3 {
  text-align: center;
  color: #3a3a3a;
  font-weight: 500;
}

/* Form */
.form-container {
  text-align: center;
  margin: 20px 0;
}
select, input[type="date"], input[type="submit"] {
  padding: 10px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 6px;
  margin: 5px;
  font-size: 14px;
}
input[type="submit"] {
  background: #4e73df;
  color: #fff;
  font-weight: bold;
  cursor: pointer;
  border: none;
  transition: all 0.3s;
}
input[type="submit"]:hover {
  background: #375ab7;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(78,115,223,0.3);
}

/* Table */
table {
  border-collapse: collapse;
  width: 100%;
  margin-top: 25px;
  font-size: 14px;
}
th, td {
  border: 1px solid #e2e6ea;
  padding: 10px;
  text-align: center;
}
th {
  background: #f8f9fc;
  color: #333;
  font-weight: 600;
}
tr:nth-child(even) {
  background: #f9fafc;
}

/* Status Badges */
.badge {
  padding: 5px 10px;
  border-radius: 6px;
  font-weight: bold;
  color: #fff;
}
.present {
  background: #28a745;
}
.absent {
  background: #dc3545;
}

/* Progress bar */
.progress-container {
  margin: 25px auto;
  width: 70%;
  background: #f1f1f1;
  border-radius: 20px;
  overflow: hidden;
}
.progress-bar {
  height: 24px;
  background: #4e73df;
  text-align: center;
  color: #fff;
  line-height: 24px;
  font-size: 13px;
  font-weight: bold;
}

/* Error */
.error {
  color: red;
  text-align: center;
  margin-top: 15px;
  font-weight: 500;
}

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(25px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
</head>
<body>

<div class="card">
  <h2>📊 Attendance Report</h2>
  <h3><?php echo $student_name; ?> (<?php echo $class_name; ?>)</h3>

  <div class="form-container">
    <form method="post" action="">
      <label for="semester_id">Semester:</label>
      <select name="semester_id" id="semester_id" required>
        <option value="">--Choose Semester--</option>
        <?php
        $selSemesters = "SELECT s.semester_id, s.semester_name 
                         FROM tbl_classsem cs 
                         INNER JOIN tbl_semester s ON cs.semester_id = s.semester_id 
                         WHERE cs.class_id='$class_id'";
        $resultSemesters = $con->query($selSemesters);
        while ($rowSem = $resultSemesters->fetch_assoc()) {
            echo "<option value='{$rowSem['semester_id']}'>{$rowSem['semester_name']}</option>";
        }
        ?>
      </select>
      <br>
      <label>From:</label>
      <input type="date" name="start_date" required>
      <label>To:</label>
      <input type="date" name="end_date" required>
      <input type="submit" name="btn_view" value="View Attendance">
    </form>
  </div>

  <?php
  if (isset($_POST['btn_view'])) {
      $semester_id = $_POST['semester_id'];
      $start_date = str_replace("-", "", $_POST['start_date']); // Convert to YYYYMMDD
      $end_date = str_replace("-", "", $_POST['end_date']);     // Convert to YYYYMMDD

      if ($start_date > $end_date) {
          echo '<p class="error">⚠️ Start date cannot be after end date.</p>';
      } else {
          $selAttendance = "SELECT attendance_date, attendance_hour, attendance_status
                            FROM tbl_attendance 
                            WHERE student_id='$student_id' 
                            AND semester_id='$semester_id' 
                            AND attendance_date BETWEEN '$start_date' AND '$end_date'
                            ORDER BY attendance_date, attendance_hour";
          $resultAttendance = $con->query($selAttendance);

          if ($resultAttendance->num_rows > 0) {
              $hours = [
                  '1' => '9:30–10:30',
                  '2' => '10:30–11:30',
                  '3' => '11:45–12:45',
                  '4' => '12:45–1:45',
                  '5' => '1:45–2:30',
                  '6' => '2:30–3:30'
              ];
              $total = 0;
              $present = 0;
              echo "<table>";
              echo "<tr><th>Date</th><th>Hour</th><th>Status</th></tr>";
              while ($row = $resultAttendance->fetch_assoc()) {
                  $status = $row['attendance_status'];
                  if ($status == '1') {
                      $statusLabel = "<span class='badge present'>Present</span>";
                      $present++;
                  } else {
                      $statusLabel = "<span class='badge absent'>Absent</span>";
                  }

                  $dateObj = DateTime::createFromFormat('Ymd', $row['attendance_date']);
                  $formatted_date = $dateObj ? $dateObj->format('d-m-Y') : $row['attendance_date'];
                  $hour_display = isset($hours[$row['attendance_hour']]) ? $hours[$row['attendance_hour']] : $row['attendance_hour'];

                  echo "<tr>";
                  echo "<td>$formatted_date</td>";
                  echo "<td>$hour_display</td>";
                  echo "<td>$statusLabel</td>";
                  echo "</tr>";
                  $total++;
              }
              echo "</table>";

              $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
              echo "<h3 align='center'>Overall Attendance: $percentage%</h3>";
              echo "<div class='progress-container'><div class='progress-bar' style='width:{$percentage}%'>{$percentage}%</div></div>";
          } else {
              echo "<p class='error'>No attendance records found for the selected period.</p>";
          }
      }
  }
  ?>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
