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
		$tmpQueryValue["srt"] = $_REQUEST['srt'];
		$tmpQueryValue["categories_industry"] = $_REQUEST['categories_industry'];
		$tmpQueryValue["categories"] = $_REQUEST['categories'];
		$tmpQueryValue["sdg"] = $_REQUEST['sdg'];
		$tmpQueryValue["ctype"] = $_REQUEST['ctype'];
		$tmpQueryValue["stage_filter"] = $_REQUEST['stage_filter'];
		//print_r($tmpQueryValue);
		//die();
		$result = $objUiProducts->listChallenge($tmpQueryValue);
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