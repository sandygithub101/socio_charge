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

if($_REQUEST['submit']!='')
{
	$objProducts->setUserDetail($_REQUEST);
	header("Location: profile.php");
}
$products = $objProducts->listProducts();

$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Build Sharing Economy</li>
                </ul>
                
            </div>
        </div>
    </div>
</section>
<section class="container-fluid">
    <!--<div class="container e-s-info m-t-20 m-b-20 p-b-20 p-t-20">
        <h4 class="text-center sub-heading em line-top"><strong>"No unused item but still usable should reach landfills"</strong></h4>
        <h5 class="text-center sub-heading em">“ There are many unused items which are still good to use but we do not use them any longer. Why not give it to someone who really needs and build transformational relationships. In a process we also help environment by avoiding unnecessary landfills. ”</h5>
    </div>-->
    <div class="container m-t-20 m-b-20 p-b-20 p-t-20 recycle-heading">
        <h1 class="text-black m-t-0 m-b-5">Build Sharing Economy</h1>
        <h3 class="text-black m-t-0 m-b-5">Give free | Get free | Save environment | Earn giving points</h3>
        <div class="rec-heading">
            <em>There are many unused items lying in our offices & homes. These items are still good to use but we do not use them any longer. <br>We can give them to someone & extend the lives of the products. A small act can help save environment by avoiding unnecessary landfills.</em><br>
           <!-- <div class="img"><img src="img/recycle-icon.png"></div>-->
        </div>
        <h5>It is super easy</h5>
        <ol>
            <li>Upload a product that you can give</li>
            <li>Review requests and decide who to give</li>
            <li>Connect & give</li>
        </ol>
        <p>You get 100 more giving points that makes you eligible to receive one product from some one and receiver loses 100 giving points that can be eamed back by receiver when receiver gives some product to someone. <a href="/create-product.php">Start from here</a></p>

    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-12 m-b-20 m-flex">
                <div class="search-form">
                    <input type="text" class="search-input" id="keyword2" name="keyword" placeholder="Search by title and zip code">
                    <button class="search-btn" id="searchbtn"><i class="icon i-search"></i></button>
                </div>
                <div class="btn-group hidden-lg hidden-md hidden-sm">
                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon menu-button"></i></button>
                    <div class="dropdown-menu filter-dropdown-menu" style="width:250px;">
                        <div class="p-10 oHidden">
                            <select class="form-control  m-b-20">
                                <option>India</option>
                            </select>
                            <div class="checkbox m-b-15">
                                <label>
                                    <input type="checkbox" name="searchcat" id="searchcat" value="1" <?php if($_REQUEST['searchcat']=='' or $_REQUEST['searchcat']=='1'){?>checked<?php }?> onClick="location.href='recycle-free.php?searchcat=1'" />
                                    <i class="input-helper"></i>
                                    <span>Open to give for free</span>
                                </label>
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="searchcat" id="searchcat" value="2" <?php if($_REQUEST['searchcat']=='2'){?>checked<?php }?> onClick="location.href='recycle-free.php?searchcat=2'" />
                                    <i class="input-helper"></i>
                                    <span>Already given</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                    <div class="card-body p-20 oHidden">
                        <select class="form-control  m-b-20">
                          <option>India</option>
                        </select>
                        <div class="checkbox m-b-15">
                            <label>
                                <input type="checkbox" name="searchcat" id="searchcat" value="1" <?php if($_REQUEST['searchcat']=='' or $_REQUEST['searchcat']=='1'){?>checked<?php }?> onClick="location.href='recycle-free.php?searchcat=1'" />
                                <i class="input-helper"></i>
                                <span>Open to give for free</span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="searchcat" id="searchcat" value="2" <?php if($_REQUEST['searchcat']=='2'){?>checked<?php }?> onClick="location.href='recycle-free.php?searchcat=2'" />
                                <i class="input-helper"></i>
                                <span>Already given</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-lg-12 col-md-12 p-0">
                        <div class="col-md-8 p-b-10"><h5 class="m-t-0">Showing 1 – <?=$n?> products of <?=$t?> products</h5></div>
                        <div class="col-md-4">
                            <form class="form-horizontal">
                              <div class="form-group">
                                <label class="col-sm-4 col-xs-3 control-label p-t-10">Sort by</label>
                                <div class="col-sm-8 col-xs-9">
                                    <select class="form-control">
                                      <option>Newest first</option>
                                      <option>Highest requested first</option>
                                    </select>
                                </div>
                              </div>
                            </form>
                        </div>
                    </div>
                  <!-- Column -->
                  <div class="col-lg-12 col-md-12 p-0">
                    <div id="grid-gallery" class="grid-gallery">
                        <section class="grid-wrap">
                            <ul class="grid" id="recyclefree">
                                <li class="grid-sizer"></li><!-- for Masonry column width -->
                                <?php $objUiProducts->listProducts($products) ?>
                            </ul>
                        </section><!-- // grid-wrap -->
                        <section class="slideshow">
                            <ul>
                                <?php $objUiProducts->listProdSlidshow() ?>
                                
                            </ul>
                            <nav>
                                <span class="icon nav-prev"></span>
                                <span class="icon nav-next"></span>
                                <span class="icon nav-close"></span>
                            </nav>
                            <div class="info-keys icon">Navigate with arrow keys</div>
                        </section><!-- // slideshow -->
                    </div><!-- // grid-gallery -->
                      <!--<nav class="text-center" aria-label="...">
                          <ul class="pagination pagination-lg">
                              <li class="disabled"><a href="#" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                              <li class="active"><a href="#">1 <span class="sr-only">(current)</span></a></li>
                              <li><a href="#">2</a></li>
                              <li><a href="#">3</a></li>
                              <li><a href="#">4</a></li>
                              <li><a href="#">5</a></li>
                              <li><a href="#">6</a></li>
                              <li><a href="#" aria-label="Next"><span aria-hidden="true">»</span></a></li>
                          </ul>
                      </nav>-->
                  </div>
                </div>
              </div>
      <!-- Column -->
    </div>    
        </div>
</section>
<?php include("footer.php")?>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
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
			 uid = "<?=$_SESSION['uid']?>";
			if(uid!=''){ 
            $(this).next().show();
            $(this).hide();
			}
			else
			{
				alert("Please login");
			}
        });
        $(".submit-request").click(function(){
           
            $(this).parent().hide();
        	
			
		var str = $(this).attr("title");
		var res = str.split("-");	
			var pid = res[0];
		var uid = res[1];
		var msg = $("#msg"+pid).val();
		if(msg==''){ alert("Please write your message to giver"); 
		$(this).parent().show();
		return false;}
		
		$.ajax({
			type: "POST",
			url: "/request.php",
			data:"pid="+pid+"&uid="+uid+"&msg="+msg,
			success: function(data){
			
				if(data.trim()=='1'){
					$('.thank-request-msg').show();
				}
				else if(data.trim()=='5'){
					//$('#msg'+pid).html("your request has been sent suceessfully");
					alert("you have already requested on this product");
					// $(this).next().show();
            		$(this).hide();
				}
				else{
					//$('#msg').html("you don't have required points");
					alert("you don't have required points");
				}
				 
			}
		});
			
        });
		$("#keyword2").on("keypress", function(e){
		 if (e.keyCode == 13) {
		var cat = [];
		
			  keyword = $("#keyword2").val();
			//  alert(keyword);
		 window.location = "recycle-free.php?keyw="+keyword;
		 }
		
		
		});
		$("#searchbtn").click(function(){
		  keyword = $("#keyword2").val();
		 // alert(keyword);
		 window.location = "recycle-free.php?keyw="+keyword;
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
    $('.filter-dropdown-menu').click(function(e) {
        e.stopPropagation();
    })
</script>
<!--<script src="js/script.js"></script>-->
</body>
</html>