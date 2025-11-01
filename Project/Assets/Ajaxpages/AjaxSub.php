<?php
include("../Connection/Connection.php");

// Get parameters from GET request
$course_id = $_GET['course_id'];
$semester_id = $_GET['semester_id'];
$hour = $_GET['hour'];
$day = $_GET['day'];
$teacher_id = $_GET['teacher_id'];

// Fetch subjects from timetable that are assigned to the teacher
$selSubjects = "SELECT s.subject_id, s.subject_name 
                FROM tbl_subject s 
                INNER JOIN tbl_assignsubject a ON s.subject_id = a.subject_id 
                INNER JOIN tbl_timetable t ON s.subject_id = t.subject_id
                WHERE a.course_id='$course_id' AND a.semester_id='$semester_id' 
                AND a.teacher_id='$teacher_id' AND t.timetable_day='$day' 
                AND t.timetable_hour='$hour'";
$resultSubjects = $con->query($selSubjects);

echo "<option value=''>Select Subject</option>";
if ($resultSubjects->num_rows > 0) {
    while ($subject = $resultSubjects->fetch_assoc()) {
        echo "<option value='{$subject['subject_id']}'>{$subject['subject_name']}</option>";
    }
} else {
    echo "<option value=''>No subjects scheduled</option>";
}
?>