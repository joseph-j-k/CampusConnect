<?php
$result='';
if(isset($_POST['btn_largest']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$num3=$_POST['txt_num3'];
	if($num1>$num2)
	{
		$result=$num1;	
	}
	else if($num2>$num3)
	{
		$result=$num2;
	}
	else
	{
		$result=$num3;
	}
	
}
?>











<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Number 1</td>
      <td><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>Number 2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td>Number 3</td>
      <td><label for="txt_num3"></label>
      <input type="text" name="txt_num3" id="txt_num3" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_largest" id="btn_largest" value="Largest" />
      </div></td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result ?></td>
    </tr>
  </table>
</form>
