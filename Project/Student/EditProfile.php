<?php
include("../Assets/Connection/Connection.php");
include('Head.php'); 

$selStudent="select * from tbl_student where student_id='".$_SESSION['sid']."' ";
$StudentRow=$con->query($selStudent);
$StudentData=$StudentRow->fetch_assoc();

if(isset($_POST['btn_submit']))
{
    $name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $upQry="update tbl_student set student_name='".$name."',student_email='".$email."' where student_id='".$_SESSION['sid']."'";
    if($con->query($upQry))
    {
        ?>
        <script>
        alert("Updated");
        window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Student Edit Profile</title>
<style>
/* Same CSS you already added */
body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f0f2f5;
}

.profile-card {
  max-width: 600px;
  margin: 50px auto;
  padding: 30px;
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

.profile-info {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 20px;
  margin-bottom: 30px;
  font-size: 15px;
}

.profile-info div:first-child {
  font-weight: bold;
  color: #444;
  display: flex;
  align-items: center;
}

.profile-info input[type="text"],
.profile-info input[type="email"] {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 8px;
  font-size: 15px;
  background: #f9f9fb;
  transition: all 0.3s ease-in-out;
}

.profile-info input:focus {
  border-color: #4e73df;
  background: #fff;
  box-shadow: 0 0 6px rgba(78,115,223,0.4);
  outline: none;
}

.text-center {
  text-align: center;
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

.btn-edit {
  background: #4e73df;
  border: none;
}

.btn-edit:hover {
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

@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
</head>

<body>

  <div class="profile-card">
    <h2>✏️ Edit Profile</h2>
    <hr style="margin: 20px 0;">

    <form id="form1" name="form1" method="post" action="">
      <div class="profile-info">
        <div>Name</div>
        <div>
          <input type="text" name="txt_name" id="txt_name" required value="<?php echo $StudentData['student_name']; ?>" />
        </div>

        <div>Email</div>
        <div>
          <input type="email" name="txt_email" id="txt_email" required value="<?php echo $StudentData['student_email']; ?>" />
        </div>
      </div>

      <div class="text-center">
        <input type="submit" name="btn_submit" value="Update" class="btn btn-edit" />
        <a href="MyProfile.php" class="btn btn-cancel">Cancel</a>
      </div>
    </form>
  </div>

</body>
</html>

<?php
include('Foot.php');
?>
