<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$page='chat';
//print_r($_REQUEST);
//die();
if($_REQUEST['msg']!=''){
$text = $_REQUEST['msg'];
$from = $_REQUEST['fromu'];
$to = $_REQUEST['tou'];
$userfrnd = $objUsers->setMsg($_REQUEST);
}
else
{
	$id=$_REQUEST['tou'];
	$objUiUsers->chatScript($id);
}

?>