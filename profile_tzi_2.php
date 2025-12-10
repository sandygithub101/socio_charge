<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objFunctions   = new Functions();
$objUiProducts = new UiProducts();

//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

// var_dump($_REQUEST['uid']);
if($_SESSION['username']=='')
    header("Location: https://www.sociocharge.com/");

if($_REQUEST['uid']!=''){
    $uid = $_REQUEST['uid'];  
    if($_REQUEST['f']=='1')
    {
        $bol = $objUsers->addFrnd($uid);
    }

    $friend = $objUsers->isYourFrnd($uid);

}
else
    $uid = $_SESSION['uid'];

$userdetail = $objUsers->getUserDetail($uid);




if($userdetail->status=='0')
{
    echo "This profile does not exist anymore. <br>";

    echo "<a href=\"http://www.sociocharge.com/\"> Go back</a>";
    die();
}




if(!empty($userdetail->uvid)){
    header("Location: https://www.sociocharge.com/");
    exit();
}
$totalcont = $objFunctions->sociobyCustomer($uid);
$totalProblemUser = $objFunctions->getTotalProblemUser($uid);
if($totalcont=='')
{
  $totalcont =0;
}

$p=8;
$cmdusr1 = $objUsers->peopleSuggestions($p);
$countOfActivity = $objUsers->getUserActivityCount($userdetail->id);

if(empty($userdetail->wallet_socios)){
    $wallBal = 0;
}else{
    $wallBal = $userdetail->wallet_socios;
}

?>
<!DOCTYPE html>
<html lang="en">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<?php include("head.php"); ?>

<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link rel="stylesheet" href="assets/css/profile_style.css?ver=<?php echo rand(0, 99999); ?>">
<style type="text/css">
    .swal2-styled.swal2-confirm{
        background-color: #39b54a!important;
    }
</style>

<body>
  <!-- added by hemant, as there was error can not find $ -->
  <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  <?php include("header_ini.php")?>

  <div class="container mt-4">       
    <!-- Middle post start-->
    <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">

      <div class="position-absolute mt-5" style="right: 38px;"> 
        <p id="copyProfile" class="d-none">https://www.sociocharge.com/profile/<?php echo str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;?></p>
        <button class="btn-url" onclick="copyToClipboard('#copyProfile')">Copy profile URL</button>
    </div>

    <div class="profile_cover" style="url(https://www.sociocharge.com/img_ini/global_citizen.png);">
        <div class="image">
            <figure> 
              <?php
              if(!empty($userdetail->image)){
                ?>
                <img src="<?php echo $userdetail->image?>" class="img-circle">
                <?php
              }else{
                ?>
                <img src="/fbuser/vi_121.png" class="img-circle">
                <?php
              }
              ?>
          </figure>
          <?php if($uid==$_SESSION['uid']){  
              echo  '<a href="'.$userdetail->video_profile.'" target="_blank" class="video_icon"><img class="w-100" src="/fbuser/video_icon.png"></a>'; 
          }?>
      </div>

        <!--
        <?php //if($userdetail->tags!=''){?>
          <div class="name full">
            <p><?php //echo $userdetail->tags?> @ Impact Lab</p>
        </div>
        <?PHP //} ?>-->
    </div>
    <div class="bg-white rounded-bottom-5 p-0 m-0">
        <div class="row">
            <div class="col-xs-12 col-md-6 mt-2">

            </div>
            <div class="col-xs-12 col-md-6 mt-2">
                <?php if($uid==$_SESSION['uid']){  ?>
                    <a href="/editprofile.php" class="mr-6 p-0 bg-white border-0 float-right text-decoration-none"><span class="mr-6 glyphicon glyphicon-pencil fs-6" aria-hidden="true"></span></a>
                <?php }?>
            </div>
            <div class="mb-4 col-xs-12 col-sm-12 col-md-6 col-lg-6 d-flex justify-content-center align-items-center mt-5">
                <div class="margin-left">
                    <h3 class="title-3 mb-2"><?=$userdetail->cust_name?></h3>
                    <h5 class="mb-2 title-2"><?=$userdetail->profession?></h5>
                    <h4 class="mb-2 fw-semibold title-4">Short bio</h4>
                    <div class="mb-2">
                        <h3 class="m-0 title-1"><?php echo $userdetail->short_bio;?></h3>
                        <!-- <h3 class="m-0 title-3">Purdue university </h3> -->
                    </div>
                    <div class="mb-2">
                        <span class="m-0 fw-semibold">Class of</span>
                        <span class="ml-6"><?php echo $userdetail->class_of;?></span>
                    </div>

                    <div class="list-inline btn-group mb-2" style="margin-left: -13px!important;">
                        <?php
                        if($uid==$_SESSION['uid'])
                        {
                            ?>
                            <li class="hidden"><a href="#" class="btn" title="Wallet" style="border-right:1px solid #f9f0f0;"><img style="width: 21px;height: 21px;" src="https://www.sociocharge.com/upload/wallet.png"><!-- <i class="fas fa-wallet" style="color: #e5e5e5;font-size: 20px;"></i> --><span style="color:#acafb0;"><?php echo $objFunctions->thousandsCurrencyFormat($wallBal);?></span></a></li>

                            <li class="hidden"><a href="#" class="btn" title="Giving Points" style="border-right:1px solid #f9f0f0;"><i class="glyphicon glyphicon-star" style="color: #acafb0;font-size: 20px;"></i><span style="color:#acafb0;"><?php echo $objFunctions->thousandsCurrencyFormat($userdetail->giving_points);?></span></a></li>
                            <?php
                        }
                        ?>
                        <a href="#" class="btn" title="Charged" style="border-right:1px solid #f9f0f0;"><i class="fa fa-bolt" style="color: #acafb0;font-size: 15px;"></i>&nbsp;&nbsp;<span style="color:#acafb0;"><?php echo $objFunctions->thousandsCurrencyFormat($userdetail->chargeups);?></span></a>

                        <!-- <a href="#" class="btn " title="Invested" style="border-right:1px solid #f9f0f0;">
                        <i class="fas fa-hand-holding-usd" style="color: #acafb0;font-size: 15px;"></i>&nbsp;&nbsp; 
                        <span style="color:#acafb0;"><?php //echo $objFunctions->thousandsCurrencyFormat($totalcont);?></span></a>-->

                        <a href="#" class="btn " title="Problems">
                            <i class="fas fa-question" style="color: #acafb0;font-size: 15px;"></i>&nbsp;&nbsp;
                            <span style="color:#acafb0;"><?php echo $objFunctions->thousandsCurrencyFormat($totalProblemUser->total);?></span>
                        </a>
                    </div>  

                    <div style="width:100%">
                        <?php  if(!empty($userdetail->i_stand_for)){
                            ?>
                            <div class="m-0">
                                <span class="fs-4 fw-semibold">I stand for:</span>
                                <span>&nbsp;&nbsp;#<?php echo $userdetail->i_stand_for;?></span>
                            </div>
                        <?php } ?>
                        <?php
                        if(!empty($userdetail->sdg)){
                            ?>
                            <div class="m-0 d-flex align-items-center">
                                <span class="float-left fs-4 fw-semibold">I support:</span>
                                <span class="ml-3"><?php $objFunctions->showSDGs($userdetail->sdg);?></span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="mb-4 col-xs-12 col-sm-12 col-md-6 col-lg-6 d-flex justify-content-center align-items-center mt-5">
                <div class="ml-6">
                    <div class="d-flex justify-content-between align-items-center mx-auto mt-2">
                        <button class="btn-connect">Connect/Message</button>
                    </div>

                    <h1 class="career_path mt-6 mb-3 title-6 fw-semibold">Career path</h1>
                    <h3 class="title-2 text-gray fw-semibold"><?php echo $objFunctions->getCategoryName($userdetail->career_path);?></h3> 
                    <div class="social_links m-0">
                        <!-- <img src="/fbuser/social_img.png" alt=""> -->
                        <h3 class="title-3 text-gray fw-semibold">
                            <?php
                            if(!empty($userdetail->linkedinurl)){
                                ?>
                                <a href="<?php echo $userdetail->linkedinurl;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/linkedin-48.png" title="Linkdin Profile"></a>
                                <?php
                            }
                            if(!empty($userdetail->instagram)){
                                ?>
                                <a href="<?php echo $userdetail->instagram;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/instagram-48.png" title="Instagram Profile"></a>
                                <?php
                            }
                            if(!empty($userdetail->tiKtok)){
                                ?>
                                <a href="<?php echo $userdetail->tiKtok;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/tiktok-48.png" title="Tiktok Profile"></a>
                                <?php
                            }
                            if(!empty($userdetail->facebook)){
                                ?>
                                <a href="<?php echo $userdetail->facebook;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/facebook-48.png" title="Facebook Profile"></a>
                                <?php
                            }
                            if(!empty($userdetail->portfolio_url)){
                                ?>
                                <a href="<?php echo $userdetail->portfolio_url;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/portfolio-48.png" title="Portfolio"></a>
                                <?php
                            }
                            ?> 
                        </h3>
                    </div>
                </div>
                
                <ul class="list-inline d-none">
                    <li>
                        <?php

                        if($uid!=$_SESSION['uid'])
                        {

                            if($uid!='' and $uid==$friend->fid and $friend->request_status=='Accepted')
                            { 
                                ?>
                                <li><a href="/myinbox.php" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Message</a></li>
                            <?php }
                            elseif($uid!='' and $uid==$friend->fid and $friend->request_status=='Requested')
                                {?>
                                    <li><a href="#" class="btn list-inline-btn-mob btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Friend Request Sent</a></li>
                                    <?php
                                }
                                elseif($uid!='' and $uid==$friend->uid and $friend->request_status=='Requested')
                                    {?>
                                        <li><a href="#" class="btn btn-success list-inline-btn-mob btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Respond to Friend Request</a></li>
                                        <?php
                                    }
                                    if($uid!='' && !$friend)
                                        {?>
                                            <li><a href="/profile.php?uid=<?=$uid?>&f=1" class="btn btn-success btn-sm conMobView"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Connect</a></li>
                                            <?php
                                        }
                                    }
                                    ?>
                            <!-- <ul class="list-inline">
                                <li> Socios Invested <b class="text-green"><?=$totalcont?></b></li>
                                <li> Giving Points <b class="text-green"><?=$userdetail->giving_points?></b></li>
                                <li> Wallet Balance <b class="text-green"><?=$userdetail->wallet_socios?></b></li>
                            </ul> --> 
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-4 p-1 mt-3 mb-3">
            <div class="row"> 
                <div class="col-xs-12 col-sm-3 col-md-3 p-4">
                    <h1 class="m-0 fw-bold fs-4" style="color: #4b4b4b;">Strengths</h1>
                </div>
                <div class="col-xs-12 col-sm-9 col-md-9 p-4 strength">
                    <!-- <span class="mr-4" style="position: absolute;right: 16px;margin-top: -26px;color:#a6a6a6;">(Visible to self and paid recruiter only)</span> -->
                    <?php $objFunctions->listAllStrengthOnProfile($userdetail->job_strength);?>
                    <!-- <span class="mx-4 grayColor fw-semibold">Analysing thing</span>
                        <span class="mx-4 grayColor fw-semibold">Problem solving</span> -->
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-4 p-1 mt-3 mb-3">
                <div class="row">
                    <div class="col-xs-12 col-sm-3 col-md-3 p-4 ">
                        <h1 class="m-0 fw-bold fs-4">Professional skills</h1>
                    </div>
                    <div class="col-xs-12 col-sm-9 col-md-9 p-4 pro_skills">
                        <!-- <span class="mr-4" style="position: absolute;right: 16px;margin-top: -26px;color:#a6a6a6;">(Visible to self and paid recruiter only)</span> -->
                        <?php $objFunctions->listAllToolOnProfile($userdetail->job_tools);?>
                    <!-- <span class="mx-4 grayColor fw-semibold">Figma</span>
                        <span class="mx-4 grayColor fw-semibold">Canva</span> -->
                    </div>
                </div>
            </div>

            <div class="detail-col" style="margin-top: 5px!important;">
                <?php
                if(!empty($userdetail->i_stand_for) || !empty($userdetail->sdg)){
                    ?>
                    <div class="card description m-b-15 p-0 hidden">
                <!-- <h4 class="p-15 socio-share">
                <span>Purpose</span>
                <span class="label label-success">Socios Invested <?=$totalcont?> </span>
            </h4> --> 
            <div class="p-5">
                <div class="row">
                    <?php
                    if(!empty($userdetail->i_stand_for) && !empty($userdetail->sdg)){
                        $col = "col-md-6 col-sm-6";
                    }else{
                        $col = "col-md-12 col-sm-12";
                    }
                    if(!empty($userdetail->i_stand_for)){
                        ?>
                        <div class="<?php echo $col;?>">
                            <a href="#" class="btn show-number-block" title="Problems" style="border:1px solid #f9f0f0;border-radius: 6px;height: 84px;width:100%;"><span style="color:#858585">I Stand For<div><hr></div><span style="color:#6FD45F;font-size: 12px;">#<?php echo $userdetail->i_stand_for;?></span></span></a> 
                        </div>
                        <?php
                    }
                    ?>
                    <?php
                    if(!empty($userdetail->sdg)){
                        ?>
                        <div class="<?php echo $col;?>">
                            <a href="#" class="btn show-number-block" title="Problems" style="border:1px solid #f9f0f0;border-radius: 6px;height: 84px;width:100%;"><span style="color:#858585">I Support <div><hr></div><div class="rowImage"><?php $objFunctions->showSDGs($userdetail->sdg);?></div></span>
                            </a>
                        </div>

                        <?php
                    }
                    ?>  
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <div class="mt-3 w-100">
        <h4 class="ml-4 fs-6 fw-bold text-dark">
            About
        </h4>
        <div class="bg-white rounded-4 p-1  mb-3">
            <div class="row">
                <div class="col-md-12">
                    <h4 class="p-15 socio-share">
                        <!-- <span>About</span> -->
                        <span class="label label-success hidden">Socios Invested <?=$totalcont?> </span>
                    </h4>
                    <div class="p-20">
                        <p><?php echo $userdetail->my_purpose;?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 w-100">
        <h4 class="ml-4 fw-bold fs-6 text-dark">
            Projects
        </h4>
        <?php
        $projectData = $objFunctions->getProjectsByUserId($_SESSION['uid']);
        if(!empty($projectData)){
            for ($i=0; $i < count($projectData); $i++) {
                ?>
                <div class="bg-white rounded-4 p-1 mb-3 projects">
                    <div class="row">
                        <div class="col-md-12">
                         <h4 class="pl-5 fw-bold fs-6 grayColor float-left"><?php echo $projectData[$i]['project_company'];?></h4>
                         <h4 class="pr-3 fs-5 text-dark float-right fw-thin-1"><?php echo $projectData[$i]['start_date_month']." ".$projectData[$i]['start_date_year']." - ".$projectData[$i]['end_date_month']." ".$projectData[$i]['end_date_year'];?></h4>
                     </div>
                     <div class="col-md-12 mb-3 clearfix">
                        <a class="pl-5 text-decoration-none fs-4 text-dark" href="<?php echo $projectData[$i]['project_link'];?>">Link: for pdf/portfolio</a>
                    </div>
                    <div class="col-md-12 mb-3">
                        <p class="pl-5"><strong>Skills enhanced:</strong> <?php $objFunctions->listAllStrengthOnProfile($projectData[$i]['project_strength']);?></p>
                    </div>
                    <!-- <div class="col-md-6">
                        <p class="pl-2">For mentor/expert/recruiter: No career path, skills, strength, short bio and other education material, no project</p>
                    </div> -->
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>

<!--

    <?php
    if($uid==$_SESSION['uid'])
    {
        ?>
        <div class="card description m-b-15 p-0">
            <h4 class="p-15 socio-share">
            <span>Private to you</span> 
        </h4>
        <div class="p-20">
            <div class="row">

                <div class="col-md-6 m-t-10" ><div class="card" style="border:1px solid #f9f0f0;"><div class="row"><div class="col-md-6 col-sm-6 itemCenter2"><img style="width: 35px;height: 35px;" src="https://www.sociocharge.com/upload/wallet.png"><<br>Wallet</div><div class="col-md-6 col-sm-6 itemCenter"><span style="color:#acafb0;font-size: 20px;"><?php // echo $objFunctions->thousandsCurrencyFormat($wallBal);?></span></div></div></div></div>

                <div class="col-md-6 m-t-10" ><div class="card" style="border:1px solid #f9f0f0;"><div class="row"><div class="col-md-6 col-sm-6 itemCenter"><a href="javascript:;" class="btn" title="Giving Points" ><i class="glyphicon glyphicon-star" style="color: #acafb0!important;font-size: 35px;"></i><br>Giving Points</a></div><div class="col-md-6 col-sm-6 itemCenter"><span style="color:#acafb0;font-size: 20px;"><?php // echo $objFunctions->thousandsCurrencyFormat($userdetail->giving_points);?></span></div></div></div></div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
-->

    <!--
    <div class="card description m-b-15 p-0">
        <h4 class="p-15 socio-share">How <?=$userdetail->cust_name?> helps solve problems (skills & experience)</h4>
        <div class="p-20">
            <p><?=$userdetail->description?></p>
        </div>
    </div>


    <div class="card description m-b-15 p-0">
        <h4 class="p-20">Passionate for causes</h4>
        <div class="p-20">
            <ul class="list-inline check-list">
                <?php

                if($userdetail->causes!=''){

                    $cause = $objFunctions->getCategoryName(trim($userdetail->causes,","));
                    $c = explode(",",$cause);
                    foreach($c as $ca){ ?>
                    <li><?=$ca?></li>
                    <?php 
                }
            }
            ?>
        </ul>
    </div>
    </div>

-->

<div class="mt-3 w-100">
    <h4 class="ml-4 fw-bold fs-6 text-dark">
        Activities
    </h4>
    <div class="bg-white rounded-4 p-1 mb-3">
        <div class="p-20">
            <p><?php $objUiUsers->activity('',0,2,$userdetail->id);?></p> 
        </div>
        <?php
        if($countOfActivity->total > 1){
            ?>
            <h4 align="center">
                <a style="color:#33cc00;font-size: 14px;" href="https://www.sociocharge.com/user_activity.php?id=<?php echo $userdetail->id;?>">View more activity</a>
            </h4>
            <?php
        }
        ?> 
    </div>
</div>

<div class="mt-3 w-100">
    <h4 class="ml-4 fw-bold fs-6 text-dark">
        Engagements
    </h4>
    <div class="bg-white rounded-4 p-1 mb-3">
        <div class="card description engagements m-b-15 p-0 border-0">
            <ul class="nav nav-tabs engagementsTabs">
                <li class="active"><a data-toggle="tab" href="#problemsTab">Questions</a></li>
                <li><a data-toggle="tab" href="#challengesTab">Challenges</a></li>
                    <!--<li><a data-toggle="tab" href="#brandsTab">Brands</a></li>
                        <li><a data-toggle="tab" href="#ngoTab">NGOs</a></li>-->
                    </ul>

                    <div class="tab-content" style="display: block;">
                        <div id="problemsTab" class="tab-pane fade in active p-18">
                            <!-- <h3>Problems</h3>  -->
                            <?php $objUiProducts->listEngagementProblemPostsByUserId($uid);?>
                        </div>
                        <div id="challengesTab" class="tab-pane fade p-18">
                            <!-- <h3>Challenges</h3> -->
                            <?php $objUiProducts->listEngagementChallengeByUserIdEmail($uid);?>
                        </div>

                        <!--

                        <div id="brandsTab" class="tab-pane fade p-18">
                        
                        <div class="p-20">
                                <ul class="list-inline listProfile m-b-0">
                                    <?PHP //$objFunctions->listCausesbyUser('brand')?>
                                </ul>

                            </div>
                        </div>
                        <div id="ngoTab" class="tab-pane fade p-18">
                        
                        <div class="p-20">
                            <ul class="list-inline listProfile m-b-0">
                                <?PHP //$objFunctions->listCausesbyUser('cause')?>
                            </ul>
                        </div>
                        </div>
                    -->
                </div>
            </div>

            <div class="card description m-b-15 p-0 hidden">
                <h4 class="p-20">Engaged with social organisations</h4>
                <div class="p-20">
                    <ul class="list-inline listProfile m-b-0">
                        <?=$objFunctions->listCausesbyUser('cause')?>
                    </ul>
                </div>
            </div>
            <div class="card description m-b-15 p-0 hidden">
                <h4 class="p-20">Engaged with brands</h4>
                <div class="p-20">
                    <ul class="list-inline listProfile m-b-0">
                        <?=$objFunctions->listCausesbyUser('brand')?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</div> <!-- col-md-12 main div ends here -->

<!-- Middle post end-->



<!-- Left widget start -->
<div class="hidden-sm hidden-xs visible-md visible-lg col-xs-12 col-sm-12 col-md-3 col-lg-3" style="">
    <div class="bg-white rounded-4 p-1 mb-3 card profile_card">  
        <h4 class="p-20">Discover organisations.</h4>
        <center>
            <a href="https://www.sociocharge.com/brands" style="color:grey" >Businesses</a>  | 
            <a href="https://www.sociocharge.com/causes" style="color:grey" >NGOs</a>
        </center><br><br>     
    </div>

    <!-- Initiatives start -->
      <!--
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
              <?=$objUiProducts->listCampIni($camp->id,'me')?>   
          </div>
          <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
      </div>            
  </div>-->
  <!-- Initiatives end -->


  <!-- more people List Start -->
  <div class="card list_widget bg-white rounded-4 p-1 mb-3">
      <h4 class="p-20">People you may know.</h4>
      <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
        <?php $objUiUsers->ListotherNetwork($cmdusr1)?>
    </ul>
    <!--<a href="/my-friends.php" class="btn btn-link btn-block view_more">Explore More</a>-->
</div>
<!-- more people List End -->
</div>
<!-- Right widget end -->
</div>
</div>
</div>





<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->

<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
<script src="js_ini/less.min.js" ></script>
<!--script src="js_ini/bootstrap.min.js"></script-->
<script src="js_ini/jquery.touchSwipe.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
   Swal.fire(
           "Profile link copied successfully!",
           '',
           'success',
           )
  $temp.remove();
}

    $('.responsive').slick({
        dots: false,
        infinite: true,
        speed: 300,
        autoplay: true,
        slidesToShow: 4,
        slidesToScroll: 4,
        responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 4,
            }
        },
        {
            breakpoint: 600,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 3
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        } 
        ]
    });
      // Post Image Upload
    function readURL(input) {
        if (input.files && input.files[0]) {
          var reader = new FileReader();
          
          reader.onload = function(e) {
            $('#blah').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}
$("#imgInp").change(function() {
    readURL(this);
});
      // Sticky Sidebar
$(document).ready(function() {
    $('.col_widget, .col_post, .detail-col .left-col, .detail-col .right-col')
    .theiaStickySidebar({
        additionalMarginTop:90,
        additionalMarginBottom:15
    });
});
      // Initiatives Carousel
$('.carousel').carousel({
    interval:false
});
$(".carousel").swipe({
    swipe: function(event, direction, distance, duration, fingerCount, fingerData) {
      if (direction == 'left') $(this).carousel('next');
      if (direction == 'right') $(this).carousel('prev');
  },
  allowPageScroll:"vertical"
});
      // Sidebar hamburger
$(".hamburger>a,#hamburger_m").click(function(){
  $(".sidebar_nav_main").fadeIn();
          //$(".hamburger").hide();
  $("body").addClass("overflow");
  event.preventDefault();
});
$(".close_a, .overlay_nav").click(function(){
  $(".sidebar_nav_main").fadeOut();
  $("body").removeClass("overflow");
});
$(".filter_m").click(function(){
  $(this).toggleClass("filter_close");
  $(".col_widget").toggle();
  $("body").toggleClass("overflow");
});
$("#iSupport").click(function(){
  $(this).toggleClass("active");
}); 
</script>
<?php include("footer.php")?>

<script>
    (function(h,e,a,t,m,p) {
        m=e.createElement(a);m.async=!0;m.src=t;
        p=e.getElementsByTagName(a)[0];p.parentNode.insertBefore(m,p);
    })(window,document,'script','https://u.heatmap.it/log.js');
</script>


</body>
</html>
