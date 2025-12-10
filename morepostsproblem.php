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

if(isset($_REQUEST['post_id'])){
$post_id = $_REQUEST['post_id'];
echo $objUiProducts->listProblemPosts($post_id,'','','');
}else{
echo $objUiProducts->listProblemPosts('',$s,$n);
}
//die($s." test123 ".$n);

#echo($objUiProducts->listPosts('',$s,$n));
?>