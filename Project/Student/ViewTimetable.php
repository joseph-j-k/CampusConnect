<?php
include('Head.php'); 
?>
<?php
include("../Assets/Connection/Connection.php");


function createSubjectDisplay($Con, $semester_id, $course_id, $hour, $day) {
    $selQry = "SELECT s.subject_name 
               FROM tbl_timetable t 
               INNER JOIN tbl_subject s ON t.subject_id = s.subject_id 
               WHERE t.timetable_day='$day' 
               AND t.timetable_hour='$hour' 
               AND t.semester_id='$semester_id' 
               AND s.course_id='$course_id'";
    $result = $Con->query($selQry);
    if ($data = $result->fetch_assoc()) {
        return $data['subject_name'];
    }
    return "Free";
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Student Timetable</title>
    <style>
        /* Timetable Page Styles */
#tab h1 {
    color: #2c3e50;
    margin: 15px 0;
    font-size: 26px;
}

table {
    border-collapse: collapse;
    width: 80%;
    margin: 20px auto;
    font-family: Arial, sans-serif;
    font-size: 14px;
}

th, td {
    border: 1px solid #dee2e6;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #f8f9fa;
    font-weight: bold;
}

tr:nth-child(even) {
    background: #fdfdfd;
}

tr:hover {
    background: #f1f7ff;
    transition: 0.2s;
}

#lunch {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    background: #ff6b6b;
    color: #fff;
    letter-spacing: 3px;
    border-radius: 6px;
}
#lunch p {
    margin: 0;
}

    </style>
</head>
<body>
<div id="tab" align="center">
    <h1 align="center">Your Timetable</h1>
    <?php
    if (!isset($_SESSION['sid'])) {
        ?>
        <script>
            alert("Please log in to view your timetable.");
            window.location = "Login.php";
        </script>
        <?php
        exit;
    }
    $student_id = $_SESSION['sid'];
    
    // Get student's class_id
    $selStudent = "SELECT class_id FROM tbl_student WHERE student_id='$student_id'";
    $resultStudent = $con->query($selStudent);
    if ($rowStudent = $resultStudent->fetch_assoc()) {
        $class_id = $rowStudent['class_id'];
    } else {
        ?>
        <script>
            alert("Student not found.");
            window.location = "Login.php";
        </script>
        <?php
        exit;
    }
    
    // Get the latest semester_id for the class
    $selClassSem = "SELECT semester_id FROM tbl_classsem WHERE class_id='$class_id' ORDER BY classsem_id DESC LIMIT 1";
    $resultClassSem = $con->query($selClassSem);
    if ($rowClassSem = $resultClassSem->fetch_assoc()) {
        $semester_id = $rowClassSem['semester_id'];
    } else {
        ?>
        <script>
            alert("No semester found for your class.");
            window.location = "Home.php";
        </script>
        <?php
        exit;
    }
    
    // Get course_id for the class
    $selClass = "SELECT course_id FROM tbl_class WHERE class_id='$class_id'";
    $resultClass = $con->query($selClass);
    if ($rowClass = $resultClass->fetch_assoc()) {
        $course_id = $rowClass['course_id'];
    } else {
        ?>
        <script>
            alert("Class information not found.");
            window.location = "Home.php";
        </script>
        <?php
        exit;
    }
    
    // Get semester name for display
    $selSemester = "SELECT semester_name FROM tbl_semester WHERE semester_id='$semester_id'";
    $resultSemester = $con->query($selSemester);
    $semester_name = $resultSemester->fetch_assoc()['semester_name'];
    
    // Get course name for display
    $selCourse = "SELECT course_name FROM tbl_course WHERE course_id='$course_id'";
    $resultCourse = $con->query($selCourse);
    $course_name = $resultCourse->fetch_assoc()['course_name'];
    ?>
    
    <h3>Timetable for <?php echo $course_name; ?> - Semester <?php echo $semester_name; ?></h3>
    <table border="1">
        <tr>
            <th>Day</th>
            <th>9:30-10:30</th>
            <th>10:30-11:30</th>
            <th>11:45-12:45</th>
            <th>12:45-1:45</th>
            <th>1:45-2:30</th>
            <th>2:30-3:30</th>
        </tr>
        <?php
        $days = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday");
        foreach ($days as $day) {
            echo '<tr>';
            echo '<td height="38">' . $day . '</td>';
            for ($i = 1; $i <= 6; $i++) {
                            if($i==4)
                            {
                                if($day=='Monday')
                                {
                                    echo '<td rowspan="6"><div id="lunch"><p>L</p><p>U</p><p>N</p><p>C</p><p>H</p></div></td>';
                                    continue;
                                }
                                
                            } else {
                                echo '<td>';
                               echo createSubjectDisplay($con, $semester_id, $course_id, $i, $day);

                                echo '</td>';
                            }
                        }
            echo '</tr>';
        }
        ?>
    </table>
</div>
</body>
</html>

<?php
include('Foot.php');
?>