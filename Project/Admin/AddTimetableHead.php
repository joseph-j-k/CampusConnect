<?php
include("../Assets/Connection/Connection.php");

$showForm = true;

// Hide form if there's a timetable head without body
$chkQry = "SELECT timetablehead_id FROM tbl_timetablehead 
           WHERE timetablehead_id NOT IN (SELECT DISTINCT timetablehead_id FROM tbl_timetablebody)";
$chkRes = $con->query($chkQry);
if ($chkRes->num_rows > 0) {
    $showForm = false;
}

if (isset($_POST['btn_submit'])) {
    $class = $_POST['sel_class'];
    $day = $_POST['sel_day'];

    // Check for duplicate
    $checkDup = "SELECT * FROM tbl_timetablehead WHERE class_id='$class' AND day_id='$day'";
    $dupRes = $con->query($checkDup);
    if ($dupRes->num_rows == 0) {
        $insQry = "INSERT INTO tbl_timetablehead(class_id, day_id) VALUES ('$class', '$day')";
        if ($con->query($insQry)) {
            ?>
            <script>
                alert("Inserted");
                window.location = "AddTimetableHead.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("Duplicate entry exists!");
        </script>
        <?php
    }
}
?>

<form id="form1" name="form1" method="post" action="">
<?php if ($showForm) { ?>
  <table border="1">
    <tr>
      <td>Department</td>
      <td>
        <select name="sel_dept" id="sel_dept" onChange="getCourse(this.value)" required="required" >
          <option>--Select--</option>
          <?php
          $selDept = "SELECT * FROM tbl_department";
          $DeptRow = $con->query($selDept);
          while ($DeptData = $DeptRow->fetch_assoc()) {
          ?>
          <option value="<?php echo $DeptData['department_id'] ?>">
            <?php echo $DeptData['department_name'] ?>
          </option>
          <?php } ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Course</td>
      <td>
        <select name="sel_course" id="sel_course" required="required">
          <option>--Select--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Sem</td>
      <td>
        <select name="sel_semester" id="sel_semester" onChange="getClass(this.value)" required="required" >
          <option>---Select---</option>
          <?php
          $selSem = "SELECT * FROM tbl_semester";
          $SemRow = $con->query($selSem);
          while ($SemData = $SemRow->fetch_assoc()) {
          ?>
          <option value="<?php echo $SemData['semester_id'] ?>">
            <?php echo $SemData['semester_name'] ?>
          </option>
          <?php } ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Class</td>
      <td>
        <select name="sel_class" id="sel_class" required="required">
          <option>--Select--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Day</td>
      <td>
        <select name="sel_day" id="sel_day" required="required">
          <option>--Select--</option>
          <?php
          $selDay = "SELECT * FROM tbl_day";
          $DayRow = $con->query($selDay);
          while ($DayData = $DayRow->fetch_assoc()) {
          ?>
          <option value="<?php echo $DayData['day_id'] ?>">
            <?php echo $DayData['day_name'] ?>
          </option>
          <?php } ?>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
<?php } ?>
<br><br>

<table border="1">
  <tr>
    <td>Sl.no</td>
    <td>Department</td>
    <td>Course</td>
    <td>Semester</td>
    <td>Class</td>
    <td>Day</td>
    <td>Action</td>
  </tr>
  <?php
  $i = 0;
  $selQry = "SELECT * FROM tbl_timetablehead t
             INNER JOIN tbl_class l ON l.class_id = t.class_id
             INNER JOIN tbl_day a ON a.day_id = t.day_id
             INNER JOIN tbl_semester s ON s.semester_id = l.semester_id
             INNER JOIN tbl_course co ON co.course_id = l.course_id
             INNER JOIN tbl_department d ON d.department_id = co.department_id";
  $selRow = $con->query($selQry);
  while ($selData = $selRow->fetch_assoc()) {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $selData['department_name'] ?></td>
    <td><?php echo $selData['course_name'] ?></td>
    <td><?php echo $selData['semester_name'] ?></td>
    <td><?php echo $selData['class_name'] ?></td>
    <td><?php echo $selData['day_name'] ?></td>
    <td>
      <a href="AddTimetableBody.php?Did=<?php echo $selData['timetablehead_id'] ?>">Add Timetable Body</a>
    </td>
  </tr>
  <?php } ?>
</table>
</form>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getCourse(did) {
    $.ajax({
        url: "../Assets/Ajaxpages/AjaxCourse.php?did=" + did,
        success: function(html) {
            $("#sel_course").html(html);
        }
    });
}
function getClass(did) {
    $.ajax({
        url: "../Assets/Ajaxpages/AjaxClass.php?did=" + did,
        success: function(html) {
            $("#sel_class").html(html);
        }
    });
}
</script>
