<?php
require_once("conf.php");
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
require_once $strSiteAbsPath."classes/common/functions.php";
// var_dump($_SESSION);
$objUiProducts = new UiProducts();
$objDropdown  = new Dropdown();
$objFunction  = new Functions();
$page='home';
$n=10;
if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
{
    $objFunctions->enableLogin();
}
if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
{
    header('Location: '.$strSiteUrl);
}

$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
// var_dump($_COOKIE);
// var_dump($_SESSION);
// var_dump($_SESSION);
if($_SESSION['uid']!='')
{

    $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
    // var_dump($userdetail);
    // if($_SESSION['type'] == 'brand'){
    //     $totalcont = $objFunctions->sociobyBrand($_SESSION['uid']); 
    // }else{
    //     $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']); 
    // }

    $totalProblemUser = $objFunctions->getTotalProblemUser($_SESSION['uid']);
}
if($userdetail->image!='')
{
    $user_img = "https://www.sociocharge.com/".$userdetail->image;
}
else
{
    $user_img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
}

if($userdetail->utype=='vendor')
{ 
    $bid = $objFunctions->getBrand($userdetail->uvid);
    $profile = "/brand/".str_replace(" ","-",$bid->company_name)."-".$userdetail->uvid;
    $totalcont = $objFunctions->sociosContribute($userdetail->uvid,'vendor_id');
    $wallBal = $bid->wallet_balance;
}
else if($userdetail->utype =='cause')
{
    $bid = $objFunctions->getCause($userdetail->uvid);
    $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid; 
    $totalcont = $objFunctions->sociosContribute($userdetail->uvid,'cause');
    if($totalcont=='') {
        $totalcont=0;
    }
    $wallBal = 0;
}
else
{
    $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
    $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
    $wallBal = $userdetail->wallet_socios;
}
if($totalcont=='')
{
  $totalcont =0;
}

if(empty($wallBal)){
    $wallBal = 0;
}

$p=8; 
    // var_dump($user_img);
    // var_dump($profile);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2aa301">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Career network for students & recent graduates.</title>
    <style>
        .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:999;}
        .loading-logo{width:250px;}
        .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
        .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
        @keyframes bluebar{50%{left:96px;}}     
    </style>
    <meta name="keywords" content="Talent network, Students, Jobs, Internships, Freshers, Graduates, Hiring, Problem solving, SDGs, Sustainable Development Goals" />
    <meta name="description" content="A new age college-career network for Gen Z talent." />
    <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
    <meta property="og:title" content="A new age college-career network for Gen Z talent.">
    <meta property="og:type" content="article">
    <meta property="og:description" content="A new age college-career network for Gen Z talent.">
    <meta property="og:site_name" content="sociocharge.com">
    <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
    <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">      
    <meta property="fb:app_id" content="167536923942731" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@sociocharge.com" />
    <meta property="twitter:url" content="https://www.sociocharge.com/" />
    <meta property="twitter:title" content=" A new age college-career network for Gen Z talent." />
    <meta property="twitter:description" content=" A new age college-career network for Gen Z talent."/>
    <meta property="twitter:image" content=" https://www.sociocharge.com/img/og-logo.jpeg" />      
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- <link href="css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- <link href="css/icons-home.css" rel="stylesheet"> -->
    <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
    <link rel="stylesheet/less" type="text/css" href="less/styles.less" />        
    <link href="css/default.css" rel="stylesheet">
    <link href="css/home_new.css" rel="stylesheet">
    <!--TZi Bootstrap Optional theme -->
   <!--  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" 
    integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous"> -->
    <link href='lib/jquery.mentiony.css' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/css/jquery.atwho.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
    rel="stylesheet">
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-76506125-1');
    </script>
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>
<body>
  <style type="text/css">
    .btn-group-justified .dropdown-menu {
        left: auto
    }
    :focus-visible {
        outline: none;
    }
    .btn:focus, .btn.focus{
        /*color: #fff!important;*/
        text-decoration: none!important;
        outline: none!important;
    }
    .contentEditBtn{
        border-radius: 40px;
        background-color: transparent;
        border: 1px solid #777;
        padding-left: 1.2rem !important;
        padding-right: 1.2rem !important;
        font-size: 1.4rem;
        padding: .2rem .8rem;
        padding-right: 0.8rem;
        padding-left: 0.8rem;
        line-height: 2rem;
    }
   /* @media only screen and (max-width: 600px) {
      .saveProblem{
        display: none!important;
    }
}*/

.imageThumb {
  max-height: 75px;
  border: 2px solid;
  padding: 1px;
  cursor: pointer;
}
.pip {
  display: inline-block;
  margin: 10px 10px 0 0;
}
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}
</style> 
<style>
    .footer_sticky {
      z-index: 1333;
  }

  .footer_sticky ul li {
      z-index: 1333;
  }
  .footer_sticky ul li a.main_icon {
      z-index: 1333;
  }
  .footer_sticky ul {
      z-index: 1333;
  }
  .swal-button{
    background-color: #33cc00!important;
}
.commentHamburgIcon{
    position: absolute;
    top: 0;
    right: 15px;
}
.comnt-box-outer{
    max-height:500px;
    overflow:hidden;
}
.post-content-detail{
    padding-right: 18px!important;padding-left: 18px!important;
}
.comnt-box-border{
    max-height:500px;
    overflow:auto;
}
.btn-sociocharge{
    background-color:#33cc00;
    color: white; 
    font-weight: bold;
    border-radius: 7px;
    width: auto; 
}
.removeTagPreDefined ,.removeTagUserDefined , .insertTag{
    color:#fff;
    padding:5px;
    margin-left:5px;
    border-left:1px solid #f2eaea54;
    width: 25px;
    display: inline-block;
    text-align:center;
}

.tagSuggest{
    display:inline-block;
    margin:5px; 
}
.header-fluid{
    z-index: 999;
}
.post__author-name{
    font-size:14px;
    font-weight:bolder;
}
.form-horizontal .control-label{
    font-size:12px;
    padding-top: 0px;
}
#problemTypeShow{
    font-size:13.5px;
    font-weight: lighter;
}
.showPostProblemProfilePic{
    width:48px;height:48px; border-radius:48px;
}
            /*.comnt-box{
            display: none;
            }*/
            a.disabled {
                pointer-events: none;
                cursor: default;
            }
            .image-area {
                position: relative;
                width: 50%;
                /*background: #333;*/
            }
            .image-area img{
                max-width: 100%;
                height: auto;
            }
            .remove-image {
                display: none;
                position: absolute;
                top: -35px;
                right: -5px;
                border-radius: 10em;
                padding: 4px 6px 3px;
                text-decoration: none;
                font: 700 21px/20px sans-serif;
                background: #555;
                /*border: 3px solid #fff;*/
                color: #FFF;
                box-shadow: 0 2px 6px rgba(0,0,0,0.5), inset 0 2px 4px rgba(0,0,0,0.3);
                text-shadow: 0 1px 2px rgba(0,0,0,0.5);
                -webkit-transition: background 0.5s;
                transition: background 0.5s;
            }
            .remove-image:hover {
                background: #E54E4E; 
            }
            .remove-image:active {
                background: #E54E4E; 
            }
            
            .reply-problem-button{
                display: inline-block;
                text-align: center;
                user-select: none;
                line-height: 1.5;
                position: absolute;
                padding: 0.6rem 1.1rem;
                font-size: 1.3rem;
                border-radius: .3rem;
                right: 0; 
                cursor: pointer;
            }
            .mention-area .highlight a.mentiony-link{
                background: transparent!important;
                font-weight: bold!important;
                color: #464444!important;
            }
            .border-bottom{
                border-bottom: 1px solid #e6ecf5;
            }
            
            .border-top{
                border-top: 1px solid #e6ecf5;
                border-bottom: none!important;
            }
            .solve-btn{
                background-color: #33cc00!important;
                color: #fff!important;
            }
            .solve-btn:hover, .solve-btn:focus, .solve-btn.focus {
                color: #fff!important;
                text-decoration: none!important;
                background-color: #33cc00!important;
            }
            .socioGreen{
                color: #33cc00;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                background-color: #33cc00!important;
                color: #fff!important;
                border-right: 1px solid #33cc00!important;
                font-size: 13px!important;
                width: 25px!important;
            } 
            .select2-container--default .select2-selection--multiple .select2-selection__choice {
                background-color: #33cc00!important;
                border: 1px solid #33cc00!important;
                border-radius: 5px!important;
                height: 20px!important;
                font-size: 12px!important;
                color: #fff!important;
                padding: 0px!important;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
                padding-left: 25px!important;
            }
            .select2-container{
                z-index:999999999 !important;
            } 
            .atwho-view{
                z-index: 111101111 !important;
            }
            #nom_equipe{
                margin-top: 10px;
            }
            #relevant_tags_user_defined_display{
                margin-right: 10px;
            }
            #nom_equipe_rel_tags_edit{
                margin-top: 10px;
            }
            #nom_equipe > span{
                border: 1px;
                border: 1px solid #33cc00;
                padding: 7px;
                border-radius: 5px;
                background-color: #33cc00;
                color: #fff;
            }
            #relevant_tags_user_defined_display > span{
                border: 1px;
                border: 1px solid #33cc00;
                padding: 7px;
                border-radius: 5px;
                background-color: #33cc00;
                color: #fff;
            }
            #nom_equipe_rel_tags_edit > span > span{
                border: 1px;
                border: 1px solid #33cc00;
                padding: 7px;
                border-radius: 5px;
                background-color: #33cc00;
                color: #fff;
            }

            .mentions-input {
                position: relative;
            }
            
            .mentions-input .input {
                overflow: hidden;
                position: relative;
            }
            
            .mentions-input .highlighter {
                position: absolute;
                left: 0;
                right: 0;
                color: transparent;
                overflow: hidden;
                border-style: solid;
                border-color: transparent;
            }
            
            .mentions-input .highlighter-content {
                position: relative;
            }
            
            .mentions-input .highlighter-content strong {
                font-weight: inherit;
                background-color: #a3bcea;
                display: inline;
                filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0);
            }
            
            [data-mention] {
                background-color: #a3bcea;
                filter: progid:DXImageTransform.Microsoft.Alpha(opacity=0);
            }
            
            .list-image{
                width: 25px;
                height: 25px;
                margin-right: 5px;
                padding: 5px; 
            }
            
            #textShareInput:hover{
                color:#666; 
            /*font-weight:bold;
            font-size: 15px;*/
            cursor:pointer;
            background-color: #ebebeb;
            border: 1px solid #666;
        }

            /*.saveProblem{
            text-align: right;
            }*/
            
            .textShareInput_outer{
                display: inline-block;
                width: 100%;
                height: 4rem;
                overflow: hidden;
                border-radius: 30px;  
            } 
            input:focus{
                outline: none;
            }
            .create-post-panel-body #textShareInput {  
                border-radius: 30px;
                text-align: left; 
                border: 1px solid #ebebeb;
                padding-left:20px;
            }
            
            .start-post{
                text-align:center;
            }
            
            .start-post a{
                text-decoration: none;
                color:grey;
            }
            .start-post a:hover{
                font-size: 100%;
                color:#42f71e;
            }
            span{
                font-size: 100%;

            }
            /*.start-post{
            float: left;
            padding: 15px; 
            }*/
            /*for dropdown DOWN*/
            .dropbtn {
                background-color:white;
                color: #666;
                padding: 4px;
                font-size: 16px;
                border:1px solid #ebebeb;
                cursor: pointer;
                border-radius: 30px;
                font-weight:bold;
                width: 125px;
            }
            
            .dropdown {
                position: relative;
                display: inline-block;
            }
            
            .dropdown-content {
                display: none;
                position: absolute;
                background-color: #f9f9f9;
                min-width: 160px;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                z-index: 1;
                border-radius: 20px;
            }
            
            .dropdown-content a {
                color: black;
                padding: 12px 16px;
                text-decoration: none;
                display: block;
                border-radius: 20px;
            }
            
            .dropdown-content a:hover {background-color: #f1f1f1}
            
            .dropdown:hover .dropdown-content{
                display: block;
                border-radius: 20px;
            }
            
            .dropdown:hover .dropbtn {
                background-color:#33cc00;
                border-radius: 30px;
                color: white;
                border: none;
            }   
            
            .btn_next{
                background-color:#33cc00;
                color: white;
                font-size:15px;
                font-weight: bold;
                border-radius: 7px;
                width: 90px;
                padding: 3px;
            }
            

/*for share dropdwon css*/
.dropdown-submenu {
    position: relative;
}

.dropdown-submenu>.dropdown-menu {
    top: 0;
    left: 100%;
    margin-top: -6px;
    margin-left: -1px;
    -webkit-border-radius: 0 6px 6px 6px;
    -moz-border-radius: 0 6px 6px;
    border-radius: 0 6px 6px 6px;
}

.dropdown-submenu:hover>.dropdown-menu {
    display: block;
}

.dropdown-submenu>a:after {
    display: block;
    content: " ";
    float: right;
    width: 0;
    height: 0;
    border-color: transparent;
    border-style: solid;
    border-width: 5px 0 5px 5px;
    border-left-color: #777;
    margin-top: 5px;
    margin-right: 20px;
}

.dropdown-submenu:hover>a:after {
    border-left-color: #33cc00;
}

.dropdown-submenu.pull-left {
    float: none;
}

.dropdown-submenu.pull-left>.dropdown-menu {
    left: -100%;
    margin-left: 10px;
    -webkit-border-radius: 6px 0 6px 6px;
    -moz-border-radius: 6px 0 6px 6px;
    border-radius: 6px 0 6px 6px;
}
/*for share dropdwon css*/
</style>
<style type="text/css"> 


    .carousel-inner > .next.left {
      top: -10px;

  }       .brand-img{
    height: 100%;
    margin-top: 5px;
}

.search-box{
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    width: 200px;
    height: 25px;
    background: #fafafa;
    border: 1px solid #dfdfdf;
    border-radius: 2px;
    color: rgba(0, 0, 0, 0.5);
    text-align: center;
    text-transform: capitalize;
}

.search-box::placeholder{
    color: rgba(0, 0, 0, 0.5);
}

.nav-items{
    height: 22px;
    position: relative;
}

.icon{
    height: 100%;
    cursor: pointer;
    /*margin: 0 10px;*/
    display: inline-block;
}

.user-profile{
    width: 22px;
    border-radius: 50%;
    background-image: url(img/profile-pic.png);
    background-size: cover;
}

.main{
    width: 100%; 
    display: flex;
    justify-content: center; 
}

.wrapper{
    width: 100%; 
    display: grid;

}

.left-col{
    display: flex;
    flex-direction: column;
}

.previous, .next, .submit{
    margin: 10px;
}

.status-wrapper{
    width: 100%;
    height: 120px;
    background: #fff;
    border: 1px solid #dfdfdf;
    border-radius: 2px;
    padding: 10px;
    padding-right: 0;
    display: flex;
    align-items: center;
    overflow: hidden;
    overflow-x: auto;
}

.status-wrapper::-webkit-scrollbar{
    display: none;
}

            /*  .status-card{
            flex: 0 0 auto;
            width: 80px;
            max-width: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-right: 15px;
            }*/
            
            .profile-pic{
                width: 70px;
                height: 70px;
                border-radius: 50%;
                overflow: hidden;
                padding: 3px;
                background: linear-gradient(45deg, rgb(255, 230, 0), rgb(255, 0, 128) 80%);
            }
            
            .profile-pic img{
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
                border: 2px solid #fff;
            }
            
            .username{
                width: 100%;
                overflow: hidden;
                text-align: center;
                font-size: 12px;
                margin-top:5px;
                color: rgba(0, 0, 0, 0.5)
            }
            
            .post{
                width: 100%;
                height: auto;
                background: #fff;
                border: 1px solid #dfdfdf;
                margin-top: 40px;
                border-radius: 20px;
            }
            
            .info{
                width: 100%;
                height: 60px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0 20px;
            }
            
            .info .username{
                width: auto;
                font-weight: bold;
                color: #000;
                font-size: 14px;
                margin-left: 10px;
            }
            
            .info .options{
                height: 10px;
                cursor: pointer;
            }
            
            .info .user{
                display: flex;
                align-items: center;
            }
            
            .info .profile-pic{
                height: 40px;
                width: 40px;
                padding: 0;
                background: none;
            }
            
            .info .profile-pic img{
                border: none;
            }
            
            .post-image{
                width: 100%;
                height: 250px;
                object-fit: cover;
            }
            
            .post-content{
                width: 100%;
                padding: 20px;
            }
            
            .likes{
                font-weight: bold;
            }
            
            .description{
                margin: 10px 0;
                font-size: 14px;
                line-height: 20px;
            }
            
            .chargeupProblem{
                font-size: 21px;margin-bottom: 6px;color: #b1b1b1;
            }
            .description span{
                /*font-weight: bold;*/
                margin-right: 10px;
            }
            
            .post-time{
                color: rgba(0, 0, 0, 0.5);
                font-size: 12px;
            }
            
            .comment-wrapper{
                width: 100%;
                height: 50px;
                border-radius: 1px solid #dfdfdf;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .comment-wrapper .icon{
                height: 30px;
            }
            
            .comment-box{
                width: 80%;
                height: 100%;
                border: none;
                outline: none;
                font-size: 14px;
            }
            
            .comment-btn,
            .action-btn{
                width: 70px;
                height: 100%;
                background: none;
                border: none;
                outline: none;
                text-transform: capitalize;
                font-size: 16px;
                color: rgb(0, 162, 255);
                opacity: 0.5;
            }
            
            .reaction-wrapper{
                width: 100%;
                height: 50px;
                display: flex; 
                align-items: center;
                border-top: 1px solid #eae2e2;
            }
            
            .reaction-wrapper .icon{
                height: 25px;
                margin: 0;
                margin-right: 20px;
            }
            
            .reaction-wrapper .icon.save{
                margin-left: auto;
            }
            .reaction-wrapper .icon {
                font-size: 19px;
            }
            
            .carousel-control .glyphicon-triangle-left{
                width: 30px;
                height: 30px;
                margin-top: 315px!important;
                font-size: 14px!important;
                color: #000!important;
                left: 300%!important;
            }
            
            .carousel-control .glyphicon-triangle-right{
                width: 30px;
                height: 30px;
                margin-top: 315px!important;
                font-size: 14px!important;
                color: #000!important;
                right: 300%!important;
            }
            div.reaction-wrapper > a.active{
                color: #33cc00!important;
            }
            
        </style>
        <style>
            @media (max-width: 768px){
                body{padding-bottom:75px;} 
            }
            
            
            .panel-body #textShareInput {
                width: 100%;
                height: 4rem;
                border-radius: 30px; 
            }
            
            .page-header { position: relative; }
            .reviews {
                color: #555;    
                font-weight: bold;
                margin: -14px auto 20px;
            }
            .notes {
                color: #999;
                font-size: 12px;
            }
            .media, .media-body {
                overflow: inherit!important;
            }
            .media .media-object { max-width: 40px; }
            .media-body { position: relative; }
            .media-date { 
                position: absolute; 
                right: 25px;
                top: 25px;
            }
            .media-date li { padding: 0; }
            .media-date li:first-child:before { content: ''; }
            .media-date li:before { 
                content: '.'; 
                margin-left: -2px; 
                margin-right: 2px;
            }
            .media-comment { margin-bottom: 20px; }
            .media-replied { margin: 0 0 20px 50px; }
            .media-replied .media-heading { padding-left: 6px;margin: 0!important; }
            .btn:active, .btn.active{
                box-shadow: none!important;
            }
            .btn-circle {
                font-weight: bold;
                font-size: 12px;
                padding: 6px 15px;
                border-radius: 20px;
            }
            .btn-circle span { padding-right: 6px; }
            .embed-responsive { margin-bottom: 20px; }
            .tab-content {
                padding: 0px 15px;
                /*border: 1px solid #ddd;*/
                border-top: 0;
                border-bottom-right-radius: 4px;
                border-bottom-left-radius: 4px;
            }
            .top-post-tab-content{
                border: none!important;
            }
            .custom-input-file {
                overflow: hidden;
                position: relative;
                width: 120px;
                height: 120px;
                background: #eee url('https://s3.amazonaws.com/uifaces/faces/twitter/walterstephanie/128.jpg');    
                background-size: 120px;
                border-radius: 120px;
            }
            .well-lg{
                padding: 20px 20px 0px 20px !important;
            }
            
            .dropdown-toggle::after{
                content: none!important;
            }
            
            .well {
                background-image: -webkit-linear-gradient(top,#f2f2f2 0,#f2f2f2 100%);
                background-image: -o-linear-gradient(top,#f2f2f2 0,#f2f2f2 100%);
                background-image: -webkit-gradient(linear,left top,left bottom,from(#f2f2f2),to(#f2f2f2));
                background-image: linear-gradient(to bottom,#f2f2f2 0,#f2f2f2 100%);
                margin-bottom: 0px;
                background-repeat: repeat-x;
                border-color: #f2f2f2;
                -webkit-box-shadow: inset 0 1px 3px rgba(0,0,0,.05),0 1px 0 rgba(255,255,255,.1);
                box-shadow: inset 0 1px 3px rgba(0,0,0,.05),0 1px 0 rgba(255,255,255,.1);
            }
            .grey-color{
                color: #777!important;
            }
        </style>
        <style>
            .addReadMore.showlesscontent .SecSec,
            .addReadMore.showlesscontent .readLess {
                display: none;
            }
            
            .addReadMore.showmorecontent .readMore {
                display: none;
            }
            
            .addReadMore .readMore,
            .addReadMore .readLess {
                /*font-weight: bold;*/
                margin-left: 2px;
                color: #7777;
                cursor: pointer;
            }
            
            .addReadMoreWrapTxt.showmorecontent .SecSec,
            .addReadMoreWrapTxt.showmorecontent .readLess {
                display: block;
            }
            .top-post-card{
                float: none;
                margin: 0 auto;
                display: table;
                table-layout: fixed;
                border-bottom: none!important;
            }
            .dropdown-menu > li > a.problem-type {
                white-space: inherit!important;
            }
            .metionyOuterDiv > .mentiony-container {
                position: relative;
                height: auto;
                border: 1px solid #ccc!important;
                padding-left: 6px;
                border-radius: 15px;
            }
            .reply-button{
                height: 33px!important;
            }
            .reply-box-outer > .mentiony-container {
                position: relative;
                height: auto;
                border: 1px solid #ccc!important;
                padding-left: 6px; 
                min-height: 33px!important;
                border-radius: 4px;
            }
            .mentiony-container, .mentiony-content{
                width: 100%!important; 
                padding:3px !important;
                padding-left:10px !important;
                border: none!important;
                min-height: 28px!important;
            }
            
            #inputor{
                width: 100% !important;
                border: none; 
            }
            #relevant_tags{
                width: auto !important; 
                height:37px;
            }
            #relevant_tags::placeholder{
                font-size:10px; 
            }
            #relevant_tags_edit{
                width: 100% !important;
                border: none; 
            }
            .mentiony-popover{
                left: 0!important;
            }
            .profile-pic {
                position: relative;
                display: inline-block;
            }
            .post-list{
                border-radius: 10px!important;
            }
            
            .post-link div a:hover,.post-link div a:hover span,.post-link div a:focus,.post-link div a:focus span,.post-link div a.active,.post-link div a.active span{
                color:#33cc00!important;
            }
            .post-link div a:hover,.post-link div a:hover .fa,.post-link div a:focus,.post-link div a:focus .fa,.post-link div a.active,.post-link div a.active .fa{
                color:#33cc00!important;
            }
            
            /*form styles*/
            #msform {
                text-align: center;
                position: relative;
                margin-top: 5px;
            }
            
            .fieldset_outer{
                height: 300px;
                overflow: hidden;
            }
            .fieldset_outer_scroll{
                height: 345px;
                overflow-y: auto;
            }
            #msform fieldset {
                background: white;
                border: 0 none;
                border-radius: 0px;
                /*box-shadow: 0 0 15px 1px rgba(0, 0, 0, 0.4);*/
                /*padding: 20px 30px;*/
                box-sizing: border-box;
                /*width: 80%;*/ 
                padding: 1px;
                /*stacking fieldsets above each other*/
                position: relative;
            }
            
            .modal.in .modal-dialog-profile{
                transform: none;
            }
            .transbox {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%,-50%); 
                width: 100%;
            }
            
            /*Hide all except first fieldset*/
            #msform fieldset:not(:first-of-type) {
                display: none;
            }
            
            /*inputs*/
            #msform input, #msform textarea {
                padding: 15px;
                border: 1px solid #ccc;
                border-radius: 0px;
                margin-bottom: 10px;
                width: 100%;
                box-sizing: border-box;
                font-family: montserrat;
                color: #2C3E50;
                font-size: 13px;
            }
            
            #msform input:focus, #msform textarea:focus {
                -moz-box-shadow: none !important;
                -webkit-box-shadow: none !important;
                box-shadow: none !important;
                border: 1px solid #33cc00;
                outline-width: 0;
                transition: All 0.5s ease-in;
                -webkit-transition: All 0.5s ease-in;
                -moz-transition: All 0.5s ease-in;
                -o-transition: All 0.5s ease-in;
            }
            
            /*buttons*/
            .action-button {
                width: 100px;
                background: #33cc00;
                font-weight: bold;
                color: white;
                border: 0 none;
                border-radius: 25px;
                cursor: pointer;
                padding: 10px 5px; 
            } 
            .action-button:hover,   .action-button:focus {
                box-shadow: 0 0 0 2px white, 0 0 0 3px #33cc00;
            }
            
            .chargeupProblem:hover{
                background-color: #e5e5e5!important;
            }

            .comnt-box-link:hover{
                background-color: #e5e5e5!important;
            }

            .btn-feed-card:hover{
                background-color: #e5e5e5!important;
            }

            .saveProblem:hover{
                background-color: #e5e5e5!important;
            }

            .action-button-previous,   .action-button-next,   .action-button-skip {


                width: 100px;
                background: #ccc;
                font-weight: bold;
                color: white;
                border: 0 none;
                border-radius: 25px;
                cursor: pointer;
                padding: 10px 5px; 
            }
            
            .action-button-skip {
                background: #FEE555;
                color: black;
                text-align:center;
            }
            
            #msform .action-button-previous:hover, #msform .action-button-previous:focus, #msform .action-button-next:hover, #msform .action-button-next:focus {
                box-shadow: 0 0 0 2px white, 0 0 0 3px #C5C5F1;
            }
            
            /*headings*/
            .fs-title {
                font-size: 18px;
                text-transform: uppercase;
                color: #2C3E50;
                margin-bottom: 10px;
                letter-spacing: 2px;
                font-weight: bold;
            }
            
            .fs-subtitle {
                font-weight: normal;
                font-size: 13px;
                color: #666;
                margin-bottom: 20px;
            }
            
            /*progressbar*/
            #progressbar {
                margin: 0px; 
                overflow: hidden;
                /*CSS counters to number the steps*/
                counter-reset: step;
                padding: 0px;
            }
            
            #progressbar li {
                list-style-type: none;
                color: #333; 
                font-size: 11px; 
                width: 23%;
                float: left;
                display: table;
                vertical-align: center;
                position: relative;
                letter-spacing: 1px;
                padding: 10px;
                margin: 3px;
                height: 50px;
                background-color: #e5e5e5;
                font-weight: bolder;
            }
            #progressbar li.active {
                background: #33cc00;
                color: white;
            }
            
            #progressbar li.active_now {
                background: #33cc00;
                color: white;
            }
            
            #progressbar1 li:before {
                content: counter(step);
                counter-increment: step;
                width: 35px;
                height: 35px;
                line-height: 26px;
                display: block;
                font-size: 16px;
                font-weight: bolder;
                padding: 4px;
                color: #fff;
                background: #e5e5e5; 
                border-radius: 35px;
                margin: 0 auto 10px auto;
            }
            
            /*progressbar connectors*/
            #progressbar1 li:after {
                content: '';
                width: 100%;
                height: 2px;
                background: white;
                position: absolute;
                left: -50%;
                top: 9px;
                z-index: -1; /*put it behind the numbers*/
            }
            
            #progressbar1 li:first-child:after {
                /*connector not needed before the first step*/
                content: none;
            }

            .commentAreaForPostProb{
                border-radius: 15px!important;
            }

            /*marking active/completed steps green*/
            /*The number of the step and the connector before it = green*/
            #progressbar1 li.active:before, #progressbar1 li.active:after {
                background: #33cc00;
                color: white;
            }
            #progressbar1 li.active_now:before, #progressbar1 li.active_now:after {
                background: #33cc00;
                color: white;
            }
            
            
            /* Not relevant to this form */
            .dme_link {
                margin-top: 30px;
                text-align: center;
            }
            .dme_link a {
                background: #FFF;
                font-weight: bold;
                color: #33cc00;
                border: 0 none;
                border-radius: 25px;
                cursor: pointer;
                padding: 5px 25px;
                font-size: 12px;
            }
            
            .dme_link a:hover, .dme_link a:focus {
                background: #C5C5F1;
                text-decoration: none;
            }
            #busBg{
                background-color: #e5e5e5;
            }
            
            .postFilter:hover{
               /* background-color: #33cc00;
                color: #fff!important;*/
                color: #777;
                font-weight: bold;
            }
            .problemFilter:hover{
                /*background-color: #33cc00;
                color: #fff!important;*/
                color: #777;
                font-weight: bold;
            }
            
            .activeFilter{
                /*background-color: #33cc00;
                color: #fff!important;*/
                color: #777 !important;
                font-weight: bold;
            }
            /*.submitCmntBtn{
                margin-right: 10px;
                background-color: #33cc00;
                color: #fff;
            }*/ 

            .radio-toolbar input[type="radio"] {
              opacity: 0;
              position: fixed;
              width: 0;
          }

          .radio-toolbar label {
            display: inline-block;
            background-color: transparent;
            padding: 10px 10px;
            font-family: sans-serif, Arial;
            font-size: 12px;
            border: 2px solid #7777;
            border-radius: 7px;
            margin-right: 5px;
        }

        .radio-toolbar label:hover {
          background-color: #dfd;
      }

      .radio-toolbar input[type="radio"]:focus + label {
        border: 2px dashed #444;
    }

    .radio-toolbar input[type="radio"]:checked + label {
     background-color: #33cc00;
     border-color: #33cc00;
     color: #fff;
 }

 #textShareInput::placeholder{
    text-align: left!important;
} 
@media only screen and (max-width: 600px) {
  .create-post-panel-body #textShareInput { 
    padding-left: 9px!important;
}
}
.initiatives .caption {
  margin-top: 0px!important;
  position: inherit;
  text-align: left;
}  
</style>
<style type="text/css">
   /* Three image containers (use 25% for four, and 50% for two, etc) */
   .columnTemp {
      float: left;
      width: 15%;
      padding: 5px 5px 0px 0px;
  }

/* Clear floats after image containers */
.rowImage::after {
  content: "";
  clear: both;
  display: table;
} 
.display-flex {
  display: flex;
  flex-wrap: wrap;
}
.card-hight {
  height: 100%;
}

.thumbnailPopup {  
    top:-50px; 
    left:-35px; 
    display:block; 
    z-index:999; 
    cursor: pointer; 
    -webkit-transition-property: all; 
    -webkit-transition-duration: 0.3s; 
    -webkit-transition-timing-function: ease; 
} 

/*change the number below to scale to the appropriate size*/ 
.thumbnailPopup:hover { 
    transform: scale(3); 
    border: 1px solid #e5e5e5;
    background-color: #fff;
}
</style>
<?php include("header_ini.php")?>

<?PHP if($userdetail->user_type=='')
{  ?>

    <div class="container hidden">

        <div class="alert alert-success alert-dismissible m-t-20 m-b-5" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
            <center><a href="/for-individuals.php" target="_blank"> <em> -- Learn how Sociocharge can help you lead on your purpose -- </em></a></center>
        </div>
    </div>

    <?PHP }?>


    <?PHP if(($userdetail->my_purpose=='' || $userdetail->profession=='') && ($userdetail->user_type==''))
    {  

        ?>
        <div class="container hidden">
            <div class="alert alert-success alert-dismissible m-t-20 m-b-5" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                <center><strong>Hey! </strong>  Sociocharge Network can be helpful when your add your Purpose & Profession in your Sociocharge profile. <br/><br/><a href="editprofile.php" class="btn btn-xs btn-sociocharge"> Click here to edit your profile</a></center>
            </div>
        </div>

        <?PHP }?>


        <div class="container home_post">
            <!-- Left widget start -->
            <div class="col_widget sm_col_widget">
                <!-- Profile card start -->
                <div class="card profile_card m-b-15">                
                    <div class="profile-cover"><img src="https://www.sociocharge.com/img_ini/global_citizen.png"></div>
                    <figure style="border-bottom: 1px solid #f9f0f0;">
                        <img src="<?=$user_img;?>" class="img-responsive img-circle center-block">
                        <figcaption>
                            <h5>Welcome, <a href="<?=$profile;?>"><?php echo $userdetail->cust_name;?></a></h5>
                            <h6><?php echo $userdetail->profession;?></h6>
                        </figcaption>
                    </figure>
                    <?php
                            if(false) //$userdetail->user_type==''
                            {
                                echo '<div class="profile_purpose">
                                <h6>My Purpose  <a href="editprofile.php" class="btn btn-xs btn-sociocharge edit-btn pull-right"><span class="glyphicon glyphicon-edit" aria-hidden="true"> Edit profile</span></a>
                                </h6>
                                <p>'.$userdetail->my_purpose.'</p>
                                </div>';
                                echo '<ul class="list-unstyled profile_s_g_b m-b-0">
                                <li>
                                <h6>Socios Invested</h6>
                                <p>'.$totalcont.'</p>
                                </li>
                                <li>
                                <h6>Giving Points</h6>
                                <p>'.$userdetail->giving_points.'</p>
                                </li>
                                <li>
                                <h6>Wallet (Socios)</h6>
                                <p>'.$userdetail->wallet_socios.'</p>
                                </li>
                                <li>
                                <h6>Badges</h6>
                                <p>Soldier </p>
                                </li>
                                </ul>';
                            }
                            ?>
                           <!--  <div class="row display-flex p-5">
                                <div class="col-md-6 p-r-2" style="text-align:center;">
                                    <div class="card p-5 card-hight"> 
                                        
                                    </div> 
                                </div> 
                                <div class="col-md-6  p-l-2 " style="text-align:center;">
                                    <div class="card p-5 card-hight">

                                    </div>
                                </div>
                            </div> --> 
                            <div style="border-bottom: 1px solid #f9f0f0;">
                                <div class="row display-flex m-t-5 p-5">
                                   <div class="btn-group btn-group-justified">
                                  

                                    <a href="#" class="btn" title="Wallet" style="border-right:1px solid #f9f0f0;"><img style="width: 21px;height: 21px;" src="https://www.sociocharge.com/upload/wallet.png"><br><span style="color:#7f7f7f;"><?php echo $objFunctions->thousandsCurrencyFormat($wallBal);?></span></a>
                                   <!--
                                    <a href="#" class="btn " title="Invested" style="border-right:1px solid #f9f0f0;">
                                        <i class="fas fa-hand-holding-usd" style="color: #e5e5e5;font-size: 20px;"></i><br> 
                                        <span style="color:#7f7f7f;"><?php echo $objFunctions->thousandsCurrencyFormat($totalcont);?></span></a>
                                    -->

                                        <a href="#" class="btn" title="Charged" style="border-right:1px solid #f9f0f0;"><i class="fa fa-bolt" style="color: #e5e5e5;font-size: 20px;"></i><br><span style="color:#7f7f7f;"><?php echo $objFunctions->thousandsCurrencyFormat($userdetail->chargeups);?></span></a>

                                        <a href="#" class="btn " title="Problems"><i class="fas fa-question" style="color: #e5e5e5;font-size: 20px;"></i><br><span style="color:#7f7f7f;"><?php echo $objFunctions->thousandsCurrencyFormat($totalProblemUser->total);?></span></a> 
                                    </div> 

                                <!-- <div class="col-md-6 p-r-2">
                                    <div class="card p-5 card-hight" style="text-align:center;">

                                    </div> 
                                </div> 
                                <div class="col-md-6  p-l-2 ">
                                    <div class="card p-5 card-hight" style="text-align:center;">

                                    </div>
                                </div> -->
                            </div> 
                        </div>
                        <div class="row display-flex">


                            <div class="col-md-12">
                               <?php
                               if(!empty($userdetail->i_stand_for)){
                               ?><div class="card p-10 card-hight" style="border:none">I Stand For<!-- <div><hr></div> --><span style="color:#6FD45F;font-size: 12px;">#<?php echo $userdetail->i_stand_for;?></span></div> 
                               <?php
                           }
                       ?></div> 

                       <div class="col-md-12">
                        <?php
                        if(!empty($userdetail->sdg)){
                        ?><div class="p-10 card-hight" style="border-top:1px solid #f9f0f0;border-radius: 0px">I Support <!-- <div><hr></div> --><div class="rowImage"><?php $objFunctions->showSDGs($userdetail->sdg);?></div></div>
                        <?php
                    }
                    ?> 
                </div>

            </div>
        </div>
        <!-- Profile card end -->    
                              

<!--
        <div class="card profile_card m-b-15">  
            <ul class="list-unstyled profile_s_g_b m-b-0">
                
                <li><a href="https://blog.sociocharge.com/" style="color:grey" ><b>Blogs</b></a></li>
            </ul>
        </div> -->

                        
                <!-- Explore Causes List End -->
                
                <!--
                    <?php 
                        
                        if($userdetail->user_type=='')
                        {?>
                        
                            <div class="card list_widget m-b-15 p-20"><a href="javascript:void(0)" class="btn btn-success btn-blcok" data-toggle="modal" data-target="#motivationScore">Find your motivation score</a></div>-->
                            <!-- Find your motivation score modal box -->
                    <!-- <div class="modal fade" id="motivationScore" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Find your motivation score</h4>
                        </div>
                        <div class="modal-body">-->
                            <!-- 16:9 aspect ratio -->
                    <!-- <div class="embed-responsive embed-responsive-4by3">
                        <iframe class="embed-responsive-item" src="https://docs.google.com/forms/d/e/1FAIpQLSe3Bz49cRWsTKbiXhTBZEJkif4UzpXh-qNE1CdvVCewQb0Ycw/viewform?embedded=true"></iframe>
                        </div>                    
                        </div>
                        </div>
                        </div>
                        </div>
                        <?php } ?>-->


                    </div>
                    <!-- Left widget end --> 

                    <!-- Modal create post-->

                    <div id="profileEditModal" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-profile">
                            <!-- Modal content-->
                            <div class="modal-content">
                        <!-- <div class="modal-header" style="padding: 15px 15px 0px 15px!important;">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Modal Header</h4> 
                        </div> -->
                        <div class="modal-body">
                            <!-- MultiStep Form -->
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURLProfile(this)" id="participant_logo" style="display:none;"></form>
                                    <div class="m-b-10">
                                        <p style="text-align:center;">Help us with a few details about you so that we together can <span style="color:#33cc00;">CHARGE UP</span> our communities for the common good.</p>
                                    </div>
                                    <hr>
                                    <form id="msform" class="form-horizontal">
                                        <!-- progressbar -->
                                        <div class="m-t-20 m-b-20 hidden visible-lg visible-md">
                                            <ul id="progressbar">
                                                <li class="status1 active_now"><div class="transbox">Your pic</div></li>
                                                <li class="status2"><div class="transbox">Your Purpose</div></li>
                                                <li class="status3"><div class="transbox">Your Preferred SDGs</div></li>
                                                <li class="status4"><div class="transbox">Start</div></li>
                                            </ul>
                                        </div> 
                                        
                                        <div class="fieldset_outer">
                                            <div class="fieldset_outer_scroll">
                                                <!-- fieldsets -->
                                                <fieldset class="transbox" id="fieldset1" data-counter="1" data-prev-display-val= "false" data-next-display-val= "true" data-submit-display-val= "false">
                                                    <div class="row m-r-0"> 
                                                        <div class="col-md-4">
                                                            <div class="" style="margin-top: 20%;height:100%;position: relative;">
                                                                <div class=" ">
                                                                    <div class="profile-pic" style="overflow:inherit!important;width: 100px!important;height: 100px!important;" >
                                                                        <img src="<?php echo $user_img;?>" id="participant_logo_image" alt="">
                                                                        <input type="hidden" name="prevFile" id="prevFile" value="<?=$user_img?>">
                                                                        <div style="background-color: #33cc00; border-radius: 35px; position: absolute;width: 35px;height: 35px;text-align: center;padding: 7px;top: 0;right: 0;" class="edit"><a href="#" type="button"  id="participant_logo_pencil"><i style="color:#fff;" class="fa fa-edit fa-lg"></i></a> </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="name" style=" text-align: left;">
                                                                <h2  class="m-t-15" style="font-weight: bolder;text-align:center;"><strong>Hello, <?php echo $userdetail->cust_name;?>!</strong></h2>
                                                                <h4 class="m-t-15 text-center">Help others recognise you better, please upload your profile pic.<br>
                                                                    <small>(Max 500X500px, not more than 1 MB)</small></h4>

                                                                    <center>
                                                                        <a href="#" type="button" class="btn btn-md action-button" id="participant_logo_btn" style="width:auto;padding:16px;"><i style="color:#fff;" class="fa fa-edit fa-lg"></i> Upload an Image</a> 
                                                                    </center>
                                                                </div>
                                                            </div>
                                                        </div> 
                                                    </fieldset> 
                                                    <fieldset class="transbox" id="fieldset2" data-counter="2"  data-prev-display-val= "true" data-next-display-val= "true" data-submit-display-val= "false">
                                                        <div class="row m-r-0">
                                                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                                <div class="form-group">
                                                                    <label class="col-sm-3 control-label">You Stand for:</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="text" name="" id="inputor" rows="7" cols="100" class="frontFormInputs form-control mt-5" placeholder="Add yours...">
                                                                        <div class="mt-2" id="nom_equipe"></div> 
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                                <div class="form-group">
                                                                    <label class="col-sm-3 control-label">Your Profession:</label>
                                                                    <div class="col-sm-9">
                                                                        <input type="text" name="your_profession" value="<?php echo $userdetail->profession;?>" id="your_profession" class="form-control" placeholder="Your Profession"> 
                                                                    </div>
                                                                </div>
                                                            </div> 

                                                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                                <div class="form-group">
                                                                    <label class="col-sm-3 control-label">Your Purpose:</label>
                                                                    <div class="col-sm-9">
                                                                        <textarea name="about_you" id="about_you" class="form-control" row='5' col='3' placeholder="About you"><?php echo $userdetail->about;?>
                                                                    </textarea> 
                                                                </div>
                                                            </div>
                                                        </div> 
                                                        
                                                    </div>
                                                    
                                                    
                                                </fieldset>
                                                <!-- <fieldset>
                                                    <div class="row"> 
                                                    <div class="col-md-12 m-t-20 m-b-20">
                                                    <label>About You:</label>
                                                    
                                                    </div> 
                                                    </div>
                                                    
                                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous"/>
                                                    <input type="button" name="next" class="next action-button" value="Next"/>
                                                </fieldset> -->
                                                <fieldset class="transbox1" id="fieldset3" data-counter="3"  data-prev-display-val= "true" data-next-display-val= "false" data-submit-display-val= "true" >
                                                    <div class="row m-r-0">
                                                        <div class="col-md-12 m-t-20 m-b-5">
                                                            <style type="text/css">
                                                                .classUl{
                                                                    list-style-type: none;
                                                                    margin: 0;
                                                                    padding: 0;
                                                                }
                                                                
                                                                .classLi{
                                                                    display: inline-block;
                                                                    width: 75px;
                                                                    margin: 4px;
                                                                }
                                                                
                                                                input[type="checkbox"][id^="cb"] {
                                                                    display: none;
                                                                }
                                                                
                                                                .sdgLable {
                                                                    border: 1px solid #fff;
                                                                    /*padding: 10px;*/
                                                                    display: block;
                                                                    position: relative;
                                                                    /*margin: 10px;*/
                                                                    cursor: pointer;
                                                                    -webkit-touch-callout: none;
                                                                    -webkit-user-select: none;
                                                                    -khtml-user-select: none;
                                                                    -moz-user-select: none;
                                                                    -ms-user-select: none;
                                                                    user-select: none;
                                                                }
                                                                
                                                                .sdgLable::before {
                                                                    background-color: white;
                                                                    color: white;
                                                                    content: " ";
                                                                    display: block;
                                                                    border-radius: 50%;
                                                                    border: 1px solid grey;
                                                                    position: absolute;
                                                                    top: -5px;
                                                                    left: -5px;
                                                                    width: 20px;
                                                                    height: 20px;
                                                                    text-align: center;
                                                                    line-height: 20px;
                                                                    transition-duration: 0.4s;
                                                                    transform: scale(0);
                                                                }
                                                                
                                                                .sdgLable img {
                                                                    height: 36px;
                                                                    width: 36px;
                                                                    transition-duration: 0.2s;
                                                                    transform-origin: 50% 50%;
                                                                }
                                                                
                                                                :checked+.sdgLable {
                                                                    border-color: #ddd;
                                                                }
                                                                
                                                                :checked+.sdgLable::before {
                                                                    content: "\f00c";
                                                                    background-color: #33cc00;
                                                                    transform: scale(1);
                                                                    font-family: fontawesome;
                                                                    z-index: 1;
                                                                }
                                                                
                                                                :checked+.sdgLable img {
                                                                    transform: scale(0.9);
                                                                    box-shadow: 0 0 5px #333;
                                                                    z-index: -1;
                                                                }
                                                                
                                                                .sdgTitle{
                                                                    height: 50px;
                                                                    font-size: 9px;
                                                                    /*white-space: nowrap;*/
                                                                    overflow: hidden;
                                                                    text-overflow: ellipsis;
                                                                }
                                                                
                                                                .thumbnail {
                                                                    position: relative;
                                                                    display: inline-block;
                                                                    width: 100%;
                                                                }
                                                                
                                                                .classUl > .caption {
                                                                    position: absolute;
                                                                    top: 160%;
                                                                    left: 50%;
                                                                    transform: translate( -50%, -50% );
                                                                    text-align: center;
                                                                    color: white;
                                                                    font-weight: bold;
                                                                    font-size: 12px;
                                                                }
                                                                .thumbnail .caption {
                                                                    color: #33cc00;
                                                                }
                                                                .btn.active{
                                                                    box-shadow: none!important;
                                                                }
                                                            </style>
                                                            <p>Pick 3 Key SDGs you support</p>
                                                            <ul class="classUl"><?php echo $objFunctions->checkBoxSDGs();?></ul> 
                                                            <!-- <div class="form-group">
                                                                <label class="fw-bold">Pick 3 Key SDGs you support</label><br>
                                                                <select  style="width:100%;" class="form-control sdg" display_info="SDGs" name="key_sdg[]" required multiple="multiple"><?php #$objDropdown->listAllSdg('Select SDGs');?>
                                                                </select>
                                                            </div>  -->
                                                        </div> 
                                                    </div> 
                                                </fieldset>
                                                <fieldset class="transbox" id="fieldset4" data-counter="4" >
                                                    <div class="row m-r-0">
                                                        <div class="col-md-12 m-t-20 m-b-20">
                                                            <h2><strong>Great!</strong></h2><br>
                                                            <h4><strong>You are all set to charge up the community</strong></h4>
                                                        </div> 
                                                    </div> 
                                                </fieldset> 
                                            </div> 
                                        </div>
                                        
                                    </form>
                                    <!-- link to designify.me code snippets -->
                                    <!--    <div class="dme_link">
                                        <p><a href="http://designify.me/code-snippets-js/" target="_blank">More Code Snippets</a></p>
                                    </div> -->
                                    <!-- /.link to designify.me code snippets -->
                                </div>
                            </div>
                            <!-- /.MultiStep Form -->
                            
                        </div>
                        <div class="modal-footer p-5">
                            <div class="row m-t-10 m-r-0">
                                <div class="col-md-6 col-xs-6 col-sm-6  col-lg-6 "> 
                                    <button type="button" name="previous"  style="width:100% !important" class="previous hidden action-button-previous"  id="prev_profile_card" ><i class='fa fa-angle-left'></i> Previous</button>
                                </div>
                                <div class="col-md-6 col-xs-6 col-sm-6  col-lg-6 ">
                                    <button type="button" name="next" style="width:100% !important" class="next action-button-next" id="next_profile_card"  >Next <i class='fa fa-angle-right'></i></button> 
                                    
                                    <button type="button" name="submit" style="width:100% !important" class="submit hidden  action-button " id="submit_profile_card"  >Submit</button> 
                                </div>
                            </div>
                            <div class="row m-0 m-t-10 ">
                                <div class="col-md-12 col-xs-12 action-button-skip "  style="width:100% !important; text-align:center;"   id="skip_profile_card" >  Skip For Now</button>
                                </div> 
                            </div>    
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit profile modal end-->



            <!-- Middle post start-->

            <div class="post-col col_post">
                <!--<img src="img/cover-theme/Welcome_Page.png" class="img-responsive"><br>-->
                <?php if($_SESSION['username']==''){?>
                    <form class="post-form p-15 p-t-20 m-b-15" id="signin">
                        <div class="col-md-12 text-center">Connect to make an impact and build your own impact profile today</div>
                        <div class="col-md-12 text-center p-t-15"><!--<a href="javascript:void(0)" class="form-button" id="signinbtn">--><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action form-button">Sign In</a></div>
                    </form>
                <?php } else{?>
                    <div id="feedmsg" class="bg-success p-10 m-b-15" style="display:none;"></div>
                    <div class="loading" style="display:none;">
                        <div>
                            <div class="text-center">
                                <img src="img/footer-logo.png" class="img-responsive">
                                <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                    </div>
                    <div id="loading-image" class=""><center><img style="height: auto;width: 25px;" src="https://www.sociocharge.com/upload/loading2.gif"></center></div>
                    <section class="main hidden"> 
                        <div class="wrapper"> 
                            <div class="left-col">
                                <button type="button" class="btn btn-info btn-lg hidden" data-toggle="modal" id="profileEditModalButton" data-target="#profileEditModal">Open Modal</button>
                                <div class="panel panel-default" style="border-radius:10px;"> 
                                    <div class="panel-body create-post-panel-body">
                                        <div class="row-fluid">
                                            <div class="col-md-1 col-lg-1 col-sm-1 col-xs-1 p-0">
                                                <span style="margin:0px!important"><img style="border-radius: 40px;margin-left: -5px !important;width: 40px;height: 40px;" src="<?php echo $user_img;?>" alt=""></span>
                                            </div>
                                            <div class="col-md-11 col-lg-11 col-sm-11 col-xs-11 p-0 m-0">
                                                <div class="textShareInput_outer">
                                                    <input type="text" name="" placeholder="What would you like to ask or share?" id="textShareInput">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="start-post hidden visible-lg  visible-md" style="margin:7px;"> 
                                            <div class="col-lg-12">
                                                <div class="btn-group btn-group-justified">
                                                    <a href="#" id="post_problem_create"   style="font-size:14px;text-align: right;" class="btn"><i class="fa fa-calendar-plus-o"></i>  Ask a question</a>
                                                    <!-- <a class="btn" href="javascript:;">|</a> -->
                                                    <a href="" id="create_post" class="btn"  style="font-size:14px;text-align:left;border-left: 1px solid #ece9e9;"><i class="fa fa-pencil-square-o" ></i> Create a Post</a>
                                                </div>
                                            </div> 
                                        </div> 
                                        <div id="contant"></div>
                                    </div> 
                                </div>
                            </div>
                        </div> 
                    </section>

                    <section class="main hidden">
                        <div class="wrapper">
                            <div class="left-col">
                                <div class="row m-r-0 m-l-0 m-b-15">
                                    <div class="col-md-10 col-xs-10 col-sm-10 col-lg-10  m-0 p-0">
                                        <div class="btn-group pull-left">
                                            <a href="#" class="text-uppercase btn text-left grey-color postFilter activeFilter" data-val="All" id="allFilter" style="color: #8f9090;font-size:12px;">All</a>

                                            <a class="text-uppercase btn text-left grey-color postFilter" id="problemFilter" data-val="Problem" style="font-size: 12px;" href="#"> Questions</a>

                                            <a href="#" id="postFilter" class="text-uppercase btn text-left grey-color postFilter" data-val="Post" style="color: #8f9090;font-size:12px;">Post</a>
                                        </div>
                                        <hr class="m-t-15">


                                    </div>
                                    <div class="col-md-2 col-xs-2 col-sm-2 col-lg-2">

                                        <div class="form-group" id="problemFilterTemp">
                                            <select id="sorting" class="pull-right" style="width: 75px;height: 30px;font-size: 10px !important;background-color: transparent;border: 0px;text-align: right;">
                                                <option value="1" style="font-size: 15px!important;text-align: right;" selected>Recent</option> 
                                                <option value="2" style="font-size: 15px!important;text-align: right;">Relevant</option> 
                                                <option value="3" class="hidden" id="highChargedOption" style="font-size: 15px!important;text-align: right;">High Charged</option> 
                                            </select>
                                        </div>

                                        <div class="form-group hidden" id="postFilterTemp">
                                            <select id="sortingTemp" class="pull-right" style="width: 75px;height: 30px;font-size: 10px !important;background-color: transparent;border: 0px;text-align: right;">
                                                <option value="1" style="font-size: 15px!important;text-align: right;" selected>Recent</option> 
                                                <option value="2" style="font-size: 15px!important;text-align: right;">Relevant</option> 
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div> 
                    </section> 
                    <!-- Modal create post-->
                    <div id="myPostProblemModal" class="modal fade" role="dialog">
                        <div class="modal-dialog modal-md">

                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header" style="padding: 15px 15px 0px 15px!important;">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <!-- <h4 class="modal-title">Modal Header</h4> -->
                                    <div class="start-post"> 
                                    <!-- <i class="fa fa-calendar-plus-o" style="font-size:18px"></i> <a href="#" id="post_problem">post problem</a>
                                        <span>|</span> -->
                                        <!-- <i class="fa fa-pencil-square-o" style="font-size:18px"></i><a href="">create post</a> -->
                                        <ul class="nav nav-tabs create-nav-tabs top-post-card">
                                            <li style="border-right: 1px solid #e5e5e5;" class="" id="modalProblem">
                                                <a data-toggle="tab" href="#tab1" id="post_problem" class="createTab1"><i class="fa fa-calendar-plus-o"  ></i> Ask a question</a>
                                            </li> 
                                            <!-- <li class="hidden"><a href="#business_tab" data-toggle="tab"></a></li>  -->
                                            <li id="modalCreatePost">
                                                <a data-toggle="tab" href="#tab3" id="createTab3"><i class="fa fa-pencil-square-o"  ></i> Create a Post</a>
                                            </li>
                                        </ul> 
                                    </div>

                                </div>
                                <div class="modal-body">
                                    <div id="insertProblemPostForm">
                                        <div class="tab-content top-post-tab-content">
                                            <div id="tab1" class="tab-pane active">
                                                <div style="min-height:250px;" >
                                                    <span>
                                                        <a href="">
                                                            <img class="showPostProblemProfilePic"  src="<?php echo $user_img;?>">
                                                        </a>
                                                    </span>
                                                    <span class="glyphicon glyphicon-triangle-right" style="color:#777;"></span>
                                                    <!-- <button style="font-size: 15px;background-color: #33cc00;color: #fff;border: 2px #33cc00 solid!important;" class="dropbtn dropdown-toggle" type="button"><span><?php #echo $_SESSION['name'];?></span></button> -->
                                                    <div class="dropdown">
                                                        <button class="dropbtn dropdown-toggle" type="button" data-toggle="dropdown"><span id="problemTypeShow">Career</span><span class="caret"></span></button>
                                                        <ul class="dropdown-menu p-0">
                                                            <li><a href="#" class="problem-type" id="busBg" data-value='Business'><br><small>Ask your career related queries.</small></a></li> 
                                                            <li class="divider m-0"></li> 
                                                           <!-- <li><a href="#" class="problem-type" id="socBg" data-value='Social'>Social<br><small>This would be related to your community problem</small></a></li>-->
                                                        </ul>
                                                        <input type="hidden" name="problem_type" value="Business" id="problemTypeInput">
                                                    </div> 
                                            <!-- <div class="dropdown">
                                                <select name="business_problem" class="form-control form-control dropbtn" id="sel1">
                                                <option value="Business">Business</option>
                                                <option value="Social">Social</option>
                                                </select>
                                            </div> -->
                                            <div class="form-group"> 
                                                <div class="mention2 form-control" id="mention2" name="mention2" rows="5" id="comment" placeholder="Start typing your question..." contenteditable="true"></div> 
                                            </div>   
                                            <div id="prevImageProb"></div>
                                        </div> 
                                        <div style="border-top:1px solid #e5e5e5;" class="p-t-10">
                                            <form id="problemTypeImageForm" role="form" enctype= "multipart/form-data" >

                                                <div class="field" align="left">
                                                 <input type="file" id="problemTypeImage" multiple name="problemTypeImage[]" style="display:none;" /> 
                                             </div>
                                         </form> 
                                         <span>   
                                          <a  id="problemTypeImageFormButton" name="button" onclick="thisFileUpload();"><span style="color:#777!important;font-size: 20px;" class="glyphicon glyphicon-picture"></span></a><span style="font-size:10px;margin-left: 5px;">(Upload upto 4 images.)</span>
                                          <!-- <a href="#" type="button"  id="participant_logo_pencil"><i style="color:#fff;" class="fa fa-edit fa-lg"></i></a> <form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURLProfile(this)" id="participant_logo" style="display:none;"></form> -->
                                      </span>
                                      <span> 
                                        <button type="button" class="btn btnNext btn_next pull-right" style="">Next</button>
                                    </span> 
                                </div> 
                            </div>
                            <div class="tab-pane" id="business_tab">
                                <div style="min-height:250px;" >
                                    <div id="forBuss">
                                        <div class=" m-b-20">
                                            <div class="">
                                                <div class="form-group">
                                                    <label class="control-label ">Choose Relevant Tag(s)</label>
                                                    <div class="">
                                                        <div class="">
                                                            <?php 
                                                            foreach($releventBusinessTag as $standTags){
                                                                ?>
                                                                <div class="tagSuggest">
                                                                    <button class="btn btn-sm btn-secondary addToTag p-0" data-tag-value="<?php echo $standTags; ?>"><span class="p-l-10"> #<?php echo $standTags; ?></span> <span class="insertTag"><i class="fa fa-plus"></i></span><span data-tag-delete-id="removeTagPreDefined<?php echo $standTags; ?>" class="removeTagPreDefined hidden"><i class="fa fa-times"></i></span></button>
                                                                </div>
                                                                <?php 
                                                            }
                                                            ?>     
                                                        </div>
                                                        <div class="pull-left" style="display:inline-block; " id="relevant_tags_user_defined_display"> 
                                                        </div>
                                                        <div class="pull-left" style="min-width:100px; max-width:150px">
                                                            <div class="input-group">
                                                                <span class="input-group-addon p-10">#</span>
                                                                <input type="text" name="" id="relevant_tags" class="form-control pull-left" placeholder="Add your tags and press enter">
                                                            </div>
                                                        </div>

                                                    </div> 
                                                </div> 
                                            </div> 
                                        </div>
                                        <div class="clearfix"></div>
                                        <hr class="m-t-20  m-b-20" style="border-color:#f9f9f9;">
                                        <div class="m-t-20 m-b-20">
                                            <div class="form-horizontal">
                                                <div class="form-group">
                                                    <label class="control-label col-sm-3">Choose Category</label>
                                                    <div class="col-sm-9">
                                                        <select  style="width:100%;" class="form-control categories_industry" display_info="Categories - Industry" id="categories_industry" name="categories_industry[]" required multiple="multiple"><?php $objDropdown->listAllCategory('','brand','Select Category');?>
                                                    </select>
                                                </div>
                                            </div> 
                                        </div>  
                                    </div>
                                    <div class="clearfix"></div>
                                    <hr class="m-t-20  m-b-20" style="border-color:#f9f9f9;">
                                    <div class="m-t-20  m-b-20">
                                        <div class="form-horizontal"> 
                                            <div class="form-group">
                                                <label class="control-label col-sm-3">Relevant SDGs</label>
                                                <div class="col-sm-9">
                                                    <select  style="width:100%;" class="form-control sdg" display_info="SDGs" name="relevant_sdg[]" required multiple="multiple"><?php $objDropdown->listAllSdg('Select SDGs');?>
                                                </select>
                                            </div>
                                        </div>  
                                    </div>  
                                </div> 
                            </div> 
                            <div id="forSoci">
                                <div class="m-t-20 m-b-20">
                                    <div class="form-horizontal">
                                        <div class="form-group">
                                            <label class="control-label col-sm-3">Scope</label>
                                            <div class="col-sm-9">
                                                    <!-- <select  style="width:100%;" class="form-control" name="scope" id="scope">
                                                        <option value="">--select scope--</option>
                                                        <option value="Global">Global</option>
                                                        <option value="National">National</option>
                                                        <option value="Regional">Regional</option>
                                                    </select> -->
                                                    <div class="radio-toolbar">
                                                        <input type="radio" id="radioRegional" name="scope" value="Regional">
                                                        <label for="radioRegional">Regional</label> 
                                                        <input type="radio" id="radioNational" name="scope" value="National">
                                                        <label for="radioNational">National</label>
                                                        <input type="radio" id="radioGlobal" name="scope" value="Global">
                                                        <label for="radioGlobal">Global</label>
                                                    </div>
                                                </div>
                                            </div> 
                                        </div>  
                                    </div>
                                    <div class="clearfix"></div>
                                    <hr class="m-t-10  m-b-10" style="border-color:#f9f9f9;"> 
                                    <div class="m-t-20 m-b-20">
                                        <div class="form-horizontal">
                                            <div class="form-group">
                                                <label class="control-label col-sm-3">Causes</label>
                                                <div class="col-sm-9">
                                                    <select  style="width:100%;" class="form-control causes" display_info="Categories - Cause" id="causes" name="causes_categories_industry[]" required multiple="multiple"><?php $objDropdown->listAllCategory('','cause','Select Category');?>
                                                </select>
                                            </div>
                                        </div> 
                                    </div>  
                                </div>
                                <div class="clearfix"></div>
                                <hr class="m-t-10  m-b-10" style="border-color:#f9f9f9;"> 
                                <div class="m-t-20 m-b-20">
                                    <div class="form-horizontal">
                                        <div class="form-group">
                                            <label class="control-label col-sm-3">Relevant SDGs</label>
                                            <div class="col-sm-9">
                                                <select  style="width:100%;" class="form-control sdg" display_info="SDGs" name="cause_relevant_sdg[]" required multiple="multiple"><?php $objDropdown->listAllSdg('Select SDGs');?>
                                            </select>
                                        </div>
                                    </div> 
                                </div>  
                            </div>
                            <div class="clearfix"></div> 
                        </div> 
                    </div> 
                    <div style="border-top:1px solid #e5e5e5;" class="p-t-10">
                                            <!--  <span>
                                                <input type="file" id="file" style="display:none;" />
                                                <button  id="button" class="btn " name="button" value="Upload" onclick="thisFileUpload();"><span  class="glyphicon glyphicon-picture"></span></button>
                                            </span> -->
                                            <span style="margin:10px;"> 
                                                <button type="button" class="btn btn_next pull-right m-l-10" id='businessAdd'>Post</button>
                                                <a class="btn btn_next btnPrevious pull-right" >Previous</a> 
                                            </span>
                                        </div>
                                    </div>
                                    <div id="tab3" class="tab-pane fade">
                                        <div style="min-height:250px;" >
                                            <span>
                                                <a href="">
                                                    <img class="showPostProblemProfilePic"  src="<?php echo $user_img;?>">
                                                </a>
                                            </span> 
                                            <!--  <button style="background-color: #33cc00;color: #fff;border: 2px #33cc00 solid!important;" class="dropbtn dropdown-toggle" type="button"><span><?php #echo $_SESSION['name'];?></span></button> -->
                                            <form method="POST">
                                                <div class="mention1 form-control" cols="30" rows="3" id="mention1" name="mention1" spellcheck="off" autocomplete="off" placeholder="What's going on?" contenteditable="true" ></div>
                                                <!-- <input type="button" value="Post" class="postMention">   -->
                                            </form> 
                                        </div> 
                                        <div style="border-top:1px solid #e5e5e5;" class="p-t-10">
                                            <span>
                                                <form id="postImageForm" role="form" enctype= "multipart/form-data" >
                                                    <input type="file" id="postImage" multiple name="problemTypeImage[]" style="display:none;"/>  
                                                </form>
                                                <a  id="postImageFormButton" name="button" onclick="thisFileUploadPost();"><span style="color:#777;font-size: 20px;" class="glyphicon glyphicon-picture"></span></a><span style="font-size:10px;margin-left: 5px;">(Upload upto 4 images.)</span>
                                                <!-- <button  id="button" class="btn " name="button" value="Upload" onclick="thisFileUpload();"><span  class="glyphicon glyphicon-picture"></span></button> -->
                                            </span>
                                            <span class="pull-right"> 
                                                <!-- <button type="button" class="btn btnNext btn_next" style="">Next </button>
                                                    <a class="btn btn_next btnPrevious " >Previous</a> -->
                                                    <button type="button" class="btn btn_next" id='postAdd'>Post</button>
                                                </span>
                                            </div>

                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="modal-footer" > 
                                <span style="float: left;margin-left:30px;" >
                                <input type="file" id="file" style="display:none;" />
                                <button  id="button" class="btn " name="button" value="Upload" onclick="thisFileUpload();"><span  class="glyphicon glyphicon-picture"></span></button>
                                </span>
                                <span style="margin-right:30px;"> 
                                <button type="button" class="btn btn_next" style="">Next </button>
                                </span>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!-- modal end-->
                
                <!-- Modal edit problem-->
                <div id="myPostProblemEditModal" class="modal fade" role="dialog">
                    <div class="modal-dialog modal-md">

                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header text-center" style="padding: 15px 15px 0px 15px!important;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <!-- <h3>Edit Problem</h3> -->
                                <div class="start-post"> 
                                    <!-- <i class="fa fa-calendar-plus-o" style="font-size:18px"></i> <a href="#" id="post_problem">post problem</a>
                                        <span>|</span> -->
                                        <!-- <i class="fa fa-pencil-square-o" style="font-size:18px"></i><a href="">create post</a> -->
                                        <ul class="nav nav-tabs edit-nav-tabs top-post-card">
                                            <li style="border-right: 1px solid #e5e5e5;" class="active">
                                                <a data-toggle="tab" href="#tab1Edit" id="post_problem"><i class="fa fa-calendar-plus-o" style="font-size:18px"></i> Edit question</a>
                                            </li> 
                                            <li class="hidden"><a href="#business_tab_edit" data-toggle="tab">Summary</a></li>
                                        <!-- <li>
                                            <a data-toggle="tab" href="#tab3"><i class="fa fa-pencil-square-o" style="font-size:18px"></i> create post</a>
                                        </li> -->
                                    </ul> 
                                </div>
                            </div>
                            <div class="modal-body" id="editProblemHtml">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal editproblem end-->
                
                <!-- Modal edit post-->
                <div id="myPostEditModal" class="modal fade" role="dialog">
                    <div class="modal-dialog modal-md">

                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header text-center" style="padding: 15px 15px 0px 15px!important;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <!-- <h3>Edit Problem</h3> -->
                                <div class="start-post"> 
                                    <!-- <i class="fa fa-calendar-plus-o" style="font-size:18px"></i> <a href="#" id="post_problem">post problem</a>
                                        <span>|</span> -->
                                        <!-- <i class="fa fa-pencil-square-o" style="font-size:18px"></i><a href="">create post</a> -->
                                        <ul class="nav nav-tabs top-post-card">
                                        <!-- <li style="border-right: 1px solid #e5e5e5;" class="active">
                                            <a data-toggle="tab" href="#tab1" id="post_problem"><i class="fa fa-calendar-plus-o" style="font-size:18px"></i> Edit problem</a>
                                        </li>  -->
                                        <li class="hidden"><a href="#business_tab" data-toggle="tab">Summary</a></li>
                                        <li>
                                            <a data-toggle="tab" href="#tab3Edit"><i class="fa fa-pencil-square-o" style="font-size:18px"></i> Edit post</a>
                                        </li>
                                    </ul> 
                                </div>
                            </div>
                            <div class="modal-body" id="editPostHtml">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal editpost end-->
                
                
                <!-- Modal chargeup users-->
                <div id="chargeupUsersDetailModal" class="modal fade" role="dialog">
                    <div class="modal-dialog modal-md">

                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header text-center" style="padding: 15px 15px 0px 15px!important;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <p style="float: left;font-size: 20px;" id='headingFor'></p>
                            </div>
                            <div class="modal-body" id="chargeUpUsersHtml" style="overflow: auto;">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal chargeup users end-->
                
                
                <!-- Modal edit share post-->
                <div id="mysharePostEditModal" class="modal fade" role="dialog">
                    <div class="modal-dialog modal-md">

                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header text-center" style="padding: 15px 15px 0px 15px!important;">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <!-- <h3>Edit Problem</h3> -->
                                <div class="start-post"> 
                                    <!-- <i class="fa fa-calendar-plus-o" style="font-size:18px"></i> <a href="#" id="post_problem">post problem</a>
                                        <span>|</span> -->
                                        <!-- <i class="fa fa-pencil-square-o" style="font-size:18px"></i><a href="">create post</a> -->
                                        <ul class="nav nav-tabs top-post-card">
                                        <!-- <li style="border-right: 1px solid #e5e5e5;" class="active">
                                            <a data-toggle="tab" href="#tab1" id="post_problem"><i class="fa fa-calendar-plus-o" style="font-size:18px"></i> Edit problem</a>
                                        </li>  -->
                                        <li class="hidden"><a href="#business_tab" data-toggle="tab">Summary</a></li>
                                        <li>
                                            <a data-toggle="tab" href="#tab3Edit"><i class="fa fa-pencil-square-o" style="font-size:18px"></i> Edit Shared Post</a>
                                        </li>
                                    </ul> 
                                </div>
                            </div>
                            <div class="modal-body" id="sharePostHtml">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal edit share post end-->
                
                <section class="main">
                    <div class="wrapper">
                        <div class="left-col">


                        </div>
                    </div>
                </section>
                
                <!-- share modal start --> 
                <div class="modal fade" id="shareModalProblem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content" style="padding: 30px;">
                            <div class="modal-header" style="border-bottom: 1px solid #3c0;">
                                <h5 class="modal-title" id="exampleModalLabel">Share a post</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -20px!important;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="padding: 15px 15px 0px 15px;margin-bottom: -21px;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="image">
                                            <img class="media-object img-circle" src="https://www.sociocharge.com/members/upload/sociocharge.jpg" alt="profile" style="width: 60px;height: 60px;">
                                        </div>
                                        <div class="name" style="margin-left: 70px;margin-top: -60px;">
                                            <h4>Sulaiman</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="margin-top: 30px;">
                                        <!-- <label class="form-label" for="share_thought">Share your thoughts</label> -->
                                        <textarea class="form-input" name="share_thought" id="share_thought" placeholder="Share your thoughts"></textarea>
                                    </div>
                                    <div class="col-md-12" style="margin-top: 30px;">
                                        <div class="panel panel-default" style="border-radius: 20px 20px 0px 0px;">
                                            <div class="panel-body">
                                                <div class="col-md-12">
                                                    <div class="image">
                                                        <img class="media-object img-circle" src="https://www.sociocharge.com/members/upload/sociocharge.jpg" alt="profile" style="width: 60px;height: 60px;">
                                                    </div>
                                                    <div class="name" style="margin-left: 70px;margin-top: -60px;">
                                                        <span class="pull-left"><h4>Andril H<br><small>19 July 2021</small></h4></span>
                                                        <span class="pull-right" style="color:#33cc00">View orignal</span>
                                                    </div> 
                                                </div>
                                                <div class="col-md-12 m-t-20">
                                                    <p class="addReadMore showlesscontent"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Post</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--share modal end  -->
                
                <!-- rate comment modal start --> 
                <div class="modal fade" id="rateCommentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Rate the comment</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="sel1">Select Comment Ratings.</label>
                                    <select class="form-control" id="cmntRating">
                                        <option value="">--Select--</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div> 
                                <input type="hidden" name="postIdCmnt" id="postIdCmnt" value="">
                                <input type="hidden" name="cmntId" id="cmntId" value="">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary submitCmntRating" data-dismiss="modal">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--rate comment modal end  -->
                <form class="post-form p-t-20 m-b-15 hidden" id="postfeed" method="post" enctype="multipart/form-data">
                    <div class="col-lg-12 about-autor hidden-sm hidden-md">
                        <div class="post__author inline-items m-b-5 m-t-5">
                            <img src="<?=$uimg?>" alt="author">
                            <div class="author-date">
                                <a class="h6 post__author-name fn" href="#"><?=$_SESSION['name']?></a>
                                <div class="post__date">
                                    <time class="published" datetime="2004-07-24T18:18">
                                        Just Now
                                    </time>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="form-group m-b-0">
                        <label class="form-label" for="write">Post a problem you wish to solve.</label>
                        <textarea class="form-input" name="comment" id="write"></textarea>
                    </div>
                    <div class="col-lg-12 img-scroll m-b-5 m-t-5 list-inline">
                        <div>
                            <img src="" id="profile-img-tag" class="img-responsive" />
                            <a href="javascript:void()" class="close-img"><i class="icon close-i"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-12 post-btn-sticky m-10 m-t-0">
                        <div class="row">
                            <div class="col-md-6 col-xs-2">
                                <div class="upload">
                                    <input type="file" name="image1" id="image1">
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-10 text-right">
                                <button type="reset" class="form-button-cancel">Cancel</button>
                                <!--<button class="form-button" id="formpost" data-loading-text="<span class='glyphicon glyphicon-repeat spin'></span> Posting" >Post</button>-->
                                <button class="form-button" id="formpost" disabled>Post 
                                    <!-- <span class="loader-wrap"><span class="loader-content"><span class="loader-spin"></span></span> -->
                                    
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                
                
                <!-- <div class="inner">-->
                    <input type="hidden" name="postno" id="postno" value="1">
                    <div class="col-lg-12">  
                      <div id="loading-image-filter" class="hidden"><center><img style="height: auto;width: 25px;" src="https://www.sociocharge.com/upload/loading2.gif"></center></div>
                      <div class="row inner" id="scposts">

                        <?php #echo $objUiProducts->listPosts('','0',$n);?>
                        <?php #echo $objUiProducts->listProblemPosts('','0',$n,'');?>

                    </div> 

                    <div class="p-30">&nbsp;</div>
                    </div><?php }?>

                </div>

                <div class="col_widget">
                    <!-- Since there is conflict in files ui_productstest and ui_products; both pagination of feeds and initiatives are not working. Therefore for time being it is hard coded -->

            <!--  <ul class="listing_sort list-inline">
                <li>
                <div class="form-horizontal">
                <div class="form-group m-b-0">
                <label for="inputEmail3" class="col-sm-12 control-label hidden-xs">Filter By:</label>
                <div class="col-sm-12">
                <select id="filter_by" class="form-control">
                <option value="">--Select--</option>
                <option value="Post">Posts</option> 
                <option value="Problem">Problems</option> 
                </select>
                </div>
                </div>
                </div>
                </li>
                
                <li>
                <div class="form-horizontal">
                <div class="form-group m-b-0">
                <label for="inputEmail3" class="col-sm-12 control-label hidden-xs">Sort By:</label>
                <div class="col-sm-12">
                <select id="sorting" class="form-control">
                <option value="">--Select--</option>
                <option value="recent">Recent</option> 
                <option value="high_charged">High Charged</option> 
                </select>
                </div>
                </div>
                </div>
                </li>
            </ul> -->
            
            <!-- Initiatives start -->
             <!--  <div class="card profile_card m-b-15"> 
              <ul class="list-unstyled profile_s_g_b m-b-0" >
                    <li><span style="color:black">Explore ongoing actions ...</span></li>
                    <li><a href="/impact-lab" style="color:black" > <span style ="height: 10px;
                    width: 10px;
                    background-color: #bbb;
                    border-radius: 20%;
                    display: inline-block;"></span> Impact lab</a></li>
                    <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Innovation & Entrepreneurship</em>
                    
                    <li><a href="/challenges.php" style="color:black" ><span style ="height: 10px;
                    width: 10px;
                    background-color: #bbb;
                    border-radius: 20%;
                    display: inline-block;"></span> Open innovation challenges</a></li>
                    
                    <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Compete to win</em>
                    
                    <li><a href="/gallery.php" style="color:black" ><span style ="height: 10px;
                    width: 10px;
                    background-color: #bbb;
                    border-radius: 20%;
                    display: inline-block;"></span> People connect gallery</a></li>
                    <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Engagements accelerating impact</em>
                    
                    <hr>
                    <li><span style="color:black">Explore organisations ...</span></li>
                    
                    <li><a href="/brands" style="color:black" ><span style ="height: 10px;
                    width: 10px;
                    background-color: #bbb;
                    border-radius: 20%;
                    display: inline-block;"></span> Businesses</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp  |  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp<a href="/causes" style="color:black"><span style ="height: 10px;
                    width: 10px;
                    background-color: #bbb;
                    border-radius: 20%;
                    display: inline-block;"></span> NGOs</a></li>
                    
                </ul> 
            </div> --> 

            <!--
            <div class="col_widget "> 
                <div class="card m-b-15">
                    <div class="initiatives carousel slide" id="carousel-example-generic" data-ride="carousel">
                        <h4 class="p-20">
                            <span>Initiatives</span>
                            <p class="controls m-b-0">
                                
                                <a href="#carousel-example-generic" role="button" data-slide="prev">
                                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a href="#carousel-example-generic" role="button" data-slide="next">
                                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </p>
                        </h4>
                        
                        <div class="carousel-inner" role="listbox"> 
                            <?php //echo $objUiProducts->listCampIni('','me')?>        
                        </div>
                        <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover More</button>
                    </div>            
                </div>
            </div> 

-->


            <!-- Initiatives end -->
           


           <div class="card profile_card m-b-15">  
            
                <h4 class="p-20">Discover organisations.</h4>
               <center><a href="https://www.sociocharge.com/brands" style="color:grey" >Businesses</a>  | 
               <a href="https://www.sociocharge.com/causes" style="color:grey" >NGOs</a></center><br><br>     
            
           </div>

        
        <div class="card list_widget m-b-15">
            <h4 class="p-20">Clubs to assist your career goals.</h4>
            <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
            
            </ul>
            <span class="btn btn-link btn-block view_more">Coming soon..</span>
        </div>
        
         <div>
                <!-- Join Event Message--> 
                <h6 class="p-20"><a href="/about-us.php" target="_blank" style="color:grey" >About</a> | <a href="/leadership.php" target="_blank" style="color:grey" >Leadership</a> <!--| <a href="/faq.php" target="_blank" style="color:grey" >FAQs</a>--> | <a href="/terms-conditions.php" target="_blank" style="color:grey" >T & Cs</a> | <a href="/privacy_policy.php" target="_blank" style="color:grey" >Privacy policy</a> | <a href="/refund-policy.php" target="_blank" style="color:grey" >Refund policy</a> | <a href="javascript:void(0)" data-toggle="modal" data-target="#contactUs" style="color:grey" >Contact</a></h6>
                <ul align="center" class="list-inline social_nav m-b-5">
                    <li><a href="https://www.facebook.com/sociocharge/" rel="nofollow" target="_blank" class="facebook"><i class="i i_facebook"></i></a></li>
                    <li><a href="https://twitter.com/sociocharged" rel="nofollow" target="_blank" class="twitter"><i class="i i_twitter"></i></a></li>
                    <!--<li><a href="javascript:void(0)" class="google-plus"><i class="i i_google-plus"></i></a></li>-->
                    <li><a href="https://www.linkedin.com/company/sociocharge/" rel="nofollow" target="_blank" class="linkedin"><i class="i i_linkedin"></i></a></li>
                    <hr>
                    <li><h6>Copyrights ©Sociocharge 2023</h6></li>
                </ul>

            </div>  
        
        

    </div>
</div>

<?php include("footer_home.php")?>
<script type="text/javascript" src="js/lazysizes.min.js" defer></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js" defer></script>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src='lib/jquery.mentiony.js?ver=1' type='text/javascript'></script> 
<script type="text/javascript" src="lib/jquery.caret.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/js/jquery.atwho.min.js"></script>
<!-- for tags and hashtags start -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script type="text/javascript">
/* Derrived from: https://stackoverflow.com/a/6035265/1762224 */
function linkify(inputText) {
    var replacedText, replacePattern1, replacePattern2, replacePattern3;

    //URLs starting with http://, https://, or ftp://
    replacePattern1 = /(\b(https?|ftp):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/gim;
    replacedText = inputText.replace(replacePattern1, '<a href="$1" target="_blank">$1</a>');

    //URLs starting with "www." (without // before it, or it'd re-link the ones done above).
    replacePattern2 = /(^|[^\/])(www\.[\S]+(\b|$))/gim;
    replacedText = replacedText.replace(replacePattern2, '$1<a href="http://$2" target="_blank">$2</a>');

    //Change email addresses to mailto:: links.
    replacePattern3 = /(([a-zA-Z0-9\-\_\.])+@[a-zA-Z\_]+?(\.[a-zA-Z]{2,6})+)/gim;
    replacedText = replacedText.replace(replacePattern3, '<a href="mailto:$1">$1</a>');

    return replacedText;
}
function onPastePlainText (e){
    console.log(e);
  var pastedText = undefined;
  if (window.clipboardData && window.clipboardData.getData) { // IE
    pastedText = window.clipboardData.getData('Text');
  }
  else if (e.originalEvent.clipboardData && e.originalEvent.clipboardData.getData) {
    pastedText = e.originalEvent.clipboardData.getData('text/plain');
  }

  //alert(pastedText);
  e.dispatchEvent(new KeyboardEvent('keydown', {'key': 'a'}));
  e.target.textContent = linkify(pastedText);
  e.preventDefault();
  return false;
}


    function loadAgainPostProblem() {
        $.ajax({
            url: '/morepostsproblem.php?nn=1&mn=<?php echo $n;?>',
            type: 'POST',
            async: false,
            success: function (data) {
                //   alert(data)
                setTimeout(function() {

                    $("#scposts").append(data);
                    AddReadMore();
                    $('#loading-image').hide();
                    //$("html, body").animate({ scrollTop: "0" });

                    $('.main').removeClass('hidden'); 
                    $('#clickmorepost').removeClass('hidden'); 
                     //$(this).resize();
                 }, 1000);


            },
        });
    }

    function AddReadMore() {
        //This limit you can set after how much characters you want to show Read More.
        var carLmt = 300;
        // Text to show when text is collapsed
        var readMoreTxt = " ... Show More";
        // Text to show when text is expanded
        var readLessTxt = " Show Less";
        
        
        //Traverse all selectors with this class and manupulate HTML part to show Read More
        $(".addReadMore").each(function() {
            if ($(this).find(".firstSec").length)
                return;
            
            var allstr = $(this).text();
            if (allstr.length > carLmt) {
                var firstSet = allstr.substring(0, carLmt);
                var secdHalf = allstr.substring(carLmt, allstr.length);
                var strtoadd = firstSet + "<span class='SecSec'>" + secdHalf + "</span><span class='readMore'  title='Click to Show More'>" + readMoreTxt + "</span><span class='readLess' title='Click to Show Less'>" + readLessTxt + "</span>";
                $(this).html(strtoadd);
            }
            
        });
        //Read More and Read Less Click Event binding
        $(document).on("click", ".readMore,.readLess", function() {
            $(this).closest(".addReadMore").toggleClass("showlesscontent showmorecontent");
        });
    }
    function readURLTemp(input) {

       var reader = new FileReader(); 
       $.each(input.files,function(i) {
        reader.onload = function (e) {
            var container = $('#blah');
            var image = $('<img>').attr('src', e.target.result).width(150);
            image.appendTo(container);
        };
        reader.readAsDataURL(input.files[i]);
    });
   }

   $(document).ready(function() {

      $.ajax({
        url: '/morepostsproblem.php?nn=1&mn=<?php echo $n;?>',
        type: 'POST',
        success: function (data) {
                  // alert()
                  setTimeout(function() {
                    $("#scposts").append(data);
                    AddReadMore();
                    $('#loading-image').hide();
                    $('.main').removeClass('hidden'); 
                    $('#clickmorepost').removeClass('hidden'); 
                    $("#scposts").resize();
                }, 1000);

              },
              cache: false,
              contentType: false,
              processData: false
          });
   //$("#scposts").resize();
});
   $(document).ready(function() {
    if (window.File && window.FileList && window.FileReader) {
        $("#problemTypeImage").on("change", function(e) {
          var files = e.target.files,
          filesLength = files.length;
          for (var i = 0; i < filesLength; i++) {
            var f = files[i]
            var fileReader = new FileReader();
            fileReader.onload = (function(e) {
              var file = e.target;
              $("<span class=\"pip\">" +
                "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
                "<br/><span class=\"remove\">Remove image</span>" +
                "</span>").insertAfter("#problemTypeImage");
              $(".remove").click(function(){
                $(this).parent(".pip").remove();
            });

          // Old code here
          /*$("<img></img>", {
            class: "imageThumb",
            src: e.target.result,
            title: file.name + " | Click to remove"
        }).insertAfter("#files").click(function(){$(this).remove();});*/

    });
            fileReader.readAsDataURL(f);
        }
        console.log(files);
    }); 

        $(document).on("click", '.glyphicon-triangle-right',function(e) {
            var totalApend = '';
            var postTeId = $(this).attr('postid');
            var addUpTo = parseInt($(this).attr('addUpTo')); 
            var disabledTo = parseInt($(this).attr('addUpTo')) - 1; 
            var apendHtml = parseInt($('#'+postTeId+'Span').html());
            if(apendHtml != addUpTo){
                   totalApend = apendHtml + 1;
                   $('#'+postTeId+'Span').html(totalApend);
            }
            if(apendHtml == disabledTo){
                $(this).attr('disabled', true);
                $(this).css('pointer-events','none');
                $('.glyphicon-triangle-left').attr('disabled', false);
                $('.glyphicon-triangle-left').css('pointer-events','inherit');
            }
            // alert(apendHtml);
        });

        $(document).on("click", '.glyphicon-triangle-left',function(e) {
            var postTeId = $(this).attr('postid');
            var addUpTo = parseInt($(this).attr('addUpTo')); 
            var apendHtml = parseInt($('#'+postTeId+'Span').html());
            if(apendHtml != 1){
                   var totalApend = apendHtml - 1;
                   $('#'+postTeId+'Span').html(totalApend);
            }
            if(apendHtml == 2){
                $(this).attr('disabled', true);
                $(this).css('pointer-events','none');
                $('.glyphicon-triangle-right').attr('disabled', false);
                $('.glyphicon-triangle-right').css('pointer-events','inherit');
            }
            // alert(apendHtml);
        });

        $("#postImage").on("change", function(e) {
          var files = e.target.files,
          filesLength = files.length;
          for (var i = 0; i < filesLength; i++) {
            var f = files[i]
            var fileReader = new FileReader();
            fileReader.onload = (function(e) {
              var file = e.target;
              $("<span class=\"pip\">" +
                "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
                "<br/><span class=\"remove\">Remove image</span>" +
                "</span>").insertAfter("#postImage");
              $(".remove").click(function(){
                $(this).parent(".pip").remove();
            });

          // Old code here
          /*$("<img></img>", {
            class: "imageThumb",
            src: e.target.result,
            title: file.name + " | Click to remove"
        }).insertAfter("#files").click(function(){$(this).remove();});*/

    });
            fileReader.readAsDataURL(f);
        }
        console.log(files);
    });
    } else {
        alert("Your browser doesn't support to File API")
    }
    $('#myPostProblemModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset'); 
        $(".pip").empty(); 
        $(".mentiony-content").empty(); 
        $("#relevant_tags").val('');
        $("#categories_industry").val('').trigger('change');
        $(".sdg").val('').trigger('change'); 
        $("#createTab3").css("pointer-events", "inherit");
        $("#createTab3").css("background-color", "transparent");
    })

    $('#myPostProblemEditModal').on('hidden.bs.modal', function () {
        $(this).find('form').trigger('reset');
        $(".mentiony-content").empty(); 
        $("#categories_industry_edit").val('').trigger('change');
        $(".sdg_edit").val('').trigger('change'); 
    })


    //$('#loading-image').removeClass('hidden'); 

});
   $(document).ready(function() {
    $(document).on("click", '#allFilter', function(){
     $('#allFilter').removeClass('activeFilter');
     $('#allFilter').addClass('activeFilter');
     $('#postFilter').removeClass('activeFilter');
     $('#problemFilter').removeClass('activeFilter');
     $("#sorting option[value=3]").addClass('hidden');
        // $('#postFilterTemp').removeClass('hidden');
        // $('#problemFilterTemp').addClass('hidden');
    });

    $(document).on("click", '#postFilter', function(){
        $('#allFilter').removeClass('activeFilter');
        $('#postFilter').addClass('activeFilter');
        $('#problemFilter').removeClass('activeFilter');
        $("#sorting option[value=3]").addClass('hidden');
        // $('#postFilterTemp').removeClass('hidden');
        // $('#problemFilterTemp').addClass('hidden');
    });

    $(document).on("click", '#problemFilter', function(){
     $('#allFilter').removeClass('activeFilter');
     $('#postFilter').removeClass('activeFilter');
     $("#sorting option[value=3]").removeClass('hidden');
     $('#problemFilter').addClass('activeFilter');
       //  $('#postFilterTemp').addClass('hidden');
       // $('#problemFilterTemp').removeClass('hidden');
   });

    $(document).on("click", '.postFilter', function(){
       $("#scposts").html(''); 
       $('#loading-image-filter').removeClass('hidden');
       var filter_by = $(this).attr("data-val"); 

       var sort_by = $("#sorting").val();
       if(sort_by == 3 && filter_by !='Problem'){
        $("#sorting").val('1');
        $("#sorting").trigger('change');
        sort_by = 1;
    }

             // alert(filter_by); 
            //alert(filter_by+ " - " +sort_by); 
            $.ajax({
                type: "POST",
                url: "ajax/problemSorting.php",
                data: {filter_by:filter_by,sort_by:sort_by},
                success: function(data)
                {
                    $('#loading-image-filter').addClass('hidden');
                    $("#scposts").html(data);
                    // AddReadMore();                        
                }
            });
        });

    $(document).on("change", '#sortingTemp', function(){
       $("#scposts").html(''); 
       $('#loading-image-filter').removeClass('hidden');
       var filter_by = $(".activeFilter").attr("data-val"); 
       var sort_by = $("#sorting").val();

            // alert(filter_by); 
             //alert(sort_by); 
             $.ajax({
                type: "POST",
                url: "ajax/problemSorting.php",
                data: {filter_by:filter_by,sort_by:sort_by},
                success: function(data)
                { 
                    $('#loading-image-filter').addClass('hidden');
                    $("#scposts").html(data);
                    // AddReadMore();   
                }
            });
         });

    $(document).on("change", '#sorting', function(){
       $("#scposts").html(''); 
       $('#loading-image-filter').removeClass('hidden');
       var filter_by = $(".activeFilter").attr("data-val"); 
       var sort_by = $("#sorting").val();
       if(sort_by != 'Problem'){
        $("#sorting option[value=3]").addClass('hidden');
    }
    else{
     $("#sorting option[value=3]").removeClass('hidden');
 }
            // alert(filter_by); 
            // alert(sort_by); 
            $.ajax({
                type: "POST",
                url: "ajax/problemSorting.php",
                data: {filter_by:filter_by,sort_by:sort_by},
                success: function(data)
                { 
                    $('#loading-image-filter').addClass('hidden');
                    $("#scposts").html(data);
                    // AddReadMore();   
                }
            });
        });

        //    $('#filter_by,#sorting').change(function(e){
        //   alert("test123");
        //   var filter_by = $("#filter_by").val();
        //   var sorting = $("#sorting").val();
        //      // alert(dataString);
        //      $.ajax({
        //       type: "POST",
        //       url: "ajax/problemSorting.php",
        //       data: {filter_by:filter_by,sorting:sorting},
        //       success: function(data)
        //       { 
        //         $("#scposts").html(data);                        
        //     }
        // });
        //  });
        
        
        $('.categories_industry').select2();
        $('.causes').select2();
        // $('.sdg').select2();
        $(".sdg").select2({
            multiple:true,
            maximumSelectionLength: 3,
            templateResult: formatState,
            templateSelection: formatState
        });
        $(".causes").select2({
            multiple:true,
            maximumSelectionLength: 3
        });
        
        function formatState (opt) {
            if (!opt.id) {
                return opt.text.toUpperCase();
            } 
            
            var optimage = $(opt.element).attr('data-image'); 
            // console.log(optimage)
            if(!optimage){
                return opt.text.toUpperCase();
            } else {                    
                var $opt = $(
                    '<span><img src="' + optimage + '" style="width:25px!important;height: 17px !important;margin: 0px!important;padding:0px!important;" /> ' + opt.text.toUpperCase() + '</span>'
                    );
                return $opt;
            }
        }
    });
$(document).on("click", 'div[name=mention1], div[name=mention2], div[name=mention3], div[name=mention4], div[name=mention5], div[name=replytext], div[name=replycomment]', function(){
        // $('div[name=mention1], div[name=mention2], div[name=mention3]').trigger("click");
        // alert('test');
        $(this).mentiony({
            onDataRequest: function (mode, keyword, onDataRequestCompleteCallback) {
                $.ajax({
                    method: "GET",
                    url: "select.php?term="+ keyword,
                    dataType: "json",
                    success: function (response) {

                        var data = response;
                        
                        // NOTE: Assuming this filter process was done on server-side
                        data = jQuery.grep(data, function( item ) {
                            return item.name.toLowerCase().indexOf(keyword.toLowerCase()) > -1;
                        });
                        // End server-side
                        
                        // Call this to populate mention.
                        onDataRequestCompleteCallback.call(this, data);
                    }
                });
            }
        });
    });
    //                             $(document).on("click", 'div[name=mention1], div[name=mention2], div[name=mention3], div[name=mention4], div[name=mention5]', function(){
    //    // $('div[name=mention1], div[name=mention2], div[name=mention3]').trigger("click");
    
    //    $(this).mentiony({
    //       onDataRequest: function (mode, keyword, onDataRequestCompleteCallback) {
    //         $.ajax({
    //           method: "GET",
    //           url: "select.php?term="+ keyword,
    //           dataType: "json",
    //           success: function (response) {
    //             var data = response;
    
    //         // NOTE: Assuming this filter process was done on server-side
    //         data = jQuery.grep(data, function( item ) {
    //             return item.name.toLowerCase().indexOf(keyword.toLowerCase()) > -1;
    //         });
    //         // End server-side
    
    //         // Call this to populate mention.
    //         onDataRequestCompleteCallback.call(this, data);
    //     }
    // });
    //     }
    // });
    // });
    
    $('.postMention').click(function() {

        var post_text =  $('div[name=mention1]').val();
        // alert(post_text);
        // if(post_text != '')
        // {
        //     var post_data = "text="+encodeURIComponent(post_text);
        //     $.ajax({
        //         type: "POST",
        //         data: post_data,
        //         url: 'post.php',
        //         success: function(msg) {
        //             if(msg== 1)
        //             {
        //                 alert('Something Went Wrong!');
        //             } else {
        //                 $("#post_updates").prepend(msg);
        
        //                 $("textarea.mention").mentionsInput('reset');
        //             }
        //         }
        //     });
        // } else {
        //     alert("Post cannot be empty!");
        // }
        
    });
</script>
<!-- for tags and hashtags end -->
<script type="text/javascript">
    // Sticky Sidebar
    $(document).ready(function() {
        $('.col_widget, .col_post')
        .theiaStickySidebar({
            additionalMarginTop:90,
            additionalMarginBottom:15
        });
    });
    
    $('#textShareInput').focus(function(e){
        e.preventDefault();
        // $('#myPostProblemModal').modal('show');
        $('#post_problem_create').trigger('click'); 
    });
    
    $('textarea').focus(function(){
        $(this).parents('.form-group').addClass('focused');
    });
    
    $('textarea').blur(function(){
        var inputValue = $(this).val();
        if ( inputValue == "" ) {
            $(this).removeClass('filled');
            $(this).parents('.form-group').removeClass('focused');
        } else {
            $(this).addClass('filled');
        }
    })
    /*$(document).ready(function(){
        $("#postfeed").hide();
        $("#signinbtn").click(function(){
        $("#postfeed").show();
        $("#signin").hide();
        });
    });*/
    
    $("#write").keyup(function(){
        el = $(this);
        // $("#charNum").text(el.val().length);
        
        if(el.val().length > 10){
            $('#formpost').attr('disabled', false);
        } else {
            $('#formpost').attr('disabled', true);
        }
    });
    function readURL(input) {

        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("form#postfeed").submit(function(e) {
        e.preventDefault();
        var com = $("#write").val();
        //var im = e.target.files[0];
        
        var formData = new FormData(this);
        
        $("#formpost").prop('disabled', true);
        //  $(".loading").css("display", "block");
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
            success: function (data) {

                var result = $.parseJSON(data); 
                $("#write").val('');
                $("#formpost").prop('disabled', true);
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
                $("#feedmsg").show();
                var viewPost = 'Your post has been posted successfully! &nbsp; &nbsp;<a href="javascript:history.go(0)"> View Post</a>';
                $("#feedmsg").html(viewPost);
                
                $(".post-form").removeClass("full");
                $(".form-group").removeClass("focused");
                //$("body").removeClass("overflow");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    
    $('.shareData').on('click', function() { 
        $(this).addClass('active');
    });
    
    $(document).on("click",".saveProblem",function(e) {
        var id = $(this).attr("title");
        var thisVar =$(this);
        // alert(id);
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&save=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                thisVar.addClass("active");
                if(data == 2){
                    // alert('Save this post');
                    var saveTxtMsg = "Post Removed From Saved";
                    $("#saveTextShows"+id).html('Save this post');
                }else if(data == 1){
                    // alert('Post remove from save');
                    var saveTxtMsg = "Post Saved";
                    $("#saveTextShows"+id).html('Post remove from save');
                }
                swal(
                    saveTxtMsg,
                    "",
                    'success',
                    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click",".flagProblem",function(e) {
        e.preventDefault();
        var flagFor = $(this).attr("flag-for");
        if(flagFor == 2){
            var id = $(this).attr("cmt-id")
        }else{
            var id = $(this).attr("title");
        }
        // alert(id);
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&flagFor='+flagFor,
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                swal(
                    data,
                    "",
                    'success',
                    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    var editBtnlock = false;
    $(document).on("click", ".editComment",function(e) {
        e.preventDefault();
        $(".cancelCmntBtn").trigger("click");
        var thisEditBtn = $(this);
        var cid = thisEditBtn.attr('cmt-id');
        var post_id = thisEditBtn.attr('title');
        var thisCommentBox = $("#commentEdit"+cid);
        var thisCommentBoxValue =thisCommentBox.html(); 
         //alert(thisCommentBoxValue); 

        //thisCommentBox.prop("contenteditable","true");
        //$("#commentEdit"+cid).focus();
        if(!editBtnlock){
            thisCommentBox.mentiony({
                onDataRequest: function (mode, keyword, onDataRequestCompleteCallback) {
                    $.ajax({
                        method: "GET",
                        url: "select.php?term="+ keyword,
                        dataType: "json",
                        success: function (response) {
                            var data = response;

                        // NOTE: Assuming this filter process was done on server-side
                        data = jQuery.grep(data, function( item ) {
                            return item.name.toLowerCase().indexOf(keyword.toLowerCase()) > -1;
                        });
                        // End server-side
                        
                        // Call this to populate mention.
                        onDataRequestCompleteCallback.call(this, data);

                    }
                });
                }
            });
        }
            //thisCommentBox.val(decodeHtml(comment_text_edit));
            thisCommentBox.trigger("click");

//$('#showCommentBox+'+id+' > .mentiony-content').focus();
setTimeout(function() {

   thisCommentBox.siblings('.mentiony-content').focus().html(thisCommentBoxValue);
                 //thisCommentBox.siblings('.mentiony-content').
                 thisCommentBox.siblings('.mentiony-content').after('<div class="m-t-5 p-3 m-l-10 buttonDiv" cmt-id="'+cid+'" id="#commentEditBtn'+cid+'"><button class="cancelCmntBtn btn contentEditBtn m-r-10" cmt-id="'+cid+'"><i class="glyphicon glyphicon-trash"></i> cancel</button><button class="submitCmntBtn btn contentEditBtn" post-id="'+post_id+'" cmt-id="'+cid+'"><i class="glyphicon glyphicon-check"></i> Submit</button></div>');
                 if(!editBtnlock){
                    thisEditBtn.trigger("click");
                    $("#commentEdit"+cid).siblings('.mentiony-content').prop("contenteditable","true"); 
                    editBtnlock = true;
                }
                console.log('DONE COOMPLETE +'+cid);

            }, 50);


         // $('.mentiony-content').html(decodeHtml(comment_text_edit)); 
     });
    
    // $(document).on("click", ".editReplyComment",function(e) {
    //     e.preventDefault();
    //     var cid = $(this).attr('cmt-id');
    //     // alert(cid); 
    //     $("#commentReplyEdit"+cid).prop("contenteditable","true");
    //     $("#commentReplyEdit"+cid).focus();
    //     $("#commentReplyEdit"+cid).after('<div class="m-t-5 p-3 m-l-20 buttonDiv" cmt-id="'+cid+'" id="#commentEditBtn'+cid+'"><button class="submitCmntBtn btn btn-success btn-sm" cmt-id="'+cid+'">Submit</button><button class="cancelCmntBtn btn btn-sm btn-danger" cmt-id="'+cid+'">cancel</button></div>');
    // });
    
    $(document).on("click", ".cancelCmntBtn",function(e) {
        e.preventDefault();
        var cid = $(this).attr('cmt-id');
        editBtnlock = false; 
        // $("#commentEdit"+cid).prop("contenteditable","false");
        $("#commentEdit"+cid).siblings('.mentiony-content').prop("contenteditable","false"); 
        $(".buttonDiv").html('');
    });
    
    $(document).on("click", ".submitCmntBtn",function(e) {
        e.preventDefault();
        // alert('test');
        var comment_id = $(this).attr('cmt-id');
        var post_id = $(this).attr('post-id');
        var comment = $("#commentEdit"+comment_id).val(); 
        //alert(comment);
        $.ajax({
            type: 'POST',
            // url: 'ajax/timeline/feedComment.php?comment_id='+comment_id+'&comment='+comment+'&editComment=1',
            url: 'ajax/timeline/feedComment.php', 
            data:{post_id:post_id,comment_id:comment_id,comment:comment,editComment:1}, 
            success: function (result) {
                //   alert(data)
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                // swal(
                //     result,
                //     "",
                //     'success',
                //     )
                $("#commentEdit"+comment_id).siblings('.mentiony-content').prop("contenteditable","false"); 
                editBtnlock = false; 
                $(".buttonDiv").html('');
            }
        }); 
    });
    
    $(document).on("click", ".delComment",function(e) {

        var id = $(this).attr("title");
        var comment_id = $(this).attr("cmt-id");
        // alert(id);
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&comment_id='+comment_id+'&delComment=1',
            type: 'POST',
            
            success: function (data) {
                $(".commentDivId"+comment_id).remove();
                //   alert(data)
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                
                $.ajax({
                    type: "post",
                    url: 'ajax/timeline/feedComment.php?post_id='+id+'&countCmnt=1&CountCmntType=1',
                    type: 'POST',
                    success: function (data) {
                        $("#postCommentTotal"+id).html(data+' Comment');
                    }
                });
                
                swal(
                    data,
                    "",
                    'success',
                    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click", ".delCommentReply",function(e) {

        var id = $(this).attr("title");
        var comment_id = $(this).attr("cmt-id");
        var mainCmtId = $(this).attr("mainCmtId");
        // alert(id);
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&comment_id='+comment_id+'&delComment=1',
            type: 'POST',
            
            success: function (data) {
                $(".commentDivId"+comment_id).remove();
                //   alert(data)
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                $.ajax({
                    type: "post",
                    url: 'ajax/timeline/feedComment.php?post_id='+id+'&countReplyCmnt=1&comment_id='+mainCmtId,
                    type: 'POST',
                    success: function (data) {
                        $("#replyCommentId"+mainCmtId).html(data+' Replies');
                    }
                });
                swal(
                    data,
                    "",
                    'success',
                    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click", ".submitCmntRating",function(e) {


        var cmntRating = $("#cmntRating").val();
        if (cmntRating=='') 
        {
            alert ('Please chose rating for comment');
            exit;
        }
        var postIdCmnt = $("#postIdCmnt").val();
        var cmntId = $("#cmntId").val();
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+postIdCmnt+'&comment_id='+cmntId+'&cmntRating='+cmntRating+'&rating_comment=1',
            type: 'POST',
            
            success: function (data) {
                $("#showRating"+cmntId).html("<i class='fa fa-graduation-cap'></i> Rating : "+cmntRating);
                swal(
                    data,
                    "",
                    'success',
                    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click", ".rateComment",function(e) {

        var post_id = $(this).attr("title");
        var comment_id = $(this).attr("cmt-id");
        $("#postIdCmnt").val(post_id);
        $("#cmntId").val(comment_id);
        $("#rateCommentModal").modal('show');
        // alert(id);
        // $.ajax({
        //     url: 'ajax/timeline/feedComment.php?post_id='+id+'&comment_id='+comment_id+'&delComment=1',
        //     type: 'POST',
        
        //     success: function (data) {
        //             //   alert(data)
        //             // $("#replytext"+id).val('');
        //             // $("#comment-box"+id).html("Post Saved.");
        //             swal(
        //                data,
        //                "",
        //                'success',
        //                )
        //         },
        //         cache: false,
        //         contentType: false,
        //         processData: false
        //     });
    });
    function decodeHtml(html) {
        var txt = document.createElement("textarea");
        txt.innerHTML = html;
        return txt.value;
    }
    var toggleFeedDroopdwon = false; //false == no click
    $("[data-toggle='dropdown']").click(function(e) {
        if(!toggleFeedDroopdwon){
            $(this).closest('.lazyloaded').css("z-index",2);
        }
        else{
            $(this).closest('.lazyloaded').css("z-index",0);
        }
        
        
    });
    
    $(document).on("click", ".editProblem",function(e) {

        e.preventDefault(); 
        var id = $(this).attr("title");
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&editProblem=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                $("#editProblemHtml").html(data);
                $('#myPostProblemEditModal').modal('show');
                
                $('div[name=mention3]').trigger("click");
                $('.mentiony-content').html(decodeHtml(post_text_edit));
                // $('.mention3').html(decodeHtml(post_text_edit));
                $('.mention3').val(decodeHtml(post_text_edit));
                //alert(post_text_edit);
                // alert($('div[name="mention3"]').val());
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 
    $(document).on("click",".editPost",function(e) {
        e.preventDefault();
        var id = $(this).attr("title");
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&editPost=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                $("#editPostHtml").html(data);
                $('#myPostEditModal').modal('show');
                
                $('div[name=mention4]').trigger("click");
                $('.mentiony-content').html(decodeHtml(post_text_edit));
                // $('.mention4').html(decodeHtml(post_text_edit));
                $('.mention4').val(decodeHtml(post_text_edit));
                //alert(post_text_edit);
                // alert($('div[name="mention4"]').val());
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click",".sharedPost",function(e) {

        e.preventDefault();
        var id = $(this).attr("title");
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&sharePost=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                $("#sharePostHtml").html(data);
                $('#mysharePostEditModal').modal('show');
                
                $('div[name=mention5]').trigger("click");
                $('.mentiony-content').html(decodeHtml(post_text_edit));
                // $('.mention5').html(decodeHtml(post_text_edit));
                $('.mention5').val(decodeHtml(post_text_edit));
                //alert(post_text_edit);
                // alert($('div[name="mention5"]').val());
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).on("click",".deleteProblem",function(e) {

        var id = $(this).attr("title");
        
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this post!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/timeline/feedComment.php?post_id='+id+'&deleteProblem=1',
                    type: 'POST',
                    
                    success: function (data) {
                        //   alert(data)
                        // $("#replytext"+id).val('');
                        // $("#comment-box"+id).html("Post Saved.");
                        swal(
                            data,
                            "",
                            'success',
                            )
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }
        });
    });
    
    $(document).on("click",".stopengagement",function(e) {
        var id = $(this).attr("title");
        var engVal = $(this).attr("engVal");
        var txtMsg = '';
        if(engVal == 1){
            txtMsg = "Once engagement stop, no one can comment or chargeup your post!";
        }else if(engVal == 0){
            txtMsg = "Once engagement start, again everyone can comment or chargeup your post!";
        }
        
        swal({
            title: "Are you sure?",
            text: txtMsg,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/timeline/feedComment.php?post_id='+id+'&engVal='+engVal+'&stopengagementProblem=1',
                    type: 'POST',
                    
                    success: function (data) {
                        //   alert(data)
                        // $("#replytext"+id).val('');
                        // $("#comment-box"+id).html("Post Saved.");
                        if(engVal == 1){
                            $("#stopengagement"+id).html('<i class="fa fa-stop"></i> Start engagement');
                            $('.stopengagement').attr("engVal","0");
                            $("#showEngageBox"+id).addClass('hidden');
                            $(".showAllCommentUser"+id).css({"pointer-events":"none"});
                        }else if(engVal == 0){
                            $("#stopengagement"+id).html('<i class="fa fa-stop"></i> Stop engagement');
                            $('.stopengagement').attr("engVal","1");
                            $("#showEngageBox"+id).removeClass('hidden');
                            $(".showAllCommentUser"+id).css({"pointer-events":"inherit"});
                        }
                        swal(
                            data,
                            "",
                            'success',
                            ) 
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }
        });
    });
    
    $(document).on('click','.showAllChargeupUserList',function(e) {
        var id = $(this).attr("title");
        var forDetail = $(this).attr("for");
        var chargeup_for = $(this).attr("chargeup_for");
        if(forDetail == 1){
            $('#headingFor').html('Chargeup Users');
        }else if(forDetail == 2){
            $('#headingFor').html('Commented Users');
        }else if(forDetail == 3){
            $('#headingFor').html('Shared Users');
        }
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&chargeup_for='+chargeup_for+'&forDetail='+forDetail+'&showAllChargeupUser=1',
            type: 'POST',
            success: function (data) { 
                $("#chargeupUsersDetailModal").modal('show');
                $("#chargeUpUsersHtml").html(data); 
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 

    
    
    $(document).on('click','.showAllPostShareUser',function(e) {
        var id = $(this).attr("title");
        var forDetail = $(this).attr("for");
        if(forDetail == 1){
            $('#headingFor').html('Chargeup Users');
        }else if(forDetail == 2){
            $('#headingFor').html('Commented Users');
        }else if(forDetail == 3){
            $('#headingFor').html('Shared Users');
        }
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&forDetail='+forDetail+'&showAllChargeupUser=1',
            type: 'POST',
            success: function (data) { 
                $("#chargeupUsersDetailModal").modal('show');
                $("#chargeUpUsersHtml").html(data); 
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 

    
    
    $(document).on('click','.showAllCommentUser',function(e) {
        var id = $(this).attr("title");
        var forDetail = $(this).attr("for");
        $.ajax({
            url: 'ajax/timeline/displayCommentFeed.php?post_id='+id,
            type: 'POST',
            success: function (data) {  
                $("#comment-box"+id).html(data); 
                $("#showCommentBox"+id).removeClass("hidden");

                $("#replytext"+id).trigger('click');
                setTimeout(function() {
             //$('#showCommentBox+'+id+' > .mentiony-content').focus();
             $('#replytext'+id).siblings('.mentiony-content').focus();
         }, 10);

                $(".comnt-box-link").removeClass("active");
        // $(".comnt-box").hide();
        $("#comment-box"+id).removeClass('hidden');
        $(this).addClass("active");
        // $(this).parent().parent().next().show();
    },
    cache: false,
    contentType: false,
    processData: false
}); 
    });

    $(document).on('click','.loadMoreCommentBtn',function(e) {
        e.preventDefault();
        var loadMore = $(this);
        var post_id = $(this).attr("post-id"); 
        var pageCmnt = $(this).attr("pageCmnt");  
        $.ajax({
            url: 'ajax/timeline/displayCommentFeed.php?post_id='+post_id+'&pageCmnt='+pageCmnt,
            type: 'POST',
            success: function (data) {  
                $("#comment-box"+post_id).append(data); 
                loadMore.remove();
        //         $("#showCommentBox"+id).removeClass("hidden"); 
        //     $("#replytext"+id).trigger('click');
        //     setTimeout(function() { 
        //      $('#replytext'+id).siblings('.mentiony-content').focus();
        //  }, 10);

        // $(".comnt-box-link").removeClass("active"); 
        // $("#comment-box"+id).removeClass('hidden');
        // $(this).addClass("active"); 
    },
    cache: false,
    contentType: false,
    processData: false
}); 
    });
    
    $(document).on('click','.chargeupProblem',function(e) {
        e.preventDefault();
        var id = $(this).attr("title");
        var chargeUpFor = $(this).attr("chargeUpFor");
        var likeOrChargeup = $(this).attr("likeOrChargeup");
        var thisVar =$(this);
        thisVar.attr("disabled","disabled");
        if(thisVar.hasClass( "active" ))
        {
           // alert('removeClass');
            thisVar.removeClass("active");
            $(thisVar).blur();
        }
        else{
             //alert('addClass');
            thisVar.addClass("active");
        }
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&chargeUpFor='+chargeUpFor+'&likeOrChargeup='+likeOrChargeup+'&chargeup=1',
            type: 'POST',
            
            success: function (data) {
                var dataRes = JSON.parse(data);
                // alert(dataRes.count);
                // if(thisVar.hasClass("active")){
                //     // alert('removeClass');
                //     thisVar.removeClass("active");
                //     $(thisVar).blur();
                // }else{
                //     // alert('addClass');
                //     thisVar.addClass("active");
                // }
                // thisVar.addClass("active");
                // $("#postChargeup"+id).html(dataRes.count);
                thisVar.removeAttr("disabled"); 
                if(chargeUpFor == 1){
                    if(likeOrChargeup == 1){
                        $("#postChargeupTotal"+id).html(dataRes.count+" Chargeup");
                    }else{
                        $("#postChargeupTotal"+id).html(dataRes.count+" Like");
                    }
                }else if(chargeUpFor == 2){
                    if(likeOrChargeup == 1){
                        $("#cmntChargup"+id).html(dataRes.count);
                    }else{
                        $("#cmntChargup"+id).html(dataRes.count);
                    }
                }else if(chargeUpFor == 3){
                    if(likeOrChargeup == 1){
                        $("#chargeupOnReply"+id).html(dataRes.count);
                    }else{
                        $("#chargeupOnReply"+id).html(dataRes.count);
                    }
                }
                // $("#replytext"+id).val('');
                // $("#comment-box"+id).html("Post Saved.");
                // swal(
                //    data,
                //    "",
                //    'success',
                //    )
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).on("click",".sendReplyComment",function(e) {


        e.preventDefault();
        var comment_id = $(this).attr("title"); 
        $('.reply-box-'+comment_id).removeClass('hidden');
        setTimeout(function() {  
            $('#replycomment'+comment_id).click();
            $('#replycomment'+comment_id).siblings('.mentiony-content').focus(); 
        }, 300);
        //    if ($('.reply-box-'+comment_id).hasClass("hidden")) {
        //   $('.reply-box-'+comment_id).removeClass("hidden");
        // }
        // else { 
        //   $('.reply-box-'+comment_id).addClass("hidden");
        // }
    });
    
    $(document).on("click",".bttnReplyComment",function(e) {

        var thisBtn = $(this);
        var id = $(this).attr("title");
        var cmnt = $("#replycomment"+id).val();
        var post_id = $("#replycomment"+id).attr('post-id');
        if (cmnt=='') 
        {
            alert ('Please write your reply');
            exit;
        }
        $("#loading-image-reply"+id).removeClass('hidden');
        thisBtn.addClass('hidden');
        $.ajax({
            type: 'POST', 
            url: 'ajax/timeline/feedComment.php', 
            data:{comment_id:id,cmnt:cmnt,post_id:post_id,replyOnComment:1},
            // url: 'ajax/timeline/feedComment.php?comment_id='+id+'&cmnt='+cmnt+'&post_id='+post_id+'&replyOnComment=1',
            success: function (data) {
                  // alert(data);
                  $("#replycomment"+id).val('');
                  $("#replycomment"+id).siblings('.mentiony-content').html(""); 
                  $("#replycomment"+id).html(data);
                  $("#loading-image-reply"+id).addClass('hidden');
                  thisBtn.removeClass('hidden');

            //    $.ajax({
            //     url: 'ajax/timeline/replyComment.php?post_id='+post_id+'&cmntid='+id,
            //     type: 'POST',

            //     success: function (data) {
            //         // alert("#replyComment"+cmntid+"");
            //         $("#replyComment"+cmntid+"").html(data); 
            //         // $("#replyComment"+cmntid+"").click(); 
            //     },
            //     cache: false,
            //     contentType: false,
            //     processData: false
            // });

            $("a.showReplyCmt[cmt-id="+id+"]").trigger('click');
            setTimeout(
                function() 
                {
                    $("a.showReplyCmt[cmt-id="+id+"]").trigger('click');
                }, 500);

                // $("#reply-box-response-"+id).html("Thank you for your reply.");
                $.ajax({
                    type: "post",
                    url: 'ajax/timeline/feedComment.php?post_id='+post_id+'&countReplyCmnt=1&comment_id='+id,
                    type: 'POST',
                    success: function (data) {
                        $("#replyCommentId"+id).html(data+' Replies');
                    }
                });
            }
        });
    });
    
    $(document).on("click",".replyfeed",function(e) {


        var id = $(this).attr("title");
        var cmnt = $("#replytext"+id).val();
        var cmntType = $("#comment-type"+id).val();
        if (cmnt=='') 
        {
            alert ('Please write your comment');
            exit;
        }
        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&reply=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                $("#replytext"+id).val('');
                $("#comment-box"+id).html("Thank you for your comment.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    
    $(document).on("click", ".replyProblemPost",function(e) {
        var thisBtn = $(this);
        var id = $(this).attr("title");
        var cmnt = $("#replytext"+id).val();
        var cmntType = $("#replytext"+id).attr('comment-type-'+id);
        var thisVar =$(this);
        if (cmnt=='') 
        {
            alert ('Please write your comment');
            return false;
            exit;
        }
        else{
            $("#show-cmt-"+id).addClass('active');
            // thisBtn.css('opacity','0.5');
            $("#hideComntIcon"+id).hide();
            $("#loading-image-comment"+id).removeClass('hidden');
            thisBtn.removeClass('replyProblemPost');
            //alert( cmnt, cmntType);
            $.ajax({
                url: 'ajax/timeline/feedComment.php?post_id='+id+'&cmnt='+cmnt+'&cmntType='+cmntType,
                type: 'POST',
                success: function (data) {
                    //   alert(data)
                    // thisVar.addClass("active");
                    $("#replytext"+id).html(''); 
                    $("#replytext"+id).siblings('.mentiony-content').html('');
                    $(".showAllCommentUser"+id).trigger('click');
                    // $("#apendComment"+id).html('');
                    $("#apendComment"+id).html(data);
                    $("#comment-box"+id).show();
                    // thisBtn.css('opacity','1');
                    $("#hideComntIcon"+id).show();
                    $("#loading-image-comment"+id).addClass('hidden');
                    // $("#comment-box"+id).html("Thank you for your comment.");
                    // swal(
                    //    "Thank you for your comment.",
                    //    "",
                    //    'success',
                    //    )
                    $.ajax({
                        type: "post",
                        url: 'ajax/timeline/feedComment.php?post_id='+id+'&countCmnt=1&CountCmntType='+cmntType,
                        type: 'POST',
                        success: function (data) {
                            $("#postCommentTotal"+id).html(data+' Comment');
                            thisBtn.addClass('replyProblemPost');
                        }
                    });
                },
                cache: false,
                contentType: false,
                processData: false
            });
        }
    });
    $(document).on("click", ".sharepost",function(e) {

        var id = $(this).attr("id");
        
        var cmnt = $("#shareid"+id).val();
        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&share=1',
            type: 'POST',
            
            success: function (data) {
                //   alert(data)
                $("#shareid"+id).val('');
                $("#shareModalProblem1").modal('hide');
                swal(
                    data,
                    "You have shared this post successfully.",
                    'success',
                    )
                // $("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).on("click", ".shareProblempost",function(e) {

        var id = $(this).attr("id");
        
        var cmnt = $("#shareproblemid"+id).val();
        $.ajax({
            url: 'ajax/timeline/feedComment.php?post_id='+id+'&cmnt='+cmnt+'&share=1',
            type: 'POST',
            
            success: function (data) {
                // alert("shareModalProblem"+id);
                $("#shareModalProblem"+id).modal('hide');
                $('#shareActive'+id).addClass('active');
                $("#shareid"+id).val('');
                $("#sharemsg"+id).html("You have shared this post successfully.");
                swal(
                    "You have shared this post successfully.",
                    '',
                    'success',

                    ).then(function() {
                        // loadAgainPostProblem();
                    });
                },
                cache: false,
                contentType: false,
                processData: false
            });
    });
    
    
    $("#clickmore").click(function(e) {
        var pn = $("#postno").val();
        
        // var cmnt = $("#shareid"+id).val();
        
        nn = parseInt(pn)+1;
        $("#postno").val(nn);
        //alert(pn+" tess "+nn);
        $.ajax({
            url: '/moreposts.php?nn='+nn+'&mn=<?=$n?>',
            type: 'POST',
            success: function (data) {
                //   alert(data)
                $("#scposts").append(data);
                //$("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 
    
    $(document).on("click",'#clickmorepost', function() {
        var pn = $("#postno").val();
        $("#loading-image-view-more").removeClass('hidden');
        $(this).addClass('hidden');
        // var cmnt = $("#shareid"+id).val();
        
        nn = parseInt(pn)+1;
        $("#postno").val(nn);
        //alert(pn+" tess "+nn);
        $.ajax({
            url: '/morepostsproblem.php?nn='+nn+'&mn=<?php echo $n;?>',
            type: 'POST',
            success: function (data) {
                //   alert(data)
                $("#loading-image-view-more-outer").remove();
                $("#scposts").append(data);
                //$(this).hide();

                //$("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).ready(function(){
        // $(".comnt-box").hide();
        var postIdCmt='';
        $(document).on("click",".comnt-box-link",function(){
            //alert("click");
            postIdCmt = $(this).attr('title');

            $("#showCommentBox"+postIdCmt).removeClass("hidden");
            //$("#showCommentBox"+postIdCmt).trigger('click');
            //$('.mentiony-content').focus();

            $("#replytext"+postIdCmt).trigger('click');
            setTimeout(function() {
             $('.mentiony-content').focus();
         }, 10);

            $(".comnt-box-link").removeClass("active");
            // $(".comnt-box").hide();
            // id = $(this).attr('title');
            // $("#comment-box"+id).show();
            $(this).addClass("active");
            // $(this).parent().parent().next().show();
        });
        $(".commentAreaForPostProb").keyup(function () {
            var enableFor = $(this).attr('data');
            $("#addPointer"+enableFor).css("pointer-events", "auto");
        });
        
        $("textarea#write").click(function(){
            //$("#comment-box").show();
            $(".post-form").addClass("full");
            //$("body").addClass("overflow");
        });
        $(".form-button-cancel").click(function(){
            //$("#comment-box").show();
            $(".post-form").removeClass("full");
            $(".form-group").removeClass("focused");
            $("body").removeClass("overflow");
        });
    });
    /*$(".full-img").click(function(){
        $(this).toggleClass("full");
        $(this).parent().toggleClass("full-view");
        $(this).parent().parent().toggleClass("flex-wrap");
    });*/
    window.lazySizesConfig = {
        addClasses: true
    };
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#profile-img-tag').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#image1").change(function(){
        readURL(this);
    });
    $(".close-img").click(function(){
        $('#profile-img-tag').attr('src', '');
        var $el = $('#image1');
        $el.wrap('<form>').closest('form').get(0).reset();
        $el.unwrap();
    });
    
    $('.form-button').on('click', function() {
        var $this = $(this);
        $this.button('loading');
        setTimeout(function() {
            $this.button('reset');
        }, 5000);
        
    }); 
    
    $(document).on("click",'.copylink', function() {
        id = $(this).attr("title");
        //  alert(id+" test");
        copyToClipboard(document.getElementById("myInput"+id));
    });
    function copyToClipboard(element) {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val($(element).val()).select();
        document.execCommand("copy");
        $temp.remove();
    }

    $(document).on("click",'.left', function() {  
        var prevProblemCarasoulPrev = $(this).attr('data-carasoul-id');
        $("#"+prevProblemCarasoulPrev).carousel("prev");
    });
    $(document).on("click",'.right', function() { 
        var prevProblemCarasoulNext = $(this).attr('data-carasoul-id');
        $("#"+prevProblemCarasoulNext).carousel("next");
    });
</script> 
<script>
    function thisFileUpload() {
        $("#problemTypeImage").click();
    };
    
    function thisFileUploadEdit() {
        $("#problemTypeImageEdit").click();
    };
    
    function thisFileUploadPostEdit() {
        $("#postImageEdit").click();
    };
    
    function thisFileUploadPost() {
        $("#postImage").click();
    };
    $(document).ready(function(){ 
        $('div[name=mention1], div[name=mention2], div[name=replycomment]').trigger("click");
        
        $('#post_problem_create').click(function(e){ 
            e.preventDefault();
            // $("#modalCreatePost").addClass('hidden');
            // $('#createTab3').addClass('hidden');
            $('#post_problem').removeClass('hidden');
            
            $("#post_problem").trigger('click');
            $('#post_problem').addClass('active');
            // $("#modalCreatePost").addClass('active');
            // $('#modalProblem').removeClass('hidden');
            // $('#modalProblem').removeClass('active');
            $('#myPostProblemModal').modal('show');
            
           // $('#mention2').trigger('click');
           setTimeout(function() {  
              $('div[name=mention2]').siblings('div.mentiony-content').focus();
                $('div.mentiony-content').on('paste', onPastePlainText);
                 //alert('check');  
             }, 500);

       });
        
        $('#create_post').click(function(e){ 
            e.preventDefault();
            //$('#myPostProblemModal').modal('show');
            //$('#modalProblem').addClass('hidden');
            // $('#post_problem').addClass('hidden');
            $('#createTab3').removeClass('hidden');
            $('#createTab3').addClass('active');
            $("#createTab3").trigger('click');
            //$('#modalProblem').addClass('active');
            // $("#modalCreatePost").removeClass('hidden');
            //$("#modalCreatePost").removeClass('active');
            $('#myPostProblemModal').modal('show');
            setTimeout(function() { 
              $('div[name=mention1]').siblings('div.mentiony-content').focus();
              $('div.mentiony-content').on('paste', onPastePlainText);
                 //alert('check');  
             }, 500);
        });
    });
    
    $('#post_problem').click(function(){
       $("#tab3").hide();
       $("#business_tab").hide();
       $("#tab1").show();
   });

    $('#createTab3').click(function(){
        $("#business_tab").hide();
        $("#tab1").hide();
        $("#tab3").show();
    });


    $('.btnNext').click(function(){
        var problemStatment =  $('div[name="mention2"]').val();
        if(problemStatment != ""){
            // $('.create-nav-tabs > .active').next('li').find('a').trigger('click');
            $("#business_tab").show();
            $("#tab1").hide();
            $("#createTab3").css("pointer-events", "none");
            $("#createTab3").css("background-color", "#e9e9ed");
        }
        else{
            alert("Problem Statement cannot be empty");
        }
    }); 
    
    $(document).on('click','.btnNextEdit',function(){
        $('.edit-nav-tabs > .active').next('li').find('a').trigger('click');
        var showDivFor = $("#problemTypeInputEdit").val();
        // alert(showDivFor);
        if(showDivFor ==  'Business'){
            $("#forBussEdit").show();
            $("#forSociEdit").hide();
        }else if(showDivFor ==  'Social'){
            $("#forBussEdit").hide();
            $("#forSociEdit").show();
        }
        // alert();
    });
    
    $(document).on('click','.btnPreviousEdit',function(){
        $('.nav-tabs > .active').prev('li').find('a').trigger('click');
    });
    
    $('.btnPrevious').click(function(){
       $("#business_tab").hide();
       $("#tab1").show();
       $("#createTab3").css("pointer-events", "visible");
       $("#createTab3").css("background-color", "transparent");
        // $('.nav-tabs > .active').prev('li').find('a').trigger('click');
    });
</script>

<script type="text/javascript">

    $(document).ready(function(){
        var problemTypeInput='';
        var problemTypeInputEdit='';
        get_data();
        
        function get_data(){
            $.ajax({
                url:'ajax/getdata.php',
                // method'get',
                data:{getdata:'getdata'},
                dataType: 'json',
                success:function(result){
                    mentions(result);
                    mentionsForRelTags(result);
                }
                
            });
        }
        
        function mentions(data){

            $('#inputor').atwho({
                at: "#",
                data:data
            });
            alertme();
        }
        
        function mentionsForRelTags(data){

            $('#relevant_tags1').atwho({
                at: "#",
                data:data
            });
            alertmereltags();
        }
        
        function alertme(){
            $(".atwho-view-ul").on('click','li',function (){
                var tag = $(this).text();
                
                if (tag != null) {
                    $("#nom_equipe").append("<input type='hidden' value='"+tag+"' name='tags[]'><span class='label label-important mt-2'>"+tag+"<strong class='close'>x</strong></span>&nbsp;");
                }
                $('#inputor').val('');
            });
        } 
        
        function alertmereltags(){
            $(".atwho-view-ul").on('click','li',function (){
                var tag = $(this).text();
                
                if (tag != null) {
                    $("#relevant_tags_user_defined_display").append("<input type='hidden' value='"+tag+"' name='relevant_tags[]'><span class='label label-important '>"+tag+"<strong class='close'>x</strong></span>&nbsp");
                }
                $('#relevant_tags').val('');
            });
        }
        
        $(document).on('click','.label-important',function(){
            $(this).remove();
        });
        
        var your_profession='';
        var about_you='';
        var tags='';
        var key_sdg='';
        var prevFile='';
        $("#participant_details_form").submit(function(e){
            e.preventDefault();
            $("#profileEditModal").modal("hide");
            var formData = new FormData(this);
            formData.append("your_profession", your_profession);
            formData.append("about_you", about_you);
            formData.append("tags", tags);
            formData.append("key_sdg", key_sdg);
            formData.append("prevFile", prevFile);
            $.ajax({
                type:'POST',
                url:"ajax/timeline/profile_complete.php",
                data:formData,
                cache:false,
                contentType: false,
                processData: false,
                success:function(data){
                    console.log("success");
                    console.log(data);
                    // $("#alertmsg").html(data);
                    var json = $.parseJSON(data); 
                    if(json.status == 1){ 
                        // alert('Your Profile is complete. Now start charging up the communities.');
                        swal(
                            json.msg,
                            'Your Profile is complete. Now start charging up the communities.',
                            'success',

                            ).then(function() {
                                location.reload(); 
                            });
                        }
                        else  if(json.status == 2){
                            swal(
                                "Error(s) Found. Please Check once",
                                "",
                                'error',

                                ) 
                        }

                    },
                    error: function(data){
                        console.log("error");
                        console.log(data); 
                    }
                }); 
        }); 
        $(document).on("click", ".showReplyCmt",function(e) {

            e.preventDefault();
            var cmntid = $(this).attr("cmt-id");
            var post_id = $(this).attr("post-id");
            $.ajax({
                url: 'ajax/timeline/replyComment.php?post_id='+post_id+'&cmntid='+cmntid,
                type: 'POST',
                
                success: function (data) {
                    // alert("#replyComment"+cmntid+"");
                    $("#replyComment"+cmntid+"").html(data); 
                    // $("#replyComment"+cmntid+"").click(); 
                },
                cache: false,
                contentType: false,
                processData: false
            });
        });
        
        //$(document).on("click", "#submit_profile_card",function(e) {

            $('#submit_profile_card').click(function(e){
                e.preventDefault();

                your_profession= $("#your_profession").val();
                prevFile= $("#prevFile").val();
                about_you= $("#about_you").val();
                tags = $("input[name='tags[]']").map(function(){return $(this).val();}).get(); 
            // key_sdg = $("select[name='key_sdg[]']").map(function(){return $(this).val();}).get();
            key_sdg = $("input[name='selectSdg[]']:checked").map(function(){return $(this).val();}).get();
           // alert("Submitting details is disabled for testing onboarding flow.");
            //return false;
            $("#participant_details_form").trigger('submit');
        });

            $('.problem-type').click(function(){
                var problemType = $(this).attr('data-value');        
                $("#problemTypeInput").val(problemType);
                $('#problemTypeShow').html(problemType);
                if(problemType == 'Business'){
                    $('#forBuss').show();
                    $("#busBg").css( "background-color", "#e5e5e5");
                    $("#socBg").css( "background-color", "transparent");
                    $('#forSoci').hide();
                }else if(problemType == 'Social'){
                    $('#forBuss').hide();
                    $("#busBg").css( "background-color", "transparent");
                    $("#socBg").css( "background-color", "#e5e5e5");
                    $('#forSoci').show();
                }
            });


            $(document).on('click','.problem-type-edit',function(){
                var problemTypeEdit = $(this).attr('data-value');   
            // alert(problemTypeEdit);     
            $("#problemTypeInputEdit").val(problemTypeEdit);
            $('#problemTypeShowEdit').html(problemTypeEdit);
            if(problemTypeEdit == 'Business'){
                $('#forBussEdit').show();
                $('#forSociEdit').hide();
            }else if(problemTypeEdit == 'Social'){
                $('#forBussEdit').hide();
                $('#forSociEdit').show();
            }
        });
            $('#forSoci').hide();
            var profession_message_limit=80; 
            var about_you_message_limit=150; 
            $('#your_profession').keyup(function() {
                var len = this.value.length;
                if (len >= profession_message_limit) {
                    this.value = this.value.substring(0, profession_message_limit);
                }
                $('#professMsg').text(profession_message_limit - len);
            }); 

            $('#about_you').keyup(function() {
                var len = this.value.length;
                if (len >= about_you_message_limit) {
                    this.value = this.value.substring(0, about_you_message_limit);
                }
                $('#aboutYouMsg').text(about_you_message_limit - len);
            });

            var is_profile_complete = '<?php echo $userdetail->is_profile_complete?>';
        // alert(is_profile_complete);
        // if(is_profile_complete == '0'){ 
        //     setTimeout(function () {
        //         $("#profileEditModal").modal("show");
        //     }, 100);
        // }
        
        function readURLProfile(input) {
            var allowedExtensions = 
            /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            var filePath = input.value;
            if (!allowedExtensions.exec(filePath)) {
                //alert('Invalid file type');
                swal(
                    "Invalid file type",
                    "Only Image File Types Are Allowed",
                    'error',
                    )
                fileInput.value = '';
                return false;
            } 
            else{
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    
                    reader.onload = function (e) {
                        alert("url('"+e.target.result+"');");
                        //$('#blah').attr('src', e.target.result); 
                        //" url('"+e.target.result+"'); "
                        $('#participant_logo_image').attr("src",e.target.result);   
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        }
        
        $("#participant_logo_pencil , #participant_logo_btn").click(function(e){
            e.preventDefault(); 
            $("#participant_logo").click();
        });  
        var scope='';
        var mention1='';
        var mention2='';
        var problemTypeInput='';
        var relevant_tags='';
        var categories_industry='';
        var causes_categories_industry='';
        var relevant_sdg='';
        var cause_relevant_sdg='';
        $("#problemTypeImageForm").submit(function(e){
            e.preventDefault();
            $("#myPostProblemModal").modal("hide");
            // alert('submit');
            var formData = new FormData(this); 
            formData.append("scope", scope);
            formData.append("mention2", mention2);
            formData.append("problemTypeInput", problemTypeInput);
            formData.append("relevant_tags", relevant_tags);
            formData.append("categories_industry", categories_industry);
            formData.append("causes_categories_industry", causes_categories_industry);
            formData.append("relevant_sdg", relevant_sdg); 
            formData.append("cause_relevant_sdg", cause_relevant_sdg); 
            $.ajax({
                type:'POST',
                url:"ajax/timeline/add_post.php",
                data:formData,
                cache:false,
                contentType: false,
                processData: false,
                success:function(data){
                    console.log("success");
                    console.log(data);
                    // $("#alertmsg").html(data);
                    var json = $.parseJSON(data); 
                    if(json.status == 1){ 
                        // alert('Your Profile is complete. Now start charging up the communities.');
                        swal(
                            '',
                            json.msg,
                            'success',

                            ).then(function() {
                                location.reload(); 
                            });
                        }
                        else  if(json.status == 2){
                            swal(
                                "Error(s) Found. Please Check once",
                                "",
                                'error',

                                ) 
                        } else  if(json.status == 3){
                            swal(
                                "Error(s) Found. Please add image size below 1MB",
                                "",
                                'error',

                                ) 
                        }

                    },
                    error: function(data){
                        console.log("error");
                        console.log(data); 
                    }
                }); 
        }); 
        
        $("#postImageForm").submit(function(e){
            e.preventDefault();
            $("#myPostProblemModal").modal("hide");
            var formData = new FormData(this);
            formData.append("mention1", mention1);
            formData.append("problemTypeInput", 'Post');
            $.ajax({
                type:'POST',
                url:"ajax/timeline/add_post.php",
                data:formData,
                cache:false,
                contentType: false,
                processData: false,
                success:function(data){
                    console.log("success");
                    console.log(data);
                    // $("#alertmsg").html(data);
                    var json = $.parseJSON(data); 
                    if(json.status == 1){ 
                        // alert('Your Profile is complete. Now start charging up the communities.');
                        swal(
                            '',
                            json.msg,
                            'success',

                            ).then(function() {
                                location.reload(); 
                            });
                        }
                        else  if(json.status == 2){
                            swal(
                                "Error(s) Found. Please Check once",
                                "",
                                'error',

                                ) 
                        }else  if(json.status == 3){
                            swal(
                                "Error(s) Found. Please add image size below 1MB",
                                "",
                                'error',

                                ) 
                        }

                    },
                    error: function(data){
                        console.log("error");
                        console.log(data); 
                    }
                }); 
        }); 
        
        
        $('#businessAdd').click(function() {
            scope =  $("input[name='scope']:checked").val(); 
            problemTypeInput =  $('#problemTypeInput').val();
            mention2 =  $('div[name="mention2"]').val();
            if(mention2 == ''){
                alert('Problem cannot be empty.');
                return false;
            }else{
                relevant_tags = $("input[name='relevant_tags[]']").map(function(){return $(this).val();}).get();
                // alert(relevant_tags);return false;
                categories_industry = $("select[name='categories_industry[]']").map(function(){return $(this).val();}).get();
                causes_categories_industry = $("select[name='causes_categories_industry[]']").map(function(){return $(this).val();}).get();
                relevant_sdg = $("select[name='relevant_sdg[]']").map(function(){return $(this).val();}).get();
                cause_relevant_sdg = $("select[name='cause_relevant_sdg[]']").map(function(){return $(this).val();}).get();
                $("#problemTypeImageForm").trigger('submit'); 
            }
            
        });
        
        $('#postAdd').click(function() {
            // $('div[name="mention1"]').val("random ");
            mention1 =  $('div[name="mention1"]').val();
            //alert(mention1);
            if(mention1 == ''){
                alert('Post cannot be empty.');
                return false;
            }else{
                $("#postImageForm").trigger('submit');
            }
        });
        
    }); 
</script>
<script type="text/javascript">
    var current_fs, next_fs, previous_fs; //fieldsets
    var left, opacity, scale; //fieldset properties which we will animate
    var animating; //flag to prevent quick multi-click glitches
    var prev_display = false;
    var next_display = false;
    var submit_display = false;
    var counter_display = 0;
    $(document).ready(function(){
        $(".fieldset_outer_scroll fieldset").each(function(e) {
            if (e != 0)
                $(this).hide();
        });
        
        $("#next_profile_card").click(function(){
            counter_display = $(".fieldset_outer_scroll fieldset:visible").data("counter");
            if ($(".fieldset_outer_scroll fieldset:visible").next().length != 0)
                $(".fieldset_outer_scroll fieldset:visible").next().fadeIn(500).prev().fadeOut(500);
            else {
                $(".fieldset_outer_scroll fieldset:visible").fadeOut(500);
                $(".fieldset_outer_scroll fieldset:first").fadeIn(500);
            }
            
            
            prev_display = $(".fieldset_outer_scroll fieldset:visible").data("prev-display-val");
            next_display = $(".fieldset_outer_scroll fieldset:visible").data("next-display-val");
            submit_display = $(".fieldset_outer_scroll fieldset:visible").data("submit-display-val");
            //alert(prev_display, next_display, submit_display);
            //alert(counter_display);
            $("#progressbar li.status"+counter_display).removeClass('active_now').addClass("active");
            $("#progressbar li.status"+counter_display).next().addClass("active_now");
            if(counter_display ==1){
                $("#prev_profile_card").removeClass('hidden');
                $("#submit_profile_card").addClass('hidden');  
            }
            else  if(counter_display ==2){
                $("#prev_profile_card").removeClass('hidden'); 
                $("#submit_profile_card").addClass('hidden'); 
                $("#next_profile_card").removeClass('hidden'); 
            }
            else  if(counter_display ==3){
                $("#prev_profile_card").removeClass('hidden'); 
                $("#submit_profile_card").removeClass('hidden'); 
                $("#next_profile_card").addClass('hidden'); 
            }
            
            return false;
        });
        
        $("#prev_profile_card").click(function(){

            counter_display = $(".fieldset_outer_scroll fieldset:visible").data("counter");
            if ($(".fieldset_outer_scroll fieldset:visible").prev().length != 0)
                $(".fieldset_outer_scroll fieldset:visible").prev().fadeIn(500).next().fadeOut(500);
            else {
                $(".fieldset_outer_scroll fieldset:visible").fadeOut(500);
                $(".fieldset_outer_scroll fieldset:last").fadeIn(500);
            }
            //alert(counter_display);
            $("#progressbar li.status"+counter_display).removeClass('active_now');
            $("#progressbar li.status"+counter_display).prev().addClass("active_now").removeClass('active');
            prev_display = $(".fieldset_outer_scroll fieldset:visible").data("prev-display-val");
            next_display = $(".fieldset_outer_scroll fieldset:visible").data("next-display-val");
            submit_display = $(".fieldset_outer_scroll fieldset:visible").data("submit-display-val");
            //alert(prev_display, next_display, submit_display);
            if(counter_display ==2){
                $("#prev_profile_card").addClass('hidden'); 
                $("#submit_profile_card").addClass('hidden'); 
                $("#next_profile_card").removeClass('hidden'); 
            }
            else  if(counter_display ==3){
                $("#prev_profile_card").removeClass('hidden'); 
                $("#submit_profile_card").addClass('hidden'); 
                $("#next_profile_card").removeClass('hidden'); 
            }
            else  if(counter_display ==4){
                $("#prev_profile_card").removeClass('hidden'); 
                $("#submit_profile_card").addClass('hidden'); 
                $("#next_profile_card").removeClass('hidden'); 
            }
            return false;
        });
    });
    
    $(".next1").click(function(){

        if(animating) return false;
        animating = true;
        var currFieldset = $(this).attr('currFieldset');
        current_fs = $('#'+currFieldset).parent();//$(this).parent();
        next_fs = $('#'+currFieldset).parent().next();
        //alert($('#'+currFieldset).index(current_fs));
        //activate next step on progressbar using the index of next_fs
        $("#progressbar li").eq($('#'+currFieldset).index(current_fs)).removeClass("active_now").addClass("active");
        $("#progressbar li").eq($('#'+currFieldset).index(next_fs)).removeClass("active").addClass("active_now");
        
        //show the next fieldset
        next_fs.show(); 
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now, mx) {
                //as the opacity of current_fs reduces to 0 - stored in "now"
                //1. scale current_fs down to 80%
                scale = 1 - (1 - now) * 0.2;
                //2. bring next_fs from the right(50%)
                left = (now * 50)+"%";
                //3. increase opacity of next_fs to 1 as it moves in
                opacity = 1 - now;
                current_fs.css({
                    'transform': 'scale('+scale+')'
                    
                });
                next_fs.css({'left': left, 'opacity': opacity});
            }, 
            duration: 800, 
            complete: function(){
                current_fs.hide();
                animating = false;
            }, 
            //this comes from the custom easing plugin
            easing: 'easeInOutBack'
        });
    });
    
    $(".previous1").click(function(){
        if(animating) return false;
        animating = true;
        
        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();
        
        //de-activate current step on progressbar
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active_now");
        $("#progressbar li").eq($("fieldset").index(previous_fs)).removeClass("active").addClass("active_now");
        
        //show the previous fieldset
        previous_fs.show(); 
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now, mx) {
                //as the opacity of current_fs reduces to 0 - stored in "now"
                //1. scale previous_fs from 80% to 100%
                scale = 0.8 + (1 - now) * 0.2;
                //2. take current_fs to the right(50%) - from 0%
                left = ((1-now) * 50)+"%";
                //3. increase opacity of previous_fs to 1 as it moves in
                opacity = 1 - now;
                current_fs.css({'left': left});
                previous_fs.css({'transform': 'scale('+scale+')', 'opacity': opacity});
            }, 
            duration: 800, 
            complete: function(){
                current_fs.hide();
                animating = false;
            }, 
            //this comes from the custom easing plugin
            easing: 'easeInOutBack'
        });
    });
    
    $(".submit").click(function(){
        return false;
    });
    
    $("#relevant_tags").on("keydown", function (e) {


    });
    
    $("#relevant_tags").on("keyup", function (e) { 
        var k = e.keyCode || e.which;
        // alert(k);
        if (e.key === 'Enter' || k === 13 || k === 9) {
            var tag =  $('#relevant_tags').val();  
            if (tag != null && tag != "") {
                $("#relevant_tags_user_defined_display").append("<div id='removeTagUserDefined"+tag+"' class='pull-left m-5'><input type='hidden' value='"+tag+"' name='relevant_tags[]'><button class='btn btn-sm btn-sociocharge addToTag p-0'><span class='p-l-10'> #"+tag+"</span><span class='removeTagUserDefined' data-tag-delete-id='removeTagUserDefined"+tag+"'><i class='fa fa-times'></i></span></button></div>");
            }
            $('#relevant_tags').val('');
        }
        var ok = k >= 65 && k <= 90 || // A-Z
        k >= 96 && k <= 105 || // a-z
        k == 46 || //del
        k == 8 || // backspaces
        (!e.shiftKey && k >= 48 && k <= 57); // only 0-9 (ignore SHIFT options)
        
        if(!ok || (e.ctrlKey && e.altKey)){
            e.preventDefault();
        }
    });
    var takeAction = true;
    $(".addToTag").click(function(e){
        e.preventDefault();  
        if(takeAction){
            console.log('action clicked'); 
            $(this).removeClass('btn-secondary').addClass('btn-sociocharge');
            $(this).children(".insertTag").addClass('hidden');
            $(this).children(".removeTagPreDefined").removeClass('hidden');
            // alert($(this).data("tag-value")); 
            $("#relevant_tags_user_defined_display").append("<input id='removeTagPreDefined"+$(this).data("tag-value")+"' type='hidden' value='"+$(this).data("tag-value")+"' name='relevant_tags[]'>");
        }
        else{
            console.log('no action clicked');
            //changeTagButtonStatus(false);
            takeAction = true; // for next round
        }
    });
    
    $(".removeTagPreDefined").click(function(e){
        e.preventDefault();  
        $(this).addClass('hidden');
        $(this).parent().removeClass('btn-sociocharge').addClass('btn-secondary');
        $(this).parent().children(".insertTag").removeClass('hidden');
        //alert("#"+$(this).data('tag-delete-id'));
        $("#"+$(this).data('tag-delete-id')).remove();
        takeAction = false;
        //alert($(this).html());
    });
    
    $("#relevant_tags_user_defined_display").on("click",".removeTagUserDefined",function(e){
        e.preventDefault();  
        //alert("#"+$(this).data('tag-delete-id'));
        $("#"+$(this).data('tag-delete-id')).remove();
    });
    
    function changeTagButtonStatus(status){
        $("button.addToTag").each(function(e) {  
            $(this).prop("disabled", false);
            $(this).removeProp("disabled");
            $(this).removeAttr("disabled");
            //alert($(this).prop("disabled"));
        });
    }
    var addWindowResizeEventHandler = function(handler) {
        if(window.addEventListener)
            window.addEventListener("resize", handler);
        else if(window.attachEvent)
            window.attachEvent("resize", handler);
    };
        /*
        ...
        ...
        ...
        */
        var positionRightAlignedDropdownMenus = function() {
            $(".btn-group > .btn-group > .dropdown-menu-right").each(function(index) {
                var currentElement = $(this);
                currentElement.css("right", currentElement.parent().width() + "px");
                currentElement = null;
            });
        };
        $(function() {
            positionRightAlignedDropdownMenus();
            addWindowResizeEventHandler(positionRightAlignedDropdownMenus);
        });
    </script>
</body>
</html>