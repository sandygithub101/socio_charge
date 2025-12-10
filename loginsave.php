<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
	//$objLogin = new User();
	
//die($rootSitePath.'login.php'." ".$_SERVER['HTTP_REFERER']);	
if(strstr($_SERVER['HTTP_REFERER'],$strSiteUrl)!=''){
if($_REQUEST['em']!='undefined' and $_REQUEST['em']!=''){	
	
$tmpQueryValue["fbid"] = $_REQUEST['fbid'];
			$tmpQueryValue["fname"] = $_REQUEST['en'];
			$tmpQueryValue["email"] = $_REQUEST['em'];
			$tmpQueryValue["password"] = md5($objFunctions->randCodeNum(8));
			$tmpQueryValue["mobile"] = '1111111111';
			$tmpQueryValue["sub_type"] = '0';
			$tmpQueryValue["user_type"] = 'Facebook';
			$tmpQueryValue["login_via"] = 'Facebook';
			$tmpQueryValue["user_pic"] = str_replace("#","&",$_REQUEST['im']);
			//if($tmpQueryValue["email"]=='abhishek.twinkle@gmail.com') {print_r($tmpQueryValue); die();}
			$objFunctions->checkLogin($tmpQueryValue);
			
			//print_r($tmpQueryValue); die($_COOKIE['pf']." ".$deskIndiaSitePath."index.php ");
			
			// $url = "/welcome.php";
			$url = "/onboarding.php";
			
echo($url);
}
else
{
	echo("not done");
}
	
}
else
{
	session_destroy();
	session_unset();
	header("Location: login.php");
}
	
?>