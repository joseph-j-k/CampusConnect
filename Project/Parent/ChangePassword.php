<?php
include("../Assets/Connection/Connection.php");
session_start();
$selparent="select * from tbl_parent where parent_id='".$_SESSION['pid']."' ";
$parentRow=$con->query($selparent);
$parentData=$parentRow->fetch_assoc();
$current=$parentData['parent_password'];

if(isset($_POST['btn_submit']))
{
	$old=$_POST['txt_old'];
	$new=$_POST['txt_new'];
	$retye=$_POST['txt_retype'];
	
	if($current==$old)
	{
		if($new==$retye)
		{
			$upQry="update tbl_parent set parent_password='".$new."' where parent_id='".$_SESSION['pid']."' ";
			if($con->query($upQry))
			{
				?>
				<script>
				alert("Password Changed");
				window.location="../Guest/login.php";
				</script>
				<?php
			}
		}
		else
		{
			?>
			<script>
            alert("Password Mismatch");
            window.location="ChangePassword.php";
            </script>
            <?php
		}
	}
	else
	{
		?>
        <script>
		alert("Invalid Password");
		window.location="ChangePassword.php";
		</script>
        <?php
	}
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Old Password</td>
      <td><label for="txt_old"></label>
      <input type="password" name="txt_old" id="txt_old" required="required" placeholder="Enter Old Password" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_new"></label>
      <input type="password" name="txt_new" id="txt_new" required="required"  placeholder="Enter New Password"/></td>
    </tr>
    <tr>
      <td>Retype Password</td>
      <td><label for="txt_retype"></label>
      <input type="password" name="txt_retype" id="txt_retype" required="required" placeholder="Re-Enter "/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>