<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
$_SESSION['code'] = $_REQUEST['code'];
$brand = $objFunctions->getVendor($_REQUEST['code']);
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php //include("header.php")?> 
<section class="sub-header">
    <div class="container-fluid note-info">
        <div class="row">
            <div class="container">
                <p class="text-shadow">1 Socio is equivalent to 1 INR </p>
            </div>
        </div>
    </div>
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <div class="row">
      
                <div class="thanks-header">
                    <div class="thanks-contant half">
                        <ul class="img-info">
                            <li class="sponser sponser-logo-border"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl?><?=$brand->logo?>"></div></div></li>
                            <li><div class="border"></div></li>
                            <li class="user">
                                <div class="img-col" style="width:80px; height:80px; border:none;">
                                    <div class="img" style="width:80px; height:80px; border:none;position:relative;">
                                        <img src="https://www.sociocharge.com/img/coin-bg.png">
                                        <span style="position: absolute;top: 50%;left:30%;margin-left: -9px;margin-top: -21px;color: #e0d09b;text-shadow: 1px 0px rgba(95, 95, 95, 0.8);font-size: 30px;font-weight: 800;text-align:center;width:50px;"><?=$brand->couponamount?></span>
                                    </div>
                                </div>
                            </li>
                            <li><div class="border"></div></li>
                            <li class="causes-img causes-logo-border"><div class="img-col"><div class="img"><img src="https://www.sociocharge.com/img/dummy-user.png"></div></div></li>
                        </ul>
                    </div>
                </div>
                <p class="text-white text-center p-b-20 m-b-20 m-t-20">&nbsp; &nbsp;Let us know where you wish to send Rs <?=$brand->couponamount?> </p>
            </div>
        </div>
    </div>
</section>
<!-- Hidden by Hemant in october 2020-->
<!--
<div class="container">
    <div class="search-form">
       <form name="frmsearch" action="" method="post">
        <input type="text" class="search-input" name="searchkey" placeholder="Search your favorites causes...">
        <button class="search-btn" type="submit"><i class="icon i-search"></i></button>
        </form>
    </div>
</div>-->

<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-md-12 col-sm-12">
                <div class="row">
                    <div class="causes-item-wrap">
                       <?php $objFunctions->listCause($_SESSION['code']);?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php //include("footer.php")?>
</body>
</html>