<?PHP
if (isset($_REQUEST["table"]))
{
    $displaystr="";

    if ($_REQUEST["table"]=="1")
    {
        require_once $strSiteAbsPath."classes/admin/login.php";
        $objLogin = new User();
        $company_name=$_POST["company_name"];
        if ($_REQUEST["subject"]!=''){
            //require_once $strSiteAbsPath."classes/common/functions.php";
            //$objFunctions = new Functions();

            if($objLogin->_contact($_REQUEST)){
                header('Location: index.php?table=7');

            }
        }
        $company_name=$_POST["company_name"];
        if($company_name!="")
        {
            $username=$_POST["username1"];
            $password=$_POST["password1"];
            //$remember=$_POST["remember"];

            $type=$_POST["utype1"];
            if($objLogin->_signup($_REQUEST)){
                header('Location: index.php?table=5');

            }
            else{
                $displaystr="Already exist Email id!";
                $class="error";
            }
        }
        elseif($_POST["username2"]!='')
        {
            $username=$_REQUEST["username2"];
            $type=$_REQUEST["utype2"];
            if($objLogin->forgetpass($_REQUEST)){
                header('Location: index.php?table=6');

            }
            else{
                $displaystr="Email id doesn't exist or Account yet to be verified!";
                $class="error";
            }
        }
        else{
            $username=$_POST["username"];
            $password=$_POST["password"];
            $remember=$_POST["remember"];
            $type=$_POST["utype"];
            //print_r($_POST);			die;
            if($objLogin->_checkLogin($username, $password, $remember,$type)){
                $displaystr="Correct Username/Password!";
                //$_SESSION['username123'] = $username;
                //die($_COOKIE['mtwebLogin']);
                //die($_SESSION['username123']);
                if($remember==1)
                    header("Location: index.php?remember=1");
                else
                    header("Location: index.php");
                exit();
            }
            else{
                $displaystr="Incorrect Username/Password!";
                $class="error";
            }
        }
    }

    if ($_REQUEST["table"]==2){
        $displaystr="Incorrect Username/Password.";
        $class="warning";
    }
    if ($_REQUEST["table"]==3){
        $displaystr="You have logged out Successfully.";
        $class="warning";
    }
    if ($_REQUEST["table"]==4){
        $displaystr="Your session has been expired. Please Login again.";
        $class="warning";
    }
    if ($_REQUEST["table"]==5){
        $displaystr="We have sent an email. Kindly confirm your email id.";
        $class="success";
    }
    if ($_REQUEST["table"]==6){
        $displaystr="We have sent an email with new password.";
        $class="success";
    }
    if ($_REQUEST["table"]==7){
        $displaystr="Thank you to contact us. We will get back to you shortly.";
        $class="success";
    }
    if ($_REQUEST["table"]==8){
        $displaystr="You have already used this code. Kindly enter another code";
        $class="success success-msg text-center m-b-0";
    }
}
if($_COOKIE['scu']!='' && $_SESSION['username']=='')
{
    //require_once $strSiteAbsPath."classes/admin/login.php";
    //$objLogin = new User();
    $objFunctions->enableLogin($_COOKIE['scu']);
}



if($_COOKIE['scu']=='' && $_SESSION['username']=='' && $_REQUEST['testdemo']==''){
    ?>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script>
        window.fbAsyncInit = function() {
            // FB JavaScript SDK configuration and setup
            FB.init({
                appId      : '167536923942731', // FB App ID
                cookie     : true,  // enable cookies to allow the server to access the session
                xfbml      : true,  // parse social plugins on this page
                version    : 'v3.0' // use graph api version 2.8
            });

            // Check whether the user already logged in
            FB.getLoginStatus(function(response) {
                if (response.status === 'connected') {
                    //display user data
                    getFbUserData();
                }
            });
        };

        // Load the JavaScript SDK asynchronously
        (function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = "//connect.facebook.net/en_US/sdk.js";
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));

        // Facebook login with JavaScript SDK
        function fbLogin() {
            FB.login(function (response) {
                if (response.authResponse) {
                    // Get and display the user profile data
                    getFbUserData();
                } else {
                    document.getElementById('status').innerHTML = 'User cancelled login or did not fully authorize.';
                }
            }, {scope: 'email'});
        }

        // Fetch the user profile data from facebook
        function getFbUserData(){
            FB.api('/me', {locale: 'en_US', fields: 'id,first_name,last_name,email,link,gender,locale,picture'},
                function (response) {



                    fbid = response.id;
                    en = response.first_name+' '+response.last_name;
                    em = response.email;
                    //alert(fbid+" "+en+" "+em);
                    //pn = $("#image").attr('title');
                    var dataString = 'fbid='+fbid+'&en='+en+'&em='+em+'&fb=1';
                    //	alert(dataString);
                    $.ajax({
                        type: "POST",
                        url: "loginsave.php",
                        data: dataString,
                        success: function(data)
                        {
                            //alert(data);
                            window.location=data;
                        }
                    });

                });
        }

        // Logout from facebook
        function fbLogout() {
            FB.logout(function() {
                document.getElementById('fbLink').setAttribute("onclick","fbLogin()");
                document.getElementById('fbLink').innerHTML = '<img src="fblogin.png"/>';
                document.getElementById('userData').innerHTML = '';
                document.getElementById('status').innerHTML = 'You have successfully logout from Facebook.';
            });
        }
    </script>
    <?php
}
if ($_REQUEST["table"]!=''){
    ?>

    <div class="alert alert-<?php echo($class)?>">
        <a href="#" class="close" data-dismiss="alert">&times;</a>
        <?php echo($displaystr)?>
    </div>
<?php }?>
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
                        <img src="img/avatar.png" alt="Avatar">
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
                        <img src="img/avatar.png" alt="Avatar">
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
            <div class="modal-content custom-modal register-modal">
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
                        <!--success message-->
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <strong>Well done!</strong> You successfully read this important alert message.
                        </div>
                        <!--error message-->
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
            </div>
        </div>
    </div>
    <!--Contact us popup-->
    <div class="modal fade" id="contactUs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content contactUsPopup">
                <form  name="s" method="post" action="?table=1">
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

<?php if($page=='home'){?>
<?php if(strstr($_SERVER['PHP_SELF'],'index_old.php')!=''){?>
<header class="green-bg banner">
<?php } else{?>
<header class="green-bg home_header">
<?php }?>
    <div class="top-fix clearfix">
        <div class="col-md-12">
            <div class="container main-nav shadow" style="position:relative;">
                <div class="row">
                    <div class="logo logoSpace">
                        <a href="<?=$strSiteUrl?>"><img src="<?=$strImageUrl?>logo.svg"></a>
                    </div>
                    <?php
                    if($_REQUEST['testdemo']==''){
                    if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!=''){?>
                    <ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
                        <li class="dropdown">
                            <a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><img src="/upload/default-user.png" alt="..." class="img-circle user-img"> <span class="hidden-xs"><?=substr($_SESSION['name'],0,6)?></span> <span class="caret"></span></a>
                            <ul class="dropdown-menu p-b-10 user-drop">
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'inbox.php')!=''){?> class="active"<?php }?>><a href="/inbox.php">Messages <!--<sup class="text-danger">(3)</sup>--></a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'notifications.php')!=''){?> class="active"<?php }?>><a href="/notifications.php">Notifications <!--<sup class="text-danger">(2)</sup>--></a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'create-product.php')!=''){?> class="active"<?php }?>><a href="/create-product.php">Give for free</a></li>
                                <!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>
                                <li><a href="#">My Transactions</a></li>-->
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><a href="/my-friends.php">My Friends</a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'profile.php')!=''){?> class="active"<?php }?>><a href="/profile.php">My Profile</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="logout.php"><i class="icon logout"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                    <?php } else{?>
                     <ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
                        <li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
                        <!--<li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>-->
                    </ul>
                    <?php } }?>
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
                            <?php if($_SESSION['username123']!=''){
                    $objRow1 = $objFunctions->getCause($_SESSION['uid']);
                        ?>
                                <ul class="nav navbar-nav">
                                 <li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>My Profile</a></li>
                                    <li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'editcause.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
                                    <li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contributed?</a></li>
                                   <!-- <li><a href="/blog/" target="_blank">Blog</a></li>
                                    <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                    <li><a href="/logout.php" class="apply-btn">LogOut</a></li>
                                </ul>
                                <?php } else{?>
                                <ul class="nav navbar-nav">
                                 <li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>Home</a></li>

                                     <?php //if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!='' and $_REQUEST['testdemo']==''){?>
                                    <li><a href="/recycle-free.php" <?php if(strstr($_SERVER['PHP_SELF'],'recycle-free.php')!=''){?>class="active"<?php }?>>Recycle Free</a></li>
                                    <?php //}?>
                                    <li><a href="/impact-lab.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-lab.php')!=''){?>class="active"<?php }?>>Impact Lab</a></li>
                                    <li><a href="/for-brands.php" <?php if(strstr($_SERVER['PHP_SELF'],'for-brands.php')!=''){?>class="active"<?php }?>>For Brands</a></li>
                                    <li><a href="/for-ngos.php" <?php if(strstr($_SERVER['PHP_SELF'],'for-ngos.php')!=''){?>class="active"<?php }?>>For NGOs</a></li>
                                    <!--<li><a href="/index.php#about-us" <?php /*if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){*/?>class="active"<?php /*}*/?>>About Us</a></li>
                                    <li><a href="/blog/" target="_blank">Blog</a></li>-->
                                    <!--<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                    <li><a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a></li>
                                </ul>
                                <?php }?>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
      <?php if(strstr($_SERVER['PHP_SELF'],'index_old.php')!=''){?>
    <div class="main-banner">
        <div class="container">
            <div class="row">
                <div class="banner-div">
                    <div class="banner-img"><img src="img/main-banner.png" class="img-resposive"></div>
                    <div class="banner-contant">
                        <h2 class="text-shadow">Social Impact Network</h2>
                        <h5 class="text-shadow">We help you connect with causes you care and brands you love to make an impact</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php }
	elseif(strstr($_SERVER['PHP_SELF'],'index_post.php')!=''){
	?>
	<div class="container p-t-5">
        <div class="row">
            <div class="col-md-6 col-xs-5 p-r-0">
                <p class="date-time text-white text-shadow"><?=date('d/m/Y')?> <span><i class="icon i-clock-icon i-white"></i> <?=date('h:i A')?></span></p>
            </div>
            <div class="col-md-6 col-xs-7 text-right">
                <p class="text-shadow text-white socio-equ m-b-0">1 Socio is equivalent to 1 INR</p>
            </div>
        </div>
    </div>
    <!--<div class="container banner-widget">
        <div class="row">
            <div class="text-center counter-widget">
                <i class="icon i-brands-participated i-white text-shadow"></i>
                <div class="counter text-shadow"><?/*=$objFunctions->noSocios('vendor')*/?></div>
                <p>Brands Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-people-participated i-white text-shadow"></i>
                <div class="counter text-shadow"><?/*=$objFunctions->noSocios('customer')*/?></div>
                <p>People Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-causes-benefited i-white text-shadow"></i>
                <div class="counter text-shadow"><?/*=$objFunctions->noSocios('cause_benefit')*/?></div>
                <p>Causes Benefited</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-socios-committed i-white text-shadow"></i>
                <div class="counter text-shadow"><?/*=$objFunctions->noSocios('cause')*/?></div>
                <p class="text-shadow">Socios Contributed</p>
            </div>
        </div>
    </div>-->
    <!-- <div class="container-fluid note-info p-t-5">
       <div class="container">
            <div class="row">
                <div class="col-md-6 col-xs-5 p-0">
                    <p class="date-time text-white text-shadow">12/5/2018 <span><i class="icon i-clock-icon i-white"></i> 12:30 AM</span></p>
                </div>
                <div class="col-md-6 col-xs-7 p-0 text-right">
                    <p class="text-shadow">1 Socio is equivalent to 1 INR</p>
                </div>
            </div>
        </div>
    </div>-->

	<?php
	}
	?>
</header>
<?php } else{?>

<header class="inner-header">
    <div class="clearfix">
        <div class="col-md-12">
            <div class="container main-nav" style="position: relative;">
                <div class="row">
                    <div class="logo logoSpace">
                        <a href="<?=$strSiteUrl?>"><img src="<?=$strImageUrl?>logo.svg"></a>
                    </div>
                    <?php
                    if($_REQUEST['testdemo']==''){
                    if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!=''){?>
                    <ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
                        <li class="dropdown">
                            <a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><img src="/upload/default-user.png" alt="..." class="img-circle user-img"> <span class="hidden-xs"><?=substr($_SESSION['name'],0,6)?></span> <span class="caret"></span></a>
                            <ul class="dropdown-menu p-b-10 user-drop">
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'inbox.php')!=''){?> class="active"<?php }?>><a href="/inbox.php">Messages <!--<sup class="text-danger">(3)</sup>--></a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'notifications.php')!=''){?> class="active"<?php }?>><a href="/notifications.php">Notifications <!--<sup class="text-danger">(2)</sup>--></a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'create-product.php')!=''){?> class="active"<?php }?>><a href="/create-product.php">Give for free</a></li>
                                <!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>
                                <li><a href="#">My Transactions</a></li>-->
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><a href="/my-friends.php">My Friends</a></li>
                                <li <?php if(strstr($_SERVER['PHP_SELF'],'profile.php')!=''){?> class="active"<?php }?>><a href="/profile.php">My Profile</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="logout.php"><i class="icon logout"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                    <?php } else{?>
                     <ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
                        <li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
                       <!-- <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>-->
                    </ul>
                    <?php } }?>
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

                                <?php if($_SESSION['username123']!=''){
                    $objRow1 = $objFunctions->getCause($_SESSION['uid']);
                        ?>
                                <ul class="nav navbar-nav">
                                 <li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>My Profile</a></li>
                                    <li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'editcause.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
                                    <li><a href="#" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contributed?</a></li>
                                   <!-- <li><a href="/blog/" target="_blank">Blog</a></li>
                                    <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                    <li><a href="/logout.php" class="apply-btn">LogOut</a></li>
                                </ul>
                                <?php } else{?>
                                <ul class="nav navbar-nav">
                                 <li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>Home</a></li>

                                    <?php //if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!='' and $_REQUEST['testdemo']==''){?>
                                    <li><a href="/recycle-free.php" <?php if(strstr($_SERVER['PHP_SELF'],'recycle-free.php')!=''){?>class="active"<?php }?>>Recycle Free</a></li>
                                    <?php //}?>
                                    <li><a href="/impact-lab.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-lab.php')!=''){?>class="active"<?php }?>>Impact Lab</a></li>
                                    <li><a href="/for-brands.php" <?php if(strstr($_SERVER['PHP_SELF'],'for-brands.php')!=''){?>class="active"<?php }?>>For Brands</a></li>
                                    <li><a href="/for-ngos.php" <?php if(strstr($_SERVER['PHP_SELF'],'for-ngos.php')!=''){?>class="active"<?php }?>>For NGOs</a></li>
                                    <!--<li><a href="/index.php#about-us" <?php /*if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){*/?>class="active"<?php /*}*/?>>About Us</a></li>
                                    <li><a href="/blog/" target="_blank">Blog</a></li>-->
                                    <!--<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                    <li><a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a></li>
                                </ul>
                                <?php }?>

                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>

<?php }?>