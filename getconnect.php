<?php 
	require_once "conf.php";
	require_once $strSiteAbsPath."classes/common/functions.php";
	require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$objFunctions = new Functions();

$uv = explode("-",$_REQUEST['fid']);

//die($_SERVER['HTTP_REFERER']);

if($_SERVER['HTTP_REFERER']=='https://www.sociocharge.com/my-friends.php')
{
	if($uv[0]=='cn'){	
		$uid = $uv[1];
		$bol = $objUsers->addFrnd($uid);
		echo("Friend Request Sent");
	}
	if($uv[0]=='dl'){
		$req['uid'] = $uv[1];
		$req['reject'] = '1';	
		$bol = $objUsers->updFrnd($req);
		echo("Rejected");
	}
	if($uv[0]=='ac'){
		$req['uid'] = $uv[1];
		$req['accept']='1';
		$bol = $objUsers->updFrnd($req);
		echo("Accepted");
	}
	if($uv[0]=='cl'){
		$req['uid'] = $uv[1];
		$req['cancel']='1';	
		$bol = $objUsers->updFrnd($req);
		echo("Request Cancelled");
	}
}

	
?>