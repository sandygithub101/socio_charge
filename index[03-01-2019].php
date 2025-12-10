<?php
include("conf.php");

//require_once $strSiteAbsPath."classes/common/functions.php";
//require_once $strSiteAbsPath."classes/common/database.php";

//die($strSiteAbsPath."classes/common/functions.php");
//$objFunctions = new Functions();
require_once $strSiteAbsPath."classes/main/ui_products.php";
require_once $strSiteAbsPath."classes/main/products.php";
$objUiProducts = new UiProducts();
$objProducts = new AllProducts();
$page='home';
$totalposts = $objProducts->totalPosts();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Social Impact Network, Sustainable Development Goals (SDGs)</title>
	<meta name="keywords" content="Impact Fund, effects of social change, Social Impact Network, SDGs, Sustainable Development Goals" />
	<meta name="description" content="Sociocharge is a collaborative platform for creating social impact netwok which wiil
help ngos ,eneterrpise to bring social change by having sustaiable development goals(SDGs) " />
<link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons-home.css" rel="stylesheet">
    <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
    <link href="css/default.css" rel="stylesheet">
    <link href="css/home.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
   
</head>
<body style="background-color: #edf2f6;">
<!--Validate Code-->
<?php include("header.php")?>
<!-- share -->

<section class="p-b-15 p-t-15">
    <div class="container home-col">
        <div class="brands-col">
            <div class="col-sticky">
                <h5 class="heading-sidebar m-0 p-15">Brands making impact <a href="/brands" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeBrands();?>
                </ul>
            </div>
        </div>
        <div class="post-col" id="postList">
        
           <?php if($_SESSION['uid']==''){?>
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
                        <img src="/upload/default-user.png" alt="author">
                        <div class="author-date">
                            <a class="h6 post__author-name fn" href="#">User Name</a>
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
                    <textarea class="form-input" name="comment" id="comment"></textarea>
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
                            <button class="form-button" id="formpost" data-loading-text="<span class='glyphicon glyphicon-repeat spin'></span> Posting">Post</button>
                        </div>
                    </div>
                </div>
               <input type="hidden" name="pageno" id="pageno" value="10">
               <input type="hidden" name="totalpost" id="totalpost" value="<?=$totalposts-10?>"> 
               
            </form>
            <?=$objUiProducts->listPosts(0,10)?>
            <div class="load-more" style="display: none;">
        	<img src="loading.png"/>
   		 </div>
            <?php }?>

        </div>
        <div class="causes-col">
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
<script type="text/javascript" src="js/lazysizes.min.js"></script>


<script type="text/javascript">
$(document).ready(function(){
    $(window).scroll(function(){
        var lastID = $('#pageno').val();
		var totalpost = $('#totalpost').val();
		
		var scu = getCookie("scu");
		var feedpost = getCookie("feedpost");
	//if(scu==10)
	//alert("testing "+lastID+" esdsd "+Math.round($(window).scrollTop())+" sdfsdfs "+($(document).height() - $(window).height()));
	
        if(lastID <= totalpost && (Math.ceil($(window).scrollTop()) == $(document).height() - $(window).height()) && (lastID != 0)){
		//    if(scu==10 && lastID < totalpost && (Math.round($(window).scrollTop())>$("#postList").height() - $(window).height() && Math.round($(window).scrollTop()) < $("#postList").height() - $(window).height() + 20) && (lastID != 0)){
	//if(scu==10)alert("testing "+lastID+" esdsd "+$(window).scrollTop()+" sdfsdfs "+($("#postList").height() - $(window).height()));
	//if(feedpost!=lastID){
	//alert(parseInt($("#postList").height() - $(window).height())+" testing "+parseInt($("#postList").height() - $(window).height() + 20));
			
            $.ajax({
                type:'POST',
                url:'feedpost.php',
                data:'s='+lastID+'&getdata=1',
                beforeSend:function(){
                    $('.load-more').show();
                },
                success:function(html){
                    $('.load-more').remove();
					$('#pageno').val(parseInt(lastID)+10);
                    $('#postList').append(html);
                }
            });
	//}
        }
		else if(lastID > totalpost)
		{
			$('footer').show();
		}
    });
});

function getCookie(cname) {
    var name = cname + "=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var ca = decodedCookie.split(';');
    for(var i = 0; i <ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}
</script> 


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
    $("form#postfeed").submit(function(e) {
        e.preventDefault();
		
		var com = $("#comment").val();
		var scu = getCookie("scu");
		//if(scu==10){ alert(com); return false;}
		if(com=='' || com=='undefined'){
		$("#feedmsg").show(); 
		$("#feedmsg").html("Kindly write some text in comment box");
		return false;
		}
		$("#feedmsg").hide(); 
        var formData = new FormData(this);
        $("#formpost").prop('disabled', true);
		
      //  $(".loading").css("display", "block");
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
            success: function (data) {
                //  alert(data)
                $("#comment").val('');
                $("#formpost").prop('disabled', false);
               // $(".loading").css("display", "none");
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
				$("#feedmsg").show();
                $("#feedmsg").html("Your post has been added in the feed successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
    $(".replyfeed").click(function(e) {
        var id = $(this).attr("title");
        var cmnt = $("#replytext"+id).val();
		if(cmnt==''){ alert("Kindly write some text in comment box."); return false;}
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
		if(cmnt==''){ alert("Kindly write some text in comment box."); return false;}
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
            $("body").addClass("overflow");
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
</script>
</body>
</html>