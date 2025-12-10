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
$id = $_REQUEST['pid'];
if($_REQUEST['submit']!='')
{
	//$objProducts->setUserDetail($_REQUEST);
	//header("Location: profile.php");
}
if($_REQUEST['postcomment']!='')
{
	$objProducts->setPostComment($_REQUEST,'Initiative');
	header("Location: /initiative/".$_SERVER['REQUEST_URI']."?updcom=1");
}
$row = $objProducts->getInitiative($id);
$sup = $objProducts->iSupport($id,$_SESSION['uid'],'initiative');

//if($row->user_type=='brand')
$brand = $objFunctions->getBrand($row->userid);
$brandurl = '/brand/'.strtolower(str_replace(" ","-",$brand->company_name)).'-'.$brand->vendor_id.'';
$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;


$title = "Purpose driven initiative - ".$row->initiative.", an initiative by ".$brand->company_name.". Engage for global good";


$metatitle=$row->initiative;
$metakeyword=$row->initiative;
$metadesc=$row->importance;
$ogimage = $row->image;

$url = "https://www.sociocharge.com/initiative/".str_replace(" ","-",strtolower($row->initiative))."-".$row->id;
?>
<!doctype html>
<html lang="en">
  <head>
  
   <title><?=$title?></title>
<meta name="title" content="<?=$title?>" />
<meta name="keywords" content="<?=$title?>">
<meta name="description" content="<?=$title?>">

   <link rel="canonical" href="<?=$url?>">
  <meta property="og:title" content="<?=$title?>">
  <meta property="og:description" content="<?php echo(substr($row->importance,0,100));?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="<?=$url?>">
  <meta property="og:image" content="<?=$strUploadUrl.$row->image?>">
  <meta property="og:type" content="article">
  
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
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

  #brandTab > ul > li > div > h6,#ngoTab > ul > li > div > h6,#challengesTab > ul > li > div > h6,#initiativesTab > ul > li > div > h6{
    margin-top: 0px!important;
    margin-bottom: 2px!important;
  }

  #brandTab, #ngoTab, #challengesTab,#initiativesTab{
    width: 100%;
  }

  .d-ngo{
    display: flex!important;
    align-items: center;
  }

  .tab-content > div > ul > li > div > h6 > a{
    color: #777777!important;
  }

  .tab-content > #currencyTab > h4{
    padding-bottom: 0px;
  }

  .columnTemp{
  margin-right: 15px;
  margin-top: 10px;
}   
    </style>
    <!-- Less Css -->
    <link rel="stylesheet/less" type="text/css" href="/less/styles.less" />
    <link href="/css/default.css" rel="stylesheet">
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
     <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
  </head>
  <body>
    <?php include("header_ini.php")?>
      <div class="container initiatives-detail">       
        <!-- Middle post start-->
        <div class="col_detail">
            <div class="initiatives_cover" style="background-image: url(<?=$strUploadUrl.$row->image?>);">
                <div class="image">
                    <figure><img src="<?=$strUploadUrl.$row->image?>" style="display:none" class="img-circle"><img src="<?=$strUploadUrl.$brand->logo?>" class="img-circle"></figure>
                </div>
                  
                <div class="name">
                    <h2><?=$row->initiative?></h2>
                </div>
                <script language="javascript">
                        $(document).ready(function(){
							 $("#iSupports,#iSupport").click(function(e){
								
								id = $("#iSupport").val();
								var dataString = 'sid='+id+'&ctype=initiative';
								$.ajax({
										type: "POST",
										url: "/supportsave.php",
										data: dataString,
										success: function(data)
										{
										//	alert(data);
											if($.trim(data)=='not done')
											{
												alert("You have already supported this initiative.")
											}
											else{
											$("#iSupports").text('Endorsed');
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
                           <!-- <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?=$url?>&title=Happy to support - <?=$row->initiative?>, an initiative by <?=$brand->company_name?>. Show your support.&summary=<?=substr($row->importance,0,100)?>&source=Sociocharge" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>-->
                            <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=urlencode($url)?>" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>

                            <li class="hidden-lg"><a href="whatsapp://send?text=Happy to support - <?=$row->initiative?>, an initiative by <?=$brand->company_name?>. Show your support-%20<?=urlencode($url)?>" target="_blank"><i class="i whatsapp"></i> Share with WhatsApp</a></li>
                          </ul>
                        </li>
                        <?php if($_SESSION['username']!=''){
                          if($sup){
                          ?>
                            <li><button type="button" class="btn btn-default active"><i class="i support"></i><span class="hidden-xs">Endorse</span></button></li>
                            <?php }else{?>
                        <li><button id="iSupport" type="button" class="btn btn-default" value="<?=$id?>"><i class="i support"></i><span class="hidden-xs" id="iSupports">i Support</span></button></li>
                        <?php } }
						else
						{ ?>
                        <li><button type="button"  data-toggle="modal" data-target="#loginModal" class="btn btn-default" value="<?=$id?>"><i class="i support"></i><span class="hidden-xs">i Support</span></button></li>
                        <?php 
						}?>
                    </ul>
                </div>
            </div>
            <div class="initiatives_info">
              <div class="name">
                  <h3><small>Initiated by</small> <a href="<?=$brandurl?>"><?=$brand->company_name?></a></h3>
                   <?php
                if(!empty($brand->relevant)){
                    ?>
                    <div style="display:flex;">
                        <?php $objFunctions->showSDGs($brand->relevant,"limit 0,3");?>
                    </div>
                <?php } ?> 
              </div>
              <div class="action">
                <ul class="list-inline social-img m-b-0">
                
                <?php 
				$objRsCust = $objFunctions->customersbySupport($id,'initiative');
				
			//	die("testing ".mysqli_num_rows($objRsCust));
				$objFunctions->custParticipate($objRsCust,4);
				?>  
                </ul>
                <h4 class="socio-share">
                    <!-- <span>Purpose currency</span> -->
                    <span class="label label-success">Socios: <?php $socio = $objProducts->sumIniSocio($id); if(!empty($socio)){echo $socio;}else{ echo "0";} ?></span>
                  </h4>
              </div>
            </div>
            <div class="detail-col">
              <div class="left-col hidden">
                <!-- Contribute Start -->
                <div class="card list_widget m-b-15">
                  <h4 class="p-15 socio-share">
                    <span>Purpose currency</span>
                    <span class="label label-success">Socios: <?php $socio = $objProducts->sumIniSocio($id); echo($socio); ?></span>
                  </h4>
                  <ul class="list-inline social-img p-l-0">   
                   <?php 
				$objRsCust = $objFunctions->customersbyIni($id);
				
			//	die("testing ".mysqli_num_rows($objRsCust));
				$objFunctions->custParticipate($objRsCust,4);
				?>             
                    
                  </ul>
                </div>
                <!-- Contribute End -->
                <!-- SDGs List Start -->
                <div class="card list_widget m-b-15">
                  <h4 class="p-20">Purpose aligned - SDGs</h4>
                  <ul class="list-unstyled list sdgs m-l-0 m-b-0 p-20">
                   <?php $sdg = explode(",",$row->sdg);
				   foreach($sdg as $s){
				   ?>
                    <li>
                      <figure>
                        <img src="/img_ini/SDGs/<?=$s?>.png" class="img-responsive">                  
                      </figure>
                    </li>
                    <?php }?>
                  
                  </ul>
                </div>
                <!-- SDGs List End -->
                <!-- Brands Making Impact List Start -->
                <div class="card list_widget m-b-15 hidden-xs">
                  <h4 class="p-20">Brands - Purpose in action</h4>
                  <ul class="list-unstyled list m-l-0 m-b-0 p-20">
                    
                    <?php $objFunctions->listBrandsIni($id);?>
                   
                  </ul>
                  <button type="button" onClick="location.href='/brands'" class="btn btn-link btn-block view_more">View More</button>
                </div>
                <!-- Brands Making Impact List End -->
                <!-- Explore Causes List Start -->
                <div class="card list_widget m-b-15 hidden-xs">
                  <h4 class="p-20">Social Organisations engaged</h4>
                  <ul class="list-unstyled list m-l-0 m-b-0 p-20">
                     <?php $objFunctions->listCausesIni($id);?>
                    
                  </ul>
                  <button type="button" onClick="location.href='/causes'" class="btn btn-link btn-block view_more">View More</button>
                </div>
                <!-- Explore Causes List End -->
              </div>
              <div class="right-col" style="width:100%;">
                <div class="card description m-b-15">
                  <h4 class="p-20">About Initiative</h4>
                  <div class="p-20">
                   <?=$row->importance?>
                   
                  </div>
                </div>
                <div class="card description engagements m-b-15 p-0">
          <h4 class="p-20">ENGAGEMENTS</h4>
          <ul class="nav nav-tabs engagementsTabs">
            <li class="active"><a data-toggle="tab" href="#brandTab">Brands</a></li>
            <li><a data-toggle="tab" href="#ngoTab">NGOs</a></li>
            <li><a data-toggle="tab" href="#currencyTab">Community</a></li>
          </ul>

          <div class="tab-content" style="display: block;"> 
            <div id="brandTab" class="tab-pane fade in active p-18">
              <ul class="list-inline list m-l-0 m-b-0">
               <?php $objFunctions->listBrandsIniProfile($id);?>
             <!-- <h4 class="p-20">Brands with shared purpose</h4> -->
           </ul>
          </div> 
           <div id="ngoTab" class="tab-pane fade p-18">
              <!-- <h3>ngoTab</h3>  --> 
                <ul class="list-inline list m-l-0 m-b-0">
              <?php $objFunctions->listCausesIniProfile($id);?>
            </ul>
            </div> 

            <div id="currencyTab" class="tab-pane fade p-18">
              <!-- <h3>currencyTab</h3>  -->  
                  <ul class="list-inline social-img p-l-0">   
                   <?php 
        $objRsCust = $objFunctions->customersbyIni($id);
        
      //  die("testing ".mysqli_num_rows($objRsCust));
        $objFunctions->custParticipateProfile($objRsCust,4);
        ?>             
                    
                  </ul>
            </div> 
        </div>
      </div>
                <div class="card description m-b-15">
                  <h4 class="p-20">What people are talking about it</h4>
                  <div class="comment">
 <?php if($_SESSION['username']!=''){?>
                     <script language="javascript">
                        $(document).ready(function(){
							 $("#postcomm121").click(function(e){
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
                     <form name="frmcom" id="frmcom" method="post" action="#">
                     <input type="hidden" name="cid" value="<?=$id?>">
                    <?php if($_REQUEST['updcom']=='1'){?>
                    <div>Thank you for your comment. We will show this comment after review it. </div>
                    <?php }?>
                    <div class="comment_post p-20">
                      <figure><img src="<?=$_SESSION['img']?>" class="img-responsive img-circle"></figure>
                      <textarea class="form-control" rows="1" name="postcomment" id="postcomment" placeholder="New Comment"></textarea>
                      <input type="submit" name="post" id="postcomm" value="Post" disabled class="btn btn-success">
                    </div>
                    </form>
                    <?php }?>
                    <ul class="comment_list list-inline m-b-0 m-l-0">
                       <?=$objUiProducts->listCampComm($id,'Initiative')?>
                      
                    </ul>
                    <?php if($_SESSION['username']!=''){?>
                     <!--script language="javascript">
                        $(document).ready(function(){
							 $("#postcomm121").click(function(e){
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
                        </script-->
                     <!--form name="frmcom" id="frmcom" method="post" action="#">
                     <input type="hidden" name="cid" value="<?=$id?>">
                    <?php if($_REQUEST['updcom']=='1'){?>
                    <div>Thank you for your comment. We will show this comment after review it. </div>
                    <?php }?>
                    <div class="comment_post p-20">
                      <figure><img src="<?=$_SESSION['img']?>" class="img-responsive img-circle"></figure>
                      <textarea class="form-control" rows="1" name="postcomment" id="postcomment" placeholder="New Comment"></textarea>
                      <input type="submit" name="post" id="postcomm" value="Post" disabled class="btn btn-success">
                    </div>
                    </form-->
                    <?php }?>
                  </div>
                </div>
              </div>
            </div>
        </div>
        <!-- Middle post end-->
         <!-- Left widget start -->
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
                <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover More</button>
                </div>            
            </div>
          <!-- Initiatives end -->
          </div>
          <!-- Left widget end -->
      </div>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
   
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
