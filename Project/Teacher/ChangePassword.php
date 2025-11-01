<?php
include("Head.php");
include("../Assets/Connection/Connection.php");
session_start();
$selTeacher = "select * from tbl_teacher where teacher_id='" . $_SESSION['tid'] . "'";
$TeacherRow = $con->query($selTeacher);
$TeacherData = $TeacherRow->fetch_assoc();
$current = $TeacherData['teacher_password'];

if (isset($_POST['btn_submit'])) {
    $old = $_POST['txt_old'];
    $new = $_POST['txt_new'];
    $retype = $_POST['txt_retype'];

    if ($current == $old) {
        if ($new == $retype) {
            $upQry = "update tbl_teacher set teacher_password='" . $new . "' where teacher_id='" . $_SESSION['tid'] . "'";
            if ($con->query($upQry)) {
                ?>
                <script>
                    alert("Password Changed");
                    window.location = "../Guest/login.php";
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert("Password Mismatch");
                window.location = "ChangePassword.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("Invalid Password");
            window.location = "ChangePassword.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
<style>
/* Card */
.profile-card {
  max-width: 800px;
  margin: 40px auto;
  padding: 30px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  animation: fadeInUp 0.6s ease-out;
}

/* Header */
.profile-card h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #2c3e50;
}

/* Input Fields */
input[type="text"], input[type="email"], input[type="password"], textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 8px;
  font-size: 15px;
  background: #f9f9fb;
  transition: all 0.3s ease-in-out;
}

input:focus, textarea:focus {
  border-color: #4e73df;
  background: #fff;
  box-shadow: 0 0 6px rgba(78,115,223,0.4);
  outline: none;
}

/* Buttons */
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

/* Complaint Table */
.table-container {
  margin-top: 40px;
  overflow-x: auto;
}

.complaint-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  font-size: 14px;
}

.complaint-table th, .complaint-table td {
  padding: 12px;
  border: 1px solid #e2e6ea;
  text-align: center;
}

.complaint-table th {
  background: #f8f9fc;
  color: #333;
  font-weight: bold;
}

.complaint-table tr:nth-child(even) {
  background: #f9fafc;
}

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Custom Styles for Form */
.form-label {
  display: block;
  margin-bottom: 5px;
  color: #2c3e50;
  font-weight: bold;
}

.form-group {
  margin-bottom: 15px;
}
</style>
</head>
<body>

<div class="profile-card">
  <h2>🔒 Change Password</h2>
  <form id="form1" name="form1" method="post" action="">
    <div class="form-group">
      <label for="txt_old" class="form-label">Current Password</label>
      <input type="password" name="txt_old" id="txt_old" required placeholder="Enter Old Password" />
    </div>
    <div class="form-group">
      <label for="txt_new" class="form-label">New Password</label>
      <input type="password" name="txt_new" id="txt_new" required placeholder="Enter New Password" />
    </div>
    <div class="form-group">
      <label for="txt_retype" class="form-label">Retype Password</label>
      <input type="password" name="txt_retype" id="txt_retype" required placeholder="Re-Enter New Password" />
    </div>
    <div style="text-align: center; margin-top: 20px;">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit" />
    </div>
  </form>
</div>

</body>
</html>
<?php include("Foot.php"); ?>