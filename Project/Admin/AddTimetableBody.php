<?php
include("../Assets/Connection/Connection.php");

// Get timetable head id from query string
if (!isset($_GET['Did'])) {
    echo "Invalid request!";
    exit;
}
$headId = $_GET['Did'];

// Get the course_id of this timetable head
$selHead = "SELECT t.timetablehead_id, c.class_id, co.course_id, co.course_name, s.semester_id,s.semester_name, d.department_name
            FROM tbl_timetablehead t
            INNER JOIN tbl_class c ON t.class_id = c.class_id
            INNER JOIN tbl_course co ON c.course_id = co.course_id
            INNER JOIN tbl_semester s ON s.semester_id = c.semester_id
            INNER JOIN tbl_department d ON d.department_id = co.department_id
            WHERE t.timetablehead_id = '$headId'";
$resHead = $con->query($selHead);
if ($resHead->num_rows == 0) {
    echo "Timetable Head not found!";
    exit;
}
$headData = $resHead->fetch_assoc();
$courseId = $headData['course_id'];
$semId = $headData['semester_id'];

// Insert timetable body
if (isset($_POST['btn_submit'])) {
    $subject = $_POST['sel_subject'];
    $period  = $_POST['sel_period'];

    if ($subject != "--Select--" && $period != "--Select--") {
        $insQry = "INSERT INTO tbl_timetablebody (period_id, subject_id, timetablehead_id) 
                   VALUES ('$period','$subject','$headId')";
        if ($con->query($insQry)) {
            ?>
            <script>
                alert("Timetable body added!");
                window.location="AddTimetableBody.php?Did=<?php echo $headId ?>";
            </script>
            <?php
        } else {
            echo "Error: ".$con->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Add Timetable Body</title>
</head>
<body>
<h3>Timetable Body for <?php echo $headData['course_name']." - ".$headData['semester_name']." (".$headData['department_name'].")"; ?></h3>

<form method="post" action="">
  <table border="1">
    <tr>
      <td>Subject</td>
      <td>
        <select name="sel_subject" id="sel_subject">
          <option>--Select--</option>
          <?php
          $selSub = "SELECT * FROM tbl_subject WHERE course_id='$courseId' and sem_id='$semId'";
          $resSub = $con->query($selSub);
          while ($subData = $resSub->fetch_assoc()) {
              ?>
              <option value="<?php echo $subData['subject_id']; ?>">
                  <?php echo $subData['subject_name']; ?>
              </option>
              <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Period</td>
      <td>
        <select name="sel_period" id="sel_period">
          <option>--Select--</option>
          <?php
          $selPeriod = "SELECT * FROM tbl_period";
          $resPeriod = $con->query($selPeriod);
          while ($perData = $resPeriod->fetch_assoc()) {
              ?>
              <option value="<?php echo $perData['period_id']; ?>">
                  <?php echo $perData['period_name']." (".$perData['period_duration'].")"; ?>
              </option>
              <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Submit" required="required" />
      </td>
    </tr>
  </table>
</form>

<br><br>
<h3>Existing Timetable Body</h3>
<table border="1">
  <tr>
    <th>Sl.no</th>
    <th>Subject</th>
    <th>Period</th>
  </tr>
  <?php
  $i = 0;
  $selBody = "SELECT b.*, s.subject_name, p.period_name, p.period_duration
              FROM tbl_timetablebody b
              INNER JOIN tbl_subject s ON s.subject_id = b.subject_id
              INNER JOIN tbl_period p ON p.period_id = b.period_id
              WHERE b.timetablehead_id = '$headId'";
  $resBody = $con->query($selBody);
  while ($bodyData = $resBody->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $bodyData['subject_name']; ?></td>
        <td><?php echo $bodyData['period_name']." (".$bodyData['period_duration'].")"; ?></td>
      </tr>
      <?php
  }
  ?>
</table>
</body>
</html>
