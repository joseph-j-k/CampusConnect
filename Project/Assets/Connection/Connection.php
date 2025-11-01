<?php
$Server="localhost";
$User="root";
$Password="";
$Db="db_campus";
$con=mysqli_connect($Server,$User,$Password,$Db);
if(!$con)
{
echo "Connection failed";
}
?>