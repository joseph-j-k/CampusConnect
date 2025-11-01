<?php 
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=ut<a href="Academicyear.php">
<title>Admin Home</title>
</head>

<body>
<form id="form1" name="form1" method="POST" action="">
<table width="200" border="1">
Hi <?php echo $_SESSION['aname'] ?>
<tr>
<td><a href="Academicyear.php">Academic Year</a></td>
</tr>
<tr>
<td><a href="TeacherRegistration.php">Teacher Registration</a></td>
</tr>
<tr>
<td><a href="Subject.php">Subject</a></td>
</tr>
<tr>
<td><a href="Semester.php">Semester</a></td>
</tr>
<tr>
<td><a href="ViewComplaint.php">Complaint</a></td>
</tr>
<tr>
<td><a href="ViewFeedback.php">View Feedback</a></td>
</tr>
<tr>
<td><a href="Department.php">Department</a></td>
</tr>
<tr>
<td><a href="ViewTeacher.php">View Teacher</a></td>
</tr>
<tr>
<td><a href="course.php">Course</a></td>
</tr>
<tr>
<td><a href="TimeTable.php">Timetable</a></td>
</tr>
<tr>
<td><a href="../Logout.php">Logout</a></td>
</tr>
</table>
</form>
</body>
</html>