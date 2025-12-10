<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
//die($_SESSION['userid']." test123");
$brand = $objFunctions->getVendor($_SESSION['code']);
$camp = $objFunctions->getCampDetail($_SESSION['code']);

if(strstr($camp->url,'http')!='')
$rurl = $camp->url;
else
$rurl = 'https://'.$camp->url;
//$objRow = $objFunctions->getCause($_SESSION['userid']['causeid']);

//$title=urlencode($brand->company_name." contributes to ".$objRow->company_name);

//$rand = $objFunctions->randCodeNum(4);
//$url= 'https://www.sociocharge.com/brand/'.$brand->company_name.'-'.$rand.'-'.$brand->vendor_id;
//$url= 'https://www.sociocharge.com/brand/'.$brand->company_name.'-'.$brand->vendor_id;
//$summary=urlencode($brand->company_name." contributes to ".$objRow->company_name);
//$image=urlencode($strUploadUrl.$brand->logo);


$row = $objFunctions->getDeals();
if($row->deals==''){
header("Location: index.php");
}
$objFunctions->addDeals($row);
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
			//
			que = $("#que").attr('value');
			quetype = $(this).attr('title');
			//quetype = $("#quetype").val();
			cust = $("#cust").attr('value');  
			cause = $("#cause").attr('value');  
			//alert(quetype);
			var dataString = 'que='+que+'&quetype='+quetype+'&cust='+cust+'&cause='+cause;
			//alert('addque.php?que='+que+'&quetype='+quetype+'&cust='+cust);
			$.ajax({
		type: "POST",
		url: "addque.php",
		data: dataString,
		success: function(data){
		//	alert(data);
			$("#thankmsg").html(data);
			$("#que").hide();
			$("#quetype").hide();
            $("#que-msg").hide();
            $("#que-type").hide();
            $("#thank-msg").show();
		}
		});
	});
});
</script>
  </head>
<body>
<?php //include("header.php")?>
<section class="sub-header auto p-b-20">
    <div class="container-fluid sub-header-opicity">
        <div class="container text-center">
            <ul class="img-info half m-t-20">
                <!--<li class="sponser sponser-logo-border"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl.$brand->logo?>"></div></div></li>
                <li><div class="border"></div></li>-->
                <li class="user" style="margin:0 auto;"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl.$brand->logo?>"></div></div></li>
                <!--<li><div class="border"></div></li>
                <li class="causes-img causes-logo-border"><div class="img-col"><div class="img"><img src="<?=$strUploadUrl.$objRow->logo?>"></div></div></li>-->
            </ul>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container text-center p-b-25 p-t-15">
        <h3 class="text-green m-b-20">Congratulations!!</h3>
        <h4>Here is your deal</h4>
        <h5 class="medium-font">( We have also sent you deal on your email, Show this at the time of billing )</h5>
        <p class="m-b-50"><?=$row->deals?></p>
        <h5 class="medium-font">Terms and conditinos</h5>
        <p class="m-b-50"><?=$row->terms?></p>
        <h5 class="medium-font">Store Address</h5>
        <?php 
		if($row->store_id!='')
		$add = $objFunctions->getAddress($row->store_id,'store');
		else
		$add = $objFunctions->getAddress($row->vendor_id,'vendor');
		?>
        
        <p><?php echo(nl2br($add));?></p>
    </div>
</section>
<section>
    <div class="container">
        <div class="text-center m-b-50 m-t-50 clearfix"><a href="<?=$rurl?>" class="btn-close-all"><span>Close</span></a></div>
    </div>
</section>

<style>
    /*#thankmsg{width: 400px;margin: 0 auto;border: 1px solid #ececec;padding: 20px;border-radius: 6px;background-color: #f0f9ed;}*/
    #thankmsg .fque{font-size:20px;}
    #thankmsg .t-msg{display: none;}    
    .q-type li{position: relative;}
    .number-list li{padding: 0;}    
    input.radio[type="radio"]{opacity:0; position: absolute; top:-7px; height: 90%; width: 90%; margin-top: 0; z-index: 2; cursor: pointer;}
    input.radio[type="radio"] + label.radio{cursor:pointer;width:80px; height:35px; line-height:35px; display:block;border:1px solid #ccc;background-color:white;color:#535252;border-radius:50px;text-shadow:1px 1px 0 rgba(0,0,0,0); position: relative; z-index: 1;}
    input.red[type="radio"]:checked + label.red{background-color:#da251c;border:1px solid #da251c;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.green[type="radio"]:checked + label.green{background-color:#33cc00;border:1px solid #33cc00;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}    
    input.number[type="radio"]{opacity:0; position: absolute; top: 0;}
    input.number[type="radio"] + label.number{cursor:pointer;width:27px; height:27px; line-height:27px; font-size: 13px; display:block;border:1px solid #ccc;background-color:white;color:#535252;border-radius:6px;text-shadow:1px 1px 0 rgba(0,0,0,0);}
    input.reddish0[type="radio"]:checked + label.reddish0{background-color:#e22630;border:1px solid #e22630;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish1[type="radio"]:checked + label.reddish1{background-color:#F24A53;border:1px solid #F24A53;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish2[type="radio"]:checked + label.reddish2{background-color:#F35F65;border:1px solid #F35F65;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish3[type="radio"]:checked + label.reddish3{background-color:#F5767C;border:1px solid #F5767C;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish4[type="radio"]:checked + label.reddish4{background-color:#F78C91;border:1px solid #F78C91;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish5[type="radio"]:checked + label.reddish5{background-color:#F9A4A7;border:1px solid #F9A4A7;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.reddish6[type="radio"]:checked + label.reddish6{background-color:#FBBABC;border:1px solid #FBBABC;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.grey7[type="radio"]:checked + label.grey7{background-color:#ccc;border:1px solid #ccc;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.grey8[type="radio"]:checked + label.grey8{background-color:#bbb;border:1px solid #bbb;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.green9[type="radio"]:checked + label.green9{background-color:#33cc00;border:1px solid #33cc00;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}
    input.green10[type="radio"]:checked + label.green10{background-color:#009D5E;border:1px solid #009D5E;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white;}    
    .submit-btn{cursor:pointer;width:100px; height:35px; line-height:30px; font-weight: 600; display:inline-block;border-radius:50px;background-color:#33cc00;border:1px solid #33cc00;text-shadow:1px 1px 0 rgba(0,0,0,0.4);color:white; outline: none;}
    .submit-btn:hover,.submit-btn:focus{background-color:#2aa003;border:1px solid #2aa003;}
    .submit-btn:disabled{cursor: not-allowed; opacity: 0.5;background-color:#999;border:1px solid #999;}
</style>
<?php //include("footer.php")?>
<script src="js/jquery.barrating.js"></script>
<script type="text/javascript">
   $(function() {
      $('#example-square').barrating('show', {
            theme: 'bars-square',
            showValues: true,
            showSelectedRating: false
        });
   });
</script>
</body>
</html>