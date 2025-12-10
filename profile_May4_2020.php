<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objFunctions 	= new Functions();
$objUiProducts = new UiProducts();

//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();


if($_SESSION['username']=='')
header("Location: index.php");

if($_REQUEST['uid']!=''){
$uid = $_REQUEST['uid'];	
	if($_REQUEST['f']=='1')
	{
		$bol = $objUsers->addFrnd($uid);
	}
	
$friend = $objUsers->isYourFrnd($uid);

}
else
$uid = $_SESSION['uid'];

$userdetail = $objUsers->getUserDetail($uid);
$totalcont = $objFunctions->sociobyCustomer($uid);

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
                    <li>Impact Profile</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Impact Profile</h3>
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-3">
                <div class="card m-b-15">
                    <div class="card-body p-15 text-center m-edit">
                        <img src="<?=$userdetail->image?>" class="img-responsive img-circle img-auto profile-img" alt="" title="">
                        <h5 class="m-0 bold-font p-t-15 m-ellipsis"><?=$userdetail->cust_name?></h5>
                        <?php if($uid==$_SESSION['uid']){?>
                        <a href="/editprofile.php" class="btn-success edit-btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a> 
                        <?php }?>
                    </div>
                </div>
                <?php if($uid==$_SESSION['uid']){?>
                <!--<div class="card m-b-15 hidden-xs">
                    <div class="card-body p-20"><a href="editprofile.php" class="btn btn-rounded btn-success btn-block">Edit Profile</a></div>
                </div>-->
                <div class="card m-b-15 hidden-xs">
                
                    <?php $objUiUsers->leftMenu(); ?>
                   
                </div>
                <?php }
				elseif($uid!='' and $uid==$friend->fid and $friend->request_status=='Accepted')
				{
				 ?>
                 <div class="card m-b-15">
                    <div class="card-body p-20"><a href="#" class="btn btn-rounded btn-success btn-block">Friends</a></div></div>
                 <?php }
				 elseif($uid!='' and $uid==$friend->fid and $friend->request_status=='Requested')
				 {?>
				  <div class="card m-b-15">
                    <div class="card-body p-20"><a href="#" class="btn btn-rounded btn-success btn-block">Friend Request Sent</a></div></div>
				 <?php
				 }
				  elseif($uid!='' and $uid==$friend->uid and $friend->request_status=='Requested')
				 {?>
				  <div class="card m-b-15">
                    <div class="card-body p-20"><a href="#" class="btn btn-rounded btn-success btn-block">Respond to Friend Request</a></div></div>
				 <?php
				 }
				 elseif($uid!='' and !$friend)
				 {?>
				  <div class="card m-b-15">
                    <div class="card-body p-20"><a href="/profile.php?uid=<?=$uid?>&f=1" class="btn btn-rounded btn-success btn-block">Add Friend</a></div></div>
				 <?php
				 }
				 ?>
            </div>
            <div class="col-md-9">
                <!--<div class="card hidden-xs">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                        <h4 class="medium-font">My Profile</h4>
                    </div>
                </div>-->
                <div class="card m-b-15">
                    <div class="card-body card2 p-20 p-b-10">
                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <h5 class="m-0"><strong>Impact</strong> <span class="text-green medium-font"><?=$totalcont?> socios</span></h5>
                            </div>
                            <div class="col-lg-6 col-xs-6 socio-contri">
                                <h5 class="m-0"><!--<strong>Badges</strong> :--> Soldier <i class="icon badges badges2"></i></h5>
                                <!--<h5 class="m-0"><strong><span class="hidden-xs">Product</span> given free</strong> : <strong class="text-green"><?php /*$objUiProducts->givenProfileProducts('1')*/?></strong></h5>-->
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-20 p-t-10">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-12 m-b-15">
                                        <h5 class="medium-font m-b-10">Purpose</h5>
                                        <p><?=$userdetail->my_purpose?></p>
                                    </div>
                                    <?php if($userdetail->causes!=''){?>
                                    <div class="col-lg-12 m-b-15">
                                        <h5 class="medium-font m-b-10">Causes <?=$userdetail->cust_name?> care</h5>
                                        <ul class="list-inline list-divide">
                                            <?php
                                            $cause = $objFunctions->getCategoryName(trim($userdetail->causes,","));
                                            $c = explode(",",$cause);
                                            foreach($c as $ca){
                                                //$cause = $objFunctions->getCause($c);
                                                ?>
                                                <li><a href="javascript:void(0)"><?=$ca?></a></li>
                                            <?php }?>
                                        </ul>
                                    </div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card m-b-15">
                    <div class="card-body p-20">
                        <div class="row">
                            <div class="col-lg-12">
                                <h5 class="medium-font">Products given free</h5>
                                <ul class="list-inline user-list">
                                    <?php $objUiProducts->givenProfileProducts()?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card m-b-15">
                    <div class="card-body p-20">
                        <div class="row">
                            <div class="col-lg-12">
                                <h5 class="medium-font">Causes <?=$userdetail->cust_name?> Supported</h5>
                                <ul class="list-inline user-list">
                                    <?=$objFunctions->listCausesbyUser('cause')?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body p-20">
                        <div class="row">
                            <div class="col-lg-12">
                                <h5 class="medium-font">Brands <?=$userdetail->cust_name?> engaged with</h5>
                                <ul class="list-inline user-list">
                                    <?=$objFunctions->listCausesbyUser('brand')?>
                                </ul>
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