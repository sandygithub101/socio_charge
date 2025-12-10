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
if($_REQUEST['comment']!='' || $_REQUEST['rating']!=''){
$vv = explode("-",$_REQUEST['vid']);
if($_REQUEST['rating']!='')	
$rate = $objUsers->setRate($_REQUEST);
if($_REQUEST['comment']!='')
$review = $objUsers->setReview($_REQUEST);
if($rate and $review) echo("You have rated and reviewed this ".$vv[0]." successfully");
elseif($review and $_REQUEST['rating']=='') echo("You have reviewed to this ".$vv[0]." successfully.");
elseif($rate and $_REQUEST['comment']=='') echo("You have rated to this ".$vv[0]." successfully.");
elseif(!$rate and $_REQUEST['comment']=='') echo("You had already rated to this ".$vv[0].".");
elseif(!$rate and $review) echo("You had already rated to this ".$vv[0]." but have reviewed this ".$vv[0]." successfully now");
elseif(!$rate and !$review and $vv[0]=='brand') echo("You have not yet participated in campaigns form ".$vv[2].", please participate first"); 
elseif(!$rate and !$review and $vv[0]=='cause') echo("You have not yet contributed to ".$vv[2].", please support first"); 

}


?>