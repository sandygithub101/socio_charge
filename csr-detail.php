<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
//$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();


$_SESSION['code'] = $_REQUEST['code'];
$cid = explode("-",$_REQUEST['cid']);

if(sizeof($cid)==2){
$catid = $cid[sizeof($cid)-2];
if($cid[sizeof($cid)-1]=='newest')
$oby = " order by vendor_id desc";
elseif($cid[sizeof($cid)-1]=='highest')
$oby = " order by rating desc";
}
else
$catid = $cid[sizeof($cid)-1];
//die($catid);
//die($strSiteAbsPath."classes/common/functions.php");
if($catid=='0')
$catname = 'All';
else
$catname = $objFunctions->getCategoryDetail($catid);


$pro = $objProducts->getCSR($_REQUEST['cid']);

if($catid !='' and $catid !='0') $c = $catid;
else $c='All'; 
//die('test12345');
?>
 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title><?=$pro->title?></title>
 <style>
            .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:999;}
            .loading-logo{width:250px;}
            .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
            .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
            @keyframes bluebar{50%{left:96px;}}     
        </style>
	<meta name="keywords" content="<?=$pro->title?>" />
	<meta name="description" content="<?=$pro->title?>" />
    	<link rel="canonical" href="https://www.sociocharge.com/csr.php" />
     <meta property="og:title" content="<?=$pro->title?>">
  <meta property="og:description" content="<?=$pro->title?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="https://www.sociocharge.com/csr.php">
  <meta property="og:image" content="">
  <meta property="og:type" content="article">
  
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="https://www.sociocharge.com/csr.php" />
  <meta property="twitter:title" content="<?=$pro->title?>" />
  <meta property="twitter:description" content="<?=$pro->title?>"/>
  <meta property="twitter:image" content="" />
  <meta property="fb:app_id" content="167536923942731" />
  
        <!--favicon-->    
    <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon">    
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
    <link rel="shortcut icon" type="image/png" href="//www.sociocharge.com/img/favicon.png"/>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="https://www.sociocharge.com/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet/less" type="text/css" href="https://www.sociocharge.com/less/styles.less" />
    <link href="https://www.sociocharge.com/css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link href="https://www.sociocharge.com/css/default.css" rel="stylesheet">
    <link href="https://www.sociocharge.com/css/account.css" rel="stylesheet">
        <link href="https://www.sociocharge.com/css/innerstyle.css" rel="stylesheet">
    
    <link href="/css/switchery.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="/css/product-slider.css">
    <link rel="stylesheet" href="/css/dropify.css">
     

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
</head>
<body>
		<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
		<!--Validate Code-->
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="sub-header-opicity p-t-10">
        <div class="container">
                        <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-10 p-0">
                            <li><a href="https://www.sociocharge.com/csr.php">Impact projects</a></li>
                            <li><a href="/cause/pragyata foundation-0"><?=$pro->title?></a></li>                            
                        </ul>
            <div class="clearfix"></div>
            
                        <div class="col-md-2 col-xs-3 p-0">
                <img alt="" class="img-responsive box-shadow detail-logo thumbnail m-b-0 lazyload" data-src="/members/upload/<?=$pro->logo?>">
            </div>
            <div class="col-md-10 col-xs-9" style="padding-right:0;">
                <h3 class="category-list m-t-0 m-b-0 p-b-5 text-white medium-font"><?=$pro->title?></h3>
                <p class="text-white m-b-5 m-t-0 p-b-5 heading-overflow"><strong>Proposed by:</strong> <?=$pro->company_name?></p>
                <p class="category-list m-b-0 p-b-5 text-white"><strong>Causes:</strong> <?=$objFunctions->getCategoryName($pro->category)?></p>
                <p class="category-list m-b-0 p-b-5 text-white"><strong>Status: </strong> <?php if($pro->status=='1') echo("Open"); else echo("Closed");?></p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            
            <div class="col-md-12 p-t-50 m-t-10 m-p-t-0">
                <h4>Objectives</h4>
                <p class="text-justify m-b-20"><?=$pro->objective?></p>
                
                <h4>Justification for the need of the project</h4>
                <p class="text-justify m-b-20"><?=$pro->justification?></p>
                <table class="table table-striped">
                    <tr>
                        <td><p><strong>Total Investment of the project</strong> Rs.<?=$pro->total_invest?></p></td>
                    </tr>
                    <tr>
                        <td><p><strong>Fund Needed</strong> Rs.<?=$pro->amount?></p></td>
                    </tr>
                    <tr>
                        <td><p><strong>Partially Funded</strong> <?=$pro->part_amount?></p></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="m-b-0"><strong>Part of fund</strong></p>
                            <?php $objRowFund = $objProducts->getCSRFund($pro->id,'fund')?>
                            <table class="table table-bordered m-t-10">
                                <tr>
                                    <th>Title</th>
                                    <th>Amount</th>
                                </tr>
                                <?php while($objRowF = mysqli_fetch_object($objRowFund)){?>
                                <tr>
                                    <td><?=$objRowF->title?></td>
                                    <td><?=$objRowF->amount?></td>
                                </tr>
                                <?php }?>
                                
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p class="m-b-0"><strong>Proposed use of fund</strong></p>
                            <?php $objRowFund = $objProducts->getCSRFund($pro->id,'propfund')?>
                            <table class="table table-bordered m-t-10">
                                <tr>
                                    <th>Title</th>
                                    <th>Amount</th>
                                </tr>
                                <?php while($objRowF = mysqli_fetch_object($objRowFund)){?>
                                <tr>
                                    <td><?=$objRowF->title?></td>
                                    <td><?=$objRowF->amount?></td>
                                </tr>
                                <?php }?>
                                
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td><p><strong>Duration:</strong> <?=$pro->duration?> months</p></td>
                    </tr>
                    <?php $objRowLoc = $objProducts->getCSRFund($pro->id,'location')?>
                    <?php while($objRowL = mysqli_fetch_object($objRowLoc)){?>
                    <tr>
                        <td><p><strong>Location:</strong> <?=$objRowL->city."-".$objRowL->state.",".$objRowL->country?></p></td>
                    </tr>
                    <?php }?>
                    <tr>
                        <td>
                            <p><strong>Impact Metric:</strong> <!--Lorem Ipsum is simply dummy text of the printing and typesetting industry.--></p>
                             <?php $objRowMet = $objProducts->getCSRFund($pro->id,'_key')?>
                            <table class="table table-bordered m-t-20">
                                <tr>
                                    <th>Name</th>
                                    <th>Qty</th>
                                    <th>Duration</th>
                                </tr>
                                <?php while($objRowM = mysqli_fetch_object($objRowMet)){?>
                                <tr>
                                    <td><?=$objRowM->name?></td>
                                    <td><?=$objRowM->qty?></td>
                                    <td><?=$objRowM->key_time?></td>
                                </tr>
                                <?php }?>
                            </table>
                        </td>
                    </tr>
                </table>                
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
                            <div class="reviewmsg" id="reviewmsg"></div> 
            <form name="frmrate" method="post">
            <input type="hidden" id="vid" name="vid" value="cause-7">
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
                    </div>
    </div>
</div>

<?php include("footer.php")?>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://www.sociocharge.com/js/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="https://www.sociocharge.com/js_ini/less.min.js" ></script>
<script src="https://www.sociocharge.com/js/bootstrap.min.js"></script>
<script src="https://www.sociocharge.com/js/owl.carousel.js"></script>
<script type="text/javascript" src="https://www.sociocharge.com/js/lazysizes.min.js"></script>
<script src="https://www.sociocharge.com/js/script.js"></script>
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
