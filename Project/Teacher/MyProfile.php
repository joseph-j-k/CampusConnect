<?php
include("Head.php");
include("../Assets/Connection/Connection.php");
session_start();
$selTeacher = "select * from tbl_teacher where teacher_id='" . $_SESSION['tid'] . "'";
$TeacherRow = $con->query($selTeacher);
$TeacherData = $TeacherRow->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MyProfile</title>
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

/* Input Fields */
input[type="text"], textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 8px;
  font-size: 15px;
  background: #f9f9fb;
  transition: all 0.3s ease-in-out;
}

input:focus, textarea:focus {
  border-color: #4e73df;
  background: #fff;
  box-shadow: 0 0 6px rgba(78,115,223,0.4);
  outline: none;
}

/* Buttons */
.btn {
  display: inline-block;
  padding: 10px 25px;
  border-radius: 6px;
  font-weight: bold;
  color: black;
  cursor: pointer;
  text-decoration: none;
  transition: 0.3s;
}

.btn-submit {
  background: #06BBCC;
  color: black;
  border: none;
}

.btn-submit:hover {
  background: #06BBCC;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(78,115,223,0.3);
  color: black;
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

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Custom Styles for Profile */
.profile-image {
  display: block;
  margin: 0 auto 20px;
  border-radius: 50%;
  object-fit: cover;
}

.profile-links {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 20px;
}

.profile-links a {
  color: #4e73df;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s ease;
}

.profile-links a:hover {
  color: #375ab7;
}
</style>
</head>
<body>

<div class="profile-card">
  <h2>📋 My Profile</h2>
  <form id="form1" name="form1" method="post" action="">
    <img src="../Assets/File/Teacher/<?php echo $TeacherData['teacher_photo'] ?>" width="150" height="150" class="profile-image" />
    <table class="complaint-table">
      <tr>
        <th>Name</th>
        <td><?php echo $TeacherData['teacher_name'] ?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td><?php echo $TeacherData['teacher_email'] ?></td>
      </tr>
      <tr>
        <th>Address</th>
        <td><?php echo $TeacherData['teacher_address'] ?></td>
      </tr>
      <tr>
        <th>Contact</th>
        <td><?php echo $TeacherData['teacher_contact'] ?></td>
      </tr>
    </table>
    <div class="profile-links">
      <a href="EditProfile.php" class="btn btn-submit">Edit Profile</a>
      <a href="ChangePassword.php" class="btn btn-submit">Change Password</a>
    </div>
  </form>
</div>

</body>
</html>
<?php include("Foot.php"); ?>