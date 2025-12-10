<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
//if($_SESSION['username']=='')
//header("Location: index.php");
$id = $_REQUEST['cid'];
if($_REQUEST['postcomment']!='')
{
	$objProducts->setPostComment($_REQUEST,'CampaignPage');
	header("Location: campaign.php?cid=".$id."&updcom=1");
}

$camp = $objProducts->getCampaign($id);
$sup = $objProducts->iSupport($id,$_SESSION['uid'],'campaign');
//$t = mysqli_num_rows($products);
//if($t>12) $n = 12;
//else $n=$t;

$title = "Purpose driven actions - ".$camp->camp_name.", a campaign by ".$camp->company_name.". Engage for global good";


$metatitle=$camp->campname;
$metakeyword=$camp->campname;
$metadesc=substr($camp->descr,0,100);
$ogimage = $camp->image;

$url = "https://www.sociocharge.com/campaigns/".str_replace(" ","-",strtolower($camp->camp_name))."-".$camp->id;

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    
    <title><?=$title?></title>
<meta name="title" content="<?=$title?>" />
<meta name="keywords" content="<?=$title?>">
<meta name="description" content="<?php echo($metadesc);?>">

   <link rel="canonical" href="<?=$url?>">
  <meta property="og:title" content="<?=$title?>">
  <meta property="og:description" content="<?php echo($metadesc);?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="<?=$url?>">
  <meta property="og:image" content="<?=$strUploadUrl.$camp->image?>">
  <meta property="og:type" content="article">
    
    
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2aa301">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
    <style>
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}     
    </style>
    <!-- Less Css -->
    <link rel="stylesheet/less" type="text/css" href="/less/styles.less?12" />
    <link href="<?=$strCssUrl?>default.css" rel="stylesheet">
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
     <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>  
  </head>
  <body>
    <?php include("header_ini.php")?>
   
      <div class="container campaign-detail">       
        <!-- Middle post start-->
        <div class="col_detail">
            <div class="initiatives_cover" style="background-image: url(<?=$strUploadUrl.$camp->image?>);">
                <div class="image">
                    <figure><img src="<?=$strUploadUrl.$camp->logo?>" class="img-circle"></figure>
                </div>
                <div class="name">
                    <h2><?=$camp->camp_name?> by <?=$camp->company_name?></h2>
                </div>
                <script language="javascript">
                        $(document).ready(function(){
							 $("#iSupports").click(function(e){
								// alert("test123");
								id = $("#iSupport").val();
								var dataString = 'sid='+id+'&ctype=campaign';
								$.ajax({
										type: "POST",
										url: "/supportsave.php",
										data: dataString,
										success: function(data)
										{
										//	alert(data);
											if($.trim(data)=='not done')
											{
												alert("You have already supported this campaign.")
											}
											else{
											$("#iSupports").text('Supported');
											}
											
										}
										});
							 });
							});
                        </script>
                <div class="action text-right">
                    <ul class="list-inline m-b-10">
                    
                        
                        <li class="dropdown">
                          <a href="javascript:void(0)" class="btn btn-default" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><i class="i share"></i><span class="hidden-xs">Share</span></a>
                          <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                            <li><a href="<?='http://www.facebook.com/sharer.php?u='.urlencode($url).''?>" target="_blank"><i class="i facebook"></i> Share with Facebook</a></li>
                           <!-- <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?=$url?>&title=Happy to support - <?=$row->initiative?>, an initiative by <?=$camp->company_name?>. Show your support.&summary=<?=substr($row->importance,0,100)?>&source=Sociocharge" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>-->
                            <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=urlencode($url)?>" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>

                            <li class="hidden-lg"><a href="whatsapp://send?text=Happy to support - <?=$title?>, an initiative by <?=$camp->company_name?>. Show your support-%20<?=urlencode($url)?>" target="_blank"><i class="i whatsapp"></i> Share with WhatsApp</a></li>
                          </ul>
                        </li>
                        <?php if($_SESSION['username']!=''){
                          if($sup){
                          ?>
                            <li><button type="button" class="btn btn-default active"><i class="i support"></i><span class="hidden-xs">Supported</span></button></li>
                            <?php }else{?>
                        <li><button id="iSupport" type="button" class="btn btn-default" value="<?=$id?>"><i class="i support"></i><span class="hidden-xs" id="iSupports">i Support</span></button></li>
                        <?php } }
						else
						{ ?>
                        <li><button type="button"  data-toggle="modal" data-target="#loginModal" class="btn btn-default" value="<?=$id?>"><i class="i support"></i><span class="hidden-xs">i Support</span></button></li>
                        <?php 
						}?>
                        
                       <!-- <li><a href="javascript:void()" class="btn btn-default"><i class="i share"></i><span class="hidden-xs">5 Share</span></a></li>
                         <li><button id="iSupport" type="button" class="btn btn-default" value="<?=$id?>"><i class="i support"></i><span class="hidden-xs"  id="iSupports">i Support</span></button></li>-->
                       
                     
                    </ul>
                </div>
            </div>
            <div class="initiatives_info">
              <div class="name">
              <?php $brandurl = '/brand/'.strtolower(str_replace(" ","-",$camp->company_name)).'-'.$camp->vendor_id.'';?>
                  <h3><a href="<?=$brandurl?>"><?=$camp->company_name?></a></h3>
              </div>
              <div class="action">
                <ul class="list-inline social-img m-b-0">
                
                <?php 
				//$objRsCust = $objFunctions->customersbyCamp($id);
				$objRsCust = $objFunctions->customersbySupport($id,'campaign');
				$objFunctions->custParticipate($objRsCust);
				?>
                
                 
                </ul>
                <?php $n= $objFunctions->sociosContribute($id,'camp_id');
				
				?>
                <!-- <h3>Socio Impact: <span class="text-success"><?=$n?></span></h3> -->
              </div>
            </div>
            <div class="detail-col">
                <div class="left-col">
                <!-- Contribute Start -->
                <div class="card list_widget m-b-15">
                  <h4 class="p-15 socio-share">
                    <span>Purpose currency</span>
                    <span class="label label-success">Socios: <?=$n?></span>
                  </h4>
                  <ul class="list-inline social-img p-l-0">                       
                  <?php 
				$objRsCust = $objFunctions->customersbyCamp($id);
				$objFunctions->custParticipate($objRsCust);
				?>
                
                 
                </ul>
                <?php $n= $objFunctions->sociosContribute($id,'camp_id');
				
				?>
                </div>
                <!-- Contribute End -->
                <div class="card list_widget m-b-15">
                  <h4 class="p-20">Social Organisations engaged</h4>
                  <ul class="list-unstyled list m-l-0 m-b-0 p-20">              
                    <?=$objUiProducts->listNGObyCamp($camp->id)?>              
                  </ul>
                  <!-- <button type="button" class="btn btn-link btn-block view_more">View More</button> -->
                </div>
                </div>
                <div class="right-col">
                      
                  <div class="card description m-b-15">
                    <h4 class="p-20">About <?=$camp->camp_name?> </h4>
                    <div class="p-20">
                    <?=$camp->descr?>
                    </div>
                  </div>
                  <div class="card description m-b-15">
                    <h4 class="p-20">What people are talking about it </h4>
                    <div class="comment">
                      <ul class="comment_list list-inline m-b-0 m-l-0">
                        <?=$objUiProducts->listCampComm($id,'CampaignPage')?>
                      </ul>
                      
                      <?php if($_SESSION['username']!=''){?>
                      <script language="javascript">
                          $(document).ready(function(){
                          $("#postcomm11").click(function(e){
                            // alert("test123");
                            id = $("#postcomment").val();
                              //window.location = "search.php?keyw="+id;
                            if(id!='')
                            $("#frmcom").submit();
                            else{
                            alert('Please write your comment.');
                            return false;
                            }
                          });
                            $("#postcomment").keyup(function(){
                            el = $(this);
                            // $("#charNum").text(el.val().length);
                          
                            if(el.val().length > 10){
                              $('#postcomm').attr('disabled', false);
                            } else {
                              $('#postcomm').attr('disabled', true);
                            }
                            });
                          });
                          </script>
                      <form name="frmcom" id="frmcom" method="post" action="campaign.php?cid=<?=$id?>">
                      <?php if($_REQUEST['updcom']=='1'){?>
                      <!--<div>Thank you for your comment. We will show this comment after review it. </div>-->
                      <?php }?>
                      <div class="comment_post p-20">
                        <figure><img src="<?=$_SESSION['img']?>" class="img-responsive img-circle"></figure>
                        <textarea class="form-control" rows="1" id="postcomment" name="postcomment" placeholder="New Comment"></textarea>
                        <input type="submit" name="post" id="postcomm" disabled value="Post" class="btn btn-success">
                      </div>
                      </form>
                      <?php }?>
                    </div>
                  </div>

                </div>

            </div>
        </div>
        <!-- Middle post end-->
         <!-- Left widget start -->
         <div class="col_widget campaign-ngo-engaged">
          <!-- Explore Causes List Start -->
          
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
                  <!--    <div class="item p-20 active">
                          <img src="img/initiatives-thumb.png" alt="...">
                          <div class="caption">
                              <h5><a href="initiatives.html">The standard Lorem Ipsum text</a></h5>
                              <p>Initiatives by : Sociocharge</p>
                              <p><i class="icon people"></i> <span>105 People</span></p>
                          </div>
                      </div>
                      <div class="item p-20">
                          <img src="img/initiatives-thumb.png" alt="...">
                          <div class="caption">
                            <h5><a href="initiatives.html">The standard Lorem Ipsum text</a></h5>
                              <p>Initiatives by : Sociocharge</p>
                              <p><i class="icon people"></i> <span>105 People</span></p>
                          </div>
                      </div>         -->     
                  </div>
                  <a href="/listinitiative.php" class="btn btn-link btn-block view_more">Discover & join initiatives</a>
              </div>            
          </div>
          <!-- Initiatives end -->
          <!-- Explore Causes List End -->
          </div>
          <!-- Left widget end -->
      </div>
   
    <script>
    $(window).load(function() {
        // Animate loader off screen
        $(".loading-screen").fadeOut("slow");
    });
    </script>   
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="/js_ini/less.min.js" ></script>
    <script src="/js_ini/bootstrap.min.js"></script>
    <script src="/js_ini/jquery.touchSwipe.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="/js_ini/theia-sticky-sidebar.js"></script>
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
				$('.col_widget, .col_post')
					.theiaStickySidebar({
						additionalMarginTop:90,
						additionalMarginBottom:15
					});
			});
      // Initiatives Carousel
      $('.carousel').carousel({
        interval:false
      });
      // Sidebar hamburger
      $(".hambur>a,#hamburger_m").click(function(){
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