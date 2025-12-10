<?php
require_once 'conf.php';
require_once $strSiteAbsPath."classes/common/functions.php";
require_once 'linkedin/User.class.php'; 
require_once 'google/google-api/vendor/autoload.php';
$authUrl = $output = ''; 
// Creating new google client instance
$clientGoogle = new Google_Client();

// Enter your Client ID
$clientGoogle->setClientId('1059791304318-3sje2q2ohlimjnkeif4uu1kleec9v9mh.apps.googleusercontent.com');
// Enter your Client Secrect
$clientGoogle->setClientSecret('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');
// Enter the Redirect URL
$clientGoogle->setRedirectUri('https://www.sociocharge.com/check_login.php');
$clientGoogle->addScope("email");
$clientGoogle->addScope("profile");

if(isset($_SESSION['oauth_status']) && $_SESSION['oauth_status'] == 'verified' && !empty($_SESSION['userData'])){
    $userData = $_SESSION['userData'];
    var_dump($userData);
    if(!empty($userData)){
        $tmpQueryValue["fbid"] = $userData['fbid'];
            $tmpQueryValue["fname"] = $userData['cust_name'];
            $tmpQueryValue["email"] = $userData['email'];
            $tmpQueryValue["password"] = md5($objFunctions->randCodeNum(8));
            $tmpQueryValue["mobile"] = '1111111111';
            $tmpQueryValue["sub_type"] = '0';
            $tmpQueryValue["user_type"] = 'Facebook';
            $tmpQueryValue["user_pic"] = $userData['image'];
            //if($tmpQueryValue["email"]=='abhishek.twinkle@gmail.com') {print_r($tmpQueryValue); die();}
            // $objFunctions->checkLogin($tmpQueryValue);
                $url = "/onboarding.php";
                header('Location: https://www.sociocharge.com/onboarding.php');
        // $output  = '<h2>LinkedIn Profile Details</h2>';
        // $output .= '<div class="ac-data">';
        // $output .= '<img src="'.$userData['image'].'"/>';
        // $output .= '<p><b>LinkedIn ID:</b> '.$userData['oauth_uid'].'</p>';
        // $output .= '<p><b>Name:</b> '.$userData['cust_name'].'</p>';
        // $output .= '<p><b>Email:</b> '.$userData['email'].'</p>';
        // $output .= '<p><b>Logout from</b> <a href="linkedin/logout.php">LinkedIn</a></p>';
        // $output .= '</div>';
    }
}elseif((isset($_GET["oauth_init"]) && $_GET["oauth_init"] == 1) || (isset($_GET['oauth_token']) && isset($_GET['oauth_verifier'])) || (isset($_GET['code']) && isset($_GET['state']))){
    $client = new oauth_client_class;
    
    $client->client_id = LIN_CLIENT_ID;
    $client->client_secret = LIN_CLIENT_SECRET;
    $client->redirect_uri = LIN_REDIRECT_URL;
    $client->scope = LIN_SCOPE;
    $client->debug = 1;
    $client->debug_http = 1;
    $application_line = __LINE__;
    if(strlen($client->client_id) == 0 || strlen($client->client_secret) == 0){
        echo "Problem";
        die();
    }
    
    // If authentication returns success
    if($success = $client->Initialize()){
         echo LIN_CLIENT_ID;
        if(($success = $client->Process())){
            if(strlen($client->authorization_error)){
                $client->error = $client->authorization_error;
                $success = false;
            }elseif(strlen($client->access_token)){
                $success = $client->CallAPI(
                    'https://api.linkedin.com/v2/me?projection=(id,firstName,lastName,profilePicture(displayImage~:playableStreams))', 
                    'GET', array(
                        'format'=>'json'
                    ), array('FailOnAccessError'=>true), $userInfo);
                $emailRes = $client->CallAPI(
                    'https://api.linkedin.com/v2/emailAddress?q=members&projection=(elements*(handle~))', 
                    'GET', array(
                        'format'=>'json'
                    ), array('FailOnAccessError'=>true), $userEmail);
            }
        }
        $success = $client->Finalize($success);
    }
    
    if($client->exit) exit;
    
    if(strlen($client->authorization_error)){
        $client->error = $client->authorization_error;
        $success = false;
    }
    
    if($success){
        $user = new User();
        $inUserData = array();
        $inUserData['oauth_uid']  = !empty($userInfo->id)?$userInfo->id:'';
        $inUserData['first_name'] = !empty($userInfo->firstName->localized->en_US)?$userInfo->firstName->localized->en_US:'';
        $inUserData['last_name']  = !empty($userInfo->lastName->localized->en_US)?$userInfo->lastName->localized->en_US:'';
        $inUserData['email']      = !empty($userEmail->elements[0]->{'handle~'}->emailAddress)?$userEmail->elements[0]->{'handle~'}->emailAddress:'';
        $inUserData['picture']    = !empty($userInfo->profilePicture->{'displayImage~'}->elements[0]->identifiers[0]->identifier)?$userInfo->profilePicture->{'displayImage~'}->elements[0]->identifiers[0]->identifier:'';
        $inUserData['link']       = 'https://www.linkedin.com/';

        $inUserData['oauth_provider'] = 'linkedin';

        $fullname = $inUserData['first_name'].' '.$inUserData['last_name'];
            $tmpQueryValue["fbid"] = $inUserData['oauth_uid'];
            $tmpQueryValue["fname"] = $fullname;
            $tmpQueryValue["email"] = $inUserData['email'];
            $tmpQueryValue["password"] = md5($objFunctions->randCodeNum(8));
            $tmpQueryValue["mobile"] = '1111111111';
            $tmpQueryValue["sub_type"] = '0';
            $tmpQueryValue["user_type"] = 'Facebook';
            $tmpQueryValue["login_via"] = 'Linkedin';
            $tmpQueryValue["user_pic"] = $inUserData['picture'];
            //if($tmpQueryValue["email"]=='abhishek.twinkle@gmail.com') {print_r($tmpQueryValue); die();}
           $objFunctions->checkLogin($tmpQueryValue);


        $userData = $user->checkUser($inUserData);
        
        
        $_SESSION['userData'] = $userData;
        $_SESSION['oauth_status'] = 'verified';
        
        
        header('Location: https://www.sociocharge.com/check_login.php');
    }else{
         $output = 'error'.HtmlSpecialChars($client->error);
         var_dump($output);
    }
}elseif(isset($_GET["oauth_problem"]) && $_GET["oauth_problem"] <> ""){
    $output = $_GET["oauth_problem"];
}else{
    $authUrl = '?oauth_init=1';
    // var_dump($authUrl);
    $output = '<a href="?oauth_init=1"><img src="linkedin/images/linkedin-sign-in-btn.png"></a>';
}

// if(isset($_GET['code'])){
//  // var_dump($_GET['code']);exit();
//         $token = $clientGoogle->fetchAccessTokenWithAuthCode($_GET['code']);
//         // var_dump($token);exit();
//         $clientGoogle->setAccessToken($token['access_token']);

//     // getting profile information
//         $google_oauth = new Google_Service_Oauth2($clientGoogle);
//         $google_account_info = $google_oauth->userinfo->get();
//         // $userData = $user->checkUser($inUserData);
//     // showing profile info
//         echo "<pre>";
//         print_r($google_account_info);
//         ?>
<!-- //         <a class="login-btn btn btn-danger" href="google/logout.php">logout</a> -->
//         <?php
//     }

?> 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Social Login</title>
    <style type="text/css">
        #main_box {
            height: 400px;
            border: 1px solid #b7b3b3;
            padding: 45px;
            box-shadow: 4px 4px 8px 2px gray;
        }

        #or_option{
            margin-left: 52px;
        }

        #row_button{
            margin-left: 52px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="in-box">        
       
    </div>
            <div class="col-md-3"></div>
            <div class="col-md-6" id="main_box">
                <div class="row">
                    <div class="col-md-6">
                        <label>Email ID</label>
                        <input type="email" name="login_email" class="form-control" placeholder="xyz@gmail.com" id="login_email">
                    </div>
                    <div class="col-md-6">
                        <label>Password</label>
                        <input type="password" name="login_password" class="form-control" placeholder="*********" id="login_password">
                    </div>
                </div>
                <div class="row mt-5" id="or_option">
                    <div class="col-md-5"><hr></div>OR<div class="col-md-5"><hr></div>
                </div>
                <div class="row" id="row_button">
                    <div class="col-md-5"><a class="login-btn btn btn-danger" href="<?php echo $clientGoogle->createAuthUrl(); ?>">Login With Google</a></div>
                    <div class="col-md-5"> <?php 
                    // var_dump($userData);
                     echo $output; ?></div>
                </div>




            </div>
            <div class="col-md-3"></div>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>