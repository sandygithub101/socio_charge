<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$page="mt";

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
                    <li>My Transactions</li>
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
                <!--<div class="card hidden-xs">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                        <h4 class="medium-font">My Transactions</h4>
                    </div>
                </div>-->
                <div class="sc-tab">
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#earned" aria-controls="earned" role="tab" data-toggle="tab">Earned</a></li>
                        <li role="presentation"><a href="#contributed" aria-controls="contributed" role="tab" data-toggle="tab">Contributed</a></li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="earned">
                            <div class="card">
                                <div class="card-body p-20">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="25%">Date & Time</th>
                                                    <th width="25%">Given by</th>
                                                    <th width="25%">Activity type</th>
                                                    <th width="25%" class="text-center">Socios</th>
                                                </tr>
                                            </thead>
                                            
                                               <?php $objUiUsers->myTrans('earned');?>
                                            
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane" id="contributed">
                            <div class="card">
                                <div class="card-body p-20">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                           <thead>
                                                <tr>
                                                    <th width="25%">Date & Time</th>
                                                    <th width="25%">Given to</th>
                                                    <th width="25%" class="text-center">Socios</th>
                                                    <th width="25%" class="text-center">Paid</th>
                                                </tr>
                                            </thead>
                                           
                                               <?php $objUiUsers->myTrans('contribute');?>
                                           
                                        </table>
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
<!--<footer>
    <div class="container-fluid dark-grey-bg">
        <div class="container footer-link">
            <div class="col-md-3 col-sm-3"><img src="img/footer-logo.svg"></div>
            <div class="col-md-3 col-sm-3 address">
                <p class="m-b-0">409, Tara Nagar, Dwarka,<br>
                    New Delhi - 110078</p>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 contact-info">
                    <li>Phone: <a href="tel:+91 99532 79997">+91 99532 79997</a></li>
                    <li>Email : <a href="mailto:info@sociocharge.com">info@sociocharge.com</a></li>
                </ul>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 link">
                    <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact us</a></li>
                    <li><a href="faqs.html">FAQs</a></li>
                    <li><a href="concept-case-studies.html">Concept Case Studies</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container-fluid darker-grey-bg">
        <div class="container footer-bottom">
            <div class="col-md-6 col-sm-6"><p class="m-b-0 copyright">Copyrights ©sociocharge 2018</p></div>
            <div class="col-md-6 col-sm-6">
                <ul class="list-inline social m-b-0 p-b-0">
                    <li><a href="#"><i class="icon i-facebook"></i></a></li>
                    <li><a href="#"><i class="icon i-twitter"></i></a></li>
                    <li><a href="#"><i class="icon i-google-plus"></i></a></li>
                    <li><a href="#"><i class="icon i-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>-->

<?php include("footer.php")?>
</body>
</html>