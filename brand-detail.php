<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions = new Functions();
$objUiProducts = new UiProducts();
$objProducts = new AllProducts();
$objUiUsers = new UiUsers();
if($_REQUEST['pid']!='')
{
  $limit = 'limit 0,6';
  $objRow = $objFunctions->getBrand($_REQUEST['pid']);
  $socio = $objFunctions->sociosContribute($_REQUEST['pid'],'vendor_id');
  $objRsSocio = $objFunctions->sociosbyBrand($_REQUEST['pid']);
  // $allCause = $objFunctions->getFromCampaignByVendorId($_REQUEST['pid']);
  // var_dump(array_unique(array_filter($allCause)));
  $objRsSocioEngageProfile = $objFunctions->sociosbyBrandProfile($_REQUEST['pid'],$limit);
  $objRsCust = $objFunctions->customersbyBrand($_REQUEST['pid']);
  $lastSocio = $objFunctions->getLastContribute($_REQUEST['pid']);
  $campaigns = $objProducts->getCampaignsOfBrands($_REQUEST['pid']);
  $campaignsEngageProfile = $objProducts->getCampaignsOfBrandsProfile($_REQUEST['pid']);
}
else
{
  header('Location: index.php');
}
$useractivityId = $objFunctions->getUserIdFromVendorTable($objRow->email);

if(!empty($useractivityId)){
  $countOfActivity = $objFunctions->getUserActivityCount($useractivityId->id);
}

$title = "Business as a force for good. Learn about ".$objRow->company_name;
$url= 'https://www.sociocharge.com/brand/'.str_replace(' ','-',$objRow->company_name).'-'.$objRow->vendor_id;

$metatitle=$objRow->company_name;
$metakeyword=$objRow->company_name;
$metadesc=$objRow->company_name;
$ogimage = $objRow->logo;
// var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">
<title><?=$title?></title>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#2aa301">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
  <title><?=$title?></title>

  <!-- Less Css -->
  <link rel="stylesheet/less" type="text/css" href="<?=$strSiteUrl ?>less/styles.less" />
  <link href="https://www.sociocharge.com/css/default.css" rel="stylesheet">
  <meta name="title" content="<?=$title?>" />
  <meta name="keywords" content="<?=$title?>" />
  <meta name="description" content="<?=$title?>" />

  <link rel="canonical" href="https://www.sociocharge.com/brand/<?=str_replace(' ','-',$objRow->company_name)?>-<?=$objRow->vendor_id?>"/>
  <meta property="og:title" content="<?=$title?>" />
  <meta property="og:description" content="<?php echo(substr($objRow->description,0,100));?>" />
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="<?=$share_url?>" />
  <meta name="image" property="og:image" content="<?=$strUploadUrl.$objRow->logo?>" />
  <meta property="og:type" content="article" />
  <!--favicon-->
  <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
  <style>
    .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
    .loading-logo{width:250px;}
    .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
    .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
    @keyframes bluebar{50%{left:96px;}}     

     .detail-col .engagements h4 {
      font-size: 16px;
      margin: 0;
      border-bottom: none!important; 
  }
  .engagementsTabs > li > a{
    color: #777777!important;
  }

  .tab-content > div> ul > li > div > h6 > a{
    color: #777777!important;
  }

  @media only screen and (max-width: 600px) {
  .engagementsTabs > li > a{
    font-size: 9px;
    padding: 10px 12px;
  }
}
  .engagementsTabs > li.active > a, .engagementsTabs > li.active > a:hover, .engagementsTabs > li.active > a:focus {
      color: #33cc00!important;
      cursor: default;
      background-color: #fff;
      border: none;
      border-bottom-color: rgb(221, 221, 221);
      border-bottom: 2px solid #33cc00!important;
  }

  #ngoTab > ul > li > div > h6 , #initiativesTab > ul > li > div > h6 ,#campaignsTab > ul > li > div > h6,#challengesTab > ul > li > div > h6{
    margin-top: 0px!important;
    margin-bottom: 2px!important;
  }

  #ngoTab, #initiativesTab, #campaignsTab, #challengesTab{
    width: 100%
  }

  .d-ngo{
    display: flex!important;
    align-items: center;
  }
.columnTemp{
  margin-right: 15px;
  margin-top: 10px;
}
  </style>

  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-76506125-1');
  </script>

  <script language="javascript" src="https://code.jquery.com/jquery-1.8.3.js"></script>

  <script type="text/javascript">

    $(document).ready(function () {

     $(".ratereview").click(function(e){

      var id = $(this).attr('id');
      $("#vid").val(id);
      $("#reviewmsg").html('');
    });
     $("#submit1").click(function(e){
      var vid = $("#vid").val();
      var rating = $("#rating").val();
      var title = $("#title").val();
      var comment = $("#comment").val();
      var dataString = 'vid='+vid+"&rating="+rating+"&title="+title+"&comment="+comment;
      //alert('updrr.php?'+dataString);
      $.ajax({
        type: "POST",
        url: "/updrr.php",
        data: dataString,
        success: function(data){
      //alert(data);
      $("#rating").val('');
      $("#title").val('');
      $("#comment").val('');
      $("#reviewmsg").html(data);
      
      //$("#que").hide();
      //$("#quetype").hide();
    }
  });

    });

     $("#csri").click(function(){
      $("#dscr").hide();
      $("#csr_p").hide();
      $("#csr_i").show();
      $("#csri").attr('class','active');
      $("#descr").removeClass("active");
      $("#csrp").removeClass("active");

      $("#descr").parent().removeClass("active");
      $("#csrp").parent().removeClass("active");
      $("#csri").parent().addClass("active");
    })
     $("#descr").click(function(){
      $("#dscr").show();
      $("#csr_p").hide();
      $("#csr_i").hide();
      $("#descr").attr('class','active');
      $("#csri").removeClass("active");
      $("#csrp").removeClass("active");

      $("#csrp").parent().removeClass("active");
      $("#csri").parent().removeClass("active");
      $("#descr").parent().addClass("active");
    })
     $("#csrp").click(function(){
      $("#dscr").hide();
      $("#csr_p").show();
      $("#csr_i").hide();
      $("#csrp").attr('class','active');
      $("#csri").removeClass("active");
      $("#descr").removeClass("active");

      $("#descr").parent().removeClass("active");
      $("#csri").parent().removeClass("active");
      $("#csrp").parent().addClass("active");
    })
   });
 </script>
</head>

<body>

  <!-- Getting the main parameters from DB -->

  <?php 
  if($_REQUEST['acode']==''){
    include("header_ini.php");
  }
  if($socio=='') $socio=0;

  if($objRow->logo!='')
  {
    $img = $strUploadUrl.$objRow->logo;
  }
  else
  {
    $img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
  }
  if($objRow->category!=''){
    $category = $objFunctions->getCategoryName($objRow->category);
  }

  $noreview = $objFunctions->sociosReviews($objRow->vendor_id,'review','brand');
  $norate = $objFunctions->sociosReviews($objRow->vendor_id,'rate','brand');

  if($_SESSION['uid']!='') $id = 'brand-'.$objRow->vendor_id.'-'.$objRow->company_name;
  else $id = 'login';
  ?>


  <div class="container initiatives-detail">       
    <!-- Middle post start-->
    <div class="col_detail">
      <div class="initiatives_cover" style="background-image: url(<?=$strSiteUrl?>img_ini/business.png);">
        <div class="image">
          <figure><img src="<?=$img?>"></figure>
        </div>
        <div class="name full">
          <p><?php echo $category;?></p>
        </div>
        <div class="action text-right">
          <ul class="list-inline m-b-10">                    
            <li class="dropdown">
              <a href="javascript:void(0)" class="btn btn-default" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><i class="i share"></i><span class="hidden-xs">Share</span></a>
              <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                <li><a href="<?='http://www.facebook.com/sharer.php?u='.urlencode($url).''?>" target="_blank"><i class="i facebook"></i> Share with Facebook</a></li>
                <!-- <li><a href="#" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>-->
                <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=urlencode($url)?>" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>
                <li class="hidden-lg"><a href="whatsapp://send?text=Business as a force for good. Learn more about <?=$objRow->company_name?> - <?=$url?>" target="_blank"><i class="i whatsapp"></i> Share with WhatsApp</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
      <div class="initiatives_info">
        <div class="name">   
          <h3><?=$objRow->company_name;?></h3>
          <ul class="review list-inline m-l-0 m-b-0">
            <li><?= $norate;?> </li>
            <li>
              <div class="product-rate"><div class="product-rating" style="width:<?=($norate*20)?>%"></div></div>
            </li>
            <li><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="ratereview text-black" id="<?=$id;?>"><?= $noreview;?> Reviews</a></li> 
          </ul> 
                <?php
                if(!empty($objRow->relevant)){
                    ?>
                    <div style="display:flex;">
                        <?php $objFunctions->showSDGs($objRow->relevant,"limit 0,3");?>
                    </div>
                <?php } ?> 
        </div>

        <div class="action">
          <ul class="list-inline social-img m-b-0">
           <?php
           $objFunctions->custParticipate($objRsCust);
           ?>
         </ul>
         <h3>Socios Invested: <span class="text-success"><?=$socio;?></span></h3>
       </div>
     </div>

     <div class="detail-col">
      <div class="left-col hidden">


        <!-- Campaigns start -->
        <?php if(sizeof($campaigns)>0) {?>
          <div class="card m-b-15">

            <div class="initiatives carousel slide" id="campaigns-carousel" data-ride="carousel">

              <h4 class="p-20">
                <span>Campaigns</span>
                <p class="controls m-b-0">
                  <!-- Controls -->
                  <a href="#campaigns-carousel" role="button" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                  </a>
                  <a href="#campaigns-carousel" role="button" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </p>
              </h4>

              <!-- Wrapper for slides -->
              <div class="carousel-inner" role="listbox">

                <?php


                echo '<div class="item p-20 active">

                <div class="caption">
                <img src="'.$strUploadUrl.$campaigns->image.'" alt="...">
                <h5><a href="/campaign.php?cid='.$campaigns->id .'">'.$campaigns->camp_name.'</a></h5>
                <p>Socios Invested : '.$objFunctions->sociosContribute($campaigns->id,'camp_id').'</p>
                </div>
                </div>';

                ?> 
              </div>
            </div>            
          </div>

          <?PHP }?>


          <!-- Initiatives end -->


          <!-- Explore Causes List Start -->
          <div class="card list_widget m-b-15 hidden-xs">
            <h4 class="p-20">NGOs Engaged</h4>
            <ul class="list-unstyled list m-l-0 m-b-0 p-20">
              <?php
              // while($objRow1 = mysqli_fetch_object($objRsSocio)){
              //   $c = explode(",",$objRow1->category);
              //   $cname = $objFunctions->getCategoryName($c[0]);
              //   $n= $objFunctions->sociosContribute($objRow1->vendor_id,'cause');
              //   if($n=='') $n=0;
                ?>
                <li>
                  <figure>
                    <img src="https://www.sociocharge.com/members/upload/<?=$objRow1->logo?>" class="img-responsive img-circle">                  
                  </figure>
                  <div>
                    <h6><a href="/cause/<?php #echo str_replace(" ","-",$objRow1->company_name)?>-<?php #cho $cname?>-<?php #echo $c[0]?>-<?php #echo $objRow1->vendor_id?>"><?php #echo $objRow1->company_name?></a></h6>
                    <span class="socio">Socios Received : <?php #echo $n; ?> </span>
                  </div>
                </li>
              <?php #}?> 
            </ul>                        
          </div>
        </div> <!-- addeded to test-->
        <!-- Explore Causes List End -->

        <div class="right-col" style="width:100%;">
          <div class="card description m-b-15">
            <h4 class="p-20">About <?php echo($objRow->company_name);?></h4>
            <div class="p-20">
              <p><?php echo(nl2br($objRow->description));?></p>
            </div>
          </div>

          <div class="card description m-b-15">
            <h4 class="p-20">Purpose</h4>
            <div class="p-20">
              <p><?php echo(nl2br($objRow->csr_policy));?></p>
            </div>
          </div>

          <div class="card description m-b-15">
            <h4 class="p-20">Social Impact</h4>
            <div class="p-20">
              <p><?php echo(nl2br($objRow->csr_impact));?></p>
            </div>
          </div>

          <style type="text/css">
            @media only screen and (max-width: 600px) {
              .alert-msg{
                padding: 5px!important;
              }
              .alert-msg > div { 
                display: block!important; 
              }
            }
            .alert-msg{
              clear: both;
              padding: 0px!important;
position: relative;
            }
            .bd-img{
              float: left;
            }
            .bd-text{
              padding: 6px;
              /*float: left;*/
            }

            .bd-link{
              float: right;
              padding: 6px;
              position: absolute;
              top: 0;
              right: 0;
            }
          </style>
          <div class="card description m-b-15">
            <h4 class="p-20">Activity</h4>
            <div class="p-20">
              <p><?php if(!empty($useractivityId)){ echo $objUiUsers->activity('',0,2,$useractivityId->id); }else{ echo "No activity found";}?></p>
            </div>
            <?php
            if($countOfActivity->total > 1){
              ?>
              <h4 class="p-20" align="center"><a href="https://www.sociocharge.com/user_activity.php?id=<?php echo $useractivityId->id;?>" class="btn btn-success btn-block">View more activity</a></h4>
              <?php
            }
            ?> 
          </div>
          <div class="card description engagements m-b-15 p-0">
    <h4 class="p-20">ENGAGEMENTS</h4>
    <ul class="nav nav-tabs engagementsTabs">
        <li class="active"><a data-toggle="tab" href="#initiativesTab">Initiatives</a></li>
        <li><a data-toggle="tab" href="#campaignsTab">Campaigns</a></li>
        <li><a data-toggle="tab" href="#challengesTab">Challenges</a></li>
        <li><a data-toggle="tab" class="" href="#ngoTab">NGOs</a></li> 
    </ul>

    <div class="tab-content" style="display: block;">
        <div id="initiativesTab" class="tab-pane fade in active p-20">
           <?php echo $objUiProducts->listCampIniProfile($_REQUEST['pid'],"brand");?>
        </div>

        <div id="campaignsTab" class="tab-pane fade in p-20">
          <!-- Campaigns start -->
          <?php
if($campaignsEngageProfile->num_rows > 0){
 ?>
      <ul class="list-inline list m-l-0 m-b-0">
              <?php
              // var_dump($campaignsEngageProfile->num_rows);
              while($campaignsobjRow1 = mysqli_fetch_object($campaignsEngageProfile)){
                // var_dump($campaignsobjRow1);
                $scInvestProfile = $objFunctions->sociosContribute($campaignsobjRow1->id,'camp_id');
                if(!empty($campaignsobjRow1->image)){
                  $campImage = $strUploadUrl.$campaignsobjRow1->image;
                }else{
                  $campImage = "https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge";
                } 

                if(!empty($scInvestProfile)){
                  $scInvestProfileshow = $scInvestProfile;
                }else{
                  $scInvestProfileshow = "0";
                }
                ?>
                <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                  <figure>
                    <img style="height:50px;width: 50px;" src="<?php echo $campImage;?>" class="img-responsive img-circle">    
                  </figure>
                  <div class="m-l-10">
                    <h6><a href="https://www.sociocharge.com/campaign.php?cid=<?php echo $campaignsobjRow1->id?>"><?php echo $campaignsobjRow1->camp_name;?></a></h6>
                    <span class="socio">Socios Invested: <?php echo $scInvestProfileshow;?></span>
                  </div>
                </li>
              <?php }?> 
            </ul>      
  <?php 
}else{
  $brandName = $objRow->company_name;
  if($_SESSION['adminid'] == $objRow->vendor_id){
    echo "You yet to create a campaign on the platform.";
  }else{
    echo "".$brandName." is yet to create a campaign on the platform.";
  }
}
  ?> 
          <!-- Campaigns end -->

</div>
<div id="challengesTab" class="tab-pane fade p-20">
  <!-- <h3>Challenges</h3> -->
   <?php $objUiProducts->listEngagementChallengeByOrganisationId($_REQUEST['pid'],"brand");?>
</div>
<div id="ngoTab" class="tab-pane fade p-20">
 <?php
if($objRsSocioEngageProfile->num_rows > 0){
 ?>
 <!-- <h4 class="p-20">NGOs Engaged</h4> -->
      <ul class=" row list-inline list m-l-0 m-b-0">
              <?php
              // var_dump($objRsSocio->num_rows);
              while($objRow1 = mysqli_fetch_object($objRsSocioEngageProfile)){
                $c = explode(",",$objRow1->category);
                $cname = $objFunctions->getCategoryName($c[0]);
                $n= $objFunctions->sociosContribute($objRow1->vendor_id,'cause');
                if($n=='') $n=0;
                ?>
                <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                  <figure>
                    <img style="height:50px;width:50px;" src="https://www.sociocharge.com/members/upload/<?=$objRow1->logo?>" class="img-responsive img-circle">                  
                  </figure>
                  <div class="m-l-10">
                    <h6><a href="/cause/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$cname?>-<?=$c[0]?>-<?=$objRow1->vendor_id?>"><?=$objRow1->company_name?></a></h6>
                    <span class="socio">Socios Received : <?=$n; ?> </span>
                  </div>
                </li>
              <?php }?> 
            </ul>      
  <?php 
}else{
$brandName = $objRow->company_name;
  if($_SESSION['adminid'] == $objRow->vendor_id){
    echo "You yet to engage with NGOs on the platform.";
  }else{
    echo "".$brandName." is yet to engage with NGOs on the platform.";
  }
}
  ?> 
</div> 
</div>
</div>
          <div class="card description m-b-15">
            <h4 class="p-20">Reviews</h4>
            <div class="comment">
              <ul class="comment_list list-inline m-b-0 m-l-0">
               <?php $objFunctions->viewReviews($objRow->vendor_id,'brand');?>
             </ul>
           </div>
           <h4 class="p-20" align="center"><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="ratereview btn btn-success btn-block" id="<?=$id;?>">Click to add your review</a></h4>
         </div>

<!--
                    <?php $total = $objFunctions->sociosReviews($objRow->vendor_id,'review','brand')?>

                    <div class="card description m-b-15" id="rateReview">
    

                        <div class="comment">
                            <ul class="comment_list list-inline m-b-0 m-l-0">Write your review
                                <div class="comment_header">
                                  <?php //$objFunctions->viewReviews($objRow->vendor_id,'brand') ?>
                                </div>
                            </ul>

                            <div class="comment_post p-20">

                              <figure><img src="https://randomuser.me/api/portraits/women/10.jpg" class="img-responsive img-circle"></figure>
                              <textarea class="form-control" rows="1" placeholder="New Comment"></textarea>
                              <button class="btn btn-success">Post</button>
                            </div>
                        </div>
  

                    </div> 
                  -->
                </div>

              </div>
            </div>

            <!-- Left widget start -->
            <div class="col_widget">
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
                    <?=$objUiProducts->listCampIni($camp->id,'me');?>            
                  </div>
                  <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
                </div>            
              </div>
            -->
              <!-- Initiatives end -->


              <div class="card list_widget m-b-15">
               <h4 class="p-20">Recently joined Businesses</h4>
               <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
                <?php $objFunctions->listExploreBrands();?>
              </ul>
              <a href="/brands" class="btn btn-link btn-block view_more">View More</a>
            </div>


          </div>
        </div>



        <!-- Modal -->
        <div class="modal fade" id="rateReview" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Ratings and Reviews</h4>
              </div>
              <?php if($_SESSION['uid']!=''){
    //  $contBrand = $objFunctions->brandSupport(); 
                ?>
                <div class="reviewmsg" id="reviewmsg"></div> 
                <form name="frmrate" method="post">
                  <input type="hidden" id="vid" name="vid" value="brand-<?=$objRow->vendor_id?>">

                  <div class="modal-body">
                    <div class="form-group">
                      <!--<label>Give Rating</label>-->
                      <input id="rating" value="0" type="text" name="rating" class="rating" data-min=0 data-max=5 data-step=0.2 data-size="sm" required title="">
                    </div>
                    <div class="form-group">
                      <!--<label>Title</label>-->
                      <input type="text" class="form-control" id="title" name="title" placeholder="Enter your title">
                    </div>
                    <div class="form-group m-b-0">
                      <!--<label>Comment</label>-->
                      <textarea class="form-control" rows="3" id="comment" name="comment" placeholder="Enter your comment"></textarea>
                    </div>
                  </div>
                  <div class="modal-footer text-right">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" name="submit" id="submit1" class="btn btn-success">Submit</button>
                  </div>
                </form>
              <?php } else{?>
               <div class="modal-body">
                 Kindly Login First
               </div>

             <?php }?>
           </div>
         </div>
       </div>
       <?php if($_REQUEST['acode']==''){
        include("footer.php");

      }?>
      <script src="https://www.sociocharge.com/js_ini/less.min.js" ></script>
      <link href="https://www.sociocharge.com/css/star-rating.css" media="all" rel="stylesheet" type="text/css"/>
      <script src="https://www.sociocharge.com/js/star-rating.js" type="text/javascript"></script>
      <script type="text/javascript">
        $('.causes-support-carousel').owlCarousel({
          loop:false,
          margin:15,
          nav:false,
          responsive:{
            0:{
              items:3
            },
            600:{
              items:3
            },
            1000:{
              items:7
            }
          }
        });
      </script>

      <script src="<?=$strSiteUrl;?>js/jquery.touchSwipe.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
      <script type="text/javascript" src="<?=$strSiteUrl;?>js/theia-sticky-sidebar.js"></script>
      <script>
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
    <style>body{display:block!important;}</style>
  </body>
  </html>
