<?php 
	include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
if(strstr($_SERVER['HTTP_REFERER'],$strSiteUrl)!=''){
	if($_REQUEST['pid']!='' && $_REQUEST['uid']!='')
	{
		$result = $objProducts->insertRequest($_REQUEST);
		
	echo($result);
	}
}
?>