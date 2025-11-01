<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
function createSubjectOptions($con, $semester, $course, $hour, $day) {
     echo "hi";
   echo $selQry = "SELECT * FROM tbl_subject s 
               INNER JOIN tbl_assignsubject a ON s.subject_id = a.subject_id 
               WHERE a.semester_id='$semester' AND a.course_id='$course'";
    $result = $con->query($selQry);
    while ($data = $result->fetch_assoc()) {
        $selQry1 = "SELECT * FROM tbl_timetable t 
                    INNER JOIN tbl_subject s ON t.subject_id = s.subject_id 
                    WHERE t.timetable_day='$day' AND t.timetable_hour='$hour' 
                    AND t.semester_id='$semester' AND s.course_id='$course' 
                    AND t.subject_id='" . $data['subject_id'] . "'";
        $data1 = $con->query($selQry1);
        if ($row1 = $data1->fetch_assoc()) {
            echo '<option selected value="' . $data['subject_id'] . '">' . $data['subject_name'] . '</option>';
        } else {
            echo '<option value="' . $data['subject_id'] . '">' . $data['subject_name'] . '</option>';
        }
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Timetable</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8e44ad 0%, #3498db 100%);
        }

        h1 {
            color: #fff;
            text-align: center;
            margin: 30px 0;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            font-weight: 700;
        }

        #tab {
            max-width: 1400px;
            margin: 0 auto;
            margin-top : 100px;
        }

        form {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 20px;
        }

        /* Filter row styling */
        table tr:first-child td {
            padding: 12px;
            border: none;
            font-weight: 600;
            color: #333;
        }

        table tr:first-child select,
        table tr:first-child input[type="submit"],
        table tr:first-child input[type="reset"] {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        table tr:first-child select {
            width: 100%;
            cursor: pointer;
            background-color: #fff;
        }

        table tr:first-child select:focus {
            outline: none;
            border-color: #8e44ad;
            box-shadow: 0 0 0 3px rgba(142, 68, 173, 0.1);
        }

        table tr:first-child input[type="submit"],
        table tr:first-child input[type="reset"] {
            background: linear-gradient(135deg, #8e44ad 0%, #3498db 100%);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
        }

        table tr:first-child input[type="submit"]:hover,
        table tr:first-child input[type="reset"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(142, 68, 173, 0.4);
        }

        table tr:first-child input[type="reset"] {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        /* Timetable header row */
        table tr:nth-child(2) td {
            background: linear-gradient(135deg, #8e44ad 0%, #3498db 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px 10px;
            font-size: 0.9em;
            text-align: center;
            border: 2px solid #fff;
        }

        table tr:nth-child(2) td:first-child {
            border-top-left-radius: 10px;
        }

        table tr:nth-child(2) td:last-child {
            border-top-right-radius: 10px;
        }

        /* Timetable data rows */
        table tr:not(:first-child):not(:nth-child(2)) td {
            padding: 15px 10px;
            border: 2px solid #e0e0e0;
            background-color: #fff;
            text-align: center;
            color: #333;
            font-weight: 500;
        }

        table tr:not(:first-child):not(:nth-child(2)):hover td {
            background-color: #f8f9fa;
        }

        /* Day column styling */
        table tr:not(:first-child):not(:nth-child(2)) td:first-child {
            background: linear-gradient(135deg, #8e44ad 0%, #3498db 100%);
            color: white;
            font-weight: 600;
            font-size: 1.05em;
        }

        /* Last row rounded corners */
        table tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }

        table tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
        }

        /* Lunch cell styling */
        #lunch {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%);
            color: white;
            font-weight: 700;
            font-size: 1.3em;
            letter-spacing: 3px;
            height: 100%;
            border-radius: 5px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.1);
        }

        #lunch p {
            margin: 2px 0;
        }

        /* Subject select dropdown in timetable */
        #sel_subject {
            width: 100%;
            padding: 8px 10px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.9em;
            cursor: pointer;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }

        #sel_subject:focus {
            outline: none;
            border-color: #8e44ad;
            box-shadow: 0 0 0 3px rgba(142, 68, 173, 0.1);
            background-color: #fff;
        }

        #sel_subject:hover {
            border-color: #8e44ad;
        }

        @media (max-width: 1200px) {
            h1 {
                font-size: 2em;
            }
            
            form {
                padding: 20px;
                overflow-x: auto;
            }

            table {
                min-width: 900px;
            }

            table tr:first-child td {
                display: block;
                width: 100%;
                padding: 8px;
            }

            table tr:first-child select,
            table tr:first-child input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<div id="tab" align="center">
    <h1>Timetable Management</h1>
    <form id="form1" name="form1" method="POST" action="">
        <table border="1">
            <tr>
                <td>Department</td>
                <td>
                    <select name="sel_department" id="sel_department" onchange="getCourse(this.value)"  required>
                        <option value="">--Select--</option>
                        <?php
                        $selQry = "SELECT * FROM tbl_department";
                        $result = $con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                            echo '<option value="' . $data['department_id'] . '">' . $data['department_name'] . '</option>';
                        }
                        ?>
                    </select>
                </td>
                <td>Course</td>
                <td>
                    <select name="sel_course" id="sel_course">
                        <option value="">--Select--</option>
                    </select>
                </td>
                <td>Semester</td>
                <td>
                    <select name="sel_semester" id="sel_semester">
                        <option value="">--Select--</option>
                        <?php
                        $selQry = "SELECT * FROM tbl_semester";
                        $result = $con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                            echo '<option value="' . $data['semester_id'] . '">' . $data['semester_name'] . '</option>';
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="submit" name="btn_submit" value="Submit" />
                </td>
                <td>
                    <input type="reset" name="btn_reset" value="Reset" onclick="window.location='Timetable.php'" />
                </td>
            </tr>
            <?php
            if (isset($_POST['btn_submit'])) {
                $course_id = $_POST["sel_course"];
                $semester = $_POST["sel_semester"];
                if ($course_id != "" && $semester != "") {
                    ?>
                    <tr>
                        <td>Day</td>
                        <td>9:30-10:30</td>
                        <td>10:30-11:30</td>
                        <td>11:45-12:45</td>
                        <td>12:45-1:45</td>
                        <td>1:45-2:30</td>
                        <td>2:30-3:30</td>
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
                                
                            }

                             else {
                                echo '<td>';
                                echo "<select id='sel_subject' onchange='submitTimetable($i, $semester, this.value, \"$day\", $course_id)'>";
                                echo '<option value="">Select</option>';
                                createSubjectOptions($con, $semester, $course_id, $i, $day);
                                echo '</select>';
                                echo '</td>';
                            }
                        }
                        echo '</tr>';
                    }
                } else {
                    ?>
                    <script>
                        alert("Select Course and Semester");
                        window.location = "Timetable.php";
                    </script>
                    <?php
                }
            }
            ?>
        </table>
    </form>
</div>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getCourse(did) {
    $.ajax({
        url: "../Assets/Ajaxpages/AjaxCourse.php?did=" + did,
        success: function(result) {
            $("#sel_course").html(result);
        }
    });
}

function submitTimetable(hour, semester, subject, day, course_id) {
    $.ajax({
        url: "../Assets/Ajaxpages/AjaxTimeTable.php?hour=" + hour + "&semester=" + semester + "&subject=" + subject + "&day=" + day + "&course_id=" + course_id,
        success: function(html) {
           window.location = "Timetable.php?sel_course=" + course_id + "&sel_semester=" + semester + "&btn_submit=Submit";
        }
    });
}
</script>
</body>
</html>
<?php include("Foot.php") ?>