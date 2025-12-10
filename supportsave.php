<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
	//$objLogin = new User();
	
//die($rootSitePath.'login.php'." ".$_SERVER['HTTP_REFERER']);	
if(strstr($_SERVER['HTTP_REFERER'],$strSiteUrl)!=''){
if($_REQUEST['ctype']!='undefined' and $_REQUEST['ctype']!='')
{	
		$tmpQueryValue["sid"] = $_REQUEST['sid'];
		$tmpQueryValue["ctype"] = $_REQUEST['ctype'];
		$result = $objFunctions->supportSave($tmpQueryValue);
		if($result)
		echo("Successfully Done");
		else
		echo("not done");
		
}
else
{
	echo("not done");
}
	
}
	
?>