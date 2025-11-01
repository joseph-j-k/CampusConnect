<?php
include("../assets/connection/connection.php");
include('Head.php');

if(isset($_POST['btn_submit']))
{
  $Title=$_POST['txt_title'];
  $Content=$_POST['txt_content'];
  $insQry="insert into tbl_complaint (complaint_title,complaint_content,complaint_date,student_id) 
           values ('".$Title."','".$Content."',curdate(),'".$_SESSION['sid']."')";
		
  if($con->query($insQry))
  {
    ?>
    <script> 
      alert("Complaint Submitted");
      window.location="Complaint.php";
    </script>
    <?php
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint</title>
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
  <h2>📢 Submit Complaint</h2>
  <form method="post" action="">
    <label for="txt_title">Title</label>
    <input type="text" name="txt_title" id="txt_title" required />

    <label for="txt_content" style="margin-top:15px;">Content</label>
    <textarea name="txt_content" id="txt_content" rows="5" required></textarea>

    <div style="text-align:center; margin-top:20px;">
      <input type="submit" name="btn_submit" value="Submit Complaint" class="btn btn-submit" />
    </div>
  </form>
</div>

<!-- Complaint History Table -->
<div class="profile-card table-container">
  <h2>📜 My Complaints</h2>
  <table class="complaint-table">
    <tr>
      <th>Sl.No</th>
      <th>Title</th>
      <th>Content</th>
      <th>Date</th>
      <th>Reply</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $selQry="select * from tbl_complaint where student_id='".$_SESSION['sid']."'";
    $selRow=$con->query($selQry);
    while($selData=$selRow->fetch_assoc())
    {
      $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $selData['complaint_title'] ?></td>
        <td><?php echo $selData['complaint_content'] ?></td>
        <td><?php echo $selData['complaint_date'] ?></td>
        <td>
          <?php echo ($selData['complaint_status']==1) ? $selData['complaint_reply'] : 'Not Replied'; ?>
        </td>
        <td>
          <a href="ComplaintDelete.php?did=<?php echo $selData['complaint_id']?>" style="color:red;">Delete</a>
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
