<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
$selStudent="select * from tbl_student s inner join tbl_class c on c.class_id = s.class_id inner join tbl_course co on co.course_id = c.course_id inner join tbl_department d on d.department_id = co.department_id where student_id='".$_SESSION['sid']."' ";
$StudentRow=$con->query($selStudent);
$StudentData=$StudentRow->fetch_assoc();
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student MyProfile</title>
</head>

<body><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile - Student</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5;">

  <!-- Profile Card -->
  <div style="
    max-width: 800px;
    margin: 50px auto;
    padding: 40px;
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.07);
  ">

    <!-- Header -->
    <h2 style="text-align: center; color: #2c3e50; margin-bottom: 30px;">👨‍🎓 Student Profile</h2>
    <hr style="margin: 20px 0;">

    <!-- Profile Info Grid -->
    <div style="display: grid; grid-template-columns: 1fr 2fr; row-gap: 20px; column-gap: 20px; font-size: 16px;">
      <div style="font-weight: bold; color: #555;">Name:</div>
      <div style="color: #333;"><?php echo $StudentData['student_name']; ?></div>

      <div style="font-weight: bold; color: #555;">Email:</div>
      <div style="color: #333;"><?php echo $StudentData['student_email']; ?></div>

      <div style="font-weight: bold; color: #555;">Department:</div>
      <div style="color: #333;"><?php echo $StudentData['department_name']; ?></div>

      <div style="font-weight: bold; color: #555;">Course:</div>
      <div style="color: #333;"><?php echo $StudentData['course_name']; ?></div>

      <div style="font-weight: bold; color: #555;">Gender:</div>
      <div style="color: #333;"><?php echo $StudentData['student_gender']; ?></div>

      <div style="font-weight: bold; color: #555;">Contact:</div>
      <div style="color: #333;"><?php echo $StudentData['student_contact']; ?></div>
    </div>

    <!-- Buttons -->
    <div style="text-align: center; margin-top: 40px;">
      <a href="EditProfile.php" style="
        display: inline-block;
        background-color: #4e73df;
        color: #fff;
        text-decoration: none;
        padding: 12px 30px;
        margin-right: 15px;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
      " onmouseover="this.style.backgroundColor='#375ab7'" onmouseout="this.style.backgroundColor='#4e73df'">Edit Profile</a>

      <a href="ChangePassword.php" style="
        display: inline-block;
        background-color: #f6c23e;
        color: #fff;
        text-decoration: none;
        padding: 12px 30px;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
      " onmouseover="this.style.backgroundColor='#e0a800'" onmouseout="this.style.backgroundColor='#f6c23e'">Change Password</a>
    </div>

  </div>
</body>
</html>
</form>
</body>
</html>
<?php
include('Foot.php');

?>