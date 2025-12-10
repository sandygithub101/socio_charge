<?php 
	require_once "conf.php";
	require_once $strSiteAbsPath."classes/common/functions.php";

	$objFunctions = new Functions();
	
	$brand = $objFunctions->getBrand($_SESSION['userid']['vendorid']);
	if($_POST['cust']!='')
	{
		$result = $objFunctions->insertQueAns($_POST);
		
		if(strstr($brand->website,"http")!='') $returl = $brand->website;
		else $returl = "https://".$brand->website;
		
		
	echo(' <blockquote class="text-center" id="thank-msg"><p><i class="quoteStart"></i>Thank you <strong class="text-green">'.$_SESSION['userid']['name'].'</strong> for Participating and Choosing us as your favorite cause<i class="quoteEnd"></i></p></blockquote>
	<h3>Please <a href="'.$returl.'" target="_blank">click here</a> to return '.$brand->company_name.' </h3>
	 <h3 class="causes-sign text-green text-right">'.$_SESSION['userid']['causename'].'</h3>
	');
	}
	
?>