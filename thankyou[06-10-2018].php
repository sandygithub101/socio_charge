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
<section class="light-grey-bg" style="display:none;">
    <div class="container text-center p-b-25 p-t-25">
        <div id="thankmsg">            
            <div class="fque medium-font m-b-25" id="que-msg">Would you like this causes?</div>
            <div class="fquetype" id="que-type">
                <ul class="list-inline m-b-15">
                    <!--<li><label><input type="radio" name="quetype" id="quetype" value="Yes"> Yes</label></li>
                    <li><label><input type="radio" name="quetype" id="quetype" value="No"> No</label></li>-->
                    <li>
                        <input id="yes" name="optn" type="radio" value="yes" class="radio green">
                        <label for="yes" class="radio green">Yes</label>
                    </li>
                    <li>
                        <input id="no" name="optn" type="radio" value="no" class="radio red">
                        <label for="no" class="radio red">No</label>
                    </li>
                </ul>                
                <ul class="list-inline m-b-15 number-list">
                    <li>
                        <input id="0" name="rating" type="radio" value="0" class="number reddish0">
                        <label for="0" class="number reddish0">0</label>
                    </li>
                    <li>
                        <input id="1" name="rating" type="radio" value="1" class="number reddish1">
                        <label for="1" class="number reddish1">1</label>
                    </li>
                    <li>
                        <input id="2" name="rating" type="radio" value="2" class="number reddish2">
                        <label for="2" class="number reddish2">2</label>
                    </li>
                    <li>
                        <input id="3" name="rating" type="radio" value="3" class="number reddish3">
                        <label for="3" class="number reddish3">3</label>
                    </li>
                    <li>
                        <input id="4" name="rating" type="radio" value="4" class="number reddish4">
                        <label for="4" class="number reddish4">4</label>
                    </li>
                    <li>
                        <input id="5" name="rating" type="radio" value="5" class="number reddish5">
                        <label for="5" class="number reddish5">5</label>
                    </li>
                    <li>
                        <input id="6" name="rating" type="radio" value="6" class="number reddish6">
                        <label for="6" class="number reddish6">6</label>
                    </li>
                    <li>
                        <input id="7" name="rating" type="radio" value="7" class="number grey7">
                        <label for="7" class="number grey7">7</label>
                    </li>
                    <li>
                        <input id="8" name="rating" type="radio" value="8" class="number grey8">
                        <label for="8" class="number grey8">8</label>
                    </li>
                    <li>
                        <input id="9" name="rating" type="radio" value="9" class="number green9">
                        <label for="9" class="number green9">9</label>
                    </li>
                    <li>
                        <input id="10" name="rating" type="radio" value="10" class="number green10">
                        <label for="10" class="number green10">10</label>
                    </li>
                </ul>
                <p class="text-center"><input type="submit" class="submit-btn text-uppercase" disabled></p>
                <p class="text-center"><input type="submit" class="submit-btn text-uppercase"></p>
                <!--<select id="example-square" name="rating" autocomplete="off">
                  <option value=""></option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                  <option value="8">8</option>
                  <option value="9">9</option>
                  <option value="10">10</option>
                </select>-->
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
                    <div class="fque text-center t-msg" id="thank-msg">Thank you Jatin Kashyap for Participating</div>
                    <div class="fque medium-font m-b-10" id="que-msg"><?=$que->question?></div>
                     <div class="fquetype" id="que-type"><?php if($que->question_type=='1'){
						 ?><ul class="list-unstyled m-b-0">
                            <li><label><input type="radio" name="quetype" id="quetype" value="Yes"> Yes</label></li>
                         <li><label><input type="radio" name="quetype" id="quetype" value="No"> No</label></li>
                     </ul>
                     <?php } elseif($que->question!=''){?>
                     <ul class="list-unstyled m-b-0">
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
<style>
    /*#thankmsg{width: 400px;margin: 0 auto;border: 1px solid #ececec;padding: 20px;border-radius: 6px;background-color: #f0f9ed;}*/
    #thankmsg .fque{font-size:20px;}
    #thankmsg .t-msg{display: none;}    
    .number-list li{padding: 0;}    
    input.radio[type="radio"]{opacity:0; position: absolute; top: 0;}
    input.radio[type="radio"] + label.radio{cursor:pointer;width:80px; height:35px; line-height:35px; display:block;border:1px solid #ccc;background-color:white;color:#535252;border-radius:50px;text-shadow:1px 1px 0 rgba(0,0,0,0);}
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