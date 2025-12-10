<?php 
	include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
	
	if($_REQUEST['pid']!='' && $_REQUEST['uid']!='')
	{
		$result = $objProducts->insertTrans();
		
	echo($result);
	}
	
?>