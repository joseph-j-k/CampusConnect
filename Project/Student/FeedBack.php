<?php
include("../assets/connection/connection.php");
include('Head.php');

if(isset($_POST['btn_submit']))
{
  $Content=$_POST['txt_feedback'];
  $insQry="insert into tbl_feedback (feedback_content,student_id) 
           values ('".$Content."', '".$_SESSION['sid']."')";
		
  if($con->query($insQry))
  {
    ?>
    <script> 
      alert("Feedback Submitted");
      window.location="FeedBack.phpp";
    </script>
    <?php
  }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>FeedBack</title>
<style>
/* Card */
.profile-card {
  max-width: 800px;
  margin: 40px auto;
  padding: 30px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  animation: fadeInUp 0.6s ease-out;
}

/* Header */
.profile-card h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #2c3e50;
}

/* Input Fields */
input[type="text"], textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d1d3e2;
  border-radius: 8px;
  font-size: 15px;
  background: #f9f9fb;
  transition: all 0.3s ease-in-out;
}

input:focus, textarea:focus {
  border-color: #4e73df;
  background: #fff;
  box-shadow: 0 0 6px rgba(78,115,223,0.4);
  outline: none;
}

/* Buttons */
.btn {
  display: inline-block;
  padding: 10px 25px;
  border-radius: 6px;
  font-weight: bold;
  color: #fff;
  cursor: pointer;
  text-decoration: none;
  transition: 0.3s;
}

.btn-submit {
  background: #4e73df;
  border: none;
}

.btn-submit:hover {
  background: #375ab7;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(78,115,223,0.3);
}

/* Complaint Table */
.table-container {
  margin-top: 40px;
  overflow-x: auto;
}

.complaint-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  font-size: 14px;
}

.complaint-table th, .complaint-table td {
  padding: 12px;
  border: 1px solid #e2e6ea;
  text-align: center;
}

.complaint-table th {
  background: #f8f9fc;
  color: #333;
  font-weight: bold;
}

.complaint-table tr:nth-child(even) {
  background: #f9fafc;
}

/* Animation */
@keyframes fadeInUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
</head>
<body>

<div class="profile-card">
  <h2>📢 Submit Feedback</h2>
  <form id="form1" name="form1" method="post" action="">
    <label for="txt_feedback">Feedback</label>
    <textarea name="txt_feedback" id="txt_feedback" rows="5" required></textarea>
    <div style="text-align:center; margin-top:20px;">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit Feedback" class="btn btn-submit" />
    </div>
  </form>
</div>

<!-- Feedback History Table -->
<div class="profile-card table-container">
  <h2>📜 My Feedback</h2>
  <table class="complaint-table">
    <tr>
      <th>Sl.No</th>
      <th>Feedback</th>
      <th>Action</th>
    </tr>
    <?php
    $i = 0;
    $selQry = "select * from tbl_feedback where student_id='" . $_SESSION['sid'] . "'";
    $selRow = $con->query($selQry);
    while ($selData = $selRow->fetch_assoc()) {
      $i++;
    ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $selData['feedback_content'] ?></td>
        <td>
          <a href="FeedbackDelete.php?did=<?php echo $selData['feedback_id'] ?>" style="color:red;">Delete</a>
        </td>
      </tr>
    <?php
    }
    ?>
  </table>
</div>

</body>
</html>
<?php
include('Foot.php');
?>