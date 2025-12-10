<?php
include("conf.php");

require_once $strSiteAbsPath."classes/common/functions.php";
include_once("config.php");

include_once("includes/functions.php");
require_once ('libraries/Google/autoload.php');
if($_REQUEST['cid']!='') $_SESSION['causeid'] = $_REQUEST['cid'];
$objFunctions = new Functions();

if($_REQUEST['cid']!='' || $_SESSION['causeid']!='')
{
	$objRow = $objFunctions->getCause($_SESSION['causeid']);
	$amount = $objFunctions->getAmount($_SESSION['code']);
	$objRsCust = $objFunctions->customersbyCause($_SESSION['causeid']);
	
	//die($_SESSION['causeid']." ".$_SESSION['code']);
	
}
else
{
	header('Location: index.php');
}
/************* Google Plus********************************/

//incase of logout request, just unset the session var
if (isset($_GET['logout'])) {
  unset($_SESSION['access_token']);
}

/************************************************
  Make an API request on behalf of a user. In
  this case we need to have a valid OAuth 2.0
  token for the user, so we need to send them
  through a login flow. To do this we need some
  information from our API console project.
 ************************************************/
$client = new Google_Client();
$client->setClientId($client_id);
$client->setClientSecret($client_secret);
$client->setRedirectUri($redirect_uri);
$client->addScope("email");
$client->addScope("profile");

/************************************************
  When we create the service here, we pass the
  client to it. The client then queries the service
  for the required scopes, and uses that when
  generating the authentication URL later.
 ************************************************/
$service = new Google_Service_Oauth2($client);

/************************************************
  If we have a code back from the OAuth 2.0 flow,
  we need to exchange that with the authenticate()
  function. We store the resultant access token
  bundle in the session, and redirect to ourself.
*/
  
if (isset($_GET['code']) and $_GET['state']=='') {
	
  $client->authenticate($_GET['code']);
  $_SESSION['access_token'] = $client->getAccessToken();
  header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
  exit;
}

/************************************************
  If we have an access token, we can make
  requests, else we generate an authentication URL.
 ************************************************/
if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
  $client->setAccessToken($_SESSION['access_token']);
} else {
  $authUrl = $client->createAuthUrl();
}
//die('test123 '.$authUrl);
if(!isset($authUrl))
{
	
	$user = $service->userinfo->get(); //get user info 
//	die("select * from `tblcustomer1` where email='".$user->email."'");
	
	//print_r($user);
	//die();
	$c['code'] = $_SESSION['code'];
	$c['causeid'] = $_SESSION['causeid'];
	$c['email'] = $user->email;
	$c['name'] = $user->name;
	$c['gender'] = $user->gender;
	$c['picture'] = $user->picture;
	$c['thankyou'] = '1';
	$c['causename'] = $objRow->company_name;
	$c['amount'] = $amount;
	$uid = $objFunctions->insertCode($c);
	//die($uid." testing");
	if($uid){
	$_SESSION['userid']=$c;
	header('Location: /thankyou.php');
	}
	else
	{
	header('Location: /index.php?table=8');	
	}
	//die($firstname." ".$lastname);
	
	/*$cmdusr1=mysql_query("select * from google_users where google_email='".$user->email."'") or die(mysql_error());
	if(mysql_num_rows($cmdusr1) ==0){
	$sql="INSERT INTO google_users (google_id, google_name, google_email, google_link, google_picture_link) VALUES ('".$user->id."', '".$user->name."', '".$user->email."', '".$user->link."', '".$user->picture."')";
	mysql_query($sql) or die(mysql_error());	
	}
		
   	$_SESSION['ssoid'] = $id;
	$_SESSION['email'] = $user->email;
	$_SESSION['username'] = $user->name;
	*/
}


/************* Google Plus********************************/
 	
/************* Facebook ********************************/		
/*if($_SERVER['HTTP_REFERER']!=$_SERVER['PHP_SELF'] && $_SESSION['referer']=='')		
$_SESSION['referer'] = $_SERVER['HTTP_REFERER'];

else
$_SESSION['referer'] = 'http://ro.d2hshop.com:9999/bookshopmobile/';*/

if(!$fbuser){
	//die($_SERVER['HTTP_REFERER']);
	$fbuser = null;
	$loginUrl = $facebook->getLoginUrl(array('redirect_uri'=>$redirect_uri,'scope'=>$fbPermissions,'fb'=>'1'));
	$output = '<a href="'.$loginUrl.'"><img src="images/fb_login.png"></a>'; 	
	//die('test '.$loginUrl);
}
elseif($fbuser && $_POST['email']==''){
	//die('testing123');
	$user_profile = $facebook->api('/me?fields=id,first_name,last_name,email,gender,locale,picture');
	$user = new Users();
	/*if($user_profile['first_name']=='Abhi')
	{
		print_r($user_profile);
		die();
	}
*/	
		if($user_profile['email']=='') 
		{
			$error="There is some problem occured with facebook. Kindly try again.";
		}
		else{
				$id = $user->checkUser('facebook',$user_profile['id'],$user_profile['first_name'],$user_profile['last_name'],$user_profile['email'],$user_profile['gender'],$user_profile['locale'],$user_profile['picture']['data']['url']);
				if(!empty($id)){
					
					
					$c['code'] = $_SESSION['code'];
	$c['causeid'] = $_SESSION['causeid'];
	$c['email'] = $user_profile['email'];
	$c['name'] = $user_profile['first_name']." ".$user_profile['last_name'];
	$c['gender'] = $user_profile['gender'];
	$c['picture'] = $user_profile['picture']['data']['url'];
	$c['thankyou'] = '1';
	$c['causename'] = $objRow->company_name;
	$c['amount'] = $amount;
	$uid = $objFunctions->insertCode($c);
	if($uid){
	$_SESSION['userid']=$c;
	header('Location: /thankyou.php');
	}
	else
	{
	header('Location: /index.php?table=8');	
	}
	
				}
		}
	}



?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php //include("header.php")?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <div class="text-center">
                <div class="causes-logo m-b-10"><img src="<?=$strUploadUrl.$objRow->logo?>"></div>
                <h2 class="text-white m-t-0 m-b-15"><?php echo($objRow->company_name);?></h2>
                <?php $category = $objFunctions->getCategoryName($objRow->category)?>
                <!--<p class="text-white"><strong>Category:</strong> <?=$category?></p>-->
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-lg-12 p-t-20">
                <h5 class="text-center medium-font">Please confirm your selection with one click</h5>
               <!-- <div class="col-md-4 col-md-offset-4 p-t-20">
                <form name="user" method="post">
                <input type="hidden" id="causeid1" name="causeid" value="<?php //echo($objRow->vendor_id);?>" >
                <input type="hidden" id="code2" name="code2" value="<?php //echo($_SESSION['code']);?>" >
                    <div class="input-group">
                        <input type="text" class="form-control"  name="email" id="email" placeholder="Enter your Email Id">
                        <span class="input-group-btn">
                            <button class="btn btn-success" name="loginsave" id="loginsave" type="button">Go!</button>
                        </span>
                    </div>
                    </form>
                </div>
                <div class="clearfix"></div>
                <div class="or text-center m-t-20 m-b-20">OR</div>-->
                <ul class="social-login list-inline text-center">
                    <li><a href="<?=$loginUrl?>" class="facebook text-white"><span class="icon"><i class="i-facebook"></i></span> Sign In with Facebook</a></li>
                    <li><a href="/linkedin_login.php" class="linkedin text-white"><span class="icon"><i class="i-linkedin"></i></span> Sign In with Linkedin</a></li>
                    <li><?php if (isset($authUrl)){ ?><a href="<?=$authUrl?>" class="google text-white"><span class="icon"><i class="i-google"></i></span> Sign In with Google+</a><?php }?></li>
                </ul>
                <small class="login-msg text-center">Your information is safe with us, we will not spam you</small>
                <div class="clearfix"></div>
                <h5 class="sub-heading text-center">People Participated to support</h5>
                <ul class="social-img">
                     <?php
				$i=1; 
				  $custno = mysqli_num_rows($objRsCust);
				   while($objRow1 = mysqli_fetch_object($objRsCust)){
					   if($i<$custno or $i<10){
						   if(is_array(getimagesize($strSiteUrl.$objRow1->image)))
						   $img = $strSiteUrl.$objRow1->image;
						   else
						   $img = "https://dummyimage.com/50x50/d4d2d4/b3b3b3.jpg&text=sociocharge";
					   ?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"></li>
                     <?php } else{?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"><span class="caption white-text text-center">100+</span></li>
                    <?php } 
					$i++;
					}?>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php //include("footer.php")?>
</body>
</html>