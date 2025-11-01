<?php
include("../Connection/Connection.php");

// Get course_id from GET request
$course_id = $_GET['course_id'];

// Fetch semesters for the course
$selSemesters = "SELECT semester_id, semester_name FROM tbl_semester WHERE course_id='$course_id'";
$resultSemesters = $con->query($selSemesters);

echo "<option value=''>Select Semester</option>";
while ($semester = $resultSemesters->fetch_assoc()) {
    echo "<option value='{$semester['semester_id']}'>{$semester['semester_name']}</option>";
}
?>