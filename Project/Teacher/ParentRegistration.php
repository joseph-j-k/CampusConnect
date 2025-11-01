<?php
include("Head.php");
session_start();
include("../assets/connection/connection.php");

// Check teacher login
if (!isset($_SESSION['tid'])) {
    die("Teacher not logged in!");
}

// Check student selection
if (!isset($_GET['student_id'])) {
    die("No student selected!");
}

$student_id = $_GET['student_id'];
$teacher_id = $_SESSION['tid'];

// Fetch student info
$studentRes = $con->query("SELECT s.student_name, c.class_name, co.course_name, d.department_name
                            FROM tbl_student s
                            JOIN tbl_class c ON s.class_id = c.class_id
                            JOIN tbl_course co ON c.course_id = co.course_id
                            JOIN tbl_department d ON co.department_id = d.department_id
                            WHERE s.student_id='$student_id'");
$student = $studentRes->fetch_assoc();


// =========================
// HANDLE FORM SUBMISSION
// =========================
if (isset($_POST['btn_submit'])) {

    // EXISTING PARENT OPTION
    if ($_POST['parent_select'] == "existing") {
        $parent_id = $_POST['existing_parent'];

        if ($parent_id == "") {
            echo "<script>alert('Please select a parent!');</script>";
        } else {
            // Check if this parent-student link already exists
            $check = $con->query("SELECT * FROM tbl_parent_student WHERE parent_id='$parent_id' AND student_id='$student_id'");
            if ($check->num_rows > 0) {
                echo "<script>alert('This parent is already assigned to this student!');</script>";
            } else {
                // Insert into link table
                $con->query("INSERT INTO tbl_parent_student(parent_id, student_id, status) VALUES('$parent_id','$student_id',1)");

                // Update student table
                $con->query("UPDATE tbl_student SET parent_id='$parent_id' WHERE student_id='$student_id'");

                echo "<script>alert('Parent assigned successfully!'); window.location='HomePage.php';</script>";
            }
        }

    } 
    // ADD NEW PARENT OPTION
    else if ($_POST['parent_select'] == "new") {

        $name = $_POST['txt_name'];
        $email = $_POST['txt_email'];
        $contact = $_POST['txt_contact'];
        $relation = $_POST['radio_relation'];
        $address = $_POST['txt_address'];
        $password = $_POST['txt_password'];

        // Check if parent with same email already exists
        $checkParent = $con->query("SELECT * FROM tbl_parent WHERE parent_email='$email'");
        if ($checkParent->num_rows > 0) {
            // If exists, reuse that parent
            $exist = $checkParent->fetch_assoc();
            $parent_id = $exist['parent_id'];

            // Activate the parent if inactive
            $con->query("UPDATE tbl_parent SET parent_status=1 WHERE parent_id='$parent_id'");

            // Check if already linked
            $linkCheck = $con->query("SELECT * FROM tbl_parent_student WHERE parent_id='$parent_id' AND student_id='$student_id'");
            if ($linkCheck->num_rows > 0) {
                echo "<script>alert('This parent already linked with this student!');</script>";
            } else {
                $con->query("INSERT INTO tbl_parent_student(parent_id, student_id, status) VALUES('$parent_id','$student_id',1)");
                $con->query("UPDATE tbl_student SET parent_id='$parent_id' WHERE student_id='$student_id'");
                echo "<script>alert('Existing parent linked successfully!'); window.location='HomePage.php';</script>";
            }

        } else {
            // Add new parent
            $insParent = "INSERT INTO tbl_parent(parent_name, parent_email, parent_contact, parent_relation, parent_address, parent_password, teacher_id, parent_status)
                          VALUES('$name','$email','$contact','$relation','$address','$password','$teacher_id',1)";
            if ($con->query($insParent)) {
                $parent_id = $con->insert_id;

                // Link new parent with student
                $con->query("INSERT INTO tbl_parent_student(parent_id, student_id, status) VALUES('$parent_id','$student_id',1)");
                $con->query("UPDATE tbl_student SET parent_id='$parent_id' WHERE student_id='$student_id'");

                echo "<script>alert('New parent added and assigned successfully!'); window.location='HomePage.php';</script>";
            } else {
                echo "<script>alert('Error adding parent: ".$con->error."');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Assign Parent</title>
<style>
/* Simple clean CSS */
.profile-card {
  max-width: 700px;
  margin: 40px auto;
  padding: 25px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
h2 { text-align:center; color:#2c3e50; margin-bottom:20px; }
.form-group { margin-bottom: 15px; }
.form-label { font-weight: bold; margin-bottom:5px; display:block; }
input, textarea, select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
.btn-submit {
  background: #4e73df;
  color: white;
  border: none;
  padding: 10px 25px;
  border-radius: 6px;
  cursor: pointer;
}
.btn-submit:hover { background: #375ab7; }
</style>
</head>
<body>

<div class="profile-card">
  <h2>👨‍👩‍👧 Assign Parent for <?php echo htmlspecialchars($student['student_name']); ?></h2>

  <form method="post">
    <div class="form-group">
      <label><input type="radio" name="parent_select" value="existing" checked onclick="toggleNewParent(false)"> Select Existing Parent</label>
      <label><input type="radio" name="parent_select" value="new" onclick="toggleNewParent(true)"> Add New Parent</label>
    </div>

    <!-- Existing parent -->
    <div id="existing_parent_div" class="form-group">
      <label class="form-label">Choose Existing Parent</label>
      <select name="existing_parent">
        <option value="">--Select--</option>
        <?php
        $parents = $con->query("SELECT * FROM tbl_parent WHERE teacher_id='$teacher_id' AND parent_status=1");
        while ($row = $parents->fetch_assoc()) {
            echo "<option value='".$row['parent_id']."'>".$row['parent_name']." (".$row['parent_email'].")</option>";
        }
        ?>
      </select>
    </div>

    <!-- New parent -->
    <div id="new_parent_div" style="display:none;">
      <div class="form-group">
        <label class="form-label">Parent Name</label>
        <input type="text" name="txt_name" placeholder="Enter name">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="txt_email" placeholder="Enter email">
      </div>
      <div class="form-group">
        <label class="form-label">Contact</label>
        <input type="text" name="txt_contact" placeholder="Enter contact">
      </div>
      <div class="form-group">
        <label class="form-label">Relation</label>
        <input type="radio" name="radio_relation" value="Father"> Father
        <input type="radio" name="radio_relation" value="Mother"> Mother
        <input type="radio" name="radio_relation" value="Guardian"> Guardian
      </div>
      <div class="form-group">
        <label class="form-label">Address</label>
        <textarea name="txt_address" rows="3" placeholder="Enter address"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="txt_password" placeholder="Enter password">
      </div>
    </div>

    <div style="text-align:center;">
      <input type="submit" name="btn_submit" value="Assign Parent" class="btn-submit">
    </div>
  </form>
</div>

<script>
function toggleNewParent(show) {
  document.getElementById('new_parent_div').style.display = show ? 'block' : 'none';
  document.getElementById('existing_parent_div').style.display = show ? 'none' : 'block';
}
</script>

</body>
</html>

<?php include("Foot.php"); ?>
