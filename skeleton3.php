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
// if($_REQUEST['submit']!='')
// {
// 	//$objProducts->setUserDetail($_REQUEST);
// 	//header("Location: profile.php");
// }
// if($_REQUEST['postcomment']!='')
// {
// 	$objProducts->setPostComment($_REQUEST,'Initiative');
// 	header("Location: /initiative/".$_SERVER['REQUEST_URI']."?updcom=1");
// }
// $row = $objProducts->getInitiative($id);
// $sup = $objProducts->iSupport($id,$_SESSION['uid'],'initiative');

// //if($row->user_type=='brand')
// $brand = $objFunctions->getBrand($row->userid);
// $brandurl = '/brand/'.strtolower(str_replace(" ","-",$brand->company_name)).'-'.$brand->vendor_id.'';
// $t = mysqli_num_rows($products);
// if($t>12) $n = 12;
// else $n=$t;

$title ="Skeleton-3";
// $title = "Purpose driven initiative - ".$row->initiative.", an initiative by ".$brand->company_name.". Engage for global good";


// $metatitle=$row->initiative;
// $metakeyword=$row->initiative;
// $metadesc=$row->importance;
// $ogimage = $row->image;

// $url = "https://www.sociocharge.com/initiative/".str_replace(" ","-",strtolower($row->initiative))."-".$row->id;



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
    <!-- <script>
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
    </script> -->
  </body>
</html>
