<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$day=$_POST['txt_day'];
	$insQry="insert into tbl_day (day_name) values ('".$day."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		window.location="day.php";
		</script>
        <?php
	}
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_day where day_id='".$_GET['Did']."' ";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="day.php";
		</script>
        <?php
	}
}
?>









<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Day</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Day</td>
      <td><label for="txt_day"></label>
      <input type="text" name="txt_day" id="txt_day" required placeholder="Enter Day" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SL.no</td>
      <td>Day</td>
      <td>Action</td>
    </tr>
      <?php
	$i=0;
	$selQry="select * from tbl_day";
	$selRow=$con->query($selQry);
	while($selData=$selRow->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selData['day_name']?></td>
      <td><a href="day.php?Did=<?php echo $selData['day_id'] ?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
   
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>