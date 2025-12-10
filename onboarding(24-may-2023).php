<?php
    require_once($strSiteAbsPath."conf.php");
    require_once $strSiteAbsPath."classes/main/ui_productstest.php";
    require_once $strSiteAbsPath."classes/main/users.php";
    require_once $strSiteAbsPath."classes/main/ui_users.php";
    require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
    require_once $strSiteAbsPath."classes/common/functions.php";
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
    if($_SESSION['uid']!='')
    {
        $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
        $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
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
    }
    elseif($uname->utype=='cause')
    {
        $bid = $objFunctions->getCause($userdetail->uvid);
        $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid;
    }
    else
    {
        $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
    }
    
    $p=8;
    $cmdusr1 = $objUsers->peopleSuggestions($p);
    // var_dump($user_img);
    // var_dump($_POST);
    $profile_status = $userdetail->is_profile_complete;
    //echo  $profile_status;
    if($userdetail->is_profile_complete == 100){
        header("location: welcome.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#2aa301">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
        <style>
            div.overlay{
            opacity:0.9;
            background:#000;
            width:100%;
            height:100%;
            position:fixed;
            top:0px;left:0;
            }
            .fieldset_profile_professions, .fieldset_what_you_stand_for, .fieldset_sdg_choose, .section_profile_professions,
            .section_sdg_choose, .container_what_you_stand_for , .container_sdg_choose ,.container_profile_professions{
            display:none !important;
            }
            .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:999;}
            .loading-logo{width:250px;}
            .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
            .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
            @keyframes bluebar{50%{left:96px;}}     
        </style>
        <meta name="keywords" content="Impact Lab, social Impact, Global Impact Network, SDGs, Sustainable Development Goals" />
        <meta name="description" content="Sociocharge is a Global Impact Network: connecting people & organisations on shared purpose to accelerate the positive chnage" />
        <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
        <meta property="og:title" content="Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)">
        <meta property="og:type" content="article">
        <meta property="og:description" content="Sociocharge is a global impact network : helping market & social forces align for greater positive change">
        <meta property="og:site_name" content="sociocharge.com">
        <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
        <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">      
        <meta property="fb:app_id" content="167536923942731" />
        <meta name="twitter:card" content="summary" />
        <meta name="twitter:site" content="@sociocharge.com" />
        <meta property="twitter:url" content="https://www.sociocharge.com/" />
        <meta property="twitter:title" content=" Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)" />
        <meta property="twitter:description" content=" Sociocharge is a global impact network : helping market & social forces align for greater positive change"/>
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
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
        <!--TZi Bootstrap Optional theme -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" 
        integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
        <link href='lib/jquery.mentiony.css' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/css/jquery.atwho.min.css">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
        rel="stylesheet">
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            
            gtag('config', 'UA-76506125-1');
        </script>
        <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    </head>
    <body>
        
        <style>
            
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
            font-size: 20px!important;
            width: 25px!important;
            }
            .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #33cc00!important;
            border: 1px solid #33cc00!important;
            border-radius: 5px!important;
            height: 32px!important;
            color: #fff!important;
            padding: 4px!important;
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
            #nom_equipe_rel_tags{
            margin-top: 10px;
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
            #nom_equipe_rel_tags > span{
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
            em{
            color: #fff !important;
            float: inherit !important;
            font-size: 12px !important;
            padding-left: 7px!important;
            opacity: 1!important;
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
            
            span img{
            height: 7rem;
            border-radius: 65%;
            margin-left: 27px;
            margin: 10px;
            }
            #textShareInput:hover::placeholder{
            color:grey;
            /*font-weight:bold;
            font-size: 15px;*/
            background-color: #7777;
            }
            
            /*.saveProblem{
            text-align: right;
            }*/
            
            .textShareInput_outer{
            display: inline-block;
            width: 80%;
            height: 4rem;
            overflow: hidden;
            border-radius: 30px;
            margin: -16px;
            margin-left: 3%; 
            } 
            input:focus{
            outline: none;
            }
            .create-post-panel-body #textShareInput {
            
            text: bold;
            border-radius: 30px;
            text-align: center;
            
            /* outline: none;*/
            /*box-sizing: border-box;*/
            border: 2px solid #7777;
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
            color: grey;
            padding: 4px;
            font-size: 16px;
            border:2px solid;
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
            .glyphicon {
            font-size: 20px;
            }
            .glyphicon.glyphicon-globe {
            font-size: 20px;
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

            .btn-sociocharge{
            background-color:#33cc00;
            color: white; 
            font-weight: bold;
            border-radius: 7px;
            width: auto; 
            }
            .removeTag, .insertTag{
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
        </style>
        <style type="text/css"> 
            .brand-img{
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
            margin: 0 10px;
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
            font-weight: bold;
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
            @media (min-width: 768px){
            .container{
            width:700px; 
            } 
            }
            @media (max-width: 768px){
            body{padding-bottom:75px;} 
            .fieldset_outer{width:100% !important;} 
            #main-header.side-menu { 
            left:5px !important; 
            }
            
            }
            
            span img{
            height: 4rem;
            border-radius: 65%;
            margin-left: 27px;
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
            padding: 20px!important;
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
            .classUl{
            list-style-type: none;
            margin: 0;
            padding: 0;
            }
            
            .classLi{
            position:relative;
            display: inline-block;
            width: 75px;
            margin: 4px;
            }
            
            li.disabled > .disabled-layer{
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            opacity:0.9;
            background-color:#ccc;
            z-index:1;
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
            
            .caption {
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
            color: #33cc00;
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
            .mentiony-container, .mentiony-content{
            width: 100%!important; 
            border: none!important;
            }
            
            #inputor{
            width: 100% !important;
            }
            
            #relevant_tags{
            width: 100% !important;
            border: none; 
            }#relevant_tags_edit{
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
            height: 525px;
            overflow: hidden;
            position:relative;
            width:700px;
            margin: 0px auto;
            background:#fff;
            padding:10px;
            z-index:11;
            }
            .fieldset_outer_scroll{
            position:relative;
            height: 370px;
            overflow-y: auto;
            overflow-x: hidden; 
            }
            fieldset {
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
            top: 25%;
            left: 50%;
            transform: translate(-50%,-25%); 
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
            .action-button-submit {
            width: auto;
            background: #e5e5e5;
            font-weight: bold;
            color: #000;
            border: 0 none; 
            cursor: pointer;
            padding: 15px; 
            border-radius:0px !important;
            white-space: break-spaces !important;
            } 

            .action-button-submit-second {
            width: auto;
            background: #33cc00;
            font-weight: bold;
            color: #fff;
            border: 0 none; 
            cursor: pointer;
            padding: 15px; 
            border-radius:0px !important;
            white-space: break-spaces !important;
            } 
            
            .action-button-upload {
            width: 100px;
            background: #33cc00;
            font-weight: bold;
            color: white;
            border: 0 none;
            border-radius: 25px;
            cursor: pointer;
            padding: 10px 5px; 
            } 
            .action-button-upload:hover,   .action-button-upload:focus {
            box-shadow: 0 0 0 2px white, 0 0 0 3px #33cc00;
            }
            
            .action-button,.action-button-previous,   .action-button-next  {
            width: 100px;
            background: transparent;
            font-weight: bold;
            color: #ccc;
            border: 0 none;
            border-radius: 25px;
            cursor: pointer;
            padding: 5px; 
            font-size:18px;
            }  
            
            
            .action-button-skip {
            background: transparent;
            color: #777;
            text-align:center;
            font-size:10px;
            width:100%;
            text-align:center;
            border:0px;
            cursor:pointer;
            }
            
            .swal-button {
  background-color: #33cc00!important;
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
            
        </style>
        <style>
            #main-header > nav >  ul, #main-header > nav >  li {
            list-style: none;
            margin: 0;
            padding: 0;
            }
            
            #main-header.side-menu {
            position: fixed; 
            top: 0;
            bottom:0;
            left: 20%;
            width: 22px;
            height: 100%;
            display: table;
            z-index:10;
            }
            
            #main-header.side-menu nav {
            z-index:10;
            display: table-cell;
            vertical-align: middle;
            }
            
            #main-header.side-menu li {
            padding: 10px 0;
            font-size: 16px;
            line-height: 20px;
            }
            
            #main-header.side-menu a {
            display: block;
            position: relative;
            color: #33cc00;
            text-decoration: none;
            white-space: nowrap;
            text-align: right;
            }
            
            #main-header.side-menu a:after {
            content: "";
            display: block;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background:#ccc;
            border: 2px solid #ccc;
            -webkit-transition: 0.2s;
            transition: 0.2s;
            }
            
            #main-header.side-menu span {
            display: block;
            position: absolute;
            right: 32px;
            -webkit-transition: 0.2s;
            transition: 0.2s;
            visibility: hidden;
            opacity: 0;
            -webkit-transform: translate3d(30px, 0, 0);
            -ms-transform: translate3d(30px, 0, 0);
            -o-transform: translate3d(30px, 0, 0);
            transform: translate3d(30px, 0, 0);
            }
            
            #main-header.side-menu .active a:after {
            background: #33CC00;
            border: 2px solid #33CC00;
            }
            
            #main-header.side-menu .active_now a:after {{
            background:#ccc;
            border: 2px solid #ccc;
            }
            
            #main-header.side-menu .active_now span  {
            visibility: visible;
            opacity: 1;
            -webkit-transform: translate3d(0, 0, 0);
            -ms-transform: translate3d(0, 0, 0);
            -o-transform: translate3d(0, 0, 0);
            transform: translate3d(0, 0, 0);
            }
            
            section {
            height: auto;
            color: #FFF;
            text-align: center; 
            } 
            #container1,#container2,#container3,#container4,#container5{
            
            margin:10px;
            padding:10px;
            background:#fff;
            box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
            display:none;
            }
            
            section:after {
            content: "";
            display: inline-block;
            vertical-align: middle;
            zoom: 1;
            width: 0;
            height: auto;
            }
            
            section .inner {
            display: inline-block;
            vertical-align: middle;
            zoom: 1;
            *display: inline;
            max-width: 540px;
            margin: auto; 
            }
            
            
        </style>
        <?php 
            if( $profile_status == 25){ // Display only What You Stand For
            ?> 
            <style> 
                .container_what_you_stand_for, section#home, .fieldset_what_you_stand_for{
                display:block !important;
                }
            </style>
            <?php 
            }
            else if( $profile_status == 50){ // Display only What You Stand For
            ?> 
            <style>
                .container_sdg_choose, section.section_sdg_choose, .fieldset_sdg_choose{
                display:block !important;
                }
            </style>
            <?php
                } else if( $profile_status == 75){ // Display only What You Stand For
            ?>
            <style> 
                
                .container_profile_professions, section.section_profile_professions, .fieldset_profile_professions{
                display:block !important;
                }
            </style>
            <?php 
            }
        ?>
        <div id="main-header"  class="side-menu hidden">
            <nav>
                <ul>
                    <li class="active status1"><a href="#home"><span>Welcome</span></a></li>
                    <li class="status2"><a href="#home"><span>Your pic</span></a></li>
                    <li  class="status3"><a href="#section-1"><span>Your Purpose</span></a></li>
                    <li class="status4"><a href="#section-2"><span>Your Preferred SDGs</span></a></li>
                    <li class="status5"><a href="#section-3"><span>Start</span></a></li>
                </ul>
            </nav>
        </div>
        <div class="container hidden">
            <div class="row">
                <div class="col-md-12">
                    <center><div class="hidden" style="background-color:#33cc00;margin:0px auto;padding:10px;margin:5px;display:inline-block;">
                        <img src="https://www.sociocharge.com/img/home_logo.svg">
                    </div></center>
                </div>
            </div>
        </div>
        <section class="fieldset_outer m-t-20">
            <div class="container">
                <div class="row m-r-0 m-l-0">
                    <div class="col-md-12">
                        <h2  class="m-t-5 m-l-30" style="font-weight: bolder;text-align:left;"><strong>Hello, <?php $firstname = explode(' ',$userdetail->cust_name);  echo $firstname[0];?>!</strong></h2>
                    </div>
                </div>
            </div>
            <div class="fieldset_outer_scroll"> 
                <div class="transbox1"> 
                    <div class="container container_what_you_stand_for" id="container1">
                        <div class="row m-l-0 m-r-0">
                            <div class="col-md-12">  
                                <section class="section_fieldset_outer"  id="home">
                                    <fieldset class="transbox1 fieldset_what_you_stand_for" id="fieldset1" data-counter="1" data-prev-display-val= "false" data-next-display-val= "true" data-submit-display-val= "false">
                                        <div class="container-fluid">
                                            <div class="row m-l-0 m-r-0">
                                                <div class="col-md-12 mx-auto">
                                                    <form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURLProfile(this)" id="participant_logo" style="display:none;"></form>
                                                    <div class="m-b-10"> 
                                                        <h5 class="hidden visible-md visisble-lg" style="text-align:center;">Help us with a few details about you so that we together can <span style="color:#33cc00;">CHARGE UP</span> our communities for the <b>common good</b>.</h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row m-l-0 m-r-0">
                                                <div class="col-md-12 m-t-5 m-b-5 formInline"><h4 style="color: #373737;text-align:left;">Help us personalise your experience at <b>Socio<span style="color:#33cc00;">charge.</span></b></h4> 
                                                    <h4><b>Please let us know what you stand for.</b></h4>
                                                    <hr class="m-t-20 m-b-20" >
                                                </div>
                                                <div class="hidden col-md-12 m-t-5 m-b-5 formInline">
                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">First Name</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i style="font-size: 9px;" class="glyphicon glyphicon-user"></i></span>
                                                                <input type="hidden" name="first_name" id="first_name"  value="<?php echo $userdetail->cust_name;?>" class="frontFormInputs form-control" placeholder="Enter your name">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                    <div class="form-group">
                                                        <label class="col-sm-3 control-label">You Stand for</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <span class="input-group-addon">#</span>
                                                                <input type="text" name="tags" id="inputor" rows="7" cols="100" value="" class="frontFormInputs form-control" placeholder="What you stand for?">
                                                            </div>
                                                            
                                                            <div class="mt-2" id="nom_equipe"></div> 
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                    <?php 
                                                        foreach($standForArray as $standTags){
                                                        ?>
                                                        <div class="tagSuggest">
                                                            <button class="btn btn-sm btn-secondary addToTag p-0" data-tag-value="<?php echo $standTags; ?>"><span class="p-l-10"> #<?php echo $standTags; ?></span> <span class="insertTag"><i class="fa fa-plus"></i></span><span  class="removeTag hidden"><i class="fa fa-times"></i></span></button>
                                                        </div>
                                                        <?php 
                                                        }
                                                    ?> 
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="container container_profile_professions" id="container2">
                        <div class="row m-r-0 m-l-0">
                            <div class="col-md-12"> 
                                <section class="section_fieldset_outer section_profile_professions m-l-15"  id="section-1">
                                    <fieldset class="transbox1 fieldset_profile_professions" id="fieldset2" data-counter="2" data-prev-display-val= "false" data-next-display-val= "true" data-submit-display-val= "false">
                                        <div class="row m-l-0 m-r-0"> 
                                            <!-- <div class="col-md-12">
                                                <h5 class="m-t-15 text-left">Let's Help others recognise you better, please upload your profile pic and tell us more about you.<br>
                                                <small>(Max 500X500px, not more than 1 MB)</small></h5>
                                                <hr class="m-t-20 m-b-20" style="border:1px solid #fdfdfd;">
                                            </div> -->
                                            <div class="col-md-12 m-t-5 m-b-5 formInline"><h4 style="color: #373737;text-align:left;">Help us personalise your experience at <b>Socio<span style="color:#33cc00;">charge.</span></b></h4> 
                                                <h4><b>Please let us know what you do.</b></h4>
                                                <hr class="m-t-20 m-b-20" >
                                            </div>
                                            <div class="col-md-3 m-t-10" >
                                                <div class="" style=" margin:0px auto; height:100%;position: relative;">
                                                    <div class="">
                                                        <center>
                                                            <div class="profile-pic" style="overflow:inherit!important;width: 100px!important;height: 100px!important;" >
                                                                <img src="<?php echo $user_img;?>" id="participant_logo_image" alt="">
                                                                <input type="hidden" name="prevFile" id="prevFile" value="<?php echo $userdetail->image;?>">
                                                                <div style="background-color: #33cc00; border-radius: 35px; position: absolute;width: 35px;height: 35px;text-align: center;padding: 7px;top: 0;right: 0;" class="edit hidden"><a href="#" type="button"  id="participant_logo_pencil"><i style="color:#fff;" class="fa fa-edit fa-lg"></i></a> </div>
                                                            </div>
                                                        <!-- Please let us know what you do.     --></center>
                                                    </div>
                                                </div>
                                                
                                                <div class="name" style=" text-align: left;position:relative;"> 
                                                    <div class="transbox1 m-t-10">
                                                        <center><a href="#" type="button" class="btn btn-md action-button-upload" id="participant_logo_btn" style="width:100%;padding:5px;"><i style="color:#fff;" class="fa fa-edit fa-lg"></i> Upload Image</a> </center>
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="col-md-9  m-t-20"   >
                                                <div class="p-l-5 " >
                                                    <div class="form-group">
                                                        <label class="control-label">Your Profession</label>
                                                        <div class="">
                                                            <input type="text" name="your_profession" value="<?php echo $userdetail->profession;?>" id="your_profession" class="form-control" placeholder="Your Profession"> 
                                                        </div>
                                                    </div>
                                                    <div class="form-group hidden m-t-10">
                                                        <label class=" control-label">More About You <Small>(optional)</small></label>
                                                        <div class="">
                                                            <textarea name="about_you" id="about_you" class="form-control" row='5' col='3' placeholder="About you"><?php echo $userdetail->about;?>
                                                            </textarea> 
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> 
                                        </div> 
                                    </fieldset>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="container hidden" id="container3"> <!-- not REQUIRED-->
                        <div class="row">
                            <div class="col-md-12">
                                <section class="section_fieldset_outer"  id="section-2">
                                    <fieldset class="transbox1" id="fieldset3 fieldset_extra" data-counter="3"  data-prev-display-val= "true" data-next-display-val= "true" data-submit-display-val= "false">
                                        <div class="row m-l-0 m-r-0">
                                            <div class="col-md-12 m-t-5 m-b-5 formInline"><h4 style="text-align:center;">Please let us know what you stand for and what you do?</h4>
                                                <hr class="m-t-20 m-b-20" style="border:1px solid #fdfdfd;">
                                            </div>
                                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                <div class="form-group">
                                                    <label class="col-sm-3 control-label">You Stand for</label>
                                                    <div class="col-sm-9">
                                                        <!-- <input type="text" name="" id="inputor" rows="7" cols="100" class="frontFormInputs form-control mt-5" placeholder="Add yours..."> -->
                                                        <div class="mt-2" id="nom_equipe"></div> 
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="col-md-12 m-t-5 m-b-5 hidden formInline">
                                                <div class="form-group">
                                                    <label class="col-sm-3 control-label">Your Profession</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="your_profession" value="<?php echo $userdetail->profession;?>" id="your_profession" class="form-control" placeholder="Your Profession"> 
                                                    </div>
                                                </div>
                                            </div> 
                                            
                                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                                
                                            </div>  
                                        </div>  
                                    </fieldset>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="container container_sdg_choose" id="container4">
                        <div class="row m-l-0 m-r-0">
                            <div class="col-md-12">
                                <section class="section_fieldset_outer section_sdg_choose m-l-30"  id="section-3">
                                    <fieldset class="transbox1 fieldset_sdg_choose" id="fieldset4" data-counter="4"  data-prev-display-val= "true" data-next-display-val= "false" data-submit-display-val= "true" >
                                        <div class="row m-r-0 m-t-10">
                                            <div class="col-md-12 m-t-5 m-b-5 formInline"><h4 style="color: #373737;text-align:left;">Help us personalise your experience at <b>Socio<span style="color:#33cc00;">charge.</span></b></h4> 
                                                <h4><b>Please pic upto 3 key SDGs you support.</b></h4> 
                                            </div>
                                            <div class="col-md-12">  
                                                <ul class="classUl"><?php echo $objFunctions->checkBoxSDGs();?></ul> 
                                                <!-- <div class="form-group">
                                                    <label class="fw-bold">Pick 3 Key SDGs you support</label><br>
                                                    <select  style="width:100%;" class="form-control sdg" display_info="SDGs" name="key_sdg[]" required multiple="multiple"><?php #$objDropdown->listAllSdg('Select SDGs');?>
                                                    </select>
                                                </div>  -->
                                            </div> 
                                        </div> 
                                    </fieldset>
                                </section>
                            </div>
                        </div>
                    </div>
                    <div class="container hidden" id="container5">
                        <div class="row m-r-0 m-l-0 ">
                            <div class="col-md-12">
                                <section class="section_fieldset_outer"  id="section-4">
                                    <fieldset class="transbox1" id="fieldset5" data-counter="5" >
                                        <div class="row m-r-0">
                                            <div class="col-md-12 m-t-20 m-b-20">
                                                <h2 class="text-center"><strong>Great!</strong></h2><br>
                                                <h4  class="text-center"><strong>You are all set to <span style="color:#33cc00">charge up</span> the community</strong></h4>
                                            </div> 
                                        </div> 
                                    </fieldset> 
                                </section> 
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            <section style="z-index:11;position:relative">
                <div class="container" >
                    <div class="row m-t-10 m-r-0 m-l-0"> 
                        <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center">
                            <div class="btn-group">
                                <button type="button" name="previous"    class="previous hidden action-button-previous"  id="prev_profile_card" ><i class='fa fa-2x fa-angle-left'></i>  </button>
                                <button type="button" name="next"   class="next hidden action-button-next " id="next_profile_card"  >  <i class='fa fa-2x fa-angle-right'></i></button>
                                <!-- <button type="button" name="submit" style="width:auto !important;" class="btn submit  action-button-submit " id="submit_profile_card"  disabled=true>Submit and start <span style="color:#33cc00;"><b>charging up</b></span> the communities</button>  -->
                                <button type="button" name="submit" style="width: 150px !important;border-radius: 8px !important;padding: 8px !important;" class="btn submit  action-button-submit btn-sociocharge " id="submit_profile_card"  disabled=true>Submit</button> 
                            </div> 
                            
                        </div>
                    </div>
                </div> 
            </section> 
            <section style="z-index:11;position:relative">
                <div class="container">
                    <div class="row m-l-0 m-r-0">
                        <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center">
                        <button class="col-md-12 col-xs-12 action-button-skip "  style="width:100% !important; text-align:center;"   id="skip_profile_card" >  Skip For Now</button>
                    </div> 
                    </div> 
                </div>  
        </section>
    </section>
    
    <div class="container hidden">
        <div class="row">
            <div class="col-md-12">
                <div class="m-t-20 m-b-20">
                    <ul id="progressbar">
                        <li class="status1 active_now"><div class="transbox1">Your pic</div></li>
                        <li class="status2"><div class="transbox1">Your Purpose</div></li>
                        <li class="status3"><div class="transbox1">Your Preferred SDGs</div></li>
                        <li class="status4"><div class="transbox1">Start</div></li>
                    </ul>
                </div>  
            </div>
            </div>
        </div>
        
        <?php include("footer_home.php")?>
        <script type="text/javascript" src="js/lazysizes.min.js" defer></script>
        <script type="text/javascript" src="js_ini/theia-sticky-sidebar.js" defer></script>
        
        <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
        <script src='lib/jquery.mentiony.js' type='text/javascript'></script> 
        <script type="text/javascript" src="lib/jquery.caret.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/js/jquery.atwho.min.js"></script>
    <!-- for tags and hashtags start -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script type="text/javascript">
        var your_profession='';
        var about_you='';
        var tags='';
        var first_name='';
        var key_sdg='';
        var prevFile='';
        var profile_completeness = <?php echo $profile_status; ?>;
        $(document).ready(function() {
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
                console.log(optimage)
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
        $(document).on("click", 'div[name=mention1], div[name=mention2], div[name=mention3], div[name=mention4], div[name=mention5]', function(){
            // $('div[name=mention1], div[name=mention2], div[name=mention3]').trigger("click");
            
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
    
    <script type="text/javascript">
        var current_fs, next_fs, previous_fs; //fieldsets
        var left, opacity, scale; //fieldset properties which we will animate
        var animating; //flag to prevent quick multi-click glitches
        var prev_display = false;
        var next_display = false;
        var submit_display = false;
        var counter_display = 0;
        $(document).ready(function(){
            $("section.section_fieldset_outer fieldset").each(function(e) {
                if (e != 0){
                    // $(this).hide();
                }
            });
            
            $("#next_profile_card").click(function(){
                counter_display = $("section.section_fieldset_outer fieldset:visible").data("counter");
                //alert(counter_display);
                if ($("#fieldset"+(counter_display+1)+"").length != 0){
                    $(" #fieldset"+(counter_display+1)+"").fadeIn(500);
                    $(" #fieldset"+counter_display+"").fadeOut(500);
                    $(" #container"+(counter_display+1)+"").fadeIn(500);
                    $(" #container"+(counter_display)+"").fadeOut(500);
                }
                else {
                    //alert(counter_display);
                    $("section.section_fieldset_outer fieldset:visible").fadeOut(500);
                    $("section.section_fieldset_outer fieldset:first").fadeIn(500);
                }
                
                
                //alert(prev_display, next_display, submit_display);
                //alert(counter_display);#main-header.side-menu .active_now a:after {
                $("#progressbar li.status"+counter_display).removeClass('active_now').addClass("active");
                $("#progressbar li.status"+counter_display).next().addClass("active_now");
                
                $("#main-header li.status"+counter_display).addClass("active_already");
                $("#main-header li.status"+counter_display).next().addClass("active");
                
                if(counter_display ==1){
                    $("#prev_profile_card").removeClass('hidden');
                    $("#submit_profile_card").addClass('hidden');  
                }
                else  if(counter_display ==2 || counter_display ==3){
                    $("#prev_profile_card").removeClass('hidden'); 
                    $("#submit_profile_card").addClass('hidden'); 
                    $("#next_profile_card").removeClass('hidden'); 
                }
                else  if(counter_display ==4){
                    $("#prev_profile_card").addClass('hidden'); 
                    $("#submit_profile_card").removeClass('hidden'); 
                    $("#next_profile_card").addClass('hidden'); 
                }
                
                return false;
            });
            
            $("#prev_profile_card").click(function(){
                counter_display = $("section.section_fieldset_outer fieldset:visible").data("counter");
                if ($("#fieldset"+(counter_display+1)+"").length != 0){
                    // $("section.section_fieldset_outer fieldset:visible").prev().fadeIn(500).next().fadeOut(500);
                    $(" #container"+(counter_display-1)+"").fadeIn(500);
                    $(" #container"+(counter_display)+"").fadeOut(500);
                    $(" #fieldset"+(counter_display-1)+"").fadeIn(500);
                    $(" #fieldset"+counter_display+"").fadeOut(500);
                    $(" #container"+(counter_display)+"").fadeOut(500);
                }
                else {
                    $("section.section_fieldset_outer fieldset:visible").fadeOut(500);
                    $("section.section_fieldset_outer fieldset:last").fadeIn(500);
                }
                //alert(counter_display);
                
                $("#progressbar li.status"+counter_display).removeClass('active_now');
                $("#progressbar li.status"+counter_display).prev().addClass("active_now").removeClass('active');
                
                
                $("#main-header li.status"+counter_display).removeClass('active');
                $("#main-header li.status"+counter_display).prev().addClass("active").removeClass('active_already');
                
                
                //alert(prev_display, next_display, submit_display);
                if(counter_display ==2){
                    $("#prev_profile_card").addClass('hidden'); 
                    $("#submit_profile_card").addClass('hidden'); 
                    $("#next_profile_card").removeClass('hidden'); 
                }
                else  if(counter_display ==3 || counter_display ==4){
                    $("#prev_profile_card").removeClass('hidden'); 
                    $("#submit_profile_card").addClass('hidden'); 
                    $("#next_profile_card").removeClass('hidden'); 
                }
                else  if(counter_display ==5){
                    $("#prev_profile_card").removeClass('hidden'); 
                    $("#submit_profile_card").addClass('hidden'); 
                    $("#next_profile_card").removeClass('hidden'); 
                }
                return false;
            });
        });
        $('#submit_profile_card').click(function(e){
            e.preventDefault();  
            // alert("Submitting details is disabled for testing onboarding flow.");
            // return false;
            $("#participant_details_form").trigger('submit');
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
        })
        
        $("#participant_logo_pencil , #participant_logo_btn").click(function(e){
            e.preventDefault(); 
            $("#participant_logo").click();
        });
        var takeAction = true;
        $(".addToTag").click(function(e){
            e.preventDefault(); 
            
            if(takeAction){
                console.log('action clicked');
                $("#submit_profile_card").removeProp("disabled");
                $("#submit_profile_card").removeClass("btn-secondary");
                $("#submit_profile_card").removeClass("action-button-submit");
                $("#submit_profile_card").addClass("action-button-submit-second");
                $(this).removeClass('btn-secondary').addClass('btn-sociocharge');
                $(this).children(".insertTag").addClass('hidden');
                $(this).children(".removeTag").removeClass('hidden');
                // alert($(this).data("tag-value"));
                $("#inputor").val($(this).data("tag-value"));
                $("#inputor").attr("readonly","readonly");
                $("button.addToTag").not('.btn-sociocharge').each(function(e) { 
                    $(this).prop("disabled",true);
                });
            }
            else{
                console.log('no action clicked');
                changeTagButtonStatus(false);
                takeAction = true; // for next round
            }
        });
        
        $("#skip_profile_card").click(function(e){
            location.replace("moveToDashboard.php");
        });
        
        $(".removeTag").click(function(e){
            e.preventDefault(); 
            $("#inputor").val('');
            $("#inputor").removeAttr("readonly");
            $("#submit_profile_card").prop("disabled",true);
             $("#submit_profile_card").addClass("btn-secondary");
                $("#submit_profile_card").addClass("action-button-submit");
                $("#submit_profile_card").removeClass("action-button-submit-second");
            $(this).addClass('hidden');
            $(this).parent().removeClass('btn-sociocharge').addClass('btn-secondary');
            $(this).parent().children(".insertTag").removeClass('hidden');
            takeAction = false;
            //alert($(this).html());
        });
        
        function changeTagButtonStatus(status){
            $("button.addToTag").each(function(e) {  
                $(this).prop("disabled", false);
                $(this).removeProp("disabled");
                $(this).removeAttr("disabled");
                //alert($(this).prop("disabled"));
            });
        }
        var sdgLength = 0;
        $("input[name='selectSdg[]']").change(function(){
            //alert( $("input[name='selectSdg[]']:checked").map(function(){return $(this).val();}).get());
            //alert( $("input[name='selectSdg[]']:checked").length);
            sdgLength = $("input[name='selectSdg[]']:checked").length;
            //alert(sdgLength);
            if(sdgLength > 0){
                 $("#submit_profile_card").removeClass("btn-secondary");
                $("#submit_profile_card").removeClass("action-button-submit");
                $("#submit_profile_card").addClass("action-button-submit-second");

                $("#submit_profile_card").removeProp("disabled");
                if(sdgLength >= 3){
                    // alert( $("input[name='selectSdg[]']:checked").length);
                    $("input[name='selectSdg[]']:not(:checked)").parent().addClass("disabled");
                }
                else{
                    $("input[name='selectSdg[]']:not(:checked)").parent().removeClass("disabled");
                }
            }
            else{
                $("#submit_profile_card").prop("disabled",true); 
                 $("#submit_profile_card").addClass("btn-secondary");
                $("#submit_profile_card").addClass("action-button-submit");
                $("#submit_profile_card").removeClass("action-button-submit-second"); 
            }
        }); 
        
        $("#inputor").keyup(function(){
            if($(this).val() !=""){
                $("#submit_profile_card").removeProp("disabled");
            }
            else{
                $("#submit_profile_card").prop("disabled",true);
            }
        }); 
        if(profile_completeness == 75){
            $("#submit_profile_card").removeProp("disabled");
        }
        $("#participant_details_form").submit(function(e){
            e.preventDefault();
            //$("#profileEditModal").modal("hide");
            var formData = new FormData(this);
            if(profile_completeness == 25){
                // tags = $("input[name='tags[]']").map(function(){return $(this).val();}).get(); 
                tags = $("#inputor").val(); 
                first_name = $("#first_name").val(); 
                formData.append("tags", tags);
                formData.append("first_name", first_name);
                profile_completeness = 50;
            }
            else  if(profile_completeness == 50){
                key_sdg = $("input[name='selectSdg[]']:checked").map(function(){return $(this).val();}).get();
                formData.append("key_sdg", key_sdg);
                profile_completeness = 75;
            }
            else  if(profile_completeness == 75){
                prevFile= $("#prevFile").val();
                formData.append("prevFile", prevFile);
                your_profession= $("#your_profession").val();
                formData.append("your_profession", your_profession);
                about_you= $("#about_you").val();
                formData.append("about_you", about_you); 
                profile_completeness = 100;
            }
            formData.append("profile_completeness", profile_completeness);
            
            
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
                        )
                        .then(function() {
                            // location.reload(); 
                            location.replace("moveToDashboard.php");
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
        
        $("#inputor").on("keydown", function (e) {
            var k = e.keyCode || e.which;
            var ok = k >= 65 && k <= 90 || // A-Z
			k >= 96 && k <= 105 || // a-z
			k >= 35 && k <= 40 || // arrows
			k == 9 || //tab
			k == 46 || //del
			k == 8 || // backspaces
			(!e.shiftKey && k >= 48 && k <= 57); // only 0-9 (ignore SHIFT options)
            
            if(!ok || (e.ctrlKey && e.altKey)){
                e.preventDefault();
            }
        });
        
    </script>
    <div class="overlay"></div>
</body>
</html>