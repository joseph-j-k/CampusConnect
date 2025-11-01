<?php
include("Head.php");
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];
    $gender = $_POST["rd_gender"];
    $password = $_POST["pwd_password"];

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, '../Assets/File/Student/' . $photo);

    $insQry = "insert into tbl_student(student_name, student_email, student_contact, student_address, student_gender, student_password, student_photo, class_id) values ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $gender . "','" . $password . "','" . $photo . "','" . $_GET['class_id'] . "')";
    if ($con->query($insQry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "StudentRegistration.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $Delqry = "delete from tbl_student where student_id='" . $_GET['did'] . "'";
    if ($con->query($Delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "StudentRegistration.php";
        </script>
        <?php
    }
  }
  ?>

  <?php
   $selPS = "select * from tbl_parent_student ps inner join tbl_parent p on p.parent_id  = ps.parent_id where ps.status = 1";
   $result1 = $con->query($selPS);
   $rowPS = $result1->fetch_assoc();
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student Registration</title>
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
input[type="text"], input[type="email"], input[type="password"], input[type="file"], textarea {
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

.btn-reset {
  background: #6c757d;
  border: none;
}

.btn-reset:hover {
  background: #5a6268;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(108,117,125,0.3);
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

.radio-group {
  display: flex;
  gap: 20px;
  align-items: center;
}

.profile-image {
  display: block;
  margin: 0 auto;
  border-radius: 8px;
  object-fit: cover;
}

.action-links a {
  color: #4e73df;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s ease;
}

.action-links a:hover {
  color: #375ab7;
}
</style>
</head>
<body>
<div class="profile-card">
  <h2>📝 Student Registration</h2>
  <form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label for="txt_name" class="form-label">Name</label>
      <input type="text" name="txt_name" id="txt_name" required title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" placeholder="Enter Name" />
    </div>
    <div class="form-group">
      <label for="txt_email" class="form-label">Email</label>
      <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email" />
    </div>
    <div class="form-group">
      <label for="txt_contact" class="form-label">Contact</label>
      <input type="text" name="txt_contact" id="txt_contact" required pattern="[6-9]{1}[0-9]{9}" title="Phone number with 6-9 and remaining 9 digits with 0-9" placeholder="Enter Contact" />
    </div>
    <div class="form-group">
      <label for="txt_address" class="form-label">Address</label>
      <textarea name="txt_address" id="txt_address" rows="5" required placeholder="Enter Address"></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Gender</label>
      <div class="radio-group">
        <label><input type="radio" name="rd_gender" value="Male" required /> Male</label>
        <label><input type="radio" name="rd_gender" value="Female" /> Female</label>
      </div>
    </div>
    <div class="form-group">
      <label for="file_photo" class="form-label">Photo</label>
      <input type="file" name="file_photo" id="file_photo" required accept="image/*" />
    </div>
    <div class="form-group">
      <label for="pwd_password" class="form-label">Password</label>
      <input type="password" name="pwd_password" id="pwd_password" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Enter Password" />
    </div>
    <div style="text-align: center; margin-top: 20px;">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit" />
      <input type="reset" name="btn_reset" id="btn_reset" value="Reset" class="btn btn-reset" />
    </div>
  </form>
</div>

<div class="profile-card table-container">
  <h2>📜 View Students</h2>
  <table class="complaint-table">
    <tr>
      <th>Sl.No</th>
      <th>Photo</th>
      <th>Name</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Address</th>
      <th>Gender</th>
      <th>Parent</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "select * from tbl_student s inner join tbl_class c on s.class_id = c.class_id  where c.teacher_id=" . $_SESSION['tid'];
    $result = $con->query($selQry);
    while ($row = $result->fetch_assoc()) {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><img src="../Assets/File/Student/<?php echo $row['student_photo'] ?>" width="100" height="100" class="profile-image" /></td>
      <td><?php echo $row["student_name"] ?></td>
      <td><?php echo $row["student_email"] ?></td>
      <td><?php echo $row["student_contact"] ?></td>
      <td><?php echo $row["student_address"] ?></td>
      <td><?php echo $row["student_gender"] ?></td>
      <td>
        <?php 
        if($rowPS && $rowPS["status"] == 1)
        {
          echo $rowPS["parent_name"];
        }else{
          echo "Plaese wait to be Assign";
        }
        ?>
      </td>
      <td class="action-links">
        <a href="StudentRegistration.php?did=<?php echo $row['student_id'] ?>">Delete</a>
        <a href="ParentRegistration.php?student_id=<?php echo $row['student_id'] ?>">Add Parent</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>
</div>

</body>
</html>
<?php include("Foot.php"); ?>