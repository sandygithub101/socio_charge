<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

$title='Purpose360: Entrepreneurship experience in a risk free environment for aspiring founders.';
$metatitle='Purpose360: Entrepreneurial leadership experience for aspiring founders. Discover, Experience & Build';
$metakeyword='Entrepreneurship, startups, students, aspiring founders, Students, Social Impact, Purpose driven business solutions';
$metadesc='Purpose360 - Enabling environment for aspiring founders to solve challenges through business solutions';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<style>

    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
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
    .sec_1 .main_heading{font-size: 72px;font-weight: 700;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 30px;}
    .sec_2 .h1{font-size:32px;font-weight:500;line-height: 46px; margin:0px 0 0;}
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
                    <li><a href="<?=$strSiteUrl.'impact-lab.'?>">Impact Lab</a></li>
                    <li>Purpose360</li>
                </ul>
            </div>
        </div>
    </div>
</section>


<div class="clearfix"></div>

<section class="section first">
    <div class="container">
        <div class="flex_order sec_1 end">
            <div class="col-md-7 flex_2">
                <div class="main_heading">PURPOSE360</div>
                <div class="sub_heading">Entrepreneurship experience for students & <br>aspiring founders in a risk free environment.</div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/impact_lab_img_1.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  

<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow">Your campus must not be a limiting factor. <br> If you are an aspiring entrepreneur, your search ends here.</div>
        <div class="h2 fs-scroll fs-slideup fs-slow">Purpose360 is for</div>
        <div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>
    </div>
</section>

<section class="section">
    <div class="container sec">
        <!--<div class="heading text-center fs-scroll fs-slideup fs-slow">Explore</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">How Purpose360 helps you prepare for your venture</div>-->
        <div class="col flex_order center">
            <div class="col-md-8 flex_2 fs-scroll fs-slideup fs-slow">
                <!--<div class="col_heading">Youths in any part of the world</div>-->
                <p>
                    <strong>Purpose360</strong> is experience oriented entrepreneurial leadership learning for students & aspiring founders. It is fully integrated with the global ecosystem & led by <b>Purpose Leaders</b> who are industry veterans/entrepreneurs & alumni of <b>IITs/IIMs/INSEAD/Purdue/Chicago University </b> & many other elite institutes. <br> You could be - <ul><li>
                    A <b>University Student</b>, it doesn't matter where & what you study.</li><li>
                    A <b>youth</b>, it doesn't matter which city or country you belong to.</li><li>
                    A <b>young working professional</b>, it doesn't matter where and what you work.</li></ul>
                    If you are really passionate to solve problems through business solutions, prepare yourself & build with the integrated global ecosystem.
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
        <div class="heading text-center fs-scroll fs-slideup fs-slow">What previous participants are saying</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow"></div>
        <center><br><br><div style="width: 75%;">
        	Overall  good, very helpful team and good place to learn.<br>
        	- <b>Tushar Sethia, IIT Guwahati </b> <br><br>
        	 I got to work on real life problem statement in the Farming sector and the learning experience was amazing. All the projects of sociocharge have great potential to transform lives of people and it was overwhelming to work on such projects <br>- <b>Omkar Dashetwar, IIM Shilong </b> <br><br>
        	 I was able further develop my entrepreneurial, teamwork and time management skills. Moreover, I networked and collaborated with like-minded students from different campuses and broadened my horizons. It was truly a unique experience.<br> - <b> Wina Tamar, Bahcesehir Cyprus University  </b>

        </div></center>    
    </div>
</section>



<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">How it works</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Discover | Experience | Build</div><br>
        <div class=" fs-scroll fs-slideup fs-slow"><br>
            <!-- Nav tabs -->
            <!--<ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active"><a href="#stage1" aria-controls="stage1" role="tab" data-toggle="tab">Phase 1</a></li>
                <li role="presentation"><a href="#stage2" aria-controls="stage2" role="tab" data-toggle="tab">Phase 2</a></li>
                <li role="presentation"><a href="#stage3" aria-controls="stage3" role="tab" data-toggle="tab">Phase 3</a></li>
            </ul>-->
            <div class="tab-content">

                <!--<div role="tabpanel" class="tab-pane fade in active" id="stage1">-->
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Discover your passion | 2 weeks</div>
                            <p>A start up is meant more than for investment raise and exits, it exists to continuously evolve to solve the identified challenge sustainably. Founders should be absolutely clear on why they are starting a venture and how their prospective ventures are aligned to who they are as individuals. 
</p>
                            <p>In this phase you will use Do It By Yourself (DIY) 'Purpose Discovery' framework for self assessment followed by a virtual interaction with one of the <a href = "/mentors.php" target="_blank">Purpose Leaders </a> from Sociocharge network.</p>
                            <p>After completing this phase, you can expect-</p>
                            <ul class="list-styled">
                                <li>Clarity on your goals that are aligned to your passion & skills.</li>
                                <li>Clarity on weak points that need to be worked upon.</li>
                                <li>Clarity on how to leverage your strengths to your benefits.</li>
                                <li>Ability to assess or find your business idea that is aligned with your strenghts & passion.</li>
                               
                            </ul>
                            <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#howItWorkTab1">How Phase 1 works?</a>-->                          
                            <!--<p class="text-right">Two weeks</p>-->
                        </div>
                        <div class="col-md-4 flex_1">
                            <img src="img/orientation.svg" alt="" class="img-responsive">
                        </div>
                    </div>
                <!--</div>-->

               <!-- <div role="tabpanel" class="tab-pane fade" id="stage2"> -->
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Experience 'Team working' | 8 weeks</div>
                            <p>Building a venture is a complex journey and you have to work with diversified people or figure out best possible team members for your venture. Experience working with unknown people for a possible ongoing startup project. </p>
                            <p>In this phase you will select a live project from ongoing <a href = "/il-projects.php" target="_blank"> projects</a> in the impact lab and work as per your preferred role in a team.</p>
                            <p>After completing this phase, you can expect-</p>
                            <ul class="list-styled">
                                <li>How to navigate work in a team setting.</li>
                                <li>Stronger reasoning & problem solving abilities.</li>
                                <li>Better communication, group discussion & presentation skills.</li>
                                <li>An opportunity to find potential co-founder and/or team mates.</li>
                                
                            </ul>
                            <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#howItWorkTab2">How Phase 2 works?</a> -->
                            <!--<p class="text-right">Eight weeks | Weekly interactions</p>-->
                        </div>

                        <div class="col-md-4 flex_1">
                            <img src="img/team-working.svg" alt="" class="img-responsive">
                        </div>
                    </div>
              <!--  </div>-->


                <!--<div role="tabpanel" class="tab-pane fade" id="stage3">-->
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Build upon your own idea | 4 weeks</div>
                            <p>Swimming is not learnt until one jumps into the water.</p>
                            <p>Learn core business fundamentals that are applicable in any business and apply them in your own idea. Go through a blended experience of learning & executing your own idea to translate it into a meaningful shape.
</p>
                            <p>After completing this phase, you can expect-</p>
                            <ul class="list-styled">
                                <li>Fair clarity on defining a problem, branding, marketing, strategy, product roadmap, financial modelling, pitch deck, vision & mission.</li>
                                <li>A good start to your own venture idea.</li>
                                <li>An opportunity to get your venture idea inducted into the Impact Lab ecosystem.</li>
                                <li>A Certificate - 'Purpose Driven Aspiring Founder'.</li>
                            </ul>
                            <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#howItWorkTab3">How Phase 3 works?</a>-->
                             <p>Fee for Purpose360 per individual: <del>INR6999/-</del> <b>INR4999/- & Taxes. </b></p>
                        </div>
                        <div class="col-md-4 flex_1">
                            <img src="img/stage3.svg" class="img-responsive" alt="">
                        </div>
                    </div>
               <!-- </div>-->


            </div><center><em>You should consider joining purpose360 only if you are <b>absolutely certain</b> to learn & experience entrepreneurial leadership.</em></center>
        </div>
    </div>
</section>


<!-- Modal -->
<div class="modal fade" id="howItWorkTab1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">How it works?</h4>
            </div>
            <div class="modal-body">
                <p>Once you register for this phase you will be doing the followings.</p>
                <p>Week1</p>
                <ul class="list-unstyled">
                    <li>1. Get access to Purpose Discovery Tool and do self assessment within 7 days.</li>
                    <li>2. You submit assessment to unlock the interaction with Sociocharge Purpose Leaders in next week.</li>
                </ul>
                <p>Week2</p>
                <ul class="list-unstyled">
                    <li>1. You get invite to have virtual discussion with Sociocharge purpose leaders.</li>
                    <li>2. You get answer to your queries, doubts and get feedback from leaders.</li>
                    <li>3. Get ready for the next phase that starts on first date of every month.</li>
                </ul>

            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="howItWorkTab2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">How it works?</h4>
            </div>
            <div class="modal-body">
                <p>Once you reach in this phase. You will be going with the following process to experience team working.</p>
                <ul class="list-unstyled">
                    <li>1. Introduction with other team members and brief about the projects. This will also include specific work that
you and your team will be doing in the first week.</li>
                    <li>2. Thereafter, your team will be connecting with Project leaders from Sociocharge every week. In this interaction your team will be talking about the work done, challenges faced and next plan of actions.</li>
                    <li>3. Your team will be presenting 4 weeks of work as a mid-review at the end of fourth week.</li>
                    <li>4. Final work submission will be done at the end of 8th week.</li>
                    <li>5. You will be asked to share feedback on each member in your team.</li>
                    <li>6. After submission, you get ready for the next phase that starts on first date of every month.</li>
                </ul>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="howItWorkTab3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">How it works?</h4>
            </div>
            <div class="modal-body">
                <p>Once you reach in this phase. You will be going with the following process to build upon your own idea.</p>
                <p>Week1:</p>
                <ul class="list-unstyled">
                    <li>1. Explore in detail problem you are solving or you want to solve.</li>
                    <li>2. Prepare small presentation and present before Sociocharge leaders at the end of the first week.</li>
                    <li>3. Post your presentation, you will be learning the core business fundamentals to be used in next week's work.</li>
                </ul>
                <p>Week2:</p>
                <ul class="list-unstyled">
                    <li>1. Present your idea basis what you learned and understood in previous week.</li>
                    <li>2. Get further learnings on core business fundamentals to be used in next week's work.</li>
                </ul>
                <p>Week3:</p>
                <ul class="list-unstyled">
                    <li>1. Present your idea basis what you learned and understood in previous weeks.</li>
                    <li>2. Get further inputs to refine your idea.</li>
                </ul>
                <p>Week4:</p>
                <ul class="list-unstyled">
                    <li>1. Final presentation of your idea.</li>
                    <li>2. Face the questions that investors ask.</li>
                </ul>
                <p>Post your final presentation, you can submit your idea deck to get entry into the Impact Lab ecosystem for open & assisted support. You claim your Purpose360 certificate and get it delivered to you within 7  days of your claim.</p>
            </div>
        </div>
    </div>
</div>


<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Explore a unique experience on entrepreneurship</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow"></div>  
    </div>
</section>


<br>
<br>
<section class="section join-us">
    <div class="container sec">
        <!--<img src="img/join-us-img.png" class="img-responsive" alt="">-->
        <a href = "https://docs.google.com/forms/d/e/1FAIpQLSfRdGPhqfU2ysVTcM9GVLShQINKCP7AFDqqoWMBBuysisW60w/viewform?usp=sf_link" target="_blank"><div class="heading text-center">Apply</div></a>
        <!--<div class="sub_heading text-center line"></div> -->           
    </div>
</section>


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
    "University Students", 
    "Youths in any city", 
    "Early stage professionals",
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