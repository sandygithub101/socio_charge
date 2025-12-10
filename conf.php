<?php session_start();
//echo(getcwd());
//error_reporting(E_ALL);
		header("Expires: Sat, 01 Feb 2007 00:00:00 GMT");
		header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");
		header("Cache-Control: post-check=0, pre-check=0",false);
		session_cache_limiter("must-revalidate");
		//header('Content-Type: image/jpeg');
		ob_start();
		
//gc_enable();
/*if($_SESSION['uid']==1){echo (date('H:i:s')."<br>");
echo "Memory use: ".memory_get_usage();
}*/
		ini_set("memory_limit","-1"); 
date_default_timezone_set('Asia/Calcutta');
		/** Start: Site Settings */		
		//Website Path Settings

		$strPathInfo		= '';
		$strSiteUrl			= "https://" . $_SERVER["HTTP_HOST"] . "/".$strPathInfo;

		$strAdminUrl		= $strSiteUrl."members/";
		$strAdminImageUrl	= $strAdminUrl."images/";
		$strImageUrl		= $strSiteUrl."images/";
		$strUploadUrl		= $strAdminUrl."upload/";
		$strMainUploadUrl		= $strSiteUrl."upload/";
		$strCssUrl			= $strSiteUrl."css/";
		$strImageUrl		= $strSiteUrl."img/";
		$strJsUrl		= $strSiteUrl."js/";
		$p		= $strSiteUrl."graph/";
	//	$strSiteAbsPath		= "c:xampp/htdocs/scnew/";
	//	$strSiteAbsPath		= "/srv/disk1/2706152/www/sociocreation.com/";
		$strSiteAbsPath		= "/var/www/html-new/socio-new/";
		define("MAIN_CLI_DIR",$strSiteAbsPath); 

		define("CONNECT_LIMIT","20"); 

		$strClassAbsPath	= $strSiteAbsPath."classes/";
		$strTemplateAbsPath	= $strSiteAbsPath."template/";
		$strAdminAbsPath	= $strSiteAbsPath."members/";
		$strUploadAbsPath	= $strSiteAbsPath."members/upload/";
		$strMainUploadAbsPath	= $strSiteAbsPath."/upload/";
		$strBlAbsPath		= $strSiteAbsPath."bl/";

		 $strSiteName		= 'Brand Management';
		$strAdminEmail		= "hemant@sociocharge.com";
		$strAdminName		= "Admin";
		$strAdminUname		= "admin@sociocharge.com";
		$validemails = array('jatin.monu143@gmail.com','he.k.shrivastava@gmail.com');

		#	CMS Settings		
		$inc_new		= $strSiteUrl."members/cms/";
		$img_new		= $strSiteUrl."images/";
		$phyimg_new		= $strSiteAbsPath. "images/"; 
		/** End: Site Settings */
		
		/** Start: Database Setting */
		//echo($strSiteName);
		define("CHALLENGE_WINNER_SOCIO", 10);// CHALLENGE WINNER SOCIO
		
		
		// old database credentials
		$dbHost		= "localhost";
		$dbUser		= "root";
		$dbPass		= "s0ci0ch@rg3#1.2.3";
		$dbName		= "2706152_sc";

		// RDS DB CREDENTIALS (new comment by tzi 14/march/2023)
		// $dbHost		= "database-1.cjygrgfpuzha.ap-southeast-1.rds.amazonaws.com";
		// $dbUser		= "admin";
		// $dbPass		= "sociocharge1234";
		// $dbName		= "2706152_sc";


		
		/*	
		$dbHost		= "localhost";
		$dbUser		= "root";
		$dbPass		= "23May2019SOCIOakp";
		$dbName		= "2706152_sc";
		
		$dbHost		= "localhost";
		$dbUser		= "sociocharge_sc";
		$dbPass		= "sociocharge_sc@323";
		$dbName		= "2706152_sc";
		
		$dbHost		= "localhost";
		$dbUser		= "root";
		$dbPass		= "guptaji";
		$dbName		= "scbrand";
		*/
		
		define("DB_NAME", $dbName);					// db name
		define("DB_USER", $dbUser);					// db username
		define("DB_PASS", $dbPass);					// db password
		define("DB_HOST", $dbHost);

		// OLD DATABASE CREDIENTIAL
		define('DB_USERNAME', 'root');
		define('DB_PASSWORD', 's0ci0ch@rg3#1.2.3');
		define('DB_USER_TBL', 'tblcustomer1');

		// RDS DATABASE (new comment by tzi 14/march/2023)
		// define('DB_USERNAME', 'admin');
		// define('DB_PASSWORD', 'sociocharge1234');
		// define('DB_USER_TBL', 'tblcustomer1');

define('LIN_CLIENT_ID', '7706222tw2lf7y');
define('LIN_CLIENT_SECRET', 'uo9vSykcY3MgfGfr');
define('LIN_REDIRECT_URL', 'https://www.sociocharge.com/check_login.php');
define('LIN_SCOPE', 'r_liteprofile r_emailaddress');



define('RECAPTCHA_API_KEY_CLIENT', '6LdXtCkhAAAAAE55tCFWyCoAYBEdEWI0DkWGwga7');
define('RECAPTCHA_API_KEY_SERVER', '6LdXtCkhAAAAAHFN09DNrtynOF7WeeOf1KZ1dWr2');
// foreach($_REQUEST as $r)
// 	{
// 		if(strstr($r,'insert')!='' || strstr($r,'update')!='' || strstr($r,'delete')!='' || strstr($r,'select')!='' || strstr($r,'drop')!='' || strstr($r,'truncat')!='')
// 		die("This page will not work for you"); 
// 	}

	$activity_action_type = array(
		"like_post"=>"1", 
		"chargeup_post"=>"2", 
		"like_comment"=>"3", 
		"chargeup_comment"=>"4", 
		"like_reply"=>"5", 
		"chargeup_reply"=>"6", 
		"share_post"=>"7", 
		"comment_post"=>"8", 
		"comment_post_reply"=>"9", 
		"flag_post"=>"10", 
		"flag_comment"=>"11", 
		"flag_reply"=>"12", 
		"created_a_post"=>"13", 
		"created_a_problem"=>"14", 
		"delete_a_post"=>"15", 
		"delete_a_comment"=>"16", 
		"delete_a_reply"=>"17",
		"save_post"=>"18",
		"engagement_stop_problem"=>"19",
		"rating_on_comment"=>"20"
	);


$emails = array('vivek@sociocharge.com','he.k.shrivastava@gmail.com','jatin.monu143@gmail.com');
//$emails = array('vivek@sociocharge.com','hemant@sociocharge.com','jatin.monu143@gmail.com');
$releventBusinessTag = array("Branding", "Marketing", "Sales","Operations","HR","Strategy","Technology","ProductManagement","Manufacturing","MarketResearch");
$standForArray = array("QualityEducation", "ClimateChange", "WomenEmpowerment");

		/** Start: Other Setting */
		$gintPageSize			= "20";
		$pre = "jd";
		$strMetaTitle			= $strSiteName.' Customer Care';
		$strMetaKeyword			= '';
		$strMetaDescription		= '';

		if(!isset($_REQUEST['pn'])) {
 			$_REQUEST['pn'] = 1;
		}
		
	if(strstr($_SERVER['PHP_SELF'],'members')!=''){
	//	die("testing123");
	$abc=1;
	require_once $strSiteAbsPath."classes/common/functions_admin.php";
	$objFunctions = new Functions();
	
	}
	else
	{
		require_once $strSiteAbsPath."classes/common/functions.php";
	$objFunctions = new Functions();
	}
		require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
	$objDropdown	= new Dropdown();


	function execInBackground($cmd) {
			if (substr(php_uname(), 0, 7) == "Windows"){
				pclose(popen("start /B ". $cmd, "r")); 
			}
			else {
				$cmd = $cmd."> /dev/null &";
				exec($cmd );  
			}
		}
require_once 'linkedin/linkedin-oauth-client-php/http.php';
require_once 'linkedin/linkedin-oauth-client-php/oauth_client.php';
?>
