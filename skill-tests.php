<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

$title='Test your skills, build your skill profile on Sociocharge.';
$metatitle='Assess your job readiness with test library designed by industry experts.';
$metakeyword='Jib readiness, Skills, Assessment, Career, Leaderboard';
$metadesc='Gateway to kickstart your dream career with jobs that match you skills  & interests and company you love to work for.';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<style>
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
    .sec_1 .main_heading{font-size: 72px;font-weight: 700;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 30px;}
    .sec_2 .h1{font-size:26px;font-weight:500;line-height: 46px; margin:0px 0 0;}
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
</style>
<body style="background-color:white;">
    <!-- added by hemant, as there was error can not find $ -->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>

<?php include("header_ini.php")?>
<?php /*include("header_new.php")*/?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Skill Tests</li>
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

                      <li role="presentation" class="active"><a href="skill-tests.php">About</a></li>
                      <li role="presentation"><a href="tests.php">Tests</a></li>
					  <li role="presentation"><a href="challenges.php">Challenges</a></li>
                      <li role="presentation"><a href="il-projects.php">Projects</a></li>
                      
                      
                    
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
                <div class="main_heading">Showcase your skills.</div>
                <div class="sub_heading">Gateway to kickstart your dream career with jobs that match your skills  & interests and company you love to work for.</div>
                

            </div>
            <div class="col-md-5 flex_1">
                <img src="img/impact_lab_img_1.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  
<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow">Old CV based screening is  dying. <br>
        More than 50% companies are preferring skill based hiring. </div>
        <div class="h2 fs-scroll fs-slideup fs-slow">Make yourself stand out.</div>
       <div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>

    </div>
</section>


<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Explore</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">How you build your skill based profile.<br>
            </div>
        <div class="col flex_order center">
            <div class="col-md-8 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Business challenges.</div>
                <p>
                    We bring curated real business problems from startups & corporates for you to solve, compete & win. 
                    In the process you shocase your skills to companies and build your skill profile that helps you get your preferred job.

                </p>
            </div>
            <div class="col-md-4 flex_1 text-center fs-scroll fs-slideup fs-slow">
                <img src="img/boy.svg" alt="" class="img-responsive">
            </div>
        </div>
    </div>
</section>


<section class="section">
    <div class="container sec">
       <!-- <div class="heading text-center fs-scroll fs-slideup fs-slow">Founders</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Founders of early stage startups</div>-->
        <div class="col flex_order center">
            <div class="col-md-4 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/build-grow-your-venture.svg" class="img-responsive" alt="">
            </div>
            <div class="col-md-8 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Projects & tests.</div>
                <p>
                    Grab gig projects that interests you from companies and earn. Completing the projects successfully ads up in your skill profile as proof of work.
                    This helps your profile become stronger and attractive for companies that are looking to hire talent based on real skills.<br><br>

                    We are also bringing you skill based tests designed by industry experts. You can build your score in specific skills by taking the tests.

                </p>
            </div>
            
        </div>
    </div>
</section>


<div class="clearfix"></div>
<?php include("footer.php")?>
<script>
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
    "Solve real business problems.", 
    "Take up your gig projects.", 
    "Take tests & build your score."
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