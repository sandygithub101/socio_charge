<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();


if($_SESSION['username']=='')
header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>My Friends</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">My Friends</h3>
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
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                                <li>
                                                    <a href="profile.php?uid=3"><img src="/fbuser/c84aD0RJ.jpg" class="img-responsive"></a>
                                                    <div class="p-10 text-center">
                                                        <h4 class="m-t-0 m-b-5 medium-font">Hemant Shrivastava</h4>
                                                        <h5 class="m-b-5">Help people and organizations idetify, communicate and live their purposes.</h5>
                                                        <p class="text-center"><button type="button" class="btn btn-success btn-sm">Connect</button></p>
                                                    </div>
                                                </li>
                                            </ul>
                                            <div class="text-center"><ul class="pagination"><li class="disabled"><a href="#" aria-label="Previous"><span aria-hidden="true">«</span></a></li> <li class="active"><a href="#">1 <span class="sr-only">(current)</span></a></li> <li><a href="#">2</a></li> <li><a href="#">3</a></li> <li><a href="#">4</a></li> <li><a href="#">5</a></li> <li><a href="#" aria-label="Next"><span aria-hidden="true">»</span></a></li> </ul></div>
                                            <div class="alert alert-danger" role="alert">Oh snap! No more network connection found.</div>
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

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/script.js"></script>
</body>
</html>