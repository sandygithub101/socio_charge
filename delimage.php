<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/products.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();


$im = $_REQUEST['im'];
$objProducts->delImage($im);
$ii = explode("-",$im);
die($ii[1]);
?>