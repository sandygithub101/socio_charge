<?PHP 
include("conf.php");
require_once $strSiteAbsPath."classes/common/message.php";
require_once $strSiteAbsPath."classes/admin/login.php";
require_once $strSiteAbsPath."classes/common/functions.php";
session_start();
$objLogin = new User();
//die($strSiteAbsPath."classes/admin/login.php".$_SESSION['username'].' agfdhgfhg'.$strSiteAbsPath);
if (isset($_REQUEST["table"]))
{
	$displaystr="";
	
	if ($_REQUEST["table"]=="1")
	{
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
				//$_SESSION['username'] = $username;
				//die($_COOKIE['mtwebLogin']);
				//die($_SESSION['username']);
				if($remember==1)
					header("Location: welcome.php?remember=1");
					else
					header("Location: welcome.php");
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
	}
if ($_REQUEST["table"]!=''){  
?>
<div class="alert alert-<?php echo($class)?>">
        <a href="#" class="close" data-dismiss="alert">&times;</a>
       <?php echo($displaystr)?>
    </div>
    <?php }?>
<!--Validate Code-->
<div class="validate-code">
    <div class="center-div">
        <div class="heading text-center text-white m-b-20">Together for <strong>Good</strong></div>
        <a href="#" class="close-popup"><i class="icon i-close"></i></a>
        <form class="validate-form">
            <div class="form-wrap">
                <input type="text" placeholder="Please enter your code here">
                <button formaction="step2.php">Validate</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Box-->
<div class="modal fade bs-example-modal-sm" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm" role="document">
        <!-- Login Modal -->
        <div class="modal-content custom-modal login-modal">
            <form>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <ul class="list-inline m-b-0 p-t-5 radio-btn-wrap">
                        
                        <li>
                            <label class="sc-radio">
                                <input type="radio" name="utype" id="utype11" value="cause" checked>
                                <span class="r"><span></span></span>
                                <span class="label-text">CSO</span>
                            </label>
                        </li>
                        <li>
                            <label class="sc-radio">
                                <input type="radio" name="utype" id="utype12" value="brand" >
                                <span class="r"><span></span></span>
                                <span class="label-text">Brand</span>
                            </label>
                        </li>
                        <li>
                            <label class="sc-radio">
                                <input type="radio" name="utype" id="utype13" value="individual">
                                <span class="r"><span></span></span>
                                <span class="label-text">Individual</span>
                            </label>
                        </li>
                    </ul>
                </div>
                <div class="modal-body" id="loginform">
                    <div class="login-form">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="email" class="form-control" id="username" placeholder="Email">
                        </div>
                        <div class="form-group" id="password-div">
                            <label for="password">Password</label><a href="#" class="pull-right" id="forgot-password"><small>Forgot your password?</small></a>
                            <input type="password" class="form-control" id="password" placeholder="Password">
                        </div>
                        <div class="form-group" id="forgot">
                            <label for="enterotp">OTP sent to Email</label><a href="#" class="pull-right"><strong>Resend?</strong></a>
                            <input type="text" class="form-control" id="enterotp" placeholder="Enter OTP">
                        </div>
                        <div class="form-group" id="set-password">
                            <input type="password" class="form-control" id="enterpassword" placeholder="Set Password">
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer" id="loginform1">
                    <button type="button" class="button color green pull-left">Login</button>
                    <button type="button" class="button color light-grey pull-right register-action">Register</button>
                </div>
                <div class="modal-body" id="dislogin" style="display:none">
                    Sign up is not enabled yet, please check back later
                    </div>
            </form>
        </div>
        <!-- Register Modal -->
        <div class="modal-content custom-modal register-modal">
            <form  name="s" method="post" action="?table=1">
                <div class="modal-header">
                    <a class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></a>
                    <ul class="list-inline m-b-0 p-t-5 radio-btn-wrap">
                    	<li>
                            <label class="sc-radio">
                                <input type="radio" name="utype1" id="utype21" value="cause" checked>
                                <span class="r"><span></span></span>
                                <span class="label-text">CSO</span>
                            </label>
                        </li>
                        <li>
                            <label class="sc-radio">
                                <input type="radio" name="utype1" id="utype22" value="brand">
                                <span class="r"><span></span></span>
                                <span class="label-text">Brand</span>
                            </label>
                        </li>
                        <li>
                            <label class="sc-radio">
                                <input type="radio" name="utype1" id="utype23" value="individual">
                                <span class="r"><span></span></span>
                                <span class="label-text">Individual</span>
                            </label>
                        </li>
                        
                    </ul>
                </div>
                <div class="modal-body" id="signupform">
                    <div class="login-form">
                        <div class="form-group">
                            <label for="regusername">Username:</label>
                            <input type="email" class="form-control" id="username1" name="username1" placeholder="Email" required><span class="alert" id="a_email"></span>
                        </div>
                        <div class="form-group">
                            <label for="regpassword">Password</label>
                            <input type="password" class="form-control" id="password1" name="password1" placeholder="Password" required><span class="alert" id="a_pass"></span>
                        </div>
                        <div class="form-group">
                            <label for="conpassword">Confirm Password</label>
                            <input type="password" class="form-control" id="cpass" name="cpass" placeholder="Confirm Password" required><span class="alert" id="a_cpass"></span>
                        </div>
                        <div class="form-group">
                            <label for="regusername">Name of Organization:</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Name of Organization" required><span class="alert" id="a_companyname"></span>
                        </div>
                        <div class="form-group">
                            <label for="regusername">Telephone:</label>
                            <input  type="tel" pattern="^\+?\d{0,13}" maxlength="13" name="phoneno" class="form-control" id="phoneno" placeholder="Phone No"><span class="alert" id="a_phoneno"></span>
                        </div>
                    </div>
                   
                </div>
                <div class="modal-footer" id="signupform1">
                    <button type="submit" class="button color green pull-left" name="signup" id="signup">Register</button>
                    <a class="button color light-grey pull-right login-action">Login</a>
                </div>
                 <div class="modal-body" id="dissignup" style="display:none">
                    Sign up is not enabled yet, please check back later
                 </div>
            </form>
        </div>
    </div>
</div>
<!--Contact us popup-->
<div class="modal fade" id="contactUs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content contactUsPopup">
            <div class="modal-header">
                <button type="button" class="close m-t-5" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title text-center" id="myModalLabel">Contact us Today</h3>
            </div>
            <div class="modal-body">
                <p class="text-center m-b-20">Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor, nisi elit consequat ipsum, <br>nec sagittis sem nibh id elit. Duis sed odio sit amet nibh vulputate cursus.</p>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Full Name *">
                                <i class="icon-form i-name"></i>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Email Address *">
                                <i class="icon-form i-email"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Subject *">
                                <i class="icon-form i-subject"></i>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <textarea class="form-control" rows="6" placeholder="Message"></textarea>
                                <i class="icon-form i-message"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-center">
                <button type="button" class="btn btn-success btn-lg">Send Message</button>
            </div>
        </div>
    </div>
</div>
<header class="green-bg">
    <div class="top-fix clearfix">
        <div class="col-lg-12 top-header text-white">
            <div class="container">
                <ul class="list-inline pull-left m-b-0 p-8">
                    <li class="hidden-xs"><a href="#">Have any questions?</a></li>
                    <li><a href="#"><i class="icon i-mail i-white"></i> info@sociocharge.com</a></li>
                    <li class="hidden-xs"><a href="#"><i class="icon i-phone i-white"></i> +91 99532 79997</a></li>
                </ul>
                <ul class="list-inline pull-right login m-b-0 p-8">
                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
                    <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>
                </ul>
            </div>
        </div>
        <div class="col-md-12">
            <div class="container main-nav shadow p-t-15 p-b-15">
                <div class="logo">
                    <a href="index.php"><img src="img/logo.png"></a>
                </div>
                <nav class="navbar m-b-0">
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
                                <li><a href="index.php" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>Home</a></li>
                                <li><a href="product.php" <?php if(strstr($_SERVER['PHP_SELF'],'product.php')!=''){?>class="active"<?php }?>>Products</a></li>
                                <li><a href="about-us.php" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>About Us</a></li>
                                <li><a href="http://sociocharge.com/blog/" target="_blank">Blog</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>
                                <li><a href="#" class="apply-btn" id="apply-code">APPLY CODE</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>
    <div class="container banner-widget p-t-15">
        <div class="row m-t-10">
            <div class="col-lg-12">
                <p class="date-time text-white text-shadow">12/5/2018 <span><i class="icon i-clock-icon i-white"></i> 12:30 AM</span></p>
            </div>
        </div>
        <div class="row m-b-20">
            <div class="text-center counter-widget">
                <i class="icon i-socios-committed i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15">2990</div>
                <p class="text-shadow">Brands Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-brands-participated i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15">30</div>
                <p>Brands Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-people-participated i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15">2100</div>
                <p>People Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-causes-benefited i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15">10</div>
                <p>Causes Benefited</p>
            </div>
        </div>
    </div>
    <div class="container-fluid note-info">
        <div class="row">
            <div class="container">
                <p class="text-shadow">1 Socio is equivalent to 1 INR</p>
            </div>
        </div>
    </div>
    <?php }?>
</header>