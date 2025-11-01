<?php
include("../Assets/Connection/Connection.php");
include('Head.php'); 

$selStudent="select * from tbl_student where student_id='".$_SESSION['sid']."' ";
$StudentRow=$con->query($selStudent);
$StudentData=$StudentRow->fetch_assoc();
$current=$StudentData['student_password'];

if(isset($_POST['btn_submit']))
{
    $old=$_POST['txt_old'];
    $new=$_POST['txt_new'];
    $retye=$_POST['txt_retype'];
    
    if($current==$old)
    {
        if($new==$retye)
        {
            $upQry="update tbl_student set student_password='".$new."' where student_id='".$_SESSION['sid']."' ";
            if($con->query($upQry))
            {
                ?>
                <script>
                alert("Password Changed");
                window.location="MyProfile.php";
                </script>
                <?php
            }
        }
        else
        {
            ?>
            <script>
            alert("Password Mismatch");
            window.location="ChangePassword.php";
            </script>
            <?php
        }
    }
    else
    {
        ?>
        <script>
        alert("Invalid Password");
        window.location="ChangePassword.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password - Student</title>
<style>
body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f0f2f5;
}

/* Card */
.profile-card {
  max-width: 500px;
  margin: 60px auto;
  padding: 35px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  animation: fadeInUp 0.6s ease-out;
}

.profile-card h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #2c3e50;
}

/* Form Grid */
.profile-info {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 18px;
  margin-bottom: 25px;
  font-size: 15px;
}

.profile-info div:first-child {
  font-weight: bold;
  color: #444;
  display: flex;
  align-items: center;
}

.profile-info input[type="password"] {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 8px;
  font-size: 15px;
  background: #f9f9fb;
  transition: all 0.3s ease-in-out;
}

.profile-info input[type="password"]:focus {
  border-color: #4e73df;
  background: #fff;
  box-shadow: 0 0 6px rgba(78,115,223,0.4);
  outline: none;
}

/* Buttons */
.text-center {
  text-align: center;
  margin-top: 15px;
}

.btn {
  display: inline-block;
  padding: 10px 25px;
  border-radius: 6px;
  font-weight: bold;
  color: #fff;
  cursor: pointer;
  text-decoration: none;
  transition: 0.3s;
}

.btn-submit {
  background: #4e73df;
  border: none;
}

.btn-submit:hover {
  background: #375ab7;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(78,115,223,0.3);
}

.btn-cancel {
  background: #f6c23e;
  margin-left: 10px;
}

.btn-cancel:hover {
  background: #e0a800;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(224,168,0,0.3);
}

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
</head>

<body>

<div class="profile-card">
  <h2>🔒 Change Password</h2>
  <hr style="margin: 20px 0;">

  <form id="form1" name="form1" method="post" action="">
    <div class="profile-info">
      <div>Old Password</div>
      <div><input type="password" name="txt_old" id="txt_old" required /></div>

      <div>New Password</div>
      <div><input type="password" name="txt_new" id="txt_new" required /></div>

      <div>Retype Password</div>
      <div><input type="password" name="txt_retype" id="txt_retype" required /></div>
    </div>

    <div class="text-center">
      <input type="submit" name="btn_submit" value="Update" class="btn btn-submit" />
      <a href="MyProfile.php" class="btn btn-cancel">Cancel</a>
    </div>
  </form>
</div>

</body>
</html>

<?php
include('Foot.php');
?>
