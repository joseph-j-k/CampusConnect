<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{

	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	
	$photo=$_FILES["file_photo"]["name"];
	$temp=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/File/Teacher/'.$photo);
	
	$proof=$_FILES["file_proof"]["name"];
	$temp1=$_FILES["file_proof"]["tmp_name"];
	move_uploaded_file($temp1,'../Assets/File/Teacher/'.$proof);
	
	
	$password=$_POST['txt_pass'];
	
  $deapertment=$_POST['sel_dept'];
	
	$insQry="insert into tbl_teacher (teacher_name,teacher_email,teacher_password,teacher_address,teacher_photo,teacher_contact,teacher_proof,department_id) values ('".$name."','".$email."','".$password."','".$address."','".$photo."','".$contact."','".$proof."','".$deapertment."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("Inserted");
		window.location="TeacherRegistration.php";
		</script>
        <?php
	}
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_teacher where teacher_id='".$_GET['Did']."' ";
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="TeacherRegistration.php";
		</script>
        <?php
	}
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Teacher Registration</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    max-width: 1200px;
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
.form-container input[type="email"],
.form-container input[type="password"],
.form-container input[type="file"],
.form-container textarea,
.form-container select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1em;
    transition: all 0.3s ease;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.form-container textarea {
    min-height: 100px;
    resize: vertical;
}

.form-container input[type="text"]:focus,
.form-container input[type="email"]:focus,
.form-container input[type="password"]:focus,
.form-container textarea:focus,
.form-container select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-container input[type="file"] {
    padding: 10px;
    cursor: pointer;
    background-color: #f8f9fa;
}

.form-container input[type="file"]:hover {
    border-color: #667eea;
}

.form-container select {
    cursor: pointer;
    background-color: #fff;
}

.form-container input[type="submit"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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
    min-width: 1000px;
}

.data-table tr:first-child td {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px 10px;
    font-size: 0.9em;
}

.data-table tr:first-child td:first-child {
    border-top-left-radius: 10px;
}

.data-table tr:first-child td:last-child {
    border-top-right-radius: 10px;
}

.data-table tr:not(:first-child) td {
    padding: 15px 10px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
    vertical-align: middle;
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

.data-table img {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.data-table img:hover {
    transform: scale(1.05);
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
<p style="margin-top: 100px"></p>
<h1 align="center">Teacher Registration</h1>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <div class="form-container">
    <table>
      <tr>
        <td>Name</td>
        <td><label for="txt_name"></label>
        <input type="text" name="txt_name" id="txt_name" required placeholder="Enter Name" /></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><label for="txt_email"></label>
        <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email"/></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><label for="txt_contact"></label>
        <input type="text" name="txt_contact" id="txt_contact" required placeholder="Enter Contact" /></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><label for="txt_address"></label>
        
        <textarea name="txt_address" required placeholder="Enter Address"></textarea>
        </td>
      </tr>
      <tr>
        <td>Department</td>
        <td><label for="sel_dept"></label>
          <select name="sel_dept" id="sel_dept" required="required">
            <option>--Select--</option>
            <?php
                $selDept="select * from tbl_department";
                $DeptRow=$con->query($selDept);
                while($DeptData=$DeptRow->fetch_assoc())
                {
                  ?>
                  <option value="<?php echo $DeptData['department_id'] ?>"> <?php echo $DeptData['department_name'] ?> </option>
                  <?php
                }
            ?>
          </select>
        </td>
      <tr>
        <td>Photo</td>
        <td><label for="file_photo"></label>
        <input type="file" name="file_photo" id="file_photo" accept="image/*" required/></td>
      </tr>
      <tr>
        <td>Proof</td>
        <td><label for="file_proof"></label>
        <input type="file" name="file_proof" id="file_proof"  required="required"/></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><label for="txt_pass"></label>
        <input type="password" name="txt_pass" id="txt_pass" required placeholder="Enter Password" /></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
      </tr>
    </table>
  </div>
  
  <div class="table-container">
    <h1>View Registration</h1>
    <table class="data-table">
      <tr>
        <td>Sl.no</td>
        <td>Name</td>
        <td>Email</td>
        <td>Contact</td>
        <td>Address</td>
        <td>Department</td>
        <td>Photo</td>
        <td>Proof</td>
        
        <td>Action</td>
      </tr>
      <?php
      $i=0;	
      $selQry="select * from tbl_teacher t inner join tbl_department d on d.department_id=t.department_id";
      $selRow=$con->query($selQry);
      while($selData=$selRow->fetch_assoc())
      {
        $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $selData['teacher_name']?></td>
        <td><?php echo $selData['teacher_email']?></td>
        <td><?php echo $selData['teacher_contact']?></td>
        <td><?php echo $selData['teacher_address']?></td>
        <td><?php echo $selData['department_name']?></td>
        <td><img src="../Assets/File/Teacher/<?php echo $selData['teacher_photo']?>" width="150" height="150"/></td>
        <td><img src="../Assets/File/Teacher/<?php echo $selData['teacher_proof']?>" width="150" height="150"/></td>
        <td>
            <a href="TeacherRegistration.php?Did=<?php echo $selData['teacher_id'] ?>">Delete</a>
            <a href="ViewMore.php?tid=<?php echo $selData['teacher_id'] ?>">More</a>
        </td>
      </tr>
      <?php
      }
      ?>
    </table>
  </div>
</form>
</body>
</html>
<?php include("Foot.php") ?>