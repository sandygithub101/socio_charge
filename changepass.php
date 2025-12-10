<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/users.php";

require_once $strSiteAbsPath."classes/main/ui_users.php";

$objFunctions 	= new Functions();

$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
if($_SESSION['username']=='')
header("Location: index.php");

/*if($_REQUEST['submit']!='')
{
	$objUsers->setUserDetail($_REQUEST);
	header("Location: profile.php");
}*/

$page='changepassword';
	if(isset($_REQUEST['submit'])) {
	
		//$objUser = new User();

		$strPasswordOld = trim($_REQUEST['oldpass']); 
		$strPasswordNew = trim($_REQUEST['newpass']);
		$mixIsSet = $objUsers->changePassword($strPasswordOld, $strPasswordNew);

		if($mixIsSet) {
		//	$objMsg->setMessage("AO_ADMINPASSCHANGE");
			@header("Location: changepass.php?class=success");
			exit;
		}
		else {
		//	$objMsg->setMessage("AO_USERPASSNON");
		//	$class = "error";
		$displaystr="Thank you to confirm your email. You can login now.";
		$class="error";
		}
	}
if($_GET['class']<>""){
	$displaystr="Your Password has been changed successfully";
$class = $_GET['class'];
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header_ini.php")?>

<section>
    <div class="container p-t-20">
        <div class="row m-b-20">
        <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="card p-20 p-t-10 p-b-10 m-b-10">
                    <div class="card-body">
                        <h4 class="medium-font">Change Password</h4>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body p-20">
                        <div class="row">
                        <?php if($_REQUEST['class']!=''){?>
                        <div><?=$displaystr?></div>
                        <?php } ?>
                            <div class="col-lg-12 p-t-15">
                            <?php $objUiUsers->changePass($userdetail);?>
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