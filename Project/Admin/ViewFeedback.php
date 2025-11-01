<?php include("Head.php") ?>
<?php
include("../assets/connection/connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>FeedBack</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

h1 {
    color: #fff;
    text-align: center;
    margin: 30px 0;
    font-size: 2.5em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    font-weight: 700;
}

form {
    max-width: 1200px;
    margin: 0 auto;
}

.table-container {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    overflow-x: auto;
    animation: slideUp 0.6s ease;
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

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border: none;
}

.data-table tr:first-child td {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px;
    font-size: 0.9em;
}

.data-table tr:first-child td:first-child {
    border-top-left-radius: 10px;
}

.data-table tr:first-child td:last-child {
    border-top-right-radius: 10px;
}

.data-table tr:not(:first-child) td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
}

.data-table tr:not(:first-child):hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

.data-table tr:last-child td:first-child {
    border-bottom-left-radius: 10px;
}

.data-table tr:last-child td:last-child {
    border-bottom-right-radius: 10px;
}

.data-table tr:last-child td {
    border-bottom: none;
}

@media (max-width: 768px) {
    h1 {
        font-size: 1.8em;
    }
    
    .table-container {
        padding: 20px;
    }
    
    .data-table {
        font-size: 0.9em;
    }
    
    .data-table tr:not(:first-child) td {
        padding: 10px;
    }
}
</style>
</head>

<body>
<p style="margin-top:100px"></p>
<h1>Feedback</h1>
<form id="form1" name="form1" method="post" action="">
  <div class="table-container">
  <table class="data-table">
    <tr>
      <td>Sl.no</td>
      <td>Student</td>
      <td>Feedback</td>
      <td>Class</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_feedback c inner join tbl_student s on s.student_id=c.student_id inner join tbl_class cl on cl.class_id=s.class_id";
    
    $selRow=$con->query($selQry);
	while($selData=$selRow->fetch_assoc())
	{
		$i++;
	?>

    
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo  $selData['student_name'] ?></td>
      <td><?php echo $selData['feedback_content']?></td>
      <td><?php echo  $selData['class_name'] ?></td>
    </tr>
	<?php
	}
	?>
  </table>
  </div>
</form>
</body>
</html>
<?php include("Foot.php") ?>