<?php
require_once 'conf.php';
require_once $strSiteAbsPath."classes/common/functions.php"; 
require_once 'google/google-api/vendor/autoload.php';
// Creating new google client instance
var_dump($_POST);echo "<br><br><br><br>";
$CLIENT_ID = "1059791304318-529ep20doavi9v2j41kebnpdf4heb76q.apps.googleusercontent.com";
$id_token = $_POST['credential'];
$client = new Google_Client(['client_id' => $CLIENT_ID]);  // Specify the CLIENT_ID of the app that accesses the 
// var_dump($client);echo "<br><br><br><br>";
$payload = $client->verifyIdToken($id_token);
// var_dump($payload);echo "<br><br><br><br>";
if ($payload) {
  $userid = $payload['sub'];
  // If request specified a G Suite domain:
  //$domain = $payload['hd'];
  $tmpQueryValue["fbid"] = $payload['sub'];
  $tmpQueryValue["fname"] = $payload['name'];
  $tmpQueryValue["email"] = $payload['email'];
  $tmpQueryValue["password"] = md5($objFunctions->randCodeNum(8));
  $tmpQueryValue["mobile"] = '1111111111';
  $tmpQueryValue["sub_type"] = '0';
  $tmpQueryValue["user_type"] = 'Facebook';
  $tmpQueryValue["login_via"] = 'Google';
  $tmpQueryValue["user_pic"] = $payload['picture'];
  $objFunctions->checkLogin($tmpQueryValue);
  $url = "/onboarding.php";
header('Location: https://www.sociocharge.com/onboarding.php');
} else {
  // Invalid ID token
    header('Location: https://www.sociocharge.com/');
}

?> 