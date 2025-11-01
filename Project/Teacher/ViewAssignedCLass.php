<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

$teacher_id = $_SESSION['tid']; 

$sql = "SELECT *
        FROM tbl_class c
        JOIN tbl_classsem cs ON c.class_id = cs.class_id
        JOIN tbl_semester s ON cs.semester_id = s.semester_id
        WHERE c.teacher_id = '$teacher_id'";

$res = $con->query($sql);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Assigned Classes</title>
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

/* Complaint Table */
.table-container {
  margin-top: 40px;
  overflow-x: auto;
}

.complaint-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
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

/* Action Links */
.action-links a {
  color: #4e73df;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s ease;
  padding: 5px 10px;
  border-radius: 4px;
  display: inline-block;
}

.action-links a:hover {
  color: #fff;
  background: #4e73df;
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
  <h2>📚 Your Assigned Classes</h2>
  <table class="complaint-table">
    <tr>
      <th>Class</th>
      <th>Semester</th>
      <th>Action</th>
    </tr>
    <?php while($row = $res->fetch_assoc()){ ?>
    <tr>
      <td><?php echo htmlspecialchars($row['class_name']); ?></td>
      <td><?php echo htmlspecialchars($row['semester_name']); ?></td>
      <td class="action-links">
        <a href="StudentRegistration.php?class_id=<?php echo $row['class_id']; ?>">Add Students</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>

<?php include("Foot.php"); ?>