<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$subject=$_POST['txt_subject'];
	$course=$_POST['sel_course'];
	$semester=$_POST['sel_sem'];
	$insQry="insert into tbl_subject (subject_name,course_id,sem_id) values ('".$subject."','".$course."','".$semester."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		window.location="subject.php";
		</script>
        <?php
	}
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_subject where subject_id='".$_GET['Did']."' ";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Subject.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Subject</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
    max-width: 1000px;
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
    width: 30%;
}

.form-container input[type="text"],
.form-container select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1em;
    transition: all 0.3s ease;
    background-color: #fff;
}

.form-container input[type="text"]:focus,
.form-container select:focus {
    outline: none;
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
}

.form-container select {
    cursor: pointer;
}

.form-container input[type="submit"] {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
    box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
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
    min-width: 800px;
}

.data-table tr:first-child td {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
    
    .table-container {
        overflow-x: scroll;
    }
}
</style>
</head>

<body>
<p style="margin-top:100px"></p>
<h1>Subject Management</h1>
<form id="form1" name="form1" method="post" action="">
  <div class="form-container">
    <table>
      <tr>
        <td>Semester</td>
        <td><label for="sel_sem"></label>
        <select name="sel_sem" id="sel_sem" required="required">
          <option>--Select--</option>
          <?php
          $selDept="select * from tbl_semester";
          $DeptRow=$con->query($selDept);
          while($DeptData=$DeptRow->fetch_assoc())
        {
          ?>
          <option value="<?php echo $DeptData['semester_id']?>"> <?php echo $DeptData['semester_name']?> </option>
          <?php
          }
          ?>
        </select></td>
      </tr>
      <tr>
        <td>Department</td>
        <td><label for="sel_dept"></label>
        <select name="sel_dept" id="sel_dept" onChange="getCourse(this.value)" required="required">
          <option>--Select--</option>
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
          <option>--Select--</option>
        </select></td>
      </tr>
      <tr>
        <td>Subject</td>
        <td><label for="txt_subject"></label>
        <input type="text" name="txt_subject" id="txt_subject" required placeholder="Enter Subject"/></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
      </tr>
    </table>
  </div>
  
  <div class="table-container">
    <h1>View Subject</h1>
    <table class="data-table">
      <tr>
        <td>Sl.no</td>
        <td>Semester</td>
        <td>Department</td>
        <td>Course</td>
        <td>Subject</td>
        <td>Action</td>
      </tr>
      <?php
      $i=0;
      $selQry="select * from tbl_subject s inner join tbl_semester sem on s.sem_id=sem.semester_id inner join   tbl_course c on c.course_id=s.course_id inner join tbl_department d on d.department_id=c.department_id";
      $selRow=$con->query($selQry);
      while($selData=$selRow->fetch_assoc())
      {
        $i++;
      ?>
      
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $selData['semester_name'] ?></td>
        <td><?php echo $selData['department_name'] ?></td>
        <td><?php echo $selData['course_name'] ?></td>
        <td><?php echo $selData['subject_name']?></td>
         <td><a href="Subject.php?Did=<?php echo $selData['subject_id'] ?>">Delete</a></td>
        
       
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
<?php include("Foot.php") ?>