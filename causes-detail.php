<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions = new Functions();
$objUiProducts = new UiProducts();
$objProducts = new AllProducts();

if($_REQUEST['pid']!='' && $_REQUEST['cid']!='')
{
  $objRow = $objFunctions->getCause($_REQUEST['pid']);
  if($_REQUEST['cid']=='0'){
    $catname = 'All';
    $socio = $objRow->company_name;
  }
  else{

    $catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
    $socio = $catname->category;
  }
  $objRsCust = $objFunctions->customersbyCause($_REQUEST['pid']);
  $objRsSocio = $objFunctions->brandbySocios($_REQUEST['pid']);
  $campaigns = $objProducts->getCampaignsOfCause($_REQUEST['pid']);
}
elseif($_REQUEST['acode']!='' && $_REQUEST['cid']!='')
{
  $objRow = $objFunctions->getCause($_REQUEST['cid']);
  $objRsCust = $objFunctions->customersbyCause($objRow->vendor_id);
    //$socio = 'Socios';
  $socio = $objRow->company_name;
}
else
{
  header('Location: index.php');
}

$title = "Social organisation as a force for good. Learn about ".$objRow->company_name;

$url = 'https://www.sociocharge.com/cause/'.str_replace(" ","-",$objRow->company_name)."-0-".$_REQUEST['pid'];

$metatitle=$objRow->company_name;
$metakeyword=$objRow->company_name;
$metadesc=$objRow->company_name;
//$norate = $this->sociosReviews($objRow->vendor_id,'rate','cause');
$ogimage = $objRow->logo; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <style type="text/css">
   .detail-col .engagements h4 {
    font-size: 16px;
    margin: 0;
    border-bottom: none!important; 
  }
  .engagementsTabs > li > a{
    color: #777777!important;
  }
@media only screen and (max-width: 600px) {
  .engagementsTabs > li > a{
    font-size: 10px;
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

  #brandTab > ul > li > div > h6,#campaignsTab > ul > li > div > h6,#challengesTab > ul > li > div > h6,#initiativesTab > ul > li > div > h6{
    margin-top: 0px!important;
    margin-bottom: 2px!important;
  }

  #brandTab, #campaignsTab, #challengesTab,#initiativesTab{
    width: 100%
  }

  .d-ngo{
    display: flex!important;
    align-items: center;
  }

  .tab-content > div> ul > li > div > h6 > a{
    color: #777777!important;
  }

  .columnTemp{
  margin-right: 15px;
  margin-top: 10px;
}
</style>
</head>
<?php include("head.php")?>

<body>
  <?php


  if($_REQUEST['acode']==''){
    include("header_ini.php");
  }
  if($objRow->logo!='')
  {
    $img = $strUploadUrl.$objRow->logo;
  }
  else
  {
    $img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
  }


  $category = $objFunctions->getCategoryName($objRow->category);
  $noreview = $objFunctions->sociosReviews($objRow->vendor_id,'review','cause');
  $norate = $objFunctions->sociosReviews($objRow->vendor_id,'rate','cause');

  if($_SESSION['uid']!='') 
  {
    $id = 'brand-'.$objRow->vendor_id.'-'.$objRow->company_name;
  }
  else {
    $id = 'login';
  }

  $totalcs = $objFunctions->sociosContribute($_REQUEST['pid'],'cause');
  if($totalcs=='') {
    $totalcs=0;
  }
                  // var_dump($_REQUEST['pid']);

  ?>

  <div class="container initiatives-detail">       
    <!-- Middle post start-->
    <div class="col_detail">
      <div class="initiatives_cover" style="background-image: url(<?=$strSiteUrl?>img_ini/social_organisation.png);">
        <div class="image">
          <figure><img src="<?=$img;?>"></figure>
        </div>
        <div class="name">
          <p><?=$category;?></p>
        </div>

        <?php if($_REQUEST['acode']==''){?>
          <div class="action text-right">
            <ul class="list-inline m-b-10">                    
              <li class="dropdown">
                <a href="javascript:void(0)" class="btn btn-default" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><i class="i share"></i><span class="hidden-xs">Share</span></a>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                  <li><a href="<?='http://www.facebook.com/sharer.php?u='.urlencode($url).''?>" target="_blank"><i class="i facebook"></i> Share with Facebook</a></li>
                  <!-- <li><a href="#" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>-->
                  <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=urlencode($url)?>" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>
                  <li class="hidden-lg"><a href="whatsapp://send?text=Social organisation as a force of good. Learn more about <?=$objRow->company_name?> - <?=urlencode($url)?>" target="_blank"><i class="i whatsapp"></i> Share with WhatsApp</a></li>
                </ul>
              </li>
            </ul>
          </div>  
        <?php }?>

      </div>
      <div class="initiatives_info">
        <div class="name">
          <h3><?php echo($objRow->company_name);?></h3>
          <ul class="review list-inline m-l-0 m-b-0">
            <li><?= $norate;?> </li>
            <li>
              <div class="product-rate"><div class="product-rating" style="width:<?=($norate*20)?>%"></div></div>
            </li>
            <li><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="ratereview text-black" id="<?=$id?>"><?= $noreview;?> Reviews</a></li>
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

         <?php if($_REQUEST['acode']==''){?>
          <h3>Socios Received : <span class="text-success"><?=$totalcs?></span></h3>
        <?php }?>


      </div>
    </div>
    <?php if($_REQUEST['acode']!=''){?>
      <center><p class="p-t-10">
        <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
        <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
      </p></center>
    <?php }?>


    <div class="detail-col">
     <?php #if($_REQUEST['acode']==''){?>
      <div class="left-col hidden">
        <!-- Explore Causes List Start -->
        <div class="card list_widget m-b-15">
          <h4 class="p-20">Brands with shared purpose</h4>
          <ul class="list-unstyled list m-l-0 m-b-0 p-20">
            <?php
                                              // while($objRow1 = mysqli_fetch_object($objRsSocio)){
                                              // $c = explode(",",$objRow1->category);
                                              // $cname = $objFunctions->getCategoryName($c[0]);
            ?>
            <li>
              <figure>
                <img src="https://www.sociocharge.com/members/upload/<?php #echo $objRow1->logo?>" class="img-responsive img-circle">                  
              </figure>
              <div>
                <h6><a href="/brand/<?php #echo str_replace(" ","-",$objRow1->company_name)?>-<?php #echo $objRow1->vendor_id?>"><?php #echo $objRow1->company_name?></a></h6>
              </div>
            </li>
            <?php 
                                            #}
            ?> 
          </ul>
        </div>
        <!-- Explore Causes List End -->
      </div>

      <?php #}?>

      <div class="right-col" style="width:100%;">
        <div class="card description m-b-15">
          <?php if($_REQUEST['acode']==''){?>
            <h4 class="p-20">About <?php echo($objRow->company_name);?> </h4>
          <?php } ?>
          <div class="p-20">
            <p class="m-b-0"> Working Since: <b><?php echo($objRow->est_year);?></b> | 
             Registration Number: <b><?php echo($objRow->regist_num);?></b></p> 
             <p></p>
             <p><?php echo(nl2br($objRow->descr));?></p>
           </div>
         </div>
         <div class="card description engagements m-b-15 p-0">
          <h4 class="p-20">ENGAGEMENTS</h4>
          <ul class="nav nav-tabs engagementsTabs">
            <li class="active"><a data-toggle="tab" href="#initiativesTab">Initiatives</a></li>
            <li><a data-toggle="tab" href="#campaignsTab">Campaigns</a></li>
            <li><a data-toggle="tab" href="#challengesTab">Challenges</a></li>
            <li><a data-toggle="tab" class="" href="#brandTab">Brands</a></li> 
          </ul>

          <div class="tab-content" style="display: block;">
            <div id="initiativesTab" class="tab-pane fade in active p-18">
              <!-- <h3>Initiatives</h3>  -->
              <?php echo $objUiProducts->listCampIniProfile($_REQUEST['pid'],"cause");?>
            </div> 
            <div id="campaignsTab" class="tab-pane fade in p-18">
              <!-- <h3>Campaigns</h3>  -->
              <!-- Campaigns start -->
        <?php if($campaigns->num_rows > 0){?> 
             <ul class="list-inline list m-l-0 m-b-0">
              <?php
              // var_dump($objRsSocio->num_rows);
              while($campaignsData = mysqli_fetch_object($campaigns)){
                ?>
               <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                  <figure>
                    <?php
                    if(!empty($campaignsData->image)){
                      ?>
                      <img style="height:50px;width: 50px;" src="https://www.sociocharge.com/members/upload/<?php echo $campaignsData->image;?>" class="img-responsive img-circle">
                      <?php
                    }else{
                      ?>
                      <img style="height:50px;width: 50px;" src="https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge" class="img-responsive img-circle">
                      <?php
                    }
                    ?>
                  </figure>
                 <div class="m-l-10">
                    <h6><a href="https://www.sociocharge.com/campaign.php?cid=<?php echo $campaignsData->id;?>"><?php echo $campaignsData->camp_name;?></a></h6>
                  </div>
                </li>
              <?php }?> 
            </ul>   
          <?php }else{
$brandName = $objRow->company_name;
  if($_SESSION['adminid'] == $objRow->vendor_id){
    echo "You yet to be a part of a campaign on the platform.";
  }else{
    echo "".$brandName." is yet to be a part of a campaign on the platform.";
  }
}?>
            </div>
            <div id="challengesTab" class="tab-pane fade p-18">
              <!-- <h3>Challenges</h3>  -->
               <?php $objUiProducts->listEngagementChallengeByOrganisationId($_REQUEST['pid']);?>
            </div>
            <div id="brandTab" class="tab-pane fade p-18">
             <!-- <h4 class="p-20">Brands with shared purpose</h4> -->
              <?php if($campaigns->num_rows > 0){?> 
             <?php if($_REQUEST['acode']==''){?>
                <!-- Explore Causes List Start --> 
                  <ul class=" row list-inline list m-l-0 m-b-0">
                    <?php
                    while($objRow1 = mysqli_fetch_object($objRsSocio)){
                      $c = explode(",",$objRow1->category);
                      $cname = $objFunctions->getCategoryName($c[0]);?>
                      <li class="col-12 col-sm-4 col-md-4 col-lg-4 d-ngo m-b-10 m-t-5">
                        <figure>
                          <img style="height: 50px;width: 50px;" src="https://www.sociocharge.com/members/upload/<?php echo $objRow1->logo;?>" class="img-responsive img-circle">                  
                        </figure>
                       <div class="m-l-10">
                          <h6><a href="/brand/<?php echo str_replace(" ","-",$objRow1->company_name)?>-<?php echo $objRow1->vendor_id;?>"><?php echo $objRow1->company_name;?></a></h6>
                        </div>
                      </li>
                    <?php }?> 
                  </ul> 
                <!-- Explore Causes List End -->
            <?php }?>
             <?php }else{
$brandName = $objRow->company_name;
  if($_SESSION['adminid'] == $objRow->vendor_id){
    echo "You yet to engage with brands on the platform.";
  }else{
    echo "".$brandName." is yet to engage with brands on the platform.";
  }
}?>
          </div> 
        </div>
      </div>
      <?php if($_REQUEST['acode']==''){?>

       <div class="card description m-b-15">
        <h4 class="p-20">Reviews</h4>
        <div class="comment">
          <ul class="comment_list list-inline m-b-0 m-l-0">
           <?php $objFunctions->viewReviews($objRow->vendor_id,'cause');?>
         </ul>
       </div>


       <h4 class="p-20" align="center"><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="ratereview btn btn-success btn-block" id="<?=$id;?>">Click to add your review</a></h4>
     </div>
   <?php }?>

 </div>
</div>

</div>

<?php if($_REQUEST['acode']==''){?>

  <!-- Right widget start -->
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
          <?=$objUiProducts->listCampIni($camp->id,'me')?>            
        </div>
        <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
      </div>            
    </div>
-->
    <!-- Initiatives end -->


    <div class="card list_widget m-b-15">
     <h4 class="p-20">Recently joined NGOs</h4>
     <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
      <?php $objFunctions->listExploreCauses();?>
    </ul>
    <a href="/causes" class="btn btn-link btn-block view_more">View More</a>
  </div>


</div>

<?php }?>



</div>



<!-- Modal -->
<?php if($_REQUEST['acode']==''){?>


  <div class="modal fade" id="rateReview" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Ratings and Reviews</h4>
        </div>
        <?php if($_SESSION['uid']!=''){
          ?>
          <div class="reviewmsg" id="reviewmsg"></div> 
          <form name="frmrate" method="post">
            <input type="hidden" id="vid" name="vid" value="cause-<?=$objRow->vendor_id?>">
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
 <?php
 include("footer.php");

}?>
<link href="/css/star-rating.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?=$strSiteUrl ?>/js/star-rating.js" type="text/javascript"></script>
<script language="javascript">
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
    //  alert('updrr.php?'+dataString);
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
  });
</script>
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
<script src="<?=$strSiteUrl ?>js/jquery.touchSwipe.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="<?=$strSiteUrl ?>js/theia-sticky-sidebar.js"></script>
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

  </body>
  </html>
