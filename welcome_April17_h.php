<?php
include("conf.php");

//require_once $strSiteAbsPath."classes/common/functions.php";
//require_once $strSiteAbsPath."classes/common/database.php";

//die($strSiteAbsPath."classes/common/functions.php");
//$objFunctions = new Functions();
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
$objUiProducts = new UiProducts();
$page='home';
$n=10;
if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
{
	$objFunctions->enableLogin();
}
if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
{
	header('Location: '.$strSiteUrl);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
	<meta name="keywords" content="Impact Fund, effects of social change, Global Impact Network, SDGs, Sustainable Development Goals" />
	<meta name="description" content="Sociocharge is a collaborative platform for creating Global Impact Network which will help ngos ,enterprise to bring social change by having sustainable development goals(SDGs)" />
<link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
<meta property="og:title" content="Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)">
<meta property="og:type" content="article">
  <meta property="og:description" content="Sociocharge is a Global Impact Network : Helping global market & social forces align for greater positive chnage">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
  <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">
  
  <meta property="fb:app_id" content="167536923942731" />
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="https://www.sociocharge.com/" />
  <meta property="twitter:title" content=" Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)" />
  <meta property="twitter:description" content=" Sociocharge is a collaborative platform for creating Global Impact Network which will help ngos ,enterprise to bring social change by having sustainable development goals(SDGs)"/>
  <meta property="twitter:image" content=" https://www.sociocharge.com/img/og-logo.jpeg " />
  
  
  
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <style>
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}     
    </style>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons-home.css" rel="stylesheet">
    <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
    <link rel="stylesheet/less" type="text/css" href="less/styles.less" />
    
    <link href="css/default.css" rel="stylesheet">
    <link href="css/home.css" rel="stylesheet">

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
<body style="background-color: #edf2f6;">
<!--Validate Code-->
<?php include("header_ini.php")?>
<!-- share -->

<section class="p-b-15 p-t-15">
    <div class="container home-col">
        <div class="brands-col hidden-xs hidden-sm">
            <div class="col-sticky">
                <h5 class="heading-sidebar m-0 p-15">Brands making impact <a href="/brands" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeBrands();?>
                </ul>
            </div>
        </div>
        <div class="post-col">
           <?php if($_SESSION['username']==''){?>
            <form class="post-form p-15 p-t-20 m-b-15" id="signin">
                <div class="col-md-12 text-center">Connect to make an impact and build your own impact profile today</div>
                <div class="col-md-12 text-center p-t-15"><!--<a href="javascript:void(0)" class="form-button" id="signinbtn">--><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action form-button">Sign In</a></div>
            </form>
            <?php } else{?>
            <div id="feedmsg" class="bg-success p-10 m-b-15" style="display:none;"></div>
           <div class="loading" style="display:none;">
               <div>
                   <div class="text-center">
                       <img src="img/footer-logo.png" class="img-responsive">
                       <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                   </div>
               </div>
           </div>
            <form class="post-form p-t-20 m-b-15" id="postfeed" method="post" enctype="multipart/form-data">
                <div class="col-lg-12 about-autor hidden-sm hidden-md">
                    <div class="post__author inline-items m-b-5 m-t-5">
                    <?php 
					//if($_SESSION['img']!='') $uimg = $_SESSION['img'];
					//	else $uimg = '/upload/default-user.png';
					?>
                    
                        <img src="<?=$uimg?>" alt="author">
                        <div class="author-date">
                            <a class="h6 post__author-name fn" href="#"><?=$_SESSION['name']?></a>
                            <div class="post__date">
                                <time class="published" datetime="2004-07-24T18:18">
                                    Just Now
                                </time>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group m-b-0">
                    <label class="form-label" for="write">Write your own impact story or write about someone who needs help</label>
                    <textarea class="form-input" name="comment" id="write"></textarea>
                </div>
                <div class="col-lg-12 img-scroll m-b-5 m-t-5 list-inline">
                   <div>
                        <img src="" id="profile-img-tag" class="img-responsive" />
                       <a href="javascript:void()" class="close-img"><i class="icon close-i"></i></a>
                   </div>
                </div>
                <div class="col-lg-12 post-btn-sticky m-10 m-t-0">
                    <div class="row">
                        <div class="col-md-6 col-xs-2">
                            <div class="upload">
                                <input type="file" name="image1" id="image1">
                            </div>
                        </div>
                        <div class="col-md-6 col-xs-10 text-right">
                            <button type="reset" class="form-button-cancel">Cancel</button>
                            <!--<button class="form-button" id="formpost" data-loading-text="<span class='glyphicon glyphicon-repeat spin'></span> Posting" >Post</button>-->
                            <button class="form-button" id="formpost" disabled>Post</button>
                        </div>
                    </div>
                </div>
            </form>
           <!-- <div class="inner">-->
           <input type="hidden" name="postno" id="postno" value="1">
            <div class="col-lg-12">
                <div class="row inner" id="scposts">
                    <?=$objUiProducts->listPosts('','0',$n)?>
                   <!-- </div>-->
                    
                </div>
                <div id="clickmore" class="btn btn-lg btn-success btn-block">View More Posts</div>
            </div><?php }?>

        </div>
        <div class="causes-col hidden-xs hidden-sm">
            <div class="col-sticky">
                <h5 class="heading-sidebar m-0 p-15">Explore causes <a href="/causes" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeCauses();?>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php /*include("footer.php")*/?>
<?php include("footer_home.php")?>
<script src="js_ini/less.min.js" ></script>
<script type="text/javascript" src="js/lazysizes.min.js"></script>
<script type="text/javascript">
    $('textarea').focus(function(){
        $(this).parents('.form-group').addClass('focused');
    });
    $('textarea').blur(function(){
        var inputValue = $(this).val();
        if ( inputValue == "" ) {
            $(this).removeClass('filled');
            $(this).parents('.form-group').removeClass('focused');
        } else {
            $(this).addClass('filled');
        }
    })
    /*$(document).ready(function(){
        $("#postfeed").hide();
        $("#signinbtn").click(function(){
            $("#postfeed").show();
            $("#signin").hide();
        });
    });*/
	
	$("#write").keyup(function(){
    el = $(this);
   // $("#charNum").text(el.val().length);

    if(el.val().length > 10){
        $('#formpost').attr('disabled', false);
    } else {
        $('#formpost').attr('disabled', true);
    }
	});
	function readURL(input) {

  if (input.files && input.files[0]) {
    var reader = new FileReader();

    reader.onload = function(e) {
      $('#blah').attr('src', e.target.result);
    }

    reader.readAsDataURL(input.files[0]);
  }
}
	
    $("form#postfeed").submit(function(e) {
        e.preventDefault();
        var com = $("#write").val();
		//var im = e.target.files[0];
		//alert(im);
var formData = new FormData(this);
        $("#formpost").prop('disabled', true);
      //  $(".loading").css("display", "block");
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
			success: function (data) {
                //  alert(data)
			var result = $.parseJSON(data);	
                $("#write").val('');
                $("#formpost").prop('disabled', false);
               // $(".loading").css("display", "none");
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
				$("#feedmsg").show();
                $("#feedmsg").html("Your post has been posted successfully.");
			   //alert("Your post has been added in the feed successfully.");
			    $(".post-form").removeClass("full");
            $(".form-group").removeClass("focused");
            $("body").removeClass("overflow");
			<?php 
			if($_SESSION['img']!='') $uimg = $_SESSION['img'];
						else $uimg = '/upload/default-user.png';
			?>
			$( ".inner" ).prepend('<div class="post-list m-b-15"><div class="col-lg-12 post-reply"><div class="post__author inline-items m-b-10"><img class="lazyload" data-src="<?=$uimg?>" alt="author"><div class="author-date"> <a class="h6 post__author-name fn" href="#"><?=$_SESSION['name']?></a><div class="post__date"><time class="published" datetime="2004-07-24T18:18">just now</time></div></div></div><div class="row post-text p-b-15"><div class="col-md-12">'+com+'</div><div class="img-col"> <img src="https://www.sociocharge.com/upload/feed/'+result['img']+'" id="autoimg" class="lazyload img-responsive full-img" data-src="" /></div></div></div></div></div>');
				/* setTimeout(var loadFile = function(event) {
					var output = document.getElementById('autoimg');
					alert(event.target.files[0]);
					output.src = URL.createObjectURL(event.target.files[0]);
				  }, 2000);	*/ 
			   
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(".replyfeed").click(function(e) {
        var id = $(this).attr("title");
        var cmnt = $("#replytext"+id).val();
        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&reply=1',
            type: 'POST',

            success: function (data) {
                //   alert(data)
                $("#replytext"+id).val('');
                $("#comment-box"+id).html("Your post has been added in the feed successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(".sharepost").click(function(e) {
        var id = $(this).attr("id");

        var cmnt = $("#shareid"+id).val();
        $.ajax({
            url: '/feedpost.php?feedid='+id+'&cmnt='+cmnt+'&share=1',
            type: 'POST',

            success: function (data) {
                //   alert(data)
                $("#shareid"+id).val('');
                $("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
	$("#clickmore").click(function(e) {
        var pn = $("#postno").val();

       // var cmnt = $("#shareid"+id).val();
		
		nn = parseInt(pn)+1;
		$("#postno").val(nn);
		//alert(pn+" tess "+nn);
        $.ajax({
            url: '/moreposts.php?nn='+nn+'&mn=<?=$n?>',
            type: 'POST',
            success: function (data) {
                //   alert(data)
                $("#scposts").append(data);
                //$("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(document).ready(function(){
        $(".comnt-box").hide();
        $(".comnt-box-link").click(function(){
            $(".comnt-box-link").removeClass("active");
            $(".comnt-box").hide();
            id = $(this).attr('title');
            $("#comment-box"+id).show();
            $(this).addClass("active");
            $(this).parent().parent().next().show();
        });
        $("textarea#write").click(function(){
            //$("#comment-box").show();
            $(".post-form").addClass("full");
            //$("body").addClass("overflow");
        });
        $(".form-button-cancel").click(function(){
            //$("#comment-box").show();
            $(".post-form").removeClass("full");
            $(".form-group").removeClass("focused");
            $("body").removeClass("overflow");
        });
    });
    /*$(".full-img").click(function(){
        $(this).toggleClass("full");
        $(this).parent().toggleClass("full-view");
        $(this).parent().parent().toggleClass("flex-wrap");
    });*/
    window.lazySizesConfig = {
        addClasses: true
    };
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#profile-img-tag').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#image1").change(function(){
        readURL(this);
    });
    $(".close-img").click(function(){
        $('#profile-img-tag').attr('src', '');
        var $el = $('#image1');
        $el.wrap('<form>').closest('form').get(0).reset();
        $el.unwrap();
    });
    $('.form-button').on('click', function() {
        var $this = $(this);
        $this.button('loading');
        setTimeout(function() {
            $this.button('reset');
        }, 8000);
    });
	
$('.copylink').on("click", function() {
	id = $(this).attr("title");
//	alert(id+" test");
    copyToClipboard(document.getElementById("myInput"+id));
});

function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).val()).select();
  document.execCommand("copy");
  $temp.remove();
}

</script>
</body>
</html>