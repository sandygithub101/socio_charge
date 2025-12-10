<?php 
	include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
	
//print_r($_SERVER['HTTP_REFERER']);
//print_r($_REQUEST);
//die(strstr($_SERVER['HTTP_REFERER'],'sociocharge.com'));
 
if(strstr($_SERVER['HTTP_REFERER'],'sociocharge.com')!=''){

	if (isset($_POST))
	{
			if($_REQUEST['comment']!='')
			{
				$result = $objProducts->insertPost($_REQUEST,$_FILES);
				$res = json_encode($result);
			echo($res);
			}
			
			elseif($_REQUEST['reply']!='')
			{
			//	die("test123");
				$result = $objProducts->insertComment($_REQUEST);
				
			echo($result);
			}
			elseif($_REQUEST['share']!='')
			{
			//	die("test123");
				$result = $objProducts->insertShare($_REQUEST);
				
			echo($result);
			}
			elseif($_REQUEST['getdata']!='')
			{
				$s = $_REQUEST['s'];
			//	die("test123");
				$objUiProducts->listPosts($s,10);
				setcookie("feedpost", $s, time()+ 60*60,'/');
			//echo($result);
			}
	}



}
?>