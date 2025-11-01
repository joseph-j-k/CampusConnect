<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

// Ensure teacher login
if (!isset($_SESSION['tid'])) {
    ?>
    <script>
        alert("Please log in to view attendance.");
        window.location = "Login.php";
    </script>
    <?php
    exit;
}

$teacher_id = $_SESSION['tid'];

// Fetch teacher details
$selTeacher = "SELECT teacher_name, department_id 
               FROM tbl_teacher 
               WHERE teacher_id='$teacher_id'";
$resultTeacher = $con->query($selTeacher);
if (!$rowTeacher = $resultTeacher->fetch_assoc()) {
    echo "<p class='error'>Teacher not found.</p>";
    exit;
}
$teacher_name = $rowTeacher['teacher_name'];
$department_id = $rowTeacher['department_id'];

// Define fixed hours
$hours = [
    '1' => '9:30-10:30',
    '2' => '10:30-11:30',
    '3' => '11:45-12:45',
    '4' => '12:45-1:45',
    '5' => '1:45-2:30',
    '6' => '2:30-3:30'
];

// Selected course
$selected_course_id = isset($_POST['sel_course']) ? $_POST['sel_course'] : '';

// Fetch semesters
$semester_query = "SELECT DISTINCT s.semester_id, s.semester_name 
                   FROM tbl_semester s 
                   INNER JOIN tbl_assignsubject a ON s.semester_id = a.semester_id 
                   WHERE a.teacher_id='$teacher_id'";
if ($selected_course_id) {
    $semester_query .= " AND a.course_id='$selected_course_id'";
}
$semester_query .= " ORDER BY s.semester_name";
$resultSemesters = $con->query($semester_query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Teacher Attendance Report</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .form-container {
            text-align: center;
            margin: 20px;
            font-family: Arial, sans-serif;
        }
        .form-container select, .form-container input[type="date"], .form-container input[type="submit"] {
            padding: 8px;
            margin: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .form-container input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .form-container input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            text-align: center;
            margin: 10px 0;
            font-family: Arial, sans-serif;
        }
        h2, h3 {
            text-align: center;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

<h2>Attendance Report for <?php echo $teacher_name; ?></h2>

<div class="form-container">
    <form method="post" action="">
        <label for="sel_course">Select Course:</label>
        <select name="sel_course" id="sel_course" required>
            <option value="">--Choose Course--</option>
            <?php
            $selCourses = "SELECT course_id, course_name 
                           FROM tbl_course 
                           WHERE department_id='$department_id'";
            $resultCourses = $con->query($selCourses);
            if ($resultCourses->num_rows == 0) {
                echo "<option value='' disabled>No courses found</option>";
            } else {
                while ($course = $resultCourses->fetch_assoc()) {
                    $selected = ($course['course_id'] == $selected_course_id) ? 'selected' : '';
                    echo "<option value='{$course['course_id']}' $selected>{$course['course_name']}</option>";
                }
            }
            ?>
        </select>
        <br><br>

        <label for="sel_semester">Select Semester:</label>
        <select name="sel_semester" id="sel_semester" required>
            <option value="">--Choose Semester--</option>
            <?php
            if ($resultSemesters->num_rows == 0) {
                echo "<option value='' disabled>No semesters found</option>";
            } else {
                while ($semester = $resultSemesters->fetch_assoc()) {
                    $selected = (isset($_POST['sel_semester']) && $_POST['sel_semester'] == $semester['semester_id']) ? 'selected' : '';
                    echo "<option value='{$semester['semester_id']}' $selected>{$semester['semester_name']}</option>";
                }
            }
            ?>
        </select>
        <br><br>

        <label for="start_date">Start Date:</label>
        <input type="date" name="start_date" value="<?php echo isset($_POST['start_date']) ? $_POST['start_date'] : ''; ?>" required>
        <label for="end_date">End Date:</label>
        <input type="date" name="end_date" value="<?php echo isset($_POST['end_date']) ? $_POST['end_date'] : ''; ?>" required>

        <input type="submit" name="btn_view" value="View Attendance">
    </form>
</div>

<?php
if (isset($_POST['btn_view'])) {
    $course_id = $_POST['sel_course'];
    $semester_id = $_POST['sel_semester'];
    $start_date = str_replace("-", "", $_POST['start_date']);
    $end_date = str_replace("-", "", $_POST['end_date']);

    if ($start_date > $end_date) {
        echo '<p class="error">Start date cannot be after end date.</p>';
    } else {
        // Attendance query
        $selAttendance = "SELECT a.attendance_date, a.attendance_hour, a.attendance_status,
                                 s.student_name, sub.subject_name
                          FROM tbl_attendance a
                          INNER JOIN tbl_student s ON a.student_id = s.student_id
                          LEFT JOIN tbl_assignsubject asub ON a.teacher_id = asub.teacher_id 
                               AND a.semester_id = asub.semester_id AND a.course_id = asub.course_id
                          LEFT JOIN tbl_subject sub ON asub.subject_id = sub.subject_id
                          WHERE a.teacher_id='$teacher_id' 
                          AND a.course_id='$course_id' 
                          AND a.semester_id='$semester_id' 
                          AND a.attendance_date BETWEEN '$start_date' AND '$end_date'
                          ORDER BY a.attendance_date, a.attendance_hour, s.student_name";

        $resultAttendance = $con->query($selAttendance);

        if ($resultAttendance === false) {
            echo '<p class="error">Database error: ' . $con->error . '</p>';
        } elseif ($resultAttendance->num_rows > 0) {
            $total = 0;
            $present = 0;
            echo "<table>";
            echo "<tr><th>Date</th><th>Hour</th><th>Student</th><th>Subject</th><th>Status</th></tr>";
            while ($row = $resultAttendance->fetch_assoc()) {
                $total++;
                $status = $row['attendance_status'] == '1' ? 'Present' : 'Absent';
                if ($row['attendance_status'] == '1') $present++;

                $date = DateTime::createFromFormat('Ymd', $row['attendance_date']);
                $formatted_date = $date ? $date->format('d-m-Y') : $row['attendance_date'];
                $hour_display = isset($hours[$row['attendance_hour']]) ? $hours[$row['attendance_hour']] : $row['attendance_hour'];
                $student_name = $row['student_name'];
                $subject_name = $row['subject_name'] ?? 'N/A';

                echo "<tr>
                        <td>$formatted_date</td>
                        <td>$hour_display</td>
                        <td>$student_name</td>
                        <td>$subject_name</td>
                        <td>$status</td>
                      </tr>";
            }
            echo "</table>";

            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
            echo "<h3>Overall Attendance: $percentage%</h3>";

            // Student-wise Summary
            $summaryQuery = "SELECT s.student_name, 
                            SUM(a.attendance_status) AS present_days, 
                            COUNT(a.attendance_id) AS total_days
                            FROM tbl_attendance a
                            INNER JOIN tbl_student s ON a.student_id = s.student_id
                            WHERE a.teacher_id='$teacher_id' 
                            AND a.course_id='$course_id' 
                            AND a.semester_id='$semester_id' 
                            AND a.attendance_date BETWEEN '$start_date' AND '$end_date'
                            GROUP BY s.student_id";
            $summaryResult = $con->query($summaryQuery);

            if ($summaryResult->num_rows > 0) {
                echo "<h3>Student-wise Attendance Summary</h3>";
                echo "<table><tr><th>Student</th><th>Present</th><th>Total</th><th>Percentage</th></tr>";
                while ($sum = $summaryResult->fetch_assoc()) {
                    $percent = round(($sum['present_days'] / $sum['total_days']) * 100, 2);
                    echo "<tr>
                            <td>{$sum['student_name']}</td>
                            <td>{$sum['present_days']}</td>
                            <td>{$sum['total_days']}</td>
                            <td>{$percent}%</td>
                          </tr>";
                }
                echo "</table>";
            }
        } else {
            echo '<p class="error">No attendance records found for the selected criteria.</p>';
        }
    }
}
?>
</body>
</html>

<?php include('Foot.php'); ?>
