<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();

	//$objLogin = new User();
	
//die($rootSitePath.'login.php'." ".$_SERVER['HTTP_REFERER']);	
if(strstr($_SERVER['HTTP_REFERER'],$strSiteUrl)!=''){
if($_REQUEST['ctype']!='undefined' and $_REQUEST['ctype']!='')
{	
		$tmpQueryValue["country"] = $_REQUEST['country'];
		$tmpQueryValue["state"] = $_REQUEST['state'];
		$tmpQueryValue["city"] = $_REQUEST['city'];
		$tmpQueryValue["location"] = $_REQUEST['location'];
		$tmpQueryValue["ctype"] = $_REQUEST['ctype'];
		$tmpQueryValue["sdg"] = $_REQUEST['sdg'];
		$tmpQueryValue["srt"] = $_REQUEST['srt'];
		$tmpQueryValue["ctype"] = $_REQUEST['ctype'];
		//print_r($tmpQueryValue);
		//die();
		$result = $objUiProducts->listInitiative($tmpQueryValue);
		//$result = $objFunctions->supportSave($tmpQueryValue);
		echo($result);
		/*if($result)
		echo("Successfully Done");
		else
		echo("not done");*/
		
}
else
{
	echo("not done");
}
	
}
	
?>