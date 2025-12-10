<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$page='chat';
if($_REQUEST['msg']!='')
{
	$text = $_REQUEST['msg'];
	$from = $_REQUEST['fromu'];
	$to = $_REQUEST['tou'];
	//die($strSiteAbsPath."ctxt/".$from."-".$to.".txt");
//print_r($_SESSION['chatid']);
//die();
	if(file_exists($strSiteAbsPath."/ctxt/".$from."-".$to.".txt") and $text!='')
	{
		fwrite(fopen($strSiteAbsPath."/ctxt/".$from."-".$to.".txt",'a'), "".$from. "$$".str_replace("\n", " ", $text)."$$".date("d-m-Y H:i:s")."\n");
		//if(!in_array($id,$_SESSION['chatid']))
		//{
			$objUsers->insertChat($from,$to);
		//}
	// $lines = file($strSiteAbsPath."/ctxt/".$from."-".$to.".txt");
	}
	elseif(file_exists($strSiteAbsPath."/ctxt/".$to."-".$from.".txt") and $text!='')
	{
		fwrite(fopen($strSiteAbsPath."/ctxt/".$to."-".$from.".txt",'a'), "".$from. "$$".str_replace("\n", " ", $text)."$$".date("d-m-Y H:i:s")."\n");
		//if(!in_array($id,$_SESSION['chatid']))
		//{
			$objUsers->insertChat($from,$to);
		//}
	// $lines = file($strSiteAbsPath."/ctxt/".$to."-".$from.".txt");
	}
	$objUiUsers->myChatScript($to);
	//echo("Done");
	//$userfrnd = $objUsers->setMsg($_REQUEST);
}
else
{
	$from = $_REQUEST['fromu'];
	$to = $_REQUEST['tou'];
	//die("testing");
	$objUiUsers->myChatScript($to);
}

?>