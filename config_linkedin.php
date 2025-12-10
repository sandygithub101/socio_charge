<?php
include("conf.php");
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ob_start();
session_start();

define('PROJECT_NAME', 'Login System with LinkedIn using OAuth PHP and Mysql - www.thesoftwareguy.in');

define('DB_DRIVER', 'mysql');
define('DB_SERVER', $dbHost);
define('DB_SERVER_USERNAME', $dbUser);
define('DB_SERVER_PASSWORD', $dbPass);
define('DB_DATABASE', $dbName);

$dboptions = array(
    PDO::ATTR_PERSISTENT => FALSE,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
);
try {
  $DB = new PDO(DB_DRIVER . ':host=' . DB_SERVER . ';dbname=' . DB_DATABASE, DB_SERVER_USERNAME, DB_SERVER_PASSWORD, $dboptions);
} catch (Exception $ex) {
  echo $ex->getMessage();
  die;
}

/* * ***** google related activities start ** */
define("API_KEY", "81w6msxnvcqkia");
define("SECRET_KEY", "ckqfCFzA7guN8g2r");
/* make sure the url end with a trailing slash */
define("SITE_URL", "https://www.sociocharge.com/");
//define("SITE_URL", "http://localhost:8080/sclive/");
/* the page where you will be redirected for authorzation */
if($_REQUEST['lg']=='1')
define("REDIRECT_URL", SITE_URL."linkedin_login2.php");
else
define("REDIRECT_URL", SITE_URL."linkedin_login.php");
/* Set the scope */
define("SCOPE", 'r_basicprofile r_emailaddress' );

define("LOGOUT_URL", SITE_URL."logout.php");
/* * ***** google realted activities end ** */

?>