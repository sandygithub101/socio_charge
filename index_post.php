<?php
    //phpinfo();exit;
    include("conf.php");
    require_once $strSiteAbsPath."classes/main/ui_productstest.php";
    require_once $strSiteAbsPath."classes/main/productstest.php";
    
    require_once $strSiteAbsPath."classes/main/users.php";
    require_once $strSiteAbsPath."classes/main/ui_users.php";
    require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
    require_once $strSiteAbsPath."classes/common/functions.php";
    $objUiProducts = new UiProducts();
    $objProducts = new AllProducts();
    
    $objDropdown  = new Dropdown();
    $objFunction  = new Functions();
    $objUsers = new AllUsers();
    $objUiUsers = new UiUsers();
    $id=$_REQUEST['id'];
    // if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
    // {
    // 	$objFunctions->enableLogin();
    // }
    // if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
    // {
    // 	header('Location: '.$strSiteUrl);
    // }
    $postimage = $objFunctions->getPostProblemImage($id);
    
    $postimage = $strMainUploadUrl.'feed/'.$postimage;
    $products = $objProducts->listProblemPosts($id);
    $postOrProblemDetail = $objProducts->getProblemPosts($id);
    if(!empty($postOrProblemDetail->post_image)){
        $img[0] = $postOrProblemDetail->post_image;
        $ogimage = "";//$postimage;//$postOrProblemDetail->post_image;
        }else{
        $img[0] = "sociocharge.jpg";
        $ogimage = "sociocharge.jpg";
    }
    // var_dump($img[0]);
    $row = mysqli_fetch_object($products);
    //var_dump($row);
   
    $metakeyword = "";
    $metadesc = substr(strip_tags(htmlspecialchars_decode($row->post_content)),0,100); 
     //if(strtolower($row->type) == "post")
 
    $metatitle = (substr(strip_tags($metadesc),0,70))."";
    $title = $metatitle;
    if($_SESSION['uid']!='')
    {
        
        if(!empty($postOrProblemDetail->created_by)){
            $userId = $postOrProblemDetail->created_by;
            }else{
            $userId = $_SESSION['uid'];
        }
        $userdetail = $objUsers->getUserDetail($userId);
        // var_dump($userdetail);
        if($_SESSION['type'] == 'brand'){
            $totalcont = $objFunctions->sociobyBrand($_SESSION['uid']); 
            }else{
            $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']); 
        }
        
        $totalProblemUser = $objFunctions->getTotalProblemUser($_SESSION['uid']);
        if($totalcont=='')
        {
            $totalcont =0;
        }
        }else{
        if(!empty($postOrProblemDetail->created_by)){
            $userId = $postOrProblemDetail->created_by;
            }else{
            $userId = '';
        }
        $userdetail = $objUsers->getUserDetail($userId);
        // var_dump($userdetail);
        if($userdetail->utype == 'brand'){
            $totalcont = $objFunctions->sociobyBrand($userdetail->uvid); 
            $uid = $userdetail->uvid;
            }else{
            $totalcont = $objFunctions->sociobyCustomer($userdetail->id); 
            $uid = $userdetail->id;
        }
        
        $totalProblemUser = $objFunctions->getTotalProblemUser($uid);
        if($totalcont=='')
        {
            $totalcont =0;
        }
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
    elseif($userdetail->utype=='cause')
    {
        $bid = $objFunctions->getCause($userdetail->uvid);
        $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid;
    }
    else
    {
        $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <?php include("head.php")?> 
    <body style="background-color: #edf2f6;">
        <!--Validate Code-->
        <?php include("header_ini.php")?>
        <!-- share -->
        <head>
            <link href="css/icons-home.css" rel="stylesheet">
            <link href="css/home.css" rel="stylesheet">  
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
                
                .reply-box-outer > .mentiony-container {
                position: relative;
                height: auto;
                border: 1px solid #ccc!important;
                padding-left: 6px; 
                min-height: 33px!important;
                border-radius: 4px;
                }
                .reply-button{
                height: 33px!important;
                }
                .mentiony-container, .mentiony-content{
                width: 100%!important; 
                height: auto;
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
        </head> 
        <section class="p-b-15 p-t-15">
            <div class="container home-col">
                <div class="brands-col hidden-xs hidden-sm">
                    <!-- <div class="col-sticky m-b-15" style="position:relative;top:0;">
                        <h5 class="heading-sidebar m-0 p-15">Brands making impact <a href="/brands" class="pull-right btn btn-xs btn-success">More</a></h5>
                        <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                        <?php #$objFunctions->listHomeBrands();?>
                        </ul>
                    </div> -->
                    <div class="col-sticky card profile_card m-b-15" style="position:relative;top:0;">
                        <div class="profile-cover"><img src="https://www.sociocharge.com/img_ini/global_citizen.png"></div>
                        <figure style="border-bottom: 1px solid #f9f0f0;">
                            <img src="<?=$user_img;?>" class="img-responsive img-circle center-block">
                            <figcaption>
                                <?php
                                    if($_SESSION['uid']!='' || isset($_SESSION['uid'])){
                                    ?>
                                    <h5><a href="<?=$profile;?>"><?php echo $userdetail->cust_name;?></a></h5>
                                    <?php
                                        }else{
                                    ?>
                                    <h5><a href="" class="signInSocio"><?php echo $userdetail->cust_name;?></a></h5>
                                    <?php
                                    }
                                ?>
                                <h6><?php echo $userdetail->profession;?></h6>
                            </figcaption>
                        </figure>
                    </div>
                    
                    <div class="col-sticky card profile_card m-b-15" style="position:relative;top:0;">  
                        <ul class="list-unstyled profile_s_g_b m-b-0">
                            <li><a href="https://www.sociocharge.com/challenges.php" style="color:grey" >Business challenges</a></li>
                            <!--<li><a href="https://www.sociocharge.com/recycle-free.php" style="color:grey" >Sharing economy</a></li>-->
                            <li><a href="https://www.sociocharge.com/brands" style="color:grey" >Businesses</a></li>
                            <li><a href="https://www.sociocharge.com/causes" style="color:grey" >NGOs</a></li>
                        </ul>
                    </div> 
                    <!--  <div class="col-sticky" style="position:relative;top:0;">
                        <h5 class="heading-sidebar m-0 p-15">Explore causes <a href="/causes" class="pull-right btn btn-xs btn-success">More</a></h5>
                        <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                        <?php #$objFunctions->listHomeCauses();?>
                        </ul>
                    </div> -->
                </div>
                
                <div class="post-col" id="scposts"> 
                </div> 
            </div>
            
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
                                        <a data-toggle="tab" href="#tab1Edit" id="post_problem"><i class="fa fa-calendar-plus-o" style="font-size:18px"></i> Edit problem</a>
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
        
        <?php /*include("footer.php")*/?>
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
                    ccode = $("#captcha_code").val();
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
                    if(ccode=='')
                    {
                        alert("Kindly enter captcha code");
                        $("#captcha_code").focus();
                        return false;
                    }
                    $("#register_form").submit();
                });
                
                //     $('.modal').on('hidden.bs.modal', function () {
                //  location.reload();
                // })
                var postIdTemp = '<?php echo $id;?>';
                if(postIdTemp != ''){
                    $.ajax({
                        url: '/morepostsproblem.php?nn=1&mn=<?php echo $n;?>&post_id=<?php echo $id;?>',
                        type: 'POST',
                        success: function (data) {
                            //   alert(data)
                            $("#scposts").append(data);
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                    }else{
                    $("#scposts").html('<h3 style="text-align:center; font-size:12px; color:#ccc;">No Relevant Content Found Or Content Was Deleted. Please Refine Your Search.</h3>');
                }
                
                $(document).on("click", '#allFilter', function(){
                    $('#allFilter').removeClass('activeFilter');
                    $('#allFilter').addClass('activeFilter');
                    $('#postFilter').removeClass('activeFilter');
                    $('#problemFilter').removeClass('activeFilter');
                });
                
                $(document).on("click", '#postFilter', function(){
                    $('#allFilter').removeClass('activeFilter');
                    $('#postFilter').addClass('activeFilter');
                    $('#problemFilter').removeClass('activeFilter');
                });
                
                $(document).on("click", '#problemFilter', function(){
                    $('#allFilter').removeClass('activeFilter');
                    $('#postFilter').removeClass('activeFilter');
                    $('#problemFilter').addClass('activeFilter');
                });
                
                $(document).on("click", '.postFilter', function(){
                    var filter_by = $(this).attr("data-val"); 
                    var sort_by = $("#sorting").val();
                    // alert(filter_by); 
                    // alert(sort_by); 
                    $.ajax({
                        type: "POST",
                        url: "ajax/problemSorting.php",
                        data: {filter_by:filter_by,sort_by:sort_by},
                        success: function(data)
                        { 
                            $("#scposts").html(data);                        
                        }
                    });
                });
                
                $(document).on("change", '#sorting', function(){
                    var filter_by = $(".activeFilter").attr("data-val"); 
                    var sort_by = $("#sorting").val();
                    // alert(filter_by); 
                    // alert(sort_by); 
                    $.ajax({
                        type: "POST",
                        url: "ajax/problemSorting.php",
                        data: {filter_by:filter_by,sort_by:sort_by},
                        success: function(data)
                        { 
                            $("#scposts").html(data);                        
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
            $(document).on("click", 'div[name=mention1], div[name=mention2], div[name=mention3], div[name=mention4], div[name=mention5], div[name=replytext], div[name=replycomment]', function(){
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
            
            $('#textShareInput').focus(function(){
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
                        // alert(data) 
                        //   alert(data)
                        $("#editProblemHtml").html(data);
                        $(".tab-content").css("display","block");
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
                        $(".editPostHtml").html(data);
                        $(".tab-content").css("display","block");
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
                        $("#sharePostHtml").html(data); 
                        $(".tab-content").css("display","block");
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
                        $("#tab-content"+id).css("display","block");
                        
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
                
                thisVar.attr("disabled","disabled");
                $.ajax({
                    url: 'ajax/timeline/feedComment.php?post_id='+id+'&chargeUpFor='+chargeUpFor+'&likeOrChargeup='+likeOrChargeup+'&chargeup=1',
                    type: 'POST',
                    
                    success: function (data) {
                        var dataRes = JSON.parse(data);
                        // alert(dataRes.count);
                        thisVar.removeAttr("disabled"); 
                        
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
                        alert("shareModalProblem"+id);
                        $("shareModalProblem"+id).hide();
                        $('#shareActive'+id).addClass('active');
                        $("#shareid"+id).val('');
                        $("#sharemsg"+id).html("You have shared this post successfully.");
                        
                        swal(
                        "You have shared this post successfully.",
                        '',
                        'success',
                        
                        ).then(function() {
                            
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
            
            $("#clickmorepost").click(function(e) {
                var pn = $("#postno").val();
                
                // var cmnt = $("#shareid"+id).val();
                
                nn = parseInt(pn)+1;
                $("#postno").val(nn);
                //alert(pn+" tess "+nn);
                $.ajax({
                    url: '/morepostsproblem.php?nn='+nn+'&mn=<?php echo $n;?>',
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
            $(document).ready(function(){
                // $(".comnt-box").hide();
                var postIdCmt
                $(document).on("click",".comnt-box-link",function(){
                    postIdCmt = $(this).attr('title');
                    $("#replytext"+postIdCmt).focus();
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
            $(".left").click(function(){ 
                var prevProblemCarasoulPrev = $(this).attr('data-carasoul-id');
                $("#"+prevProblemCarasoulPrev).carousel("prev");
            });
            $(".right").click(function(){
                var prevProblemCarasoulNext = $(this).attr('data-carasoul-id');
                $("#"+prevProblemCarasoulNext).carousel("next");
            });
        </script>
        <script type="text/javascript">
            function AddReadMore() {
                //This limit you can set after how much characters you want to show Read More.
                var carLmt = 180;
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
            $(function() {
                //Calling function after Page Load
                AddReadMore();
            });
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
                });
            });
            
            $('.btnNext').click(function(){
                var problemStatment =  $('div[name="mention2"]').val();
                if(problemStatment != ""){
                    $('.create-nav-tabs > .active').next('li').find('a').trigger('click');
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
                $('.nav-tabs > .active').prev('li').find('a').trigger('click');
            });
        </script>
        
        <script type="text/javascript">
            var loginModal = false;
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
                    alert("Submitting details is disabled for testing onboarding flow.");
                    return false;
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
                                json.msg,
                                'Your post is added successfully.',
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
                                json.msg,
                                'Your post is added successfully.',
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
                
                
                $('#businessAdd').click(function() {
                    scope =  $('#scope').val();
                    problemTypeInput =  $('#problemTypeInput').val();
                    mention2 =  $('div[name="mention2"]').val();
                    if(mention2 == ''){
                        alert('Problem cannot be empty.');
                        return false;
                        }else{
                        relevant_tags = $("input[name='relevant_tags[]']").map(function(){return $(this).val();}).get();
                        alert(relevant_tags);return false;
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
            
            $(document).on("click",".signInSocio",function(e){
                e.preventDefault();  
                if(loginModal){
                    $("#log_form").trigger('click');   
                }
                $("#loginModal").modal('show');
            });
            $(document).on("click",".signUpSocio",function(e){
                e.preventDefault();  
                loginModal = true;
                $("#reg_form").trigger('click');
                $("#loginModal").modal('show');
                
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
        </script>
    </body>
</html>