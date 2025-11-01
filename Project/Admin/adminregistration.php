 <?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_sub']))
{
	$hid=$_POST['hidden_id'];
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Password=$_POST['txt_pwd'];
	if($hid=="")
	{
		$insQry="insert into tbl_admin(admin_name,admin_email,admin_password) values ('".$Name."','".$Email."','".$Password."')";
		if($con->query($insQry))
		{
			?>
			<script>
			alert("Admin Inserted");
			window.location="adminregistration.php";
			</script>
			<?php
		}
	}
	else
	{
		$upQry="update tbl_admin set admin_name='".$Name."', admin_email='".$Email."', admin_password='".$Password."' where admin_id='".$hid."' ";
		if($con->query($upQry))
		{
			?>
			<script>
			alert("Updated");
			window.location="adminregistration.php";
			</script>
			<?php
		}
	}
		
}
if(isset($_GET['did']))
{
	$DelQry="delete from tbl_admin where admin_id='".$_GET['did']."' ";
	if($con->query($DelQry))
	{
		?>
		<script>
		alert("Deleted");
		window.location="adminregistration.php";
        </script>
        <?php
	}
}




$editid="";
$editname="";
$editemail="";
$editpassword="";
if(isset($_GET['eid']))
{
	$selqry="select * from tbl_admin where admin_id='".$_GET['eid']."'";
	$row=$con->query($selqry);
	$data=$row->fetch_assoc();
	$editid=$data['admin_id'];
	$editname=$data['admin_name'];
	$editemail=$data['admin_email'];
	$editpassword=$data['admin_password'];
	
}



?>








 













<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AdminRegistration</title>
</head>

<body>
<h1 align="center">Admin Registration</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
         <input type="hidden" name="hidden_id" id="hidden_id" value="<?php echo $editid ?>" />
       <input type="text" name="txt_name" id="txt_name" required value="<?php echo $editname ?>" placeholder="Enter Name"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
       <input type="email" name="txt_email" id="txt_email" required value="<?php echo $editemail ?>" placeholder="Enter Email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pwd"></label>
      <input type="password" name="txt_pwd" id="txt_pwd"  required="required" value="<?php echo $editpassword ?>" placeholder="Enter Password"   /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_sub" id="btn_sub" value="Submit" />
      </div></td>
    </tr>
  </table>
  <br />
<table width="200" border="1" align="center">
  <tr>
    <td>Sl.No</td>
    <td>Registration</td>
    <td>email</td>
    <td>password</td>
    <td>Action</td>
  </tr>
  <?php
  $selQry="select * from tbl_admin";
  $row=$con->query($selQry);
  $i=0;
  while($data=$row->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['admin_name']?></td>
	    <td><?php echo $data['admin_email']?></td>
        <td><?php echo $data['admin_password']?></td>
        <td>
        <a href="adminregistration.php?did=<?php echo $data['admin_id']?>">Delete</a>
        <a href="adminregistration.php?eid=<?php echo $data['admin_id']?>">Edit</a>
        </td>
  </tr>
  <?php
  }
	  ?>
</table>
</form>
</body>
</html>