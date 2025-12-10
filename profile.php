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
    echo "This profile does not exist anymore Or Your email is not verified please check your email and click on the verification link.<br>";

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


    /* .action .list-inline{
        margin-left: 5px!important;
    } */

    .rowImage::after {
      content: "";
      clear: both;
      display: table;
  } 
  .columnTemp {
      float: left;
      margin-left: 10px;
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
    margin: 0px;
    /* width: 80px; */
    font-size: 12px;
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

.d-flex{
    display: flex!important;
}

.d-inline{
    display: inline;
}

.d-inlineblock{
    display: inline-block;
}

.justify-content-center{
    justify-content: center!important;
}

.justify-content-between{
    justify-content: space-between!important;
}

.justify-content-around{
    justify-content: space-around!important;
}

.justify-content-start{
    justify-content: left!important;
}

.justify-content-end{
    justify-content: right!important;
}


.align-items-center{
    align-items: center!important;
}

.align-items-between{
    align-items: space-between!important;
}

.align-items-start{
    align-items: left!important;
}

.align-items-end{
    align-items: right!important;
}


.float-right{
    float: right!important;
}

.float-left{
    float: left!important;
}

.text-center{
    text-align: center!important;
}

.text-justify{
    text-align: justify!important;
}

.text-right{
    text-align: right!important;
}

.text-left{
    text-align: left!important;
}

.title-gray{
    color: #777777;
}

.text-gray{
    color: #777777;
}

.text-dark-gray{
    color: #413F42!important;
}

.text-lightgray{
    color: #777777;
}

.position-relative{
    position: relative!important;
}

.position-absolute{
    position: absolute!important;
}

.position-fixed{
    position: fixed!important;
}

.position-sticky{
    position: -webkit-sticky; /* Safari */
    position: sticky;
    top: 0;
}

.text-decoration-none{
    text-decoration: none!important;
}

.text-dark{
    color: #000!important;
}

.invisible{
    visibility: hidden!important;
}

.visible{
    visibility: visible!important;
}

.d-none{
    display: none!important;
}

.d-block{
    display: block!important;
}

.d-inlineblock{
    display: inline-block!important;
}

.list-style-none{
    list-style: none!important;
}

.border-none{
    border: none!important;
}

.background-none{
    background: none!important;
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

.initiatives_cover .image {
    width: 150px;
    margin-bottom: -50px;
    z-index: 1;
    position: relative;
    margin-left: 15px;
}

.initiatives_cover .image figure {
  width: 150px;
  height: 150px;
  border-radius: 150px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  margin-left: 5px;
  background-color: white;
  border: 5px solid #f7f8f9;
  box-shadow: 0 -5px 5px rgba(0, 0, 0, 0.3);
}

.initiatives_cover .image figure img {
  max-height: 150px;
  min-height: 150px;
  max-width: 100%;
  min-width: 100%;
}
.img-circle {
  border-radius: 50%;
}


.initiatives_cover .image .video_icon {
  width: 50px;
  height: 50px;
  position: absolute;
  top: 60px;
  right: -38px;
}

.edit_profile{
    float: right;
    position: relative;
    margin-top: 14px;
    margin-right: 20px;   
}

.edit_profile a{
    color: #000;
    font-size: 20px;
}

.clear-fix{
    clear: both;
}

.float-left{
    float: left;
}

.float-right{
    float: right;
}

.projects h3{
    font-size: 14px;
}

.projects h4{
    font-size: 12px;
}

.initiatives_info {
    padding-left: -15px;
    padding-right: -15px;
    background-color: #fff !important;
    width: 100%!important;

}
.initiatives_info .action {
    padding: 0px 0px 0;
    text-align: right;
}

.initiatives_info .action {
    text-align: left!important;
    width: 45%!important;
    float:left;
}

.initiatives_info .action  .left_content{
    float:right;
}


.initiatives_info .name {
  width: 48%!important;
  float:left;
  margin-left: 15px;
}

.table_width{
    width: 70%;
}

@media only screen and (max-width: 1200px){
    .initiatives_info .action {
        width: 42%!important;
    }

    .initiatives_info .name {
        width: 48%!important;
        margin-left: 0px;
    }


    .initiatives_info .action .left_content{
        float:right;
        margin-left: 0px;
    }

}


@media(max-width: 992px){
    .table_width{
        width: 60%;
    }
    .parent_container{
        width: 100%;
    }

    .initiatives_info .name {
        width: 100%!important;
    }

    .initiatives_info .action{
        margin-top: -10px !important;
        width: 100%!important;
    }

    .initiatives_info .action  .left_content{
        float:left;
    }

    .career_path::before{
        display: none!important;
    }

        /* .action .list-inline{
            margin-left: 0px;
        } */

    }

    @media only screen and (max-width: 768px){
        .initiatives_info .name {
          width: 48%!important;
          float:left;
      }

      .initiatives_info .action{
        width: 46%!important;
        float:left;
        margin: 0px 0px 0px 0px !important;
    }

    .initiatives_info .action  .left_content{
        float:right;
    }

    /* .initiatives_cover .image .video_icon {
        width: 30px;
        height: 30px;
        position: absolute;
        top: 13px;
        right: 9px;
    }  */
    .career_path::before{
        display: none!important;
    }
    /* .initiatives_info {
        display: block!important;
        /* justify-content: space-between; 
        padding-left: 15px;
    } */
    .parent_container{
        width: 100%;
    }

    .p-b-10{
        padding-bottom: 10px!important;
    }

    /* .initiatives_info {
        display: block !important;
        padding-left: 15px!important;
    } */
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

}


@media only screen and (max-width: 600px) {
    .col-sm-6 , .col-md-2{
        width: 50%;
        float: left;
    }
    .conMobView{
        margin-top: 14px;
    }

    .initiatives_info .name {
      width: 100%!important;
  }

  .initiatives_info .action{
    width: 100%!important;
    float:left;
    margin-top: -6px!important;
    margin-left: 0px!important;
}

.initiatives_info .action  .left_content{
    float:left;
}

.parent_container {
    width: 100%;
}

.initiatives_cover .image figure {
  width: 100px!important;
  height: 100px!important; 
}

.initiatives_cover .image .video_icon {
  width: 40px;
  height: 30px;
  position: absolute;
  top: 39px;
  right: 22px;
}
.initiatives_cover .image figure img {
  max-height: 150px;
  min-height: auto; 
}
.btnFriendPadding{
    padding-left: 0px!important;
    padding-right: 0px!important;
}
/* .action .list-inline{
        margin-left: 55px;
    } */

}


@media (max-width: 576px){
    .parent_container {
        width: 100%;
    }
    .career_path::before{
        display: none!important;
    }

    .initiatives_info .name {
      width: 100%!important;
  }

  .initiatives_info .action{
    width: 100%!important;
    margin-top: -20px !important;
}
.table_width{
    width: 60%;
}

    /* .action .list-inline{
        margin-left: 55px;
    } */
}


.initiatives_info {
  display: block!important;
  /* justify-content: space-between; */
  padding-left: 15px;
  background-color: #fff!important;
}

.bg-white{
    background-color: #fff!important;
}

.parent_container{
    height: auto;
    width: 100%;
    border: 1px solid rgba(0, 0, 0, 0.125);
    border-top: 0px!important;
    border-bottom-left-radius: 4px!important;
    border-bottom-right-radius: 4px!important;
}

.badge {
  display: inline-block;
  min-width: 10px;
  padding: 5px 10px;
  font-size: 12px;
  font-weight: bold;
  line-height: 1;
  color: #fff;
  text-align: center;
  white-space: nowrap;
  vertical-align: middle;
  background-color: #b9b7b7;
  border-radius: 5px;
}

.fw-semibold {
  font-weight: 600 !important;
}

.fw-bold {
  font-weight: 700 !important;
}

.fw-bolder {
  font-weight: 900 !important;
}

.title-5 {
  font-size: 20px !important;
}

.title-6 {
  font-size: 17px !important;
}

.initiatives_info .action h3{
    font-weight: 400!important;
}

.career_path::before {
    content: '';
    background-image: url('/assets/img/social_img.png');
    width: 40px;
    height: 40px;
    position: relative;
    background-repeat: no-repeat;
    background-size: 100% 100%;
    display: inline-block;
    float: left;
    margin-left: -40px;
    margin-top: -8px;
}

.list-inline{
    margin-left: 0px!important;
}

.list-inline > li {
  display: inline-block;
  padding-right: 0px!important;
  padding-left: 0px!important;
}


</style>
<body>
  <!-- added by hemant, as there was error can not find $ -->
  <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  <?php include("header_ini.php")?>

  <div class="modal fade" id="flipFlop" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalLabel">Profile video</h4>
            </div>
            <div class="modal-body" id="video-view"> 
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="container initiatives-detail">    
    <!-- Middle post start-->
    
    <div class="col_detail">
      <div class="initiatives_cover" style="background-image: url(https://www.sociocharge.com/img_ini/global_citizen.png);">
        <div class="image">
            <figure><img src="<?=$userdetail->image?>" class="img-circle"></figure>
            <?php
            if(!empty($userdetail->video_profile)){
                ?>
                <a href="#" data-link="<?php echo $userdetail->video_profile;?>" data-title="" class="video_icon popup"><img class="w-100" src="/fbuser/video_icon.png"></a>
                <?php
            }
            ?>
            <!-- <?php #if($uid==$_SESSION['uid']){  
              #echo  '<a href="/editprofile.php" class="editProfile"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>'; 
            #}?> -->
        </div>

<!--
      <?php //if($userdetail->tags!=''){?>
        <div class="name full">
          <p><?php //echo $userdetail->tags?> @ Impact Lab</p>
      </div>
      <?PHP //} ?>-->


  </div>

  <div class="bg-white parent_container float-left">
    <?php
    if($uid==$_SESSION['uid'])
    {
        $marginNotProfile = "";
        ?>
        <div class="edit_profile">
            <a href="/editprofile.php" class="">
                <span class="mr-6 glyphicon glyphicon-pencil fs-6" aria-hidden="true"></span>
            </a>
        </div>
        <?php
    }else{
        $marginNotProfile = "m-t-40";
    }
    ?>

    <div class="initiatives_info clear-fix bg-white">

        <div class="name m-b-10 <?php echo $marginNotProfile;?>">
            <h3 class="text-dark fw-bold title-5"><?=$userdetail->cust_name?></h3>
            <h5 class="" style="color:#777777;"><?=$userdetail->profession?></h5>

            <!-- <h4 class="" style="font-weight: bold;">Short bio</h4> -->
            <h5 class=""><?php echo $userdetail->short_bio;?></h5>

            <?php
            if($userdetail->talent_expert == "talent"){
                ?>
                <div class="mb-2">
                    <strong class="" style="font-size:12px;">Class of:</strong>
                    <span class="" style="margin-left: 0px;"><?php echo $userdetail->class_of;?></span>
                </div>
                <?php
            }
            ?>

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

            <div class="table_width">
                <?php  if(!empty($userdetail->i_stand_for)){
                    ?>
                    <div class="m-0 d-flex align-items-center">
                        <strong class="sdgInTable" style="width: 70px;">I Stand For:</strong>
                        <p class="m-0">&nbsp;&nbsp;#<?php echo $userdetail->i_stand_for;?></p>
                    </div>
                <?php } ?>
                <?php
                if(!empty($userdetail->sdg)){
                    ?>
                    <div class="m-0 d-flex align-items-center">
                        <strong class="sdgInTable">I Support:</strong>
                        <p><?php $objFunctions->showSDGs($userdetail->sdg);?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="action p-t-10 p-b-10 <?php echo $marginNotProfile;?>">

            <div class="left_content">
                <?php
                if($userdetail->talent_expert == "talent"){
                    ?>  
                    <h3 class="career_path title-6 fw-semibold text-dark">Career path</h3>

                    <h3 class="float-left clear-fix m-b-5" style="color: #929292;"><?php echo $objFunctions->getCategoryName($userdetail->career_path);?></h3>
                    <?php
                }
                ?>
                <div class="float-left clear-fix">
                    <?php 
                    if(!empty($userdetail->portfolio_url)){
                        ?>
                        <h3 class="title-6 m-b-5 fw-semibold text-dark">Portfolio</h3>
                        <a class="m-b-10" href="<?php echo $userdetail->portfolio_url;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/portfolio-48.png" title="Portfolio"></a>
                        <?php
                    }
                    ?>
                    <h3 class="">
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
                            <a href="<?php echo $userdetail->tiKtok;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/twitter-48.png" title="twitter Profile"></a>
                            <?php
                        }
                        if(!empty($userdetail->facebook)){
                            ?>
                            <a href="<?php echo $userdetail->facebook;?>" target="_blank"><img style="width: 35px;" src="https://www.sociocharge.com/img/facebook-48.png" title="Facebook Profile"></a>
                            <?php
                        }

                        ?> 
                    </h3>
                </div>

                <ul class="list-inline m-t-20 clear-fix"> 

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
                                            <li class="btnFriendPadding"><a href="/profile.php?uid=<?=$uid?>&f=1" class="btn btn-success btn-sm conMobView"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Connect</a></li>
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
</div>




<div class="detail-col clear-fix m-t-10">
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

<?php
if($userdetail->talent_expert == "talent"){
    $marginAbout = "";
    ?>
    <div class="card description m-b-15 m-t-15 p-0">
        <h4 class="p-15 socio-share">
            <span>Strengths</span>
        </h4>

        <div class="m-t-10 m-b-10 m-l-15" style="display:block;align-items:center;">
            <!-- <span class="mr-4" style="position: absolute;right: 16px;margin-top: -26px;color:#a6a6a6;">(Visible to self and paid recruiter only)</span> -->
            <?php $objFunctions->listAllStrengthOnProfile($userdetail->job_strength);?>
            <!-- <span class="mx-4 grayColor fw-semibold">Analysing thing</span>
                <span class="mx-4 grayColor fw-semibold">Problem solving</span> -->
            </div>             

        </div>

        <div class="card description m-b-15 p-0">
            <h4 class="p-15 socio-share">
                <span>Professional skills</span>
            </h4>
            <div class="m-t-10 m-b-10 m-l-15" style="display:block;align-items:center;">
                <!-- <span class="mr-4" style="position: absolute;right: 16px;margin-top: -26px;color:#a6a6a6;">(Visible to self and paid recruiter only)</span> -->
                <?php $objFunctions->listAllToolOnProfile($userdetail->job_tools);?>
            <!-- <span class="mx-4 grayColor fw-semibold">Figma</span>
                <span class="mx-4 grayColor fw-semibold">Canva</span> -->
            </div>
        </div>
        <?php
    }else{
        $marginAbout = "m-t-15";
    }
    ?>

    
    <div class="card description m-b-15 <?php echo $marginAbout;?> p-0">
        <h4 class="p-15 socio-share">
            <span>About</span>
            <span class="label label-success hidden">Socios Invested <?=$totalcont?> </span>
        </h4>
        <div class="p-20">
            <p><?=$userdetail->my_purpose?></p>
        </div>
    </div>

    <?php
    if($userdetail->talent_expert == "talent"){
        ?>
        <div class="card description m-b-15 p-0">
            <h4 class="p-15 socio-share">
              <span>Projects</span>
          </h4>
          <?php
          $projectData = $objFunctions->getProjectsByUserId($uid);
          if(!empty($projectData)){
            for ($i=0; $i < count($projectData); $i++) {
                ?>
                <div class="projects">

                    <h3 class="m-l-15 m-b-0"><?php echo $projectData[$i]['project_title'];?></h3>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="m-l-15 m-b-0"><?php echo $projectData[$i]['project_company'];?></h3>

                        <h5 class=" m-r-15" style="margin-right:10px;color:#777777;"><?php echo $projectData[$i]['start_date_month']." ".$projectData[$i]['start_date_year']." - ".$projectData[$i]['end_date_month']." ".$projectData[$i]['end_date_year'];?></h5>

                    </div>
                    <h3 class="m-l-15 m-b-0">Role : <?php echo $projectData[$i]['project_role'];?></h3>
                    <?php
                    if(!empty($projectData[$i]['project_link'])){
                        ?>
                        <div class="m-l-15 clearfix">
                            <a class="text-decoration-none" href="<?php echo $projectData[$i]['project_link'];?>">Link: <?php echo $projectData[$i]['project_link'];?></a>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="m-l-15 clearfix">
                        <p class=""><strong>Skills enhanced:</strong> <?php $objFunctions->listAllStrengthOnProfile($projectData[$i]['project_strength']);?></p>
                    </div>
                        <!-- <div class="col-md-6">
                            <p class="pl-2">For mentor/expert/recruiter: No career path, skills, strength, short bio and other education material, no project</p>
                        </div> -->

                    </div>
                    <?php
                }
            }else{
                ?>
                <div class="projects">
                 <div class="p-20">
                    <p></p><h3 style="text-align:center; font-size:12px; color:#ccc;">No project added as of now.</h3><p></p>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
    <?php 
}
?>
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
    <div style="padding-bottom: 17px;text-align: center"><a href="https://www.sociocharge.com/brands" style="color:grey" >Businesses</a>  | 
     <a href="https://www.sociocharge.com/causes" style="color:grey" >NGOs</a></div><br><br>     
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

</div> <!------------------------------ col_detail ends -------------------------->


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


    $(".popup").click(function () {
        var $this = $(this);
        const videoId = getEmbdedLink($this.data("link"));
        var $iframe = $("<iframe class='profileVideo' style='width: 100%;height: 360px;'>").attr("src", "//www.youtube.com/embed/"+videoId);
        var $title = $("<h1>").text($this.data("title"));
        $("#video-view").html($title).append($iframe);
        $iframe.wrap("<div class='class-video'>");
        $('#flipFlop').modal('show');
    }); 

    $('#flipFlop').on('hidden.bs.modal', function () {
        $("#flipFlop iframe").attr("src", $("#flipFlop iframe").attr("src"));
    });

    function getEmbdedLink(url) {
    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);

        return (match && match[2].length === 11)
        ? match[2]
        : null;
    } 
</script>


</body>
</html>
