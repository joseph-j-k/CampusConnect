<?php 
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
if(isset($_POST['btn_submit'])){
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	
	$teacherQuery="select * from tbl_teacher where teacher_email='".$email."' and teacher_password='".$password."'";
	$teacherdata=$con->query($teacherQuery);
	
	$AdminQuery="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$admindata=$con->query($AdminQuery);
	
	
	$StudentQuery="select * from tbl_student where student_email='".$email."' and student_password='".$password."'";
	$Studentdata=$con->query($StudentQuery);
	
	$ParentQuery="select * from tbl_parent where parent_email='".$email."' and parent_password='".$password."'";
	$Parentdata=$con->query($ParentQuery);
	
	
	if($teacherrow=$teacherdata->fetch_assoc())
	{
			$_SESSION['tid']=$teacherrow['teacher_id'];
			$_SESSION['tname']=$teacherrow['teacher_name'];
			header("Location:../Teacher/HomePage.php");
	}
	
	else if($adminrow=$admindata->fetch_assoc())
	{
	    $_SESSION['aid']=$adminrow['admin_id'];
		$_SESSION['aname']=$adminrow['admin_name'];	
		header("Location:../Admin/Dashboard.php");
	}

	else if($Studentrow=$Studentdata->fetch_assoc())
	{
	    $_SESSION['sid']=$Studentrow['student_id'];
		$_SESSION['sname']=$Studentrow['student_name'];	
		header("Location:../Student/HomePage.php");
	}
	else if($Parentrow=$Parentdata->fetch_assoc())
	{
	    $_SESSION['pid']=$Parentrow['parent_id'];
		$_SESSION['pname']=$Parentrow['parent_name'];	
		header("Location:../Parent/HomePage.php");
	}
	else
	{
		?>
        <script>
		alert("Invalid Login");
		window.location="Login.php";
		</script>
        <?php
	}

}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Login</title>
</head>

<body>
  
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Online Attendance</title>
</head>
<body style="
  margin: auto !important;
  padding: 0;
  background: linear-gradient(135deg, #4e73df, #1cc88a);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  height: 100vh;
  align-items: center;
  justify-content: center !important;
">

  <form id="form1" name="form1" method="post" action="" style="
    background-color: #fff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    box-sizing: border-box;
    margin-left: 560px;
  ">
    <h2 style="
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-size: 24px;
    ">Login to Presence+</h2>

    <!-- Email Field -->
    <div style="margin-bottom: 20px;">
      <label for="txt_email" style="display: block; font-weight: 600; margin-bottom: 6px;">Email</label>
      <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email" style="
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
      ">
    </div>

    <!-- Password Field -->
    <div style="margin-bottom: 25px;">
      <label for="txt_password" style="display: block; font-weight: 600; margin-bottom: 6px;">Password</label>
      <input type="password" name="txt_password" id="txt_password" required placeholder="Enter Password" style="
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
      ">
    </div>

    <!-- Buttons -->
    <div style="text-align: center;">
      <input type="submit" name="btn_submit" id="btn_submit" value="Login" style="
        background-color: #4e73df;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-right: 10px;
        transition: background-color 0.3s ease;
      ">
      <input type="reset" name="btn_clear" id="btn_clear" value="Clear" style="
        background-color: #e0e0e0;
        color: #333;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
      ">
    </div>
  </form>

</body>
</html>

</body>
</html>
<?php
include('Foot.php');

?>