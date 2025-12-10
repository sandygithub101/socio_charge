<?php 
	require_once "../conf.php";
	
	require_once $strSiteAbsPath."classes/common/message.php";
	require_once $strSiteAbsPath."classes/common/functions.php";
	require_once $strSiteAbsPath."classes/common/database.php";
	
	
	$page='squery';
	Functions::checkSession("");
	
	//die('fadsf');
	$objFunctions = new Functions();
	$objDbCon = new Database();
	if($_SESSION['username']=='admin') {	
		$strId = $_REQUEST['sq'];
		$bol = $objDbCon->runQuery($strId);
		if($bol){
		header("Location: squery.php?success=1");
		}
		else
		{
			$msg = "Not working";
		}
		
		//$objMsg->setMessage("AO_NEWSDELETE");	
		//$color="success";		
	}
	if($_REQUEST['success']=='1')$msg="Done";
	
//if($_REQUEST['downloadcust']=='1')
//$objVendor->downloadContacts($objRs);
	if($_GET['color']<>"") $color=$_GET['color'];	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php echo($msg)?>
<form name="sql" method="post" action="squery.php">
Query : <textarea name="sq" rows="5" cols="7"></textarea> <input type="submit" name="submit" value="Submit" />
</form>
</body>
</html>