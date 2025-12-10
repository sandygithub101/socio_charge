<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions = new Functions();
$objUiProducts = new UiProducts();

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

$title = "Social organisation as a force of good. Sharing about ".$objRow->company_name;
$metatitle=$objRow->company_name;
$metakeyword=$objRow->company_name;
$metadesc=$objRow->company_name;
//$norate = $this->sociosReviews($objRow->vendor_id,'rate','cause');
$ogimage = $objRow->logo;
?>
<!DOCTYPE html>
<html lang="en">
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
                  

?>

<div class="container initiatives-detail">       
                    <!-- Middle post start-->
                    <div class="col_detail">
                                  <div class="initiatives_cover" style="background-image: url(<?=$strSiteUrl?>img_ini/cause.jpg);">
                                      <div class="image">
                                          <figure><img src="<?=$img;?>"></figure>
                                      </div>
                                      <div class="name full">
                                          <p><?=$category;?></p>
                                      </div>                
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
                                        <p class="p-t-10">
                                            <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
                                            <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
                                        </p>
                                        <?php }?>

                           <div class="detail-col">
                                        <div class="left-col">
                                          <!-- Explore Causes List Start -->
                                          <div class="card list_widget m-b-15">
                                              <div class="initiatives carousel slide" id="causes-supported" data-ride="carousel">
                                                  <h4 class="p-20">
                                                      <span>Supported by Brands</span>
                                                      <p class="controls m-b-0">
                                                          <!-- Controls -->
                                                          <a href="#causes-supported" role="button" data-slide="prev">
                                                              <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                                              <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a href="#causes-supported" role="button" data-slide="next">
                                                              <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                                              <span class="sr-only">Next</span>
                                                          </a>
                                                      </p>
                                                  </h4>


                                                  <!-- Wrapper for slides -->
                                                  <div class="carousel-inner" role="listbox">
                                                      <div class="item p-20 active">
                                                          <ul class="list-unstyled list m-l-0 m-b-0">
                                                             <?php

                                                            while($objRow1 = mysqli_fetch_object($objRsSocio)){
                                                            $c = explode(",",$objRow1->category);
                                                           $cname = $objFunctions->getCategoryName($c[0]);?>
                                                                  <li>
                                                                  <figure>
                                                                    <img src="https://www.sociocharge.com/members/upload/<?=$objRow1->logo?>" class="img-responsive img-circle">                  
                                                                  </figure>
                                                                  <div>
                                                                    <h6><a href="/brand/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$objRow1->vendor_id?>"><?=$objRow1->company_name?></a></h6>
                                                                  </div>
                                                                </li>
                                                          <?php }?> 
                                                          </ul>
                                                      </div>
                                                  </div>

                                                </div>
                                              </div>
                                              <!-- Explore Causes List End -->
                                          </div>

                                      

                                        <div class="right-col">
                                          <div class="card description m-b-15">
                                            <h4 class="p-20">About <?php echo($objRow->company_name);?> </h4>
        
                                              <div class="p-20">
                                                <p class="m-b-0"> Working Since: <b><?php echo($objRow->est_year);?></b> | 
                                               Registration Number: <b><?php echo($objRow->regist_num);?></b></p> 
                                               <p></p>
                                              <p><?php echo(nl2br($objRow->descr));?></p>
                                            </div>
                                          </div>
                                                   <div class="card description m-b-15">
                                                        <h4 class="p-20">Reviews</h4>
                                                        <div class="comment">
                                                          <ul class="comment_list list-inline m-b-0 m-l-0">
                                                             <?php $objFunctions->viewReviews($objRow->vendor_id,'cause');?>
                                                          </ul>
                                                        </div>
                                                        
                                                        <?php if($_REQUEST['acode']==''){?>
                                                        <h4 class="p-20" align="center"><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="ratereview text-black" id="<?=$id;?>">Add about your experience with <?=$objRow->company_name;?></a></h4>
                                                          <?php }?>

                                                          
                                                     </div>


                                       </div>
                          </div>
                           
                                </div>
                                <!-- Right widget start -->
                                <div class="col_widget">
                                    <!-- Initiatives start -->
                                    <div class="card m-b-15">
                                      <div class="initiatives carousel slide" id="carousel-example-generic" data-ride="carousel">
                                        <h4 class="p-20">
                                          <span>Initiatives</span>
                                          <p class="controls m-b-0">
                                            <!-- Controls -->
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
                                        <!-- Wrapper for slides -->
                                        <div class="carousel-inner" role="listbox">
                                          <?=$objUiProducts->listCampIni($camp->id,'me')?>            
                                        </div>
                                        <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
                                      </div>            
                                    </div>
          
                                <!-- Initiatives end -->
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
<?php if($_REQUEST['acode']==''){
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
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>    
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="<?=$strSiteUrl ?>js/less.min.js" ></script>
    <script src="<?=$strSiteUrl ?>js/bootstrap.min.js"></script>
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
