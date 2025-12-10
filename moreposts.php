<?php
include("conf.php");

//require_once $strSiteAbsPath."classes/common/functions.php";
//require_once $strSiteAbsPath."classes/common/database.php";

//die($strSiteAbsPath."classes/common/functions.php");
//$objFunctions = new Functions();
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
$objUiProducts = new UiProducts();
$s= ($_REQUEST['nn']-1)*$_REQUEST['mn'];
$n = $_REQUEST['mn'];

//die($s." test123 ".$n);

echo($objUiProducts->listPosts('',$s,$n));
?>