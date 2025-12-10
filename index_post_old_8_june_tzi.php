<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/ui_products.php";
require_once $strSiteAbsPath."classes/main/products.php";
$objUiProducts = new UiProducts();
$objProducts = new AllProducts();
$id=$_REQUEST['id'];
if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
{
	$objFunctions->enableLogin();
}
if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
{
	header('Location: '.$strSiteUrl);
}
$postimage = $objFunctions->getPostImage($id);

$postimage = $strMainUploadUrl.'feed/'.$postimage;
$products = $objProducts->listPosts($id);

$row = mysqli_fetch_object($products);

$metatitle = "Impact story @ Sociocharge";
$metadesc = substr($row->comment,0,150);

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<body style="background-color: #edf2f6;">
<!--Validate Code-->
<?php include("header_ini.php")?>
<!-- share -->
<link href="css/icons-home.css" rel="stylesheet">
<link href="css/home.css" rel="stylesheet">    
<section class="p-b-15 p-t-15">
    <div class="container home-col">
        <div class="brands-col hidden-xs hidden-sm">
            <div class="col-sticky m-b-15" style="position:relative;top:0;">
                <h5 class="heading-sidebar m-0 p-15">Brands making impact <a href="/brands" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeBrands();?>
                </ul>
            </div>
            <div class="col-sticky" style="position:relative;top:0;">
                <h5 class="heading-sidebar m-0 p-15">Explore causes <a href="/causes" class="pull-right btn btn-xs btn-success">More</a></h5>
                <ul class="list-unstyled sidebar-listing p-15 m-b-0">
                    <?php $objFunctions->listHomeCauses();?>
                </ul>
            </div>
        </div>

        <div class="post-col">
            <?php /*if($_SESSION['uid']==''){*/?>
            <?php /*} else{*/?>
            <?=$objUiProducts->listPosts($id)?>
            <?php /*}*/?>
        </div>
<!--
        <div class="causes-col hidden-xs hidden-sm">
             
                      <div class="card m-b-15">
                        <div class="initiatives carousel slide" id="carousel-example-generic" data-ride="carousel">
                          <h4 class="p-20">
                            <span>Initiatives</span>
                            <p class="controls m-b-0">
                             
                              <a href="#carousel-example-generic" role="button" data-slide="prev">
                                <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                              </a>
                              <a href="#carousel-example-generic" role="button" data-slide="next">
                                <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                              </a>
                            </p>
                          </h4>
                          
                          <div class="carousel-inner" role="listbox">
                            <?=$objUiProducts->listCampIni($camp->id,'me')?>            
                          </div>
                          <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
                        </div>            
                      </div>
        </div>
-->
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
        if (cmnt=='') 
       {
            alert ('Please write your comment');
            exit;
       }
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