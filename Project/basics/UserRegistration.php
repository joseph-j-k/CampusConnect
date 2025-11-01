<?php
include("../assets/connection/connection.php");
if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Contact=$_POST['txt_contact'];
	$Password=$_POST['txt_password'];
	$Gender=$_POST['radio'];
	$Address=$_POST['txt_address'];
	$Place=$_POST['sel_place'];
	$Photo=$_FILES["file_photo"]["name"];
	$temp=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/File/User/'.$Photo);
	$insqry="insert into tbl_user(user_name,user_email,user_contact,user_password,user_address,place_id,user_photo,user_gender) values ('".$Name."',
	'".$Email."','".$Contact."','".$Password."','".$Address."','".$Place."','".$Photo."','".$Gender."')";
 
   if($con->query($insqry))
   {
	   ?>
       <script> 
       alert("inserted");
	   window.location="UserRegistration.php";
	         </script>

        <?php
   }
}
?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Registration</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" required="required" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="radio_male" value="male" />
      <label for="radio_male">Male 
        <input type="radio" name="radio" id="radio_female" value="female" />
      Female</label></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address" /></td>
    </tr>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)">
        	<option value="">--select--</option>
            
            	<?php
				$Selqry="select * from tbl_district";
				 $row=$con->query($Selqry);
		  while($data=$row->fetch_assoc())
		  {
		  
		  ?>
          <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name']?></option>
          <?php
		  }
		  ?>
				
      </select>       
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" name="sel_place">
        <option>--select--</option>
      </select>  
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script> 
<script>
function getPlace(did)
{

	$.ajax({
	  url:"../Assets/Ajaxpages/Ajaxplace.php?did="+did,
	  success: function(html){
		$("#sel_place").html(html);
	  }
	});
}

</script>

</html>