<?php
require_once("conf.php");
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
require_once $strSiteAbsPath."classes/common/functions.php";

$connectLimit = CONNECT_LIMIT;
// echo $connectLimit;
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
    $idOfUsersConnect = $objFunctions->getIdOfUsersConnect($_SESSION['uid']);
    // var_dump($idOfUsersConnect);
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha512-6MXa8B6uaO18Hid6blRMetEIoPqHf7Ux1tnyIQdpt9qI5OACx7C+O3IVTr98vwGnlcg0LOLa02i9Y1HpVhlfiw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" /> 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap.min.css" /> 
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" /> 

    <link rel="stylesheet" href="assets/css/leaderboard_style.css?ver=<?php echo  rand(0, 99999); ?>">

    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-76506125-1');
    </script>
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>


    <style>
        .swal2-styled.swal2-confirm{
            background-color: #39b54a!important;
        }

        div:where(.swal2-container) h2:where(.swal2-title){
            font-weight: 400!important;
        }
        ul {
            list-style-type:none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0!important;
            margin: 0!important;
        }
    </style>



</head>
<body>

    <?php include("header_ini.php")?>

    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mt-5 pr-6 leaderboard mobSidebar">
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h1 class="title-5 fw-bold text-dark m-0 leaderboard_title">Leaderboard</h1>
                    <span class="removeAll clear_spacing">
                        <p class="text-lightgray m-0" style="font-size: 13px;"><i class="fas fa-times"></i> Clear All</p>
                    </span>
                </div>
                <ul class="list-style-none sidebar_box">

                <!-- <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Career paths Test</h4>
                    <div class="mt-3 mb-3 career_path">
                        <ul class="bg-white rounded-sidebar list-style-none p-3">
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Marketing</a></li>
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Strategy</a></li>
                        </ul>
                    </div>
                </li> -->

                <li>

                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Career paths</h4>
                    
                    <div class="mt-3 mb-3 career_path">
                        <span class="removeCheckbox clearCareer m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div class="input-icons">
                            <input class="input_field_career form-control" type="text" id="myCareerInput" >
                            <i class="fa fa-search icon"></i>
                        </div>
                        <div id="lista1" class="list-group content_box">
                           <?php $objUiUsers->leaderboardCareer();?>
                         <!--    <label for="career_path_1" class="list-group-item border-0">   
                                <input id="career_path_1" type="checkbox" class="name" name="name" value="dOM" />
                                Dom
                            </label>
                            <label for="career_path_2" class="list-group-item border-0">
                                <input id="career_path_2" type="checkbox" class="name" name="name" value="Jack" />
                                Jack
                            </label>
                            <label for="career_path_3" class="list-group-item border-0">
                                <input id="career_path_3" type="checkbox" class="name" name="name" value="Virtual" />
                                Virtual
                            </label>
                            <label for="career_path_4" class="list-group-item border-0">
                                <input id="career_path_4" type="checkbox" class="name" name="name" value="Ram" />
                                Ram
                            </label>
                            <label for="career_path_5" class="list-group-item border-0">
                                <input id="career_path_5" type="checkbox" class="name" name="name" value="Raman" />
                                Raman
                            </label>
                            <label for="career_path_6" class="list-group-item border-0">
                                <input id="career_path_6" type="checkbox" class="name" name="name" value="Flowrence" />
                                Flowrence
                            </label> -->
                        </div>
                    </div>
                </li> 

                <!-- <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Career paths</h4>
                    <div class="mt-3 mb-3 career_path">
                        <ul class="bg-white rounded-sidebar list-style-none p-3">
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Marketing</a></li>
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Strategy</a></li>
                        </ul>
                    </div>
                </li> -->

                <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Strenghts</h4>
                    <div class="mt-3 mb-3 career_path">
                        <span class="removeCheckbox clearStrength m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div class="input-icons">
                            <input class="input_field_career form-control" type="text" id="strength" >
                            <i class="fa fa-search icon"></i>
                        </div>
                        <div id="lista2" class="list-group content_box">
                            <?php $objUiUsers->leaderboardStrength();?>
                            <!-- <label for="analytic" class="list-group-item border-0">   
                                <input id="analytic" type="checkbox" class="name" name="name" value="" />
                                Analysing thing1
                            </label>
                            <label for="analytic_2" class="list-group-item border-0">
                                <input id="analytic_2" type="checkbox" class="name" name="name" value="" />
                                Analysing thing2
                            </label>
                            <label for="problem_solving" class="list-group-item border-0">
                                <input id="problem_solving" type="checkbox" class="name" name="name" value="" />
                                Problem solving
                            </label>
                            <label for="test1" class="list-group-item border-0">
                                <input id="test1" type="checkbox" class="name" name="name" value="" />
                                Test1
                            </label>
                            <label for="test2" class="list-group-item border-0">
                                <input id="test2" type="checkbox" class="name" name="name" value="" />
                                Test2
                            </label>
                            <label for="test3" class="list-group-item border-0">
                                <input id="test3" type="checkbox" class="name" name="name" value="" />
                                Test3
                            </label> -->
                        </div>

                        <!-- <ul class="bg-white rounded-sidebar list-style-none p-3">
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Analysing thing</a></li>
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Problem solving</a></li>
                        </ul> -->
                    </div>
                </li>

                <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Tech skills</h4>
                    <div class="mt-3 mb-3 career_path">
                        <span class="removeCheckbox clearSkills m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div class="input-icons">
                            <input class="input_field_career form-control" type="text" id="skills" >
                            <i class="fa fa-search icon"></i>
                        </div>
                        <div id="listSkills" class="list-group content_box">
                           <?php $objUiUsers->leaderboardSkills();?>
                            <!-- <label for="figma" class="list-group-item border-0">   
                                <input id="figma" type="checkbox" class="name mr-1" name="name" value="" />
                                Figma
                            </label>
                            <label for="canva" class="list-group-item border-0">  
                                <input id="canva" type="checkbox" class="name mr-1" name="name" value="" /> 
                                Canva
                            </label> -->
                            <!-- <div class="my-1 w-100">
                                <label for="figma" class="list-group-item border-0">   
                                    <input id="figma" type="checkbox" class="name mr-1" name="name" value="" />
                                    Figma
                                    <div class="rounded-4 m-0 progress d-flex justify-content-between align-items-center w-100">
                                        <div class="progress-bar rounded-4" role="progressbar" style="width: 64%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            <span class="float-left ml-2 fw-semibold" >Figma</span> 
                                        </div> 
                                        <span class=" mr-2 text-dark fs-2">64%</span> 
                                    </div>
                                </label>
                            </div>
                            <div class="my-1 w-100">
                                <label for="canva" class="list-group-item border-0">  
                                    <input id="canva" type="checkbox" class="name mr-1" name="name" value="" /> 
                                    Canva
                                    <div class="rounded-4 m-0 progress d-flex justify-content-between align-items-center  w-100">
                                        <div class="progress-bar rounded-4" role="progressbar" style="width: 84%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            <span class="float-left ml-2 fw-semibold" >Canva</span> 
                                        </div>
                                        <span class="mr-2 text-dark fs-2">80%</span>  
                                    </div>
                                </label>
                            </div> -->
                        </div>
                    </div>
                </li> 


                <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Tech tools</h4>
                    <div class="mt-3 mb-3 career_path">
                        <span class="removeCheckbox clearTools m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div class="input-icons">
                            <input class="input_field_career form-control" type="text" id="tools" >
                            <i class="fa fa-search icon"></i>
                        </div>
                        <div id="listTools" class="list-group content_box">
                           <?php $objUiUsers->leaderboardTools();?>
                       </div>
                   </div>
               </li>


               <li>
                <h4 class="title-1 mb-0 mt-3 fw-semibold">Location</h4>
                <div class="mt-3 mb-3 career_path">
                    <span class="removeCheckbox clearLocation m-0">
                        <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                    </span>
                    <div class="input-icons">
                        <input class="input_field_career form-control" type="text" id="location" >
                        <i class="fa fa-search icon"></i>
                    </div>
                    <div id="listLocation" class="list-group content_box">
                       <?php $objUiUsers->leaderboardLocation();?>
                   </div>
               </div>
           </li>

           <li>
            <h4 class="title-1 mb-0 mt-3 fw-semibold">Recent Campus</h4>

            <div class="mt-3 mb-3 career_path"> 
                <span class="removeCheckbox m-0 clearCampus">
                    <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                </span>
                <div class="input-icons">
                    <input class="input_field_career form-control" type="text" id="campus" >
                    <i class="fa fa-search icon"></i>
                </div>
                <div id="lista3" class="list-group content_box">
                    <?php $objUiUsers->leaderboardCampus();?>
                            <!-- <label for="campus" class="list-group-item border-0">   
                                <input id="campus" type="checkbox" class="name" name="name" value="" />
                                Neta ji shubhas chandra college 
                            </label>
                            <label for="campus1" class="list-group-item border-0">
                                <input id="campus1" type="checkbox" class="name" name="name" value="" />
                                Guru nanak dev university
                            </label>
                            <label for="campus2" class="list-group-item border-0">
                                <input id="campus2" type="checkbox" class="name" name="name" value="" />
                                Jawahar lal university
                            </label>
                            <label for="campus3" class="list-group-item border-0">
                                <input id="campus3" type="checkbox" class="name" name="name" value="" />
                                Allahabad university
                            </label>
                            <label for="campus4" class="list-group-item border-0">
                                <input id="campus4" type="checkbox" class="name" name="name" value="" />
                                Amity university
                            </label>
                            <label for="campus5" class="list-group-item border-0">
                                <input id="campus5" type="checkbox" class="name" name="name" value="" />
                                Lovely professional university
                            </label> -->
                        </div>
                    </div>

                        <!-- <ul class="bg-white rounded-sidebar list-style-none p-3">
                            <li class="my-1 fw-bold title text-dark-gray"><a class="text-decoration-none" href="#">Recent</a></li>
                        </ul> -->
                        <!-- <select name="" id="" class="input-field">
                            <option value="" disabled selected>Select your option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                        </select> -->
                    </li>

                    <li>
                        <h4 class="title-1 mb-0 mt-3 fw-semibold">Recent Degree</h4>

                        <div class="mt-3 mb-3 career_path">
                            <span class="removeCheckbox m-0 clearDegree">
                                <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                            </span> 
                            <div class="input-icons">
                                <input class="input_field_career form-control" type="text" id="degree" >
                                <i class="fa fa-search icon"></i>
                            </div>
                            <div id="lista4" class="list-group content_box">
                               <?php $objUiUsers->leaderboardDegree();?>
                            <!-- <label for="course1" class="list-group-item border-0">   
                                <input id="course1" type="checkbox" class="name" name="name" value="" />
                                Bsc(IT)
                            </label>
                            <label for="course2" class="list-group-item border-0">   
                                <input id="course2" type="checkbox" class="name" name="name" value="" />
                                Bca
                            </label>
                            <label for="course3" class="list-group-item border-0">
                                <input id="course3" type="checkbox" class="name" name="name" value="" />
                                B.tech(cse)
                            </label>
                            <label for="course4" class="list-group-item border-0">
                                <input id="course4" type="checkbox" class="name" name="name" value="" />
                                B.tech(ece)
                            </label>
                            <label for="course5" class="list-group-item border-0">
                                <input id="course5" type="checkbox" class="name" name="name" value="" />
                                B.tech(me)
                            </label>
                            <label for="course6" class="list-group-item border-0">
                                <input id="course6" type="checkbox" class="name" name="name" value="" />
                                M.tech(cse)
                            </label>
                            <label for="course7" class="list-group-item border-0">
                                <input id="course7" type="checkbox" class="name" name="name" value="" />
                                M.tech(ece)
                            </label> -->
                        </div>
                    </div>

                    <!-- <div class="mt-3 mb-3 career_path bg-white rounded-sidebar p-3">
                        <ul class="bg-white rounded-sidebar list-style-none p-3">
                            <li class="my-1 fw-bold title text-dark-gray"> <a class="text-decoration-none" href="#">Degree</a></li>
                        </ul>
                        <select name="" id="" class="input-field">
                            <option value="" disabled selected>Select your option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                            <option value="">option</option>
                        </select>
                    </div> -->
                </li>


                <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Class of</h4>

                    <div class="mt-3 mb-3 career_path"> 
                        <span class="removeCheckbox clearClass m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div class="input-icons">
                            <input class="input_field_career form-control" type="text" id="degree" >
                            <i class="fa fa-search icon"></i>
                        </div>
                        <div id="lista5" class="list-group content_box">
                           <?php 
                           for($i = date('Y')-5; $i <= date('Y') + 5; $i++){
                            ?>
                            <label for="class_of_<?php echo $i; ?>" class="list-group-item border-0">   
                                <input id="class_of_<?php echo $i; ?>" type="checkbox" class="name class_of" name="class_of" value="<?php echo $i; ?>"/> <?php echo $i; ?>
                            </label>
                        <?php } ?>
                        <!-- <label for="class_of_graduated" class="list-group-item border-0">   
                                <input id="class_of_graduated" type="checkbox" class="name class_of" name="class_of" value="graduated"/>
                                Graduated
                            </label>
                        </div> -->
                    </div>
                </li>


                <li>
                    <h4 class="title-1 mb-0 mt-3 fw-semibold">Open for opportunities</h4>

                    <div class="mt-3 mb-3 career_path"> 
                        <span class="removeCheckbox clearOpp m-0">
                            <p class="text-right text-lightgray fs-2 mb-3"><i class="fas fa-times"></i> Clear</p>
                        </span>
                        <div id="openForOpp" class="list-group content_box">
                            <label for="open_for_opportunity" class="list-group-item border-0">   
                                <input id="open_for_opportunity" type="checkbox" class="name open_for_opportunity" name="open_for_opportunity" value="1"/>
                                Yes
                            </label>
                        </div>
                    </div>
                </li>

            </ul>

            </div>

            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8  mt-5">
                <!-- <div class="mt-3 mb-1">
                    <p class="m-0">Show top 50 (10 each page) to any one. Filters are on only for recruiters who have paid. User can view top 10 and one line for his
                        data.Students can see leaderboard only in their career path and skills set but across campuses. No action except view profile (new page) campuses can see only for their campus . No action. Except view profile (new page)
                    </p>
                </div> -->
                <div class="mt-5 bg-white rounded-table p-6 mb-3 card border-0 table-responsive">
                    <table id="userTable" class="table" style="width:100%" data-page-length='7'>
                        <thead>
                            <tr>
                                <th>Talent</th>
                                <th >Name</th>
                                <th >ChargeUps</th>
                                <th><center>Action</center></th>
                            </tr>
                        </thead>
                        <tbody id="myTable">
                            <!-- <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Dom</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Jack</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Virtual</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Ram</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Raman</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>  
                            <tr>
                                <td>
                                    <div class="m-0 talent_container">
                                        <img class="talent_img" src="https://toppng.com/uploads/preview/user-account-management-logo-user-icon-11562867145a56rus2zwu.png" alt="">
                                    </div>
                                </td>
                                <td class="text-center">Flowrence</td>
                                <td class="text-center">44</td>
                                <td>
                                    <a class="btn-view text-decoration-none" href="#">View Profile</a>
                                </td>
                            </tr>   -->
                        </tbody>
                    </table>

                    <!-- <nav aria-label="Page navigation">
                        <ul class="pagination float-right">
                            <li>
                                <a href="#" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <li><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                            <li>
                                <a href="#" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav> -->

                </div>
            </div>
            
            
        
        </div>
    </div>


    
    <span class="filter_m">
        <i class="i"></i>
    </span>
   
    <input type="hidden" name="remainCredit" value="" id="remainCredit">


<?php include("footer_home.php")?>
<script type="text/javascript" src="js/lazysizes.min.js" defer></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js" defer></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha512-iztkobsvnjKfAtTNdHkGVjAYTrrtlC7mGp/54c40wowO7LhURYl3gVzzcEqGl/qKXQltJ2HwMrdLcNUdo+N/RQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src='lib/jquery.mentiony.js?ver=1' type='text/javascript'></script> 
<script type="text/javascript" src="lib/jquery.caret.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/js/jquery.atwho.min.js"></script>
<!-- for tags and hashtags start -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $('.filter_m').on('click', function(){
        $(this).toggleClass('filter_close');

        if( $('.leaderboard').hasClass('mobSidebar')){
            $('.leaderboard').removeClass('mobSidebar'); 
        }else{
            $('.leaderboard').addClass('mobSidebar');
        }
       
        $('.leaderboard').toggleClass('mob_slide');
        $('.leaderboard_title').toggleClass('d-none');
        $('.leaderboard').toggleClass('col-xs-12 col-sm-12 col-md-4 col-lg-4 pr-6');
    })

    $(document).ready(function(){
getRemainCredits();
        var connectLimit = "<?php echo $connectLimit;?>";
        var totalUseLimit = "<?php echo $userdetail->total_connect;?>";
        var remainTotalUseLimit = connectLimit - totalUseLimit;
        var strength_val = new Array();
        var career_path = new Array();
        var skills_val = new Array();
        var campus_val = new Array();
        var degree_val = new Array();
        var classOf_val = new Array();
        var tools_val = new Array();
        var location_val = new Array();
        var open_for_opportunity_val = "";
        var idOfUsersConnect = "<?php echo implode(',',$idOfUsersConnect);?>"; 

        get_users();

        $(".careerPath").click(function(){
            career_path = [];
            $("input[name='careerPath']:checked").each(function() {
                career_path.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });

        $(".strengthLeaderboard").click(function(){
            strength_val = [];
            $("input[name='strengthLeaderboard']:checked").each(function() {
                strength_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });


        $(".skillsLeaderboard").click(function(){
            skills_val = [];
            $("input[name='skillsLeaderboard']:checked").each(function() {
                skills_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });


        $(".campusLeaderboard").click(function(){
            campus_val = [];
            $("input[name='campusLeaderboard']:checked").each(function() {
                campus_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });



        $(".degreeLeaderboard").click(function(){
            degree_val = [];
            $("input[name='degreeLeaderboard']:checked").each(function() {
                degree_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });

        $(".class_of").click(function(){
            classOf_val = [];
            $("input[name='class_of']:checked").each(function() {
                classOf_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });


        $(".toolsLeaderboard").click(function(){
            tools_val = [];
            $("input[name='toolsLeaderboard']:checked").each(function() {
                tools_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });


        $(".locationLeaderboard").click(function(){
            location_val = [];
            $("input[name='locationLeaderboard']:checked").each(function() {
                location_val.push($(this).val());
            }); 
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });

        $(".open_for_opportunity").click(function(){ 
            open_for_opportunity_val = $("input[name='open_for_opportunity']:checked").val();
            get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
        });
    
    function get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val){
     $('#myTable').html('');  
     $('#userTable').DataTable().destroy();
     var tbody=``;
     var connectLimit = "<?php echo $connectLimit;?>";
     var totalUseLimit = "<?php echo $userdetail->total_connect;?>";
     var idOfUsersConnect = "<?php echo implode(',',$idOfUsersConnect);?>"; 
     var arrayIdOfUsersConnect = idOfUsersConnect.split(",");
     var userType = "<?php echo $_SESSION['type'];?>";
     // alert(typeof(totalUseLimit));
     $.ajax({
      url:"https://www.sociocharge.com/ajax/get_users.php",
      type:"POST",
      data:{'career_path':career_path,'strength_val':strength_val,'skills_val':skills_val,'campus_val':campus_val,'degree_val':degree_val,'classOf_val':classOf_val,'tools_val':tools_val,'location_val':location_val,'open_for_opportunity_val':open_for_opportunity_val},
      success:function(result){
        // console.log(result);
        var count = result.length;
        if(count > 0){
            for(var i=0; i < count; i++){
                tbody+=`<tr>`;
                if(result[i].image != ''){
                    tbody+=`<td><div class="m-0 talent_container"><a href="https://www.sociocharge.com/profile/${result[i].cust_name.replace(/ /g, "-")}-${result[i].id}"><img class="talent_img" src="https://www.sociocharge.com/${result[i].image}" alt=""></a></div></td>`;
                }else{
                    tbody+=`<td><div class="m-0 talent_container"><a href="https://www.sociocharge.com/profile/${result[i].cust_name.replace(/ /g, "-")}-${result[i].id}"><img class="talent_img" src="https://www.sociocharge.com/img/dummy-user.png" alt=""></a></div></td>`;
                }

                tbody+=`<td><a class="text-decoration-none text-dark" href="https://www.sociocharge.com/profile/${result[i].cust_name.replace(/ /g, "-")}-${result[i].id}"> ${result[i].cust_name}</a></td>`;  
                tbody+=`<td>${result[i].chargeups}</td>`;  
                tbody+=`<td><center>`;
                tbody+=`<a class="text-dark text-decoration-none" href="https://www.sociocharge.com/profile/${result[i].cust_name.replace(/ /g, "-")}-${result[i].id}">View Profile</a>`;

                if(userType == "brand"){

                    tbody+=` |`;
                if((arrayIdOfUsersConnect.includes(result[i].id))){
                    tbody+=`<input type="hidden" id="emailInput${result[i].id}" value="${result[i].email}"><a class="text-dark text-decoration-none copyEmail" id="email${result[i].id}" dataId="${result[i].id}" dataEmail="${result[i].email}" href=""> <i class="fa fa-copy"></i> Email</a> `;
                 if(result[i].resume != '' && result[i].resume != null){
                    tbody+=`<a class="text-dark text-decoration-none" id="resume${result[i].id}" dataId="${result[i].id}" target="_blank" href="https://www.sociocharge.com/upload/resume/${result[i].resume}">| <i class="fas fa-download"></i> Resume</a>`;
                 }else{
                    tbody+=`<a class="text-dark text-decoration-none" id="resume${result[i].id}" dataId="${result[i].id}" href="#">| <i class="fa fa-times-circle"></i> Resume</a>`;
                 }
             }else{
                // console.log(((connectLimit)));
                if(parseInt(connectLimit) >= parseInt(totalUseLimit)){
                     tbody+=`<a class="text-dark text-decoration-none connect" id="connect${result[i].id}" dataId="${result[i].id}" href="">Connect</a>`;
                }else{
                     tbody+=`<a class="text-dark text-decoration-none" id="connect${result[i].id}" dataId="${result[i].id}" href="#">Your limit over</a>`;
                }

                 tbody+=`<input type="hidden" id="emailInput${result[i].id}" value="${result[i].email}"><a class="text-dark text-decoration-none copyEmail hidden" id="email${result[i].id}" dataId="${result[i].id}" dataEmail="${result[i].email}" href=""> <i class="fa fa-copy"></i> Email</a> `;
                 if(result[i].resume != '' && result[i].resume != null){
                    tbody+=`<a class="text-dark text-decoration-none hidden" id="resume${result[i].id}" dataId="${result[i].id}" target="_blank" href="https://www.sociocharge.com/upload/resume/${result[i].resume}">| <i class="fas fa-download"></i> Resume</a>`;
                 }else{
                    tbody+=`<a class="text-dark text-decoration-none hidden" id="resume${result[i].id}" dataId="${result[i].id}" href="#">| <i class="fa fa-times-circle"></i> Resume </a>`;
                 }
             }

                }

                tbody+=`</center></td></tr>`;
            }
            $('#myTable').html(tbody);
            $('#userTable').dataTable({
                "pageLength": 6,
                "retrieve": true,
                "bInfo" : false,
                "info": false,
                "lengthChange": false,
                "searching": false,
                "ordering": false,
                "deferRender": true,
                "columns": [
                    { "width": "10%" },
                    { "width": "20%" },
                    { "width": "2%" },
                    null
                    ],
                language:{"infoEmpty": "No records available",}
            });
            $("#userTable").dataTable({
                "pageLength": 6,
                "retrieve": true,
                "bInfo" : false,
                "info": false,
                "lengthChange": false,
                "searching": false,
                "ordering": false,
                "deferRender": true,
                language:{"infoEmpty": "No records available",}
            }).ajax.reload();
            $('#userTable').dataTable({
                "pageLength": 6,
                "retrieve": true,
                "bInfo" : false,
                "info": false,
                "lengthChange": false,
                "searching": false,
                "ordering": false,
                "deferRender": true,
                language:{"infoEmpty": "No records available",}
            }).draw();
        }else{
            tbody+=`<tr><td colspan="4"><center>No records available</center></td></tr>`;
            $('#myTable').html(tbody);
        }        
    }
})
 }

 $("#myCareerInput").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#lista1 label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});


function getRemainCredits(){
$.ajax({
              url:"https://www.sociocharge.com/ajax/get_remain_credit.php",
              type:"POST", 
              success:function(result){ 
                $("#remainCredit").val(result);
              }
          })
}

 $(document).on("click",".connect", function(e) { 
    e.preventDefault();
    var userId = $(this).attr('dataId');  
    var remainCr = $("#remainCredit").val(); 
    Swal.fire({
        title: "If you proceed your 1 out of remaining "+remainCr+" credit is used!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#36c6d3',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ok',
        cancelButtonText: 'cancel'
    }).then(function(result){
        if(result.value){
            $.ajax({
              url:"https://www.sociocharge.com/ajax/connect_users.php",
              type:"POST",
              data:{'userId':userId},
              success:function(result){

                if(result == 200){
                    getRemainCredits();
                    $("#connect"+userId).addClass('hidden');
            $("#email"+userId).removeClass('hidden');
            $("#resume"+userId).removeClass('hidden');
                }else{
                    Swal.fire(
        'something went wrong.',
        '',
        'error'
        )
                }

              }
          })
        }else if(result.dismiss == 'cancel'){
         // alert('cancel');
     }

 });
});


 $("#strength").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#lista2 label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});

 $("#campus").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#lista3 label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});


 $("#tools").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#listTools label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});

 $("#opportunities").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#openForOpp label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});


 $("#location").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#listLocation label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});

 $("#degree").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#lista4 label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});


 $("#skills").on("keyup", function() {
    var value = this.value.toLowerCase().trim();
    $("#listSkills label").show().filter(function() {
        return $(this).text().toLowerCase().trim().indexOf(value) == -1;
    }).hide();
});



 $(document).ready(function(){
    $(".name").on("click", function() {
        name_list = []
        $("#myTable tr").hide()
        var flag = 1
        $("input:checkbox[name=name]:checked").each(function(){
            flag = 0;
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
                if($(this).text().toLowerCase().indexOf(value) > -1)
                    $(this).show()
            });
        });
        if(flag == 1)
            $("#myTable tr").show()
    });
});


 $(document).ready(function(){
    $(".career_path label").mouseover(function(){
        $('.career_path label').css("background-color","");
        $(this).css("background-color","#EEEEEE");
    });

    $(".career_path label").mouseout(function(){
        $(this).css("background-color","#EEEEEE");
    });

});



 $(document).on("click",'.copyEmail', function(e) {
    e.preventDefault();
    id = $(this).attr("dataId"); 
    copyToClipboard(document.getElementById("emailInput"+id));
    Swal.fire(
        'Email copied.',
        '',
        'success'
        )
});
 function copyToClipboard(element) {
    var $temp = $("<input>");
    $("body").append($temp);
    $temp.val($(element).val()).select();
    document.execCommand("copy");
    $temp.remove();
}



//======================== REMOVE FILTERS =====================================//


$(document).on("click", ".removeAll", function(){
    strength_val = [];
    career_path = [];
    skills_val = [];
    campus_val = [];
    degree_val = [];
    classOf_val = [];
    tools_val = [];
    location_val = [];
    open_for_opportunity_val = [];

    $('input[type=checkbox]').each(function() {
        this.checked = false; 
    });
    get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
})

    $(document).on("click", ".clearCareer", function(){
        career_path = [];
        $('#lista1 input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })


    $(document).on("click", ".clearStrength", function(){
        strength_val = [];
        $('#lista2 input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearSkills", function(){
        skills_val = [];
        $('#listSkills input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearTools", function(){
        tools_val = [];
        $('#listTools input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearLocation", function(){
        location_val = [];
        $('#listLocation input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearCampus", function(){
        campus_val = [];
        $('#lista3 input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearDegree", function(){
        degree_val = [];
        $('#lista4 input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearClass", function(){
        classOf_val = [];
        $('#lista5 input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })

    $(document).on("click", ".clearOpp", function(){
        open_for_opportunity_val = [];
        $('#openForOpp input[type=checkbox]').each(function() {
            this.checked = false; 
        });
        get_users(career_path,strength_val,skills_val,campus_val,degree_val,classOf_val,tools_val,location_val,open_for_opportunity_val);
    })  

}); 

//======================== REMOVE FILTERS ENDS =====================================//


</script> 

</body>
</html>