<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

//$objFunctions 	= new Functions();
$page1 = 'pf';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
$id=$_REQUEST['id'];
$row = $objProducts->getProduct($id);

$img = explode(",",trim($row->image,","));	
if($img[0]=='') $img[0]='dummy-img.jpg';

//die("test");
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<link rel="canonical" href="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:title" content="<?=$row->title?>">
  <meta property="og:description" content="<?php echo(substr($row->description,0,100));?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:image" content="<?=$strMainUploadUrl.$img[0]?>">
  <meta property="og:type" content="article">

<body>
<?php include("header.php")?>
<?php $user = $objFunctions->getUserDetail($row->uid);?>
<div class="container p-b-30 p-t-30 product_feed">
    <!--use below id for ajex feed-->
    <div id="product_feed">
        <ol class="list-inline shr-this">
            <span>Share in your network</span>
            
            <?php $url= 'https://www.sociocharge.com/product/'.str_replace(" ","-",trim($row->title)).'-'.$row->id;?>
            <span><a href="http://www.facebook.com/sharer.php?u=<?php echo $url; ?>" target="_blank"><img src="/img/icon/facebook.svg"></a></span>
                                            <span><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($url); ?>&title=<?=urlencode($row->title)?>&summary=<?=urlencode(substr($objRow->description,0,100))?>&source=<?php echo($_SERVER['PHP_SELF']); ?>" target="_blank"><img src="/img/icon/linkedin.svg"></a></span>
        </ol>
        <h3 class="m-0 m-b-15 m-t-15"><?=$row->title?></h3>
        <div class="col-md-6 p-0 p-b-15 full-slide">
          <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
             <!-- Wrapper for slides -->
             <div class="carousel-inner" role="listbox">
               <?php 
												$i=1;
												foreach($img as $im){
													if($i==1) $as = " active";
													else $as ='';
													if($i==1){
													?>
                                                <!--<div class="item<?=$as?>">-->
                                                  <img src="<?=$strMainUploadUrl.$im?>" alt="img0<?=$i?>" class="center-block" />
                                               <!-- </div>-->
                                                <?php } $i++;} ?>
             </div>
             <!-- Controls -->
             <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
             <span class="glyphicon icon-left" aria-hidden="true"></span>
             <span class="sr-only">Previous</span>
             </a>
             <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
             <span class="glyphicon icon-right" aria-hidden="true"></span>
             <span class="sr-only">Next</span>
             </a>
          </div>
       </div>
       <div class="col-md-6 full-slide p-b-15">
          <figcaption class="p-0">
             <table class="table table-bordered">
                                                  <tr>
                                                    <td class="nowrap">Posted by :</td>
                                                    <td><?=$user->cust_name?></td>
                                                  </tr>
                                                  <tr>
                                                    <td class="nowrap">Posted on :</td>
                                                    <td><?=date('d.M.Y',strtotime($row->poston))?></td>
                                                  </tr>
                                                  <tr>
                                                    <td class="nowrap">Request received :</td>
                                                    <td><?=$row->request?></td>
                                                  </tr>
                                                  <tr>
                                                    <td class="nowrap">Location :</td>
                                                    <td><p><?=$user->adress1?></p>
                                            			<p><?=$user->adress2?></p>
                                            			<p><?=$user->city.", ".$user->country?></p>
                                          </td>
                                                  </tr>
                                                  <tr>
                                                    <td class="nowrap">Zip Code :</td>
                                                    <td><?=$user->zip?></td>
                                                  </tr>
                                                </table>
                                                <!--<div id="msg"></div>-->
                                                
                                               <?php 
											   if($row->uid !=$_SESSION['uid']){
											   if($row->prod_status=='Closed'){?>
                                               <a href="#" class="btn btn-success btn-lg btn-block m-t-10">Closed</a>
                                               <?php } else{?>
                                                <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                <?php }?>
                                                <div class="request-msg">
                                                    <form name="frmneed" method="post">
                                                    <input type="hidden" id="pid" name="pid" value="<?=$row->id?>" />
                                                <input type="hidden" id="uid" name="uid" value="<?=$row->uid?>" />
                                                        <div class="form-group">
                                                            <label>Please write your message to giver</label>
                                                            <textarea class="form-control" rows="2" name="msg<?=$row->id?>" id="msg<?=$row->id?>"></textarea>
                                                        </div>
                                                        <a type="submit" class="btn btn-success submit-request" title="<?=$row->id."-".$row->uid?>">Submit</a>
                                                    </form>
                                                </div>
                                                <div class="alert alert-success thank-request-msg text-center" id="msg<?=$row->id?>" role="alert">Your request has been sent</div>
                                                <?php }?>
          </figcaption>
       </div>
       <div class="clearfix"></div>
       <p class="text-justify"><?=$row->description?> </p>
   </div>
</div>
    
<?php /*include("footer.php")*/?>
<?php include("footer.php")?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="/js/bootstrap.min.js"></script>
<script src="/js/imagesloaded.pkgd.min.js"></script>
<script src="/js/masonry.pkgd.min.js"></script>
<script src="/js/classie.js"></script>
<!--<script src="/js/cbpGridGallery.js"></script>

<script src="js/script.js"></script>-->

<script>
	//new CBPGridGallery( document.getElementById( 'grid-gallery' ) );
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
		//alert(pid+" "+uid);
		$.ajax({
			type: "POST",
			url: "/request.php",
			data:"pid="+pid+"&uid="+uid+"&msg="+msg,
			success: function(data){
			//	alert(data);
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
		$("#keyword").on("keypress", function(e){
		 if (e.keyCode == 13) {
		var cat = [];
		
			  keyword = $("#keyword").val();
		 window.location = "recycle-free.php?keyw="+keyword;
		 }
		
		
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
</body>
</html>