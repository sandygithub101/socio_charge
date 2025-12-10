<?php
include("conf.php");
$title='Internships for students pursuing their graduations';
$metatitle='Internship for college students. Students work on live projects in a team setting';
$metakeyword='Internship, Students, Campus, aspiring founders,Social Impact, Purpose driven business solutions';
$metadesc='Internship at Sociocharge is a unique opportunity for students to learn by working on live projects from startups & businesses.Our purpose behind these internships is to uncover hidden leadership potential in students from around the world to solve the problems that matter to all of us. All selected candidates become part of Sociocharge community. ';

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
    .sec_1 .sub_heading{font-size: 22px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 30px;}
    .sec_2 .h1{font-size:24px;font-weight:400;line-height: 46px; margin:0px 0 0;}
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
                    <li>Work with founders</li>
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
                <div class="main_heading">Work <br>with founders</div>
                <div class="sub_heading">The most exciting way to learn is to work with founders and solve their startup challenges in actual team setting.</div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/impact_lab_img_1.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  

<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow">Imagine you are working with an actual entrepreneur and then imagine the first hand learning you could attain! That is the difference between classroom and real world, theory and practise here at Impact Lab.</div>
        <div class="h2 fs-scroll fs-slideup fs-slow">Exclusively for University Students</div>
        <div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>
    </div>
</section>


<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Explore</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">How Impact Lab can propel your entrepreneurial journey!</div>
        <div class="col flex_order center">
            <div class="col-md-8 flex_2 fs-scroll fs-slideup fs-slow">
                <!--<div class="col_heading">Youths in any part of the world</div>-->
                <p>
                    Students can experience step-by-step learning and suggest remedies for problems chosen catered to their passion & skill sets. Problem statements are screened & put up in a project form by startups & businesses in the ecosystem. You should consider working on these projects only if you are absolutely certain to learn & experience team working to benefit your future career prospects. <a href = "/il-projects.php" target="_blank"> Explore live projects</a> before you apply.  <br><b>Key benefits- </b><ol><li> Result oriented engagement</li><li> Individual/Team focus</li><li> Team working experience</li><li> Exposure to product management leadership</li><li>Internship certificate </li><li><b>Letter of Recommendation</b> to best performers </li></ol></p><p> <b>Take an early start to sharpen your skills in- </b>                                                                                                                               <ol><li> Product Management</li><li> Product Design</li><li> Technology Development</li><li> Product Strategy | Marketing | Branding</li><li> Content Leadership</li></ol> 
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
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Structure</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">4-8 Weeks |  5-10 Interactive sessions</div><br>
        <div class=" fs-scroll fs-slideup fs-slow"><br>
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active"><a href="#stage1" aria-controls="stage1" role="tab" data-toggle="tab">Orientation</a></li>
                <li role="presentation"><a href="#stage2" aria-controls="stage2" role="tab" data-toggle="tab">Weekly interactions</a></li>
                <li role="presentation"><a href="#stage3" aria-controls="stage3" role="tab" data-toggle="tab">Submission</a></li>
            </ul>
            <div class="tab-content">

                <div role="tabpanel" class="tab-pane fade in active" id="stage1">
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Orientation</div>

                            <p>All selected student interns go through a brief orientation session wherein they get more inputs on ongoing projects, clarify doubts and form teams for respective projects. <br> <a href = "/il-projects.php" target="_blank"> Explore live projects.</a> </p> <em>A Project duration could be 4-8 weeks depending upon the company that initiated the project.</em>
                        </div>
                       <!-- <div class="col-md-4 flex_1">
                            <img src="img/orientation.svg" alt="" class="img-responsive">
                        </div>-->
                    </div>
                </div>

               <div role="tabpanel" class="tab-pane fade" id="stage2">
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Weekly interactions</div>
                            <p>All teams present their weekly work every week in a session moderated by a leader in the ecosystem. Each team gets feedback on work done in previous week(s) & guidance for the next level of work.</p>
                        </div>

                        <!--<div class="col-md-4 flex_1">
                            <img src="img/team-working.svg" alt="" class="img-responsive">
                        </div>-->
                    </div>
              </div>


                <div role="tabpanel" class="tab-pane fade" id="stage3">
                    <div class="col flex_order center">
                        <div class="col-md-8 flex_2">
                            <div class="col_heading">Submission</div>
                            <p>After completing 4 weeks of work each team submits work on assigned project in a structured format.</p>
                            <p>Internship certificates are issued to each student within one week of report submission. <b>LORs</b> are issued to only promising & best performers.
                             </p>
                            
                        </div>
                        <!--<div class="col-md-4 flex_1">
                            <img src="img/stage3.svg" class="img-responsive" alt="">
                        </div>-->
                    </div>
                </div>


            </div>
        </div>
    </div>
</section>



<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">What students are saying about it</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow"></div>
        <center><br><br><div style="width: 75%;">
        	The experience was great and extremely educational in the terms that it helped me branch out and learn more about the field I want to gain experience in while working towards the common cause of Sociocharge. Our aim being that we have to think of innovative ways in our field of experience (Law in my case) to find sustainable ways to preserve the environment and prevent climate change<br>
        	- Sruthi Jayaprakash, ILS Law College  <br><br>
        	 It was seriously great as I worked upon the problem statement which I had and have a keen interest in resolving. Thank you genuinely for the opportunity, I wish I will again have a chance to work with you and excel my experience.<br>- Pranav Prashant Dagwar, Doon business school, Dehradun.<br><br>
        	 It was very good and very much helpful for me , innovative too.<br> - Arya Mukherjee, RCCIIT.  

        </div></center>    
    </div>
</section>

<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Why wait!</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Experience entreprenuership before starting your own</div> 
    </div>
</section>

<br><br>


<section class="section join-us">
    <div class="container sec">
        <!--<img src="img/join-us-img.png" class="img-responsive" alt="">-->
        <a href = "/il-projects.php" target="_blank"><div class="heading text-center">Explore projects</div></a>
        <div class="sub_heading text-center line">Select your project & apply</div>            
    </div>
</section>

<br>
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
    "Any course",  "Any campus",  "Any country", 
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