<?php
include("../Connection/Connection.php");
?>
         <option>--Select--</option>
        <?php
		$selDept="select * from tbl_class where semester_id='".$_GET['did']."' ";
		$DeptRow=$con->query($selDept);
		while($DeptData=$DeptRow->fetch_assoc())
		{
		?>
        <option value="<?php echo $DeptData['class_id']?>"> <?php echo $DeptData['class_name']?> </option>
        <?php
		}
		?>