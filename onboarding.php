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
    // var_dump($userdetail);
    // var_dump($_POST);
$profile_status = $userdetail->is_profile_complete;
$talent_expert_data = $userdetail->talent_expert;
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
    <!-- <link rel="stylesheet/less" type="text/css" href="less/styles.less" />         -->
        <!-- <link href="css/default.css" rel="stylesheet">
            <link href="css/home_new.css" rel="stylesheet"> -->
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
            <!--TZi Bootstrap Optional theme -->

            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

            <!-- Optional theme -->
            <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous"> -->

            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
            <link rel="stylesheet" href="http://cargocollective.com/hanken/Glacial-Indifference">
            <link rel="stylesheet" href="assets/css/custom-style.css?ver=<?php echo rand(0, 99999)?>">
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <style>
                .swal2-styled.swal2-confirm{
                    background-color: #39b54a!important;
                }
                .swal-button{
                    background-color: #39b54a!important;
                }
                .swal-button-container{
                 background-color: #39b54a!important;   
             }
             .disabled {
                pointer-events: none;
                cursor: default; 
                /* width:100%;  */
                opacity:0.9;
                background-color:#ccc; 
            }

            .select2-container{
                width: 100%!important;
            }
            .loader {
                position: fixed;
                left: 0px;
                top: 0px;
                width: 100%;
                height: 100%;
                z-index: 9999;
                background: url('img/Spinner.gif') 50% 50% no-repeat rgb(249,249,249);
                opacity: .5;
            }

            .error
            {
                color:red !important;
                font-size: 15px !important;
            }

            .form-group.required .control-label:after {
                content:"*";
                color:red;
            }

            .disabled > label{ 
                opacity:0.9;
                background-color:#ccc; 
            }
        </style>

        <style>


         a {
          color: #d91b5b;
          text-decoration: none;
          font-weight: 600;
          padding-bottom: 3px;
          -webkit-transition: all 0.2s;
          -moz-transition: all 0.2s;
          transition: all 0.2s;
      }
      a:hover {
          border-bottom: 1px solid;
      }



      /* Hide all except first fieldset */
      #msform fieldset:not(:first-of-type) {
          display: none;
      }

      #msform p {
          color: #8b9ab0;
          font-size: 12px;
      }
/* Progressbar */
#progressbar {
  margin-bottom: 30px;
  overflow: hidden;
  /*CSS counters to number the steps*/
  counter-reset: step;
}
#progressbar li {
  list-style-type: none;
  color: #8b9ab0;
  text-transform: uppercase;
  font-size: 9px;
  width: 12%;
  float: left;
  position: relative;
  text-align: center;
}
#progressbar li.active {
  color: #d91b5b;
}
#progressbar li:before {
  content: counter(step);
  counter-increment: step;
  width: 20px;
  line-height: 20px;
  display: block;
  font-size: 10px;
  color: #333;
  background: white;
  border-radius: 3em;
  margin: 0 auto 5px auto;
  text-align: center;
}

/* Progressbar connectors */
#progressbar li:after {
  content: '';
  width: 100%;
  height: 2px;
  background: white;
  position: absolute;
  left: -50%;
  top: 9px;
  z-index: -1;
}
#progressbar li:first-child:after {
  /* connector not needed before the first step */
  content: none; 
}

/* Marking active/completed steps green */
/*The number of the step and the connector before it = green*/
#progressbar li.active:before,  #progressbar li.active:after{
  background: #d91b5b;
  color: white;
}
	/* css for
	

	.terms_text a:hover {
		text-decoration:none !important;
	}

	/* Footer */


    #myBar {
        width: 1%;
        height: 14px;
        background-color: #33CC00;
        border-radius: 5px;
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


    #myProgress {
      width: calc(100% - 97px);
      background-color: #ddd;
      border-radius: 5px;
      margin: 10px auto;
      margin-bottom: 10px;
  }

  .camp_institute{
        float: right!important;
    }

  @media(max-width: 664px){
    .camp_institute{
        float: left!important;
    }
    #mobPaddingWrapper{
        padding-left: 0!important;
        padding-right: 0!important;
    }
    .socio-text{
        font-size: 26px!important;
    }
  }

</style>

</head>
<body>

    <div class="main-container">
        <div class="container wrapper" style="height:650px" id="mobPaddingWrapper">

            <!-- <div class="row">
                <div class="col-md-12 p-0 mb-4">
                    <div class="progress-bar">
                        <div class="step"> 
                            <div class="bullet">
                                <span>1</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step" id="top-page">
                            <div class="bullet">
                                <span>2</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>3</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>4</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>5</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>6</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step"> 
                            <div class="bullet">
                                <span>7</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>8</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>9</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        - <div class="step">
                            <div class="bullet">
                                <span>10</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>11</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>12</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">
                            <div class="bullet">
                                <span>13</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">  
                            <div class="bullet">
                                <span>14</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div>
                        <div class="step">  
                            <div class="bullet">
                                <span>15</span>
                            </div>
                            <div class="check fa fa-check"></div>
                        </div> --

                    </div>

                </div>
            </div> -->
            
            <div class="row">
                <div class="col-md-12">
                    <!-- <ul id="progressbar">
                        <li class="active">Step One</li>
                        <li>Step Two</li>
                        <li>Step Three</li>
                        <li>Step  Four</li>
                        <li>Step Five</li>
                        <li>Step Nine</li>
                        <li>Step Eieght</li>
                        <li>Final Step</li>
                    </ul> -->
                    <div class="mb-3 d-none" id="myProgress">
                        <div id="myBar"></div>
                    </div>
                </div>
                
            </div>
            
                <div class="form-outer">
                    <form id="msform" class="form-horizontal form" method="POST" action="" enctype="multipart/form-data">

                        <fieldset id="step1" class="page slide-page">
                            <div class="container w-100" style="height:455px;background-color:#F5F5F5;">
                            <div class="row">
                                    <div class="col-md-12 text-center">
                                        <h2 class="head-title text-dark">Choose your role</h2>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="talent" class="w-100">
                                            <div class="card-outer bg-white card-outer-bg <?php if($userdetail->talent_expert == "talent") echo 'active-card"';?>">
                                                <div class="card-inner card-inner-bg <?php if($userdetail->talent_expert == "talent") echo 'card-inner-bg-2';?>">
                                                    <h4 class="card-title text-dark">Student/Early stage professional</h4>
                                                    <p class="card-text fs-7">Your experience is personalised to supercharge your career building activities and find jobs.</p>
                                                    <input class="d-none" id="talent" type="radio" name="user_type" value="talent" <?php if($userdetail->talent_expert == "talent") echo 'checked="checked"';?> required>
                                                </div>
                                            </div>
                                        </label> 
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="Expert" class="w-100">
                                            <div class="card-outer bg-white card-outer-bg <?php if($userdetail->talent_expert == "expert") echo 'active-card';?>">
                                                <div class="card-inner card-inner-bg <?php if($userdetail->talent_expert == "expert") echo 'card-inner-bg-2';?>">
                                                    <h4 class="card-title text-dark">Mentor/Expert.</h4>
                                                    <p class="card-text fs-7">Your experience is personalised to allow for your thought leadership and skills to be mentioned and rewarded on the platform</p>
                                                    <input class="d-none" id="Expert" type="radio" name="user_type" value="expert" <?php if($userdetail->talent_expert == "expert") echo 'checked="checked"';?> required>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                <!-- <div class="col-md-6 mb-3">
                                    <label for="talent">
                                        <div class="card-outer card-outer-bg <?php #if($userdetail->talent_expert == "talent") echo 'active-card"';?>">
                                            -- -- <img src="..." class="card-img-top" alt="..."> -- --
                                            <div class="img-section">

                                            </div>
                                            <div class="card-inner card-inner-bg <?php #if($userdetail->talent_expert == "talent") echo 'card-inner-bg-2';?>">
                                                <h4 class="card-title">An early talent.</h4>
                                                <p class="card-text fs-7">(I want to start kickstart & build my career)</p>
                                                <input class="d-none" id="talent" type="radio" name="user_type" value="talent" <?php #if($userdetail->talent_expert == "talent") echo 'checked="checked"';?> required>
                                            </div>
                                        </div>
                                    </label> 
                                </div> -->
                                <!-- <div class="col-md-6 mb-3">
                                    <label for="Expert">
                                        <div class="card-outer  card-outer-bg <?php #if($userdetail->talent_expert == "expert") echo 'active-card';?>">
                                            -- -- <img src="..." class="card-img-top" alt="..."> -- --
                                            <div class="img-section">

                                            </div>
                                            <div class="card-inner card-inner-bg <?php #if($userdetail->talent_expert == "expert") echo 'card-inner-bg-2';?>">
                                                <h4 class="card-title">A Mentor/Expert.</h4>
                                                <p class="card-text fs-7">(I want to help early talent in thier career journey)</p>
                                                <input class="d-none" id="Expert" type="radio" name="user_type" value="expert" <?php #if($userdetail->talent_expert == "expert") echo 'checked="checked"';?> required>
                                            </div>
                                        </div>
                                    </label>
                                </div> -->
                            

                            </div>
                            </div>
                            <div class="col-md-12 text-center margin-1">
                                <div class="field btns mx-auto">
                                    <button class="firstNext next"  data-val="10" id="stepone" type="button" name="next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div>
                            </div>
                        </fieldset>

                    <fieldset id="step2" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <h2 class="socio-text"> Welcome to Socio<span class="socio-text-2">charge</span>!  </h2>
                                </div>
                                <div class="col-md-12 text-center">
                                    <h4 class="mt-0"> It is easy to get started. </h4>
                                </div>
                                <div class="col-md-12 text-center">
                                    <h2 class="socio-text">Your short bio</h2>
                                </div>

                                <div class="col-md-12">
                                    <div class="field-group">
                                        <label class="m-0 fs-7 float-left" id="shortBio">Ex: First year MBA student at IIM Indore currently looking for internship in management consulting in winter 2023.</label>
                                        <input id="challenge_title_msg" type="text" name="short_bio" class="input-field" minlength="1" value="<?php echo $userdetail->short_bio;?>" maxlength="130" >
                                        <span class="mt-1 float-right remain"> <span id="chalTitleMsg">130</span> <!---characters remaining ---></span>
                                    </div>
                                </div>
                                 
                            </div>
                        </div>
                        
                        <div class="col-md-12 text-center my-4">
                            <div class="row">
                                <div class="col-xs-6 col-sm-6 col-md-6">
                                    <div class="field btns mx-auto">
                                        <button class="prev-1 prev" type="button" data-val="10" name="previous" id="previous1" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                                <!-- <input class="previous action-button" value="Previous" /> -->
                                    </div>
                                </div>
                                <div class="col-xs-6 col-sm-6 col-md-6">
                                    <div class="field btns mx-auto">
                                        <button class="next-1 next" type="button"  data-val="20" id="steptwo" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                                <!-- Next <i class="bi bi-box-arrow-right"></i></input> -->

                                                <!-- <input style="float:right;"   class="next action-button" value="Next" /> -->
                                    </div>
                                </div> 
                            </div>
                                    <!-- <div class="field btns mx-auto">
                                        <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                    </div> --> 

                            <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center my-2">
                                <button class="col-md-12 col-xs-12 action-button-skip "  style="width:100% !important; text-align:center;"   id="skiptwo" >  Skip For Now</button>
                            </div> 

                        </div>
                    </fieldset>

                <fieldset id="step3" class="page">
                    <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h2 class="head-title">Your academics </h2>
                            </div>
                            <div class="col-md-6 mt-2 mb-3">
                                <div class="m-0" style="width:100%;">
                                    <label for="degree" class="m-0 float-left">Recent Degree</label>
                                    <select class="input-field" id="degree" name="degree" >
                                        <?php $objDropdown->listAllCourseCategory( $userdetail->degree,'Select Degree');?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2 mb-3">   
                                <div class="m-0" style="width:100%;">
                                    <label for="major" class="m-0 float-left">Major</label>
                                    <select class="input-field" id="majorDegree" name="major" >
                                     <option value="<?php echo $userdetail->major_degree;?>"><?php echo $objFunction->majorDegreeNameById($userdetail->major_degree);?></option>
                                 </select>
                             </div>                        
                         </div>
                         <div class="col-md-12 mb-5">
                            <div class="m-0">
                                <label for="campus" class="m-0 float-left">Recent Campus</label>
                                <select  class="input-field campus" name="campus" id="campusJob">
                                    <?php $objDropdown->listAllCampus( $userdetail->campus,'Select campus');?>
                                </select>
                            </div>    
                        </div>

                        <div class="col-md-12 mb-5 hidden" id="otherCamp">
                            <div class="m-0">
                                <label for="campus" class="m-0 float-left">Other Campus </label>
                                <span class="camp_institute" style="font-size:10px;"> (Ex: Institute of Management and Research</span>
                                 <input id="other_campus" type="text" name="other_campus" class="input-field" value="" placeholder="Please write full name of your campus">
                            </div>    
                        </div>

                        <div class="col-md-5 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="m-0 float-left">Class of</label> 
                            </div>
                            <div class="d-flex align-items-center class_of_year" style="overflow-x: scroll;overflow-y: hidden;max-width: 700px;">

                                <select class="input-field" name="class_of" id="class_of">
                                        <!-- <option value="">2020</option>
                                        <option value="">2021</option>
                                        <option value="">2022</option>
                                        <option value="">2023</option>
                                        <option value="">2024</option>
                                        <option value="">2025</option>
                                        <option value="">2026</option>
                                        <option value="">2027</option>
                                        <option value="">2028</option>
                                        <option value="">2029</option>
                                        <option value="">2030</option>
                                        <option value="">2031</option>
                                        <option value="">2032</option>
                                        <option value="">2033</option>
                                        <option value="">2034</option>
                                        <option value="">2035</option>
                                        <option value="">2036</option>
                                        <option value="">2037</option>
                                        <option value="">2038</option>
                                        <option value="">2039</option>
                                        <option value="">2040</option> -->
                                    </select>

                                    <?php
                                        #for($i=2020; $i<2040; $i++){
                                    ?>
                                        <!-- <div class="year">
                                            <label for="year" class="input-field-date mb-1 mr-1"><?php #echo $i; ?></label>
                                            <input class="float-left d-none" name="year" id="<?php #echo $i; ?>" type="checkbox" value="">
                                        </div> -->

                                        <?php #} ?>
                                    <!-- <label for="2020" class="input-field-date float-left mb-1 mr-1">2020</label>
                                    <input class="float-left d-none" id="2020" type="checkbox" value="">

                                    <label for="2021" class="input-field-date float-left mb-1 mr-1">2021</label>
                                    <input class="float-left d-none" id="2021" type="checkbox" value="">

                                    <label for="2022" class="input-field-date float-left mb-1 mr-1">2022</label>
                                    <input class="float-left d-none" id="2022" type="checkbox" value="">

                                    <label for="2023" class="input-field-date float-left mb-1 mr-1">2023</label>
                                    <input class="float-left d-none" id="2023" type="checkbox" value="">

                                    <label for="2024" class="input-field-date float-left mb-1 mr-1">2024</label>
                                    <input class="float-left d-none" id="2024" type="checkbox" value="">

                                    <label for="2025" class="input-field-date float-left mb-1 mr-1">2025</label>
                                    <input class="float-left d-none" id="2025" type="checkbox" value="">

                                    <label for="2026" class="input-field-date float-left mb-1 mr-1 selected">2026</label>
                                    <input class="float-left d-none" id="2026" type="checkbox" value="">

                                    <label for="2027" class="input-field-date float-left mb-1 mr-1">2027</label>
                                    <input class="float-left d-none" id="2027" type="checkbox" value="">

                                    <label for="2028" class="input-field-date float-left mb-1 mr-1">2028</label>
                                    <input class="float-left d-none" id="2028" type="checkbox" value=""> -->
                                    
                                </div>
                            </div>
                            <div class="col-md-7 mb-3">
                                <div class="m-0 d-flex justify-content-between">
                                    <label class="m-0">Email provided by your campus (.edu) </label>
                                    <p class="m-0" style="font-size:10px;">Optional</p>
                                </div>    
                                <input type="email" class="input-field"  id="campEmail" placeolder="xxxxxxxxxxxxxxx.edu" value="<?php echo $userdetail->campus_email;?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center my-4">
                        <div class="row">
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="field btns mx-auto">
                                    <button class="prev-1 prev" type="button" data-val="20" name="previous" id="previous2" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="field btns mx-auto">
                                            <!-- <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button> -->
                                    <button class="next-1 next" data-val="30" type="button" id="stepthree" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                    </div>
                    
                </fieldset>
                <fiedset id="step4" class="page">
                    <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <h2 class="head-title text-dark">Your work preferences</h2>   
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 text-center">
                                        <h4 class="m-0">Type?</h4>
                                    </div> 
                                    <div class="col-sm-4 col-md-4 ">
                                        <label for="internship" id="internshipLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->job_type == "1") echo 'selected2';?>">
                                            <p class="m-0">Internship</p>  
                                        </label>
                                        <input class="m-0 d-none jobType" id="internship" type="radio" name="job_type" value="1" <?php if($userdetail->job_type == "1") echo 'checked="checked"';?> required>

                                    </div>
                                    <div class="col-sm-4 col-md-4 ">

                                        <label for="job" id="jobLabel" class="input-field-1  d-flex justify-content-center align-items-center<?php if($userdetail->job_type == "2") echo 'selected2';?>">
                                            <p class="m-0">Job</p>  
                                        </label>
                                        <input class="m-0 d-none jobType" id="job" type="radio" name="job_type" value="2" <?php if($userdetail->job_type == "2") echo 'checked="checked"';?> required>
                                        
                                    </div>
                                    <div class="col-sm-4 col-md-4">

                                        <label for="both" id="bothJobLabelTemp" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->job_type == "3") echo 'selected2';?>">
                                            <p class="m-0">Both</p>  
                                        </label>
                                        <input  class="m-0 d-none jobType" id="both" type="radio" name="job_type" value="3" <?php if($userdetail->job_type == "3") echo 'checked="checked"';?> required>

                                    </div>  
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 text-center">
                                        <h4 class="m-0">Time commitment?</h4>
                                    </div> 
                                    <div class="col-sm-4 col-md-4">
                                        <label for="fulltime" id="fulltimeLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->time_cemmitment == "1") echo 'selected2';?>">
                                          <p class="m-0">Full time</p>  
                                      </label>
                                      <input class="m-0 d-none timeCommitment" id="fulltime" type="radio" name="time" value="1" <?php if($userdetail->time_cemmitment == "1") echo 'checked="checked"';?> required>
                                  </div>
                                  <div class="col-sm-4 col-md-4">
                                    <label for="parttime" id="parttimeLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->time_cemmitment == "2") echo 'selected2';?>">
                                      <p class="m-0">Part time</p>  
                                  </label>
                                  <input class="m-0 d-none timeCommitment" id="parttime" type="radio" name="time" value="2" <?php if($userdetail->time_cemmitment == "2") echo 'checked="checked"';?> required>
                                </div>
                                <div class="col-sm-4 col-md-4">
                                    <label for="bothtime" id="bothLabelTemp" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->time_cemmitment == "3") echo 'selected2';?>">
                                    <p class="m-0">Both</p>  
                                    </label>
                                    <input  class="m-0 d-none timeCommitment" id="bothtime" type="radio" name="time" value="3" <?php if($userdetail->time_cemmitment == "3") echo 'checked="checked"';?> required>
                                </div>  
                            </div>
                        </div>

                  <div class="col-md-12 mb-3">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 text-center">
                            <h4 class="m-0">Mode?</h4>
                        </div> 
                        <div class="col-sm-4 col-md-4">
                            <label for="wfh" id="wfhLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->mode == "1") echo 'selected2';?>">
                              <p class="m-0">WFH</p>  
                          </label>
                          <input class="m-0 d-none mode" id="wfh" type="radio" name="mode" value="1" <?php if($userdetail->mode == "1") echo 'checked="checked"';?> required>
                      </div>
                      <div class="col-sm-4 col-md-4">
                        <label for="onsite" id="onsiteLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->mode == "2") echo 'selected2';?>">
                          <p class="m-0">Onsite</p>  
                      </label>
                      <input class="m-0 d-none mode" id="onsite" type="radio" name="mode" value="2" <?php if($userdetail->mode == "2") echo 'checked="checked"';?> required>
                  </div>
                  <div class="col-sm-4 col-md-4">
                    <label for="hybrid" id="hybridLabel" class="input-field-1 d-flex justify-content-center align-items-center <?php if($userdetail->mode == "3") echo 'selected2';?>">
                        <p class="m-0">Hybrid</p>  
                    </label>
                    <input  class="m-0 d-none mode" id="hybrid" type="radio" name="mode" value="3" <?php if($userdetail->mode == "3") echo 'checked="checked"';?> required>
                </div>  
            </div>
        </div>
        <div class="col-md-12 mb-3">
            <div class="row">
                <div class="col-sm-12 col-md-12 text-left">
                    <h4 class="m-0">Location?</h4>
                </div> 
                <div class="col-sm-4 col-md-4 text-center">
                    <select class="m-0 input-field state" id="location_state" name="location_state[]" multiple>
                        <?php $objDropdown->listAllCity($userdetail->job_city,'','Select city');?>
                    </select>
                    <p class="mt-1">Optional</p>
                </div>
                <div class="col-sm-4 col-md-4 text-left mb-3">
                    <p class="m-0">Are you currently open to work opportunities?</p>
                </div>
                <div class="col-sm-4 col-md-4">
                    <label class="switch">
                        <input type="checkbox" id="open_work" name="open_work" value="1" checked>
                        <span class="slider round d-flex justify-content-between align-items-center">
                            <span style="margin-left: 7px;">Yes</span><span style="margin-right: 6px;">No</span>
                        </span>
                    </label>
                </div>  
            </div>
        </div>
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12 mb-1">
                    <p class="title-2 text-center m-0">When can you start?</p>   
                </div>
                <div class="col-sm-12 col-md-12 mb-3">
                    <div class="dates">
                        <div class="col-xs-12 col-sm-4 col-md-4 mb-3">
                            <!-- <input class="input-field" name="month" type="text" placeholder="Month" required> -->
                            <select name="start_month" id="start_month" style="width: 100%;" class="input-field">
                                <option value=''>--Select Month--</option>
                                <option value='Janaury' <?php if($userdetail->start_month == "Janaury"){ echo "selected"; }?>>Janaury</option>
                                <option value='February' <?php if($userdetail->start_month == "February"){ echo "selected"; }?>>February</option>
                                <option value='March' <?php if($userdetail->start_month == "March"){ echo "selected"; }?>>March</option>
                                <option value='April' <?php if($userdetail->start_month == "April"){ echo "selected"; }?>>April</option>
                                <option value='May' <?php if($userdetail->start_month == "May"){ echo "selected"; }?>>May</option>
                                <option value='June' <?php if($userdetail->start_month == "June"){ echo "selected"; }?>>June</option>
                                <option value='July' <?php if($userdetail->start_month == "July"){ echo "selected"; }?>>July</option>
                                <option value='August' <?php if($userdetail->start_month == "August"){ echo "selected"; }?>>August</option>
                                <option value='September' <?php if($userdetail->start_month == "September"){ echo "selected"; }?>>September</option>
                                <option value='October' <?php if($userdetail->start_month == "October"){ echo "selected"; }?>>October</option>
                                <option value='November' <?php if($userdetail->start_month == "November"){ echo "selected"; }?>>November</option>
                                <option value='December' <?php if($userdetail->start_month == "December"){ echo "selected"; }?>>December</option>
                            </select> 
                        </div>
                        <div class="col-xs-12 col-sm-4 col-md-4 mb-3">
                            <!-- <input class="input-field" name="year" type="text" placeholder="Year" required> -->
                            <select id='when_start_year' name="start_year" style="width: 100%;" class="input-field form-control">
                            </select> 
                        </div>
                                            <!-- <div class="col-md-4 text-center">
                                                <p class="mt-5">Optional</p>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- =============== first row ends ================== -->

                    </div>  <!-- =============== container ends ================== -->

                            <div class="col-md-12 text-center my-4">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev" type="button" data-val="30" name="previous" id="previous3" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="next-1 next" type="button" data-val="40" id="stepfour" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                        
                    </fiedset>

                    <!-- <div class="page">
                        <div class="row">
                            <div class="col-md-12 mt-2">
                                <div class="row">
                                    <div class="col-md-12 mb-1">
                                        <p class="title-2 text-center m-0">When can you start?</p>   
                                    </div>
                                    <div class="col-sm-12 col-md-12 mb-3">
                                        <div class="d-flex justify-content-center">
                                            <div class="col-md-4">
                                                <input class="input-field" type="text" placeholder="Month">
                                            </div>
                                            <div class="col-md-4">
                                                <input class="input-field" type="text" placeholder="Year">
                                            </div>
                                            -- <div class="col-md-4 text-center">
                                                <p class="mt-5">Optional</p>
                                            </div> --
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 text-center margin-2">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                -- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> --
                            </div>
                        </div>
                    </div> -->

                    <fieldset id="step5" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                       <div class="row">
                        <div class="col-sm-12 col-md-12 text-center">
                            <h2 class="mt-2 mb-3 text-dark">Your north star (Career Path)</h2>

                            <h4 class="m-0 text-dark ">Select1</h4>
                            <p class='my-1 title-1 text-dark'>(You can edit later)</p>
                        </div> 
                        <?php 
                        if(!empty($userdetail->career_path)){
                            $career_path_length = count(explode(',',$userdetail->career_path));
                        }else{
                            $career_path_length = 0;
                        }
                        $objDropdown->listAllOnboardingCategory($userdetail->career_path,'skill','Select Degree');?>
                          <!---- <div class="col-sm-4 col-md-4">
                                <a class="select_multiple">
                                    <label for="pr" class="input-field-1 df d-flex justify-content-center align-items-center">
                                        <p class="m-0">Marketing & PR</p>  
                                    </label>
                                    <input class="m-0 d-none" id="pr" type="checkbox" name="type" value="">
                                </a>
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <a class="select_multiple">
                                    <label for="brand" class="input-field-1 df d-flex justify-content-center align-items-center">
                                        <p class="m-0">Branding</p>  
                                    </label>
                                    <input class="m-0 d-none" id="brand" type="checkbox" name="type" value="">
                                </a>
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <a class="select_multiple">
                                    <label for="bd" class="input-field-1 df d-flex justify-content-center align-items-center">
                                        <p class="m-0">Sales & BD</p>  
                                    </label>
                                    <input class="m-0 d-none" id="bd" type="checkbox" name="type" value="">
                                </a>
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <a class="select_multiple">
                                    <label for="Strategy" class="input-field-1 df d-flex justify-content-center align-items-center">
                                        <p class="m-0">Strategy</p>  
                                    </label>
                                    <input class="m-0 d-none" id="Strategy" type="checkbox" name="type" value="">
                                </a>
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="Operations" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Operations</p>  
                                </label>
                                <input class="m-0 d-none" id="Operations" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="hr" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">HR</p>  
                                </label>
                                <input class="m-0 d-none" id="hr" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="design" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Design</p>  
                                </label>
                                <input class="m-0 d-none" id="design" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="product" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Product Management</p>  
                                </label>
                                <input class="m-0 d-none" id="product" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="finance" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Finance</p>  
                                </label>
                                <input class="m-0 d-none" id="finance" type="checkbox" name="type" value="">
                           </div>

                           <div class="col-sm-4 col-md-4">
                                <label for="account" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Accounts</p>  
                                </label>
                                <input class="m-0 d-none" id="account" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="teaching" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Teaching</p>  
                                </label>
                                <input class="m-0 d-none" id="teaching" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="consulting" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Consulting</p>  
                                </label>
                                <input class="m-0 d-none" id="consulting" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="entre" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Entrepreneurship</p>  
                                </label>
                                <input class="m-0 d-none" id="entre" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="core" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Core engineering</p>  
                                </label>
                                <input class="m-0 d-none" id="core" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="support" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Customer support</p>  
                                </label>
                                <input class="m-0 d-none" id="support" type="checkbox" name="type" value="">
                           </div>

                           <div class="col-sm-4 col-md-4">
                                <label for="science" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Data Science</p>  
                                </label>
                                <input class="m-0 d-none" id="science" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="analysis" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Data analysis</p>  
                                </label>
                                <input class="m-0 d-none" id="analysis" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="blockchain" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Block Chain</p>  
                                </label>
                                <input class="m-0 d-none" id="blockchain" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="ai" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">AI/ML</p>  
                                </label>
                                <input class="m-0 d-none" id="ai" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="research" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Research</p>  
                                </label>
                                <input class="m-0 d-none" id="research" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="operation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Operation Research</p>  
                                </label>
                                <input class="m-0 d-none" id="operation" type="checkbox" name="type" value="">
                           </div>


                            <div class="col-sm-4 col-md-4">
                                <label for="meta" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Metaverse</p>  
                                </label>
                                <input class="m-0 d-none" id="meta" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="business" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Business analysis</p>  
                                </label>
                                <input class="m-0 d-none" id="business" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="security" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Cyber security</p>  
                                </label>
                                <input class="m-0 d-none" id="security" type="checkbox" name="type" value="">
                           </div>
                           

                           <div class="col-sm-4 col-md-4">
                                <label for="admin" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Administration</p>  
                                </label>
                                <input class="m-0 d-none" id="admin" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="management" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Project Management</p>  
                                </label>
                                <input class="m-0 d-none" id="management" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="software" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Software & IT Services</p>  
                                </label>
                                <input class="m-0 d-none" id="software" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="game" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Gaming</p>  
                                </label>
                                <input class="m-0 d-none" id="game" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="creation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Content creation</p>  
                                </label>
                                <input class="m-0 d-none" id="creation" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="others" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Others</p>  
                                </label>
                                <input class="m-0 d-none" id="others" type="checkbox" name="type" value="">
                            </div> -->

                        </div>
                        </div>

                            <div class="col-md-12 text-center my-4">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 ">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev" data-val="40" type="button" name="previous" id="previous4" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <!-- <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button> -->
                                            <button class="next-1 next" type="button" id="stepfive" data-val="50" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                        
                    </fieldset>

                    <!-- <div class="page">
                        <div class="row my-4">

                            <div class="col-sm-4 col-md-4">
                                <label for="science" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Data Science</p>  
                                </label>
                                <input class="m-0 d-none" id="science" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="analysis" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Data analysis</p>  
                                </label>
                                <input class="m-0 d-none" id="analysis" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="blockchain" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Block Chain</p>  
                                </label>
                                <input class="m-0 d-none" id="blockchain" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="ai" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">AI/ML</p>  
                                </label>
                                <input class="m-0 d-none" id="ai" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="research" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Research</p>  
                                </label>
                                <input class="m-0 d-none" id="research" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="operation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Operation Research</p>  
                                </label>
                                <input class="m-0 d-none" id="operation" type="checkbox" name="type" value="">
                           </div>


                            <div class="col-sm-4 col-md-4">
                                <label for="meta" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Metaverse</p>  
                                </label>
                                <input class="m-0 d-none" id="meta" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="business" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Business analysis</p>  
                                </label>
                                <input class="m-0 d-none" id="business" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="security" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Cyber security</p>  
                                </label>
                                <input class="m-0 d-none" id="security" type="checkbox" name="type" value="">
                           </div>
                           

                           <div class="col-sm-4 col-md-4">
                                <label for="admin" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Administration</p>  
                                </label>
                                <input class="m-0 d-none" id="admin" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="management" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Project Management</p>  
                                </label>
                                <input class="m-0 d-none" id="management" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="software" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Software & IT Services</p>  
                                </label>
                                <input class="m-0 d-none" id="software" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="game" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Gaming</p>  
                                </label>
                                <input class="m-0 d-none" id="game" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="creation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Content creation</p>  
                                </label>
                                <input class="m-0 d-none" id="creation" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="others" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Others</p>  
                                </label>
                                <input class="m-0 d-none" id="others" type="checkbox" name="type" value="">
                           </div>
                          


                            <div class="col-md-12 text-center margin-2">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                -- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> --
                            </div>
                        </div>
                    </div> -->

                    <fieldset id="step6" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                        <div class="row">

                            <div class="col-md-12 text-center">
                                <h2 class="m-0 text-dark">Your preferred industries</h2>
                                <p class="mt-1 text-dark">Select 1-3 (you can change later)</p>
                            </div>
                            <?php 
                            if(!empty($userdetail->job_industry)){
                                $job_industry_length = count(explode(',',$userdetail->job_industry));
                            }else{
                                $job_industry_length = 0;
                            }
                            $objDropdown->listAllOnboardingCategory($userdetail->job_industry,'brand','Select industry');?>
                            <!-- <div class="col-sm-4 col-md-4">
                                <label for="agri" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Agriculture</p>  
                                </label>
                                <input class="m-0 d-none" id="agri" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="art" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Arts</p>  
                                </label>
                                <input class="m-0 d-none" id="art" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="construct" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Construction</p>  
                                </label>
                                <input class="m-0 d-none" id="construct" type="checkbox" name="type" value="">
                           </div>
                           

                           <div class="col-sm-4 col-md-4">
                                <label for="goods" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Consumer goods</p>  
                                </label>
                                <input class="m-0 d-none" id="goods" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="serve" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Corporate services</p>  
                                </label>
                                <input class="m-0 d-none" id="serve" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="desig" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Design</p>  
                                </label>
                                <input class="m-0 d-none" id="desig" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="edu" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Education</p>  
                                </label>
                                <input class="m-0 d-none" id="edu" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="mining" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Energy & mining</p>  
                                </label>
                                <input class="m-0 d-none" id="mining" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="entertainment" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Entertainment</p>  
                                </label>
                                <input class="m-0 d-none" id="entertainment" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="financ" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Finance</p>  
                                </label>
                                <input class="m-0 d-none" id="financ" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="network" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Hardware & networking</p>  
                                </label>
                                <input class="m-0 d-none" id="network" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="health" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Health care</p>  
                                </label>
                                <input class="m-0 d-none" id="health" type="checkbox" name="type" value="">
                           </div>
                          

                           <div class="col-sm-4 col-md-4">
                                <label for="legal" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Legal</p>  
                                </label>
                                <input class="m-0 d-none" id="legal" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="manu" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Manufacturing</p>  
                                </label>
                                <input class="m-0 d-none" id="manu" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="media" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Media & communication</p>  
                                </label>
                                <input class="m-0 d-none" id="media" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="profit" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Non profits</p>  
                                </label>
                                <input class="m-0 d-none" id="agri" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="pub" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Pub ad</p>  
                                </label>
                                <input class="m-0 d-none" id="pub" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="safety" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Public safety</p>  
                                </label>
                                <input class="m-0 d-none" id="safety" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="estate" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Real estate</p>  
                                </label>
                                <input class="m-0 d-none" id="estate" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="travel" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Recreation & travel</p>  
                                </label>
                                <input class="m-0 d-none" id="travel" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="retail" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Retail</p>  
                                </label>
                                <input class="m-0 d-none" id="retail" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="soft-it" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Software & IT Services</p>  
                                </label>
                                <input class="m-0 d-none" id="soft-it" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="logistics" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Transportation & logistics</p>  
                                </label>
                                <input class="m-0 d-none" id="logistics" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="fitness" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Wellness & fitness</p>  
                                </label>
                                <input class="m-0 d-none" id="fitness" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="entrep" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Entrepreneurship</p>  
                                </label>
                                <input class="m-0 d-none" id="entrep" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="develop" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Research & development</p>  
                                </label>
                                <input class="m-0 d-none" id="develop" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="Oth" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Others</p>  
                                </label>
                                <input class="m-0 d-none" id="Oth" type="checkbox" name="type" value="">
                            </div> -->
                            
                        </div>
                        </div>

                            <div class="col-md-12 text-center my-4">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev" data-val="50" type="button" name="previous" id="previous5" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="next-1 next" type="button" data-val="60" id="stepsix" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                        
                    </fieldset>

                    <!-- <div class="page">
                        <div class="row">

                            <div class="col-sm-4 col-md-4">
                                <label for="profit" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Non profits</p>  
                                </label>
                                <input class="m-0 d-none" id="agri" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="pub" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Pub ad</p>  
                                </label>
                                <input class="m-0 d-none" id="pub" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="safety" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Public safety</p>  
                                </label>
                                <input class="m-0 d-none" id="safety" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="estate" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Real estate</p>  
                                </label>
                                <input class="m-0 d-none" id="estate" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="travel" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Recreation & travel</p>  
                                </label>
                                <input class="m-0 d-none" id="travel" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="retail" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Retail</p>  
                                </label>
                                <input class="m-0 d-none" id="retail" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="soft-it" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Software & IT Services</p>  
                                </label>
                                <input class="m-0 d-none" id="soft-it" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="logistics" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Transportation & logistics</p>  
                                </label>
                                <input class="m-0 d-none" id="logistics" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="fitness" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Wellness & fitness</p>  
                                </label>
                                <input class="m-0 d-none" id="fitness" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="entrep" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Entrepreneurship</p>  
                                </label>
                                <input class="m-0 d-none" id="entrep" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="develop" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Research & development</p>  
                                </label>
                                <input class="m-0 d-none" id="develop" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="Oth" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Others</p>  
                                </label>
                                <input class="m-0 d-none" id="Oth" type="checkbox" name="type" value="">
                           </div>
                           

                            <div class="col-md-12 text-center margin-2">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                -- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> --
                            </div>
                        </div>
                    </div> -->

                    <fieldset id="step7" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                        <div class="row">

                            <div class="col-md-12 text-center">
                                <h2 class="mt-1 text-dark">Your strengths</h2>
                                <p class="mt-1 mb-2 text-dark">Select 1-3</p>
                            </div>
                            <?php 
                            if(!empty($userdetail->job_strength)){
                                $job_strength_length = count(explode(',',$userdetail->job_strength));
                            }else{
                                $job_strength_length = 0;
                            }
                            $objDropdown->listAllOnboardingStrength($userdetail->job_strength,'Select strengths');?>
                            <!-- <div class="col-sm-4 col-md-4">
                                <label for="solving" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Problem solving</p>  
                                </label>
                                <input class="m-0 d-none" id="solving" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="resilience" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Resilience</p>  
                                </label>
                                <input class="m-0 d-none" id="resilience" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="techno" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Technology design & programming</p>  
                                </label>
                                <input class="m-0 d-none" id="techno" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="critic" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Critical thinking</p>  
                                </label>
                                <input class="m-0 d-none" id="critic" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="stress" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Stress tolerance</p>  
                                </label>
                                <input class="m-0 d-none" id="recreate" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="uses" class="input-field-1 d-flex justify-content-center align-items-center selected2">
                                    <p class="m-0">Technology use</p>  
                                </label>
                                <input class="m-0 d-none" id="uses" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="creativity" class="input-field-1 d-flex justify-content-center align-items-center selected2">
                                    <p class="m-0">Creativity</p>  
                                </label>
                                <input class="m-0 d-none" id="creativity" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="communication" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Communication</p>  
                                </label>
                                <input class="m-0 d-none" id="communication" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="monitoring" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Technology monitoring & control</p>  
                                </label>
                                <input class="m-0 d-none" id="monitoring" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="reasoning" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Reasoning</p>  
                                </label>
                                <input class="m-0 d-none" id="reasoning" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="leadership" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Leadership</p>  
                                </label>
                                <input class="m-0 d-none" id="leadership" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="time_management" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Time management</p>  
                                </label>
                                <input class="m-0 d-none" id="time_management" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="ideation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Ideation</p>  
                                </label>
                                <input class="m-0 d-none" id="ideation" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="resource" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Resourcefulness</p>  
                                </label>
                                <input class="m-0 d-none" id="resource" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="persuation" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Persuation</p>  
                                </label>
                                <input class="m-0 d-none" id="persuation" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="Openness" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Openness to criticism</p>  
                                </label>
                                <input class="m-0 d-none" id="Openness" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="Conflict" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Conflict management</p>  
                                </label>
                                <input class="m-0 d-none" id="Conflict" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="communic" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Communication</p>  
                                </label>
                                <input class="m-0 d-none" id="communic" type="checkbox" name="type" value="">
                           </div>


                           <div class="col-sm-4 col-md-4">
                                <label for="decision" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Decision making</p>  
                                </label>
                                <input class="m-0 d-none" id="decision" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="organisational" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Organisational</p>  
                                </label>
                                <input class="m-0 d-none" id="organisational" type="checkbox" name="type" value="">
                           </div>
                           <div class="col-sm-4 col-md-4">
                                <label for="team_work" class="input-field-1 d-flex justify-content-center align-items-center">
                                    <p class="m-0">Team work</p>  
                                </label>
                                <input class="m-0 d-none" id="team_work" type="checkbox" name="type" value="">
                            </div> -->

                        </div>
                        </div>

                            <div class="col-md-12 text-center my-4">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev" data-val="60" type="button" name="previous" id="previous6" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6">
                                        <div class="field btns mx-auto">
                                            <button class="next-1 next" data-val="70" type="button" id="stepseven" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                        
                    </fieldset>

                    <!-- <div class="page">
                        <div class="row mt-4">
                            

                            <div class="col-md-12 text-center margin-2">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                -- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> --
                            </div>
                        </div>
                    </div> -->


                    <fieldset id="step8" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                        <div class="row">
                            <div class="col-md-12 text-center mb-3">
                                <h2 class="mt-1 mb-2 text-dark">Technology/Tools you are good at.</h2>
                                <h4 class="mt-1 text-dark">Select as many as applicable.</h4>
                            </div>

                            <div class="col-sm-6 col-md-6 mb-3">
                                <label class="float-left" for="technology" >
                                    <h4 class="m-0">Technology</h4>  
                                </label>
                                <select class="input-field skillTools" name="" id="technology" multiple>
                                    <?php $objDropdown->listAllSkill($userdetail->job_skills,'Select technology');?>
                                </select>
                            </div>

                            <div class="col-sm-6 col-md-6 mb-3">
                                <label class="float-left" for="tools" >
                                    <h4 class="m-0">Tools</h4>  
                                </label>
                                <select class="input-field skillTools" name="" id="tools" multiple>
                                   <?php $objDropdown->listAllTool($userdetail->job_tools,'Select tools');?>
                               </select>
                           </div>


                            <!-- <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                <li class="list-group-item background-none border-none"> 
                                    <label for="presentation" class="input-field-1 d-flex justify-content-center align-items-center">
                                        <h4 class="m-0">Data & presentation</h4>  
                                    </label>
                                    <input class="m-0 d-none" id="presentation" type="checkbox" name="type" value="">

                                    <ul class="list-group">
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="word" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">MS word</p>  
                                            </label>
                                            <input class="m-0 d-none" id="word" type="checkbox" name="type" value="">
                                        </li>
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="excel" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">MS XL</p>  
                                            </label>
                                            <input class="m-0 d-none" id="excel" type="checkbox" name="type" value="">
                                        </li>
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="powerpoint" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">MS PPT</p>  
                                            </label>
                                            <input class="m-0 d-none" id="powerpoint" type="checkbox" name="type" value="">
                                        </li>
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="google-docs" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">Google docs</p>  
                                            </label>
                                            <input class="m-0 d-none" id="google-docs" type="checkbox" name="type" value="">
                                        </li>
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="google-sheet" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">Google sheet</p>  
                                            </label>
                                            <input class="m-0 d-none" id="google-sheet" type="checkbox" name="type" value="">
                                        </li>
                                        <li class="list-group-item background-none border-none py-0 px-3">
                                            <label for="google-slides" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <p class="m-0">Google slides</p>  
                                            </label>
                                            <input class="m-0 d-none" id="google-slides" type="checkbox" name="type" value="">
                                        </li>
                                    </ul>

                                </li>

                                </ul>

                            </div>
                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="sales" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">Sales & marketing</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="sales" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="analytic" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Google analytics</p>  
                                                </label>
                                                <input class="m-0 d-none" id="analytic" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="planoly" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Planoly</p>  
                                                </label>
                                                <input class="m-0 d-none" id="planoly" type="checkbox" name="type" value="">
                                            </li>
                                        </ul>

                                    </li>
                                </ul>
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="organise" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">People & organisations</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="organise" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="asna" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Asna</p>  
                                                </label>
                                                <input class="m-0 d-none" id="asna" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="slack" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Slack</p>  
                                                </label>
                                                <input class="m-0 d-none" id="slack" type="checkbox" name="type" value="">
                                            </li>

                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="zendesk" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Zendesk</p>  
                                                </label>
                                                <input class="m-0 d-none" id="zendesk" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="telegram" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Telegram</p>  
                                                </label>
                                                <input class="m-0 d-none" id="telegram" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="greenhouse" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Greenhous</p>  
                                                </label>
                                                <input class="m-0 d-none" id="greenhouse" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="notion" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Notion</p>  
                                                </label>
                                                <input class="m-0 d-none" id="notion" type="checkbox" name="type" value="">
                                            </li>

                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="discord" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Discord</p>  
                                                </label>
                                                <input class="m-0 d-none" id="discord" type="checkbox" name="type" value="">
                                            </li>


                                        </ul>

                                    </li>
                                </ul>
                            </div>

                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="development" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">Data & development</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="development" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="tableau" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Tableau</p>  
                                                </label>
                                                <input class="m-0 d-none" id="tableau" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="github" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Github</p>  
                                                </label>
                                                <input class="m-0 d-none" id="github" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="studio" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Google data studio</p>  
                                                </label>
                                                <input class="m-0 d-none" id="studio" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="demo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Domo</p>  
                                                </label>
                                                <input class="m-0 d-none" id="demo" type="checkbox" name="type" value="">
                                            </li>
                                        </ul>

                                    </li>
                                </ul>
                           </div>

                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="development" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">Web3</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="development" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="tableau" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Blockchain</p>  
                                                </label>
                                                <input class="m-0 d-none" id="tableau" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="github" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">DAOs</p>  
                                                </label>
                                                <input class="m-0 d-none" id="github" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="studio" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Solana</p>  
                                                </label>
                                                <input class="m-0 d-none" id="studio" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="demo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Defi</p>  
                                                </label>
                                                <input class="m-0 d-none" id="demo" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="web3js" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Web3JS</p>  
                                                </label>
                                                <input class="m-0 d-none" id="web3js" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="etherium" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Etherium</p>  
                                                </label>
                                                <input class="m-0 d-none" id="etherium" type="checkbox" name="type" value="">
                                            </li>
                                        </ul>

                                    </li>
                                </ul>
                            </div>

                                <div class="col-sm-4 col-md-4">
                                    <ul class="list-group">
                                        <li class="list-group-item background-none border-none"> 
                                            <label for="programming" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <h4 class="m-0">Programming</h4>  
                                            </label>
                                            <input class="m-0 d-none" id="programming" type="checkbox" name="type" value="">

                                            <ul class="list-group">
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="html" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="html" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="adobe-xd" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="adobe-xd" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="jquery" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="jquery" type="checkbox" name="type" value="">
                                                </li>
                                            </ul>

                                        </li>
                                    </ul>
                                </div>

                                <div class="col-sm-6 col-md-6">
                                    <ul class="list-group Product_design">
                                        <li class="list-group-item background-none border-none"> 
                                            <label for="pro-design" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <h4 class="m-0">Product & design</h4>  
                                            </label>
                                            <input class="m-0 d-none" id="pro-design" type="checkbox" name="type" value="">

                                            <ul class="list-group">
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="html" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">HTML</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="html" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="adobe-xd" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe XD</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="adobe-xd" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="jquery" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">JQuery</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="jquery" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="react" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">React</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="react" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="indesign" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe indesign</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="indesign" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="sql" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">SQL</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="sql" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="css" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">CSS</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="css" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="illustrator" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe illustrator</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="illustrator" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="oracle" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Oracle</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="oracle" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="js" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">JS</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="js" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="premiere" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe premiere</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="premiere" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="mysql" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">MYSQL</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="mysql" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="swift" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Swift</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="swift" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="canva" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Canva</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="canva" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="mongo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">MongoDB</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="mongo" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="objective-c" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Objective-C</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="objective-c" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="figma" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Figma</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="figma" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="scratch" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Scratch</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="scratch" type="checkbox" name="type" value="">
                                                </li>

                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="rust" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Rust</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="rust" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="invision" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Invision</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="invision" type="checkbox" name="type" value="">
                                                </li>

                                            </ul>

                                        </li>
                                    </ul>
                                </div> -->
                                <div class="col-xs-6 col-sm-6 col-md-6">

                                </div>
                            </div>
                            </div>
                            <div class="col-md-12 text-center my-4">
                                    <div class="row">
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <div class="field btns mx-auto">
                                                <button class="prev-1 prev" type="button" data-val="70" name="previous" id="previous7" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <div class="field btns mx-auto">
                                                <button class="next-1 next" data-val="80" type="button" id="stepeieght" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>

                        
                    </fieldset>
                    
                    <!-- <div class="page">
                        <div class="row mt-4">
                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="development" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">Data & development</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="development" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="tableau" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Tableau</p>  
                                                </label>
                                                <input class="m-0 d-none" id="tableau" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="github" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Github</p>  
                                                </label>
                                                <input class="m-0 d-none" id="github" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="studio" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Google data studio</p>  
                                                </label>
                                                <input class="m-0 d-none" id="studio" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="demo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Domo</p>  
                                                </label>
                                                <input class="m-0 d-none" id="demo" type="checkbox" name="type" value="">
                                            </li>
                                        </ul>

                                    </li>
                                </ul>
                           </div>

                            <div class="col-sm-4 col-md-4">
                                <ul class="list-group">
                                    <li class="list-group-item background-none border-none"> 
                                        <label for="development" class="input-field-1 d-flex justify-content-center align-items-center">
                                            <h4 class="m-0">Web3</h4>  
                                        </label>
                                        <input class="m-0 d-none" id="development" type="checkbox" name="type" value="">

                                        <ul class="list-group">
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="tableau" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Blockchain</p>  
                                                </label>
                                                <input class="m-0 d-none" id="tableau" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="github" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">DAOs</p>  
                                                </label>
                                                <input class="m-0 d-none" id="github" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="studio" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Solana</p>  
                                                </label>
                                                <input class="m-0 d-none" id="studio" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="demo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Defi</p>  
                                                </label>
                                                <input class="m-0 d-none" id="demo" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="web3js" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Web3JS</p>  
                                                </label>
                                                <input class="m-0 d-none" id="web3js" type="checkbox" name="type" value="">
                                            </li>
                                            <li class="list-group-item background-none border-none py-0 px-3">
                                                <label for="etherium" class="input-field-1 d-flex justify-content-center align-items-center">
                                                    <p class="m-0">Etherium</p>  
                                                </label>
                                                <input class="m-0 d-none" id="etherium" type="checkbox" name="type" value="">
                                            </li>
                                        </ul>

                                    </li>
                                </ul>
                            </div>

                            <div class="col-sm-4 col-md-4">
                                    <ul class="list-group">
                                        <li class="list-group-item background-none border-none"> 
                                            <label for="programming" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <h4 class="m-0">Programming</h4>  
                                            </label>
                                            <input class="m-0 d-none" id="programming" type="checkbox" name="type" value="">

                                            <ul class="list-group">
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="html" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="html" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="adobe-xd" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="adobe-xd" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="jquery" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="jquery" type="checkbox" name="type" value="">
                                                </li>
                                            </ul>

                                        </li>
                                    </ul>
                                </div>

                            <div class="col-md-12 text-center margin-2">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                            <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                        <div class="field btns mx-auto">
                                        <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                -- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> --
                            </div>

                        </div>
                    </div> -->

                        <!-- <div class="page">
                            <div class="row mt-4">

                                <div class="col-sm-6 col-md-6">
                                    <ul class="list-group Product_design">
                                        <li class="list-group-item background-none border-none"> 
                                            <label for="pro-design" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <h4 class="m-0">Product & design</h4>  
                                            </label>
                                            <input class="m-0 d-none" id="pro-design" type="checkbox" name="type" value="">

                                            <ul class="list-group">
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="html" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">HTML</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="html" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="adobe-xd" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe XD</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="adobe-xd" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="jquery" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">JQuery</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="jquery" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="react" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">React</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="react" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="indesign" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe indesign</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="indesign" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="sql" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">SQL</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="sql" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="css" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">CSS</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="css" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="illustrator" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe illustrator</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="illustrator" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="oracle" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Oracle</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="oracle" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="js" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">JS</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="js" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="premiere" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Adobe premiere</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="premiere" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="mysql" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">MYSQL</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="mysql" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="swift" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Swift</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="swift" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="canva" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Canva</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="canva" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="mongo" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">MongoDB</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="mongo" type="checkbox" name="type" value="">
                                                </li>


                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="objective-c" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Objective-C</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="objective-c" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="figma" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Figma</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="figma" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="scratch" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Scratch</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="scratch" type="checkbox" name="type" value="">
                                                </li>

                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="rust" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Rust</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="rust" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="col-sm-4 col-md-4 list-group-item background-none border-none py-0 px-2">
                                                    <label for="invision" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0">Invision</p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="invision" type="checkbox" name="type" value="">
                                                </li>

                                            </ul>

                                        </li>
                                    </ul>
                                </div>

                                <div class="col-xs-6 col-sm-6 col-md-6">

                                </div>

                                -- <div class="col-sm-6 col-md-6">
                                    <ul class="list-group">
                                        <li class="list-group-item background-none border-none"> 
                                            <label for="programming" class="input-field-1 d-flex justify-content-center align-items-center">
                                                <h4 class="m-0">Programming</h4>  
                                            </label>
                                            <input class="m-0 d-none" id="programming" type="checkbox" name="type" value="">

                                            <ul class="list-group">
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="html" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="html" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="adobe-xd" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="adobe-xd" type="checkbox" name="type" value="">
                                                </li>
                                                <li class="list-group-item background-none border-none py-0 px-3">
                                                    <label for="jquery" class="input-field-1 d-flex justify-content-center align-items-center">
                                                        <p class="m-0"></p>  
                                                    </label>
                                                    <input class="m-0 d-none" id="jquery" type="checkbox" name="type" value="">
                                                </li>
                                            </ul>

                                        </li>
                                    </ul>
                                </div> --

                                


                                <div class="col-md-12 text-center margin-2">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                            <div class="field btns mx-auto">
                                                <button class="prev-1 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6 col-md-6 mb-3">
                                            <div class="field btns mx-auto">
                                            <button class="next-1 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    -- <div class="field btns  mx-auto">
                                        <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                        <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                    </div> --
                                </div>

                            </div>
                        </div> -->


                        <fieldset id="step9" class="page">
                            <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                            <div class="row">
                            <!-- <div class="col-md-12">
                                <h2  class="m-t-5 m-l-30 title-gray" style="font-weight: bolder;text-align:left;"><strong >Hello, <?php #$firstname = explode(' ',$userdetail->cust_name);  echo $firstname[0];?>!</strong></h2>
                            </div> -->

                            <div class="col-md-12 mx-auto">
                                <!-- <form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURLProfile(this)" id="participant_logo" style="display:none;"></form> -->
                                <div class="m-b-10"> 
                                    <h5 class="hidden visible-md visisble-lg" style="text-align:center;">
                                        Help us with a few details about you so that we together can 
                                        <span style="color:#33cc00;">CHARGE UP</span> 
                                        our communities for the <b>common good</b>.
                                    </h5>                        
                                </div>
                            </div>


                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                <!-- <h4 style="color: #373737;text-align:left;">Help us personalise your experience at        <b>Socio<span style="color:#33cc00;">charge.</span></b></h4>  -->
                                <h4 class="text-left"><b>Help us personalise your experience.</b></h4>
                                <hr class="m-t-20 m-b-20" >
                            </div>
                            <div class="hidden col-md-12 formInline">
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
                                    <label class="col-sm-3 control-label">Your Profession</label>
                                    <div class="col-sm-9"> 
                                     <input type="text" class="input-field-3" name="profession" value="<?php echo $userdetail->profession;?>" placeholder="Please! enter your profession. " id="profession">  
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-12 m-t-5 m-b-5 formInline">
                            <div class="form-group">
                                <label class="col-sm-3 control-label">You Stand for</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-addon">#</span>
                                        <input type="text" name="tags" id="inputor" rows="7" cols="100" value="<?php echo $userdetail->i_stand_for;?>" class="frontFormInputs form-control" placeholder="What you stand for?">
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
                                    <button class="btn btn-sm btn-secondary addToTag p-0" data-tag-value="<?php echo $standTags; ?>">
                                        <span class="p-l-10"> #<?php echo $standTags; ?></span> 
                                        <span class="insertTag"><i class="fa fa-plus"></i></span>
                                        <span  class="removeTag hidden"><i class="fa fa-times"></i></span>
                                    </button>
                                </div>
                                <?php 
                            }
                            ?> 
                        </div>


                            <!-- <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center mt-5 mb-1">
                                <div class="btn-group">
                                    <button type="button" name="previous"    class="previous hidden action-button-previous"  id="prev_profile_card" ><i class='fa fa-2x fa-angle-left'></i>  </button>
                                    <button type="button" name="next"   class="next hidden action-button-next " id="next_profile_card"  >  <i class='fa fa-2x fa-angle-right'></i></button> 
                                    <button type="button" name="submit" style="width: 150px !important;border-radius: 8px !important;padding: 8px !important;" class="btn submit  action-button-submit btn-sociocharge " id="submit_profile_card"  disabled=true>Submit</button> 
                                </div> 

                            </div> -->
                            <!-- <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center">
                                <button class="col-md-12 col-xs-12 action-button-skip" style="width:100% !important; text-align:center;" id="skip_profile_card" >  
                                Skip For Now</button>
                            </div>  -->

                            </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 text-center my-4">
                                    <div class="row">
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <div class="field btns mx-auto">
                                                <button class="prev-1 prev" type="button" data-val="80" name="previous" id="previous8" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-sm-6 col-md-6">
                                            <div class="field btns mx-auto">
                                                <button class="next-1 next" data-val="90" type="button" id="stepnine" name="next" value="Next">Next <i class="bi bi-box-arrow-right"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                       
                    </fieldset>

                    <fieldset id="step10" class="page">
                        <div class="container w-100" style="overflow-y: scroll;height:455px;background-color:#F5F5F5;">
                            <div class="loader hidden"><img src="https://www.sociocharge.com/img/Loading_icon.gif" style="position: absolute;top: 50%;left: 50%;transform: translate(-50%,-50%); opacity: 1;font-size: 14px;padding: 10px; text-align: center;"></div>
                       <!--  <div class="col-md-12">
                            <h2  class="m-t-5 m-l-30 title-gray" style="font-weight: bolder;text-align:left;"><strong >Hello, <?php #$firstname = explode(' ',$userdetail->cust_name);  echo $firstname[0];?>!</strong></h2>
                        </div> -->

                        <div class="row mr-0 m-t-10">
                            <div class="col-md-12 m-t-5 m-b-5 formInline">
                                <!-- <h4 style="color: #373737;text-align:left;">Help us personalise your experience at<b>Socio<span style="color:#33cc00;">charge.</span></b></h4>  -->
                                <h4 class="float-left"><b>Please pic upto 3 key SDGs you support.</b></h4> 
                            </div>
                            <div class="col-md-12 clear-fix" style="margin:0;padding: 0;">  
                                <center>
                                    <ul class="classUl"><?php 
                                    if(!empty($userdetail->sdg)){
                                        $sdg_length = count(explode(',',$userdetail->sdg));
                                    }else{
                                        $sdg_length = 0;
                                    }
                                    $allSdgArray = explode(',',$userdetail->sdg); echo $objFunctions->checkBoxSDGs($allSdgArray);?>
                                </ul> 
                            </center>
                                 <!-- <div class="form-group">
                                    <label class="fw-bold">Pick 3 Key SDGs you support</label><br>
                                    <select  style="width:100%;" class="form-control sdg" display_info="SDGs" name="key_sdg[]" requimultiple="multiple"><?php #$objDropdown->listAllSdg('Select SDGs');?>
                                    </select>
                                </div>  -->
                            </div> 
                        </div> 


                        <!-- <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center">
                            <div class="btn-group">
                                <button type="button" name="previous"    class="previous hidden action-button-previous"  id="prev_profile_card" ><i class='fa fa-2x fa-angle-left'></i>  </button>
                                <button type="button" name="next"   class="next hidden action-button-next " id="next_profile_card"  >  <i class='fa fa-2x fa-angle-right'></i></button> 
                                <button type="button" name="submit" style="width: 150px !important;border-radius: 8px !important;padding: 8px !important;" class="btn submit  action-button-submit btn-sociocharge " id="submit_profile_card"  disabled=true>Submit</button> 
                            </div> 
                            
                        </div> -->
                        
                       <!--  <div class="col-md-12 col-xs-12 col-sm-12  col-lg-12 text-center">
                            <button class="col-md-12 col-xs-12 action-button-skip "  style="width:100% !important; text-align:center;"   id="skip_profile_card" >  
                                Skip For Now
                            </button>
                        </div>  -->

                        </div>

                        <div class="col-md-12 text-center my-4">
                            <div class="row">
                                <div class="col-xs-6 col-sm-6 col-md-6">
                                    <div class="field btns mx-auto">
                                        <button class="prev-1 prev" type="button" data-val="90" name="previous" id="previous9" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    </div>
                                </div>
                                <div class="col-xs-6 col-sm-6 col-md-6">
                                    <div class="field btns mx-auto">
                                        <button class="next-1 next" data-val="100" type="button" id="stepten" name="next" value="Next">Submit</button>
                                    </div>
                                </div>
                            </div>
                                <!-- <div class="field btns  mx-auto">
                                    <button class="prev-2 prev"><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    <button class="next-2 next">Next <i class="bi bi-box-arrow-right"></i></button>
                                </div> -->
                            </div>
                        </fieldset>


                        <!-- <fieldset id="step11" class="page">
                            <div class="row">

                                <div class="col-md-12 mb-3">
                                    <h4 class="mb-1 text-left">Help us personalise your experience at <b>Socio<span class="socio-text-2">charge.</span></b></h4>
                                    <h4 class="m-0 light-gray text-left fw-semibold">Please let us know what you do.</h4>

                                    <hr>
                                </div>

                                <div class="col-md-12 mt-1">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-3 col-md-3 text-center mb-3">
                                            <img class="pro-img" src="https://www.sociocharge.com//fbuser/BFew8g1q.jpg" alt="">
                                            <div class="mt-5 ">
                                                <a href="#" type="button" class="btn-upload text-decoration-none">
                                                    <i class="fa fa-edit fa-lg"></i> Upload Image
                                                </a>
                                            </div>  
                                        </div>

                                        <div class="col-xs-12 col-sm-9 col-md-9 d-flex align-items-center mb-3">
                                            <div class="your-profession w-100">
                                                <label for="profession" class="float-left">Your Profession</label>
                                                <input type="text" class="input-field" name="profession" value="<?php #echo $userdetail->profession;?>" placeholder="Please! enter your profession. " id="profession">
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-12">
                                            <div class="mx-auto">
                                                <button type="submit" data-val="100" name="submit" class="m-0 title-1 btn-submit submitbutton submit mx-auto next">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-xs-12 col-sm-12 col-md-12 mb-3 text-center mt-3">
                                    <div class="field btns mx-auto"> 
                                        <button class="prev-1 prev"  type="button" data-val="80" name="previous" id="previous10" ><i class="bi bi-box-arrow-left"></i> Previous</button>
                                    </div>
                                </div> 
                        </div>
                    </fieldset>  -->

                </form>
            </div>
    </div>
</div>


<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<!-- <script src="assets/js/custom-script.js?ver=<?php #echo rand(0, 99999)?>"></script> -->
<script src="assets/js/validate.js?ver=<?php #echo rand(0, 99999)?>"></script>

<script type="text/javascript">
    var sdgLength = 0;
    var sdgLengthTemp = "<?php echo $sdg_length;?>";
    var profile_completeness = "<?php echo $profile_status; ?>";
    var talent_expert_data = "<?php echo $talent_expert_data; ?>";
    // alert(talent_expert_data);

if(talent_expert_data == "talent"){
     if(profile_completeness == 0){
        $('#step1').show(); 
    }else if(profile_completeness == 10){
        $('#step2').show(); 
        $('#step1').hide(); 
    }else if(profile_completeness == 20){
        $('#step3').show(); 
        $('#step1').hide(); 
        $('#step2').hide(); 
    }else if(profile_completeness == 30){
        $('#step4').show(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 40){
        $('#step5').show(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 50){
        $('#step6').show(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 60){
        $('#step7').show(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 70){
        $('#step8').show(); 
        $('#step7').hide(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 80){
         $('#step9').show(); 
         $('#step8').hide(); 
        $('#step7').hide(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 90){
         $('#step10').show(); 
         $('#step9').hide(); 
         $('#step8').hide(); 
        $('#step7').hide(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }
}else{
    // alert(profile_completeness);
    if(profile_completeness == 0){
        $('#step1').show(); 
    }else if(profile_completeness == 10){
        $('#step2').show(); 
        $('#step1').hide(); 
    }else if(profile_completeness == 20){
         $('#step9').show(); 
         $('#step8').hide(); 
        $('#step7').hide(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }else if(profile_completeness == 90){
         $('#step10').show(); 
         $('#step9').hide(); 
         $('#step8').hide(); 
        $('#step7').hide(); 
        $('#step6').hide(); 
        $('#step5').hide(); 
        $('#step4').hide(); 
        $('#step3').hide(); 
        $('#step1').hide(); 
        $('#step2').hide();
    }
}
    $(document).ready(function() {

        $(".select_multiple").on('click', function(){

            var $this = $(this);
            $this.find('.select_multiple > .df').toggleClass('selected2');

        });


        $('#incheck').on('click', function(e) {
            $("#termscls").prop('checked', true);
            $("#temsandconderror").hide();
            window_ht();
        });
    });

    $(function () {
       $("#postaliddiv").click(function () {
        if ($(this).is(":checked")) {
         $("#showpostaladssdiv").show();

     } else {
         $("#showpostaladssdiv").hide();
     }
 });
   });

    $(window).on('load', function () 
    {

			$("input", "#step2").addClass("ignore"); // do not validate #form2 input
			$("input", "#step3").addClass("ignore"); // do not validate #form2 input
			$("input", "#step4").addClass("ignore"); // do not validate #form2 input
			
		});


	</script> 

	<script>
     $(document).ready(function(){

       $("#stepone").click(function(){
			// alert('jfdh;iodfhasio');
        var user_type = $('input[name="user_type"]:checked').val();
            // alert(user_type);
            // return false;
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step2").removeClass("ignore");
         // alert(user_type);
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                user_type: user_type
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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

         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
            //    if(user_type == "expert"){
            //     // alert('expert'); 
            //     $('#step1').hide();
            //     $('#step4').hide();
            //     $('#step9').show(); 
            // }else if(user_type == "talent"){
            //     // alert('talent');
            //     $('#step1').hide();
            //     $('#step2').show(); 
            // }

         if(user_type == "expert"){
            $("#shortBio").html('Ex: Professional with 10+ years of experience in Product Management.');
        }else{
            $("#shortBio").html('Ex: First year MBA student at IIM Indore currently looking for internship in management consulting in winter 2023.');
        }
        $('#step1').hide();
        $('#step2').show(); 
        window.scrollTo(0, 0);

    }

});

       $("#steptwo").click(function(){
        var user_type = $('input[name="user_type"]:checked').val();
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step3").removeClass("ignore");
         var short_bio = $('#challenge_title_msg').val(); 
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                short_bio: short_bio
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         if(user_type == "expert"){
                // alert('expert'); 
            $('#step2').hide();
            $('#step4').hide();
            $('#step9').show(); 
        }else if(user_type == "talent"){
                // alert('talent');
            $('#step2').hide();
            $('#step3').show(); 
        }
        window.scrollTo(0, 0);

    }

});


       $("#skiptwo").click(function(e){
        var user_type = $('input[name="user_type"]:checked').val();
            // alert('jfdh;iodfhasio');
        e.preventDefault();
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();  

        console.log(v.form());

        if (v.form())
        {
            $("input","#step3").removeClass("ignore");
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
            if(user_type == "expert"){
                // alert('expert'); 
            $('#step2').hide();
            $('#step4').hide();
            $('#step9').show(); 
        }else if(user_type == "talent"){
                // alert('talent');
            $('#step2').hide();
            $('#step3').show(); 
        } 
         window.scrollTo(0, 0);
     }

 });

       $("#stepthree").click(function(){
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step4").removeClass("ignore");
         var degree = $('#degree').find(":selected").val();
         var majorDegree = $('#majorDegree').find(":selected").val();
         var campusJob = $('#campusJob').find(":selected").val();
         var other_campus = $('#other_campus').val();
         if(campusJob == 1974){
            if(other_campus == ''){
                swal(
                        "Please enter other campus.",
                        "",
                        'warning',

                        ) 
                return false;
            }
         }
         var class_of = $('#class_of').find(":selected").val();
         var campEmail = $('#campEmail').val();
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                degree: degree,
                majorDegree: majorDegree,
                campusJob: campusJob,
                class_of: class_of,
                other_campus: other_campus,
                campEmail: campEmail
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step3').hide();
         $('#step4').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepfour").click(function(){
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step5").removeClass("ignore");
         $("select","#step5").removeClass("ignore");
         var job_type = $('input[name="job_type"]:checked').val();
         var time = $('input[name="time"]:checked').val();
         var mode = $('input[name="mode"]:checked').val();
         var location_state = $('#location_state').find(":selected").val();
         var open_work = $('#open_work').is(":checked");
         if(open_work == true){
            open_work = 1;
        }else{
            open_work = 2;
        }
        var start_month = $('#start_month').find(":selected").val();
        var start_year = $('#when_start_year').find(":selected").val();
        $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                job_type: job_type,
                time: time,
                mode: mode,
                location_state: location_state,
                open_work: open_work,
                start_month: start_month,
                start_year: start_year
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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

        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
        $('#step4').hide();
        $('#step5').show(); 
        window.scrollTo(0, 0);

    }

});


       $("#stepfive").click(function(){
			// alert('jfdh;iodfhasio');
        var career_path = $('.career_path:checked').map(function() {return this.value;}).get().join(',');
        if(career_path == ""){
            swal(
                "Please select Career Path!",
                "",
                'warning',
                ) 
            return false;
        }
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	
           //  console.log(v.form());

        if (v.form())
        {
         $("input","#step6").removeClass("ignore");
            // alert(career_path);
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                career_path: career_path
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step5').hide();
         $('#step6').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepsix").click(function(){
			// alert('jfdh;iodfhasio');
           var industry = $('.industry:checked').map(function() {return this.value;}).get().join(',');
           if(industry == ""){
            swal(
                "Please select minimum one Industries!",
                "",
                'warning',
                ) 
            return false;
        }
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step7").removeClass("ignore");
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                industry: industry
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step6').hide();
         $('#step7').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepseven").click(function(){
			// alert('jfdh;iodfhasio');
          var job_strength = $('.job_strength:checked').map(function() {return this.value;}).get().join(',');
          if(job_strength == ""){
            swal(
                "Please select minimum one Strengths!",
                "",
                'warning',
                ) 
            return false;
        }
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step8").removeClass("ignore");
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                job_strength: job_strength
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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

         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step7').hide();
         $('#step8').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepeieght").click(function(){
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step9").removeClass("ignore");

         var technology = $('#technology option:selected').toArray().map(item => item.value).join();
         var tools = $('#tools option:selected').toArray().map(item => item.value).join();

         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                technology: technology,
                tools: tools
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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

         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step8').hide();
         $('#step9').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepnine").click(function(){
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step10").removeClass("ignore");

         var i_stand_for = $('#inputor').val();
         var profession = $('#profession').val();
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                profession: profession,
                i_stand_for: i_stand_for
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    // swal(
                    //     json.msg,
                    //     'Your Profile is complete. Now start charging up the communities.',
                    //     'success',
                    //     )
                    // .then(function() { 
                    //     location.replace("moveToDashboard.php");
                    // });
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


         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step9').hide();
         $('#step10').show(); 
         window.scrollTo(0, 0);

     }

 });

       $("#stepten").click(function(){
			// alert('jfdh;iodfhasio');
        $(this).attr('disabled',true);
        $(".loader").removeClass('hidden');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step11").removeClass("ignore");

         var sdgs = $('.sdgs:checked').map(function() {return this.value;}).get().join(',');
         $.ajax({
            type:'POST',
            url:"ajax/timeline/profile_complete.php",
            data:{
                sdgs: sdgs
            },
            success:function(data){
                    // console.log("success");
                    // console.log(data);
                    // $("#alertmsg").html(data);
                var json = $.parseJSON(data); 
                if(json.status == 1){  
                    swal(
                        json.msg,
                        'Your basic profile details are added. You can anytime edit them later.',
                        'success',
                        )
                    .then(function() { 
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

     }

 });

       $("#stepeleven").click(function(){
			// alert('jfdh;iodfhasio');
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();	

        console.log(v.form());

        if (v.form())
        {
         $("input","#step12").removeClass("ignore");

         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
         $('#step11').hide();
         $('#step12').show(); 
         window.scrollTo(0, 0);

     }

 });

            // $("#steptwelve").click(function(){
			// // alert('jfdh;iodfhasio');
			// 	current_fs = $(this).parent();
			// 	next_fs = $(this).parent().next();	

			// 	console.log(v.form());

			// 	if (v.form())
			// 	{
			// 		$("input","#step10").removeClass("ignore");

			// 		$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
			// 		$('#step9').hide();
			// 		$('#step10').show(); 
			// 		window.scrollTo(0, 0);

			// 	}

			// });



       $("#previous1").click(function()
       {

        $("input","#step2").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step2').hide();
        $('#step1').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous2").click(function()
       {

        $("input","#step3").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step3').hide();
        $('#step2').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous3").click(function()
       {

        $("input","#step3").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step4').hide();
        $('#step3').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous4").click(function()
       {

        $("input","#step4").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step5').hide();
        $('#step4').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous5").click(function()
       {

        $("input","#step5").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step6').hide();
        $('#step5').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous6").click(function()
       {

        $("input","#step6").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step7').hide();
        $('#step6').show(); 
        window.scrollTo(0, 0);
    });

       $("#previous7").click(function()
       {

        $("input","#step7").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step8').hide();
        $('#step7').show(); 
        window.scrollTo(0, 0);
    });
       $("#previous8").click(function()
       {
        var user_type = $('input[name="user_type"]:checked').val();
            // alert(user_type);
        $("input","#step8").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

        if(user_type == "expert"){
                // alert('expert'); 
            $('#step2').show();
            $('#step9').hide(); 
        }else if(user_type == "talent"){
            $('#step9').hide();
            $('#step8').show();
        }
        window.scrollTo(0, 0);
    });


       $("#previous9").click(function()
       {

        $("input","#step8").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step8').hide();
        $('#step9').show(); 
        window.scrollTo(0, 0);
    });


       $("#previous10").click(function()
       {

        $("input","#step8").addClass("ignore");

        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();

        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $('#step9').hide();
        $('#step10').show(); 
        window.scrollTo(0, 0);
    });


       $(".industry_label,.strength-label").click(function()
       {
            // alert('add');
        if($(this).hasClass("selected2")){
            $(this).removeClass("selected2");
        }else{
            $(this).addClass("selected2");
        }
    });

       $(".career_path_label").click(function()
       { 
        if($(this).hasClass("selected2")){
            $(this).removeClass("selected2");
        }else{
            $(this).addClass("selected2");
        }
    }); 
       var career_path_length = "<?php echo $career_path_length;?>";
       if(career_path_length == 1){
        $("input[name='career_path[]']:not(:checked)").parent().addClass("disabled");
    }else{
       $("input[name='career_path[]']:not(:checked)").parent().removeClass("disabled");
   }
   var careerPathLength = 0;
   $("input[name='career_path[]']").change(function(){ 
    careerPathLength = $("input[name='career_path[]']:checked").length; 
    if(careerPathLength >= 1){
        $("input[name='career_path[]']:not(:checked)").parent().addClass("disabled");
    }
    else{
        $("input[name='career_path[]']:not(:checked)").parent().removeClass("disabled");
    } 
}); 


   var job_industry_length = "<?php echo $job_industry_length;?>";
   if(job_industry_length == 3){
    $("input[name='industry[]']:not(:checked)").parent().addClass("disabled");
}else{
   $("input[name='industry[]']:not(:checked)").parent().removeClass("disabled");
}
var industryLength = 0;
$("input[name='industry[]']").change(function(){ 
    industryLength = $("input[name='industry[]']:checked").length; 
    if(industryLength >= 3){
        $("input[name='industry[]']:not(:checked)").parent().addClass("disabled");
    }
    else{
        $("input[name='industry[]']:not(:checked)").parent().removeClass("disabled");
    } 
}); 


var job_strength_length = "<?php echo $job_strength_length;?>";
if(job_strength_length == 3){
    $("input[name='job_strength[]']:not(:checked)").parent().addClass("disabled");
}else{
   $("input[name='job_strength[]']:not(:checked)").parent().removeClass("disabled");
}
var jobStrengthLength = 0;
$("input[name='job_strength[]']").change(function(){ 
    jobStrengthLength = $("input[name='job_strength[]']:checked").length; 
    if(jobStrengthLength >= 3){
        $("input[name='job_strength[]']:not(:checked)").parent().addClass("disabled");
    }
    else{
        $("input[name='job_strength[]']:not(:checked)").parent().removeClass("disabled");
    } 
}); 
			// $("#previous3").click(function()
			// {

			// 	$("input","#step3").addClass("ignore");

			// 	current_fs = $(this).parent();
			// 	previous_fs = $(this).parent().prev();

			// 	$("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
			// 	$('#step4').hide();
			// 	$('#step3').show(); 
			// 	window.scrollTo(0, 0);
			// });


		// validate form on keyup and submit
var v = jQuery("#msform").validate({
  ignore: ".ignore",	
  rules: {
    firstname: "required",
    lastname: "required",
    'career': {
        required: true
    },
    address: "required",
    mobilenumber: "required",
    email: "required",
    postalcode: "required",
    cityname: "required"
},
submitHandler: function(form) 
{ 
 var formData = new FormData(form);
					//e.preventDefault();
 $("#loadingmessage").show();
 $.ajax({
   url: "formsubmitajax.php",
   type: "POST",
   data: formData,
   contentType: false,
   cache: false,
   processData:false,
   success: function(data)
   {
    if(data == 'success')
    {
     $("#loadingmessage").hide();
     $("#sucessmsg").show();
 }
 if(data == 'error')
 {
     $("#loadingmessage").hide();
     $("#errormsg").show();
 }

},
error: function(){} 	        

});		

					//return false;  //This doesn't prevent the form from submitting.
},
highlight: function(element, errorClass) {

    window.scrollTo(0, 0);

},
unhighlight: function(element, errorClass) {
			//$(element).closest(".form-group").removeClass("has-error");
},
});

})

</script>

<script>

    $(document).ready(function(){

            // ================== CARDS STARTS  =======================//            

        var $career = $('.card-outer');

        $career.on('click', function() {
		        // e.preventDefault();
            var $this = $(this);
            $career.removeClass('active-card');
            $this.addClass('active-card');

            $career.find('.card-inner').removeClass('card-inner-bg-2');
            $(this).find('.card-inner').addClass('card-inner-bg-2');

                // if($career.hasClass("active-card")){
                //     // $('input').attr('checked', true);
                //     $('.card-inner').addClass('card-inner-bg-2');
                // }else{
                //     $('.card-outer > .card-inner .card-inner-bg-2').removeClass('card-inner-bg-2');
                //     alert('fuidfhosfho')
                // }

        });

             // ================== CARDS  ENDS  =======================//

            // ================== LIMIT INPUT FIELD  STARTS  =======================//

        var challenge_title_msg_limit = 130;

        $('#challenge_title_msg').keyup(function() {
            var len = this.value.length;
            if (len >= challenge_title_msg_limit) {
                this.value = this.value.substring(0, challenge_title_msg_limit);
                $('.remain').css("color", "red");
            }else{
                $('.remain').css("color", "");
            }
            $('#chalTitleMsg').text(challenge_title_msg_limit - len);
        });

        // ================== LIMIT INPUT FIELD  ENDS  ========================//

            //do stuff

        // ================== INPUT FIELD SELECTION STARTS  =======================//

        var $input = $('.input-field');

        $input.on('click', function() {
                // e.preventDefault();

            var $this = $(this);
            $input.removeClass('selected2');
            $this.addClass('selected2');

        });

            // ================== INPUT FIELD SELECTION ENDS  =======================//


            // ================== YEAR SELECTION STARTS  =======================//

        var $input = $('.year');

        $input.on('click', function() {
                // e.preventDefault();

            var $this = $(this);
                // $input.removeClass('selected_year');
                // $this.addClass('selected_year');
            $this.find('.input-field-date').toggleClass('selected_year');

        });

            // $('.class_of_year').mousemove(function(e){
            //     $(this).find('.input-field-date').css('transform','translateX(-'+ e.pageX + 'px)');
            // });

             // ================== YEAR SELECTION ENDS  =======================//




    })


        // =========================== WORK PREFERENCES ====================//


    $(".timeCommitment").click(function() {
        var timeCommitmentVal = $(this).val();   
            // alert(timeCommitmentVal);
        if(timeCommitmentVal == 1){
            $('#fulltimeLabel').addClass('selected2');
            $('#parttimeLabel').removeClass('selected2');
            $('#bothLabelTemp').removeClass('selected2');
        }
        if(timeCommitmentVal == 2){
            $('#fulltimeLabel').removeClass('selected2');
            $('#parttimeLabel').addClass('selected2');
            $('#bothLabelTemp').removeClass('selected2');
        }
        if(timeCommitmentVal == 3){
            $('#fulltimeLabel').removeClass('selected2');
            $('#parttimeLabel').removeClass('selected2');
            $('#bothLabelTemp').addClass('selected2');
        }
    });

    $(".jobType").click(function() {
        var jobTypeVal = $(this).val();   
        // alert(jobTypeVal);
        if(jobTypeVal == 1){
            $('#internshipLabel').addClass('selected2');
            $('#jobLabel').removeClass('selected2');
            $('#bothJobLabelTemp').removeClass('selected2');
        }
        if(jobTypeVal == 2){
            $('#internshipLabel').removeClass('selected2');
            $('#jobLabel').addClass('selected2');
            $('#bothJobLabelTemp').removeClass('selected2');
        }
        if(jobTypeVal == 3){
            $('#internshipLabel').removeClass('selected2');
            $('#jobLabel').removeClass('selected2');
            $('#bothJobLabelTemp').addClass('selected2');
        }
    });

    $(".mode").click(function() {
        var modeVal = $(this).val();   
        // alert(modeVal);
        if(modeVal == 1){
            $('#wfhLabel').addClass('selected2');
            $('#onsiteLabel').removeClass('selected2');
            $('#hybridLabel').removeClass('selected2');
        }
        if(modeVal == 2){
            $('#wfhLabel').removeClass('selected2');
            $('#onsiteLabel').addClass('selected2');
            $('#hybridLabel').removeClass('selected2');
        }
        if(modeVal == 3){
            $('#wfhLabel').removeClass('selected2');
            $('#onsiteLabel').removeClass('selected2');
            $('#hybridLabel').addClass('selected2');
        }
    });   

// ================== INPUT-FIELD-1 SELECTION STARTS  =======================//
    



   // ================== INPUT-FIELD-1 SELECTION ENDS  =======================//

    var i = 0;
    $(document).on('click','.next', function(){
        var val = $(this).attr("data-val");

        if (i == 0) {
            i = 1;
            var elem = document.getElementById("myBar");
            var width = 1;
            var id = setInterval(frame, 0);
            function frame() {
                if (width >= val) {
                    clearInterval(id);
                    i = 0;
                }
                else {
                    width++;
                    elem.style.width = width + "%";
                }
            }
        }
        $("#myProgress").removeClass('d-none');
    })

    var j = 0;
    $(document).on('click','.prev', function(){
        var val = $(this).attr("data-val");  
        if(val == 10){
            $("#myProgress").addClass('d-none');
        }else{
            $("#myProgress").removeClass('d-none');
        }
        if (j == 0) {
            j = 1;
            var elem = document.getElementById("myBar");
            var width = 1;
            var id = setInterval(frame, 0);
            function frame() {
                if (width >= val) {
                    clearInterval(id);
                    j = 0;
                }
                else {
                    width++;
                    elem.style.width = width + "%";
                }
            }
        }
    })

    // }
</script>


<!-- =============================== onboarding code ================================== -->
<script>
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

 $(".submit").click(function(){
    return false;
})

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


if(sdgLengthTemp == 3){
    $("input[name='selectSdg[]']:not(:checked)").parent().addClass("disabled");
}else{
   $("input[name='selectSdg[]']:not(:checked)").parent().removeClass("disabled");
}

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

$('#submit_profile_card').click(function(e){
    e.preventDefault();  
            // alert("Submitting details is disabled for testing onboarding flow.");
            // return false;
    $("#participant_details_form").trigger('submit');
});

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

$(document).ready(function() {
    // $('.skillTools').select2();

    $('.state').select2({
        placeholder: "Please select city upto 3"
    });

    $('#technology').select2({
        placeholder: "Please select technology"
    });

    $('#tools').select2({
        placeholder: "Please select tools"
    });

    $('#degree').select2({
        placeholder: "Please select degree"
    });

    $('#majorDegree').select2({
        placeholder: "Please select degree first"
    });

    $('.campus').select2({
        placeholder: "Please select campus"
    });
});


$(document).on("change","#campusJob",function() {
    var camp = $('#campusJob').val();
    if(camp == 1974){
        $('#otherCamp').removeClass('hidden');
    }else{
        $('#otherCamp').addClass('hidden');
    }
}); 

$(document).on("change","#degree",function() { 
    var degree = $('#degree').val();
    var major_degree = "<?php echo $userdetail->major_degree;?>";
    $("#majorDegree").html('');
    $.ajax({
      type: 'POST',
      url: 'ajax/getMajorDegree.php',
      data:{degree:degree,major_degree:major_degree},
      success: function(result) {
              // $.each(result,function(key,value){
              //     $("#city").append('<option value="'+key+'">'+value+'</option>');
              // });
        $("#majorDegree").html(result);
    }
});
});

$('#class_of').each(function() {

  var year = (new Date()).getFullYear();
  var selectClassOf = "<?php echo $userdetail->class_of;?>";
  if(selectClassOf != ''){
    var current = selectClassOf;
}else{
    var current = year;
}
year -= 10;
for (var i = 0; i < 16; i++) {
    if ((year+i) == current)
        $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
    else
        $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
}
})

$('#start_year').each(function() {

  var year = (new Date()).getFullYear();
  var selectClassOf = "<?php echo $userdetail->class_of;?>";
  // if(selectClassOf != ''){
  //   var current = selectClassOf;
  // }else{
  //   var current = year;
  // }
  var current = year;
  year -= 5;
  for (var i = 0; i < 10; i++) {
    if ((year+i) == current)
      $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
  else
      $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
}

})

$('#when_start_year').each(function() {

  var year = (new Date()).getFullYear();
  var selectClassOf = "<?php echo $userdetail->class_of;?>";
  // if(selectClassOf != ''){
  //   var current = selectClassOf;
  // }else{
  //   var current = year;
  // }
  var current = year;
  year -= 0;
  for (var i = 0; i < 5; i++) {
    if ((year+i) == current)
      $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
  else
      $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
}

})
</script>
<!-- =============================== onboarding code ends ================================== -->

</body>
</html>