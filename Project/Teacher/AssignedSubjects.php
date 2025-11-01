<?php
include('Head.php');
include("../Assets/Connection/Connection.php");
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Assigned Subjects</title>
<style>
/* Card */
.profile-card {
  max-width: 800px;
  margin: 40px auto;
  padding: 30px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  animation: fadeInUp 0.6s ease-out;
}

/* Header */
.profile-card h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #2c3e50;
}

/* Table */
.table-container {
  margin-top: 20px;
  overflow-x: auto;
}

.complaint-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.complaint-table th, .complaint-table td {
  padding: 12px;
  border: 1px solid #e2e6ea;
  text-align: center;
}

.complaint-table th {
  background: #f8f9fc;
  color: #333;
  font-weight: bold;
}

.complaint-table tr:nth-child(even) {
  background: #f9fafc;
}

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
</head>
<body>

<div class="profile-card table-container">
  <h2>📚 Assigned Subjects</h2>
  <?php
  $i = 0;
  $selqry = "SELECT * FROM tbl_assignsubject a 
             INNER JOIN tbl_semester s ON s.semester_id = a.semester_id 
             INNER JOIN tbl_subject su ON su.subject_id = a.subject_id 
             WHERE a.teacher_id='" . $_SESSION['tid'] . "'";
  $res = $con->query($selqry);
  if ($res->num_rows > 0) {
  ?>
    <table class="complaint-table">
      <tr>
        <th>Sl.No</th>
        <th>Semester</th>
        <th>Subject</th>
      </tr>
      <?php
      while ($data = $res->fetch_assoc()) {
          $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo htmlspecialchars($data['semester_name']); ?></td>
        <td><?php echo htmlspecialchars($data['subject_name']); ?></td>
      </tr>
      <?php
      }
      ?>
    </table>
  <?php
  } else {
      echo '<p style="text-align: center; color: #2c3e50;">No subjects assigned.</p>';
  }
  ?>
</div>

</body>
</html>
<?php
include('Foot.php');
?>