<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
$objUiProducts = new UiProducts();
echo $objUiProducts->listProblemPostsSave();
?>