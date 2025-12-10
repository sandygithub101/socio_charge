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


<div class="container-fluid light-grey-bg p-b-30 p-t-30">
        <!-- ============================================================== -->
        <!-- box -->
        <!-- ============================================================== -->
        <div class="row">
          <div class="container">
          <!-- Column -->
            <div class="card">
              <div class="card-body p-20">
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <div class="row">
                  <div class="col-md-4">                    
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-md-8 col-sm-8 col-xs-8 h5 medium-font m-t-0">Messaging</div>
                                    <div class="col-md-4 col-sm-4 col-xs-4 text-right h5 m-t-0">
                                        <ul class="list-inline m-b-0">
                                            <li><a href="#"><i class="icon add-user"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 m-b-15">
                                <input class="form-control" type="text" placeholder="Search Contact">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="chat-list">
                              <ul class="chat-list-wrap mt-3 list-unstyled">
                                <div id="slimtest">
                                          <li>
                                            <div class="chat-body">
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Peter Wyatt</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                      <div class="unread">5</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Vivian Rox</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status offline"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Mr. Danielle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">3</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Suzi Cole</span> <span class="time block truncate txt-grey">Neque porro quisquam est..</span></div>
                                                      <div class="status online"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Frank Handricks</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">8</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Mitch Blue</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">1</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Jason Rudd</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status away"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Michelle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Peter Wyatt</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                      <div class="unread">5</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Vivian Rox</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status offline"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Mr. Danielle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">3</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Suzi Cole</span> <span class="time block truncate txt-grey">Neque porro quisquam est..</span></div>
                                                      <div class="status online"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Frank Handricks</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">8</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Mitch Blue</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                        <div class="unread">1</div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Jason Rudd</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status away"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                                <a href="inbox.html">
                                                    <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                                      <div class="user-data"> <span class="name block capitalize-font">Michelle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                                      <div class="status online"></div>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                </a>
                                              </div>
                                          </li>
                                        </div>
                              </ul>
                          </div>
                        <div class="clearfix"></div>
                    
                  </div>
                  <div class="col-md-8">
                    <div class="m-chat">
                        <div class="chat chat-start">
                          <div class="loader-view text-center">
                                <i class="icon chat-start-icon"></i>
                                <h2 class="medium-font chat-start-heading">Select User to <a href="javascript:void(0)" id="start-chat">Start Chat</a></h2>
                            </div>
                        </div>
                    </div>
                  </div>
                  <!-- end chat -->
                </div>
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
              </div>
            </div>
          <!-- Column -->
          </div>
        </div>
        <!-- Column -->
      </div>
<footer>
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
</footer>

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/script.js"></script>
</body>
</html>