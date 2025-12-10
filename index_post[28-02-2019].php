<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objUiProducts = new UiProducts();
$id=$_REQUEST['id'];

$postimage = $objFunctions->getPostImage($id);

$postimage = $strMainUploadUrl.'feed/'.$postimage;

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body style="background-color: #edf2f6;">
<!--Validate Code-->
<?php include("header.php")?>
<!-- share -->
<link href="css/icons-home.css" rel="stylesheet">
<link href="css/home.css" rel="stylesheet">    
<section class="p-b-15 p-t-15">
    <div class="container home-col">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="post-col full_col">
                   <?php /*if($_SESSION['uid']==''){*/?>
                    <?php /*} else{*/?>
                    <?=$objUiProducts->listPosts($id)?>
                    <?php /*}*/?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /*include("footer.php")*/?>
<?php include("footer_home.php")?>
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
    $("form#postfeed").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $("#formpost").prop('disabled', true);


      //  $(".loading").css("display", "block");
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
            success: function (data) {
                //  alert(data)
                $("#write").val('');
                $("#formpost").prop('disabled', false);
               // $(".loading").css("display", "none");
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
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

    $(document).ready(function () {
        setTimeout(function() {
            $('.contant_loader').hide();
        }, 10000);
    });
</script>
</body>
</html>