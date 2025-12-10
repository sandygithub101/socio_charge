  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
 <?PHP 
 // var_dump($_POST);
if (isset($_REQUEST["table"]))
{
	$displaystr="";
	
	if ($_REQUEST["table"]=="1")
	{
		require_once $strSiteAbsPath."classes/main/login.php";
		$objLogin = new User();
		$company_name=$_POST["company_name"];
		if ($_REQUEST["subject"]!=''){ 
			//require_once $strSiteAbsPath."classes/common/functions.php";
			//$objFunctions = new Functions(); 
			if ($_POST["captcha_code"] == $_SESSION["captcha_code"]) 
			{
				$cnt = $objLogin->_contact($_REQUEST);	
				if($cnt=='done'){
					header('Location: https://www.sociocharge.com/welcome.php?table=7');
					
				}
				else
				{
					$class="error";
					$displaystr = "You have filled some wrong data. Kindly fill data properly.";
				}
			}
			else
			{
				
				$class="error";
				$displaystr = "Incorrect Captcha Code";
			}
		}
		elseif($company_name!="")
		{
			$username=$_POST["username1"];
			$password=$_POST["password1"];
			//$remember=$_POST["remember"];

			// comment by tzi
			// if ($_POST["captcha_code"] == $_SESSION["captcha_code"]) {
			// 	$type=$_POST["utype1"];
			// 	$st = $objLogin->_signup($_REQUEST);
			// 	if($st=='done'){
			// 		header('Location: /welcome.php?table=5');

			// 	}
			// 	elseif($st=='already'){
			// 		$displaystr="Already exist Email id!";
			// 		$class="error";
			// 	}
			// 	elseif($st=='notvalid'){
			// 		$displaystr="It seems you filled some information in a wrong format. Please fill again!";
			// 		$class="error";
			// 	}
			// }
			// else
			// {
			// 	$class="error";
			// 	$displaystr = "Incorrect Captcha Code";
			// }
			$type=$_POST["utype1"];
				$st = $objLogin->_signup($_REQUEST);
				// var_dump($st);
				if($st=='done'){
					header('Location: https://www.sociocharge.com/index_new.php?table=5');

				}else if($st==10){
					$displaystr="Please tick the reCaptcha box!";
					$class="error";
				}else if($st==9){
					$displaystr="reCaptcha response is incorrect. Try after sometimes!";
					$class="error";
				}
				elseif($st=='already'){
					$displaystr="Already exist Email id!";
					$class="error";
				}
				elseif($st=='notvalid'){
					$displaystr="You have filled some wrong data. Kindly fill data properly!";
					$class="error";
				}
		}
		elseif($_POST["username2"]!='')
		{
			$username=$_REQUEST["username2"];
			$type=$_REQUEST["utype2"];
			if($objLogin->forgetpass($_REQUEST)){
				header('Location: https://www.sociocharge.com/welcome.php?table=6');
				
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
				//die($_SESSION['is_profile_complete']);
				if($_SESSION['is_profile_complete'] == 100){
					if($remember==1)
					header("Location: https://www.sociocharge.com/welcome.php?remember=1");
				else
					header("Location: https://www.sociocharge.com/welcome.php");
				}
				else{
					header("Location: https://www.sociocharge.com/onboarding.php");
				}
				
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
	if ($_REQUEST["table"]==9){  
		$displaystr="Thank you to confirm your email. You can login now.";
		$class="success";
	}
}
if($_COOKIE['scu']!='' && $_SESSION['username']=='')
{
		//require_once $strSiteAbsPath."classes/admin/login.php";
		//$objLogin = new User();
	$objFunctions->enableLogin($_COOKIE['scu']);
	header('Location: https://www.sociocharge.com/welcome.php');
}

if($_SESSION["username"]!='')
{
	$objFunctions->updOnline($_SESSION["uid"]);
}
if($_SESSION['username']!=''){
$newnot = $objFunctions->newNotification();
$newmsg = $objFunctions->newMessage();
}
if($_COOKIE['scu']=='' && $_SESSION['username']=='' && $_REQUEST['testdemo']==''){
	?>
	<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->
	<script src="//www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"
    async defer></script> 
	<script> 
		var onloadCallback = function() {
            grecaptcha.render('captchaField', {
                'sitekey' : '<?php echo RECAPTCHA_API_KEY_CLIENT;?>',
                'callback' : function(response) {
                    $("#signup").removeAttr("disabled");
                }
            });
        };

		window.fbAsyncInit = function() {
    // FB JavaScript SDK configuration and setup
    FB.init({
      //appId      : '167536923942731', // FB App ID
      appId      : '157276119468767', // FB App ID // udpated by Hemant on 21 december 2020
      
      cookie     : true,  // enable cookies to allow the server to access the session
      xfbml      : true,  // parse social plugins on this page
      version    : 'v9.0' // use graph api version 2.8 // Changed from 3.0 to 9.0 by Hemant on 21 december 2020
  });
    
    // Check whether the user already logged in
    FB.getLoginStatus(function(response) {
    	if (response.status === 'connected') {
            //display user data
          //  getFbUserData();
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
			im = response.picture.data.url;
			var im = im.replace(/&/g, "#");
			var dataString = 'fbid='+fbid+'&en='+en+'&em='+em+'&im='+im+'&fb=1';
			//var dataString = 'fbid='+fbid+'&en='+en+'&em='+em+'&fb=1';
			//	alert(dataString);
			$.ajax({
				type: "POST",
				url: "/loginsave.php",
				data: dataString,
				success: function(data)
				{
			//alert(data);
			if($.trim(data)=='not done')
			{
				alert("You have not registered FB with email. Kindly register FB with email first.")
			}
			else{
				window.location=data;
			}
			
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

$(document).ready(function(){
	$("#register_form").hide();
	$("#forgot_form").hide();
	$("#reg_form").click(function(){
		$("#register_form").show();
		$("#login_form").hide();
	});
	$("#log_form").click(function(){            
		$("#login_form").show();
		$("#register_form").hide();
	});
	$("#for_pass").click(function(){            
		$("#forgot_form").show();
		$("#login_form").hide();
	});
	$("#for_pass1").click(function(){            
		$("#forgot_form").show();
		$("#register_form").hide();
	});
	$("#log_form1").click(function(){            
		$("#login_form").show();
		$("#forgot_form").hide();
	});
	$("#signup").click(function(){

		comname = $("#comname").val();
		email = $("#emailid").val();
		rpass = $("#rpass").val();
		cpass = $("#cpass").val();
		// ccode = $("#captcha_code").val();
		if(comname=='')
		{
			alert("Kindly enter your name.");
			$("#comname").focus();
			return false;
		}
		if(email=='')
		{
			alert("Kindly enter your email id");
			$("#emailid").focus();
			return false;
		}
		if(rpass!=cpass)
		{
			alert("Both password should be same.");
			$("#cpass").focus();
			return false;
		}
		// if(ccode=='')
		// {
		// 	alert("Kindly enter captcha code");
		// 	$("#captcha_code").focus();
		// 	return false;
		// }
		$("#register_form").submit();
	});
});
</script> 
<?php
}
else
{
	?>
	<!-- <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->
	<?php
}
if ($_REQUEST["table"]!=''){  
	?>

	<div class="alert alert_home alert-<?php echo($class)?>">
		<div class="alert_msg"><a href="#" class="close" data-dismiss="alert">&times;</a>
			<?php echo($displaystr)?></div>
		</div>
	<?php }?>

<!--Validate Code and apply code
<div class="modal fade bs-example-modal-sm" id="applycode" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-sm" role="document">
        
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
-->



<!--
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
                    -->

                    <!-- <li><a href="#" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign with Linkedin</a></li>-->
                       <!--
                        <li><a href="#" class="google text-white"><span class="icon"><i class="i-google"></i></span>Sign with Google+</a></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    If you represent any Brand/NGO, Please <a href="#" class="bold-font">click here</a>
                </div>
            </div>
        </div>
    </div>

-->
<style>
	@media only screen and (min-width: 768px) {
		.header .logo-hamburger li.logo a img
		{
			width: 44px;
		}

		.header .dropdown-toggle::after{
			display: none;
		}
		.header .navigation {
			width: calc(100% - 106px)!important;
		}
		.header .logo-hamburger{
			width:auto !important; 
		}
		.header .search{
			width:350px !important; 
		}
		.header .search .form-control{
			max-width:350px;
		}
		.header .navigation > li > a {
			    padding: 5px 12px!important;
		}
	} 

	@media only screen and (min-width: 600px) {
    	.buttonsSocil{
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
		.social-login li a {
			width: 203px!important;
		}
		.list-inline > li {
			padding-right: 0px;
			padding-left: 0px;
		}
	}
</style>

<style type="text/css">
		.social-login li .memLogin:hover{
  color: #23527c!important; 
}

  /*@media only screen and (min-width: 600px){*/
.social-login-org li a {
  width: 100px !important;
}
  /*}*/
  .social-login-org li a {
  line-height: 34px;
  font-size: 14px;
}
  .social-login-org li a .icon i.i-office {
  width: 15px;
  height: 15px;
  top: 0px;
}
.social-login-org li a {
  width: 220px;
  height: 30px;
  line-height: 34px;
  margin: 0 auto;
  display: inline-block;
  font-size: 14px;
  border-radius: 4px;
}
.social-login-org li a .icon {
  background-color: rgba(0, 0, 0, 0.2);
  display: inline-block;
  width: 35px;
  height: 30px;
  float: left;
}

.individualCred > .label-warning {
  background-color: #FEE555 !important;
color: black !important;
font-size:15px;
}
	</style>
<!-- loading -->
<div class="loading-screen">
	<div class="loading-animation">
		<img src="https://www.sociocharge.com/img/logo.svg" alt="" class="loading-logo">
		<div class="loading-bar"></div>
	</div>
</div>

<!-- Modal Box-->
<div class="modal fade bs-example-modal-sm" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">    
	<div class="modal-dialog modal-sm modal-login" style="height: auto;"role="document">         
		<div class="modal-content login-modal">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			<div class="row p-b-10">
                <!--<div class="col-md-4 col-sm-4 col-xs-3 text-center">
                    <i class="icon icon-user"></i>
                </div>-->
                <div class="col-md-12">
                	<div class="modal-header p-0 p-b-10">
                		<h4 class="modal-title text-center">Sign In</h4>
                		<p class="modal-title m-t-5 m-b-5 text-center individualCred"> <span class="label label-warning ">If you are an individual</span></p>
                	</div>
                	<div class="modal-body p-0 text-center">
                		<ul class="social-login list-inline m-b-0">
                			<li class="m-b-5"><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span>Sign in via Facebook</a></li>
                			<li class="m-b-5"><a href="https://www.sociocharge.com/check_login.php?oauth_init=1" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign in via Linkedin</a></li> 

                		</ul>
                	</div>
                	<p class="text-center m-t-10"><span class="or m-b-0">OR</span></p>
                	<form class="p-b-0" id="login_form" method="post">
                		<input type="hidden" name="table" value="1" />
                		<input type="hidden" name="utype" value="customer" />
                		<div class="form-group" id="logindiv">
                			<label for="inputEmail" class="hidden-xs">Email ID</label>
                			<input type="email" name="username" class="form-control" id="email" placeholder="Email" required="required">
                		</div>
                		<div class="form-group">
                			<label for="inputPassword" class="hidden-xs">Password</label>
                			<input type="password" name="password" class="form-control" id="password" placeholder="Password" required="required">
                		</div>
                		<!-- <div class="checkbox"> -->
                		<div>
                			<label>
                				<!-- <input type="checkbox" id="terms1"> --> By signing in you agree to <a href="/terms-conditions.php">terms and conditions</a>
                			</label>
                		</div>
                		<button type="submit" class="btn btn-success" id="signin">Sign In</button>
                		<!--<a href="javascript:void(0)" class="btn btn-default" id="for_pass">Reset</a>-->
                		<p class="m-t-20">Don't have an account? <a href="javascript:void(0)" id="reg_form">Sign Up</a> | Did you <a href="javascript:void(0)" id="for_pass">Forget Password</a> ?</p>
                	</form>
                	<form class="p-b-20" id="forgot_form" name="frmForgot" method="post">
                		<input type="hidden" name="table" value="1" />
                		<input type="hidden" name="utype2" value="customer" />
                		<div class="form-group" id="forgotdiv">
                			<label for="inputEmail3" class="hidden-xs">Email ID</label>
                			<input type="email" name="username2" class="form-control" id="email1" placeholder="Email" required="required">
                		</div>
                		<button type="submit" class="btn btn-success" id="forgot">Submit</button>
                		<a href="javascript:void(0)" class="btn btn-default" id="log_form1">Sign In</a>
                	</form>
                	<form class="p-b-20" id="register_form" name="frmRegister" method="post">
                		<input type="hidden" name="table" value="1" />
                		<input type="hidden" name="utype1" value="customer" />
                		<div class="form-group" id="registerdiv">
                			<label for="inputName" class="hidden-xs">Name (No number and special character)</label>
                			<input type="text" name="company_name" class="form-control" id="comname" placeholder="Name" required="required">
                		</div>
                		<div class="form-group">
                			<label for="inputEmail1" class="hidden-xs">Email ID</label>
                			<input type="email" name="username1" class="form-control" id="emailid" placeholder="Email" required="required">
                		</div>
                		<div class="form-group">
                			<label for="inputPassword1" class="hidden-xs">Password</label>
                			<input type="password" name="password1" class="form-control" id="rpass" placeholder="Password" required="required"><div class="form">
                				<small>PWD must be 8-12 characters long with at least one number, one letter and one character from  !@#$%</small>
                			</div>
                		</div>
                		<div class="form-group">
                			<label for="inputPassword2" class="hidden-xs">Confirm Password</label>
                			<input type="password" name="cpassword" class="form-control" id="cpass" placeholder="Password" required="required">
                		</div>
                		<!-- <div class="form-group">
                			<input class="form-control" placeholder="Captcha Code" required="required" id="captcha_code" name="captcha_code" type="text"><br>
                			<img src="/captcha_code.php" />
                		</div> -->
                		<div class="form-group">
                                            <center><div id="captchaField"   name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha"required  ></div></center>
                                        </div>
                		<!-- <div class="checkbox"> -->
                		<div>
                			<label>
                				<!-- <input type="checkbox" id="terms">  -->By signing up you agree to <a href="/terms-conditions.php">terms and conditions</a>
                			</label>
                		</div>
                		<button type="submit" class="btn btn-success" name="submit" id="signup" disabled>Sign Up</button>
                		<p class="m-t-20">Have an account? <a href="javascript:void(0)" id="log_form">Sign In</a> | Did you <a href="javascript:void(0)" id="for_pass1">Forget Password</a> ?</p>
                	</form>
                </div>
            </div>
            <div class="modal-footer">
            	<div class="row p-b-0 p-t-0">
            		<div class="col-md-4 col-sm-4 col-xs-3 text-center">
            			<i class="icon icon-org"></i>
            		</div>
            		<div class="col-md-8 col-sm-8 col-xs-9">
            			<div class="modal-header p-0 p-b-10" style="text-align: center;">
            				<h4 class="modal-title">If you are an organization</h4>
            			</div>
            			<div class="modal-body p-0" style="text-align: center;">
            				<ul class="social-login social-login-org list-inline m-b-0" style="display:inline-flex!important;">
            					<!-- <li class='m-b-0'><a href="https://www.sociocharge.com/members/" class="office text-white"><span class="icon"><i class="i-office"></i></span>Click to Register</a></li> -->

            					<li class='m-b-0'><a style="margin-right: 10px!important;display: flex;justify-content: center;align-items: center;" href="https://www.sociocharge.com/members/" class="m-r-5 office text-white"><!-- <span class="icon"><i class="i-office"></i></span> -->SignUp</a></li>
            					<!-- <li><a class="memLogin" style="color:#337ab7!important" href="https://www.sociocharge.com/members/?login=1">Click to Login</a></li> -->
            					<!-- <li><a class="office text-white" href="https://www.sociocharge.com/members/?login=1"><span class="icon"><i class="i-office"></i></span>Click to Login</a></li> -->
            					<li><a style="display: flex;justify-content: center;align-items: center;" class="office text-white m-l-5" href="https://www.sociocharge.com/members/?login=1"><!-- <span class="icon"><i class="i-office"></i></span> -->Sign In</a></li>
            				</ul>
            			</div>
            		</div>
            	</div>
            </div>
        </div>        
    </div>
</div>


<!--Contact us popup-->
<div class="modal fade" id="contactUs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-lg" role="document">

		<div class="modal-content contactUsPopup">

			<!--<form  name="s" method="post" action="?table=1">-->
				<div class="modal-header">
					<button type="button" class="close m-t-5" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h3 class="modal-title text-center" id="myModalLabel">Contact Us</h3>
				</div>
				<div class="modal-body">
					<p class="text-center m-b-20">We would love to hear from you, Please write your messsage<br>
						at connect[At]sociocharge[Dot]com <br> <b>Coaction Technologies Private Limited</b> <br> 203, Second floor 2 A/3, Kundan Mansion, Asaf Ali road, Turkman gate, Central Delhi, Delhi - 110002, India.</p>

                <!--<div class="row">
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
                                <textarea class="form-control" rows="3" name="message" required="required" placeholder="Message"></textarea>
                                <i class="icon-form i-message"></i>
                            </div>
                            <div class="form-group">
                           	<input class="form-control" placeholder="Captcha Code" required="required" name="captcha_code" type="text"><br>
<img src="/captcha_code.php" />
                            </div>
                            
                        </div>
                    </div>
                </div>-->


            </div>
            <!--<div class="modal-footer text-center">
                <button type="submit" class="btn btn-success btn-lg">Send Message</button>
            </div>
        </form>-->
    </div>

</div>
</div>

<!-- footer sticky -->
<div class="footer_sticky">
	<ul class="list-inline m-l-0 m-b-0">
		<li><a href="https://www.sociocharge.com/" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?> class="active"<?php }?>><i class="i home_m"></i>Home</a></li>
		<li><a href="https://www.sociocharge.com/challenges.php" <?php if(strstr($_SERVER['PHP_SELF'],'challenges.php')!=''){?> class="active"<?php }?>><i class="i initiatives_m"></i>Compete</a></li>
		<li><a href="javascript:void(0)" class="main_icon" id="hamburger_m"><i class="i discover_m"></i>Quick Links</a></li>
		<li><a href="https://www.sociocharge.com/my-friends.php" <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><i class="i my_network_m"></i>My Network</a></li>
		<li><a href="https://www.sociocharge.com/myinbox.php" <?php if(strstr($_SERVER['PHP_SELF'],'myinbox')!=''){?> class="active"<?php }?>><i class="i messages_m"></i><?php if($newmsg>0){?><span class="badge-count"><?=$newmsg?></span><?php }?>Messages</a></li>
	</ul>
</div>
<!--sidebar nav start-->
<div class="sidebar_nav_main" style="display: none;">
	<div class="sidebar_nav">
		<a href="javascript:void()" class="close_a"><i class="i close_side"></i></a>

		<!--<h4 class="nav_label">Entrepreneurial actions</h4>-->

		<!--
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="https://www.sociocharge.com/impact-lab.php">Impact Lab</a></li>
			<li><a href="https://www.sociocharge.com/skill-tests.php">Skill tests</a></li>
			<li><a href="https://www.sociocharge.com/jobs.php">Jobs</a></li>
			<li><a href="https://www.sociocharge.com/purpose360.php">PURPOSE360</a></li>


		</ul>

		
		<hr class="m-b-20">
		<h4 class="nav_label">Network linked Solutions </h4>
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="https://www.sociocharge.com/employers.php" target="_blank">Solutions for businesses</a></li>
			<li><a href="/for-campuses.php" target="_blank" >Solutions for campuses</a></li>
			<li><a href="https://www.sociocharge.com/for-ngos.php" target="_blank">Solutions for NGOs</a></li>

		</ul> -->

		
		<!--<hr class="m-b-20">-->
		<h4 class="nav_label">Explore companies</h4>
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="https://www.sociocharge.com/brands">Businesses</a> | <a href="https://www.sociocharge.com/causes">NGOs</a></li>
			<!--<li><a href="/csr.php" style="color:grey" >NGO projects</a></li>-->
			<!--<li><a href="https://www.sociocharge.com/recycle-free.php">Sharing economy</a></li>-->
			<!--<li><a href="https://www.sociocharge.com/challenges.php">Challenges</a></li>-->
			
		</ul>
		
		<hr class="m-b-20">
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="https://www.sociocharge.com/about-us.php" target="_blank">About Us</a></li>
			<!--<li><a href="https://www.sociocharge.com/WIIFM.php" target="_blank">What's In It For Me</a></li>-->
			<li><a href="https://www.sociocharge.com/leadership.php" target="_blank">Leadership</a></li>
			<li><a href="https://www.sociocharge.com/sdgs.php" target="_blank">SDGs</a></li>
			<li><a href="https://www.sociocharge.com/gallery.php">People connect gallery</a></li>
			<li><a href="https://blog.sociocharge.com/" style="color:grey" >Go to blogs</a></li>
			<li><a href="javascript:void(0)" data-toggle="modal" data-target="#contactUs">Contact us</a></li>
			<!--<li><a href="https://www.sociocharge.com/faq.php" target="_blank">FAQs</a></li>-->
			<!-- <li><a href="https://www.sociocharge.com/blog/" target="_blank">Blog</a></li>-->
			<li><a href="https://www.sociocharge.com/terms-conditions.php" target="_blank">Terms & Conditions</a></li>
			<li><a href="https://www.sociocharge.com/privacy_policy.php" target="_blank">Privacy Policy</a></li>
			<li><a href="https://www.sociocharge.com/refund-policy.php" target="_blank">Refund Policy</a></li>
		</ul>        
		<a href="mailto:connect@sociocharge.com" class="mail m-b-20"><small>connect@sociocharge.com</small></a>
		<address><small>203, Second floor 2 A/3, Kundan Mansion, Asaf Ali road, Turkman gate, Central Delhi, 
			<br>Delhi - 110002, India.</small></address>
			<ul class="list-inline social_nav m-b-5">
				<li><a href="https://www.facebook.com/sociocharge/" rel="nofollow" target="_blank" class="facebook"><i class="i i_facebook"></i></a></li>
				<li><a href="https://twitter.com/sociocharged" rel="nofollow" target="_blank" class="twitter"><i class="i i_twitter"></i></a></li>
				<!--<li><a href="javascript:void(0)" class="google-plus"><i class="i i_google-plus"></i></a></li>-->
				<li><a href="https://www.linkedin.com/company/sociocharge/" rel="nofollow" target="_blank" class="linkedin"><i class="i i_linkedin"></i></a></li>
			</ul>
			<p class="copy p-b-30"><small>Copyrights ©sociocharge 2022</small></p>
		</div>
		<div class="overlay_nav"></div>
	</div>
	<!--sidebar nav end-->
	<!-- header start -->
	<div class="header-fluid">
		<div class="container header">
			<ul class="logo-hamburger list-inline m-b-0 m-l-0">
				<li class="logo"><a href="https://www.sociocharge.com/"><img src="https://www.sociocharge.com/html/img/sociocharge-logo.svg"></a></li>
				<li class="hambur hidden"><a href="javascript:void(0)">Quick Links</a></li>
			</ul>
			<script language="javascript">
				$(document).ready(function(){
					$("#submitBtn").click(function(e){
								// alert("test123");
								//id = $("#keyword").val();
							    //window.location = "search.php?keyw="+id;
							    $("#frmsearch").submit();
							});
				});
			</script>
			
			&nbsp; &nbsp;<form name="frmsearch" id="frmsearch" method="get" action="/search.php" class="search">
				<input type="text" name="keyword" id="keyword" class="form-control" placeholder="Search for people...">
             <!-- <span class="input-group-btn">
                                        <button class="btn btn-success bold-font" type="button" id="submitBtn">SEARCH</button>
                                    </span> -->
                               </form> 


                                <ul class="navigation list-inline m-b-0 m-l-0">
                                	<li style="width: 50px;"></li> 
                                	<li style="width: 50px;"></li> 
                                	<li><a href="/" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?> class="active"<?php }?>><i class="i home"></i>Home</a></li>

                                	<li><a href="/challenges.php" <?php if(strstr($_SERVER['PHP_SELF'],'challenges.php')!=''){?> class="active"<?php }?>><i class="i initiatives"></i>Compete</a></li>

                                	<li><a href="/my-friends.php" <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><i class="i my_network"></i>My Network</a></li>

                                	<li><a href="/myinbox.php" <?php if(strstr($_SERVER['PHP_SELF'],'myinbox.php')!=''){?> class="active"<?php }?>><i class="i messages"></i><?php if($newmsg>0){?><span class="badge-count"><?=$newmsg?></span><?php }?>Messages</a></li>

                                	<li class="show notifications_n"><a href="/notifications.php" <?php if(strstr($_SERVER['PHP_SELF'],'notifications.php')!=''){?> class="active"<?php }?>><i class="i notifications"></i><?php if($newnot>0) {?><span class="badge-count"><?=$newnot?></span> <?php }?><span class="hidden-xs">Notifications</span></a>
                                	</li> 

                                	<?php
                                	if($_REQUEST['testdemo']==''){
                                		
                // if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!=''){
                                		if($_SESSION['username']!=''){
                                			if($_SESSION['img']!='') $uimg = 'https://www.sociocharge.com/'.$_SESSION['img'];
                                			else $uimg = 'https://www.sociocharge.com/upload/default-user.png';
                                			?>
                                			<style type="text/css">
                                				.header .navigation > li .ImpactLabNew i::before {
                                					content: "";
                                					position: absolute;
                                					right: 12px;
                                					top: 24px;
                                					width: 0px;
                                					height: 0px;
                                					border-left: 4px solid transparent;
                                					border-right: 4px solid transparent;
                                					border-top: 4px solid white;
                                				}
                                				@media only screen and (min-width: 992px) {
                                					.header .navigation > li .ImpactLabNew i::before { 
                                					right: 0px;
                                					top: 14px; 
                                				}
                                				} 
                                				@media only screen and (min-width: 600px) {
                                					.header .navigation > li .ImpactLabNew i::before
                                					{
                                						top: 24px!important;
                                					}
                                				} 
                                			</style>
                                			<li class="show dropdown">
                                				<a href="javascript:void(0)" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="ImpactLabNew">
                                					<i class="i my_profile" style="background-image: url(<?=$uimg?>);border-radius: 50%;"></i>                            
                                					<span class="hidden-xs"><?=substr($_SESSION['name'],0,6)?></span>
                                				</a>
                                				<ul class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu1">                            
                                					<!--<li <?php if(strstr($_SERVER['PHP_SELF'],'create-product.php')!=''){?> class="active"<?php }?>><a href="/create-product.php">Give for free</a></li>-->
                                					<?php
                                					if($_SESSION['type']!='customer' && isset($_SESSION['type'])){
                                						?>


                                						<li><a href="https://www.sociocharge.com/members/welcome.php">Go to dashboard</a></li>
                                						<li role="separator" class="divider"></li>
                                						<li><a href="/logout.php">Logout</a></li>
                                						<?php
                                					}
                                					?> 
                                					<!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>-->

                                					<?php if($_COOKIE['u_t']==''){?>

                                						<li <?php if(strstr($_SERVER['PHP_SELF'],'profile.php')!=''){?> class="active"<?php }?>><a href="/profile.php">My Profile</a></li>

                                					<?php }?>

                                                    <?php if($_COOKIE['u_t']==''){?>
                                						<li <?php if(strstr($_SERVER['PHP_SELF'],'my-saved-articles.php')!=''){?> class="active"<?php }?>><a href="/my-saved-articles.php">My Saved Items</a></li>
                                					<?php }?>
                                					<?php if($_COOKIE['u_t']==''){?>
                                						<li <?php if(strstr($_SERVER['PHP_SELF'],'user_activity.php')!=''){?> class="active"<?php }?>><a href="/user_activity.php">My Activity</a></li>
                                					<?php }?>


                                				<!--	<?php if($_COOKIE['u_t']==''){?>
                                						<li><a href="/my-transactions.php">My Transactions</a></li>


                                						<li <?php if(strstr($_SERVER['PHP_SELF'],'editidea.php')!=''){?> class="active"<?php }?>><a href="/editidea.php">My Impact Ideas</a></li> 

														<li <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><a href="/my-friends.php">My Network</a></li>-->
                                					<?php }?>
                     
                                					<li role="separator" class="divider"></li>
                                					<li><a href="/logout.php">Logout</a></li>
                                				</ul>
                                			</li>  
                                			<li style="width: 25px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#777;border-right: 1px solid #e5e5e5;"></span></li> 
                                			
                                           <!--
                                			<li class="show notifications_n hidden visible-lg visible-md"><a href="/impact-labs.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active"<?php }?>><i class="fa fa-2x fa-flask"></i><span class="hidden-xs">Impact Lab</span></a>
                                			</li> -->
											

<!--
                                			<li class="show dropdown hidden visible-lg visible-md"><a href="/impact-labs.php" class="dropdown-toggle" data-toggle="dropdown" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active "<?php }?>><i class="fa fa-2x fa-building"></i><span class="hidden-xs">Organizations</span><span class="caret" style="top: 25px;position: absolute;right: 34px;"></span></a>
                                				<ul class="dropdown-menu">
                                					<li><a href="/employers.php" style="color:grey" >Solutions for businesses</a></li>
                                				</ul>
                                			</li> -->


                                			<!--

                                			<li class="show notifications_n dropdown hidden"><a href="/impact-labs.php" class="dropdown-toggle" data-toggle="dropdown" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active "<?php }?>><i class="fa fa-bolt"></i><span class="hidden-xs">Organizations</span></a>
                                				<ul class="dropdown-menu">
                                					<li><a href="/for-brands.php" style="color:grey" >Solutions for businesses</a></li>
                                					<li><a href="/for-campuses.php" style="color:grey" >Solutions for campuses</a></li>
                                					<li><a href="/for-ngos.php" style="color:grey" >Solutions for NGOs</a></li>
                                					
                                				</ul>
                                			</li>  -->


                                		</ul>
                                	<?php } else{?>                     
                                		<li class="show"><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="i login"></i> <span class="hidden-xs">Login</span></a></li>
                                		<li style="width: 25px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#777;border-right: 1px solid #e5e5e5;"></span></li> 

                                			<!--
                                			<li class="show notifications_n hidden visible-lg visible-md"><a href="/impact-labs.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active"<?php }?>><i class="fa fa-2x fa-flask"></i><span class="hidden-xs">Impact Lab</span></a>
                                			</li> 

                                			<li class="show dropdown hidden visible-lg visible-md"><a href="/impact-labs.php" class="dropdown-toggle" data-toggle="dropdown" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active "<?php }?>><i class="fa fa-2x fa-building"></i><span class="hidden-xs">Organizations</span><span class="caret" style="top: 25px;position: absolute;right: 34px;"></span></a>
                                				<ul class="dropdown-menu">
                                					<li><a href="/for-brands.php" style="color:grey" >Brand solutions on purpose</a></li>
                                					<li><a href="/for-campuses.php" style="color:grey" >Solutions for campuses</a></li>
                                					<li><a href="/for-ngos.php" style="color:grey" >Solutions for NGOs</a></li>
                                					
                                				</ul>
                                			</li> 

                                			<li class="show notifications_n dropdown hidden"><a href="/impact-labs.php" class="dropdown-toggle" data-toggle="dropdown" <?php if(strstr($_SERVER['PHP_SELF'],'impact-labs.php')!=''){?> class="active "<?php }?>><i class="fa fa-bolt"></i><span class="hidden-xs">Organizations</span></a>
                                				<ul class="dropdown-menu">
                                					<li><a href="/for-brands.php" style="color:grey" >Brand solutions on purpose</a></li>
                                					<li><a href="/for-campuses.php" style="color:grey" >Solutions for campuses</a></li>
                                					<li><a href="/for-ngos.php" style="color:grey" >Solutions for NGOs</a></li>
                                					<li><a href="/csr.php" style="color:grey" >NGO projects</a></li>
                                				</ul>
                                			</li> 

                                		-->
                                		<!-- <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>-->
                                	<?php } }?> 
                                </ul>
                            </div>
                        </div>
      <!-- header end -->