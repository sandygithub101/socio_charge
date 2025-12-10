<?php
$conn = mysqli_connect('localhost','root','root_charge');
$db = mysqli_select_db($conn,'2706152_sc');

//$conn = mysqli_connect('localhost','root','guptaji');
//$db = mysqli_select_db($conn,'scbrand');


for($i=65;$i<91;$i++)
{
	for($j=65;$j<91;$j++)
	{
		for($k=65;$k<91;$k++)
		{
			$code = chr($i)."".chr($j)."".chr($k);
			//echo($code."<br>");
			//mysqli_query($conn,"insert into tblvcode (vcode) values('".$code."')");
		}
	}
}
//echo('done');
$objRs = mysqli_query($conn,"select * from tblvcode where vcode!=''") or die(mysqli_error($conn));
$row = mysqli_fetch_array($objRs);

echo($row['vcode']." asdfasd");
?>