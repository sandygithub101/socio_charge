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
        <meta name="keywords" content="Student, talent,  Job, internships, problem solving, Crowdsourcing, Social network" />
        <meta name="description" content="College-career network for GenZ talent." />
        <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
        <meta property="og:title" content="College-career network for GenZ talent.">
        <meta property="og:type" content="article">
        <meta property="og:description" content="College-career network for GenZ talent.">
        <meta property="og:site_name" content="sociocharge.com">
        <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
        <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">
        
        <meta property="fb:app_id" content="167536923942731" />
        <meta name="twitter:card" content="summary" />
        <meta name="twitter:site" content="@sociocharge.com" />
        <meta property="twitter:url" content="https://www.sociocharge.com/" />
        <meta property="twitter:title" content=" College-career network for GenZ talent." />
        <meta property="twitter:description" content=" College-career network for GenZ talent."/>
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
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <!-- <link href="css/icons-home.css" rel="stylesheet"> -->
        <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
        <link href="less/styles.less" rel="stylesheet">
        <link href="css/default.css" rel="stylesheet">
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <!-- <link href="css/home.css" rel="stylesheet"> -->
        <style>
            body{margin:0;padding:0;}
            .bg-white{background-color:#fff;}
            .nunito{font-family: 'Nunito', sans-serif;}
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
            .main_banner div.tag_line h1{font-size:5em;line-height:1em;font-weight:700; margin-top:90px;}
            .main_banner div.tag_line h3{font-size:2.7em; line-height:1.4em;font-style: italic;margin-bottom: 40px;margin-top:10px;}
            .main_banner div.graphic{margin:0 auto; width:470px; order: 2;}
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
            color:#33cc00;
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
            font-weight: bold;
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
            color: #33cc00;
            background-color: #fff;
            }

            .abcRioButton{
                height: 36px;
                width: 218px!important;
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
        <nav class="navbar m-b-0 text-white" style="background-color:#33cc00">
            <div class="container hidden visisble-md visible-lg"><br>
                <div class="navbar-header"> 
                    <a class="navbar-brand text-white  p-0" href="https://www.sociocharge.com"> SOCIOCHARGE </a>
                </div>
                <ul class="nav navbar-nav navbar-right">
                    <!--<li><a class="text-white hidden visisble-md visible-lg" href="impact-lab.php">Impact Lab </a></li>-->
                    <li><a class="text-white hidden visisble-md visible-lg" href="https://www.sociocharge.com/employers.php">For employers</a></li>
                    <li><a class="text-white hidden visisble-md visible-lg">|</a></li>
                    <li><a class="text-white signInSocio" href="javascript:void(0)" id="" ><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
                    <li><a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" >Create a profile</a></li>
                </ul>  
            </div>
            <div class="container container-mob-nav hidden visisble-sm visible-xs ">
                <div class="pull-left navbar-header"> 
                    <a class="navbar-brand text-white    " href="https://www.sociocharge.com"> SOCIOCHARGE </a>
                </div> 
                <ul class="pull-right list-inline m-t-10">
                    <li><a class="text-white signInSocio" href="javascript:void(0)" id="" ><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
                    <li><a class="btn btn-white signUpSocio" href="javascript:void(0)" id="" >Sign Up</a></li>
                </ul>
            </div>
        </nav> 
        <div class="main_banner_main nunito">
            <div class="container main_banner">
                <div class="home_logo wow fadeInDown hidden" data-wow-duration="1s"><img src="img/home_logo.svg"></div>
            </div>
            <div class="container main_banner">
                <div class="graphic hidden visisble-md visible-lg">
                    <div id="geo-globe" class="wow fadeInUp" data-wow-duration="1s">
                        <canvas id="canvas"></canvas>
                    </div>
                </div>
                <div class="tag_line">
                    <div>
                        <h1 class="wow fadeInUp" data-wow-duration="1s">Career network for students & recent graduates.</h1>
                        <h4 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s" style="color:yellow"> Get matched to careers & companies, boost your skills, showcase them on your profile & land great internships and jobs.</h4> 
                    </div>
                </div>            
            </div>
        </div> 
       <section class="m-t-20 "> 
            <div class="container nunito ">
                <div class="row">
                    <div class="col-md-12 p-20">

                         <center> <h4 style="color:grey"> FEATURED IN<br>
                         BestStartup.asia | ProductHunt | PunekarNews</center>
                       <!-- <h3 class="text-center"><b>Right jobs for you | Showcase your skills & build your powerful profile | Chat directly with employers & GenZ community | No work experience required.</b></h3>--> 
                    
                    </div>
                </div>
            </div> 
        </section> 

        
        <section class="m-t-25 bg-white " >  
            <div class="container p-5  ">
                <div class="bg-white div-outer-block">
                    <center><h1 class="fw-bolder"> 
                                    How Socio<span class="text-sociocharge">charge</span> works.</h1> </center> 
                   
                    <div class="row  flex_order"> 
                        <div class="col-md-6 flex_2 flex_center" data-aos-mirror="true" data-aos="fade-up"> 


                            <div class="nunito ml-50" >
                                <h1 class="fw-bolder"> 
                                    Set your NORTH star.</h1>
                                   <p class="h5">Create your profile, set your work preferences & select your career direction aligned to your interests, skills, values & aspirations. 
                                    </p> 
                            </div>
                        </div>
                        <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up"> 
                            <br><center><img src="img/boy.svg"  class="img-responsive poster_img"   alt=""></center>
                        </div>
                    </div> 
                    <div class="row  flex_order"> 
                        <div   data-aos="fade-up" class="flex_1 col-md-6 col-xs-12">
                            <center><img src="img/il_projects_img_2.png" class="img-responsive poster_img" alt=""></center>
                        </div>
                        <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                            <div class="nunito ml-50" >
                                <h1 class="fw-bolder">Learn what it takes to kickstart your career.<br>
                                <small class=""><i></i></small></h1>
                               <p class="h5">Learn through personalised learning resources. Find matching companies & learn more about them. Compete in business competitions, attend career events & engage with the community.</b>
                                </p> 
                            </div>
                        </div> 
                    </div>

                </div> 
            </div>  
            <div class="container p-5  ">
                <div class="bg-white div-outer-block">
                    <div class="row  flex_order"> 
                        <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                            <div class="nunito ml-50" >
                                <h1 class="fw-bolder">Showcase your skills on your profile.
                                    <br>
                                <small class=""><i> </i></small></h1>
                               <p class="h5">Take experts-led skill tests & ensure you have those skills on your profile that your favourite companies look for. Stand out from the crowd.
                               <!-- <span class="fw-bolder">Explore  <a href="challenges.php" style="color:#fff;"><span class="text-sociocharge">Opportunities <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>.--></p> 
                            </div>
                        </div>
                        <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up"> 
                            <center><img  src="img/point7.png?ver=1"  alt=""></center>
                        </div>
                    </div> 

                     <div class="row  flex_order"> 
                        <div   data-aos="fade-up" class="flex_1 col-md-6 col-xs-12">
                            <center><img src="img/brand_solutions_relevant_img.png"  class="img-responsive poster_img" alt=""></center>
                        </div>
                        <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                            <div class="nunito ml-50" >
                                <h1 class="fw-bolder">Find matching jobs & internships.<br>
                                <small class=""><i></i></small></h1>
                               <p class="h5">Get alerts on jobs & internships aligned to your career aspirations. Apply in 2 click and get hired.
                                </p> 
                            </div>
                        </div> 
                    </div>



    
                    <div class="row  flex_order"> 
                        <div class=" col-md-2 ">&nbsp;</div>
                        <div class="  col-md-8 text-center">  
                            <div class="nunito ml-50" >
                                <h1 class="fw-bolder">Navigate your career with Socio<span class="text-sociocharge">charge</span>.
                               <!-- <small class="text-sociocharge"><br>~a human side of your profile</small>--></h1>
                                <h3 class="fw-bolder">"Start from day 1 in your college."</h3>
                                
                                
                                <a href="" type="button" class="btn btn-lg btn-sociocharge"  href="javascript:void(0)" data-toggle="modal" data-target="#loginModal">Create a profile</a><br>

                               <!-- <span class="fw-bolder"><a href="for-talent.php" style="color:#fff;"><span class="text-sociocharge">How it works?  <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>-->
                                
                            </div>
                        </div>
                        <div class=" col-md-2 ">&nbsp;</div>
                    </div>
                </div> 
            </div> 
        </section>
        
        
        
        <section class="  "> 
            <div class="container   nunito ">
                <div class="row">
                    <div class="col-md-12 p-20 ">
                        <h1 class="text-center">Socio<span class="text-sociocharge">charge</span> for organisations.</h1>
                    </div>
                </div>
            </div> 
        </section> 
        
        <section class="m-t-25 bg-white " >  
            <div class="container p-5  ">
                <div class="bg-white div-outer-block">
                    <div class="row "> 
                        <div class="col-md-12 "> 
                            <div class="p-5">
                                <ul class="nav nav-tabs nav-justified">
                                    <li class="active"><a data-toggle="tab" href="#home">Businesses</a></li>
                                    <li><a data-toggle="tab" href="#menu1">Campuses</a></li>
                                    <!--<li><a data-toggle="tab" href="#menu2">NGOs</a></li>-->
                                </ul> 


                                <div class="tab-content">
                                    <div id="home" class="tab-pane fade in active"> 
                                        <!--
                                        <div class="row  flex_order"> 
                                            <div class="col-md-12 p-10">
                                                <h2 class="text-center">"Execute your early talent stratgey <br> efficiently & effectivley with Socio<span class="text-sociocharge">charge</span>."</h2>
                                            </div>
                                        </div>-->

                                        <div class="row  flex_order">   
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Your search for early talent ends here.</h2>
                                                    <p class="h5">Sociocharge helps companies search & find talent from a larger talent pool, assess them on their skills & directly connect. Companies execute their early talent stratgey with Sociocharge and build a strong talent pipeline to hire.
                                                        </p>  
                                                        <p class="h5"> 
                                                        <span class="fw-bolder">Read <a href="employers.php" style="color:#fff;"><span class="text-sociocharge">More <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>.</p>  
                                                </div>
                                            </div> 
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/point7.png?ver=1"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>

                                        <!--

                                        <div class="row  flex_order">  
                                            
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/point5.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                            <div class="col-md-6 flex_2 flex_center" data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Lead community relevant purpose initiatives</h2>
                                                    <p class="h5">Engage community members on existing or new purpose aligned social & sustainability initiatives.</p> 

                                                    <p class="h5"> 
                                                        <span class="fw-bolder">Explore  <a href="for-brands.php" style="color:#fff;"><span class="text-sociocharge">More <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>.</p>   
                                                </div>
                                            </div> 
                                            
                                        </div>


                                        <div class="row  flex_order">  
                                            
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Execute campaigns that touch your customers' hearts</h2>
                                                    <p class="h5">Engage customers on the initiatives at various touch points and ensure their active participation.</p>  

                                                    <p class="h5"> 
                                                        <span class="fw-bolder">Explore  <a href="for-brands.php" style="color:#fff;"><span class="text-sociocharge">More <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>.</p>  
                                                </div>
                                            </div> 

                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/pdce_img.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                            

                                        </div>

                                        -->

                                        <div class="row   ">  
                                            <div class="  col-md-12 text-center">  
                                                <div class="nunito ml-50" >
                                                    <h1 class="fw-bolder">Build your talent pipeline & hire.</h1>
                                                    <a href="for-brands.php"> <h3 class="fw-bolder text-sociocharge">Read more...</h3></a>
                                                    
                                                    <a href="https://www.sociocharge.com/members/" type="button" class="btn btn-lg btn-block btn-sociocharge" >Join as an Organisation</a> 
                                                </div>
                                            </div> 
                                        </div>
                                    </div>



                                    <div id="menu1" class="tab-pane fade">
                                        
                                        <!--
                                        <div class="row  flex_order"> 
                                            <div class="col-md-12 p-10">
                                                <h2 class="text-center">"Your campus can become a <span class="text-sociocharge">hub </span> for <br>innovation
                                                & entrepreneurship with Socio<span class="text-sociocharge">charge</span>."</h2>
                                            </div>
                                        </div>
                                         -->
                  
                                         <div class="row  flex_order">  
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Best way to build a college to career network for your students. 
                                                    <br><small><i></i></small></h2>
                                                    <p class="h5">Sociocharge helps campuses & students connect with companies. Students get more job opportunities matching to their skills & preferences. Campuses amplify their visibililty before diverse set of companies.</p>   
                                                     </p>  
                                                        <p class="h5"> 
                                                        <span class="fw-bolder">Read <a href="for-campuses.php" style="color:#fff;"><span class="text-sociocharge">More <i class="glyphicon glyphicon-triangle-right"></i></span></span></a>.</p>  
                                                </div>
                                            </div>  
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/impact_lab_img_1.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>

                                        <!--
                                        <div class="row  flex_order">  
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Let leaders help filter students' startup ideas
                                                    <br><small><i>to find right problems to be solved</i></small></h2>
                                                    <p class="h5">An opportunity wherein industry veterans & founders interact with students on students proposed startup ideas.</p>   
                                                </div>
                                            </div>  
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/impact_lab_img_1.svg"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>

                                        <div class="row  flex_order">  
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/brand_solutions_incubation_img.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Make ecosystem-led business incubation accessible<br><small><i>to build startups from campuses</i></small></h2>
                                                    <p class="h5">Allow student startups to gain from ecosystem-led
                                                    <span class="fw-bolder">business incubation</span> to reach to next stage.</p>   
                                                </div>
                                            </div> 
                                            
                                        </div>

                                        <div class="row  flex_order">   
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Lead co-branded Purpose360 <br><small><i>to shape future leaders in the region</i></small></h2>
                                                    <p class="h5">A unique experience driven program to help aspiring
                                                    founders build solid foundation to lead ahead.</p>   
                                                </div>
                                            </div> 
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/impact_lab_img_1.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>
                                    -->

                                        <div class="row   "> 
                                            
                                            <div class="  col-md-12 text-center">  
                                                <div class="nunito ml-50" >
                                                    <a href="for-campuses.php"><h3 class="fw-bolder text-sociocharge">Read more...</h3></a>
                                                    <h1 class="fw-bolder">Let your campus be a 
                                                    <span class="text-sociocharge">hub</span></h1> 
                                                    <h3>for talent & opportunities</h3>
                                                    <a href="https://www.sociocharge.com/members/" type="button" class="btn btn-lg btn-sociocharge  btn-block " >Join as an Organisation</a> 
                                                </div>
                                            </div>
                                            
                                        </div>


                                    </div>

                                    <!--
                                    <div id="menu2" class="tab-pane fade">
                                        <div class="row  flex_order"> 
                                            <div class="col-md-12 p-10">
                                                <h2 class="text-center"> "Generate more resources & build a community <br>for
                                                your NGO with Socio<span class="text-sociocharge">charge</span>."</h2>
                                            </div>
                                        </div>
                                        <div class="row  flex_order">  
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Lead initiatives on
                                                    your cause <br><small><i>to build a passionate community</i></small></h2>
                                                    <p class="h5">An opportunity wherein businesses and other organisations
                                                    join to meet shared goals for a larger impact.</p>   
                                                </div>
                                            </div> 
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/point5.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>
                                        <div class="row  flex_order">  
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/pdce_img.png"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                            <div   data-aos="fade-up" class="col-md-6 flex_2 flex_center"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Participate in brands-led campaigns <br><small><i>to generate resources for your work</i></small></h2>
                                                    <p class="h5">An opportunity to collect fund for a shared cause via active customer participation.</p>   
                                                </div>
                                            </div> 
                                            
                                        </div>
                                        <div class="row  flex_order">   
                                            <div class="col-md-6 flex_2 flex_center"  data-aos="fade-up"> 
                                                <div class="nunito ml-50" >
                                                    <h2 class="fw-bolder">Leverage crowd
                                                        intelligence in solving
                                                    your business problems</h2>
                                                    <p class="h5">Submit specific business problems to find solutions from
                                                        community of <span class="fw-bolder">youth,
                                                        innovators, startups & entrepreneurs</span>.</p> 
                                                        <p>Build an innovation-cum-talent pipeline.</p>
                                                </div>
                                            </div> 
                                            <div class="flex_1 col-md-6 col-xs-12"  data-aos="fade-up">
                                                <center><img src="img/point7.png?ver=1"  class="img-responsive poster_img"   alt=""></center>
                                            </div>
                                        </div>
                                        <div class="row   ">  
                                            <div class="  col-md-12 text-center">  
                                                <div class="nunito ml-50" >
                                                    <a href="for-ngos.php"> <h3 class="fw-bolder text-sociocharge">Read more...</h3></a> 
                                                    <a href="https://www.sociocharge.com/members/" type="button" class="btn btn-lg btn-sociocharge  btn-block " >Join as an Organisation</a> 
                                                </div>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                -->
                                </div> 
                            </div> 
                        </div> 
                    </div>  
                </div> 
            </div> 
        </section>
        
        
        
        <section class="section join-us">
            <div class="container-fluid sec">
                <img src="img/join-us-img.png" class="img-responsive" alt=""> 
            </div>
            <div class="bg-white p-50">
                <div class="heading_footer text-center h1 fw-bolder" s>Join the network</div>
                <div class="sub_heading text-center line h3"></div>       
            </div>
        </section> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <footer style="background-color:#33cc00">
            <div class="container text-center nunito">
                <div class="row"> 
                    <div class="col-md-3 m-b-10">
                        <ul class="list-inline">
                            <li class="text-white"><a class="text-white" href="https://www.facebook.com/sociocharge/" target="_blank"><i class="fab fa-2x fa-facebook"></i></a></li>
                            <li><a class="text-white" href="https://twitter.com/sociocharged" target="_blank"><i class="fab fa-2x fa-twitter"></i></a></li>
                        <li><a class="text-white" href="https://www.linkedin.com/company/sociocharge/" target="_blank"><i class="fab fa-2x fa-linkedin"></i></i></a></li>
                    </ul>
                </div>
                <div class="col-md-6 m-b-10">
                    <p class="text-white"><a class="text-white" href="https://www.sociocharge.com/about-us.php">About</a> | <a class="text-white" href="https://www.sociocharge.com/leadership.php">Leadership</a> | <a class="text-white" href="https://www.sociocharge.com/terms-conditions.php">Terms & Conditions</a> | <a class="text-white" href="https://www.sociocharge.com/privacy_policy.php">Privacy policy</a> <!--| <a class="text-white" href="https://www.sociocharge.com/faq.php">FAQs</a>--></p><p class="text-white">Reach us at: connect[At]sociocharge[Dot]com</p>
                </div>  
                <div class="col-md-3 m-b-10">
                    <p class="text-white">Copyrights © sociocharge <?php echo date('Y'); ?></p>
                </div>
            </div>
        </div>
    </footer>
    <?php /*include("footer.php")*/?>
    <?php //include("footer_home.php")?>
    
    
    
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
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <!-- <script src="<?=$strJsUrl?>jquery.min.js"></script> -->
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
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <!-- <script src="https://www.sociocharge.com/js_ini/less.min.js" defer></script> -->
        <script src="<?=$strJsUrl?>bootstrap.min.js" defer></script>
        <!-- <link rel="stylesheet" href="https://www.delac.io/wow/css/libs/animate.css"> -->
        <!-- <script src="https://www.delac.io/wow/dist/wow.min.js"></script> -->
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <!-- <script>
            new WOW().init();
        </script> -->
        <script src="js/TweenMax.min.js"></script>
        <!-- <script src="js/TweenMax_custom.js"></script> -->
        <!--<script src="<?/*=$strJsUrl*/?>owl.carousel.js"></script>-->
        <script src="<?=$strJsUrl?>script.js" defer></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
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
    <!-- <script type="text/javascript" src="js/lazysizes.min.js"></script> -->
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
            //alert(im);
            var formData = new FormData(this);
            $("#formpost").prop('disabled', true);
            //  $(".loading").css("display", "block");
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
                    /* setTimeout(var loadFile = function(event) {
                        var output = document.getElementById('autoimg');
                        alert(event.target.files[0]);
                        output.src = URL.createObjectURL(event.target.files[0]);
                    }, 2000);	*/ 
                    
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
            
        });
        $(".signUpSocio").click(function(e) {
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
            }, 8000);
        });
        
        $('.copylink').on("click", function() {
            id = $(this).attr("title");
            //	alert(id+" test");
            copyToClipboard(document.getElementById("myInput"+id));
        });
        
        function copyToClipboard(element) {
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val($(element).val()).select();
            document.execCommand("copy");
            $temp.remove();
        }
        
    </script>
    
    <script>
        //   if('serviceWorker' in navigator) {
        //       navigator.serviceWorker.register('service-worker.js')
        //       .then(res=>{
        //         console.info('SW Resisterd');
        //       })
        //       .catch(err=>{
        //         console.error('Error in registring SW', err);
        //       })
        //   } else
        //   console.log('SW Not supported');
    </script>
    
</body>
</html>