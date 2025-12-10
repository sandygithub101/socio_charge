<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();

$metatitle='Screened business ideas/projects/startups from entrepreneurs.';
$metakeyword='Entrepreneurship, Student entrepreneurs.';
$metadesc='Impact lab Ecosystem - Supporting student entrepreneurs.';

$ptype=$_REQUEST['ptype'];
if($ptype=='business') $ptype = '_vendor';
else $ptype = 'idea';
$products = $objProducts->listIdeas($ptype);

$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<link href="css/switchery.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="css/product-slider.css">
<link rel="stylesheet" href="css/dropify.css">
<script src="js/modernizr.custom.js"></script>
<script language="javascript" src="//code.jquery.com/jquery-1.8.3.js"></script>
 <script type="text/javascript">

	$(document).ready(function () {
	$("input[type='checkbox']").click(function(e){
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  keyword = $("#keyword").val();
			$('#loading-image').show();
			var dataString = 'cids='+cids+'&ctype=idea&keyword='+keyword;
			//alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('#loading-image').hide();
			$("#causes").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	$(".ideainterest").click(function(e){
			var id = $(this).attr('id');
			var dataString = 'cids='+id;
			//alert('ideaint.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "ideaint.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('#loading-image').hide();
			$("#main"+id).html("Thanks for showing your interest, we will get back to you and pass the message to Founder.<br><br>- Team Impact Lab");
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	
 });
</script>
<body>
<?php include("header_ini.php")?>
<?php /*include("header_new.php")*/?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl.'impact-lab.php'?>">Impact Lab</a></li>
                    <li>Startups</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="col-lg-12 tabs-iconbox light-grey-bg">
    <div class="row tab-header tabs-iconbox">
        <div class="container">
            <div class="row">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation"><a href="impact-lab.php">About</a></li>
                     <li role="presentation" class="active"><a href="startups.php">Startups</a></li>
                    <li role="presentation"><a href="mentors.php">Mentors</a></li>
                    <li role="presentation"><a href="experts.php">Experts</a></li>
                    <li role="presentation"><a href="labs.php">Labs</a></li>
                   <li role="presentation"><a href="incubators.php">Incubators</a></li>
                    <li role="presentation"><a href="investors.php">Investors</a></li>
                    
                </ul>
            </div>
        </div>
    </div>    
    <div class="tab-container">
        <div role="tabpanel" class="tab-pane active">
            <section>
                <div class="container p-t-20">
                    <div class="row m-b-20">
                        <div class="clearfix"></div>
                        <div class="col-md-12">
                            <div class="row">                                
                               <div class="clearfix"></div>
                              <div class="col-md-3">
                                <aside class="widget widget-categories">
                    <h3 class="sidebar-title m-0">Ideas Categories</h3>
                    <ul class="list-unstyled sidebar-menu m-t-10">                      
                      <?php $objFunctions->Categories('idea',$catid)?>
                    </ul>
                </aside>
                            </div>
                                <div class="col-md-9">
                              <div class="col-lg-12 col-md-12 p-0 p-b-10">
                                    <div class="col-md-8 p-b-10">
                                        <h5>Showing 1 – <?=$n?> of <?=$t?> Startups</h5>
                                    </div>
                                    <div class="col-md-4">
                                       <!-- <ul class="nav nav-tabs pro-tab">
                                            <li role="presentation" class="<?php if($ptype=='idea' or $ptype==''){?>active<?php }?>"><a href="projects.php?ptype=idea">Idea</a></li>
                                            <li role="presentation" class="<?php if($ptype=='_vendor'){?>active<?php }?>"><a href="projects.php?ptype=business">Business</a></li>
                                          </ul>
                                        <form class="form-horizontal">
                                          <div class="form-group">                                            
                                            <div class="col-sm-6 col-xs-6">
                                                <div class="radio radio-opt">
                                                  <label>
                                                    <a href="projects-idea.php">
                                                        <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2" <?php if($ptype=='idea' or $ptype==''){?>checked<?php }?>  onClick="location.href='projects.php?ptype=idea'">
                                                        Idea
                                                    </a>
                                                  </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-xs-6">
                                                <div class="radio radio-opt active">
                                                  <label>
                                                    <a href="projects.php">
                                                        <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2" <?php if($ptype=='_vendor'){?>checked<?php }?> onClick="location.href='projects.php?ptype=business'">
                                                        Business
                                                    </a>
                                                  </label>
                                                </div>
                                            </div>
                                          </div>
                                        </form>-->
                                    </div>
                                </div>
                              <!-- Column -->
                              <div class="col-lg-12 col-md-12 p-0 p-t-50">
                                <div id="grid-gallery" class="grid-gallery product-gallery">
                                    <section class="grid-wrap">
                                        <ul class="grid" id="causes">
                                            <li class="grid-sizer"></li><!-- for Masonry column width -->
                                             <img src="/img/download.png" id="loading-image" style="display:none">
                                            <?php $objUiProducts->listIdeas($products,$ptype) ?>                                           
                                        </ul>
                                    </section><!-- // grid-wrap -->
                                    <section class="slideshow">
                                        <ul>                                            
                                            <?php $objUiProducts->listIdeasSlide($ptype); ?>                                            
                                        </ul>
                                        <style>
                                            .interesting {background:rgba(51, 204, 0, 0.1);text-align: center;font-size: 20px;font-weight: 600;color: #404040;padding: 15px;border:1px dashed #b2c7aa;}
                                        </style>
                                        <nav>
                                            <span class="icon nav-prev"></span>
                                            <span class="icon nav-next"></span>
                                            <span class="icon nav-close"></span>
                                        </nav>
                                        <div class="info-keys icon">Navigate with arrow keys</div>
                                    </section>
                                </div>
                                  <div class="clearfix"></div>
                              </div>
                            </div>
                          </div>
                  <!-- Column -->
                </div>    
                    </div>
                    </div>
            </section>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<section class="query-form">
    <div class="container text-white">
        <h2 class="text-center m-b-20">For any query, please get in touch</h2>
        <!--<h5 class="s-heading text-center p-b-20">Causes that need our attention, explore to know more</h5>-->
        <p class="text-center"><button type="button" class="ct-btn" data-toggle="modal" data-target="#contactUs">Contact Us</button></p>
    </div>
</section>
<?php include("footer.php")?>
<script src="<?=$strJsUrl?>jquery.min.js"></script>
<script>
$(window).load(function() {
    // Animate loader off screen
    $(".loading-screen").fadeOut("slow");
});
</script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="https://www.sociocharge.com/js_ini/less.min.js" ></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/imagesloaded.pkgd.min.js"></script>
<script src="js/masonry.pkgd.min.js"></script>
<script src="js/classie.js"></script>
<script src="js/cbpGridGallery.js"></script>
<script src="js/script.js"></script>
<script>
	new CBPGridGallery( document.getElementById( 'grid-gallery' ) );
    $(document).ready(function(){
        $(".request-msg").hide();
        $(".thank-request-msg").hide();
        $(".need-it").click(function(){
            $(this).next().show();
            $(this).hide();
        });
        $(".submit-request").click(function(){
            $('.thank-request-msg').show();
            $(this).parent().hide();
        });
        $(".full-slide .item-slider .carousel-inner .item img").click(function(){
            $(".full-slide").toggleClass('full');
        });
    });
    jQuery(document).ready(function($) {
        $('#myCarousel,#myCarouse2,#myCarouse3,#myCarouse4,#myCarouse5,#myCarouse6,#myCarouse7,#myCarouse8,#myCarouse9,#myCarousel0,#myCarousel1,#myCarousel2').carousel({
            interval: 3000
        });
    });
</script>

<script>
$(document).ready(function(e) {
    /*listing filter*/
    $('.sidebar-menu').before('<div class="filterbtn"></div>');
    $('.filterbtn').append('<i class="icon filterIcon"></i>');
    $('.filterbtn').click(function(event)
    {
        $('.sidebar-menu').animate({height:'toggle'},200);
        $('.sidebar-menu').toggleClass('p-b-5');
        $('.sidebar-title').toggleClass('bdr p-b-15');
    });
});
</script>
<!--<script>
$(document).ready(function() {
    $(".tabs-menu a").click(function(event) {
        event.preventDefault();
        $(this).parent().addClass("active");
        $(this).parent().siblings().removeClass("active");
        var tab = $(this).attr("href");
        $(".tab-content").not(tab).css("display", "none");
        $(tab).fadeIn();
        //$(".tree").hide();
    });
});
</script>-->
</body>
</html>