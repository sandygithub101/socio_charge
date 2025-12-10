<?php
require_once("conf.php"); 
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php"; 

// var_dump($_SESSION);
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
$objDropdown  = new Dropdown();
$objFunction  = new Functions();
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

$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
// var_dump($_SESSION);
if($_SESSION['uid']!='')
{

    $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
    // var_dump($userdetail);
    // if($_SESSION['type'] == 'brand'){
    //     $totalcont = $objFunctions->sociobyBrand($_SESSION['uid']); 
    // }else{
    //     $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']); 
    // }

    $totalProblemUser = $objFunctions->getTotalProblemUser($_SESSION['uid']);
}
if($userdetail->image!='')
{
    $user_img = "https://www.sociocharge.com/".$userdetail->image;
}
else
{
    $user_img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
}

if($userdetail->utype=='vendor')
{ 
    $bid = $objFunctions->getBrand($userdetail->uvid);
    $profile = "/brand/".str_replace(" ","-",$bid->company_name)."-".$userdetail->uvid;
    $totalcont = $objFunctions->sociosContribute($userdetail->uvid,'vendor_id');
    $wallBal = $bid->wallet_balance;
}
else if($userdetail->utype =='cause')
{
    $bid = $objFunctions->getCause($userdetail->uvid);
    $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid; 
    $totalcont = $objFunctions->sociosContribute($userdetail->uvid,'cause');
    if($totalcont=='') {
        $totalcont=0;
    }
    $wallBal = 0;
}
else
{
    $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
    $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
    $wallBal = $userdetail->wallet_socios;
}
if($totalcont=='')
{
  $totalcont =0;
}

if(empty($wallBal)){
    $wallBal = 0;
}

$p=8; 
    // var_dump($user_img);
    // var_dump($profile);
$videoCat = 1;

$tmp= array();
$products = $objProducts->listChallenge($tmp);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2aa301">
     <meta http-equiv="Permissions-Policy" content="interest-cohort=()">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Career network for students & recent graduates.</title>
    <style>
        .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:999;}
        .loading-logo{width:250px;}
        .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
        .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
        @keyframes bluebar{50%{left:96px;}}     
    </style>
    <meta name="keywords" content="Talent network, Students, Jobs, Internships, Freshers, Graduates, Hiring, Problem solving, SDGs, Sustainable Development Goals" />
    <meta name="description" content="A new age college-career network for Gen Z talent." />
    <link rel="canonical" href="<?=rtrim($strSiteUrl,"/")?>" />
    <meta property="og:title" content="A new age college-career network for Gen Z talent.">
    <meta property="og:type" content="article">
    <meta property="og:description" content="A new age college-career network for Gen Z talent.">
    <meta property="og:site_name" content="sociocharge.com">
    <meta property="og:url" content="<?=rtrim($strSiteUrl,"/")?>">
    <meta property="og:image" content="https://www.sociocharge.com/img/og-logo.jpeg">      
    <meta property="fb:app_id" content="167536923942731" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@sociocharge.com" />
    <meta property="twitter:url" content="https://www.sociocharge.com/" />
    <meta property="twitter:title" content=" A new age college-career network for Gen Z talent." />
    <meta property="twitter:description" content=" A new age college-career network for Gen Z talent."/>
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
    <!--TZi Bootstrap Optional theme -->
   <!--  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" 
    integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous"> -->
    <link href='lib/jquery.mentiony.css' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/css/jquery.atwho.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
    rel="stylesheet">
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/dashboard_style.css?ver=<?php echo  rand(0, 99999); ?>">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lazyframe@2.2.7/dist/lazyframe.min.css">
    <style type="text/css">
        /*div.embeded-items { 
  background: url(https://www.aiag.org/Content/images/admin_throbber.gif) no-repeat center center;
}*/
    </style>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-76506125-1');
    </script>
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
</head>
<body>

    <?php include("header_ini.php")?>

    <div class="container-fluid  p-0" style="margin-top: 64px;">
        <div class="bg-white py-5">
            <div class="row">
                <div class="col-md-12 text-center mb-3 mt-5">
                    <h2 class="m-0 fw-bold">Your North Star</h2>
                </div>

                <div class="col-md-12 text-center north_star">
                    <p class="mb-5">Your customised space to navigate your career.</p>
                    <div class="input-field-1 form-control mx-auto"> 
                       <?php echo $objFunction->getCategoryName($userdetail->career_path)?>
                   </div>
                   <p class="mt-1 text-center "><a class='m-0 text-decoration-none' style="" href="https://www.sociocharge.com/editprofile.php"><i class="fa fa-pencil "></i> Edit</a></p>
               </div>
           </div>
       </div>
       <div class="row">
        <div class="col-md-12 text-center top-spacing border-bottom">
            <a class="m-0 text-dark text-decoration-none" href="#">Still not clear? Talk 1:1 with our career coach | Schedule now <i class="fa fa-long-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">

    <div class="col-md-12 text-center">
            <h1 class="fw-thin-1 text-dark">Setting your personalised space .....</h1>
        </div>

        <div class="col-md-12  mt-6">
            <h3 class="text-dark fw-semibold content_title">Fundamentals to kickstart & build your career.</h3>
            <h5 class="text-dark">(We will keep updating such learning resources for you)</h5>
        </div>

        <div class="col-md-12 fundamentals">
            <div class="row responsive_two"> 
                <?php echo $objFunction->getVideo($videoCat,"")?> 
            </div>
        </div>


        <div class="col-md-12  mt-6">
            <h3 class="text-dark fw-semibold content_title">Relevant to your chosen career direction.</h3>
            <h5 class="text-dark">(We will keep updating such learning resources for you)</h5>
        </div>
        <div class="col-md-12">
            <div class="row responsive_two">
                <?php echo $objFunction->getVideo("",$userdetail->career_path)?>
            </div>
        </div>

        <div class="col-md-12" style="margin-top: 88px;">
            <h3 class="text-dark fw-semibold content_title ml-1">Events</h3>
            <!-- <h5 class="pr-1 event_spacing">No need to build now</h5> -->
        </div>
        <div class="col-md-12">
            <div class="row eventSlider">
                <?php echo $objFunction->getEvents($userdetail->career_path)?>
            </div>
        </div>

        <!-- <div class="col-md-12 text-center">
            <a role="button" class="text-decoration-none text-dark fs-5">See more</a>
        </div> -->


        <div class="col-md-12 mt-6">
            <h3 class="text-dark fw-semibold ml-1 content_title">Business competition/projects</h3>
        </div>
        <div class="col-md-12">
         <div class="row eventSlider">
             <?php echo $objUiProducts->listChallengeDashboard($tmp);?>
         </div> 
     </div> 

     <div class="col-md-12 text-center">
        <a role="button" class="text-decoration-none text-dark fs-5">See more</a>
    </div>



    <div class="col-md-12 mt-6">
        <h3 class="text-dark fw-semibold ml-1 content_title">Recommended read</h3>
        <!-- <h3 class="text-red pr-1  blog_spacing" >Blogs</h3> -->
    </div>
    <div class="col-md-12">
     <div class="row eventSlider">
      <?php echo $objFunction->getRead($userdetail->career_path)?>
  </div> 
</div>             
<div class="col-md-12 text-center">
    <a role="button" class="text-decoration-none text-dark fs-5">See more</a>
</div>



<div class="col-md-12 mt-6">
    <h3 class="text-dark fw-semibold ml-1 content_title">
        Jobs/internships you may want to check
    </h3>
</div>
<div class="col-md-6 mt-1 mb-3">
    <div class="socio_card p-5 mx-auto" style="width: 96%;">

        <h5 class="my-1">Full time | Job</h5>
        <h1 class="my-1 fs-6 fw-bold">Product Manager</h1>

        <div class="d-flex justify-content-start align-items-center">
            <img class="event_img" src="" alt="">
            <h4 class="ml-1">Sociocharge</h4>
        </div>
        <div class="socio_card_body">
            <div class="card_text">
                <p class="fs-3">On site | New Delhi and 1 more</p>  
            </div>
        </div> 
    </div>
</div>
<div class="col-md-6 mt-1 mb-3">
    <div class="socio_card p-5 mx-auto" style="width: 96%;">

        <h5 class="my-1">Full time | Job</h5>
        <h1 class="my-1 fs-6 fw-bold">Product Manager</h1>

        <div class="d-flex justify-content-start align-items-center">
            <img class="event_img" src="" alt="">
            <h4 class="ml-1">Sociocharge</h4>
        </div>
        <div class="socio_card_body">
            <div class="card_text">
                <p class="fs-3">On site | New Delhi and 1 more</p>  
            </div>
        </div> 
    </div>
</div>

<div class="col-md-12 text-center">
    <a role="button" class="text-decoration-none text-dark fs-5">See more</a>
</div>



<div class="col-md-12 " style="margin-top: 50px;">
    <h3 class="text-dark fw-semibold ml-1 content_title">
        Explore companies
    </h3>
    <!-- <h3 class="text-red pr-1 explore_spacing">Show as per industries chosen.</h3> -->
</div>

<div class="col-md-12">
 <div class="row eventSlider">
  <?php echo $objFunction->getDashboardCompany($userdetail->job_industry)?>
</div> 
</div>  

<div class="col-md-12 text-center" style="margin-bottom: 120px;">
    <a role="button" class="text-decoration-none text-dark fs-5">See more</a>
</div>

</div>
</div>

<div class="container-fluid p-0">
    <div class="row">
        <div class="col-md-12 head_bg my-6 d-flex justify-content-center align-items-center">
            <div class="text-center" style="width: 60rem;">
                <h1 class="m-0 fw-bold text-gray p-4">
                    How you can earn more charge ups & climb up the
                    leaderboard that companies access to find you.
                </h1>
            </div>
        </div>
        <div class="col-md-12 d-flex justify-content-center align-items-center my-6">
            <div class="row" style="width: 50rem;">
                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3"> 
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">10</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">Resume upload</a>
                    </div>     
                </div>

                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3">
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">1</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">Each charge up on question or comment.</a>
                    </div>    
                </div>

                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3">
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">100</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">Winning a business competition.</a>
                    </div>    
                </div>

                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3">
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">75</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">First runner up in a business competition.</a>
                    </div>    
                </div>

                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3">
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">75</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">Second runner up in a business competition.</a>
                    </div> 
                </div>

                <div class="col-xs-12 col-sm-4  col-md-4 col-lg-4 d-flex justify-content-center align-items-center mb-3">
                    <div class="mx-1 w-100 text-center">
                        <label for="resume" class="input-field d-flex justify-content-center align-items-center">
                            <p class="m-0">75</p>
                        </label>
                        <input class="m-0 d-none" id="resume" type="radio" name="job_type" value="3" checked="checked" required="">
                        <a class="m-0 text-decoration-none text-dark" href="#">First round qualifier in a business competition.</a>
                    </div> 
                </div>

            </div>
        </div>

    </div>
</div>


<section class="container-fluid p-0 section-bg d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="row px-4" style="width: 60rem;">
        <div class="col-md-12 d-flex justify-content-center align-items-center text-center mb-4">
            <p class="fs-5 fw-bold text-white">
                Do you have any suggestion for us to help you navigate
                your career better?
            </p>
        </div>
        <div class="col-md-12 d-flex justify-content-center align-items-center text-center mt-6">
            <p class="fs-5 fw-bold text-white">
                Please write to us at connnect@sociocharge.com
            </p>
        </div>
    </div>
</section>


<footer class="container-fluid" style="margin: 70px 40px;">
    <div class="row my-6">
        <div class="col-md-6">
            <a class="text-dark text-decoration-none" href="#">Youtube video link.</a>
            <h4 class="text-dark">Title</h4>
            <span class="text-dark">Time (min)</span>
        </div>
        <div class="col-md-6">
            <h4 class="text-dark">
                Section: Fundamentals | Relevant to career |
            </h4>
            <h4 class="text-dark">
                Tagging for relevant to career: Career path | Industry |
                Strengths | technology/tools. (multi-select)
            </h4>
        </div>
    </div>


    <div class="row my-6">
        <div class="col-md-6">
            <a class="text-dark text-decoration-none" href="#">Blog link</a>
            <h4 class="text-dark">Title</h4>
            <span class="text-dark">Time (min) (to read)</span>
        </div>
        <div class="col-md-6">
            <h4 class="text-dark">
                Tagging for relevant to career: Career path | Industry |
                Strengths | technology/tools. (multi-select)
            </h4>
        </div>
    </div>

    <div class="row my-6">
        <div class="col-md-12">
            <h4 class="text-dark">
                Jobs as per job tagging. (As per preferences by candidate)
            </h4>
            <h4 class="text-dark">
                Challenges (latest 3) as per career path
            </h4>
            <h4 class="text-red">
                Events: no need to do now
            </h4>
            <h4 class="text-dark">
                Companies ( As per the aligned industry, random 3)
            </h4>
        </div>
    </div>

</footer>

 <!-- Modal -->
  <div class="modal fade" id="myModalEvent" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" id="eventTitle"></h4>
        </div>
        <div class="modal-body" id="eventData"> 
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>

<?php include("footer_home.php")?>
<script type="text/javascript" src="js/lazysizes.min.js" defer></script>
<script type="text/javascript" src="js_ini/theia-sticky-sidebar.js" defer></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src='lib/jquery.mentiony.js?ver=1' type='text/javascript'></script> 
<script type="text/javascript" src="lib/jquery.caret.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/at.js/1.4.0/js/jquery.atwho.min.js"></script>
<!-- for tags and hashtags start -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lazyframe@2.2.7/dist/lazyframe.min.js"></script>
<script type="text/javascript">

let elements = document.querySelectorAll('.lazyframe');
lazyframe(elements);
    $('.eventDesc').click(function(){
        var dataId = $(this).attr('dataId');
        var dataTitle = $(this).attr('dataTitle');
        var dataShow = $('#desc'+dataId).html();
        $("#eventTitle").html(dataTitle);
        $("#eventData").html(dataShow);
        $('#myModalEvent').modal('show');
    });

    $('.responsive_two').slick({
        dots: false,
        infinite: true,
        speed: 300,
        autoplay: false,
        slidesToShow: 5,
        slidesToScroll: 5,
        responsive: [
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 4,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 4,
            }
        },
        {
            breakpoint: 992,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 3,
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
            }
        } 
        ]
    });


    $('.eventSlider').slick({
        dots: false,
        infinite: true,
        speed: 300,
        autoplay: false,
        slidesToShow: 2,
        slidesToScroll: 2,
        responsive: [
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
            }
        },
        {
            breakpoint: 992,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
            }
        } 
        ]
    });
</script>

</body>
</html>