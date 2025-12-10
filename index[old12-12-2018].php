<?php
include("conf.php");

//require_once $strSiteAbsPath."classes/common/functions.php";
//require_once $strSiteAbsPath."classes/common/database.php";

//die($strSiteAbsPath."classes/common/functions.php");
//$objFunctions = new Functions();
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objUiProducts = new UiProducts();
$page='home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>::Sociocharge::</title>

    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons-home.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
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
                <h5 class="heading-sidebar m-0 p-15">Brands making impact <a href="/brands.php" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeBrands();?>
                </ul>
            </div>
        </div>
        <div class="post-col">
           <?php if($_SESSION['uid']==''){?>
            <form class="post-form p-15 p-t-20 m-b-15" id="signin">
                <div class="col-md-12 text-center">Connect to make an impact and build your own impact profile today</div>
                <div class="col-md-12 text-center p-t-15"><!--<a href="javascript:void(0)" class="form-button" id="signinbtn">--><a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal" class="login-action form-button">Sign In</a></div>
            </form>
            <?php } else{?>
            <div id="feedmsg" class="bg-success p-10 m-b-15" style="display:none;"></div>
            <form class="post-form p-t-20 m-b-15" id="postfeed" method="post" enctype="multipart/form-data">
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
                <div class="col-lg-12 form-group m-10 m-t-0">
                    <div class="row">
                        <div class="col-md-6 col-xs-4">
                            <div class="upload">
                                <span class="glyphicon glyphicon-camera" aria-hidden="true"></span>
                                <input type="file" name="image1" id="image1">
                            </div>
                        </div>
                        <div class="col-md-6 col-xs-8 text-right"><button class="form-button">Post</button></div>
                    </div>
                </div>
            </form>
            <?=$objUiProducts->listPosts()?>
            <?php }?>
            
        </div>
        <div class="causes-col">
            <div class="col-sticky">
                <h5 class="heading-sidebar m-0 p-15">Explore causes <a href="/causes/causes-0" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeCauses();?>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php include("footer.php")?>




<script>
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
    var formData = new FormData(this);

    $.ajax({
        url: '/feedpost.php',
        type: 'POST',
        data: formData,
        success: function (data) {
          //  alert(data)
		  $("#write").val('');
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
    });
    $(".full-img").click(function(){
        $(this).toggleClass("full");
        $(this).parent().toggleClass("full-view");
        $(this).parent().parent().toggleClass("flex-wrap");
    });
</script>
<script>
    window.lazySizesConfig = {
        addClasses: true
    };
</script>
<script type="text/javascript">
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
</script>
</body>
</html>