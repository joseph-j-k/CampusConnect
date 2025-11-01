<?php
include('Head.php');
session_start();

if (!isset($_SESSION['tid'])) {
    ?>
    <script>
        alert("Please log in first.");
        window.location = "Login.php";
    </script>
    <?php
    exit;
}

include("../Assets/Connection/Connection.php");

$teacher_id = $_SESSION['tid'];
$query = "SELECT teacher_name, teacher_photo FROM tbl_teacher WHERE teacher_id='$teacher_id'";
$result = $con->query($query);

if ($row = $result->fetch_assoc()) {
    $teacher_name = $row['teacher_name'];
    $teacher_photo = "../Assets/Files/Teacher/" . $row['teacher_photo'];
} else {
    $teacher_name = "Teacher";
    $teacher_photo = "../Assets/Files/default-teacher.jpg";
}
?>

<!-- Teacher Home Section -->
<div class="teacher-home">
    <style>
        /* ====== Scoped styling (won't affect header/footer) ====== */
        .teacher-home {
            text-align: center;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #cce5ff, #e8f0ff);
            padding: 40px 20px;
            min-height: calc(100vh - 150px);
            position: relative;
            overflow: hidden;
        }

        .teacher-home h2 {
            color: #2c3e50;
            font-size: 28px;
            margin-top: 20px;
            font-weight: 600;
        }

        .teacher-home h4 {
            color: #4a4a4a;
            margin-top: 10px;
            font-weight: 400;
        }

        .teacher-home img.teacher-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            object-fit: cover;
            margin-top: 20px;
        }

        .teacher-home .banner-img {
            width: 100%;
            max-width: 750px;
            margin-top: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .teacher-home .quote {
            margin-top: 40px;
            color: #555;
            font-style: italic;
            font-size: 18px;
        }

        /* Decorative shapes */
        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(100, 181, 246, 0.2);
            z-index: 0;
        }
        .circle.one {
            width: 150px;
            height: 150px;
            top: 50px;
            left: -50px;
        }
        .circle.two {
            width: 250px;
            height: 250px;
            bottom: 50px;
            right: -100px;
        }
    </style>

    <!-- Decorative Circles -->
    <div class="circle one"></div>
    <div class="circle two"></div>

    <!-- Teacher Info -->
    <h2>Welcome, <?php echo htmlspecialchars($teacher_name); ?> 👋</h2>
    <h4>Empowering young minds with knowledge and creativity!</h4>

    <!-- Main Banner Image -->
    <img src="https://cdn.vectorstock.com/i/1000v/63/67/banner-design-of-happy-teachers-day-vector-39186367.jpg"
         alt="Teacher Banner" class="banner-img" />

    <!-- Quote Section -->
    <p class="quote">
        “A good teacher can inspire hope, ignite the imagination, and instill a love of learning.”  
        <br> — Brad Henry
    </p>
</div>

<?php
include('Foot.php');
?>
