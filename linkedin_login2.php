<?php
require('http.php');
require('oauth_client.php');
require('config_linkedin.php');
include("conf.php");

require_once $strSiteAbsPath."classes/common/functions.php";
//if($_REQUEST['cid']!='') $_SESSION['causeid'] = $_REQUEST['cid'];
$objFunctions = new Functions();
//define("REDIRECT_URL", SITE_URL."linkedin_login2.php");
if ($_GET["oauth_problem"] <> "") {
  // in case if user cancel the login. redirect back to home page.
  $_SESSION["e_msg"] = $_GET["oauth_problem"];
  header("location:index.php");
  exit;
}

$client = new oauth_client_class;


$client->debug = false;
$client->debug_http = true;
$client->redirect_uri = REDIRECT_URL;
//die($client->redirect_uri);
$client->client_id = API_KEY;
$application_line = __LINE__;
$client->client_secret = SECRET_KEY;

if (strlen($client->client_id) == 0 || strlen($client->client_secret) == 0)
  die('Please go to LinkedIn Apps page https://www.linkedin.com/secure/developer?newapp= , '.
			'create an application, and in the line '.$application_line.
			' set the client_id to Consumer key and client_secret with Consumer secret. '.
			'The Callback URL must be '.$client->redirect_uri).' Make sure you enable the '.
			'necessary permissions to execute the API calls your application needs.';

/* API permissions
 */
if($_REQUEST['lg']=='1')
$user['lg']=='1'; 
$client->scope = SCOPE;
if (($success = $client->Initialize())) {
  if (($success = $client->Process())) {
    if (strlen($client->authorization_error)) {
      $client->error = $client->authorization_error;
      $success = false;
    } elseif (strlen($client->access_token)) {
      $success = $client->CallAPI(
					'http://api.linkedin.com/v1/people/~:(id,email-address,first-name,last-name,picture-url,public-profile-url,formatted-name)', 
					'GET', array(
						'format'=>'json'
					), array('FailOnAccessError'=>true), $user);
    }
  }
  $success = $client->Finalize($success);
}
if ($client->exit) exit;

//if($_REQUEST['abhi']=='1'){ print_r($success); die("test123 ".$success);}

if ($success) {
	
/*if($_REQUEST['login']=='1'){
	print_r($user);
	die($_REQUEST['login']." test");
}*/
	$c['email'] = $user->emailAddress;
	$c['name'] = $user->formattedName;
	$c['gender'] = $user->gender;
	$c['picture'] = $user->pictureUrl;
	
if($_REQUEST['abhi']=='1'){ print_r($c); die();}
	$uid = $objFunctions->insertLogin($c);
	header('Location: /index.php');
	
	//header('Location: thankyou.php');
} else {
  $_SESSION["e_msg"] = $client->error;
}
//header("location:thankyou.php");
exit;
?>