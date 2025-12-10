<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();

$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
if($_SESSION['username']=='')
header("Location: index.php");

if($_REQUEST['submit']!='')
{
	$objProducts->setUserDetail($_REQUEST);
	header("Location: profile.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Products Given</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Products Given</h3>
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
             <?php $objUiProducts->leftProdMenu(3) ?>
            <div class="col-md-9">
                <ul class="list-inline product-uploaded">
                
                <?php $objUiProducts->givenProducts()?>
                </ul>
            </div>
      <!-- Column -->
    </div>
  </div>
</section>
<?php include("footer.php")?>
</body>
</html>