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
				//$_SESSION['username'] = $username;
				//die($_COOKIE['mtwebLogin']);
				//die($_SESSION['username']);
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
		$displaystr="Thank you to cotact us. We will get back to you shortly.";
		$class="success";
	}
	if ($_REQUEST["table"]==8){  
		$displaystr="You have already used this code. Kindly enter another code";
		$class="success success-msg text-center m-b-0";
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
<!-- Modal Box-->
<div class="modal fade bs-example-modal-sm" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm" role="document">
        <!-- Login Modal -->
        <div class="modal-content custom-modal login-modal">
           <form name="f" method="post" action="?table=1">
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
                            <input type="email" class="form-control" name="username" id="username" required placeholder="Email"><small class="text-danger" id="a_email1"></small>
                        </div>
                        <div class="form-group" id="password-div">
                            <label for="password">Password</label><a href="#" class="pull-right" id="forgot-password"><small>Forgot your password?</small></a>
                            <input type="password" class="form-control" id="password"  name="password" placeholder="Password"><small class="text-danger" id="a_pass1"></small>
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
                    <button type="button" class="button color green pull-left" id="login">Login</button>
                    <a class="button color light-grey pull-right register-action">Register</a>
                    
                </div>
                <div class="modal-body" id="dislogin" style="display:none">
                    <div class="notification"><p class="text-danger">Sign up is not enabled yet, please check back later</p></div>
                </div>
            </form>
        </div>
        <!-- Register Modal -->
        <div class="modal-content custom-modal register-modal">
            <form  name="s" id="s" method="post" action="?table=1">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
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
                            <input type="email" class="form-control" id="username1" name="username1" placeholder="Email" required><small class="text-danger" id="a_email"></small>
                        </div>
                        <div class="form-group">
                            <label for="regpassword">Password</label>
                            <input type="password" class="form-control" id="password1" name="password1" placeholder="Password" required><small class="text-danger" id="a_pass"></small>
                        </div>
                        <div class="form-group">
                            <label for="conpassword">Confirm Password</label>
                            <input type="password" class="form-control" id="cpass" name="cpass" placeholder="Confirm Password" required><small class="text-danger" id="a_cpass"></small>
                        </div>
                        <div class="form-group">
                            <label for="regusername">Name of Organization:</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Name of Organization" required><small class="text-danger" id="a_companyname"></small>
                        </div>
                        <div class="form-group">
                            <label for="regusername">Telephone:</label>
                            <input  type="tel" pattern="^\+?\d{0,13}" maxlength="13" name="phoneno" class="form-control" id="phoneno" placeholder="Phone No"><small class="text-danger" id="a_phoneno"></small>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox"> I accept <a href="terms-conditions.php">Terms & Conditions.</a>
                            </label>
                        </div>
                    </div>
                    <!--success message
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Well done!</strong> You successfully read this important alert message.
                    </div>-->
                    <!--error message
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong>Oh snap!</strong> Change a few things up and try submitting again.
                    </div>-->
                </div>
                <div class="modal-footer" id="signupform1">
                    <button type="button" class="button color green pull-left" name="signup" id="signup">Register</button>
                    <a class="button color light-grey pull-right login-action">Login</a>
                    <div class="clearfix"></div>
                    <p  class="why-signup m-b-0 m-t-15"><a href="why-sign-up.php">Why Sign up?</a></p>
                </div>
                <div class="modal-body" id="dissignup" style="display:none">
                    <div class="notification"><p class="text-danger">Sign up is not enabled yet, please check back later</p></div>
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
<header class="green-bg">
    <div class="top-fix clearfix">
        
        <div class="col-lg-12 top-header text-white">
            <div class="container">
                <ul class="list-inline pull-left m-b-0 p-8">
                    <li class="hidden-xs"><a href="#" data-toggle="modal" data-target="#contactUs">Have any questions?</a></li>
                    <li><a href="mailto:info@sociocharge.com"><i class="icon i-mail i-white"></i> info@sociocharge.com</a></li>
                    <li class="hidden-xs"><a href="tel:+91 99-53-279997"><i class="icon i-phone i-white"></i> +91 99532 79997</a></li>
                </ul>
                <?php if($_SESSION['username']==''){
				?>
                <ul class="list-inline pull-right login m-b-0 p-8">
                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
                    <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>
                </ul>
                <?php }?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="container main-nav shadow p-t-15 p-b-15">
                <div class="logo">
                    <a href="<?=$strSiteUrl?>"><img src="<?=$strImageUrl?>logo.svg"></a>
                </div>
                <?php if($_SESSION['username']!=''){
				$objRow1 = $objFunctions->getCause($_SESSION['uid']);	
				?>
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
                            
                             <li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>My Profile</a>My Profile</a></li>
                                <li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
                                <li><a href="/index.php#about-us" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contribute?</a></li>
                              <!--  <li><a href="/blog/" target="_blank">Blog</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                <li><a href="logout.php" class="apply-btn">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <?php } else{?>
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
                             <li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>Home</a></li>
                                <li><a href="/enterprise-solution.php" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>Products</a></li>
                                <li><a href="/index.php#about-us" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>About Us</a></li>
                                <li><a href="/blog/" target="_blank">Blog</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>
                                <li><a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <? }?>
            </div>
        </div>
    </div>
      <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>
    <div class="container banner-widget p-t-15">
        <div class="row m-t-10">
            <div class="col-lg-12">
                <p class="date-time text-white text-shadow"><?=date('d/m/Y')?> <span><i class="icon i-clock-icon i-white"></i> <?=date('h:i A')?></span></p>
            </div>
        </div>
        <div class="row m-b-20">
            <div class="text-center counter-widget">
                <i class="icon i-socios-committed i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15"><?=$objFunctions->noSocios('cause')?></div>
                <p class="text-shadow">Socios Contributed</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-brands-participated i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15"><?=$objFunctions->noSocios('vendor')?></div>
                <p>Brands Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-people-participated i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15"><?=$objFunctions->noSocios('customer')?></div>
                <p>People Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-causes-benefited i-white text-shadow"></i>
                <div class="counter text-shadow m-t-15"><?=$objFunctions->noSocios('cause_benefit')?></div>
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
<?php } else{?>

<header class="inner-header">
    <div class="clearfix">
        <div class="col-lg-12 top-header border-bottom">
            <div class="container">
                <ul class="list-inline pull-left m-t-0 m-b-0 p-5">
                    <li class="hidden-xs"><a href="#">Have any questions?</a></li>
                    <li><a href="mailto:info@sociocharge.com"><i class="icon i-mail"></i> info@sociocharge.com</a></li>
                    <li class="hidden-xs"><a href="tel:+91 99532 79997"><i class="icon i-phone"></i> +91 99532 79997</a></li>
                </ul>
                
                <?php if($_SESSION['username']!=''){
				$objRow1 = $objFunctions->getCause($_SESSION['uid']);	
					?>
                <ul class="list-inline pull-right login m-t-0 m-b-0 p-5">
                    <li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" class="login-action"><i class="icon i-login i-white"></i> My Profile</a></li>
                    <li><a href="/editcause.php" class="register-action">Edit Profile</a></li>
                    <li><a href="/logout.php" class="register-action">Logout</a></li>
                </ul>
                <?php } else{?>
                <ul class="list-inline pull-right login m-b-0 p-8">
                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
                    <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>
                </ul>
                <?php }?>
            </div>
        </div>
        <div class="col-md-12">
            <div class="container main-nav p-t-15 p-b-15">
                <div class="logo">
                    <a href="<?=$strSiteUrl?>"><img src="<?=$strImageUrl?>logo.svg"></a>
                </div>
                 <?php if($_SESSION['username']!=''){
				$objRow1 = $objFunctions->getCause($_SESSION['uid']);	
				?>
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
                            
                             <li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>My Profile</a></li>
                                <li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
                                <li><a href="/index.php#about-us" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contribute?</a></li>
                              <!--  <li><a href="/blog/" target="_blank">Blog</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                <li><a href="logout.php" class="apply-btn">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <?php } else{?>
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
                             <li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'index.php')!=''){?>class="active"<?php }?>>Home</a></li>
                                <li><a href="/enterprise-solution.php" <?php if(strstr($_SERVER['PHP_SELF'],'enterprise-solution.php')!=''){?>class="active"<?php }?>>Products</a></li>
                                <li><a href="/index.php#about-us" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>About Us</a></li>
                                <li><a href="/blog/" target="_blank">Blog</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>
                                <li><a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <? }?>
            </div>
        </div>
    </div>
</header>

<?php }?>