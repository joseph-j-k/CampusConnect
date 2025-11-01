<?php
include("../Connection/Connection.php");
?>
         <option>--Select--</option>
        <?php
		$selDept="select * from tbl_course where department_id='".$_GET['did']."' ";
		$DeptRow=$con->query($selDept);
		while($DeptData=$DeptRow->fetch_assoc())
		{
		?>
        <option value="<?php echo $DeptData['course_id']?>"> <?php echo $DeptData['course_name']?> </option>
        <?php
		}
		?>