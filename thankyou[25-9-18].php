<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
//die($_SESSION['userid']." test123");
$brand = $objFunctions->getVendor($_SESSION['code']);
$objRow = $objFunctions->getCause($_SESSION['userid']['causeid']);
?>
<?php
$title=urlencode($brand->company_name." contributes to ".$objRow->company_name);
$url= 'https://www.sociocharge.com/brand/'.$brand->company_name.'-'.$brand->vendor_id;
$summary=urlencode($brand->company_name." contributes to ".$objRow->company_name);
$image=urlencode($strUploadUrl.$brand->logo);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?=$brand->company_name?> contributes to <?=$objRow->company_name?></title>

<meta name="keywords" content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>">
<meta name="description" content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>">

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

<meta property="og:url"           content="https://www.sociocharge.com/brand/<?=$brand->company_name?>-<?=$brand->vendor_id?>" />
  <meta property="og:type"          content="website" />
  <meta property="og:title"         content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>" />
  <meta property="og:description"   content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>" />
  <meta property="og:image"         content="<?=$strUploadUrl.$brand->logo?>" />
  
  <meta name="twitter:site" content="@SocioCharge">
<meta name="twitter:title" content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>">
<meta name="twitter:description" content="<?=$brand->company_name?> contributes to <?=$objRow->company_name?>">
<meta name="twitter:creator" content="SocioCharge">
<meta name="twitter:image" content="<?=$strUploadUrl.$brand->image1?>">
<meta name="twitter:url" content="https://www.sociocharge.com/terms-conditions.php">
<script src="js/jquery.min.js"></script>
<script language="javascript">
$(document).ready(function(){
         $("input[type='radio']").click(function(e){
			//alert($("#edition").val());
			que = $("#que").attr('value');
			quetype = $(this).attr('value');
			cust = $("#cust").attr('value');  
			cause = $("#cause").attr('value');  
			
			var dataString = 'que='+que+'&quetype='+quetype+'&cust='+cust+'&cause='+cause;
			alert('addque.php?que='+que+'&quetype='+quetype+'&cust='+cust);
			$.ajax({
		type: "POST",
		url: "addque.php",
		data: dataString,
		success: function(data){
		//	alert(data);
			$("#thankmsg").html(data);
			$("#que").hide();
			$("#quetype").hide();
		}
		});
	});
});
</script>
  </head>
<body>
<?php //include("header.php")?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity">
        <div class="container text-center">
            <ul class="img-info half m-t-20">
                <li class="sponser sponser-logo-border"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl.$brand->logo?>"></div></div></li>
                <li><div class="border"></div></li>
                <li class="user"><div class="img-col"><div class="img"><img src="<?=$_SESSION['userid']['picture']?>"></div></div></li>
                <li><div class="border"></div></li>
                <li class="causes-img causes-logo-border"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl.$objRow->logo?>"></div></div></li>
            </ul>
            <div class="sp-name text-white text-center m-b-5">This is great!</div>
            <!--<div class="sp-name text-white text-center m-b-5">This is great! <?=$_SESSION['userid']['name']?></div>-->
            <!--<div class="wallet text-center text-white">
                <i class="icon rupee"></i> <strong><?=$_SESSION['userid']['amount']?></strong>
                <small>Socios</small>
            </div>-->
<!--
            <div class="wallet text-center text-white p-b-20">
                <div class="coin"><?=$_SESSION['userid']['amount']?></div>
            </div>
-->
            <div class="thanks-msg p-t-0 p-b-0 m-b-15">
                    <p class="share-info text-center text-white">Share happiness with friends</p>
                    <ul class="share-btn text-center">
                        <li><a href="http://www.facebook.com/sharer.php?u=<?php echo $url; ?>" target="_blank"><i class="icon facebook-share-white" ></i></a></li>
                      <!-- <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php //echo urlencode($url); ?>&title=<? //=urlencode($brand->company_name." contributes to ".$objRow->company_name)?>&summary=<? //=urlencode($brand->company_name." contributes to ".$objRow->company_name)?>&source=<?php //echo urlencode($url); ?>" target="_blank"><i class="icon linkedin-share-white"></i></a></li>-->
                       
                        <li><a href="https://plus.google.com/share?url=<?php echo $url; ?>" target="_blank"><i class="icon google-plus-share-white"></i></a></li>
                        <li><a href="whatsapp://send?text=<?php echo $url; ?>" data-action="share/whatsapp/share" target="_blank"><i class="icon whatsapp-share-white"></i></a></li>
                    </ul>
                </div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row m-b-20">
            <div class="col-lg-12 p-t-20">
                <div class="thanks-msg">
                    <blockquote class="text-center"><p><i class="quoteStart"></i>Thank you <strong class="text-green">
					<?=$_SESSION['userid']['name']?></strong> for Participating and Choosing us as your favorite cause<i class="quoteEnd"></i></p></blockquote>
                    <?php if($_REQUEST['testing']=='1'){
					$que = $objFunctions->getQuestion($brand->vendor_id,$_SESSION['userid']['email']);	
					
						?><input type="hidden" name="que" id="que" value="<?=$que->id?>">
                        <input type="hidden" name="cust" id="cust" value="<?=$_SESSION['userid']['email']?>">
                        <input type="hidden" name="cause" id="cause" value="<?=$objRow->vendor_id?>">
                        
                    <div id="thankmsg">
                    <div class="fque"><?=$que->question?></div>
                     <div class="fquetype"><?php if($que->question_type=='1'){
						 ?><ul>
                     <li><input type="radio" name="quetype" id="quetype" value="Yes"> Yes</li>
                     <li><input type="radio" name="quetype" id="quetype" value="No"> No</li>
                     </ul>
                     <?php } elseif($que->question!=''){?>
                     <ul>
                     <?php for($i=1;$i<=10;$i++){?>
                     <li><input type="radio" name="quetype" id="quetype" value="<?=$i?>"> <?=$i?></li>
                     <?php }?>
                     </ul>
                     <?php }?>
                     </div>
                    <?php }?></div>
                    
                    <h3 class="causes-sign text-green text-right"><?=$_SESSION['userid']['causename']?></h3>
                    <!--<p class="share-info text-center">Help us spread the word, share happiness with your friends</p>
                    <ul class="share-btn text-center">
                        <li><a href="http://www.facebook.com/sharer.php?u=<?php echo $url; ?>" target="_blank"><i class="icon facebook-share" ></i></a></li>
                       
                        <li><a href="https://plus.google.com/share?url=<?php echo $url; ?>" target="_blank"><i class="icon google-plus-share"></i></a></li>
                        <li><a href="whatsapp://send?text=<?php echo $url; ?>" data-action="share/whatsapp/share" target="_blank"><i class="icon whatsapp-share"></i></a></li>
                    </ul>-->
                </div>
            </div>
        </div>
    </div>
</section>
<?php //include("footer.php")?>
</body>
</html>