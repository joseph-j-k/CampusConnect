<?php
include("Head.php");
include("../Assets/Connection/Connection.php");

// --------------------------- FETCH COUNTS ---------------------------

// Total Students
$studentQuery = "SELECT COUNT(*) AS total_students FROM tbl_student";
$studentResult = $con->query($studentQuery);
$studentCount = ($studentResult && $row = $studentResult->fetch_assoc()) ? $row['total_students'] : 0;

// Total Teachers
$teacherQuery = "SELECT COUNT(*) AS total_teachers FROM tbl_teacher";
$teacherResult = $con->query($teacherQuery);
$teacherCount = ($teacherResult && $row = $teacherResult->fetch_assoc()) ? $row['total_teachers'] : 0;

// Total Classes
$classQuery = "SELECT COUNT(*) AS total_classes FROM tbl_class";
$classResult = $con->query($classQuery);
$classCount = ($classResult && $row = $classResult->fetch_assoc()) ? $row['total_classes'] : 0;

// Total Attendance Records
$attendanceCountQuery = "SELECT COUNT(*) AS total_attendance FROM tbl_attendance";
$attendanceCountResult = $con->query($attendanceCountQuery);
$attendanceCount = ($attendanceCountResult && $row = $attendanceCountResult->fetch_assoc()) ? $row['total_attendance'] : 0;

// --------------------------- ATTENDANCE ANALYTICS ---------------------------

$attendanceQuery = "
    SELECT attendance_date, 
           SUM(CASE WHEN attendance_status = 1 THEN 1 ELSE 0 END) AS present_count,
           SUM(CASE WHEN attendance_status = 0 THEN 1 ELSE 0 END) AS absent_count
    FROM tbl_attendance
    GROUP BY attendance_date
    ORDER BY attendance_date ASC
";
$result = $con->query($attendanceQuery);

$dates = [];
$presents = [];
$absents = [];

while ($row = $result->fetch_assoc()) {
    $dateObj = DateTime::createFromFormat('Ymd', $row['attendance_date']);
    $formatted_date = $dateObj ? $dateObj->format('d M') : $row['attendance_date'];
    $dates[] = $formatted_date;
    $presents[] = (int)$row['present_count'];
    $absents[] = (int)$row['absent_count'];
}

// --- Summary ---
$total_present = array_sum($presents);
$total_absent = array_sum($absents);
$total_records = $total_present + $total_absent;
$attendance_percent = $total_records > 0 ? round(($total_present / $total_records) * 100, 2) : 0;
?>

<!-- ========================= MAIN DASHBOARD ========================= -->
<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Admin Dashboard</h3>
        <h6 class="text-muted">Overview of student, teacher, and attendance analytics</h6>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">Settings</a>
        <a href="#" class="btn btn-primary btn-round">Manage Users</a>
      </div>
    </div>

    <!-- ---------------------- TOP 4 STATS CARDS ---------------------- -->
    <div class="row">
      <!-- Students -->
      <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-icon">
                <div class="icon-big text-center icon-primary bubble-shadow-small">
                  <i class="fas fa-user-graduate"></i>
                </div>
              </div>
              <div class="col col-stats ms-3 ms-sm-0">
                <div class="numbers">
                  <p class="card-category">Students</p>
                  <h4 class="card-title"><?php echo $studentCount; ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Teachers -->
      <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-icon">
                <div class="icon-big text-center icon-info bubble-shadow-small">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
              </div>
              <div class="col col-stats ms-3 ms-sm-0">
                <div class="numbers">
                  <p class="card-category">Teachers</p>
                  <h4 class="card-title"><?php echo $teacherCount; ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Classes -->
      <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-icon">
                <div class="icon-big text-center icon-success bubble-shadow-small">
                  <i class="fas fa-school"></i>
                </div>
              </div>
              <div class="col col-stats ms-3 ms-sm-0">
                <div class="numbers">
                  <p class="card-category">Classes</p>
                  <h4 class="card-title"><?php echo $classCount; ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance Records -->
      <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-icon">
                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                  <i class="fas fa-calendar-check"></i>
                </div>
              </div>
              <div class="col col-stats ms-3 ms-sm-0">
                <div class="numbers">
                  <p class="card-category">Attendance Records</p>
                  <h4 class="card-title"><?php echo $attendanceCount; ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ---------------------- ATTENDANCE CHART ---------------------- -->
    <div class="row">
      <div class="col-md-8">
        <div class="card card-round">
          <div class="card-header">
            <div class="card-head-row">
              <div class="card-title">Attendance Statistics (All Students)</div>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-container" style="min-height: 375px">
              <canvas id="statisticsChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Attendance Summary -->
      <div class="col-md-4">
        <div class="card card-primary card-round">
          <div class="card-header">
            <div class="card-head-row">
              <div class="card-title">Overall Attendance</div>
            </div>
          </div>
          <div class="card-body pb-0 text-center">
            <h1><?php echo $attendance_percent; ?>%</h1>
            <p class="text-muted">Overall Attendance (All Students)</p>
            <div class="progress-container">
              <div class="progress-bar bg-info" style="width:<?php echo $attendance_percent; ?>%">
                <?php echo $attendance_percent; ?>%
              </div>
            </div>
            <br>
            <p><b>Present:</b> <?php echo $total_present; ?> |
               <b>Absent:</b> <?php echo $total_absent; ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statisticsChart').getContext('2d');
const statisticsChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($dates); ?>,
    datasets: [
      {
        label: 'Present',
        data: <?php echo json_encode($presents); ?>,
        backgroundColor: '#4e73df',
        borderRadius: 6
      },
      {
        label: 'Absent',
        data: <?php echo json_encode($absents); ?>,
        backgroundColor: '#e74a3b',
        borderRadius: 6
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      title: { display: true, text: 'Attendance Overview (All Students)' }
    },
    scales: {
      x: { grid: { display: false } },
      y: { beginAtZero: true, ticks: { stepSize: 1 } }
    }
  }
});
</script>

<?php include("Foot.php"); ?>
