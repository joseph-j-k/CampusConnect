<?php
include("../assets/connection/connection.php");
if(isset($_POST['btn_submit']))
{
	$course=$_POST['sel_course'];
	$class=$_POST['txt_class'];
	
	
	
	
	
	$insQry="insert into tbl_class (class_name,course_id) value ('".$class."','".$course."')";
if($con->query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		window.location="Class.php";
		</script>
        <?php
	}
}if(isset($_GET['Did']))
{
	$delQry="delete from tbl_class where class_id='".$_GET['Did']."' ";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Class.php";
		</script>
        <?php
	}
}
?>











<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Class</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Department</td>
      <td><label for="sel_dept"></label>
        <select name="sel_dept" id="sel_dept" onChange="getCourse(this.value)" required="required">
          <option>--Select---</option>
           <?php
		$selDept="select * from tbl_department";
		$DeptRow=$con->query($selDept);
		while($DeptData=$DeptRow->fetch_assoc())
		{
		?>
        <option value="<?php echo $DeptData['department_id']?>"> <?php echo $DeptData['department_name']?> </option>
        <?php
		}
		?>
      </select></td>
    </tr>
    <tr>
      <td>Course</td>
      <td><label for="sel_course"></label>
        <select name="sel_course" id="sel_course" required="required">
          <option>---Select---</option>
      </select></td>
    </tr>
    <tr>
      <td>Class</td>
      <td><label for="txt_class"></label>
      <input type="text" name="txt_class" id="txt_class" required placeholder="Enter Class Name" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl.no</td>
      <td>Departmant</td>
      <td>Course</td>
      <td>Class</td>
      <td>Action</td>
     <?php
	$i=0;	
	$selQry="select * from tbl_class c  inner join tbl_course co on co.course_id=c.course_id inner join tbl_department d on d.department_id=co.department_id";
	$selRow=$con->query($selQry);
	while($selData=$selRow->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selData['department_name'] ?></td>
      <td><?php echo $selData['course_name'] ?></td>
      <td><?php echo $selData['class_name'] ?></td>
      <td><a href="AssignClass.php?Aid=<?php echo $selData['class_id'] ?>">Assign Class</a>||<a href="Class.php?Did=<?php echo $selData['class_id'] ?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>


<script src="../Assets/JQ/jQuery.js"></script> 
<script>
function getCourse(did)
{

	$.ajax({
	  url:"../Assets/Ajaxpages/AjaxCourse.php?did="+did,
	  success: function(html){
		$("#sel_course").html(html);
	  }
	});
}
	
</script>
