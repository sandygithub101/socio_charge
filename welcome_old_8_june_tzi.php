<?php
include("conf.php");

require_once $strSiteAbsPath."classes/main/ui_productstest.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";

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
// $_SESSION['uid'] = 1380;
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
if($_SESSION['uid']!='')
{
    $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
    $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
}
              if($userdetail->image!='')
                                {
                                    $user_img = $userdetail->image;
                                }
                                else
                                {
                                    $user_img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
                                }

  if($userdetail->utype=='vendor')
        { 
          $bid = $objFunctions->getBrand($userdetail->uvid);
          $profile = "/brand/".str_replace(" ","-",$bid->company_name)."-".$userdetail->uvid;
        }
        elseif($uname->utype=='cause')
        {
          $bid = $objFunctions->getCause($userdetail->uvid);
          $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid;
        }
        else
        {
          $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
        }

$p=8;
$cmdusr1 = $objUsers->peopleSuggestions($p);
var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#2aa301">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
        <style>
            .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:999;}
            .loading-logo{width:250px;}
            .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
            .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
            @keyframes bluebar{50%{left:96px;}}     
        </style>
    	<meta name="keywords" content="Impact Lab, social Impact, Global Impact Network, SDGs, Sustainable Development Goals" />
    	<meta name="description" content="Sociocharge is a Global Impact Network: connecting people & organisations on shared purpose to accelerate the positive chnage" />
        <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
        <meta property="og:title" content="Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)">
        <meta property="og:type" content="article">
        <meta property="og:description" content="Sociocharge is a global impact network : helping market & social forces align for greater positive change">
        <meta property="og:site_name" content="sociocharge.com">
        <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
        <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">      
        <meta property="fb:app_id" content="167536923942731" />
        <meta name="twitter:card" content="summary" />
        <meta name="twitter:site" content="@sociocharge.com" />
        <meta property="twitter:url" content="https://www.sociocharge.com/" />
        <meta property="twitter:title" content=" Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)" />
        <meta property="twitter:description" content=" Sociocharge is a global impact network : helping market & social forces align for greater positive change"/>
        <meta property="twitter:image" content=" https://www.sociocharge.com/img/og-logo.jpeg" />      
        <!--favicon-->
        <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
        <!-- <link href="css/bootstrap.min.css" rel="stylesheet"> -->
        <!-- <link href="css/icons-home.css" rel="stylesheet"> -->
        <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
        <link rel="stylesheet/less" type="text/css" href="less/styles.less" />        
        <link href="css/default.css" rel="stylesheet">
        <link href="css/home_new.css" rel="stylesheet">
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
        <script>
              window.dataLayer = window.dataLayer || [];
              function gtag(){dataLayer.push(arguments);}
              gtag('js', new Date());

              gtag('config', 'UA-76506125-1');
        </script>
       <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>
<body>
<style>
@media (max-width: 768px){
    body{padding-bottom:75px;}
}
</style>
<?php include("header_ini.php")?>

<?PHP if($userdetail->user_type=='')
{  ?>
  
<div class="container">
        
         <div class="alert alert-success alert-dismissible m-t-20 m-b-5" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
            <center><a href="/for-individuals.php" target="_blank"> <em> -- Learn how Sociocharge can help you lead on your purpose -- </em></a></center>
         </div>
</div>

<?PHP }?>


<?PHP if(($userdetail->my_purpose=='' || $userdetail->profession=='') && ($userdetail->user_type==''))
{  

  ?>
      <div class="container">
        <div class="alert alert-success alert-dismissible m-t-20 m-b-5" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
            <center><strong>Hey! </strong>  Sociocharge Network can be helpful when your add your Purpose & Profession in your Sociocharge profile. <br/><br/><a href="editprofile.php" class="btn btn-xs btn-success"> Click here to edit your profile</a></center>
         </div>
      </div>

<?PHP }?>


<div class="container home_post">
        <!-- Left widget start -->
        <div class="col_widget sm_col_widget">
          <!-- Profile card start -->
          <div class="card profile_card m-b-15">                
            <div class="profile-cover"><img src="https://www.sociocharge.com/img_ini/global_citizen.png"></div>
            <figure>
              <img src="<?=$user_img;?>" class="img-responsive img-circle center-block">
              <figcaption>
                <h5>Welcome, <a href="<?=$profile;?>"><?=$userdetail->cust_name;?></a></h5>
                <h6><?=$userdetail->profession;?></h6>
              </figcaption>
            </figure>
        <?php
        if($userdetail->user_type=='')
          {
            echo '<div class="profile_purpose">
              <h6>My Purpose  <a href="editprofile.php" class="btn btn-xs btn-success edit-btn pull-right"><span class="glyphicon glyphicon-edit" aria-hidden="true"> Edit profile</span></a>
              </h6>
              <p>'.$userdetail->my_purpose.'</p>
              </div>';
              echo '<ul class="list-unstyled profile_s_g_b m-b-0">
              <li>
                <h6>Socios Invested</h6>
                <p>'.$totalcont.'</p>
              </li>
              <li>
                <h6>Giving Points</h6>
                <p>'.$userdetail->giving_points.'</p>
              </li>
              <li>
                <h6>Wallet (Socios)</h6>
                <p>'.$userdetail->wallet_socios.'</p>
              </li>
              <li>
                <h6>Badges</h6>
                <p>Soldier </p>
              </li>
            </ul>';
          }
            ?>
          </div>
          <!-- Profile card end -->

      
 		<div class="card profile_card m-b-15">  
            <ul class="list-unstyled profile_s_g_b m-b-0">
              <li><a href="/for-brands.php" style="color:grey" >Brand solutions on purpose</a></li>
              <li><a href="/for-campuses.php" style="color:grey" >Solutions for campuses</a></li>
              <li><a href="/for-ngos.php" style="color:grey" >Solutions for NGOs</a></li>
              <li><a href="/csr.php" style="color:grey" >NGO projects</a></li>
            </ul>
        </div>
           
<!-- Brands Making Impact List Start -->
<!--
          <div class="card list_widget m-b-15">
            <h4 class="p-20">Recently joined Businesses</h4>
            <ul class="list-unstyled sidebar-listing m-l-0 m-b-0 p-20">
                <?php $objFunctions->listHomeBrands();?>
            </ul>
            <a href="/brands" class="btn btn-link btn-block view_more">View More</a>
          </div>
        -->
<!-- Brands Making Impact List End -->


<!-- Explore Causes List Start -->
<!--
          <div class="card list_widget">
            <h4 class="p-20">Recently joined NGOs</h4>
            <ul class="list-unstyled sidebar-listing m-l-0 m-b-0 p-20">
              <?php $objFunctions->listHomeCauses();?>
            </ul>
            <a href="/causes" class="btn btn-link btn-block view_more">View More</a>
          </div>-->
          <!-- Explore Causes List End -->

<!--
<?php 

        if($userdetail->user_type=='')
          {?>

           <div class="card list_widget m-b-15 p-20"><a href="javascript:void(0)" class="btn btn-success btn-blcok" data-toggle="modal" data-target="#motivationScore">Find your motivation score</a></div>-->
           <!-- Find your motivation score modal box -->
           <!-- <div class="modal fade" id="motivationScore" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Find your motivation score</h4>
                </div>
                <div class="modal-body">-->
                    <!-- 16:9 aspect ratio -->
                   <!-- <div class="embed-responsive embed-responsive-4by3">
                        <iframe class="embed-responsive-item" src="https://docs.google.com/forms/d/e/1FAIpQLSe3Bz49cRWsTKbiXhTBZEJkif4UzpXh-qNE1CdvVCewQb0Ycw/viewform?embedded=true"></iframe>
                    </div>                    
                </div>
                </div>
               </div>
            </div>
         <?php } ?>-->


        </div>
<!-- Left widget end --> 





 <!-- Middle post start-->
 
        <div class="post-col col_post">
        	 <!--<img src="img/cover-theme/Welcome_Page.png" class="img-responsive"><br>-->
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
                    <label class="form-label" for="write">Post a problem you wish to solve.</label>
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
                            <button class="form-button" id="formpost" disabled>Post <!--<span class="loader-wrap"><span class="loader-content"><span class="loader-spin"></span></span>--></button>
                        </div>
                    </div>
                </div>
            </form>


           <!-- <div class="inner">-->
           <input type="hidden" name="postno" id="postno" value="1">
            <div class="col-lg-12">
                <div class="row inner" id="scposts">

                   <?=$objUiProducts->listPosts('','0',$n)?>
                    
                </div>
                <div id="clickmore" class="btn btn-md btn-success btn-block">View More Posts</div>
            </div><?php }?>

        </div>

        <div class="col_widget">
          <!-- Since there is conflict in files ui_productstest and ui_products; both pagination of feeds and initiatives are not working. Therefore for time being it is hard coded -->



          <!-- Initiatives start -->
            <div class="card profile_card m-b-15">  
            	
            <ul class="list-unstyled profile_s_g_b m-b-0" >
            	<li><span style="color:black">Explore ongoing actions ...</span></li>
              <li><a href="/impact-lab" style="color:black" > <span style ="height: 10px;
  width: 10px;
  background-color: #bbb;
  border-radius: 20%;
  display: inline-block;"></span> Impact lab</a></li>
  <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Innovation & Entrepreneurship</em>
            
              <li><a href="/challenges.php" style="color:black" ><span style ="height: 10px;
  width: 10px;
  background-color: #bbb;
  border-radius: 20%;
  display: inline-block;"></span> Open innovation challenges</a></li>

  <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Compete to win</em>

              <li><a href="/gallery.php" style="color:black" ><span style ="height: 10px;
  width: 10px;
  background-color: #bbb;
  border-radius: 20%;
  display: inline-block;"></span> People connect gallery</a></li>
  <em> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Engagements accelerating impact</em>

<hr>
        <li><span style="color:black">Explore organisations ...</span></li>

              <li><a href="/brands" style="color:black" ><span style ="height: 10px;
  width: 10px;
  background-color: #bbb;
  border-radius: 20%;
  display: inline-block;"></span> Businesses</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp  |  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp<a href="/causes" style="color:black"><span style ="height: 10px;
  width: 10px;
  background-color: #bbb;
  border-radius: 20%;
  display: inline-block;"></span> NGOs</a></li>
              
            </ul>
           </div>
          <!-- Initiatives end -->

          <!-- Join Event Message-->

            <div>
              <h6 class="p-20"><a href="/about-us.php" target="_blank" style="color:grey" >About</a> | <a href="/leadership.php" target="_blank" style="color:grey" >Leadership</a> | <a href="/faq.php" target="_blank" style="color:grey" >FAQs</a> | <a href="/terms-conditions.php" target="_blank" style="color:grey" >T & Cs</a> | <a href="/privacy_policy.php" target="_blank" style="color:grey" >Privacy policy</a> | <a href="/refund-policy.php" target="_blank" style="color:grey" >Refund policy</a> | <a href="javascript:void(0)" data-toggle="modal" data-target="#contactUs" style="color:grey" >Contact</a></h6>
              <ul align="center" class="list-inline social_nav m-b-5">
                <li><a href="https://www.facebook.com/sociocharge/" rel="nofollow" target="_blank" class="facebook"><i class="i i_facebook"></i></a></li>
                <li><a href="https://twitter.com/sociocharged" rel="nofollow" target="_blank" class="twitter"><i class="i i_twitter"></i></a></li>
                <!--<li><a href="javascript:void(0)" class="google-plus"><i class="i i_google-plus"></i></a></li>-->
                <li><a href="https://www.linkedin.com/company/sociocharge/" rel="nofollow" target="_blank" class="linkedin"><i class="i i_linkedin"></i></a></li>
                <hr>
                <li><h6>Copyrights ©Sociocharge 2020</h6></li>
            </ul>
          
            </div>
            <!-- more people List Start 
                                  <div class="card list_widget m-b-15">
                                    <h4 class="p-20">Find people & their purpose</h4>
                                    <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
                                      <?php $objUiUsers->ListotherNetwork($cmdusr1)?>
                                    </ul>
                                    <a href="/my-friends.php" class="btn btn-link btn-block view_more">Explore More</a>
                                  </div>-->
                  <!-- more people List End -->




                 </div>


    </div>

<?php include("footer_home.php")?>
<script type="text/javascript" src="js/lazysizes.min.js" defer></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js" defer></script>
<script type="text/javascript">

// Sticky Sidebar
    $(document).ready(function() {
        $('.col_widget, .col_post')
            .theiaStickySidebar({
                additionalMarginTop:90,
                additionalMarginBottom:15
            });
    });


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
   
        var formData = new FormData(this);

        $("#formpost").prop('disabled', true);
        //  $(".loading").css("display", "block");
        $.ajax({
            url: '/feedpost.php',
            type: 'POST',
            data: formData,
      success: function (data) {
                  
      var result = $.parseJSON(data); 
                $("#write").val('');
                $("#formpost").prop('disabled', true);
                $('#profile-img-tag').attr('src', '');
                var $el = $('#image1');
                $el.wrap('<form>').closest('form').get(0).reset();
                $el.unwrap();
               $("#feedmsg").show();
               var viewPost = 'Your post has been posted successfully! &nbsp; &nbsp;<a href="javascript:history.go(0)"> View Post</a>';
                $("#feedmsg").html(viewPost);
        
          $(".post-form").removeClass("full");
            $(".form-group").removeClass("focused");
            $("body").removeClass("overflow");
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
                $("#comment-box"+id).html("Thank you for your comment.");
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
        }, 5000);
       
    }); 




$('.copylink').on("click", function() {
  id = $(this).attr("title");
//  alert(id+" test");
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