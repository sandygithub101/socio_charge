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
        <div class="post-col full_col">
           <?php /*if($_SESSION['uid']==''){*/?>
            <?php /*} else{*/?>
            <?=$objUiProducts->listPosts($id)?>
            <?php /*}*/?>
           <!-- <div class="modal fade" id="shareModal65" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="myModalLabel">Share</h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="post-list col-lg-12" style="border-color: transparent;">
                                    <div class="col-lg-12">
                                        <div class="post__author inline-items m-b-15">
                                            <a href="profile.php?uid=91"><img class="lazyload" data-src="/upload/default-user.png" alt="author"></a>
                                            <div class="author-date">
                                                <a class="h6 post__author-name fn" href="profile.php?uid=91">Thalesh kumar Jhariya</a>                             <div class="post__date">
                                                    <time class="published" datetime="2018-12-23IST02:19:10">
                                                        4 Days ago                                </time>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 col-xs-4">
                                                <img src="https://www.sociocharge.com/upload/feed/1545554950IMG_20181223_141745_662.jpg" class="img-responsive">
                                            </div>
                                            <div class="col-md-9 col-xs-8 p-0">
                                                <p>Despite progress in #FoodSecurity in recent years, #hunger is still an issue for almost a billion people .

                                                    Join us to fight against hunger and malnutrition:
                                                    http://hmrff.org/volunteer-with-us

                                                    #hmrff  #hunger #zerohunger #EndHunger #globalhunger #globalhungerrelief #globalhungerindex</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" id="sharemsg65">
                            <div class="form-group">
                                <textarea class="form-control" name="shareid65" id="shareid65" rows="3" placeholder="Write your comment"></textarea>
                            </div>
                            <div class="col-lg-12 text-right">
                                <div class="row">
                                   <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-success sharepost" id="65">Post</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="post-list m-b-15 lazyloaded">
                <ul class="contant_loader">
                    <li class="blog-post o-media">
                        <div class="o-media__figure">
                            <span class="skeleton-box" style="width:40px;height:40px;border-radius:100%;"></span>
                        </div>
                        <div class="o-media__body">
                            <div class="o-vertical-spacing">
                                <h3 class="blog-post__headline m-0 m-t-5">
                                    <span class="skeleton-box" style="width:55%;"></span>
                                </h3>
                                <h6 class="blog-post__headline m-0 m-t-5">
                                    <span class="skeleton-box" style="width:25%;"></span>
                                </h6>
                            </div>
                        </div>
                    </li>
                    <li class="blog-post o-media m-t-0">
                        <div class="o-media__body" style="margin-left:0;">
                            <div class="o-vertical-spacing">
                                <p>
                                    <span class="skeleton-box" style="width:100%;height:7px;"></span>
                                    <span class="skeleton-box" style="width:100%;height:7px;"></span>
                                    <span class="skeleton-box" style="width:50%;height:7px;"></span>
                                </p>
                                <div class="blog-post__meta m-t-20">
                                    <span class="skeleton-box img" style="width:100%;"></span>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <div class="col-lg-12 p-20">
                    <div class="post__author inline-items m-b-5">
                        <a href="profile.php?uid=91"><img class=" lazyloaded" data-src="/upload/default-user.png" alt="author" src="/upload/default-user.png"></a>
                        <div class="author-date">
                            <a class="h6 post__author-name fn" href="profile.php?uid=91">Thalesh kumar Jhariya</a>                             <div class="post__date">
                                <time class="published" datetime="2018-12-23IST02:19:10">
                                    4 Days ago                                </time>
                            </div>
                        </div>
                        <ul class="pull-right reply-link list-inline p-t-5">
                            <li class="btn-group">
                                <a href="javascript:void()" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="glyphicon glyphicon-option-horizontal" aria-hidden="true" style="font-size:20px;"></span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="#">Copy link to post</a></li>
                                  </ul>
                            </li>
                            </ul>

                    </div>
                    <div class="post-text">
                        <div class="text-col m-b-10">
                            <p>Despite progress in #FoodSecurity in recent years, #hunger is still an issue for almost a billion people .

                                Join us to fight against hunger and malnutrition:
                                http://hmrff.org/volunteer-with-us

                                #hmrff  #hunger #zerohunger #EndHunger #globalhunger #globalhungerrelief #globalhungerindex</p>
                        </div>
                        <div class="img-col">
                            <img src="https://www.sociocharge.com/upload/feed/1545554950IMG_20181223_141745_662.jpg" class="img-responsive full-img lazyloaded" data-src="https://www.sociocharge.com/upload/feed/1545554950IMG_20181223_141745_662.jpg">

                        </div>
                    </div>

                </div>
                <ul class="col-lg-12 post-link list-inline p-15 m-0">
                    <li><a href="javascript:void(0)" id="show-cmt" class="comnt-box-link" title="65"><span class="glyphicon glyphicon-comment" aria-hidden="true"></span> 1 Comments</a></li>
                    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#shareModal65" title="65"><span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span> Share</a></li>
                </ul>
                <div id="comment-box65" class="comnt-box" style="display: none;">

                    <div class="col-lg-12 p-20 lighterGreyBg post-comment">
                        <div class="post__author inline-items m-b-15">
                            <a href="profile.php?uid=3"><img class="lazyload" data-src="/fbuser/j67thZXo.jpg" alt="author"></a>
                            <div class="author-date">
                                <a class="h6 post__author-name fn" href="profile.php?uid=3">Hemant Shrivastava</a>                             <div class="post__date">
                                    <time class="published" datetime="2018-12-23IST04:24:04">
                                        4 Days ago                                </time>
                                </div>
                            </div>

                            <ul class="pull-right reply-link list-inline p-t-5"><li><a href=""><span class="glyphicon glyphicon-retweet" aria-hidden="true"></span> Reply</a></li></ul>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 p-20">
                        <div class="reply-box">
                            <img class="lazyload" data-src="/fbuser/154434913820181109_173843.jpg" alt="author">
                            <textarea class="form-control" placeholder="" id="replytext65" name="replytext"></textarea>
                            <button class="reply-button replyfeed" title="65">Post</button>
                        </div>
                    </div>
                </div>
            </div>-->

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