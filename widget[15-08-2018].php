<?php header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Method: GET,POST,REQUEST,FILES');
include("conf.php");


$vendorname = $objFunctions->getVendorName($_GET['vendor']);
$cause = $objFunctions->noSocios('cause');
$vendor = $objFunctions->noSocios('vendor');
$customer = $objFunctions->noSocios('customer');
$cb = $objFunctions->noSocios('cause_benefit');
echo("".$vendorname."<br><br>");
echo("Socios Contributed : ".$cause."<br>");
echo("Vendor : ".$vendor."<br>");
echo("Customer : ".$customer."<br>");
echo("Causes Benefited : ".$cb."<br>");


?>