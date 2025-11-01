<?php
include("../Assets/Connection/Connection.php");
session_start();
$selparent="select * from tbl_parent where parent_id='".$_SESSION['pid']."' ";
$parentRow=$con->query($selparent);
$parentData=$parentRow->fetch_assoc();

if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	
	$upQry="update tbl_parent set parent_name='".$name."',parent_email='".$email."',parent_address='".$address."',parent_contact='".$contact."' where parent_id='".$_SESSION['pid']."'";
	if($con->query($upQry))
	{
		?>
        <script>
		alert("Updated");
		window.location="MyProfile.php";
		</script>
        <?php
	}
}
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Parent Edit Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" required value="<?php echo $parentData['parent_name'] ?>" placeholder="Enter Name"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" required value="<?php echo $parentData['parent_email'] ?>" placeholder="Enter Email"/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" required cols="45" rows="5"><?php echo $parentData['parent_address'] ?></textarea></td>
    </tr>
    <tr>
      <td height="38">Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" required value="<?php echo $parentData['parent_contact'] ?>" placeholder="Enter Contact"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>