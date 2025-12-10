<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

if($_REQUEST['page']!='') $p = $_REQUEST['page'];
else $p=1;


$cmdusr = $objUsers->otherNetwork();
$nn = mysqli_num_rows($cmdusr);
$np = ceil($nn/10);
//die($n." test");
$cmdusr1 = $objUsers->otherNetwork($p);
if($_SESSION['username']=='')
header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
    <!-- added by hemant, as there was error can not find $ -->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<?php include("header_ini.php")?>

<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>My Network</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                   <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
           
            <div class="col-md-9">
                <div class="sc-tab">
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation"><a href="#vn" aria-controls="earned" role="tab" data-toggle="tab">View Network</a></li>
                        <li role="presentation" class="active"><a href="#msfy" aria-controls="contributed" role="tab" data-toggle="tab">More Suggestions <span class="hidden-xs">For You</span></a></li>
                    </ul>
                    <div class="tab-content" style="display:block;">
                        <div role="tabpanel" class="tab-pane" id="vn">
                            <div class="card">
                                <div class="card-body p-20">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ul class="list-inline frnd-list connect-list">
                                                <?php $objUiUsers->myFrnds()?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane active" id="msfy">
                            <div class="card">
                                <div class="card-body p-20">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <ul class="list-inline frnd-list connect-list">
												<?php $objUiUsers->otherNetwork($cmdusr1)?>
                                             </ul>
                                            <div class="text-center"><ul class="pagination">
                                            <?php if($p>1){?>
                                            <li class="disabled"><a href="<?=$_SERVER['PHP_SELF']?>?page=<?=$p-1?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li> 
                                            <?php }?>
                                            <?php 
											if($np>5 and $p>3){ $sp=$p-2;$kp=$sp+4;}
											elseif($np>5 and $p<=3){ $sp=1;$kp=5;}
											else{$sp=1;$kp=$np;}
											if($kp>=$np) $kp = $np;
											for($i=$sp;$i<=$kp;$i++){
												if($i==$p){
												?>
                                            <li class="active"><a href="<?=$_SERVER['PHP_SELF']?>?page=<?=$i?>"><?=$i?> <span class="sr-only">(current)</span></a></li> 
                                            <?php }
											else{
												?><li><a href="<?=$_SERVER['PHP_SELF']?>?page=<?=$i?>"><?=$i?></a></li><?php
											}
											}
											?>
                            
                                            <?php if($p < $np){?>
                                            <li><a href="<?=$_SERVER['PHP_SELF']?>?page=<?=$p+1?>" aria-label="Next"><span aria-hidden="true">»</span></a></li> </ul></div><?php }?>
                                            <!--<div class="alert alert-danger" role="alert">Oh snap! No more network connection found.</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                     
                                            
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include("footer.php")?>
</body>
</html>