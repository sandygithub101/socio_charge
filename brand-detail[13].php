<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
/*die($_REQUEST['cid']);
$c = explode("-",$_REQUEST['cid']);
$pid = $cid[sizeof($c)-2];
$cid = $cid[sizeof($c)-1];*/
//die($pid." test123 ".$cid);
if($_REQUEST['pid']!='')
{
	$objRow = $objFunctions->getBrand($_REQUEST['pid']);
	$socio = $objFunctions->sociosContribute($_REQUEST['pid'],'vendor_id');
	$objRsSocio = $objFunctions->sociosbyBrand($_REQUEST['pid']);
	$objRsCust = $objFunctions->customersbyBrand($_REQUEST['pid']);
	$lastSocio = $objFunctions->getLastContribute($_REQUEST['pid']);
	//$catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
	//$socio = $catname->category;
}
else
{
	header('Location: index.php');
}
//$title = $objRow->company_name." contributes to ".$lastSocio;
$title = "Happy to make an impact with ".$objRow->company_name;
?>
<!DOCTYPE html>
<html lang="en">
<?php //include("head.php")?>
<title><?=$title?></title>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?=$title?></title>
<meta name="title" content="<?=$title?>" />
<meta name="keywords" content="<?=$title?>">
<meta name="description" content="<?=$title?>">

   <link rel="canonical" href="https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>">
  <meta property="og:title" content="<?=$title?>">
  <meta property="og:description" content="<?php echo(substr($objRow->description,0,100));?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>">
  <meta property="og:image" content="<?=$strUploadUrl.$objRow->logo?>">
  <meta property="og:type" content="article">
      <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>

    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="<?=$strCssUrl?>bootstrap.min.css" rel="stylesheet">
    <link href="<?=$strCssUrl?>icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link href="<?=$strCssUrl?>default.css" rel="stylesheet">
    <link href="<?=$strCssUrl?>innerstyle.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-76506125-1');
</script>

<script language="javascript" src="//code.jquery.com/jquery-1.8.3.js"></script>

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
<?php if($_REQUEST['acode']==''){
	include("header.php");
	}
	if($socio=='') $socio=0;
	
	?>
<section class="sub-header auto">
    <div class="sub-header-opicity p-t-10">
        <div class="container">
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-10 p-0">
                <li><a href="<?=$strSiteUrl?>">Home</a></li>               
                <li><?php echo($objRow->company_name);?></li>
                <span class="medium-font pull-right">Impact Made : <strong><?=$socio?></strong></span>
            </ul>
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
               <?php //if($_SESSION['uid']=='10'){
				   // || $_SESSION['uid']=='1' || $_SESSION['uid']=='3'
				   
				   $noreview = $objFunctions->sociosReviews($objRow->vendor_id,'review','brand');
						$norate = $objFunctions->sociosReviews($objRow->vendor_id,'rate','brand');
						
						if($_SESSION['uid']!='') $id = 'brand-'.$objRow->vendor_id.'-'.$objRow->company_name;
					else $id = 'login';
						
					//if($_SESSION['uid']=='10' || $_SESSION['uid']=='1' || $_SESSION['uid']=='3'){
					$rr='<ul class="review text-white p-0 m-b-5">
                                    <li>'.$norate.'</li>
                                    <li>
                                        <div class="product-rate"><div class="product-rating" style="width:'.($norate*20).'%"></div></div>
                                    </li>
                                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#rateReview" class="text-white ratereview" id="'.$id.'">'.$noreview.' reviews</a></li>
                                </ul>';
					//}
				   echo($rr);
				//   }
				?>
                <!-- <p class="h4 m-b-5">Socios Contributed <span class="h3 text-white"><strong><?=$socio?></strong></span></p> -->
                <?php $category = $objFunctions->getCategoryName($objRow->category)?>
                <p class="category-list text-white m-b-0"><?=$category?></p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-md-10 p-b-15 p-t-10 col-md-offset-2 col-xs-offset-4">
                <div class="space-info-brand">
                    <div class="dropdown">
                      <button class="btn btn-default dropdown-toggle btn-block" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                        About <?php echo($objRow->company_name);?>
                      </button>
                      <ul class="list-unstyled brand-nav dropdown-menu col-lg-12 col-xs-12" aria-labelledby="dropdownMenu1">
                            <li class="active"><a href="javascript:void(0)" id="descr">About</a></li>
                            <li><a href="javascript:void(0)" id="csrp">CSR Policy</a></li>
                            <li><a href="javascript:void(0)" id="csri">CSR Impact</a></li>
                            <!--<li><a href="http://www.linkedin.com/shareArticle?mini=true&url=https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>&title=<?=$objRow->company_name?> contributes to <?=$lastSocio?>&summary=<?=$objRow->company_name?> contributes to <?=$lastSocio?>&source=https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>" target="_blank"><i class="icon linkedin-share"></i> Linkedin</a></li>-->
                        </ul>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3">
                <div class="thumbnail p-0 c-short-info">
                    <div class="m-flex">
                        <img alt="260x200" class="img-responsive" src="<?=$img?>">
                        <div class="caption p-t-10"> -->
                            <!--<p class="h4 text-center m-b-5">Socios Contributed</p>
                            <p class="h3 text-center m-t-5 text-green"><strong><?=$socio?></strong></p>-->
                            <!--<p>Country:<br> <strong><?php echo($objRow->country);?></strong></p>
                            <?php if($_REQUEST['acode']!=''){?>
                            <p class="p-t-10">
                                <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
                                <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
                            </p>
                            <?php }?>-->
                        <!-- </div>
                    </div>
                    <ul class="list-unstyled brand-nav">
                        <li class="active"><a href="javascript:void(0)" id="descr">About</a></li>
                        <li><a href="javascript:void(0)" id="csrp">CSR Policy</a></li>
                        <li><a href="javascript:void(0)" id="csri">CSR Impact</a></li>
                        <li><a href="http://www.linkedin.com/shareArticle?mini=true&url=https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>&title=<?=$objRow->company_name?> contributes to <?=$lastSocio?>&summary=<?=$objRow->company_name?> contributes to <?=$lastSocio?>&source=https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>" target="_blank"><i class="icon linkedin-share"></i></a></li>
                    </ul>
                </div>
            </div> -->
            <div class="col-md-12 p-t-20" id="dscr">
                <p class="text-justify m-b-20"><?php echo(nl2br($objRow->description));?></p>
            </div>
             <div class="col-md-12 p-t-20" id="csr_i" style="display:none">
                <p class="text-justify m-b-20"><?php echo(nl2br($objRow->csr_impact));?></p>
            </div>
             <div class="col-md-12 p-t-20" id="csr_p" style="display:none">
                <p class="text-justify m-b-20"><?php echo(nl2br($objRow->csr_policy));?></p>
            </div>
            <div class="col-md-12 m-b-0">
                <h4 class="text-center m-b-25">Causes Supported</h4>
                <div class="causes-support-carousel owl-carousel owl-theme">
                   <?php 
				  
				   while($objRow1 = mysqli_fetch_object($objRsSocio)){
					    $c = explode(",",$objRow1->category);
					   $cname = $objFunctions->getCategoryName($c[0]);
					   ?>
                    <div class="item">
                        <a href="/cause/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$cname?>-<?=$c[0]?>-<?=$objRow1->vendor_id?>"> <img data-src="https://www.sociocharge.com/members/upload/<?=$objRow1->logo?>" class="img-rounded lazyload"></a>
                        <h5 class="text-center"> <a href="/cause/<?=str_replace(" ","-",$objRow1->company_name)?>-<?=$cname?>-<?=$c[0]?>-<?=$objRow1->vendor_id?>"><?=$objRow1->company_name?></a></h5>
                    </div>
                    <?php }?>
                    
                </div>
            </div>
            
            <div class="col-md-12">
                <h5 class="sub-heading text-center">Customers participated to support</h5>
                <ul class="social-img">
                
                 <?php
				
				  $objFunctions->custParticipate($objRsCust);
				  ?>
                    
                    
                </ul>
            </div>            
            <div class="col-md-12 m-t-25" style="display:none;">
                <div class="comments">
                    <h2 class="m-b-15 m-t-0">5 reviews for Arya Bharat Manav Seva Samiti</h2>
                    <ol class="commentlist">
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-text">
                                    <div class="product-rate pull-right"><div class="product-rating" style="width:10%"></div></div>
                                    <p class="meta">
                                        <strong> Hemant Shrivastava</strong> &ndash;
                                        <time>
                                            Jan 1, 2019 </time>
                                        : </p>

                                    <div class="description">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-text">
                                    <div class="product-rate pull-right"><div class="product-rating" style="width:20%"></div></div>
                                    <p class="meta">
                                        <strong> Hemant Shrivastava</strong> &ndash;
                                        <time>
                                            Jan 1, 2019 </time>
                                        : </p>

                                    <div class="description">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-text">
                                    <div class="product-rate pull-right"><div class="product-rating" style="width:30%"></div></div>
                                    <p class="meta">
                                        <strong> Hemant Shrivastava</strong> &ndash;
                                        <time>
                                            Jan 1, 2019 </time>
                                        : </p>

                                    <div class="description">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-text">
                                    <div class="product-rate pull-right"><div class="product-rating" style="width:40%"></div></div>
                                    <p class="meta">
                                        <strong> Hemant Shrivastava</strong> &ndash;
                                        <time>
                                            Jan 1, 2019 </time>
                                        : </p>

                                    <div class="description">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="comment">
                            <div class="comment_container">
                                <img alt=' Hemant Shrivastava' src='https://www.sociocharge.com//fbuser/Oaq79zKr.jpg' class='avatar avatar-60 photo' />
                                <div class="comment-text">
                                    <div class="product-rate pull-right"><div class="product-rating" style="width:50%"></div></div>
                                    <p class="meta">
                                        <strong> Hemant Shrivastava</strong> &ndash;
                                        <time>
                                            Jan 1, 2019 </time>
                                        : </p>

                                    <div class="description">
                                        <p>
                                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ol>
                </div>
                <div id="review_form_wrapper">
                    <div id="review_form" class="alert alert-warning">
                        <div id="respond" class="comment-respond">
                            <h2 class="comment-reply-title m-0">Add a review</h2>
                            <p class="must-log-in m-0">You must be <a href="#">logged in</a> to post a comment.</p>
                        </div>
                        <!-- #respond -->
                    </div>
                </div>
                <div class="comments">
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
                </div>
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
            <input type="hidden" id="vid" name="vid" value="">
            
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