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
<?php include("head.php")?>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
<style type="text/css">
    .int_img_challenge{width: 70px;height: 70px;position: absolute;bottom: -38px;left: 5px;border-radius: 60px;box-shadow:0 0px 0px rgba(0, 0, 0, 0.3);}
    .listing_archive .article .challenge_text {
        margin-top: 25px;
      }
      .listing_archive .article .challenge_text p {
        font-size: 10px;
        font-weight: 400;
        margin: 0;
        color: #000;
        font-weight: bold;
      }
      .listing_archive .article .challenge_text small {
        color: #666565; 
      }

      .listing_archive .article figure { 
        height: 180px!important;
      }

      .listing_archive .article figure > img {
        height: 180px!important; 
      }
      .listing_archive .article figure img{
        height: 100%;
      }
      .listing_archive .article {
        border-top: 8px solid #c4c4c4!important;
        border-bottom: 8px solid #c4c4c4!important;
        border-radius: 10px!important;
      }

      .col_listing h1 {
        color: #30c200;
        font-weight: bold;
      }
      .sub-header { 
        background-color: #edf2f6!important;
      }
      .sub-header .inner-breadcrumb > li + li::before {
        color: #768086!important;
      }


  @media only screen and (max-width: 768px){
    .initiatives_info .name {
      width: 70%;
  }
  .initiatives_info .action {
    .int_img_challenge{width: 70px;height: 70px;position: absolute;bottom: -38px;left: 13px;border-radius: 60px;box-shadow:0 -3px 3px rgba(0, 0, 0, 0.3);}
    .listing_archive .article .challenge_text {
        margin-top: 25px;
      }
      .listing_archive .article .challenge_text p {
        font-size: 10px;
        font-weight: 400;
        margin: 0;
        color: #000;
        font-weight: bold;
      }
      .listing_archive .article .challenge_text small {
        color: #666565; 
      }

      .listing_archive .article figure { 
        height: 180px!important;
      }

      .listing_archive .article figure > img {
        height: 180px!important; 
      }
      .listing_archive .article figure img{
        height: 100%;
      }
      .listing_archive .article {
        border-top: 8px solid #c4c4c4!important;
        border-bottom: 8px solid #c4c4c4!important;
        border-radius: 10px!important;
      }

      .col_listing h1 {
        color: #30c200;
        font-weight: bold;
      }
      .sub-header { 
        background-color: #edf2f6!important;
      }
      .sub-header .inner-breadcrumb > li + li::before {
        color: #768086!important;
      }


      padding-top: 0;
      width: 30%;
      padding: 6px 0 3px;
      padding-top: 6px;
      padding-right: 0px;
      padding-bottom: 3px;
      padding-left: 0px; 
  }
}
.rowImage::after {
  content: "";
  clear: both;
  display: table;
} 
.columnTemp {
  float: left;
  width: 33.33%;
  padding: 5px;
}

@media only screen and (max-width: 600px) {
    .col-sm-6 , .col-md-2{
        width: 50%;
        float: left;
    }
    .conMobView{
        margin-top: 14px;
    }
    .list-inline-btn-mob { 
     margin-left: -60px!important;
 }
}

.show-number-block{
    height: 84px;width:100%;border:1px solid #f9f0f0;border-radius: 6px;
    display: flex;
    flex-direction: row;
    align-items: center;
}
.show-number-block > span{
    width: 100%;
}
.sdgInTable{
    margin: 0px;width: 80px;font-size: 12px;
}

.itemCenter{
    text-align: center;
    vertical-align: middle;
    line-height: 90px;
}

.itemCenter2{
    position: relative;
    float: left;
    top: 50%;
    left: 50%;
    transform: translate(-100%, 37%);
    line-height: 19px;
    text-align: center;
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

.card_image_problme > img {
  height: auto;
  max-width: 100%;
  vertical-align: middle;
}

.btn_card_problem {
  color: #000;
  padding: 0.8rem;
  font-size: 14px;
  text-transform: uppercase;
  border-radius: 4px;
  font-weight: 400;
  display: block;
  width: 100%;
  cursor: pointer;
  border: 1px solid rgb(237, 242, 246);
  background: #edf2f6;
}

.btn_card_problem:hover {
  background-color: #33cc00;
  color: #fff;
}

.cards {
  display: flex;
  flex-wrap: wrap;
  list-style: none;
  margin: 0;
  padding: 0;
}

.cards_item_problme {
  display: flex;
  padding: 1rem;
}

@media (min-width: 40rem) {
  .cards_item_problme {
    width: 50%;
}
}

@media (min-width: 56rem) {
  .cards_item_problme {
    width: 33.3333%;
}
}

.cardProblem {
  background-color: white;
  border-radius: 0.25rem;
  box-shadow: 0 20px 40px -14px rgba(0, 0, 0, 0.25);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.card_content_problem {
  padding: 1rem;
  /*background: linear-gradient(to bottom left, #EF8D9C 40%, #FFC39E 100%);*/
}

.card_title_problem {
  color: #ffffff;
  font-size: 1.1rem;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: capitalize;
  margin: 0px;
}

.card_text_problem {
  color: #ffffff;
  font-size: 0.875rem;
  line-height: 1.5;
  margin-bottom: 1.25rem;    
  font-weight: 400;
}
.made_by{
  font-weight: 400;
  font-size: 13px;
  margin-top: 35px;
  text-align: center;
}

.slick-next, .slick-prev{
    width: 25px;
    height: 38px;
}

.slick-next{
    right:0px;
    z-index:10;
}

.slick-prev{
    left:0px;
    z-index:10;
}
.showcaseSlider > .slick-next:focus::before, .showcaseSlider > .slick-next:hover::before, .showcaseSlider > .slick-prev:focus::before, .showcaseSlider > .slick-prev:hover::before, .showcaseSlider >  .slick-arrow:hover{
    background-color:transparent;
    color:#fff;
}
.slick-next:focus::before, .slick-next:hover::before, .slick-prev:focus::before, .slick-prev:hover::before, .slick-arrow:hover{
    background:#fff;
}

}
.slick-prev::before {
    font-family: 'Font Awesome free';
    content: '\f0a8';
    font-size: 20px;
    line-height: 32px;
    font-weight: 900;
    color:#33cc00;
}
.slick-next::before {
    font-family: 'Font Awesome free';
    content: '\f0a9';
    font-size: 20px;
    line-height: 32px;
    font-weight: 900;
    color:#33cc00;
}
.slick-vertical .slick-slide {
    display: block;
    height: auto;
    border: 1px solid transparent;
}
.slick-arrow.slick-hidden {
    display: none;
}
.slick-arrow {
    background: transparent;
    padding: 0;
    border: none;
}
.slick-arrow img {
    opacity: 0.4;
}
.slick-arrow img:hover {
    opacity: 1.0;
}
</style>
<body>
  <!-- added by hemant, as there was error can not find $ -->
  <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  <?php include("header_ini.php")?>

  <div class="container initiatives-detail">       
    <!-- Middle post start-->
    <div class="col_detail" >
      <div class="initiatives_cover" style="background-image: url(https://www.sociocharge.com/img_ini/global_citizen.png);">
        <div class="image">
            <figure><img src="<?=$userdetail->image?>" class="img-circle"></figure>
            <?php if($uid==$_SESSION['uid']){  
              echo  '<a href="/editprofile.php" class="editProfile"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>'; 
          }?>
      </div>

<!--
      <?php //if($userdetail->tags!=''){?>
        <div class="name full">
          <p><?php //echo $userdetail->tags?> @ Impact Lab</p>
      </div>
      <?PHP //} ?>-->


  </div>
  <div class="initiatives_info">
    <div class="name">
        <h3><?=$userdetail->cust_name?></h3>


        <h5><?=$userdetail->profession?></h5>
        <div class="list-inline btn-group " style="margin-left: -13px!important;">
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

                <a href="#" class="btn " title="Problems"><i class="fas fa-question" style="color: #acafb0;font-size: 15px;"></i>&nbsp;&nbsp;<span style="color:#acafb0;"><?php echo $objFunctions->thousandsCurrencyFormat($totalProblemUser->total);?></span></a>
            </div>  

            <table style="width:100%">
                <?php  if(!empty($userdetail->i_stand_for)){
                    ?>
                    <tr>
                        <th><p class="sdgInTable">I Stand For:</p></th>
                        <td>&nbsp;&nbsp;#<?php echo $userdetail->i_stand_for;?></td>
                    </tr>
                <?php } ?>
                <?php
                if(!empty($userdetail->sdg)){
                    ?>
                    <tr>
                        <th><p class="sdgInTable">I Support:</p></th>
                        <td><?php $objFunctions->showSDGs($userdetail->sdg);?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <div class="action">
            <ul class="list-inline">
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
<div class="card description m-b-15 p-0">
    <h4 class="p-15 socio-share">
      <span>About</span>
      <span class="label label-success hidden">Socios Invested <?=$totalcont?> </span>
  </h4>
  <div class="p-20">
    <p><?=$userdetail->my_purpose?></p>
</div>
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


<style type="text/css">
    .alert-msg{
        padding: 15px;
        border: 1px solid #e5e5e5;
        margin-bottom: 5px;
        background: transparent;
        border-radius: 5px;
    }

    @media only screen and (max-width: 600px) {
      .alert-msg > div { 
          display: block!important; 
      }
  }

  .detail-col .engagements h4 {
      font-size: 16px;
      margin: 0;
      border-bottom: none!important; 
  }

  .tab-content > div> ul > li > div > h6 > a{
    color: #777777!important;
  }
  
  @media only screen and (max-width: 600px) {
  .engagementsTabs > li > a{
    font-size: 9px;
  }
}

  .engagementsTabs > li > a{
    color: #777777!important;
  }

  .engagementsTabs > li.active > a, .engagementsTabs > li.active > a:hover, .engagementsTabs > li.active > a:focus {
      color: #33cc00!important;
      cursor: default;
      background-color: #fff;
      border: none;
      border-bottom-color: rgb(221, 221, 221);
      border-bottom: 2px solid #33cc00!important;
  }

  #challengesTab > ul > li > div > h6, #problemsTab > ul > li > div > h6{
    margin-top: 0px!important;
    margin-bottom: 2px!important;
  }

  #challengesTab, #problemsTab{
    width: 100%
  }

  .d-ngo{
    display: flex!important;
    align-items: center;
  }
</style>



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

<div class="card description m-b-15 p-0">
    <h4 class="p-15 socio-share">
      <span>Activity</span> 
  </h4>
  <div class="p-20">
   <p><?php $objUiUsers->activity('',0,2,$userdetail->id);?></p> 
</div>
<?php
if($countOfActivity->total > 1){
    ?>
    <h4 align="center"><a style="color:#33cc00;font-size: 14px;" href="https://www.sociocharge.com/user_activity.php?id=<?php echo $userdetail->id;?>">View more activity</a></h4>
    <?php
}
?> 
</div>



<div class="card description engagements m-b-15 p-0">
    <h4 class="p-20">ENGAGEMENTS</h4>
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
<!-- Middle post end-->



<!-- Left widget start -->
<div class="col_widget">
      <div class="card profile_card m-b-15">  
            
                <h4 class="p-20">Discover organisations.</h4>
               <center><a href="https://www.sociocharge.com/brands" style="color:grey" >Businesses</a>  | 
               <a href="https://www.sociocharge.com/causes" style="color:grey" >NGOs</a></center><br><br>     
            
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
 <div class="card list_widget m-b-15">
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





<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->

<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js_ini/less.min.js" ></script>
<!--script src="js_ini/bootstrap.min.js"></script-->
<script src="js_ini/jquery.touchSwipe.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script>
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
