<?php
    include("conf.php");
    
    
    $title='Compete to solve real business problems. Earn money, gain skills & get a job';
    $metatitle='Business problems to solve: Short duration tangible challenges & projects to participate, win & get hired';
    $metakeyword='Problem solving, Business Challenges, Student jobs, Talent hiring, Crowdsourcing, Innovation, Crowdsource,   Campuses';
    $metadesc='Competition led problem solving & talent hiring.';
    $hiw_data = array(
    "
    Organisations put up real business
    problems on the platform as a
    business competitions or hiring challenges or projects.",
    "Students in leading campuses, Recent graduates or Early stage professionals
    participate to solve & compete to
    win.",
    "Teams are formed and faculty
    members (for student teams) may also join to help teams.",
    "All teams are mentored by the
    industry leaders in the
    Sociocharge or a representative from the sponsoring company.",
    "After multiple screening teams that
    qualify for the final round present
    solutions before organisation's team.",
    "Best teams are rewarded by the
    organisation and Sociocharge for
    their solutions as per benefits mentioned in the challenge.", 
    );
    
    $hiw_extras = array(
    "All participating student teams who qualify first level screening receive certificates too.",
    "If you are a student or team of students you maybe considered for jobs or internships.",
    "If you are a professional you may find a new employer or a client.",

    );
?>
<!DOCTYPE html>
<html lang="en">
    <?php include("head.php")?>
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>                                                                                    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath1.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">
    <style>
        body{font-family: 'Open Sans', sans-serif;}
        .card-strategy{display: flex; flex-wrap: wrap; padding:20px 0;}
        .card-strategy li{background-color: white; padding:20px 20px 40px; border:2px solid #c7d0d8; width:calc(50% - 30px);margin-right:30px;margin-bottom:30px;}
        .card-strategy li h4{font-size:22px;font-weight:400;line-height:32px;}
        .card-strategy li a{font-size:14px;color: green;}
        @media only screen and (max-width: 600px) {
        .card-strategy li{width:100%;margin-right:0;}
        }
        .hiw_card{
        border-radius:25px;
        height:100%;
        }
        .hiw_heading{
        color:#777;
        padding:20px;
        display:inline-block;
        text-align:center;
        border-bottom:2px solid #FEE555;
        }
        .hiw_text{
        color:gray;
        font-size:14px;
        }
        
        .hiw_extra_li{
        color:gray;
        font-size:14px;
        }
        
        .hiw_number{
        font-size:22px;background-color: #FEE555;color: black;padding:10px;border-radius:50px;width:50px; height:50px;display: inline-block;
        }
        .row.display-flex {
  display: flex;
  flex-wrap: wrap;
} 
    </style> 
    
    <style>
        .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
        .loading-logo{width:250px;}
        .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
        .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
        @keyframes bluebar{50%{left:96px;}}     
        
        body{font-family: 'Open Sans', sans-serif;}
        .section{padding: 80px 0 0;}
        .section.light_green{background-color: #fff9d6; padding-bottom: 70px; margin-top: 30px;}
        .section.join-us{background-color: #fff9d6; padding-bottom: 100px; margin-top: 100px;}
        .flex_order{display:flex; margin-bottom:30px;}
        .flex_order.center{align-items: center;}
        .flex_order.end{align-items: flex-end;}
        .sec .heading{font-size: 44px;font-weight: 700;text-transform: uppercase; margin-bottom: 15px;}
        .sec .sub_heading{font-size: 24px;font-weight:600;}
        .sec .col{padding: 100px 0 0;}
        .sec .col_heading{font-size: 30px;font-weight:700;margin-bottom: 20px;}
        .sec p,.sec li,.sec a{font-size: 16px;color: #777; line-height: 28px;}
        .sec a{font-weight:600;color: #30c200;}
        .sec ul{padding-left: 20px;}
        .sec .line{position: relative;}
        .sec .line::before{position: absolute;height: 4px; width:300px; background-color: #fedb89;content: "";bottom:-20px; left: 50%; margin-left: -150px;}
        .sec .nav-tabs{display: flex; justify-content: center;border-color: transparent;}
        .sec .nav-tabs li{padding:0 0 20px;}
        .sec .nav-tabs li.active{position: relative;}        
        .sec .nav-tabs li.active::before{width: 0; height: 0; border-left:25px solid transparent;border-right:25px solid transparent;border-bottom:25px solid #fff9d6;content: "";position: absolute; bottom: 0; left: 50%; margin-left:-25px;}
        .sec .nav-tabs li a{font-size: 24px;font-weight: 600;color: #777; padding: 15px 40px;}
        .sec .nav-tabs li.active a{color: black;}
        .sec .nav-tabs li a,.sec .nav-tabs li a:focus,.sec .nav-tabs li a:hover{border-color: transparent;background-color: transparent;}
        .sec .tab-content{background-color: #fff9d6; border-bottom: 5px solid #33cc00; display:block;}
        .sec .tab-content .col{padding:40px;}
        .sec .tab-content .col img{width: 100%;}
        .sec_1 .main_heading{font-size: 50px;font-weight: 700; color:#777;}
        .sec_1 .sub_heading{font-size: 24px;font-weight:600;color: gray;}
        .sec_1 p{font-size: 16px;color: #777;line-height: 30px;}
        .sec_2 .h1{font-size:34px;font-weight:600;line-height: 46px; margin:30px 0 0;}
        .sec_2 .h2{font-size:30px;font-weight:700;color: #30c200; margin:30px 0 0;}
        .sec_2 .typeing{font-size:18px;font-weight:600;margin:30px 0 0;}
        .cursor::after {content:'';display:inline-block;margin-left:3px;background-color:#777;animation-name:blink;animation-duration:0.5s;animation-iteration-count: infinite;}
        .cursor::after {height:18px;width:3px;top:3px;position:relative;}
        .fs-scoll{animation:none;}
        .fs-slow.fs-scroll{transition:none;}
        .fs-scroll.fs-slideup{opacity:0;transform:translateY(100px);}
        .fs-slideup{opacity:1;transform:translateY(0);transition:all 400ms ease-in-out 200ms;}
        .fs-slow{transition-duration:700ms;}
        @media screen and (max-width:640px) {
        .flex_order{display:flex;flex-wrap:wrap;}
        .flex_order .flex_1{order:1;margin-bottom: 15px;}
        .flex_order .flex_2{order:2;padding:0;}
        .section{padding: 50px 0 0;}
        .section.first{padding-top:10px;}
        .section.light_green,.section.join-us{margin-top:0;padding-bottom:50px;}
        .sec .heading{font-size: 30px; line-height: 32px;}
        .sec .sub_heading{font-size: 18px;}
        .sec .col{padding-top: 50px;}
        .sec .nav-tabs li a{padding: 8px 15px;font-size: 16px;}
        .sec_1 .main_heading{font-size: 40px;margin-bottom:10px;}
        .sec_1 .sub_heading{font-size: 18px;margin-bottom:10px;}
        .sec_2 .h1{font-size: 24px;line-height: 32px;margin-top: 0;}
        .sec_2 .h2{font-size:26px;}
        .sec .col_heading{font-size:24px;margin-bottom:10px;line-height: 30px;}
        .sec p, .sec li,.sec a{font-size: 16px;line-height: 24px;}
        .sec .tab-content .col{padding: 20px;margin-bottom: 0;}
        .sec .tab-content .col img{display:none;}      
        .sec .line::before{width: 150px;margin-left: -80px;}
        .modal-dialog{width:auto;height:auto;margin: 15px;}
        }
        .btn-view-challenge{
        width: auto;
        height: auto;
        background-color: transparent; 
        transition: 0.3s;
        border: 1px solid #f0ad4e !important;
        color: black;
        padding: 14px 36px!important;
        margin: 7px;
        font-size: 28px!important;
        }
        .btn-sociocharge{
        font-size: 18px;
        line-height: 1.3333333;
        border-radius: 6px;
        padding: 15px 30px 15px 30px;
        border: 1px solid yellow;
        color: #000;
        }
        
        .btn-sociocharge:hover {
        color: #fff;
        background-color: #33cc00;
        border-color: #3c0;
        }
        
        .btn-sociocharge:active, .open > .dropdown-toggle.btn-sociocharge {
        color: #fff!important;
        background-color: #33cc00!important;
        background-image: none!important;
        border-color: #33cc00!important;
        }
        
        .link_button{margin-top:25px;}
        .link_button li a{color:#fff;font-size:1.3em;border:1px solid #fff;display: inline-block; padding:12px 35px; border-radius:45px;transition: all 0.2s;background-color: #33cc00;}
        .link_button li a:hover{text-decoration: none;background-color: yellow;color:#000;}
        .link_button li a.green{background-color:#33cc00;}
        .link_button li a.green:hover{background-color:#FEE555;color:black;}
    </style>
    <body style="background-color:white;">
        <!-- loading -->
        <div class="loading-screen">
            <div class="loading-animation">
                <img src="https://www.sociocharge.com/img/logo.svg" alt="" class="loading-logo">
                <div class="loading-bar"></div>
            </div>
        </div>
        <!-- added by hemant, as there was error can not find $ -->
        <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
        <?php include("header_ini.php")?>
        <link href="css/switchery.min.css" rel="stylesheet" />
        <link rel="stylesheet" type="text/css" href="css/product-slider.css">
        <link rel="stylesheet" href="css/dropify.css">
        <?php /*include("header_new.php")*/?>
        <section class="sub-header auto">
            <div class="container-fluid sub-header-opicity p-t-15">
                <div class="row">
                    <div class="container">
                        <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                            <li><a href="<?=$strSiteUrl.''?>"> Home</a></li>
                            <li>Challenges</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        
        
        <!--
        <div class="col-lg-12 tabs-iconbox">
            <div class="row tab-header">
                <div class="container">
                    <div class="row">
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" ><a href="skill-tests.php">About</a></li>
                            <li role="presentation"><a href="tests.php">Tests</a></li>
                            <li role="presentation" class="active"><a href="challenges.php">Challenges</a></li>
                            <li role="presentation"><a href="il-projects.php">Projects</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
-->

        <div class="clearfix"></div>
        <section class="section first">
            <div class="container">
                <div class="flex_order sec_1 end">
                    <div class="col-md-7 flex_2">
                        <div class="main_heading">Solve real business problems. </div>
                        <div class="sub_heading m-b-20">Business problems for you to solve, compete & win. Earn money, gain skills & get a job.</div>
                        <a href="https://www.sociocharge.com/explore-challenges" class="btn btn-sociocharge btn-lg m-t-10 m-l-10 hidden">Explore challenges</a>        
                        <a class="btn btn-sociocharge btn-lg  m-l-10 m-t-10 hidden" data-toggle="modal" href="#postChallengeModal">Post a challenge</a>    
                        
                        
                        <ul class="link_button list-inline">
                            <li class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.6s"> <a href="https://www.sociocharge.com/explore-challenges" class="green">Explore challenges</a> </li>
                            <li class="wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.6s"><a  class="green" data-toggle="modal" href="#postChallengeModal">Post a challenge</a> </li>
                        </ul>    
                    </div>
                    
                    
                    
                    <div class="col-md-5 flex_1">
                        <img src="img/challenges_img.png" class="img-responsive" alt="">
                    </div>
                </div>
            </div>
        </section>  
        <section class="section light_green">
            <div class="container sec_2 text-center">
                <div class="h1 fs-scroll fs-slideup fs-slow">Solve business problems of businesses, showcase your talent, win awards & stand out before potential employers or clients.</div>
                <div class="h2 fs-scroll fs-slideup fs-slow">Who can participate</div>
                <div class="output fs-scroll fs-slideup fs-slow" id="output">
                    <h1 class="cursor typeing"></h1>
                </div>
            </div>
            <div class="p-50">&nbsp;</div>
        </section>
        <div class="container">
            <div class="row display-flex">
                <div class="col-md-12 p-25 text-center "><h2 class="hiw_heading m-20">How it works</h2></div>
                <?php
                    $count = 1;
                    foreach($hiw_data as $text){
                    ?>
                    <div class="col-md-4 m-b-10 m-t-10 p-l-30 p-r-30 p-t-15">
                        <div class="card   hiw_card"> 
                            <div class="card-body p-20">
                                <center>
                                    <span class="hiw_number"><?php echo $count++; ?></span>    
                                </center>
                                <h4 class="hiw_text m-20 text-center"><?php echo $text; ?></h4>
                            </div>
                        </div>
                    </div>
                    <?php 
                    }
                ?>
                <div class="col-md-12 m-t-25 m-b-25 p-t-50 p-b-50">
                  <ul>
                  <?php
                    foreach($hiw_extras as $text){
                    ?>
                    <li class="hiw_extra_li"><?php echo $text; ?></li>
                     <?php
                    }
                ?>
                </ul>
                </div>
            </div>
        </div>
         <div class="p-50">&nbsp;</div>
         
        <div class="container hidden">
            <ul class="card-strategy list-inline">
                <li class="text-center">
                    <h4>"How to build a Mass FMCG brand (Chips or Biscuit), & grow it up to INR 500Cr, in 3 years, using only digital mediums?"<h4>
                        <h5><br>from <br><br><b>ITC Foods.</b></h5>
                        <p>Categories: Branding, Strategy | Status: <b>Ongoing</b> </p>
                        <a href="challenge.php?ch_id=1">View Details</a>
                    </li>
                    <li class="text-center">
                        <h4>"An innovative & marketer-friendly Influencer Management tool"</h4>
                        <h5><br>from <br><br><b>ITC Foods.</b></h5>
                        <p>Categories: Marketing, Technology | Status: <b>Ongoing</b></p>
                        <a href="challenge.php?ch_id=2">View Details</a>
                        
                    </li>
                    <li class="text-center">
                        <h4>"How to build an interagted media performance measurement-cum-planning tool as single source of truth."</h4>
                        <h5><br>from <br><br><b>ITC Foods.</b></h5>
                        <p>Categories: Marketing, Technology | Status: <b>Yet to be enabled</b></p>
                        
                    </li>
                    
                    </ul>	
                </div>
                
                <!-- Challenge Modal Box //tzi solutions-->
                <div class="modal fade bs-example-modal-sm" id="postChallengeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">    
                    <div class="modal-dialog modal-md modal-login" style="height: auto;"role="document">         
                        <div class="modal-content login-modal">
                            <div class="modal-header">
                                <button type="button" class="close postChallengeModalClose" data-dismiss="modal" aria-hidden="true">&times;</button>
                                <h2 class="modal-title">How to post a Challenge?</h2>
                            </div>
                            <div class="row">
                                <div class="col-md-12 p-50 p-t-20">
                                    <p>At present only registered business and social organisations
                                        can submit a business-social challenge in Sociocharge Impact
                                    Lab.</p>
                                    <p>If you are an organisation and you would like to post a
                                    business challenge, please follow the following steps.</p>
                                    <ol>
                                        <li><a href="https://www.sociocharge.com/members/" style="color:#33cc00;">Register here,</a> as an organisation.</li>
                                        <li>Use organisation dashboard to add the business
                                        challenge for review.</li>
                                        <li>Sociocharge team connects & guides you for further processing.</li>
                                    </ol>
                                </div>
                            </div> 
                        </div>        
                    </div>
                </div>
                
                <div class="clearfix"></div>
                <?php include("footer.php")?>
                <script>
                    $(window).load(function() {
                    // Animate loader off screen
                    $(".loading-screen").fadeOut("slow");
                    });
                    var FsScrollAnimate = function() {
                    let windowHeight;
                    let _this = this;
                    let animateElements;
                    this.init = () => {
                    windowHeight = window.innerHeight;
                    animateElements = document.querySelectorAll('.fs-scroll');
                    checkElements();
                    configureScroll();
                    }
                    
                    function configureScroll() {
                    document.addEventListener('scroll', checkElements, {passive: true});
                    }
                    
                    function checkElements() {
                    animateElements.forEach((_el, index) => {
                    if (_el.getBoundingClientRect().top > windowHeight - 50) {
                    return;
                    }
                    
                    animateElement(_el);
                    })
                    }
                    
                    function animateElement(_el) {
                    _el.classList.remove('fs-scroll');
                    }
                    }
                    
                    var fsScrollAnimate = new FsScrollAnimate();
                    fsScrollAnimate.init();
                    
                    
                    // values to keep track of the number of letters typed, which quote to use. etc. Don't change these values.
                    var i = 0,
                    a = 0,
                    isBackspacing = false,
                    isParagraph = false;
                    
                    // Typerwrite text content. Use a pipe to indicate the start of the second line "|".  
                    var textArray = [
                    "Students in campuses",  
                    "Recent graduates",
                    "Early stage professionals"
                    ];
                    
                    // Speed (in milliseconds) of typing.
                    var speedForward = 100, //Typing Speed
                    speedWait = 2500, // Wait between typing and backspacing
                    speedBetweenLines = 1000, //Wait between first and second lines
                    speedBackspace = 25; //Backspace Speed
                    
                    //Run the loop
                    typeWriter("output", textArray);
                    
                    function typeWriter(id, ar) {
                    var element = $("#" + id),
                    aString = ar[a],
                    eHeader = element.children(".typeing"), //Header element
                    eParagraph = element.children("p"); //Subheader element
                    
                    // Determine if animation should be typing or backspacing
                    if (!isBackspacing) {
                    
                    // If full string hasn't yet been typed out, continue typing
                    if (i < aString.length) {
                    
                    // If character about to be typed is a pipe, switch to second line and continue.
                    if (aString.charAt(i) == "|") {
                    isParagraph = true;
                    eHeader.removeClass("cursor");
                    eParagraph.addClass("cursor");
                    i++;
                    setTimeout(function(){ typeWriter(id, ar); }, speedBetweenLines);
                    
                    // If character isn't a pipe, continue typing.
                    } else {
                    // Type header or subheader depending on whether pipe has been detected
                    if (!isParagraph) {
                    eHeader.text(eHeader.text() + aString.charAt(i));
                    } else {
                    eParagraph.text(eParagraph.text() + aString.charAt(i));
                    }
                    i++;
                    setTimeout(function(){ typeWriter(id, ar); }, speedForward);
                    }
                    
                    // If full string has been typed, switch to backspace mode.
                    } else if (i == aString.length) {
                    
                    isBackspacing = true;
                    setTimeout(function(){ typeWriter(id, ar); }, speedWait);
                    
                    }
                    
                    // If backspacing is enabled
                    } else {
                    
                    // If either the header or the paragraph still has text, continue backspacing
                    if (eHeader.text().length > 0 || eParagraph.text().length > 0) {
                    
                    // If paragraph still has text, continue erasing, otherwise switch to the header.
                    if (eParagraph.text().length > 0) {
                    eParagraph.text(eParagraph.text().substring(0, eParagraph.text().length - 1));
                    } else if (eHeader.text().length > 0) {
                    eParagraph.removeClass("cursor");
                    eHeader.addClass("cursor");
                    eHeader.text(eHeader.text().substring(0, eHeader.text().length - 1));
                    }
                    setTimeout(function(){ typeWriter(id, ar); }, speedBackspace);
                    
                    // If neither head or paragraph still has text, switch to next quote in array and start typing.
                    } else { 
                    
                    isBackspacing = false;
                    i = 0;
                    isParagraph = false;
                    a = (a + 1) % ar.length; //Moves to next position in array, always looping back to 0
                    setTimeout(function(){ typeWriter(id, ar); }, 50);
                    
                    }
                    }
                    }
                </script>
            </body>
        </html>                    