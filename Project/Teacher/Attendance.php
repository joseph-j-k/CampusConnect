<?php
// Include database connection and header
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

// Check if teacher is logged in
if (!isset($_SESSION['tid'])) {
    echo "<script>alert('Please log in to set attendance.'); window.location='Login.php';</script>";
    exit;
}
$teacher_id = $_SESSION['tid'];

// Get teacher's department
$selTeacher = "SELECT department_id FROM tbl_teacher WHERE teacher_id='$teacher_id'";
$resultTeacher = $con->query($selTeacher);
if (!$rowTeacher = $resultTeacher->fetch_assoc()) {
    echo "<script>alert('Teacher not found.'); window.location='Login.php';</script>";
    exit;
}
$department_id = $rowTeacher['department_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set Student Attendance</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .error {
            color: red;
            text-align: center;
        }
        h1 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Set Student Attendance</h1>
    <form method="post" action="">
        <table>
            <tr>
                <td>Course</td>
                <td>
                    <select name="sel_course" id="sel_course" onchange="getSemester(this.value)">
                        <option value="">Select Course</option>
                        <?php
                        // Fetch courses for teacher's department
                        $selCourses = "SELECT course_id, course_name FROM tbl_course WHERE department_id='$department_id'";
                        $resultCourses = $con->query($selCourses);
                        while ($course = $resultCourses->fetch_assoc()) {
                            echo "<option value='{$course['course_id']}'>{$course['course_name']}</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>Semester</td>
                <td>
                    <select name="sel_semester" id="sel_semester" onchange="updateSubjects()">
                        <option value="">Select Semester</option>
                    </select>
                </td>
                <td>Date</td>
                <td>
                    <input type="date" name="attendance_date" id="attendance_date" onchange="updateSubjects()"  />
                </td>
                <td>Hour</td>
                <td>
                    <select name="sel_hour" id="sel_hour" onchange="updateSubjects()">
                        <option value="">Select Hour</option>
                        <option value="1">9:30-10:30</option>
                        <option value="2">10:30-11:30</option>
                        <option value="3">11:45-12:45</option>
                        <option value="4">12:45-1:45</option>
                        <option value="5">1:45-2:30</option>
                        <option value="6">2:30-3:30</option>
                    </select>
                </td>
                <td>Subject</td>
                <td>
                    <select name="sel_subject" id="sel_subject">
                        <option value="">Select Subject</option>
                    </select>
                </td>
                <td>
                    <input type="submit" name="btn_submit" value="Submit" />
                </td>
            </tr>
        </table>

        <?php
        // Handle form submission to show students
        if (isset($_POST['btn_submit']) && !isset($_POST['btn_save'])) {
            $course_id = $_POST['sel_course'];
            $semester_id = $_POST['sel_semester'];
            $attendance_date = $_POST['attendance_date'];
            $hour = $_POST['sel_hour'];
            $subject_id = $_POST['sel_subject'];

            // Check if all fields are filled
            if ($course_id && $semester_id && $attendance_date && $hour && $subject_id) {
                // Convert date to YYYYMMDD for tbl_attendance
                $attendance_date_formatted = str_replace("-", "", $attendance_date);

                // Get day of the week (e.g., Monday)
                $day = date('l', strtotime($attendance_date));

                // Verify subject is in timetable and assigned to teacher
                $selTimetable = "SELECT * FROM tbl_timetable t
                                 INNER JOIN tbl_assignsubject a ON t.subject_id=a.subject_id
                                 WHERE t.timetable_day='$day' AND t.timetable_hour='$hour'
                                 AND t.semester_id='$semester_id' AND t.subject_id='$subject_id'
                                 AND a.course_id='$course_id' AND a.teacher_id='$teacher_id'";
                $resultTimetable = $con->query($selTimetable);
                if ($resultTimetable->num_rows == 0) {
                    echo '<p class="error">Selected subject is not scheduled or not assigned to you.</p>';
                    exit;
                }

                // Get class for the course and semester
                $selClass = "SELECT c.class_id FROM tbl_class c 
                             INNER JOIN tbl_classsem cs ON c.class_id=cs.class_id 
                             WHERE c.course_id='$course_id' AND cs.semester_id='$semester_id'";
                $resultClass = $con->query($selClass);
                if ($class = $resultClass->fetch_assoc()) {
                    $class_id = $class['class_id'];

                    // Fetch students in the class
                    $selStudents = "SELECT student_id, student_name FROM tbl_student WHERE class_id='$class_id'";
                    $resultStudents = $con->query($selStudents);

                    if ($resultStudents->num_rows > 0) {
                        ?>
                        <h3>Mark Attendance for <?php echo $attendance_date; ?> (Hour: <?php echo $hour; ?>)</h3>
                        <table>
                            <tr>
                                <th>Student Name</th>
                                <th>Attendance</th>
                            </tr>
                            <?php
                            while ($student = $resultStudents->fetch_assoc()) {
                                $student_id = $student['student_id'];
                                // Check existing attendance
                                $selAttendance = "SELECT attendance_status FROM tbl_attendance 
                                                 WHERE student_id='$student_id' AND teacher_id='$teacher_id' 
                                                 AND attendance_date='$attendance_date_formatted' AND attendance_hour='$hour'";
                                $resultAttendance = $con->query($selAttendance);
                                $status = $resultAttendance->fetch_assoc()['attendance_status'] ?? '';
                                ?>
                                <tr>
                                    <td><?php echo $student['student_name']; ?></td>
                                    <td>
                                        <select name="attendance[<?php echo $student_id; ?>]">
                                            <option value="1" <?php echo $status == '1' ? 'selected' : ''; ?>>Present</option>
                                            <option value="0" <?php echo $status == '0' ? 'selected' : ''; ?>>Absent</option>
                                        </select>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            <tr>
                                <td colspan="2">
                                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>" />
                                    <input type="hidden" name="semester_id" value="<?php echo $semester_id; ?>" />
                                    <input type="hidden" name="attendance_date" value="<?php echo $attendance_date_formatted; ?>" />
                                    <input type="hidden" name="attendance_hour" value="<?php echo $hour; ?>" />
                                    <input type="submit" name="btn_save" value="Save Attendance" />
                                </td>
                            </tr>
                        </table>
                        <?php
                    } else {
                        echo '<p class="error">No students found for this class.</p>';
                    }
                } else {
                    echo '<p class="error">No class found for this course and semester.</p>';
                }
            } else {
                echo '<p class="error">Please fill all fields.</p>';
            }
        }

        // Handle saving attendance
        if (isset($_POST['btn_save'])) {
            $course_id = $_POST['course_id'];
            $semester_id = $_POST['semester_id'];
            $attendance_date = $_POST['attendance_date'];
            $hour = $_POST['attendance_hour'];
            $attendance = $_POST['attendance'];

            // Save attendance for each student
            foreach ($attendance as $student_id => $status) {
                // Check if attendance exists
                $selAttendance = "SELECT attendance_id FROM tbl_attendance 
                                 WHERE student_id='$student_id' AND teacher_id='$teacher_id' 
                                 AND attendance_date='$attendance_date' AND attendance_hour='$hour'";
                $resultAttendance = $con->query($selAttendance);

                if ($resultAttendance->num_rows > 0) {
                    // Update existing attendance
                    $upQry = "UPDATE tbl_attendance SET attendance_status='$status' 
                              WHERE student_id='$student_id' AND teacher_id='$teacher_id' 
                              AND attendance_date='$attendance_date' AND attendance_hour='$hour'";
                    $con->query($upQry);
                } else {
                    // Insert new attendance
                    $insQry = "INSERT INTO tbl_attendance (student_id, teacher_id, semester_id, course_id, attendance_date, attendance_hour, attendance_status) 
                               VALUES ('$student_id', '$teacher_id', '$semester_id', '$course_id', '$attendance_date', '$hour', '$status')";
                    $con->query($insQry);
                }
            }
            echo "<script>alert('Attendance saved successfully.'); window.location='Attendance.php';</script>";
        }
        ?>
    </form>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
    // Load semesters when course is selected
    function getSemester(course_id) {
        $.ajax({
            url: "../Assets/Ajaxpages/AjaxSemester.php?course_id=" + course_id,
            success: function(result) {
                $("#sel_semester").html(result);
                updateSubjects();
            }
        });
    }

    // Load subjects when course, semester, date, or hour changes
    function updateSubjects() {
        var course_id = $("#sel_course").val();
        var semester_id = $("#sel_semester").val();
        var date = $("#attendance_date").val();
        var hour = $("#sel_hour").val();

        if (course_id && semester_id && date && hour) {
            var day = new Date(date).toLocaleDateString('en-US', { weekday: 'long' });
            $.ajax({
                url: "../Assets/Ajaxpages/AjaxSub.php",
                type: "GET",
                data: {
                    course_id: course_id,
                    semester_id: semester_id,
                    hour: hour,
                    day: day,
                    teacher_id: <?php echo $teacher_id; ?>
                },
                success: function(result) {
                    $("#sel_subject").html(result);
                }
            });
        } else {
            $("#sel_subject").html("<option value=''>Select Subject</option>");
        }
    }
    </script>
</body>
</html>

<?php
include('Foot.php');
?>