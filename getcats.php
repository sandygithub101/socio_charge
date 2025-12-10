<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
$objFunctions = new Functions();
$catid = $_REQUEST['cids'];
//die($catid);
//die($strSiteAbsPath."classes/common/functions.php");
$ctype = $_REQUEST['ctype'];

$keyword = $_REQUEST['keyword'];
$n = $_REQUEST['n'];
if($n=='') $n=0;
else $n=($n-1)*12;
if($ctype=='brand'){
//die($ctype);
$objFunctions->listAllBrands($catid,'',$keyword,$n);
}
elseif($ctype=='idea'){
//die($ctype);
$products = $objProducts->listIdeas($ctype,$catid);
$objUiProducts->listIdeas($products,$ctype,'ajax');
echo("<script>
	new CBPGridGallery( document.getElementById( 'grid-gallery' ) );");
}
elseif($ctype=='csr'){
//die($ctype);
$products = $objProducts->listCSR($ctype,$catid);
$objUiProducts->listCSR($products,$ctype,'ajax');
echo("<script>
	new CBPGridGallery( document.getElementById( 'grid-gallery' ) );");
}
elseif($ctype=='cause'){
$objFunctions->listAllCauses($catid,'',$keyword,$n);
}
//die('test');
?>