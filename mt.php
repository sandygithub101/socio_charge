
 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>::SocioCharge::</title>
    	<link rel="canonical" href="https://www.sociocharge.com/my-transactions.php" />
        <!--favicon-->    
    <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon">    
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
    <link rel="shortcut icon" type="image/png" href="//www.sociocharge.com/img/favicon.png"/>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="https://www.sociocharge.com/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://www.sociocharge.com/css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link href="https://www.sociocharge.com/css/default.css" rel="stylesheet">
    <link href="https://www.sociocharge.com/css/account.css" rel="stylesheet">
    
    
    <link href="/css/switchery.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="/css/product-slider.css">
    <link rel="stylesheet" href="/css/dropify.css">
     





    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-76506125-1');
</script>
</head><body>
<!--Validate Code-->
<div class="modal fade bs-example-modal-sm" id="applycode" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm" role="document">
        <!-- Apply Code -->
        <div class="modal-content custom-modal">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title text-center">Happy to see you here <i class="icon i-smile"></i></h4>
            </div><form name="v" id="v" method="post" action="#">
            <span id="a_code12"></span>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-group m-b-0 p-10">
                            <input type="text" class="form-control text-center" name="code" id="code1" placeholder="Please enter your code here">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-center">
                <button class="button color green text-uppercase" id="submit" name="submit" type="button">Validate</button>
            </div>
            </form>
        </div>
    </div>
</div>
    <div id="myModal" class="modal fade">
        <div class="modal-dialog modal-login" style="height: auto;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="avatar">
                        <img src="/img/avatar.png" alt="Avatar">
                    </div>
                    <h4 class="modal-title">Login to your account</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <ul class="social-login list-inline text-center m-b-0">
                        <li><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span>Sign with Facebook</a>
                        </li>
                        <li><a href="#" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign with Linkedin</a></li>
                        <li><a href="#" class="google text-white"><span class="icon"><i class="i-google"></i></span>Sign with Google+</a></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    If you represent any Brand/NGO, Please <a href="#" class="bold-font">click here</a>
                </div>
            </div>
        </div>
    </div>
<!-- Modal Box-->
<div class="modal fade bs-example-modal-sm" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm modal-login" style="height: auto;"role="document">
        <!-- Login Modal -->
        <div class="modal-content login-modal">
            <div class="modal-header">
                <div class="avatar">
                    <img src="/img/avatar.png" alt="Avatar">
                </div>
                <h4 class="modal-title">Login to your account</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <ul class="social-login list-inline text-center m-b-0">
                    <li><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span>Sign with Facebook</a>
                    </li>
                    <li><a href="/linkedin_login2.php?lg=1" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign with Linkedin</a></li>
                   <!-- <li><a href="https://accounts.google.com/o/oauth2/auth?response_type=code&redirect_uri=https%3A%2F%2Fwww.sociocharge.com%2Fstep4.php?login=1&client_id=596046660037-1g7j91eidqljb0vm2rj9db7h0psnf0pi.apps.googleusercontent.com&scope=email+profile&access_type=online&approval_prompt=auto" class="google text-white"><span class="icon"><i class="i-google"></i></span>Sign with Google+</a></li>-->
                </ul>
            </div>
            <div class="modal-footer">
                If you represent any Brand/NGO, Please <a href="https://www.sociocharge.com/members/" class="bold-font">click here</a>
            </div>
            <!--<form>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="m-0 p-t-5">Login</h4>
                </div>
                <div class="modal-footer">
                    <ul class="social-login list-inline text-center m-b-0">
	                    <li><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white one-third"><span class="icon"><i class="i-facebook"></i></span>Facebook</a>
                        </li>
	                    <li><a href="#" class="linkedin text-white one-third"><span class="icon"><i class="i-linkedin"></i></span>Linkedin</a></li>
	                    <li><a href="#" class="google text-white one-third"><span class="icon"><i class="i-google"></i></span>Google+</a></li>
	                </ul>
                </div>
            </form>-->
        </div>
        <!-- Register Modal -->
        <!--<div class="modal-content custom-modal register-modal">
            <form>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							<h4 class="m-0 p-t-5">Register</h4>
                </div>
                <div class="modal-body">
                    <div class="login-form">
                        <div class="form-group">
                            <label for="regusername">Username:</label>
                            <input type="email" class="form-control" id="regusername" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <label for="regpassword">Password</label>
                            <input type="password" class="form-control" id="regpassword" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <label for="conpassword">Confirm Password</label>
                            <input type="password" class="form-control" id="conpassword" placeholder="Confirm Password">
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox">
                                <i class="input-helper"></i>
                                I accept <a href="terms-conditions.html">Terms & Conditions.</a>
                            </label>
                        </div>
                    </div>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Well done!</strong> You successfully read this important alert message.
                    </div>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Oh snap!</strong> Change a few things up and try submitting again.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="button color green pull-left">Register</button>
                    <button type="button" class="button color light-grey pull-right login-action">Login</button>
                    <div class="clearfix"></div>
                    <h4 class="text-center m-t-0">OR</h4>
                    <ul class="social-login list-inline text-center m-b-0">
	                    <li><a href="#" class="facebook text-white one-third"><span class="icon"><i class="i-facebook"></i></span>Facebook</a></li>
	                    <li><a href="#" class="linkedin text-white one-third"><span class="icon"><i class="i-linkedin"></i></span>Linkedin</a></li>
	                    <li><a href="#" class="google text-white one-third"><span class="icon"><i class="i-google"></i></span>Google+</a></li>
	                </ul>
                </div>
            </form>
        </div>-->
    </div>
</div>
<!--Contact us popup-->
<div class="modal fade" id="contactUs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
         
        <div class="modal-content contactUsPopup">
        <form  name="s" method="post" action="">
            <div class="modal-header">
                <button type="button" class="close m-t-5" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title text-center" id="myModalLabel">Contact Us</h3>
            </div>
            <div class="modal-body">
                <p class="text-center m-b-20">We would love to hear from you, Please write your messsage</p>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="fname" required="required" placeholder="Full Name *">
                                <i class="icon-form i-name"></i>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" required="required" placeholder="Email Address *">
                                <i class="icon-form i-email"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="subject" required="required" placeholder="Subject *">
                                <i class="icon-form i-subject"></i>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <textarea class="form-control" rows="6" name="message" required="required" placeholder="Message"></textarea>
                                <i class="icon-form i-message"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-center">
                <button type="submit" class="btn btn-success btn-lg">Send Message</button>
            </div>
            </form>
        </div>
        
    </div>
</div>


<header class="inner-header">
    <div class="clearfix">
        <div class="col-md-12">
            <div class="container main-nav" style="position: relative;">
                <div class="row">
                    <div class="logo logoSpace">
                        <a href="https://www.sociocharge.com/">
                            <img src="https://www.sociocharge.com/img/logo.svg" class="hidden-xs">
                            <img src="https://www.sociocharge.com/img/m_logo.svg" class="hidden-sm hidden-md hidden-lg">
                        </a>
                    </div>
                                        <ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
                        <li class="dropdown">
                            <a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><img src="/fbuser/1543070686IMG_20141027_173020274.jpg" alt="..." class="img-circle user-img"> <span class="hidden-xs">Abhi G</span> <span class="caret"></span></a>
                            <ul class="dropdown-menu p-b-10 user-drop">
                                <li ><a href="/inbox.php">Messages <!--<sup class="text-danger">(3)</sup>--></a></li>
                                <li ><a href="/notifications.php">Notifications <!--<sup class="text-danger">(2)</sup>--></a></li>
                                <li ><a href="/create-product.php">Give for free</a></li>
                                <!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>
                                <li><a href="#">My Transactions</a></li>-->
                                <li ><a href="/my-friends.php">My Friends</a></li>
                                <li ><a href="/profile.php">My Profile</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="logout.php"><i class="icon logout"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                                        <nav class="navbar m-b-0 navbar_top">
                        <div class="container-fluid">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <a class="navbar-brand" href="#">Menu</a>
                            </div>

                            <div class="collapse navbar-collapse" id="navbar-collapse">

                                                                <ul class="nav navbar-nav">
                                 <li><a href="https://www.sociocharge.com/" >Home</a></li>

                                                                        <li><a href="/recycle-free.php" >Recycle Free</a></li>
                                                                        <li><a href="/sdgs.php" >SDGs</a></li>
                                    <li><a href="/impact-lab.php" >Impact Lab</a></li>
                                    <li><a href="/for-brands.php" >For Brands</a></li>
                                    <li><a href="/for-ngos.php" >For NGOs</a></li>
                                    <!--<li><a href="/index.php#about-us" class="active">About Us</a></li>
                                    <li><a href="/blog/" target="_blank">Blog</a></li>-->
                                    <!--<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                    <li><a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a></li>
                                </ul>
                                
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>



<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                                                    <div class="oHidden text-left hidden-xs p-15 card-body">
                        <div class="clearfix" id="ac-nav"></div>
                        <div class="user-menu">
                            <ul class="list-unstyled pro-link">
                                <li  ><a href="inbox.php">Messages <!--<sup class="text-danger">(3)</sup>--></a></li>
                                <li ><a href="notifications.php">Notifications <!--<sup class="text-danger">(2)</sup>--></a></li>
                                <li ><a href="create-product.php">Give for free</a></li>
                                <!--<li><a href="earn-socios.php">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>
                                <li><a href="my-transactions.php">My Transactions</a></li>-->
                                <li ><a href="my-friends.php">My Friends</a></li>
                                <li ><a href="profile.php">My Profile</a></li>
                            </ul>
                            <hr class="m-t-20 m-b-20">
                            <ul class="list-unstyled pro-link m-b-0">
                                <li><a href="logout.php"><i class="icon logout"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>

			
			                </div>
            </div>
            <div class="col-md-9">
                <div class="card hidden-xs">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                        <h4 class="medium-font">My Transactions</h4>
                    </div>
                </div>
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
                                                    <th width="25%">Brand</th>
                                                    <th width="25%">Activity type</th>
                                                    <th width="25%" class="text-center">Socios</th>
                                                </tr>
                                            </thead>
                                            
                                               <tbody><tr>
                                                    <td>07-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>09-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>11-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>18-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>30-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>31-08-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>01-09-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>23-09-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>25-09-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">10</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>20-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>21-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr><tr>
                                                    <td>28-10-2018</td>
                                                    <td>Sociocharge</td>
													 <td>Cause Marketing</td>
                                                    <td class="text-center">1</td>
                                                </tr></tbody>                                            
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
                                                    <th width="25%">Brand</th>
                                                    <th width="25%" class="text-center">Socios</th>
                                                    <th width="25%" class="text-center">Paid</th>
                                                </tr>
                                            </thead>
                                           
                                               <tbody>
                                               <tr>
                                                    <td>07-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>09-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>11-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>18-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>30-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>31-08-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>01-09-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>23-09-2018</td>
                                                    <td>Light Foundation Nagpur</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>25-09-2018</td>
                                                    <td>The Akshayapatra Foundation</td>
                                                    <td class="text-center">10</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>New Line Foundation </td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>New Line Foundation </td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>ARJ Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>CHILD HEART FOUNDATION</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>06-10-2018</td>
                                                    <td>Fight Hunger Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>New Line Foundation </td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>CHILD HEART FOUNDATION</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>CHILD HEART FOUNDATION</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>19-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>20-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>21-10-2018</td>
                                                    <td>Prayas Rural Development Foundation</td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr><tr>
                                                    <td>28-10-2018</td>
                                                    <td>New Line Foundation </td>
                                                    <td class="text-center">1</td>
                                                    <td class="text-center"><span class="label label-success">To Pay</span></td>
                                                </tr>
                                                </tbody>                                           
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