<?php 
	require_once "conf.php";
	
	require_once $strSiteAbsPath."classes/common/message.php";
	require_once $strSiteAbsPath."classes/main/login.php";
	require_once $strSiteAbsPath."classes/common/functions.php";
	$objLogin = new User();
	if($_REQUEST['email']!='' && $_REQUEST['customer']!='') 
	{
	
		$bol = $objLogin->confirmEmail($_REQUEST);
		// var_dump($_SESSION);exit();
		if($_REQUEST['customer']!=''){
			if($_SESSION['type'] == 'customer'){
				header("Location: onboarding.php");
				exit();
			}else{
				header("Location: index.php?table=9");
				exit();
			}
		}
		else
		{
			$msg = "Your email has not been confirmed yet";
			header("Location: index.php?table=2");
		}
	}
?>
