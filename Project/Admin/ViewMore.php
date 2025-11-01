<?php include("Head.php") ?>
<?php  
include("../Assets/Connection/Connection.php");

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View More</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    min-width: 900px;
}

.data-table tr:first-child td {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 15px 10px;
    font-size: 0.9em;
}

.data-table tr:first-child td:first-child {
    border-top-left-radius: 10px;
}

.data-table tr:first-child td:last-child {
    border-top-right-radius: 10px;
}

.data-table tr:not(:first-child) td {
    padding: 15px 10px;
    border-bottom: 1px solid #f0f0f0;
    color: #333;
    vertical-align: middle;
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

.data-table a {
    text-decoration: none;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.3s ease;
    display: inline-block;
    margin: 2px;
}

.data-table a:first-of-type {
    color: #007bff;
    border: 2px solid #007bff;
}

.data-table a:first-of-type:hover {
    background-color: #007bff;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

.data-table a:last-of-type {
    color: #28a745;
    border: 2px solid #28a745;
}

.data-table a:last-of-type:hover {
    background-color: #28a745;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

@media (max-width: 768px) {
    h1 {
        font-size: 1.8em;
    }
    
    .table-container {
        padding: 20px;
        overflow-x: scroll;
    }
    
    .data-table a {
        display: inline-block;
        margin: 5px 2px;
        font-size: 0.85em;
        padding: 6px 12px;
    }
}
</style>
</head>

<body>
<h1>View More Details</h1>
<form id="form1" name="form1" method="post" action="">
  <div class="table-container">
    <table class="data-table">
      <tr>
        <td>SI NO</td>
        <td>NAME</td>
        <td>EMAIL</td>
        <td>CONTACT</td>
        <td>ADDRESS</td>
        <td>Department</td>
        <td>ACTION</td>
      </tr>
      <?php
      $i=0;
         $selQry="select * from tbl_teacher t inner join tbl_department d on t.department_id = d.department_id where teacher_id = '".$_GET["tid"]."'";

      $res=$con->query($selQry);
      while($row=$res->fetch_assoc())
      {
      $i++;
      ?>
      <tr>
       <td><?php echo $i;  ?></td>
        <td><?php echo $row['teacher_name'];?></td>
        <td><?php echo $row['teacher_email'];  ?></td>
        <td><?php echo $row['teacher_contact'];  ?></td>
        <td><?php echo $row['teacher_address'];  ?></td>
        <td><?php echo $row["department_name"];?></td>
        <td><a href="Assignclass.php?tid=<?php echo $row['teacher_id']?>">Class</a>  
        <a href="Assignsubject.php?tid=<?php echo $row['teacher_id']?>">Subject</a>
        </td>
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