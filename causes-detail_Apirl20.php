<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
/*die($_REQUEST['cid']);
$c = explode("-",$_REQUEST['cid']);
$pid = $cid[sizeof($c)-2];
$cid = $cid[sizeof($c)-1];*/
//die($pid." ".$cid);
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
	//$catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
}
else
{
	header('Location: index.php');
}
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
<?php if($_REQUEST['acode']==''){
	include("header_ini.php");
	}?>
<section class="sub-header auto">
    <div class="sub-header-opicity p-t-10">
        <div class="container">
            <?php if($_REQUEST['acode']==''){?>
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-10 p-0">
                <li><a href="<?=$strSiteUrl?>">SocioCharge</a></li>
<?php $totalcs = $objFunctions->sociosContribute($_REQUEST['pid'],'cause');
if($totalcs=='') $totalcs=0;
?>
                <li><a href="/cause/<?=strtolower($socio)."-".$_REQUEST['cid']?>"><?=$socio?></a></li>
								<span class="medium-font pull-right">Impact Received : <?=$totalcs?></span>
                <!--<li>P&G</li>-->
            </ul>
            <div class="clearfix"></div>
            <?php }?>

            <?php
// and file_exists($strUploadUrl.$objRow->image1)
if($objRow->logo!='')
                    {
                        $img = $strUploadUrl.$objRow->logo;
                    }
                    else
                    {
                        $img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
                    }
?>
            <div class="col-md-2 col-xs-4 p-0">
                <img alt="" class="img-responsive box-shadow detail-logo thumbnail m-b-0 lazyload" data-src="<?=$img?>">
            </div>
            <div class="col-md-10 col-xs-8" style="padding-right:0;">
                <h2 class="text-white m-b-5 m-t-0 p-b-5 heading-overflow"><?php echo($objRow->company_name);?></h2>
                
                <?php 
				$noreview = $objFunctions->sociosReviews($objRow->vendor_id,'review','cause');
						$norate = $objFunctions->sociosReviews($objRow->vendor_id,'rate','cause');
						
						if($_SESSION['uid']!='') $id = 'brand-'.$objRow->vendor_id.'-'.$objRow->company_name;
					else $id = 'login';
				//	if($_SESSION['uid']=='10' || $_SESSION['uid']=='1' || $_SESSION['uid']=='3'){
					$rr='<ul class="review text-white p-0 m-b-5">
                                    <li>'.$norate.'</li>
                                    <li>
                                        <div class="product-rate"><div class="product-rating" style="width:'.($norate*20).'%"></div></div>
                                    </li>
                                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="text-white ratereview" id="'.$id.'">'.$noreview.' reviews</a></li>
                                </ul>';
					echo($rr);
				//	}
				?>
                
                 <?php $category = $objFunctions->getCategoryName($objRow->category)?>
                <p class="category-list text-white m-b-0"><strong>Causes:</strong> <?=$category?></p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container m-b-20">
        <div class="row m-b-20">            
            <div class="col-md-10 p-b-5 p-t-10 col-md-offset-2">
                <div class="space-info">
                    <p>Working Since: <strong><?php echo($objRow->est_year);?></strong>
                    <p>Registration Number: <strong><?php echo($objRow->regist_num);?></strong></p>
                    <?php if($_REQUEST['acode']!=''){?>
                    <p class="p-t-10">
                        <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
                        <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
                    </p>
                    <?php }?>
                </div>
            </div>
            <div class="col-md-12">
                <h4>Description</h4>
                <p class="text-justify m-b-20"><?php echo(nl2br($objRow->descr));?></p>
            </div>
            <div class="col-md-12 m-b-0">
                <h4 class="text-center m-b-25">Brands Supporting</h4>
                <div class="causes-support-carousel owl-carousel owl-theme">
                   <?php

				   while($objRow1 = mysqli_fetch_object($objRsSocio)){
					    $c = explode(",",$objRow1->category);
					   $cname = $objFunctions->getCategoryName($c[0]);
					   ?>
                    <div class="item">
                        <a href="/brand/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$objRow1->vendor_id?>"> <img data-src="https://www.sociocharge.com/members/upload/<?=$objRow1->logo?>" class="img-rounded lazyload"></a>
                        <h5 class="text-center"> <a href="/brand/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$objRow1->vendor_id?>"><?=$objRow1->company_name?></a></h5>
                    </div>
                    <?php }?>

                </div>
            </div>
            <div class="col-md-12">
                <h5 class="sub-heading text-center">People Participated to support</h5>
                <ul class="social-img">

                <?php
				$objFunctions->custParticipate($objRsCust);
				  ?>
                </ul>
            </div>
            <?php $total = $objFunctions->sociosReviews($objRow->vendor_id,'review','cause')?>
            <div class="col-md-12 m-t-25">
                <div class="comments">
                    <h2 class="m-b-15 m-t-0"><?=$total?> reviews for <?php echo($objRow->company_name);?></h2>
                    <ol class="commentlist">
                         <?php $objFunctions->viewReviews($objRow->vendor_id,'cause') ?>
                    </ol>
                </div>
                 <?php if($_SESSION['username']==''){?>
                <div id="review_form_wrapper">
                    <div id="review_form" class="alert alert-warning">
                        <div id="respond" class="comment-respond">
                            <h2 class="comment-reply-title m-0">Add a review</h2>
                            <p class="must-log-in m-0">You must be <a href="#">logged in</a> to post a comment.</p>
                        </div>
                        <!-- #respond -->
                    </div>
                </div><?php }?>
                 <?php if($_SESSION['username']!=''){?>
                <div class="col-lg-12">
                    <a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="btn btn-success write_review medium-font">Write your review</a>
                </div>
                <!--<div class="comments">
                    <ol class="commentlist">
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-msg">
                                    <textarea class="form-control m-b-15" rows="3"></textarea>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                        </li>                        
                    </ol>
                </div>-->
                 <?php }?>
            </div>
        </div>
    </div>
</section>
<!-- Modal -->
<div class="modal fade" id="rateReview" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Ratings and Reviews</h4>
            </div>
             <?php if($_SESSION['uid']!=''){
		//	$contBrand = $objFunctions->brandSupport();	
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
<script src="/js/star-rating.js" type="text/javascript"></script>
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
		//	alert('updrr.php?'+dataString);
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
</body>
</html>
