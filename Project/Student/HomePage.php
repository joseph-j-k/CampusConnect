<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Student HomePage</title>
</head>

<body>
Welcome Student <br/>
<a href="MyProfile.php">My Profile</a><a href="Complaint.php">Complaint</a>
<a href="ViewAttendance.php">My Attendance</a>
<a href="ViewTimetable.php">Student Timetable</a>
</body>
</html> -->

<?php 
include("../Assets/Connection/Connection.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Presence+</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../Assets/Templates/Main/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../Assets/Templates/Main/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../Assets/Templates/Main/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../Assets/Templates/Main/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../Assets/Templates/Main/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="HomePage.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-book me-3"></i>Presence+</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="HomePage.php" class="nav-item nav-link active">Home</a>
                 <a href="MyProfile.php" class="nav-item nav-link active">MyProfile</a>
                 <a href="ViewAttendance.php" class="nav-item nav-link active">ViewAttendance</a>
                 <a href="ViewTimetable.php" class="nav-item nav-link active">ViewTimetable</a>
                 <a href="Complaint.php" class="nav-item nav-link active">Complaint</a>
                 <a href="FeedBack.php" class="nav-item nav-link active">FeedBack</a>
                    <a href="../Logout.php" class="nav-item nav-link active">Logout</a>
                    
                <!-- <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="team.html" class="dropdown-item">Our Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div> -->
                <!-- <a href="./Guest/UserRegistration.php" class="nav-item nav-link">Signup</a>
            </div>
            <a href="./Guest/login.php" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Login<i class="fa fa-arrow-right ms-3"></i></a>
        </div> -->
    </nav>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
        <!-- Slide 1 -->
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="../Assets/Templates/Main/img/carousel-1.jpg" alt="Online Attendance Registration Slide 1">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, 0.7);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-sm-10 col-lg-8">
                            <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Secure & Efficient</h5>
                            <h1 class="display-3 text-white animated slideInDown">Online Attendance Registration System</h1>
                            <p class="fs-5 text-white mb-4 pb-2">Easily track and manage student attendance from anywhere. Our platform ensures secure, real-time, and paperless attendance logging.</p>
                            <!-- <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Learn More</a>
                            <a href="#" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Register Now</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="../Assets/Templates/Main/img/carousel-2.jpg" alt="Online Attendance Registration Slide 2">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, 0.7);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-sm-10 col-lg-8">
                            <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Access Anytime</h5>
                            <h1 class="display-3 text-white animated slideInDown">Register Attendance From Any Device</h1>
                            <p class="fs-5 text-white mb-4 pb-2">Whether you're in the classroom or working remotely, our attendance system allows fast and simple check-ins via phone, tablet, or computer.</p>
                            <!-- <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">How It Works</a>
                            <a href="#" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Start Now</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Service Start -->
    <div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Student Module -->
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-user-graduate text-primary mb-4"></i>
                        <h5 class="mb-3">Student Module</h5>
                        <p>Students can register attendance, view schedules, track performance, and receive announcements in real-time.</p>
                    </div>
                </div>
            </div>

            <!-- Teacher Module -->
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-chalkboard-teacher text-primary mb-4"></i>
                        <h5 class="mb-3">Teacher Module</h5>
                        <p>Teachers can mark attendance, manage class records, assign tasks, and communicate with students and parents.</p>
                    </div>
                </div>
            </div>

            <!-- Parent Module -->
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-users text-primary mb-4"></i>
                        <h5 class="mb-3">Parent Module</h5>
                        <p>Parents can monitor attendance, view academic progress, and receive notifications and feedback from teachers.</p>
                    </div>
                </div>
            </div>

            <!-- Admin/System Module -->
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-cogs text-primary mb-4"></i>
                        <h5 class="mb-3">Admin Panel</h5>
                        <p>Admins can manage users, configure attendance rules, generate reports, and oversee the entire system efficiently.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Service End -->


    <!-- About Start -->
                    <div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Image Section (Teacher / Student / Parent image) -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="../Assets/Templates/Main/img/about.jpg" alt="eLearning" style="object-fit: cover;">
                </div>
            </div>

            <!-- Text Section -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <h6 class="section-title bg-white text-start text-primary pe-3">About Our Attendance Registration Platform</h6>
                <h1 class="mb-4">Welcome to Online Attendance Registration</h1>
                <p class="mb-4">Our platform enables seamless attendance management for students, teachers, and parents. Whether you're a teacher marking attendance, a student checking your status, or a parent staying updated, we’ve got you covered.</p>
                <p class="mb-4">With real-time updates and easy-to-use features, we ensure that your attendance records are accurate, up-to-date, and accessible at all times. Join our platform to streamline attendance tracking and communication.</p>

                <!-- Features List -->
                <div class="row gy-2 gx-4 mb-4">
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Real-time Attendance Updates</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Easy Access for Teachers</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Instant Notifications for Parents</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Secure & Accurate Data</p>
                    </div>
                </div>

                <!-- Read More Button -->
                <a class="btn btn-primary py-3 px-5 mt-2" href="#">Learn More</a>
            </div>
        </div>
    </div>
</div>

    <!-- About End -->


    <!-- Categories Start -->
    <div class="container-xxl py-5 category">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
            <h1 class="mb-5">Course Categories</h1>
        </div>
        <div class="row g-3">
            <div class="col-lg-7 col-md-6">
                <div class="row g-3">
                    <!-- Physics -->
                    <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                        <a class="position-relative d-block overflow-hidden bg-light text-center py-5" href="#">
                            <i class="fa fa-3x fa-atom text-primary mb-3"></i>
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">Physics</h5>
                                <small class="text-primary">35 Courses</small>
                            </div>
                        </a>
                    </div>
                    <!-- BCA -->
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                        <a class="position-relative d-block overflow-hidden bg-light text-center py-5" href="#">
                            <i class="fa fa-3x fa-laptop-code text-primary mb-3"></i>
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">BCA</h5>
                                <small class="text-primary">28 Courses</small>
                            </div>
                        </a>
                    </div>
                    <!-- MCA -->
                    <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                        <a class="position-relative d-block overflow-hidden bg-light text-center py-5" href="#">
                            <i class="fa fa-3x fa-network-wired text-primary mb-3"></i>
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">MCA</h5>
                                <small class="text-primary">22 Courses</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- BSc -->
            <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                <a class="position-relative d-block h-100 overflow-hidden bg-light text-center d-flex flex-column justify-content-center align-items-center" href="#">
                    <i class="fa fa-3x fa-flask text-primary mb-3"></i>
                    <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                        <h5 class="m-0">BSc</h5>
                        <small class="text-primary">30 Courses</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

    <!-- Categories Start -->


    

<style>
    .team-item {
    height: 400px; /* Fixed height for the card */
    display: flex;
    flex-direction: column;
}

.team-item .overflow-hidden {
    flex-grow: 1;
    width: 100%;
    height: 200px; /* Limit image height */
    object-fit: cover; /* Ensures the image covers the area without distortion */
}

.text-center {
    padding-top: 10px;
}

</style>
    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h1 class="mb-5">Expert Instructors</h1>
            </div>
            <div class="row g-4">

                <?php
$sel = "SELECT * FROM tbl_teacher ORDER BY teacher_id DESC LIMIT 4";
$res = $con->query($sel);
while ($data = $res->fetch_assoc()) {
?>
    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="team-item bg-light">
            <div class="overflow-hidden">
                <img class="img-fluid" src="../Assets/File/Teacher/<?php echo $data['teacher_photo'];?>" alt="">
            </div>
            <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                <div class="bg-light d-flex justify-content-center pt-2 px-1">
                    <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="text-center p-4">
                <h5 class="mb-0"><?php echo $data['teacher_name']; ?></h5>
                <small><?php echo $data['teacher_email']; ?></small>
            </div>
        </div>
    </div>
<?php
}
?>

                
            </div>
        </div>
    </div>
    <!-- Team End -->


    

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                    <a class="btn btn-link" href="">Privacy Policy</a>
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">FAQs & Help</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Muvattupuzha,Ernakulam,Kerala</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+919947562351</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>Attentance@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="../Assets/Templates/Main/img/course-1.jpg" alt="">
                        </div>
                    </div>
                </div> -->
                <!-- <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#"> Online Attendance Registration </a>, All Right Reserved.

                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a class="border-bottom" href="https://htmlcodex.com">Sreeram.M and John paul</a><br><br>
                        <!-- Distributed By <a class="border-bottom" href="https://themewagon.com">ThemeWagon</a> -->
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Assets/Templates/Main/lib/wow/wow.min.js"></script>
    <script src="../Assets/Templates/Main/lib/easing/easing.min.js"></script>
    <script src="../Assets/Templates/Main/lib/waypoints/waypoints.min.js"></script>
    <script src="../Assets/Templates/Main/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="../Assets/Templates/Main/js/main.js"></script>
</body>

</html>