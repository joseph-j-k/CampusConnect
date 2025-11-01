<?php
include("../assets/connection/connection.php");
if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_period'];
	$Duration=$_POST['txt_duration'];
	
$insQry="insert into tbl_period(period_name,period_duration) values ('".$Name."','".$Duration."')";
	if($con->query($insQry))
{
		?>
        <script>
		alert("Inserted");
		window.location="period.php";
		</script>
        <?php
	}
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_period where period_id='".$_GET['Did']."' ";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="period.php";
		</script>
        <?php
	}
}
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Period</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Period</td>
      <td><label for="txt_period"></label>
      <input type="text" name="txt_period" id="txt_period" required placeholder="Enter Period" /></td>
    </tr>
     <tr>
      <td>Duration</td>
      <td><label for="txt_duration"></label>
      <input type="text" name="txt_duration" id="txt_duration" required placeholder="Enter Duration" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>Period</td>
      <td>Duration</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_period";
	$selRow=$con->query($selQry);
	while($selData=$selRow->fetch_assoc())
	{
		$i++;
		
		
	
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selData['period_name'] ?></td>
      <td><?php echo $selData['period_duration'] ?></td>
      <td> <a href="Period.php?Did=<?php echo $selData['period_id'] ?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</form>
</body>
</html>