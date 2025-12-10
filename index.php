<?php
require_once("conf.php"); 
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objUiProducts = new UiProducts();
$page='home';
if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
{
    $objFunctions->enableLogin();
}

if($_SESSION['uid']!='')
{
    header('Location: welcome.php'); 
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="manifest.json">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Career network for students & recent graduates.</title>
    <meta name="keywords" content="Student jobs, internships, Career guidance, Freshers jobs, Career counselling, problem solving, Crowdsourcing, Social network" />
    <meta name="description" content="Career network for students & recent graduates." />
    <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
    <meta property="og:title" content="Career network for students & recent graduates.">
    <meta property="og:type" content="article">
    <meta property="og:description" content="Career network for students & recent graduates.">
    <meta property="og:site_name" content="sociocharge.com">
    <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
    <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">

    <meta property="fb:app_id" content="167536923942731" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@sociocharge.com" />
    <meta property="twitter:url" content="https://www.sociocharge.com/" />
    <meta property="twitter:title" content=" Career network for students & recent graduates." />
    <meta property="twitter:description" content=" Career network for students & recent graduates."/>
    <meta property="twitter:image" content=" https://www.sociocharge.com/img/og-logo.jpeg " />
    <meta name="google-signin-scope" content="profile email">
    <meta name="google-signin-client_id" content="1059791304318-529ep20doavi9v2j41kebnpdf4heb76q.apps.googleusercontent.com">



    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <style>
        .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
        .loading-logo{width:250px;}
        .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
        .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
        @keyframes bluebar{50%{left:96px;}}     
    </style>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora&display=swap" rel="stylesheet"> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- <link href="css/icons-home.css" rel="stylesheet"> -->
    <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
    <link href="less/styles.less" rel="stylesheet">
    <link href="css/default.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
    <!-- <link href="css/home.css" rel="stylesheet"> -->
    <style>
        body{margin:0;padding:0;}
        .bg-white{background-color:#fff;}
        .inter{font-family: 'Inter', sans-serif!important;}
        header{background-color:#33cc00; position: sticky; top: 0; z-index:2;}
        .home_header{background-color: transparent;padding-top: 50px; display:none;}
        .home_header .main-nav .login-drop{padding:6px 10px;}
        header .login>li>a {background-color:#f3f3f3;padding: 4px 15px;border-radius: 4px;}
        header .header{display: flex; justify-content: space-between; padding:15px 0;}
        header .header>div{width:100%;}
        header .header>div.contact_us{display: flex; justify-content: flex-end;}
        header .header .contact_us a{color:#fff;font-size:1.3em;border:1px solid #fff;display: inline-block; padding:10px 35px; border-radius:45px;transition: all 0.2s; text-decoration: none;}
        header .header .contact_us a:hover{background-color: white;color:#33cc00;}
        .home_logo{margin-top:45px; width:100%; float:left;}
        .main_banner_main{background-color:#33cc00;}
        .main_banner{color: white;display:flex;}
        .main_banner div.tag_line{width:calc(100% - 470px); display: flex;align-items:center;padding-bottom: 50px;}
        .main_banner div.tag_line h1{font-size:58px;line-height:1em;font-weight:800; margin-top:90px;}
        .main_banner div.tag_line h3{font-size:2.7em; line-height:1.4em;font-style: italic;margin-bottom: 40px;margin-top:10px;}
        .main_banner div.graphic{margin:0 auto; width:421px; order: 2;}
        .main_banner div.graphic div#geo-globe canvas {max-width: 100%;margin: 0 auto 0;display: block;}
        .link_button{margin-top:25px;}
        .link_button li a{color:#fff;font-size:1.3em;border:1px solid #fff;display: inline-block; padding:12px 35px; border-radius:45px;transition: all 0.2s;background-color: rgba(255, 255, 255, 0.2);}
        .link_button li a:hover{text-decoration: none;background-color: white;color:#33cc00;}
        .link_button li a.green{background-color:#33cc00;}
        .link_button li a.green:hover{background-color:#FEE555;color:black;}
        .info_bg{background-color:#eafae5; padding:50px 0;}
        .info_bg h2{font-size:3.5em;font-weight:700;position: relative; display: inline-block;color:#777;}
        .info_bg h2::before{position:absolute;height:10px;background-color:rgba(51, 204, 0, 0.2);bottom:10px; content:""; width: 100%; z-index:-1;}
        .info_bg h5{font-size:1.6em;line-height:1.6em; font-style: italic;color:#777;}
        .solution_type{padding:100px 0 50px;display: flex;}
        .solution_type.noSpaceTop{padding-top:0;}
        .solution_type>div{display: flex; align-items: center; padding:0 20px; width:100%;}
        .solution_type>div h6{font-size:1.3em;font-style: italic; line-height:1.6em; color: #777;}
        .solution_type>div.typo_font{display: flex;color:#777;}
        .solution_type>div.typo_font big{font-size:6em;font-weight:900; padding-right:10px;}
        .solution_type>div.typo_font p{font-size:2.6em;font-weight:900; line-height:0.8em;}
        .solution_type>div.typo_font p small{font-size:0.8em;font-weight:900;}
        .solution{padding:50px 0 0;}
        .solution.spaceBottom{padding-bottom:50px;}
        .solution.noSpaceBottom{padding-bottom:0;}
        .solution h2{font-size:3.5em;font-weight:700; display: inline-block; position: relative; z-index: 1;color:#777;}        
        .solution h2::before{position:absolute;height:10px;background-color:#dcf1da;bottom:10px; content:""; width: 100%; z-index:-1;}
        .solution h3{font-size:2.4em;font-weight:500; margin-bottom:25px;color:#777;line-height: 1.2em; text-align: center;}
        .solution h3.normal{font-style: normal;font-size:1.6em; line-height:1.5em; margin-top:0;margin-bottom:15px;}
        .solution h4{font-size:1.6em;font-weight:700;color:#777;line-height: 1.4em;}
        .solution p{font-size:1.3em;font-weight:400; line-height:1.4em; color:#777;}
        .solution p small{font-size:70%;}
        .solution h3 strong,.solution p strong{color: #33cc00;}
        .global_number{display: flex; margin-top:30px; margin-bottom:30px;}
        .global_number>div{width:100%;padding:0 8px;}
        .global_number>div span{font-size:3em; font-weight:700; display: block; color:#33cc00;}
        .global_number>div p{line-height:1.3em;font-size:1.1em;}
        .global_number_link{padding:30px 0 0; clear:both;}
        .global_number_link .btn{font-size:1.3em;display: inline-block; padding:12px 35px; border-radius:45px;transition: all 0.2s;}
        .global_number_link .btn_join{color:#33cc00;border:1px solid #33cc00;}
        .global_number_link .btn_join:hover{background-color:#33cc00;color: white;}
        .global_number_link .btn_contact{color:#777;border:1px solid #ddd;}
        .global_number_link .btn_contact:hover{background-color:#777;color: white;}
        footer{background-color:#eafae5; padding:15px;}
        footer p{font-size:1em; color:#777; margin-bottom:0;}
        footer .social_share li a i{display: inline-block; width:30px; height: 30px; background-image: url(img/social_share_icon.png); background-size: 100%; border-radius:2px;}
        footer .social_share li a i.facebook{background-position:0 0;}
        footer .social_share li a i.twitter{background-position:0 -30px;}
        footer .social_share li a i.linkedin{background-position:0 -60px;}
        .footer-bottom .social li a .i-facebook{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTYuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjwhRE9DVFlQRSBzdmcgUFVCTElDICItLy9XM0MvL0RURCBTVkcgMS4xLy9FTiIgImh0dHA6Ly93d3cudzMub3JnL0dyYXBoaWNzL1NWRy8xLjEvRFREL3N2ZzExLmR0ZCI+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgd2lkdGg9IjE2cHgiIGhlaWdodD0iMTZweCIgdmlld0JveD0iMCAwIDk2LjEyNCA5Ni4xMjMiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDk2LjEyNCA5Ni4xMjM7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPGc+Cgk8cGF0aCBkPSJNNzIuMDg5LDAuMDJMNTkuNjI0LDBDNDUuNjIsMCwzNi41Nyw5LjI4NSwzNi41NywyMy42NTZ2MTAuOTA3SDI0LjAzN2MtMS4wODMsMC0xLjk2LDAuODc4LTEuOTYsMS45NjF2MTUuODAzICAgYzAsMS4wODMsMC44NzgsMS45NiwxLjk2LDEuOTZoMTIuNTMzdjM5Ljg3NmMwLDEuMDgzLDAuODc3LDEuOTYsMS45NiwxLjk2aDE2LjM1MmMxLjA4MywwLDEuOTYtMC44NzgsMS45Ni0xLjk2VjU0LjI4N2gxNC42NTQgICBjMS4wODMsMCwxLjk2LTAuODc3LDEuOTYtMS45NmwwLjAwNi0xNS44MDNjMC0wLjUyLTAuMjA3LTEuMDE4LTAuNTc0LTEuMzg2Yy0wLjM2Ny0wLjM2OC0wLjg2Ny0wLjU3NS0xLjM4Ny0wLjU3NUg1Ni44NDJ2LTkuMjQ2ICAgYzAtNC40NDQsMS4wNTktNi43LDYuODQ4LTYuN2w4LjM5Ny0wLjAwM2MxLjA4MiwwLDEuOTU5LTAuODc4LDEuOTU5LTEuOTZWMS45OEM3NC4wNDYsMC44OTksNzMuMTcsMC4wMjIsNzIuMDg5LDAuMDJ6IiBmaWxsPSIjNzA3MDcwIi8+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPC9zdmc+Cg==)}
        .footer-bottom .social li a:hover .i-facebook,.i-facebook{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTYuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjwhRE9DVFlQRSBzdmcgUFVCTElDICItLy9XM0MvL0RURCBTVkcgMS4xLy9FTiIgImh0dHA6Ly93d3cudzMub3JnL0dyYXBoaWNzL1NWRy8xLjEvRFREL3N2ZzExLmR0ZCI+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgd2lkdGg9IjE2cHgiIGhlaWdodD0iMTZweCIgdmlld0JveD0iMCAwIDk2LjEyNCA5Ni4xMjMiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDk2LjEyNCA5Ni4xMjM7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPGc+Cgk8cGF0aCBkPSJNNzIuMDg5LDAuMDJMNTkuNjI0LDBDNDUuNjIsMCwzNi41Nyw5LjI4NSwzNi41NywyMy42NTZ2MTAuOTA3SDI0LjAzN2MtMS4wODMsMC0xLjk2LDAuODc4LTEuOTYsMS45NjF2MTUuODAzICAgYzAsMS4wODMsMC44NzgsMS45NiwxLjk2LDEuOTZoMTIuNTMzdjM5Ljg3NmMwLDEuMDgzLDAuODc3LDEuOTYsMS45NiwxLjk2aDE2LjM1MmMxLjA4MywwLDEuOTYtMC44NzgsMS45Ni0xLjk2VjU0LjI4N2gxNC42NTQgICBjMS4wODMsMCwxLjk2LTAuODc3LDEuOTYtMS45NmwwLjAwNi0xNS44MDNjMC0wLjUyLTAuMjA3LTEuMDE4LTAuNTc0LTEuMzg2Yy0wLjM2Ny0wLjM2OC0wLjg2Ny0wLjU3NS0xLjM4Ny0wLjU3NUg1Ni44NDJ2LTkuMjQ2ICAgYzAtNC40NDQsMS4wNTktNi43LDYuODQ4LTYuN2w4LjM5Ny0wLjAwM2MxLjA4MiwwLDEuOTU5LTAuODc4LDEuOTU5LTEuOTZWMS45OEM3NC4wNDYsMC44OTksNzMuMTcsMC4wMjIsNzIuMDg5LDAuMDJ6IiBmaWxsPSIjRkZGRkZGIi8+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPGc+CjwvZz4KPC9zdmc+Cg==)}
        .footer-bottom .social li a .i-twitter{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTguMS4xLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDYxMiA2MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDYxMiA2MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cGF0aCBkPSJNNjEyLDExNi4yNThjLTIyLjUyNSw5Ljk4MS00Ni42OTQsMTYuNzUtNzIuMDg4LDE5Ljc3MmMyNS45MjktMTUuNTI3LDQ1Ljc3Ny00MC4xNTUsNTUuMTg0LTY5LjQxMSAgICBjLTI0LjMyMiwxNC4zNzktNTEuMTY5LDI0LjgyLTc5Ljc3NSwzMC40OGMtMjIuOTA3LTI0LjQzNy01NS40OS0zOS42NTgtOTEuNjMtMzkuNjU4Yy02OS4zMzQsMC0xMjUuNTUxLDU2LjIxNy0xMjUuNTUxLDEyNS41MTMgICAgYzAsOS44MjgsMS4xMDksMTkuNDI3LDMuMjUxLDI4LjYwNkMxOTcuMDY1LDIwNi4zMiwxMDQuNTU2LDE1Ni4zMzcsNDIuNjQxLDgwLjM4NmMtMTAuODIzLDE4LjUxLTE2Ljk4LDQwLjA3OC0xNi45OCw2My4xMDEgICAgYzAsNDMuNTU5LDIyLjE4MSw4MS45OTMsNTUuODM1LDEwNC40NzljLTIwLjU3NS0wLjY4OC0zOS45MjYtNi4zNDgtNTYuODY3LTE1Ljc1NnYxLjU2OGMwLDYwLjgwNiw0My4yOTEsMTExLjU1NCwxMDAuNjkzLDEyMy4xMDQgICAgYy0xMC41MTcsMi44My0yMS42MDcsNC4zOTgtMzMuMDgsNC4zOThjLTguMTA3LDAtMTUuOTQ3LTAuODAzLTIzLjYzNC0yLjMzM2MxNS45ODUsNDkuOTA3LDYyLjMzNiw4Ni4xOTksMTE3LjI1Myw4Ny4xOTQgICAgYy00Mi45NDcsMzMuNjU0LTk3LjA5OSw1My42NTUtMTU1LjkxNiw1My42NTVjLTEwLjEzNCwwLTIwLjExNi0wLjYxMi0yOS45NDQtMS43MjFjNTUuNTY3LDM1LjY4MSwxMjEuNTM2LDU2LjQ4NSwxOTIuNDM4LDU2LjQ4NSAgICBjMjMwLjk0OCwwLDM1Ny4xODgtMTkxLjI5MSwzNTcuMTg4LTM1Ny4xODhsLTAuNDIxLTE2LjI1M0M1NzMuODcyLDE2My41MjYsNTk1LjIxMSwxNDEuNDIyLDYxMiwxMTYuMjU4eiIgZmlsbD0iIzcwNzA3MCIvPgoJPC9nPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+Cjwvc3ZnPgo=)}
        .footer-bottom .social li a:hover .i-twitter,.i-twitter{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTguMS4xLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDYxMiA2MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDYxMiA2MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cGF0aCBkPSJNNjEyLDExNi4yNThjLTIyLjUyNSw5Ljk4MS00Ni42OTQsMTYuNzUtNzIuMDg4LDE5Ljc3MmMyNS45MjktMTUuNTI3LDQ1Ljc3Ny00MC4xNTUsNTUuMTg0LTY5LjQxMSAgICBjLTI0LjMyMiwxNC4zNzktNTEuMTY5LDI0LjgyLTc5Ljc3NSwzMC40OGMtMjIuOTA3LTI0LjQzNy01NS40OS0zOS42NTgtOTEuNjMtMzkuNjU4Yy02OS4zMzQsMC0xMjUuNTUxLDU2LjIxNy0xMjUuNTUxLDEyNS41MTMgICAgYzAsOS44MjgsMS4xMDksMTkuNDI3LDMuMjUxLDI4LjYwNkMxOTcuMDY1LDIwNi4zMiwxMDQuNTU2LDE1Ni4zMzcsNDIuNjQxLDgwLjM4NmMtMTAuODIzLDE4LjUxLTE2Ljk4LDQwLjA3OC0xNi45OCw2My4xMDEgICAgYzAsNDMuNTU5LDIyLjE4MSw4MS45OTMsNTUuODM1LDEwNC40NzljLTIwLjU3NS0wLjY4OC0zOS45MjYtNi4zNDgtNTYuODY3LTE1Ljc1NnYxLjU2OGMwLDYwLjgwNiw0My4yOTEsMTExLjU1NCwxMDAuNjkzLDEyMy4xMDQgICAgYy0xMC41MTcsMi44My0yMS42MDcsNC4zOTgtMzMuMDgsNC4zOThjLTguMTA3LDAtMTUuOTQ3LTAuODAzLTIzLjYzNC0yLjMzM2MxNS45ODUsNDkuOTA3LDYyLjMzNiw4Ni4xOTksMTE3LjI1Myw4Ny4xOTQgICAgYy00Mi45NDcsMzMuNjU0LTk3LjA5OSw1My42NTUtMTU1LjkxNiw1My42NTVjLTEwLjEzNCwwLTIwLjExNi0wLjYxMi0yOS45NDQtMS43MjFjNTUuNTY3LDM1LjY4MSwxMjEuNTM2LDU2LjQ4NSwxOTIuNDM4LDU2LjQ4NSAgICBjMjMwLjk0OCwwLDM1Ny4xODgtMTkxLjI5MSwzNTcuMTg4LTM1Ny4xODhsLTAuNDIxLTE2LjI1M0M1NzMuODcyLDE2My41MjYsNTk1LjIxMSwxNDEuNDIyLDYxMiwxMTYuMjU4eiIgZmlsbD0iI0ZGRkZGRiIvPgoJPC9nPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+CjxnPgo8L2c+Cjwvc3ZnPgo=)}
        .footer-bottom .social li a .i-google-plus{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTkuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDUxMiA1MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDUxMiA1MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cG9seWdvbiBwb2ludHM9IjQ0OCwyMjQgNDQ4LDE2MCA0MTYsMTYwIDQxNiwyMjQgMzUyLDIyNCAzNTIsMjU2IDQxNiwyNTYgNDE2LDMyMCA0NDgsMzIwIDQ0OCwyNTYgNTEyLDI1NiA1MTIsMjI0ICAgIiBmaWxsPSIjNzA3MDcwIi8+Cgk8L2c+CjwvZz4KPGc+Cgk8Zz4KCQk8cGF0aCBkPSJNMTYwLDIyNHY2NGg5MC41MjhjLTEzLjIxNiwzNy4yNDgtNDguOCw2NC05MC41MjgsNjRjLTUyLjkyOCwwLTk2LTQzLjA3Mi05Ni05NmMwLTUyLjkyOCw0My4wNzItOTYsOTYtOTYgICAgYzIyLjk0NCwwLDQ1LjAyNCw4LjIyNCw2Mi4xNzYsMjMuMTY4bDQyLjA0OC00OC4yNTZDMjM1LjQyNCwxMDkuODI0LDE5OC40MzIsOTYsMTYwLDk2QzcxLjc3Niw5NiwwLDE2Ny43NzYsMCwyNTYgICAgczcxLjc3NiwxNjAsMTYwLDE2MHMxNjAtNzEuNzc2LDE2MC0xNjB2LTMySDE2MHoiIGZpbGw9IiM3MDcwNzAiLz4KCTwvZz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8L3N2Zz4K)}
        .footer-bottom .social li a:hover .i-google-plus,.i-google-plus{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTkuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDUxMiA1MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDUxMiA1MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cG9seWdvbiBwb2ludHM9IjQ0OCwyMjQgNDQ4LDE2MCA0MTYsMTYwIDQxNiwyMjQgMzUyLDIyNCAzNTIsMjU2IDQxNiwyNTYgNDE2LDMyMCA0NDgsMzIwIDQ0OCwyNTYgNTEyLDI1NiA1MTIsMjI0ICAgIiBmaWxsPSIjRkZGRkZGIi8+Cgk8L2c+CjwvZz4KPGc+Cgk8Zz4KCQk8cGF0aCBkPSJNMTYwLDIyNHY2NGg5MC41MjhjLTEzLjIxNiwzNy4yNDgtNDguOCw2NC05MC41MjgsNjRjLTUyLjkyOCwwLTk2LTQzLjA3Mi05Ni05NmMwLTUyLjkyOCw0My4wNzItOTYsOTYtOTYgICAgYzIyLjk0NCwwLDQ1LjAyNCw4LjIyNCw2Mi4xNzYsMjMuMTY4bDQyLjA0OC00OC4yNTZDMjM1LjQyNCwxMDkuODI0LDE5OC40MzIsOTYsMTYwLDk2QzcxLjc3Niw5NiwwLDE2Ny43NzYsMCwyNTYgICAgczcxLjc3NiwxNjAsMTYwLDE2MHMxNjAtNzEuNzc2LDE2MC0xNjB2LTMySDE2MHoiIGZpbGw9IiNGRkZGRkYiLz4KCTwvZz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8L3N2Zz4K)}
        .footer-bottom .social li a .i-linkedin{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTkuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDUxMiA1MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDUxMiA1MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cmVjdCB5PSIxNjAiIHdpZHRoPSIxMTQuNDk2IiBoZWlnaHQ9IjM1MiIgZmlsbD0iIzcwNzA3MCIvPgoJPC9nPgo8L2c+CjxnPgoJPGc+CgkJPHBhdGggZD0iTTQyNi4zNjgsMTY0LjEyOGMtMS4yMTYtMC4zODQtMi4zNjgtMC44LTMuNjQ4LTEuMTUyYy0xLjUzNi0wLjM1Mi0zLjA3Mi0wLjY0LTQuNjQtMC44OTYgICAgYy02LjA4LTEuMjE2LTEyLjczNi0yLjA4LTIwLjU0NC0yLjA4Yy02Ni43NTIsMC0xMDkuMDg4LDQ4LjU0NC0xMjMuMDQsNjcuMjk2VjE2MEgxNjB2MzUyaDExNC40OTZWMzIwICAgIGMwLDAsODYuNTI4LTEyMC41MTIsMTIzLjA0LTMyYzAsNzkuMDA4LDAsMjI0LDAsMjI0SDUxMlYyNzQuNDY0QzUxMiwyMjEuMjgsNDc1LjU1MiwxNzYuOTYsNDI2LjM2OCwxNjQuMTI4eiIgZmlsbD0iIzcwNzA3MCIvPgoJPC9nPgo8L2c+CjxnPgoJPGc+CgkJPGNpcmNsZSBjeD0iNTYiIGN5PSI1NiIgcj0iNTYiIGZpbGw9IiM3MDcwNzAiLz4KCTwvZz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8L3N2Zz4K)}
        .footer-bottom .social li a:hover .i-linkedin,.i-linkedin{background-image: url(data:image/svg+xml;utf8;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iaXNvLTg4NTktMSI/Pgo8IS0tIEdlbmVyYXRvcjogQWRvYmUgSWxsdXN0cmF0b3IgMTkuMC4wLCBTVkcgRXhwb3J0IFBsdWctSW4gLiBTVkcgVmVyc2lvbjogNi4wMCBCdWlsZCAwKSAgLS0+CjxzdmcgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgdmVyc2lvbj0iMS4xIiBpZD0iQ2FwYV8xIiB4PSIwcHgiIHk9IjBweCIgdmlld0JveD0iMCAwIDUxMiA1MTIiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDUxMiA1MTI7IiB4bWw6c3BhY2U9InByZXNlcnZlIiB3aWR0aD0iMTZweCIgaGVpZ2h0PSIxNnB4Ij4KPGc+Cgk8Zz4KCQk8cmVjdCB5PSIxNjAiIHdpZHRoPSIxMTQuNDk2IiBoZWlnaHQ9IjM1MiIgZmlsbD0iI0ZGRkZGRiIvPgoJPC9nPgo8L2c+CjxnPgoJPGc+CgkJPHBhdGggZD0iTTQyNi4zNjgsMTY0LjEyOGMtMS4yMTYtMC4zODQtMi4zNjgtMC44LTMuNjQ4LTEuMTUyYy0xLjUzNi0wLjM1Mi0zLjA3Mi0wLjY0LTQuNjQtMC44OTYgICAgYy02LjA4LTEuMjE2LTEyLjczNi0yLjA4LTIwLjU0NC0yLjA4Yy02Ni43NTIsMC0xMDkuMDg4LDQ4LjU0NC0xMjMuMDQsNjcuMjk2VjE2MEgxNjB2MzUyaDExNC40OTZWMzIwICAgIGMwLDAsODYuNTI4LTEyMC41MTIsMTIzLjA0LTMyYzAsNzkuMDA4LDAsMjI0LDAsMjI0SDUxMlYyNzQuNDY0QzUxMiwyMjEuMjgsNDc1LjU1MiwxNzYuOTYsNDI2LjM2OCwxNjQuMTI4eiIgZmlsbD0iI0ZGRkZGRiIvPgoJPC9nPgo8L2c+CjxnPgoJPGc+CgkJPGNpcmNsZSBjeD0iNTYiIGN5PSI1NiIgcj0iNTYiIGZpbGw9IiNGRkZGRkYiLz4KCTwvZz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8Zz4KPC9nPgo8L3N2Zz4K)}
        .i-office{background-image: url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4NCjwhLS0gR2VuZXJhdG9yOiBBZG9iZSBJbGx1c3RyYXRvciAxNS4wLjAsIFNWRyBFeHBvcnQgUGx1Zy1JbiAuIFNWRyBWZXJzaW9uOiA2LjAwIEJ1aWxkIDApICAtLT4NCjwhRE9DVFlQRSBzdmcgUFVCTElDICItLy9XM0MvL0RURCBTVkcgMS4xLy9FTiIgImh0dHA6Ly93d3cudzMub3JnL0dyYXBoaWNzL1NWRy8xLjEvRFREL3N2ZzExLmR0ZCI+DQo8c3ZnIHZlcnNpb249IjEuMSIgaWQ9IkNhcGFfMSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIiB4bWxuczp4bGluaz0iaHR0cDovL3d3dy53My5vcmcvMTk5OS94bGluayIgeD0iMHB4IiB5PSIwcHgiDQoJIHdpZHRoPSI1MC4yNDRweCIgaGVpZ2h0PSI1MC4yNDRweCIgdmlld0JveD0iMCAwIDUwLjI0NCA1MC4yNDQiIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDUwLjI0NCA1MC4yNDQiIHhtbDpzcGFjZT0icHJlc2VydmUiPg0KPGc+DQoJPGc+DQoJCTxnPg0KCQkJPHBhdGggZmlsbD0iI0ZGRkZGRiIgZD0iTTI3LjU4NywyOS43ODdWMjguNjdjMC0xLjM2LTEuMTA0LTIuNDYzLTIuNDYzLTIuNDYzYy0xLjM2MSwwLTIuNDY0LDEuMTAzLTIuNDY0LDIuNDYzdjEuMTE3DQoJCQkJYzAsMS4zNTgsMS4xMDMsMi40NjMsMi40NjQsMi40NjNDMjYuNDgzLDMyLjI1LDI3LjU4NywzMS4xNDcsMjcuNTg3LDI5Ljc4N3oiLz4NCgkJCTxwYXRoIGZpbGw9IiNGRkZGRkYiIGQ9Ik0yOS4yNzYsMzEuMTQ5Yy0wLjU0NSwxLjc4Ny0yLjE5LDMuMS00LjE1MiwzLjFjLTEuOTYzLDAtMy42MDgtMS4zMTMtNC4xNTQtMy4xSDQuMDAxDQoJCQkJYy0xLjA3MSwwLTIuMDgzLTAuMjUtMi45OTEtMC42ODJ2MTEuMjY4YzAsMi4xOTksMS44LDQsNCw0aDQwLjIyNmMyLjIwMSwwLDQtMS44MDEsNC00VjMwLjQ2OQ0KCQkJCWMtMC45MDcsMC40MzMtMS45MiwwLjY4MS0yLjk4OSwwLjY4MUgyOS4yNzZMMjkuMjc2LDMxLjE0OXoiLz4NCgkJCTxwYXRoIGZpbGw9IiNGRkZGRkYiIGQ9Ik00Ni4wNzgsMTAuOTE3aC05LjYwM2MtMC41NzgtMy42MjYtMy43MjItNi40MDgtNy41MDgtNi40MDhoLTcuNjk0Yy0zLjc4NywwLTYuOTI3LDIuNzgyLTcuNTA4LDYuNDA4DQoJCQkJaC05LjZjLTIuMjkyLDAtNC4xNjcsMS44LTQuMTY3LDR2OS4yMzNjMCwyLjIwOCwxLjc5MSw0LDQsNGgxNi43OGMwLjA1Ny0xLjE0OCwwLjU1MS0yLjE4NiwxLjMzMi0yLjkzMw0KCQkJCWMwLjAyNC0wLjAyMiwwLjA1Mi0wLjA0MSwwLjA3Ny0wLjA2M2MwLjE3My0wLjE1OSwwLjM1My0wLjMwOSwwLjU1LTAuNDM5YzAuMDctMC4wNDcsMC4xNS0wLjA3OSwwLjIyMy0wLjEyMQ0KCQkJCWMwLjE2Mi0wLjA5MywwLjMyMi0wLjE5LDAuNDk3LTAuMjYyYzAuMTM3LTAuMDU3LDAuMjg1LTAuMDksMC40MjktMC4xMzNjMC4xMjQtMC4wMzcsMC4yNDItMC4wODYsMC4zNzEtMC4xMTINCgkJCQlDMjQuNTM4LDI0LjAzLDI0LjgyNywyNCwyNS4xMjIsMjRjMC4yOTYsMCwwLjU4NCwwLjAzMSwwLjg2MywwLjA4N2MwLjEyNywwLjAyNiwwLjI0NiwwLjA3NSwwLjM3MSwwLjExMg0KCQkJCWMwLjE0NSwwLjA0MywwLjI5MSwwLjA3NiwwLjQzLDAuMTM0YzAuMTc0LDAuMDcyLDAuMzMzLDAuMTY4LDAuNDk0LDAuMjYxYzAuMDc0LDAuMDQzLDAuMTU0LDAuMDc1LDAuMjI2LDAuMTIyDQoJCQkJYzAuMTk3LDAuMTI5LDAuMzc2LDAuMjc5LDAuNTUsMC40MzhjMC4wMjQsMC4wMjMsMC4wNTUsMC4wNDEsMC4wNzcsMC4wNjVjMC43ODIsMC43NDgsMS4yNzUsMS43ODIsMS4zMzIsMi45MzNoMTYuNzgNCgkJCQljMi4yMDksMCw0LTEuNzkxLDQtNHYtOS4yMzNDNTAuMjQ1LDEyLjcxNyw0OC4zNywxMC45MTcsNDYuMDc4LDEwLjkxN3ogTTE3LjYxOSwxMC45MTdjMC41MS0xLjU0MSwxLjk0Ny0yLjY2NCwzLjY1Ny0yLjY2NA0KCQkJCWg3LjY5NGMxLjcwOSwwLDMuMTQ2LDEuMTIzLDMuNjU2LDIuNjY0SDE3LjYxOXoiLz4NCgkJPC9nPg0KCTwvZz4NCjwvZz4NCjwvc3ZnPg0K)}
        section{padding-bottom: 0px;}
        .section.join-us{background-color: #fff9d6; padding-bottom: 0px;}
        .grey_bg{background-color:#f3f5f9bf;}
        .flex_order{display:flex; margin-bottom:30px;}
        .flex_order .flex_center{display:flex;align-items: center;}
        .heading_flex{position: relative; margin-bottom:80px; padding-bottom:80px;}
        .heading_flex:before{position: absolute;content: "";height:5px; width:30%; left:35%; bottom:40px; background-color:#FEE555;}
        .sec .heading{font-size: 48px;font-weight: 700;text-transform: uppercase; margin-bottom: 15px;}
        .sec .sub_heading{font-size: 24px;font-weight:600;}
        .sec .line{position: relative;}
        .sec .line::before{position: absolute;height: 4px; width:300px; background-color: #fedb89;content: "";bottom:-20px; left: 50%; margin-left: -150px;}
        @media screen and (max-width:640px) {            
            header .header{padding:10px 15px;}
            header .header .contact_us a{padding:8px 25px; font-size:1.1em;}
            .home_logo{margin-top:25px;text-align: center;}
            .home_logo img{width:200px;}
            .login-drop{top:2px;padding-right:0 !important;}
            .main_banner{flex-wrap: wrap;padding-bottom:20px;}
            .main_banner div.tag_line,.main_banner div.graphic{width:100%;}
            .main_banner div.graphic #geo-globe,.main_banner div.graphic #geo-globe canvas{height:300px!important;}
            .main_banner div.graphic{order:1;} 
            .main_banner div.tag_line{order:2;margin-bottom:5px; margin-top:50px;}
            .main_banner div.tag_line h1{font-size:48px;line-height:1em;margin-top:0;}
            .main_banner div.tag_line h3{font-size:28px;line-height:1.2em;margin-top:0;margin-bottom:0;}
            .link_button{margin-top:5px;}
            .link_button li,.link_button li a{display: block; text-align: center;padding:8px 0;font-size:1.06em;}
            .info_bg h2{font-size:2.5em;}
            .info_bg h5{font-size:1.1em;}
            .solution_type,.global_number{flex-wrap: wrap;}
            .solution{padding:15px;}
            .solution h2{font-size:2.6em;}
            .solution h2::before{height:5px;width:80%;left:10%;}
            .solution h3{font-size:1.6em;line-height: 1.3em;padding:0 0 20px; text-align: left;}
            .solution h3.normal{font-size:1.4em;line-height:1.3em;}
            .solution h4{font-size:1.4em;}
            .solution p{font-size: 1.1em; line-height:1.4em;}            
            .solution_type>div h6{margin-top:25px;}
            .solution_type>div.typo_font big{line-height:1em;}
            .solution_type>div.typo_font p{font-size:2em;}
            .global_number>div span.hidden_m{font-size:1em;}
            .global_number_link .btn{padding:8px 20px; margin-bottom:15px; font-size:1em;}
            section{padding-bottom: 0;}
            .flex_order{display:flex;flex-wrap:wrap;}
            .flex_order h3{margin-bottom:10px;text-align: center;}
            .flex_order .flex_1{order:1;}
            .flex_order .flex_2{order:2;padding:0;}
            .heading_flex{padding-bottom:50px;}
            .heading_flex:before{bottom:0;left:0;}
            .section.join-us{margin-top:0;padding-bottom:0px;}
            .sec .heading{font-size: 30px; line-height: 32px;}
            .sec .sub_heading{font-size: 18px;}
            .sec .line::before{width: 150px;margin-left: -80px;}
        }
        .heading_footer{
            font-size:48px;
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

    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-76506125-1');
    </script>
    <style>
        .footer {
            background: #F6F7F8;
            color: #4a4a4a;
        }

        .footer .top-footer {
            border-bottom: solid 1px #dedada;
            position: relative;
            height: 170px;
        }

        .footer .top-footer img {
            background: linear-gradient(to bottom, #fa0e75, #aa26ad 49%, #583fe6);
            border-radius: 50%;
            width: 60px;
            margin: 60px 20px 34px 20px;
        }



        .footer .top-footer a {
            margin-top: 60px;
        }

        .footer .bottom-footer a, .footer .bottom-footer a:hover, .footer .bottom-footer a:visited, .footer .bottom-footer a:hover, .footer .bottom-footer a:active {
            display: flex;
            flex-direction: column;
            color: #333333;
            text-decoration: none;
        }

        .footer .bottom-footer .col-md-3 {
            margin-bottom: 40px;
            margin-top: 60px;
            line-height: 30px;
        }

        .footer .bottom-footer .col-md-3 .h6, .footer .bottom-footer .col-md-3 h6 {
            color: #111;
            font-size: 14px;
        }

        .footer .bottom-footer .social-links {
            display: flex;
            flex-direction: row;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        .footer .top-footer a {
            margin-top: -58px;
        }
        .footer .bottom-footer .social-links a, .footer .bottom-footer .social-links a:hover, .footer .bottom-footer .social-links a:visited, .footer .bottom-footer .social-links a:hover, .footer .bottom-footer .social-links a:active {
            width: 35px;
            height: 35px;
            background: #4a4a4a;
            border-radius: 50%;
            margin: 2px 10px 2px 0;
        }

        .footer .bottom-footer .copyright {
            margin-bottom: 30px;
        }
        @media (max-width: 1200px) {


            .footer .top-footer {
                position: initial;
                height: auto;
            }

            .footer .top-footer img {
                display: block;
                margin: 50px auto 0;
            }

            .footer .top-footer h3, .footer .top-footer .h3, .footer .top-footer h5, .footer .top-footer .h5 {
                display: block;
                text-align: center;
            }

            .footer .top-footer .h5, .footer .top-footer h5 {
                position: initial;
                top: 0;
                left: 0;
            }

            .footer .top-footer a {
                display: block;
                margin: 20px auto 40px;
                float: none !important;
            }
        }

        footer .btn {
            width: 220px;
            height: 42px;
            border-radius: 2px;
            background-color: #03dad7;
            box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.15);
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 0.2px;
            text-align: center;
            color: #fafafa;
        }
        footer .btn:hover{
            color:white;
            opacity:.9;
        }
        .footer .bottom-footer .social-links a, .footer .bottom-footer .social-links a:hover, .footer .bottom-footer .social-links a:visited, .footer .bottom-footer .social-links a:hover, .footer .bottom-footer .social-links a:active {
            width: 35px;
            height: 35px;
            background: #eaeaea;
            border-radius: 50%;
            margin: 2px 10px 2px 0;
            color: #6d6b6b !important;
            padding: 10px;
            font-size: 17px;
            padding-top: 8px;
            text-align: center;
            margin: 3px;
        }
        .footer hr{
            color:lightgrey!important;
        }.footer .col-sm-10 {
            margin-top: 44px;
        }
        .copyright{
/*            padding-bottom:100px;*/
padding-left:15px;
}

.ml-50{
    margin-left:50px !important;
}
.navbar-brand{
    font-size:36px;
    line-height: unset !important;
}
.hamburger,.navbar_top{display:none;}
.main-nav .logo{top:4px;}
@media screen and (max-width: 900px){
    .main-nav .logo{top:0;}
    .navbar-brand{
        font-size:18px;
        line-height: 20px;
    }
    .ml-50{
        margin-left:10px !important;
        padding:20px;
    }
    .poster_img{
        max-width:100% !important;
    }
    .nav-tabs.nav-justified>li {
        float: left !important;
    }
    .div-outer-block{
        max-width:100% !important;
        padding:10px; 

    }
}
.nav > li > a:focus, .nav > li > a:hover {
    text-decoration: underline;
    color:#fff;
    background-color: #33cc00;
}
.btn-white{
    color:#33cc00;
    background-color:#fff;
}
.btn-white:hover{
    color:#33cc00!important;
    background-color:#fff;
}
.poster_img{
    max-width:400px;
}
.fw-bolder{
    font-weight:bolder;
}
.text-sociocharge{
    color:#33cc00;
}
.text-grey{
    color:#e5e5e5;
}
.btn-sociocharge{
    background-color:#33cc00;
    color: white; 
/*    font-weight: bold;*/
    border-radius: 7px;
    width: auto;  
    margin-top: 20px;
    margin-bottom: 20px;
    max-width:275px;
    margin: 20px auto;
}
.div-outer-block{
    border-radius:5px;
    overflow:hidden;
    padding:10px; 
}
.nav-tabs.nav-justified>.active>a, .nav-tabs.nav-justified>.active>a:focus, .nav-tabs.nav-justified>.active>a:hover, .nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover, .nav-tabs.nav-justified>.active>a{
    border:0px !important;
    text-decoration:none !important;
}
.nav-tabs.nav-justified>li, .nav-tabs.nav-justified>li > a  {
    color:#777;
    font-weight:700; 
}

.nav-tabs.nav-justified>li > a:hover, .nav-tabs.nav-justified>li.active:hover  {
    color:#33cc00;
    background-color:#fff;
    font-weight:700; 
    border:0px;
    border-bottom:2px solid #33cc00;
}
.nav-tabs.nav-justified>li.active:hover  {
    color:#33cc00;
    background-color:#fff;
    font-weight:700; 
    border-bottom:2px solid #33cc00;
    text-decoration:none;
}

.nav-tabs.nav-justified>li.active {
    color:#33cc00;
    font-weight:700; 
    text-decoration:none;
    border-bottom:2px solid #33cc00;
}
.container-mob-nav{
    padding:10px;
}
.modal-login.modal-dialog {
    margin-top: 10px !important;
}
.navbar-nav>li>a{
    padding-top: 10px;
    padding-bottom: 10px;
}

.nav > li > a.btn-white:hover {
    text-decoration: none;
    color: #000!important;
    background-color: #fff;
}

.abcRioButton{
    height: 36px;
    width: 218px!important;
}

.site-heading h2 {
  display: block;
  font-weight: 700;
  margin-bottom: 10px;
  text-transform: uppercase;
}

.site-heading h2 span {
  color: #ffaf5a;
}

.site-heading h4 {
  display: inline-block;
  padding-bottom: 20px;
  position: relative;
  text-transform: capitalize;
  z-index: 1;
}

.site-heading h4::before {
  background: #ffaf5a none repeat scroll 0 0;
  bottom: 0;
  content: "";
  height: 2px;
  left: 50%;
  margin-left: -25px;
  position: absolute;
  width: 50px;
}

.site-heading {
/*  margin-bottom: 60px;*/
  overflow: hidden;
  margin-top: -5px;
}


.features-items,
.features-items .items-box {
  overflow: hidden;
}

.features-area .equal-height::after {
/*  background: #e7e7e7 none repeat scroll 0 0;*/
content: "";
height: 100%;
position: absolute;
right: -1px;
top: 0;
width: 1px;
}

.features-area.item-full .equal-height::before {
/*  background: #e7e7e7 none repeat scroll 0 0;*/
content: "";
height: 1px;
position: absolute;
bottom: -1px;
right: 0;
width: 100%;
}

.features-area .features-items .col-md-5, 
.features-area .features-items .col-md-7 {
  display: table-cell;
  float: none;
  vertical-align: middle;
}

.features-area .features-items.reversed .col-md-5, 
.features-area .features-items.reversed .col-md-7 {
  display: inline-block;
  float: left;
}

.features-area .features-items.reversed .info-box {
  float: right;
}

.features-area .features-items .item {
  padding: 15px 30px;
}

.features-area.item-full .features-items .item {
  padding: 30px;
}

.features-area .features-items .item h4 {
  position: relative;
}

.features-area.bottom-small {
  padding-bottom: 25px;
}

.features-area.default-padding.bottom-none {
  padding-bottom: 30px;
}

.features-area .item .icon {
  margin-bottom: 20px;
}

.features-area .item .info {
}

.features-area .item .icon i {
  background: #ffffff none repeat scroll 0 0;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  -moz-box-shadow: 0 0 10px #cccccc;
  -webkit-box-shadow: 0 0 10px #cccccc;
  -o-box-shadow: 0 0 10px #cccccc;
  box-shadow: 0 0 10px #cccccc;
  color: #ffaf5a;
  display: inline-block;
  font-size: 30px;
  height: 100px;
  line-height: 100px;
  position: relative;
  text-align: center;
  width: 100px;
  z-index: 1;
}

.features-area .features-items .items-box i {
  background: transparent;
}

.features-area .item .icon {
  margin-bottom: 25px;
}

.features-area .features-items.icon-solid i {
  border-radius: inherit;
  -moz-box-shadow: 0 0 10px #cccccc;
  -webkit-box-shadow: 0 0 10px #cccccc;
  -o-box-shadow: 0 0 10px #cccccc;
  box-shadow: 0 0 10px #cccccc;
  color: #ffaf5a;
  display: inline-block;
  font-size: 50px;
  height: 80px;
  line-height: 80px;
  position: relative;
  text-align: center;
  width: 80px;
} 
.features-area .item .info p {
  margin: 0;
}

.features-area .features-items.less-icon .items-box.inc-cell .item .info {
  padding-left: 0;
}

.features-area .features-items .items-box.inc-cell .item .info a {
  color: #666666;
  display: inline-block;
  margin-top: 15px;
  text-transform: uppercase;
}

.features-area .features-items .items-box.inc-cell .item .info a:hover {
  color: #ffaf5a;
}

#exTab1 .tab-content {
  color : white;
  background-color: #428bca;
  padding : 5px 15px;
}
#pulRight{
  text-align:right;
  float:right;
}

#exTab1 .nav-pills > li > a {
  border-radius: 0;
}

#exTab1 > .nav-pills > li.active > a {
  color: #fff;
  background-color: inherit;
  border-bottom: 3px solid #fff;
  text-decoration: none;
}
@media only screen and (max-width: 600px) {
  #exTab1 > .nav-pills > li.active > a {
    font-size: 13px;
    padding: 9px 3px 9px 3px;
    margin-right: 12px;
}

#exTab1 .nav-pills > li > a {
    font-size: 13px;
    padding: 9px 3px 9px 3px;
    margin-right: 12px;
}

.footer .bottom-footer .col-md-3 {
            margin-bottom: 20px;
            margin-top: 0px;
            line-height: 30px;
        }
        .subFooterTextAlign{
            text-align: center!important;
            margin-bottom: 10px;
            color:#777;
        }

        .clientSlide{ 
    padding: 30px 20px 30px 20px!important;
}

/*.BirdsViewContentHeading{
    font-size: 18px!important;
}*/
.features-area .item .info h4 { 
    font-size: 18px!important;
}
.birdsViewParagraph{
   font-size: 14px;
}
/*#exTab1{
    padding: 0px!important;
}*/
.navContainer{
    padding: 0px!important;
    width: auto!important;
}

.howSocioWorks > .h4{
    font-size: 17px!important;
}
} 
#exTab1 > .nav > li > a:hover{
    text-decoration: none;
color: #fff;
background-color: inherit;
ont-weight: 500;
border-bottom: 3px solid #fff;
padding: 10px 3px 10px 3px!important;
}

#exTab1 .nav-pills > li > a {
    color: #fff;
font-weight: 500;
padding: 10px 3px 10px 3px!important;
}

.howSocioWorks{
    align-items: flex-start;
    text-align: left;
    display: flex;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    flex-direction: column;
    align-self: center;
    margin-left: 20px;
}
.clientSlide{
    background-color:#fff;
    border-radius: 18px;
    padding: 30px 70px 30px 70px;
}
.features-area .item .info h4 {
    font-weight: 600;
/*    text-transform: capitalize;*/
    font-size: 20px;
    color: #777;
}
/*.BirdsViewContentHeading{
    font-size: 24px!important;
    font-weight: bold!important;
    color: #000!important;
}*/
.birdsViewParagraph{
    color: #aaa7a7;
}
/*#exTab1{
    padding: 0px 85px 0px 100px;
}*/

.navContainer{
    width: 1220px;
    padding-left: 20px;
}
</style>
</head>
<body class="grey_bg">
    <!-- loading -->
    <div class="loading-screen">
        <div class="loading-animation">
            <img src="https://www.sociocharge.com/img/logo.svg" alt="" class="loading-logo">
            <div class="loading-bar"></div>
        </div>
    </div>
    <!--Validate Code-->
    <?php include("header.php")?>
    <!-- welcome -->
    <section style="background-color:#33cc00">
    <div class="container navContainer" style="">
    <div id="exTab1" class="container-fluid" style="background-color:#33cc00">  
        <ul  class="nav nav-pills" style="margin-bottom: 0px;min-height: 0px;">
            <li class="active">
                <a  href="https://www.sociocharge.com" >Students</a>
            </li>
            <li><a href="https://www.sociocharge.com/employers.php" >Companies</a>
            </li>
            <li><a href="https://www.sociocharge.com/for-campuses.php" >Campuses</a>
            </li>
            <li id="pulRight" class="hidden visisble-md visible-lg"><a href="#4a" data-toggle="tab">Student app coming soon <img src="https://www.sociocharge.com/img/android.png" style="height: 20px;width: 20px;"> </a>
            </li>
            <li id="pulRight" class="hidden visisble-sm visible-xs"><a href="#5a" data-toggle="tab"><img src="https://www.sociocharge.com/img/android.png" style="height: 17px;width: 17px;"> </a>
            </li>
        </ul> 
    </div>
    </div>
    </section>
    <nav class="navbar m-b-0 hidden visisble-md visible-lg" style="background-color:#fff;color:#000;padding: 20px 0px 10px 0px;/*background-color:#33cc00*/">
        <div class="container">
            <div class="navbar-header"> 
                <a class="navbar-brand p-0" style="color:#000" href="https://www.sociocharge.com"> 
                    <!-- Socio<span style="color:#33cc00;">charge</span> -->
                    <img src="img/12-3.png" style="height: 50px;top: 14px;position: absolute;padding: 0px 11px 0px 11px;">
                </a>
            </div>
            <ul class="nav navbar-nav navbar-right">

                <!--<li><a class="text-white hidden visisble-md visible-lg" href="impact-lab.php">Impact Lab </a></li>-->
                <!-- <li><a class="hidden visisble-md visible-lg" href="https://www.sociocharge.com/employers.php">For employers</a></li> -->
                <!-- <li><a class=" hidden visisble-md visible-lg">|</a></li> -->
                <li><a class="signInSocio" href="javascript:void(0)" id="" style="padding: 8px 24px 8px 24px;margin-right:5px;background-color: #e5e5e5;border-radius: 10px;color: #000;">Login</a></li>
                <li><a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" style="padding: 8px 24px 8px 24px;background-color: #33cc00;border-radius: 10px;color: #000;">Create a profile</a></li>
            </ul>  
        </div> 
    </nav> 
    <nav class="navbar m-b-0 hidden visisble-sm visible-xs" style="background-color:#fff;color:#000;padding: 0px 0px 0px 0px;/*background-color:#33cc00*/"> 
        <div class="container container-mob-nav">
            <div class="pull-left navbar-header"> 
                <a class="navbar-brand" style="color:#000;font-size:30px;line-height: 14px!important;" href="https://www.sociocharge.com"> <!-- Socio<span style="color:#33cc00;">charge</span> -->
                    <img src="img/12-3.png" style="height: 32px;top: 19px;position: absolute;"> </a>
            </div> 
            <ul class="pull-right list-inline m-t-10">
                <li><a class="signInSocio" href="javascript:void(0)" id="" style="padding: 6px 15px 6px 15px;background-color: #e5e5e5;border-radius: 3px;color: #000;font-size: 10px;">Login</a></li>
                <li><a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" style="padding: 6px 15px 6px 15px;;background-color: #33cc00;border-radius: 3px;color: #000!important;font-size: 10px;">Create a profile</a></li>
            </ul>
        </div>
    </nav> 
    <div class="main_banner_main inter">
        <div class="container main_banner">
            <div class="home_logo wow fadeInDown hidden" data-wow-duration="1s"><img src="img/home_logo.svg"></div>
        </div>
        <div class="container main_banner">
            <div class="graphic hidden visisble-md visible-lg">
                <div id="geo-globe" class="wow fadeInUp" data-wow-duration="1s">
                    <canvas id="canvas"></canvas>
                </div>
            </div>
            <div class="tag_line" style="color:#fff!important;">
                <div>
                    <h1 class="wow fadeInUp" data-wow-duration="1s">Career network for students & recent graduates.</h1>
                    <h4 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s" style="color:#fff;margin-bottom: 40px;font-size: 20px;line-height: 28px;"> The best way to find career building opportunities, showcase your skills & land great internships and jobs.</h4> 
                    <a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" style="font-size: 20px;border-radius: 7px;color: #000;">Create a profile</a>
                </div>
            </div>            
        </div>
    </div> 
    <section class="bg-white"> 
        <div class="container inter ">
            <div class="row hidden visisble-md visible-lg">
                <div class="col-md-12 text-center">
                    <h4 style="color:#777;font-size: 11px;line-height: 12px;font-weight: 800;letter-spacing: 2px;"> FEATURED IN</h4>
                </div> 
                <div class="col-md-4 text-right m-b-20">
                    <img src="img/11-removebg1.png" style="height: 35px;width: 50%;">
                </div>
                <div class="col-md-4 text-center m-b-20">
                   <img src="img/10-removebg.png" style="height: 35px;width: 50%;">
                </div>
                <div class="col-md-4 text-left m-b-20">
                   <img src="img/9-removebg.png" style="height: 35px;width: 50%;">
                </div>
            </div>

            <div class="row hidden visisble-sm visible-xs">
                <div class="col-md-12 text-center">
                    <h4 style="color:#777;font-size: 11px;margin-bottom: 20px;;font-weight: 800;letter-spacing: 2px;"> FEATURED IN</h4>
                </div> 
                <div class="col-md-4 text-center m-b-20">
                    <img src="img/11-removebg1.png" style="max-height: 45px;max-width: 150px;">
                </div><div class="col-md-4 text-center m-b-20" >
                    <img src="img/10-removebg.png" style="max-height: 45px;max-width: 150px;">
                </div><div class="col-md-4 text-center m-b-20" >
                    <img src="img/9-removebg.png" style="max-height: 45px;max-width: 150px;">
                </div>
            </div>
        </div> 
    </section> 


    <section class=" bg-white " style="border-top:2px solid #e5e5e5;">  
        <div class="container p-5  ">
            <div class="bg-white div-outer-block">
                <center><h1 class="fw-bolder m-b-40" style="font-size: 36px;line-height: 1.2em;font-weight: 800;letter-spacing: -.03em;color: #000;">How Sociocharge works.</h1> </center> 

                <div class="row"> 
                    <div class="col-md-6"> 
                        <div class="row  flex_order"> 
                            <!-- <div class="flex_1 col-md-3 col-xs-12"  data-aos="fade-up"> 
                                <br><center><img style="height: 80px;position: absolute;" src="img/4.png?ver=1"  class="img-responsive"   alt=""></center>
                            </div> -->
                            <div class="col-md-12 flex_2 flex_center" data-aos-mirror="true" data-aos="fade-up"> 
                                <img style="margin-left: 5px;height: 80px;position: sticky;top: 80px;margin-bottom: 12px;" src="img/4.png?ver=2"  class="img-responsive"   alt="">
                                <div class="inter howSocioWorks"> 
                                    <p style="color:blue" class="h5">Step-1</p>
                                        <p style="margin: 10px 0px 10px 0px;color:#000;line-height: 22px;font-weight: 600;letter-spacing: -.02em;" class="h4 fw-bolder">Set your NORTH star.
                                            </p>
                                            <p style="color:#000;font-size: 12px;line-height: 16px;" class="">Create your profile, set your work preferences & select your career direction aligned to your interests, skills, values & aspirations.</p> 
                                        </div>
                                    </div> 
                                </div> 
                            </div> 
                            <div class="col-md-6"> 
                             <div class="row  flex_order"> 
                                <!-- <div   data-aos="fade-up" class="flex_1 col-md-3 col-xs-12">
                                    <center><img src="img/bulb.png" class="img-responsive poster_img" alt=""></center>
                                </div> -->
                                <div class="col-md-12 flex_2 flex_center"  data-aos="fade-up"> 
                                    <img style="margin-left: 5px;height: 80px;position: sticky;top: 80px;margin-bottom: 12px;" src="img/2.png?ver=2"  class="img-responsive"   alt="">
                                   <div class="inter howSocioWorks"> 
                                        <p style="color:blue" class="h5">Step-2</p>
                                            <p style="margin: 10px 0px 10px 0px;color:#000;line-height: 22px;font-weight: 600;letter-spacing: -.02em;" class="h4 fw-bolder">Learn what it takes to kickstart your career.</p>
                                                <p style="color:#000;font-size: 12px;line-height: 16px;" class="">Get recommendations on personalised learning resources. Find matching companies & learn more about them. Compete in business competitions, attend career events & engage with the community.</p> 
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row  flex_order"> 
                                        <!-- <div class="flex_1 col-md-3 col-xs-12"  data-aos="fade-up"> 
                                            <center><img  src="img/group.png?ver=1"  alt=""></center>
                                        </div> -->
                                        <div class="col-md-9 flex_2 flex_center"  data-aos="fade-up"> 
                                             <img style="margin-left: 5px;height: 80px;position: sticky;top: 80px;margin-bottom: 12px;" src="img/1.png?ver=2"  class="img-responsive"   alt="">
                                           <div class="inter howSocioWorks"> 
                                                <p style="color:blue" class="h5">Step-3
                                                    </p>
                                                    <p style="margin: 0px;color:#000;line-height: 22px;font-weight: 600;letter-spacing: -.02em;" class="h4 fw-bolder">Showcase your skills on your profile.
                                                        </p>
                                                        <p style="color:#000;font-size: 12px;line-height: 16px;" class="h5">
                                                           Companies find you though talent leaderboard & your profile. Ensure your have those skills on your profile that your favourite companies look for. </p> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row  flex_order"> 
                                                <!-- <div   data-aos="fade-up" class="flex_1 col-md-3 col-xs-12">
                                                    <center><img src="img/cube.png"  class="img-responsive poster_img" alt=""></center>
                                                </div> -->
                                                <div class="col-md-9 flex_2 flex_center"  data-aos="fade-up"> 
                                                     <img style="margin-left: 5px;height: 80px;position: sticky;top: 80px;margin-bottom: 12px;" src="img/3.png?ver=2"  class="img-responsive"   alt="">
                                                   <div class="inter howSocioWorks"> 
                                                        <p style="color:blue" class="h5">Step-4
                                                            </p>
                                                            <p style="margin: 0px;color:#000;line-height: 22px;font-weight: 600;letter-spacing: -.02em;" class="h4 fw-bolder">Find matching jobs & internships.
                                                                </p>
                                                                <p style="color:#000;font-size: 12px;line-height: 16px;" class="h5">Compete in relevant hiring challenges & land great internships & jobs.</p> 
                                                            </div>
                                                        </div> 
                                                    </div>
                                                </div>
                                            </div> 


                                        </div> 
                                    </div>   
                                </section>

                                <section style="background-color:#000;">  
                                    <div class="container p-5  ">
                                        <center><h1 class="fw-bolder" style="margin-top:50px;margin-bottom:50px;color:#fff;font-size: 30px;">Join the community of students coming from.</h1></center>
                                        <div class="col-md-12">
                                            <div class="clientSlide" style=""> 
                                                <?php
                                                for ($i=1; $i < 7; $i++) { 
                                                    ?>
                                                    <div style="padding: 10px;margin-top: 5px;margin-bottom: 5px;"> 
                                                        <div style="width:100%;height: 100%;display: inline-block;">
                                                            <img src="img/slider-<?php echo $i;?>.png"alt="" style="height: 70px;">
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </div> 
                                        </div>
                                        <div class="col-md-12 text-center"> 
                                            <a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" style="margin-top:50px;margin-bottom:50px;font-size: 20px;border-radius: 7px;color: #000;">Create a profile</a>
                                        </div>
                                    </div>
                                </section>


                                <section style="padding-top: 70px;background-color: #fff;"> 
                                    <div class="container inter">
                                      <div class="row flex_order"> 
                                        <div class="col-md-8 flex_2 flex_center"  data-aos="fade-up"> 
                                            <div class="inter ml-50" >
                                                <h1 class="fw-bolder" style="color:#000;font-size: 39px;line-height: 1.1em;letter-spacing: -.02em;font-weight: 800;font-weight: 800;">AI-powered personalised career building opportunities & jobs.</h1>
                                                <p style="color:#000;margin-top: 0;font-family: Inter,sans-serif; font-size: 20px;line-height: 1.4em;font-weight: 400;">Select your career path and navigate your career with personalised opportunites in terms of learning resources, career based events, hiring challenges, live projects & jobs.
                                                </p>
                                                <a href="" type="button" class="btn btn-lg btn-sociocharge"  href="javascript:void(0)" data-toggle="modal" data-target="#loginModal">Create a profile</a> 
                                                <div id="ngoTab" class="tab-pane fade p-20 active in">

                                                    <ul class=" row list-inline list m-l-0 m-b-0">
                                                        <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                                                            <figure>
                                                                <img style="height:50px;width:50px;" src="img/7-1.png" class="img-responsive img-circle">
                                                            </figure>
                                                            <div class="m-l-10 hidden visisble-md visible-lg" style="left: 5px;position: absolute;margin-left: 55px;right: -115px;top: -12px;">
                                                                <h6 style="margin-bottom: 4px;font-size: 12px;line-height: 20px;">I am just loving customised space to shape my journey to become a management consultant.
                                                                Manish - Management student, GLIM</h6>
                                                            </div>

                                                            <div class="m-l-10 hidden visisble-sm visible-xs" style="left: 5px;position: absolute;margin-left: 55px;right: -265px;top: -12px;">
                                                                <h6 style="margin-bottom: 4px;font-size: 12px;line-height: 20px;">I am just loving customised space to shape my journey to become a management consultant.
                                                                Manish - Management student, GLIM</h6>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div> 
                                            </div>
                                        </div> 
                                        <div data-aos="fade-up" class="flex_1 col-md-4 col-xs-12">
                                            <center><img src="img/6-1.png"  class="img-responsive poster_img hidden visible-md visible-lg" alt="" style="height: 100%;width: 100%;">
                                                <img src="img/6-1.png"  class="img-responsive poster_img hidden visible-sm visible-xs" alt="" style="height: 400px;">
                                            </center>
                                        </div> 
                                    </div>
                                </div> 
                            </section> 

                            <section style="padding-top: 70px;background-color: #000;"> 
                                <div class="container inter">
                                  <div class="row flex_order"> 
                                    <div data-aos="fade-up" class="flex_1 col-md-6 col-xs-12">
                                        <center><img src="img/network.png"  class="img-responsive poster_img" alt="" style="height: 100%;width: 100%;"></center>
                                    </div> 
                                    <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                        <div class="inter ml-50" >
                                            <h1 class="fw-bolder" style="color: #fff;font-size: 39px;line-height: 1.1em;letter-spacing: -.02em;font-weight: 800;">Leverage the power of Sociocharge network.</h1>
                                            <p style="color: #fff;margin-top: 0;font-family: Inter,sans-serif;font-size: 20px;line-height: 1.4em;font-weight: 400;">Learn more about companies and what skills they look for. Get benefitted from peer-to-peer engagements around your career direction.
                                            </p>
                                            <div id="ngoTab" class="tab-pane fade p-20 active in">

                                                <ul class=" row list-inline list m-l-0 m-b-0">
                                                    <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                                                        <figure>
                                                            <img style="height:50px;width:50px;" src="img/8-1.png" class="img-responsive img-circle">
                                                        </figure>
                                                        <div class="m-l-10 hidden visisble-md visible-lg" style="left: 5px;position: absolute;margin-left: 55px;right: -216px;top: -12px;color: #fff;">
                                                            <h6 style="margin-bottom: 4px;font-size: 12px;line-height: 20px;">I got many career related queries resolved with the help of
                                                                fellow community members in the network. I could also get to know more about culture in companies before applying.
                                                            Divya: First year, MBA, IIM Indore.</h6>
                                                        </div>

                                                        <div class="m-l-10 hidden visisble-sm visible-xs" style="left: 3px;position: absolute;margin-left: 56px;right: -255px;top: -12px;color: #fff;text-align: justify;">
                                                            <h6 style="margin-bottom: 4px;font-size: 12px;line-height: 20px;">I got many career related queries resolved with the help of
                                                                fellow community members in the network. I could also get to know more about culture in companies before applying.
                                                            Divya: First year, MBA, IIM Indore.</h6>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div> 
                                            <div class="col-md-12"> 
                                            <a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" style="margin-top:50px;margin-bottom:50px;font-size: 20px;border-radius: 7px;color: #000;">Create a profile</a>
                                        </div>
                                        </div>
                                    </div> 

                                </div>
                            </div> 
                        </section> 

                        <section style="padding-top: 70px;background-color: #fff;"> 
                            <div class="container inter">
                              <div class="row flex_order"> 
                                <div class="col-md-8 flex_2 flex_center"  data-aos="fade-up"> 
                                    <div class="inter ml-50" >
                                        <h1 class="fw-bolder" style="color: #000;font-size: 39px;line-height: 1.1em;letter-spacing: -.02em;font-weight: 800;">Showcase your skills, values & preferences on your Sociocharge profile.</h1>
                                        <p style="color: #000;margin-top: 0;font-family: Inter,sans-serif;font-size: 20px;line-height: 1.4em;font-weight: 400;">There are many ways you showcase proof of your skills.
                                            <ul style="  color: #000;font-family: Inter,sans-serif;font-size: 17px;line-height: 1.4em;font-weight: 400;">
                                                <li>Compete to solve real business problems of companies.</li>
                                                <li>Complete gig projects aligned with your skills.</li>
                                                <li>Add proof of your past work experience and skills learned.</li>
                                            </ul>
                                        </p>
                                        <a href="" type="button" class="btn btn-lg btn-sociocharge"  href="javascript:void(0)" data-toggle="modal" data-target="#loginModal">Create a profile</a> 
                                    </div>
                                </div> 

                                <div data-aos="fade-up" class="flex_1 col-md-4 col-xs-12">
                                    <center><img src="img/skils2.png"  class="img-responsive poster_img" alt="" style="height: 100%;width: 100%;"></center>
                                </div>  
                            </div>
                        </div> 
                    </section> 

                    <section id="features" class="features-area item-full text-center cell-items default-padding" style="padding-top: 50px;background-color: #fff;border-top: 1px solid #e5e5e5;">
                        <div class="container"> 
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="site-heading text-center">
                                        <h2 style="color: #777!important;">Bird's - eye view of Sociocharge</h2> 
                                    </div>
                                </div>
                            </div>
                            <div class="row features-items">
                                <div class="col-md-4 col-sm-6 equal-height">
                                    <div class="item">
                                       <div class="info" style="text-align: left;">
                                        <h4 class="BirdsViewContentHeading">Personalised space to kickstart your career.</h4>
                                        <p class="birdsViewParagraph">Learning resources | Clubs | Jobs | Tests | Challenges | Projects
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 equal-height">
                                <div class="item">
                                   <div class="info" style="text-align: left;">
                                    <h4 class="BirdsViewContentHeading">Unified & dynamically updated profile.</h4>
                                    <p class="birdsViewParagraph">Update your learning & experiences | Apply to job directly with your Sociocharge profile.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 equal-height">
                            <div class="item">
                               <div class="info" style="text-align: left;">
                                <h4 class="BirdsViewContentHeading">Intelligent notifications & alerts.</h4>
                                <p class="birdsViewParagraph">Never miss an update related to your career direction.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 equal-height">
                        <div class="item"> 
                           <div class="info" style="text-align: left;">
                            <h4 class="BirdsViewContentHeading">100s of industry validated tests to boost your skill credit score.</h4>
                            <p class="birdsViewParagraph">Never miss an opportunity, showcase skills on you Sociocharge profile that your favourite companies look for. (coming soon..)
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 equal-height">
                    <div class="item">
                       <div class="info" style="text-align: left;">
                        <h4 class="BirdsViewContentHeading">Compete to step up in the leaderboard.</h4>
                        <p class="birdsViewParagraph">Raise your bar and compete on skills to stand out from crowd.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 equal-height">
                <div class="item">
                   <div class="info" style="text-align: left;">
                    <h4 class="BirdsViewContentHeading">Leverage the power of Sociocharge network.</h4>
                    <p class="birdsViewParagraph">Peer-to-peer engagements around your career direction. Help others and get help.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<section style="padding-top: 50px;padding-bottom: 50px;background-color: #000;">
    <div class="container"> 
        <div class="row">
            <h1 class="fw-bolder text-center" style="margin-top:20px;margin-bottom:60px;font-size: 30px;color: #fff;">What students are saying.</h1>
        </div>
        <div class="row mx-auto">
            <div class="col-md-4 d-flex">
                <div class="card h-100 d-inline-block m-b-20" style="height:250px;width: 25rem;padding: 40px 20px 40px 20px;border-radius: 30px;margin: auto;">
                    <p style="font-size: 18px;">"I got a sense of direction very quickly. Now I am more focussed on my career direction."</p>
                    <p>
                        <b>
                            Niyati
                        </b>
                        2nd year, B-tech, NSIT
                    </p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="card h-100 d-inline-block m-b-20" style="height:250px;width: 25rem;padding: 40px 20px 40px 20px;border-radius: 30px;margin: auto;">
                   <p style="font-size: 18px;">"Opportunity to ask career related questions is amazing. We learn from each other very well."</p>
                   <p>
                    <b>
                        Dev
                    </b>
                    IIM Indore
                </p>
            </div>
        </div>
        <div class="col-md-4 d-flex">
            <div class="card h-100 d-inline-block m-b-20" style="height:250px;width: 25rem;padding: 40px 20px 40px 20px;border-radius: 30px;margin: auto;">
               <p style="font-size: 18px;">"Competing in business challenges to solve real business problems is wonderful. I got a chance to work in team setting."</p>
               <p>
                <b>
                    Raksha
                </b>
                MBA, GLIM
            </p>
        </div>
    </div>
</div>
</div>
</section>
<section style="padding-top: 50px;background-color: #fff;padding-top: 50px;padding-bottom: 50px;">
    <div class="container"> 
        <div class="row">
            <h1 class="fw-bolder text-center hidden visisble-md visible-lg" style="color: #000;font-size: 39px;line-height: 1.1em;letter-spacing: -.02em;font-weight: 800;">Navigate your career with Socio<span style="color:green;">charge</span></h1>
            <h1 class="fw-bolder text-center hidden visisble-sm visible-xs" style="font-size: 35px;color: #000;">Navigate your career with Socio<span style="color:green;">charge</span></h1>
            <center><p style="color: #000;margin-top: 0;font-family: Inter,sans-serif;font-size: 20px;line-height: 1.4em;font-weight: 400;">"Start from day <span style="color:blue;">#1</span> in your college."</p>
                <a href="" type="button" class="btn btn-lg btn-sociocharge"  href="javascript:void(0)" data-toggle="modal" data-target="#loginModal">Create a profile</a>
            </center>
        </div>
    </div>
</section>

<footer class="footer" style="border-top: 1px solid #e5e5e5;background-color: #fff;">
    <div class="container"> 
        <div class="bottom-footer">
            <div class="col-md-3 col-sm-4 col-xs-12">
                <h2>Socio<span style="color:green;">charge</span></h2>
                <a href="https://blog.sociocharge.com/students">Blog</a>
                <a href="https://www.sociocharge.com/about-us.php">About</a>
                <a href="https://www.sociocharge.com/leadership.php">Our team</a>
                <!--<a href="#">Career</a> -->
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <h2>Students</h2>
                <a href="https://www.sociocharge.com/">Overview</a>
                <a class="signUpSocio" href="javascript:void(0)">Create a profile</a>
               <!-- <a href="#">Jobs & internships</a> -->
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <h2>Companies</h2>
                <a href="https://www.sociocharge.com/employers.php">Overview</a>
               <!-- <a href="#">Pricing</a>-->
                <a href="https://calendly.com/sociocharge/demo" target="_blank">Book a Demo</a>
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <h2>Campuses</h2>
                <a href="https://www.sociocharge.com/for-campuses.php">Overview</a> 
                <a href="https://calendly.com/sociocharge/demo" target="_blank">Book a Demo</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row" style="border-top: 3px solid #e5e5e5;padding-top: 20px;color:#777">
            <div class="col-md-4 col-sm-12 col-xs-12 text-left subFooterTextAlign" >
                <div class="copyright" style="color:#777;" ><a style="color:#777;" href="https://www.sociocharge.com/privacy_policy.php">Privacy policy</a> | <a style="color:#777;" href="https://www.sociocharge.com/terms-conditions.php">T& C</a></div>
            </div>
            <div class="col-md-4 col-sm-12 col-xs-12 text-center subFooterTextAlign" >
                <div class="copyright" style="color:#777;">Copyright @ Sociocharge <?php echo date('Y');?></div>
            </div> 
            <div class="col-md-4 col-sm-12 col-xs-12 text-right subFooterTextAlign" >
                <ul class="list-inline">
                    <li ><a style="color:#000;" href="https://www.facebook.com/sociocharge/" target="_blank"><i class="fab fa-2x fa-facebook"></i></a></li>
                    <li><a style="color:#000;" href="https://twitter.com/sociocharged" target="_blank"><i class="fab fa-2x fa-twitter"></i></a></li>
                    <li><a style="color:#000;" href="https://www.linkedin.com/company/sociocharge/" target="_blank"><i class="fab fa-2x fa-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />


<!-- footer start -->
<div id="gdprbx">
    <div class="cookiebox">
        This website uses cookie or similar technologies, to enhance your browsing experience and provide personalised recommendations. By continuing to use our website, you agree to our 
        <a href="/terms-conditions.php" target="_blank">Privacy Policy</a> and <a href="/terms-conditions.php" target="_blank">Cookie Policy</a>.
    </div>
    <a id="close" href="JavaScript:void(0)" class="closeCookie">Accept</a>
</div>
<style> 
    #gdprbx{display:none;padding:10px;position:fixed;bottom:-100px;z-index:9999;left:0;right:0;background:#fff;box-shadow:0 0 6px #a99e9e1c;text-align:center;animation:slideup 5s 1s 1 ease forwards;-webkit-animation:slideup 5s 1s 1 ease forwards;-moz-animation:slideup 5s 1s 1 ease forwards}
    #gdprbx .closeCookie{background:#33cc00;padding:4px 0 6px;color:#fff;border-radius:20px;font-size:12px;display:block;width:77px;margin:6px auto 0 auto; text-transform:uppercase;}
    .cookiebox{padding:3px 0;font-size:14px;line-height:22px;color:#777575;max-width:1200px;margin:0 auto}
    .cookiebox a{color:#33cc00;font-weight:700}
    @keyframes slideup{100%{transform:translateY(-100px)}}
    @-webkit-keyframes slideup{100%{-webkit-transform:translateY(-100px)}}
    @-moz-keyframes slideup{100%{-moz-transform:translateY(-100px)}}
</style>
<?php if($page1==''){?> 
    <script>
        $(window).load(function() {
                // Animate loader off screen
            $(".loading-screen").fadeOut("slow");
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
                // If the 'hide cookie is not set we show the message
            if (!readCookie('hide')) 
            {
                $('#gdprbx').show();
            }
                // Add the event that closes the popup and sets the cookie that tells us to
                // not show it again until one day has passed.
            $('#close').click(function() 
            {
                $('#gdprbx').hide();
                createCookie('hide', true, 60);
                return false;
            });
        });

            // ---
            // And some generic cookie logic
            // ---
        function createCookie(name,value,days) {
            if (days) {
                var date = new Date();
                date.setTime(date.getTime()+(days*24*60*60*1000));
                var expires = "; expires="+date.toGMTString();
            }
            else var expires = "";
            document.cookie = name+"="+value+expires+"; path=/";
        }

        function readCookie(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for(var i=0;i < ca.length;i++) {
                var c = ca[i];
                while (c.charAt(0)==' ') c = c.substring(1,c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
            }
            return null;
        }
    </script> 
    <script src="<?=$strJsUrl?>bootstrap.min.js" defer></script> 
    <script src="js/TweenMax.min.js"></script> 
    <script src="<?=$strJsUrl?>script.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<?php }?>
<style>body{display:block!important;}</style>
<!-- footer end -->
<script>
    AOS.init();
</script>
<script type="text/javascript">
    var loginModal = false;
    $(document).ready(function() {
            // If the 'hide cookie is not set we show the message
        if (!readCookie('hide')) 
        {
            $('#gdprbx').show();
        }
            // Add the event that closes the popup and sets the cookie that tells us to
            // not show it again until one day has passed.
        $('#close').click(function() 
        {
            $('#gdprbx').hide();
            createCookie('hide', true, 60);
            return false;
        });
    });

        // ---
        // And some generic cookie logic
        // ---
    function createCookie(name,value,days) {
        if (days) {
            var date = new Date();
            date.setTime(date.getTime()+(days*24*60*60*1000));
            var expires = "; expires="+date.toGMTString();
        }
        else var expires = "";
        document.cookie = name+"="+value+expires+"; path=/";
    }

    function readCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for(var i=0;i < ca.length;i++) {
            var c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }
</script> 
<script type="text/javascript">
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

    $("#write").keyup(function(){
        el = $(this); 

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
            //alert(im);
        var formData = new FormData(this);
        $("#formpost").prop('disabled', true); 
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
            success: function (data) {
                    //  alert(data)
                var result = $.parseJSON(data); 
                $("#write").val('');
                $("#formpost").prop('disabled', false);
                    // $(".loading").css("display", "none");
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
                $("#feedmsg").show();
                $("#feedmsg").html("Your post has been posted successfully.");
                    //alert("Your post has been added in the feed successfully.");
                $(".post-form").removeClass("full");
                $(".form-group").removeClass("focused");
                $("body").removeClass("overflow");
                <?php 
                if($_SESSION['img']!='') $uimg = $_SESSION['img'];
                else $uimg = '/upload/default-user.png';
                ?>
                $( ".inner" ).prepend('<div class="post-list m-b-15"><div class="col-lg-12 post-reply"><div class="post__author inline-items m-b-10"><img class="lazyload" data-src="<?=$uimg?>" alt="author"><div class="author-date"> <a class="h6 post__author-name fn" href="#"><?=$_SESSION['name']?></a><div class="post__date"><time class="published" datetime="2004-07-24T18:18">just now</time></div></div></div><div class="row post-text p-b-15"><div class="col-md-12">'+com+'</div><div class="img-col"> <img src="https://www.sociocharge.com/upload/feed/'+result['img']+'" id="autoimg" class="lazyload img-responsive full-img" data-src="" /></div></div></div></div></div>'); 

            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(".signInSocio").click(function(e) {
        if(loginModal){
            $("#log_form").trigger('click');   
        }
            // $("#log_form").trigger('click');
        $("#loginModal").modal('show');
    $("#stuLogin").addClass('hidden');
    });
    $(".signUpSocio").click(function(e) {
        // $("#stuLogin").removeClass('hidden');
        loginModal = true;
        $("#reg_form").trigger('click');
        $("#loginModal").modal('show');

    });
    $(".replyfeed").click(function(e) {
        var id = $(this).attr("title");
        var cmnt = $("#replytext"+id).val();

        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&reply=1',
            type: 'POST',

            success: function (data) {
                    //   alert(data)
                $("#replytext"+id).val('');
                $("#comment-box"+id).html("Your post has been added in the feed successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(".sharepost").click(function(e) {
        var id = $(this).attr("id");

        var cmnt = $("#shareid"+id).val();
        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&share=1',
            type: 'POST',

            success: function (data) {
                    //   alert(data)
                $("#shareid"+id).val('');
                $("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).ready(function(){
        $(".comnt-box").hide();
        $(".comnt-box-link").click(function(){
            $(".comnt-box-link").removeClass("active");
            $(".comnt-box").hide();
            id = $(this).attr('title');
            $("#comment-box"+id).show();
            $(this).addClass("active");
            $(this).parent().parent().next().show();
        });
        $("textarea#write").click(function(){
                //$("#comment-box").show();
            $(".post-form").addClass("full");
            $("body").addClass("overflow");
        });
        $(".form-button-cancel").click(function(){
                //$("#comment-box").show();
            $(".post-form").removeClass("full");
            $(".form-group").removeClass("focused");
            $("body").removeClass("overflow");
        });
    }); 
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
        }, 8000);
    });

    $('.copylink').on("click", function() {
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
    $('.clientSlide').slick({
        dots: false, 
    prevArrow: false,
    nextArrow: false,
        infinite: true,
        speed: 1000,
        autoplay: true,
        slidesToShow: 4,
        slidesToScroll: 3,
        responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 3,
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 2
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        } 
        ]
    });
</script>     
</body>
</html>