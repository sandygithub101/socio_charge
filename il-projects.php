<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

$title='Impact Projects: Co-creation of solutions to business-social problems in the Impact Lab';
$metatitle='Impact Projects: Solving challenges through business solutions';
$metakeyword='Entrepreneurship, Social Impact, Purpsoe driven business solutions';
$metadesc='Impact Projects - Sociocharge initiatied and/or industry validated problems that need business solutions';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>

<link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">
    <style>
        body{font-family: 'Open Sans', sans-serif;}
        .card-strategy{display: flex; flex-wrap: wrap; padding:20px 0;}
        .card-strategy li{background-color: white; padding:20px 20px 40px; border:6px solid #fff9d6; width:calc(50% - 30px);margin-right:30px;margin-bottom:30px;}
        .card-strategy li h3{font-size:20px;font-weight:500;line-height:36px; color: #777;}
        .card-strategy li a{font-size:14px;color: green;}
        @media only screen and (max-width: 600px) {
            .card-strategy li{width:100%;margin-right:0;}
        }
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}     
    
    .section{padding: 80px 0 0;}
    .section.light_green{background-color: #fff9d6; padding-bottom: 70px; margin-top: 30px;}
    .section.join-us{background-color: #fff9d6; padding-bottom: 100px; margin-top: 100px;}
    .flex_order{display:flex; margin-bottom:30px;}
    .flex_order.center{align-items: center;}
    .flex_order.end{align-items: flex-end;}
    .sec .heading{font-size: 44px;font-weight: 700;text-transform: uppercase; margin-bottom: 15px; color: #777;}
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
    .sec_1 .main_heading{font-size: 56px;font-weight: 700; color: #777;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600; color: #777;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 30px;}
    .sec_2 .h1{font-size:26px;font-weight:600;line-height: 46px; color: #777;margin:30px 0 0;}
    .sec_2 .h2{font-size:30px;font-weight:700;color: #30c200; margin:30px 0 0;}
    .sec_2 .typeing{font-size:18px;font-weight:600;margin:30px 0 0;}
    .cursor::after {content:'';display:inline-block;margin-left:3px;background-color:#777;animation-name:blink;animation-duration:0.5s;animation-iteration-count: infinite; }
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
        .sec .heading{font-size: 30px; line-height: 32px; }
        .sec .sub_heading{font-size: 18px;}
        .sec .col{padding-top: 50px;}
        .sec .nav-tabs li a{padding: 8px 15px;font-size: 16px;}
        .sec_1 .main_heading{font-size: 40px;margin-bottom:10px; }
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
<?php /*include("header_new.php")*/?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl.'skill-tests.php'?>">Skill Tests </a></li>
                    <li>Projects</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="col-lg-12 tabs-iconbox">
    <div class="row tab-header">
        <div class="container">
            <div class="row">
                <ul class="nav nav-tabs" role="tablist">
                      <li role="presentation" ><a href="skill-tests.php">About</a></li>
                      <li role="presentation"><a href="tests.php">Tests</a></li>
					  <li role="presentation"><a href="challenges.php">Challenges</a></li>
                      <li role="presentation" class="active"><a href="il-projects.php">Projects</a></li>
                      
                      
                    
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<section class="section first">
    <div class="container">
        <div class="flex_order sec_1 end">
            <div class="col-md-7 flex_2">
                <div class="main_heading">Projects</div>
                <div class="sub_heading">An opportunity for talented students/youths to work with startup founders & learn by solving real life business challenges.</div>
                
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/brand_solutions_cocreation_img.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  
<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow">Businesses & startups put up their specific business problems in a project form & work with Impact Lab leaders & passionate youths to solve those problems.</div>
        <div class="h2 fs-scroll fs-slideup fs-slow">Participate if you are </div>
        <div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>
    </div>
</section><center><p>(If you are a founder and want to submit your impact project, <a href ="/founders.php" target="_blank">Explore here.)</a></p></center>
<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Explore & participate</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow"></div>
        
    </div>
</section><br><br>
<div class="container">
        <ul class="card-strategy list-inline">
            <li class="text-center">
                <h3>Edumilieu - Develop a module wherein schools can create their profile & add specific requirements</h3>
                <h5>from <br><br> <a href ="https://www.sociocharge.com/brand/sociocharge-1" target="_blank">Sociocharge</a></h5>
                <p>Category: Product Development | Duration: 4 weeks | Status: Open</p>
                <a href="project_detail.php?pr_id=1" target="_blank">View Details</a>
            </li>
            <li class="text-center">
                <h3>Sociofarms - Activate informative web-interface</h3>
                <h5>from <br><br><a href ="https://www.sociocharge.com/brand/sociocharge-1" target="_blank">Sociocharge</a></h5>
                <p>Category: Product Development | Duration: 4 weeks | Status: Open</p>
                <a href="project_detail.php?pr_id=2" target="_blank">View Details</a>
            </li>
            <li class="text-center">
                <h3>SociohealthPlus - Develop a PRD & design</h3>
                <h5>from <br><br><a href ="https://www.sociocharge.com/brand/sociocharge-1" target="_blank"> Sociocharge</a></h5>
                <p>Category: Product Management | Duration: 4 weeks | Status: Open</p>
                <a href="project_detail.php?pr_id=3" target="_blank">View Details</a>
            </li>
            <li class="text-center">
                <h3>G2M Strategy for "Farming for all"</h3>
                <h5>from <br><br> <a href ="https://www.sociocharge.com/brand/farming-for-all-208" target="_blank">Farming for All</a></h5>
                <p>Category: Strategy | Duration: 4 weeks | Status: Closed</p>
                <a href="project_detail.php?pr_id=4" target="_blank">View Details</a>
            </li>

			 <li class="text-center">
                <h3>Abhyuday Bharat - Build a protoype</h3>
                <h5>from <br><br> <a href ="https://www.sociocharge.com/brand/sociocharge-1" target="_blank">Sociocharge</a></h5>
                <p>Category: Product Development | Duration: 8 weeks | Status: Open</p>
                <a href="project_detail.php?pr_id=5" target="_blank">View Details</a>
            </li>

        </ul>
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
    "An aspiring founder", 
    "A student", 
    "An early stage working professional"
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