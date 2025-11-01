<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST["btn_submit"]))
{
	
	$subject=$_POST["sel_subject"];
	$course=$_POST["sel_course"];
	$semester=$_POST["sel_semester"];
		$insQry="insert into tbl_assignsubject(semester_id,course_id,subject_id,teacher_id)value('".$semester."','".$course."','".$subject."','".$_GET['tid']."')";
		if($con->query($insQry))
		{
		?>
		<script>
		alert("insert Succesfully");
		</script>
		<?php	
		
	}

}
if(isset($_GET['did']))
	{
	$Delqry="delete from tbl_class where class_id='".$_GET['did']."'";
	if($con->query($Delqry))
	{
	?>
	<script>
	alert("delete Succesfully");
	window.location="Assignsubject.php";
	</script>
	<?php	
	}	
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Assign Subject</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

h1 {
    color: #fff;
    text-align: center;
    margin: 30px 0;
    font-size: 2.5em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    font-weight: 700;
}

form {
    max-width: 900px;
    margin: 0 auto;
}

.form-container {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    margin-bottom: 40px;
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-container table {
    width: 100%;
    border-collapse: collapse;
    border: none;
}

.form-container td {
    padding: 15px;
    border: none;
}

.form-container td:first-child {
    font-weight: 600;
    color: #333;
    font-size: 1.1em;
    width: 35%;
}

.form-container input[type="text"],
.form-container select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1em;
    transition: all 0.3s ease;
}

.form-container input[type="text"]:focus,
.form-container select:focus {
    outline: none;
    border-color: #11998e;
    box-shadow: 0 0 0 3px rgba(17, 153, 142, 0.1);
}

.form-container input[type="submit"] {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 12px 40px;
    border: none;
    border-radius: 8px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-container input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
}

.form-container input[type="submit"]:active {
    transform: translateY(0);
}

.table-container {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    overflow-x: auto;
    animation: slideUp 0.6s ease;
}

.table-container h1 {
    color: #333;
    margin-top: 0;
    margin-bottom: 20px;
}

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border: none;
}

.data-table tr:first-child td {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px;
    font-size: 0.9em;
}

.data-table tr:first-child td:first-child {
    border-top-left-radius: 10px;
}

.data-table tr:first-child td:last-child {
    border-top-right-radius: 10px;
}

.data-table tr:not(:first-child) td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
}

.data-table tr:not(:first-child):hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

.data-table tr:last-child td:first-child {
    border-bottom-left-radius: 10px;
}

.data-table tr:last-child td:last-child {
    border-bottom-right-radius: 10px;
}

.data-table tr:last-child td {
    border-bottom: none;
}

.data-table a {
    color: #dc3545;
    text-decoration: none;
    font-weight: 600;
    padding: 8px 20px;
    border: 2px solid #dc3545;
    border-radius: 6px;
    transition: all 0.3s ease;
    display: inline-block;
}

.data-table a:hover {
    background-color: #dc3545;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
}

@media (max-width: 768px) {
    h1 {
        font-size: 1.8em;
    }
    
    .form-container, .table-container {
        padding: 20px;
    }
    
    .form-container td {
        display: block;
        width: 100%;
        padding: 10px 0;
    }
    
    .form-container td:first-child {
        width: 100%;
    }
}
</style>
</head>
<body>
<p style="margin-top:100px"></p>
<h1>Assign Subject</h1>
<form action="" method="post">
	<div class="form-container">
	<table>
		<tr>
			<td>Department</td>
			<td><select name="sel_department" id="sel_department" onChange="getCourse(this.value)" >
				<option>--select--</option>
				<?php
		  $sel="Select * from tbl_department";
		  $result=$con->query($sel);
		  while($row=$result->fetch_assoc())
			{	
				?>
      <option value="<?php echo $row["department_id"]?>"> <?php echo $row["department_name"]?></option>
      <?php
			}
			?>
    </select></td>
</tr>
<tr>
	<td>Course</td>
	<td><label for="select"></label>
	<select name="sel_course" id="sel_course" onChange="getSubject()" required="required">
		<option>--select--</option>
		
	</select></td>
</tr>
<tr>
<td>Semester</td>
<td><label for="sel_semester"></label>
<select name="sel_semester" id="sel_semester" onChange="getSubject()" required="required">
	<option>--Select--</option>
	<?php
		   $sel="select * from tbl_semester";
		   $result=$con->query($sel);
		   while($row=$result->fetch_assoc())
			{
				?>
                <option value="<?php echo $row["semester_id"]?>">
					<?php echo $row ["semester_name"]?> </option>
					<?php
			}
			?>
      </select></td>
	</tr>
    <tr>
		<td>Subject</td>
		<td><label for="sel_subject"></label>
        <select name="sel_subject" id="sel_subject" required="required">
			<option>--select--</option>
			
		</select></td>
    </tr>
	
    <tr>
		<td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /> 
	</td>
</tr>
</table>
</div>

<div class="table-container">
<h1>View Assigned Subject</h1>
    <table class="data-table">
    <tr>
      <td>SINO</td>
      <td>COURSE</td>
      <td>SEMESTER</td>
      <td>SUBJECT</td>
	  <td>TEACHER</td>
      <td>ACTION</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_assignsubject a
	 inner join tbl_course c on a.course_id=c.course_id 
	 inner join tbl_semester s on a.semester_id=s.semester_id inner join tbl_subject b on a.subject_id=b.subject_id
	 inner join tbl_teacher t on t.teacher_id=a.teacher_id where a.teacher_id='".$_GET['tid']."'";
	$result=$con->query($selQry);
	while($row=$result->fetch_assoc())
	{
	$i++;
	?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $row["course_name"];?></td>
     <td><?php echo $row["semester_name"];?></td>
      <td><?php echo $row["subject_name"];?></td>
	  <td>
		<?php echo $row["teacher_name"];?><br/>
	</td>
    <td><a href="Assignsubject.php?did=<?php echo $row["assignsubject_id"]?>">Delete</a>
   
              
  </tr>
    <?php
	}
	?>
  </table>
  </div>
</form>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getCourse(did){
	$.ajax({
		url:"../Assets/Ajaxpages/AjaxCourse.php?did="+did,
		success:function(result){
			$("#sel_course").html(result);
		}
	});
}
function getSubject(){
	cid = document.getElementById("sel_course").value
	sid = document.getElementById("sel_semester").value
	$.ajax({
		url:"../Assets/Ajaxpages/AjaxAssignSubject.php?cid="+cid+"&sid="+sid,
		success:function(result){
			$("#sel_subject").html(result);
		}
	});
}
</script>
<?php include("Foot.php") ?>