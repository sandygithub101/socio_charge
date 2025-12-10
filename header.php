<?PHP
//var_dump($_POST);echo "<br>"; 
if (isset($_REQUEST["table"]))
{
	$displaystr="";
	// var_dump($_REQUEST);
	if ($_REQUEST["table"]=="1")
	{
		require_once $strSiteAbsPath."classes/main/login.php";
		$objLogin = new User();
		$company_name=$_POST["company_name"];
		// var_dump($company_name);
		if ($_REQUEST["subject"]!=''){ 
			//require_once $strSiteAbsPath."classes/common/functions.php";
			//$objFunctions = new Functions(); 
			if ($_POST["captcha_code"] == $_SESSION["captcha_code"]) 
			{
				$cnt = $objLogin->_contact($_REQUEST);	
				if($cnt=='done'){
					header('Location: https://www.sociocharge.com/index_new.php?table=7');
					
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
			// 		header('Location: index_new.php?table=5');

			// 	}
			// 	elseif($st=='already'){
			// 		$displaystr="Already exist Email id!";
			// 		$class="error";
			// 	}
			// 	elseif($st=='notvalid'){
			// 		$displaystr="You have filled some wrong data. Kindly fill data properly!";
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
					header('Location: https://www.sociocharge.com/onboarding.php');
					// header('Location: https://www.sociocharge.com/index.php?table=5');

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
				header('Location: https://www.sociocharge.com/index_new.php?table=6');
				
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
		// print_r($_POST);			die;
			if($objLogin->_checkLogin($username, $password, $remember,$type)){
				$displaystr="Correct Username/Password!";
				//$_SESSION['username123'] = $username;
				//die($_COOKIE['mtwebLogin']);
				//die($_SESSION['username123']);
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
	// var_dump($_SESSION);exit();
		//require_once $strSiteAbsPath."classes/admin/login.php";
		//$objLogin = new User();
	$objFunctions->enableLogin($_COOKIE['scu']);
	header('Location: https://www.sociocharge.com/welcome.php');
}

if($_SESSION["username"]!='')
{
	$objFunctions->updOnline($_SESSION["uid"]);
}

$newnot = $objFunctions->newNotification();
$newmsg = $objFunctions->newMessage();
if($_COOKIE['scu']=='' && $_SESSION['username']=='' && $_REQUEST['testdemo']==''){
	?>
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
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<script src="https://accounts.google.com/gsi/client" async defer></script>
	<script src="//www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit"
    async defer></script> 
	<script>
 /*$(document).ready(function(){
	 $("#signin").click(function(e) {
        
		var email = $("#email").val();
		var pwd = $("#password").val();
		
        $.ajax({
            url: '/mylogin.php?email='+email+'&password='+pwd+'&type=login',
            type: 'POST',

            success: function (data) {
                //   alert(data)
				$("#email").val('');
				$("#password").val('');
                if(data=='success'){
					$("#logindiv").html("You have loggedin successfully.");
				}
				else
				{
					$("#logindiv").html("Either email id or password doesn't match.");
				}
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
	
	});
 
	*/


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
      appId      : '157276119468767', // FB App ID // udpated by Hemant on 22 december 2020
      cookie     : true,  // enable cookies to allow the server to access the session
      xfbml      : true,  // parse social plugins on this page
      version    : 'v9.0' // use graph api version 2.8 // changed by Hemant on 22 december 2020. from 3.0 to 9.0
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


// google login
function onSignIn(googleUser) {
	alert();
        // Useful data for your client-side scripts:
        var profile = googleUser.getBasicProfile();
        console.log("ID: " + profile.getId()); // Don't send this directly to your server!
        console.log('Full Name: ' + profile.getName());
        console.log('Given Name: ' + profile.getGivenName());
        console.log('Family Name: ' + profile.getFamilyName());
        console.log("Image URL: " + profile.getImageUrl());
        console.log("Email: " + profile.getEmail());

        // The ID token you need to pass to your backend:
        var id_token = googleUser.getAuthResponse().id_token;
        console.log("ID Token: " + id_token);
    }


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
		//	alert('fbid='+fbid+'&en='+en+'&em='+em+'&im='+im+'&fb=1'); 
			//pn = $("#image").attr('title');
		//	var im = document.getElementById("profileImage").setAttribute("src", "http://graph.facebook.com/" + response.id + "/picture?type=normal");
			//alert(fbid+" "+en+" "+em); 
			//pn = $("#image").attr('title');
			var im = im.replace(/&/g, "#");
			var dataString = 'fbid='+fbid+'&en='+en+'&em='+em+'&im='+im+'&fb=1';
			//var dataString = 'fbid='+fbid+'&en='+en+'&em='+em+'&fb=1';
			//	alert(dataString);
			$.ajax({
				type: "POST",
				url: "loginsave.php",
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
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<?php
}
if ($_REQUEST["table"]!=''){  
	?>

	<div class="alert alert_home alert-<?php echo($class)?>">
		<div class="alert_msg"><a href="#" class="close" data-dismiss="alert">&times;</a>
			<?php echo($displaystr)?></div>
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
						<img src="/img/avatar.png" alt="Avatar">
					</div>
					<h4 class="modal-title">Login to your account</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				</div>
				<div class="modal-body">
					<ul class="social-login list-inline text-center m-b-0" >
						<li><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span>Sign with Facebook</a>
						</li>
						<!-- <li><a href="#" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign with Linkedin</a></li>-->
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
                		<ul class="social-login list-inline m-b-0 buttonsSocil">
                			<li class="m-b-5"><a href="javascript:void(0);" onclick="fbLogin()" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span>Sign in via Facebook</a></li>
                			<li class="m-b-5"><a href="https://www.sociocharge.com/check_login.php?oauth_init=1" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span>Sign in via Linkedin</a></li> 

                			<!-- <li class="m-b-5"><a href="" id="googleOneTap" class="google text-white"><span class="icon"><i class="i-google"></i></span>Sign in via Google</a></li>  -->

                			<!-- <li class="m-b-0"><a href="javascript:void(0);" id='root' data-onsuccess="onSignIn" class="g-signin2"><span class="icon"></span>Sign in via Google</a></li> -->

                			<li class="m-b-0 hidden"><div id="g_id_onload" data-client_id="1059791304318-529ep20doavi9v2j41kebnpdf4heb76q.apps.googleusercontent.com" data-login_uri="https://www.sociocharge.com/check_google_login.php"></div>
                				<div class="g_id_signin" data-type="standard"></div>
                			</li>
                		</ul>
                        <!--<div class="checkbox m-t-0">
                            <label style="font-size: 13px;">
                              <input type="checkbox" checked> By signing in you agree to <a href="/terms-conditions.php">terms and conditions</a>
                            </label>
                        </div>-->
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
                      <!-- <div class="checkbox">
                        <label>
                          <input type="checkbox" id="terms1"> By signing in you agree to <a href="/terms-conditions.php">terms and conditions</a>
                        </label>
                    </div> -->
                    <p>By signing in you agree to <a href="/terms-conditions.php">terms and conditions</a></p>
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
                		<input type="password" name="password1" class="form-control" id="rpass" placeholder="Password" required="required"><div class="form"><label>
                		PWD must be 8-12 characters long with at least one number, one letter and one character from  !@#$%</label></div>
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
            <div class="modal-footer " id="stuLogin">
            	<div class="row p-b-0 p-t-0">
            		<div class="col-md-4 col-sm-4 col-xs-3 text-center">
            			<i class="icon icon-org"></i>
            		</div>
            		<div class="col-md-8 col-sm-8 col-xs-9">
            			<div class="modal-header p-0 p-b-10">
            				<h4 class="modal-title">If you are an organization</h4>
            			</div>
            			<div class="modal-body p-0">
            				<ul class="social-login social-login-org list-inline m-b-0" style="display:inline-flex!important;">
            					<!-- <li class='m-b-0'><a href="https://www.sociocharge.com/members/" class="office text-white"><span class="icon"><i class="i-office"></i></span>Click to Register</a></li> -->

            					<li class='m-b-0'><a style="margin-right: 10px!important;display: flex;justify-content: center;align-items: center;" href="https://www.sociocharge.com/members/" class="m-r-5 office text-white"><!-- <span class="icon"><i class="i-office"></i></span> -->Sign Up</a></li>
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
									<textarea class="form-control" rows="3" name="message" required="required" placeholder="Message"></textarea>
									<i class="icon-form i-message"></i>
								</div>
								<!-- <div class="form-group">
									<input class="form-control" placeholder="Captcha Code" required="required" name="captcha_code" type="text"><br>
									<img src="/captcha_code.php" />
								</div> -->
								<div class="form-group">
                                            <center><div id="captchaField"   name="g-recaptcha-response" class="g-recaptcha" data-rule="required" data-msg="Please Captcha"required  ></div></center>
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
<!--sidebar nav start-->
<div class="sidebar_nav_main" style="display: none;">
	<div class="sidebar_nav">
		<a href="javascript:void()" class="close_a"><i class="icon close_nav"></i></a>        
		<ul class="list-unstyled nav_link m-b-20 hidden-sm hidden-md hidden-lg">
			<li><a href="<?=$strSiteUrl?>">Home</a></li>
			<li><a href="<?=$strSiteUrl?>impact-lab.php">Impact Lab</a></li>
			<li><a href="<?=$strSiteUrl?>csr.php">CSR</a></li>
			<li><a href="<?=$strSiteUrl?>recycle-free.php">Recycle Free</a></li>
			<li><a href="/brands">Explore Brands</a></li>
			<li><a href="/causes">Explore NGOs</a></li>
			<li><a href="/blog/">Blog</a></li>
			<?php if($_COOKIE['u_t']==''){?>
				<li><!--<a href="#" data-toggle="modal" data-target="#applycode">APPLY CODE</a>--></li>
			<?php } else{?>
				<li><a href="/members/welcome.php" data-toggle="modal">Admin View</a></li>
			<?php }?>
		</ul>
		<hr class="m-b-20 hidden-sm hidden-md hidden-lg">
		<h4 class="nav_label">Business</h4>
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="<?=$strSiteUrl?>for-brands.php">For Brands</a></li>
			<li><a href="<?=$strSiteUrl?>for-ngos.php">For NGOs</a></li>
			<li><a href="<?=$strSiteUrl?>sdgs.php">SDGs</a></li>            
			<li><a href="<?=$strSiteUrl?>case-studies.php">Concept Case Studies</a></li>
		</ul>
		<hr class="m-b-20">
		<ul class="list-unstyled nav_link m-b-20">
			<li><a href="<?=$strSiteUrl?>about-us.php">About Us</a></li>
			<li><a href="<?=$strSiteUrl?>WIIFM.php">What's In It For Me</a></li>
			<li><a href="<?=$strSiteUrl?>leadership.php">Leadership</a></li>
			<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact us</a></li>
			<li><a href="<?=$strSiteUrl?>faq.php">FAQs</a></li>
			<li><a href="<?=$strSiteUrl?>terms-conditions.php">Terms & Conditions</a></li>
		</ul>        
		<!--<div class="tel"><a href="tel:+91-99532-79997">+91-99532-79997</a></div>-->
		<a href="mailto:connect@sociocharge.com" class="mail m-b-20">connect@sociocharge.com</a>
		<address>409, Tara Nagar, Dwarka,<br>New Delhi - 110078</address>
		<ul class="list-inline social_nav m-b-5">
			<li><a href="https://www.facebook.com/sociocharge/" rel="nofollow" target="_blank"><i class="icon i-facebook"></i></a></li>
			<li><a href="https://twitter.com/sociocharged" rel="nofollow" target="_blank"><i class="icon i-twitter"></i></a></li>
			<!--<li><a href="#"><i class="icon i-google-plus"></i></a></li>-->
			<li><a href="https://www.linkedin.com/company/sociocharge/" rel="nofollow" target="_blank"><i class="icon i-linkedin"></i></a></li>
		</ul>
		<p class="copy p-b-30"><small>Copyrights ©sociocharge 2018</small></p>
	</div>
</div>
<!--sidebar nav end-->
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
								<a href="javascript:void()" class="hamburger space">
									<span class="hamburger-inner"></span>
									<strong class="hidden-xs"></strong>
								</a>
								<a href="<?=$strSiteUrl?>">
									<img src="<?=$strImageUrl?>logo.svg" class="hidden-xs">
									<img src="<?=$strImageUrl?>m_logo.svg" class="hidden-sm hidden-md hidden-lg">
								</a>
							</div>
							<?php
							if($_REQUEST['testdemo']==''){
                    //if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!=''){
								if($_SESSION['username']!=''){
									if($_SESSION['img']!='') $uimg = $_SESSION['img'];
									else $uimg = '/upload/default-user.png';
									?>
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
									<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown search_drop">
										<li class="dropdown">
											<a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="search_head"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></a>

											<ul class="dropdown-menu p-b-10 search_drop_col">
												<form name="frmsearch" id="frmsearch" method="get" action="search.php">
													<li>
														<div class="input-group container p-b-10 p-t-15">
															<input type="text" name="keyword" id="keyword" class="form-control" placeholder="Search for...">
															<span class="input-group-btn">
																<button class="btn btn-success bold-font" type="button" id="submitBtn">SEARCH</button>
															</span>
														</div>
													</li>
												</form>
											</ul>

										</li>
									</ul>
									<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
										<li class="dropdown">
											<a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><img src="<?=$uimg?>" alt="..." class="img-circle user-img"> <span class="hidden-xs"><?=substr($_SESSION['name'],0,6)?></span> <span class="caret"></span></a>
											<ul class="dropdown-menu p-b-10 user-drop">
												<li <?php if(strstr($_SERVER['PHP_SELF'],'notifications.php')!=''){?> class="active"<?php }?>><a href="/notifications.php">Notifications <sup class="text-danger">(<?php echo($newnot);?>)</sup></a></li>
												<?php if($_COOKIE['u_t']==''){?>
													<li <?php if(strstr($_SERVER['PHP_SELF'],'myinbox.php')!=''){?> class="active"<?php }?>><a href="/myinbox.php">Messages <sup class="text-danger"><?php if($newmsg>0){echo("(".$newmsg.")");}?></sup></a></li>


													<li <?php if(strstr($_SERVER['PHP_SELF'],'create-product.php')!=''){?> class="active"<?php }?>><a href="/create-product.php">Give for free</a></li>
													<!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>-->

													<li><a href="/my-transactions.php">My Transactions</a></li>

													<li <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><a href="/my-friends.php">My Impact Network</a></li>
													<li <?php if(strstr($_SERVER['PHP_SELF'],'editidea.php')!=''){?> class="active"<?php }?>><a href="/editidea.php">My Impact Ideas</a></li>
													<li <?php if(strstr($_SERVER['PHP_SELF'],'profile.php')!=''){?> class="active"<?php }?>><a href="/profile.php">My Profile</a></li>
												<?php }?>
												<li role="separator" class="divider"></li>
												<li><a href="/logout.php"><i class="icon logout"></i> Logout</a></li>
											</ul>
										</li>
									</ul>
								<?php } else{?>
									<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
										<li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
										<!--<li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>-->
									</ul>
								<?php } }?>
								<nav class="navbar m-b-0 navbar_top hidden-xs">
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
													<li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?>class="active"<?php }?>>My Profile</a></li>
													<li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'editcause.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
													<li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contributed?</a></li>
                                   <!-- <li><a href="/blog/" target="_blank">Blog</a></li>
                                   	<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                   	<li><a href="/logout.php" class="apply-btn">LogOut</a></li>
                                   </ul>
                               <?php } else{?>
                               	<ul class="nav navbar-nav">
                               		<li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?>class="active"<?php }?>>Home</a></li>
                               		<li><a href="/impact-lab.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-lab.php')!=''){?>class="active"<?php }?>>Impact Lab</a></li>    
                               		<li><a href="/csr.php" <?php if(strstr($_SERVER['PHP_SELF'],'csr.php')!=''){?>class="active"<?php }?>>CSR</a></li>                                    
                               		<?php //if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!='' and $_REQUEST['testdemo']==''){?>
                               			<li><a href="/recycle-free.php" <?php if(strstr($_SERVER['PHP_SELF'],'recycle-free.php')!=''){?>class="active"<?php }?>>Recycle Free</a></li>
                               			<?php //}?>                                                                        
                               			<li><a href="/blog/" target="_blank">Blog</a></li>
                               			<?php if($_COOKIE['u_t']==''){?>
                               				<li><!--<a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a>--></li>
                               			<?php } else{?>
                               				<li><a href="/members/welcome.php" class="apply-btn" data-toggle="modal">Admin View</a></li>
                               			<?php }?>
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
       elseif(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){
       	?>
       	<div class="container">
       		<div class="banner_head">
       			<h1 class="text-white banner_heading m-t-0">Let's solve world's most pressing social & environmental challenges</h1>
       			<ul class="list-inline banner_btn">
       				<li><a href="/about-us.php" class="btn">What is it</a></li>
       				<li><a href="WIIFM.php" class="btn">What's in it for me</a></li>
       			</ul>
       		</div>
       	</div>
	<!--<div class="container p-t-5">
        <div class="row">
            <div class="col-md-6 col-xs-5 p-r-0">
                <p class="date-time text-white text-shadow"><?=date('d/m/Y')?> <span><i class="icon i-clock-icon i-white"></i> <?=date('h:i A')?></span></p>
            </div>
            <div class="col-md-6 col-xs-7 text-right">
                <p class="text-shadow text-white socio-equ m-b-0">1 Socio is equivalent to 1 INR</p>
            </div>
        </div>
    </div>
    <div class="container banner-widget">
        <div class="row">
            <div class="text-center counter-widget">
                <i class="icon i-brands-participated i-white text-shadow"></i>
                <div class="counter text-shadow"><?=$objFunctions->noSocios('vendor')?></div>
                <p>Brands Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-people-participated i-white text-shadow"></i>
                <div class="counter text-shadow"><?=$objFunctions->noSocios('customer')?></div>
                <p>People Participated</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-causes-benefited i-white text-shadow"></i>
                <div class="counter text-shadow"><?=$objFunctions->noSocios('cause_benefit')?></div>
                <p>Causes Benefited</p>
            </div>
            <div class="text-center counter-widget">
                <i class="icon i-socios-committed i-white text-shadow"></i>
                <div class="counter text-shadow"><?=$objFunctions->noSocios('cause')?></div>
                <p class="text-shadow">Socios Contributed</p>
            </div>
        </div>
    </div>-->
    <!--<div class="container-fluid note-info">
        <div class="row">
            <div class="container">
                <p class="text-shadow text-center">Helping solve world's most pressing social & environmental issues<a href="/WIIFM.php" class="btn btn-strip btn-xs m_btn_strip">Find More</a></p>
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
							<a href="javascript:void()" class="hamburger space">
								<span class="hamburger-inner"></span>
								<strong class="hidden-xs"></strong>
							</a>
							<a href="<?=$strSiteUrl?>">
								<img src="<?=$strImageUrl?>logo.svg" class="hidden-xs">
								<img src="<?=$strImageUrl?>m_logo.svg" class="hidden-sm hidden-md hidden-lg">
							</a>
						</div>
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
						<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown search_drop">
							<li class="dropdown">
								<a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="search_head"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></a>
								<ul class="dropdown-menu p-b-10 search_drop_col">
									<form name="frmsearch" id="frmsearch" method="get" action="search.php">
										<li>
											<div class="input-group container p-b-10 p-t-15">
												<input type="text" name="keyword" id="keyword" class="form-control" placeholder="Search for...">
												<span class="input-group-btn">
													<button class="btn btn-success bold-font" type="button" id="submitBtn">SEARCH</button>
												</span>
											</div>
										</li></form>
									</ul>
								</li>
							</ul>
							<?php
							if($_REQUEST['testdemo']==''){
                   // if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!=''){
								if($_SESSION['username']!=''){
									if($_SESSION['img']!='') $uimg = $_SESSION['img'];
									else $uimg = '/upload/default-user.png';
									?>
									<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
										<li class="dropdown">
											<a href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><img src="<?=$uimg?>" alt="..." class="img-circle user-img"> <span class="hidden-xs"><?=substr($_SESSION['name'],0,6)?></span> <span class="caret"></span></a>
											<ul class="dropdown-menu p-b-10 user-drop">
												<li <?php if(strstr($_SERVER['PHP_SELF'],'myinbox.php')!=''){?> class="active"<?php }?>><a href="/myinbox.php">Messages <sup class="text-danger"><?php if($newmsg>0){echo("(".$newmsg.")");}?></sup></a></li>
												<li <?php if(strstr($_SERVER['PHP_SELF'],'notifications.php')!=''){?> class="active"<?php }?>><a href="/notifications.php">Notifications <sup class="text-danger">(<?php echo($newnot);?>)</sup></a></li>
												<li <?php if(strstr($_SERVER['PHP_SELF'],'create-product.php')!=''){?> class="active"<?php }?>><a href="/create-product.php">Give for free</a></li>
												<!--<li><a href="#">Earn Socios <sup class="text-success">Coming soon!</sup></a></li>-->
												<?php if($_COOKIE['u_t']==''){?>
													<li><a href="/my-transactions.php">My Transactions</a></li>
												<?php }?>
												<li <?php if(strstr($_SERVER['PHP_SELF'],'my-friends.php')!=''){?> class="active"<?php }?>><a href="/my-friends.php">My Impact Network</a></li>
												<li <?php if(strstr($_SERVER['PHP_SELF'],'editidea.php')!=''){?> class="active"<?php }?>><a href="/editidea.php">My Impact Ideas</a></li>
												<?php if($_COOKIE['u_t']==''){?>
													<li <?php if(strstr($_SERVER['PHP_SELF'],'profile.php')!=''){?> class="active"<?php }?>><a href="/profile.php">My Profile</a></li>
												<?php }?>
												<li role="separator" class="divider"></li>
												<li><a href="/logout.php"><i class="icon logout"></i> Logout</a></li>
											</ul>
										</li>
									</ul>
								<?php } else{?>
									<ul class="list-inline pull-right login m-t-0 m-b-0 home-dropdown login-drop">
										<li><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action"><i class="icon i-login i-white"></i> Login</a></li>
										<!-- <li><a href="#javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="register-action">Register</a></li>-->
									</ul>
								<?php } }?>
								<nav class="navbar m-b-0 navbar_top hidden-xs">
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
													<li><a href="<?php echo('/cause/'.str_replace(" ","-",$objRow1->company_name)."-".$_SESSION['uid']."-".$objRow1->vendor_id.'')?>" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?>class="active"<?php }?>>My Profile</a></li>
													<li><a href="/editcause.php" <?php if(strstr($_SERVER['PHP_SELF'],'editcause.php')!=''){?>class="active"<?php }?>>Edit Profile</a></li>
													<li><a href="#" <?php if(strstr($_SERVER['PHP_SELF'],'about-us.php')!=''){?>class="active"<?php }?>>Who Contributed?</a></li>
                                   <!-- <li><a href="/blog/" target="_blank">Blog</a></li>
                                   	<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                                   	<li><a href="/logout.php" class="apply-btn">LogOut</a></li>
                                   </ul>
                               <?php } else{?>
                               	<ul class="nav navbar-nav">
                               		<li><a href="<?=$strSiteUrl?>" <?php if(strstr($_SERVER['PHP_SELF'],'welcome.php')!=''){?>class="active"<?php }?>>Home</a></li>
                               		<li><a href="/impact-lab.php" <?php if(strstr($_SERVER['PHP_SELF'],'impact-lab.php')!=''){?>class="active"<?php }?>>Impact Lab</a></li>
                               		<li><a href="/csr.php" <?php if(strstr($_SERVER['PHP_SELF'],'csr.php')!=''){?>class="active"<?php }?>>CSR</a></li>
                               		<?php //if($_SESSION['type']!='cause' and $_SESSION['type']!='brand' and $_SESSION['username']!='' and $_REQUEST['testdemo']==''){?>
                               			<li><a href="/recycle-free.php" <?php if(strstr($_SERVER['PHP_SELF'],'recycle-free.php')!=''){?>class="active"<?php }?>>Recycle Free</a></li>
                               			<?php //}?>
                               			<li><a href="/blog/" target="_blank">Blog</a></li>
                               			<!--<li><a href="#" data-toggle="modal" data-target="#contactUs">Contact Us</a></li>-->
                               			<?php if($_COOKIE['u_t']==''){?>
                               				<li><!--<a href="#" class="apply-btn" data-toggle="modal" data-target="#applycode">APPLY CODE</a>--></li>
                               			<?php } else{?>
                               				<li><a href="/members/welcome.php" class="apply-btn" data-toggle="modal">Admin View</a></li>
                               			<?php }?>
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