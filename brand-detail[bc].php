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
	$socio = $objFunctions->sociosContribute($_REQUEST['pid']);
	$objRsSocio = $objFunctions->sociosbyBrand($_REQUEST['pid']);
	$objRsCust = $objFunctions->customersbyBrand($_REQUEST['pid']);
	//$catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
	//$socio = $catname->category;
}
else
{
	header('Location: index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<?php //include("head.php")?>
<title><?=$objRow->company_name?> contributes to abhishek</title>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?=$objRow->company_name?> contributes to <?=$objRow->company_name?></title>

<meta name="keywords" content="<?=$objRow->company_name?> contributes to <?=$objRow->company_name?>">
<meta name="description" content="<?=$objRow->company_name?> contributes to <?=$objRow->company_name?>">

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

<meta property="og:url"           content="https://www.sociocharge.com/brand/<?=$objRow->company_name?>-<?=$objRow->vendor_id?>" />
  <meta property="og:type"          content="website" />
  <meta property="og:title"         content="<?=$objRow->company_name?> contributes to abhishek" />
  <meta property="og:description"   content="<?=$objRow->company_name?> contributes to abhishek134" />
  <meta property="og:image"         content="<?=$strUploadUrl.$objRow->logo?>" />

  </head>
<body>
<?php if($_REQUEST['acode']==''){
	include("header.php");
	}?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <!--<ul class="list-inline inner-breadcrumb text-white text-right breadcrumb m-b-20 p-0">
                <li><a href="<?=$strSiteUrl?>">Home</a></li>
               
                <li>Brand</li>
                <li>P&G</li>
            </ul>-->
            <div class="col-md-offset-3">
                <h2 class="text-white m-t-40"><?php echo($objRow->company_name);?></h2>
                <p class="h4 m-b-5">Socios Contributed <span class="h3 text-white"><strong><?=$socio?></strong></span></p>
                 <?php //$category = $objFunctions->getCategoryName($objRow->category)?>
                <!--<p class="text-white"><strong>Category:</strong> <?=$category?></p>-->
            </div>
        </div>
    </div>
</section>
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
<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-md-3 affix-container">
                <div class="thumbnail p-0 c-short-info filter" data-spy="affix" data-offset-top="60" data-offset-bottom="560">
                    <img alt="260x200" class="img-responsive" src="<?=$img?>">
                    <div class="caption p-t-10">
                        <!--<p class="h4 text-center m-b-5">Socios Contributed</p>
                        <p class="h3 text-center m-t-5 text-green"><strong><?=$socio?></strong></p>-->
                        <!--<p>Country:<br> <strong><?php echo($objRow->country);?></strong></p>
                        <?php if($_REQUEST['acode']!=''){?>
                        <p class="p-t-10">
                            <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
                            <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
                        </p>
                        <?php }?>-->
                    </div>
                    <ul class="list-unstyled brand-nav">
                        <li class="active"><a href="javascript:void(0)">About</a></li>
                        <li><a href="javascript:void(0)">CSR Policy</a></li>
                        <li><a href="javascript:void(0)">CSR Impact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9 p-t-20">
                <p class="text-justify m-b-20"><?php echo($objRow->description);?></p>
            </div>
            <div class="col-md-9 col-md-offset-3 m-b-20">
                <h4 class="text-center m-b-25">Causes Supported</h4>
                <div class="causes-support-carousel owl-carousel owl-theme">
                   <?php 
				  
				   while($objRow1 = mysqli_fetch_object($objRsSocio)){?>
                    <div class="item">
                        <img src="https://www.sociocharge.com/admin/upload/<?=$objRow1->logo?>" class="img-rounded">
                        <h5 class="text-center"><?=$objRow1->company_name?></h5>
                    </div>
                    <?php }?>
                    
                </div>
            </div>
            <div class="col-md-9 col-md-offset-3">
                <h5 class="sub-heading text-center">Customers participated to support</h5>
                <ul class="social-img">
                
                 <?php
				$i=1; 
				  $custno = mysqli_num_rows($objRsCust);
				   while($objRow1 = mysqli_fetch_object($objRsCust)){
					   if($i<$custno or $i<10){
						   if(is_array(getimagesize($objRow1->image)))
						   $img = $objRow1->image;
						   else
						   $img = "https://dummyimage.com/50x50/d4d2d4/b3b3b3.jpg&text=sociocharge";
					   ?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"></li>
                     <?php } else{?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"><span class="caption white-text text-center">100+</span></li>
                    <?php } 
					$i++;
					}?>
                    
                    
                </ul>
            </div>
        </div>
    </div>
</section>
<?php if($_REQUEST['acode']==''){
	include("footer.php"); 
	
	}?>
</body>
</html>