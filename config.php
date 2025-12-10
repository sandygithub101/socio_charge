<?php
if($_REQUST['debug']=='1') die('testing');
include_once("inc/facebook.php"); //include facebook SDK
######### Facebook API Configuration ##########
//$appId = '167536923942731'; //Facebook App ID
$appId = '157276119468767'; //Facebook App ID // changed by Hemant on 20 December 2020

//$appSecret = 'a503d90e09e6dbb8d8cd39db2cd015df'; // Facebook App Secret
$appSecret = 'd781eb07208d8a882c5417e16d9f4b19'; // Facebook App Secret // changed by Hemant on 20 December 2020
			  
$redirect_uri = 'https://www.sociocharge.com/step4.php';  //return to home
$fbPermissions = 'email';  //Required facebook permissions
 
//Call Facebook API
$facebook = new Facebook(array(
  'appId'  => $appId,
  'secret' => $appSecret,
  'redirect_uri' => $redirect_uri
));

//die($facebook.getLoginStatus());
$fbuser = $facebook->getUser();
//die($fbuser);
$client_id = '596046660037-1g7j91eidqljb0vm2rj9db7h0psnf0pi.apps.googleusercontent.com'; 
$client_secret = 'L45eka4gFUra_D-s1CalMAUk';
//$redirect_uri = 'https://www.sociocharge.com/step4.php';
//$redirect_uri = 'http://localhost:8080/sclive/step4.php';
$default_salt='7e2c6da46ba6a6304aaec9bd28eb717d3c363662';
?>