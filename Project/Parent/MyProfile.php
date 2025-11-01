<?php
include("../Assets/Connection/Connection.php");
session_start();
$selparent="select * from tbl_parent where parent_id='".$_SESSION['pid']."' ";
$parentRow=$con->query($selparent);
$parentData=$parentRow->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>parent MyProfile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><?php echo $parentData['parent_name'] ?></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><?php echo $parentData['parent_email'] ?></td>
  </tr>
  <tr>
    <td>Address</td>
    <td><?php echo $parentData['parent_address'] ?></td>
  </tr>
  <tr>
    <td>Contact</td>
    <td><?php echo $parentData['parent_contact'] ?></td>
  </tr>
  <tr>
    <td><a href="EditProfile.php">Edit Profile</a></td>
    <td><a href="ChangePassword.php">Change Password</a></td>
  </tr>
</table>

</form>
</body>
</html>