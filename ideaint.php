<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
$catid = $_REQUEST['cids'];
$objFunctions->addIdeaInterest($catid);
echo("success");
//die('test');
?>