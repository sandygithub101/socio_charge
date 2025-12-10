<?php 
	include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$page1 = '2';
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
	
	if($_REQUEST['mid']!='' && $_REQUEST['reply']=='1')
	{
		if($_REQUEST['msg']!=''){
		$result = $objUsers->insertMsg($_REQUEST);
		}
		$objUiUsers->messages($_REQUEST['mid']);
	}
	
?>