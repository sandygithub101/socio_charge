<?php
include("conf.php");

$page='es';
$title='Campus Entrepreneurship Lab from Sociocharge Impact Lab';
$metatitle='Campus Entrepreneurship Lab: A dedicated phygital lab for progressive campuses; connected with Impact Lab ecosystem';
$metakeyword='Students, campuse startups Entrepreneur, Startups, Internship, Investment, Fundraising, Leadership';
$metadesc='A dedicated phygital entrepreneurship lab for progressive campuses; connected with Impact Lab ecosystem';
$postimage=$strSiteUrl. 'img/build-a-hub-of-innovation-entrepreneurship.png';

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
    .sec .sub_heading{font-size: 16px;font-weight:400; line-height: 28px;}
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
    .sec_1 .main_heading{font-size: 50px;font-weight: 700;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 40px;}
    .sec_2 .h1{font-size:28px;font-weight:400;line-height: 46px; margin:0px 0 0;}
    .sec_2 .h2{font-size:24px;font-weight:700;color: #30c200; margin:30px 0 0;}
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

<?php /*include("header_new.php")*/?>

<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li><li><a href="<?=$strSiteUrl.'impact-lab.php'?>">Impact Lab</a></li>
                    <li>Campus Entrepreneurship Lab</li>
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
                <div class="main_heading">Campus Entrepreneurship Lab</div>
                <div class="sub_heading">A dedicated phygital lab for progressive campuses to assist them become a hub for innovation & entrepreneurship. </div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/build-a-hub-of-innovation-entrepreneurship.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  



<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow"> <b>One startup</b> | <b>Each campus</b> | <b>Every year</b>
        	<div class="h2 fs-scroll fs-slideup fs-slow">Lab makes it happen</div>
            <!--<div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>-->
       </div>
       
    </div>
</section>



<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Ecosystem led actions</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">In the current scenario, the existing campus based e-cells offer a very short term exposure to students. This does not produce meaningful outcomes because the programme lacks continuity. <b>Campus Entrepreneurship Lab </b>allows students to experience entrepreneurship in a risk-free environment before they start their own enterprise. Explore how we can help transform your campus into a hub for innovation & entrepreneurship.
        </p> <em>Idea Generation | Internships | Challenges | Tech Development | Business Incubation | Live Projects | Purpose360 </em></div>
    </div>
</section>



<section class="section">
    <div class="container sec">

     <div class="col flex_order center">        
                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Idea Generation</div>
                <p><b>Campus Entrepreneurship Lab </b> allows students to propose innovative ideas in finding solutions to problems. Through regular brainstorming sessions and free discussion in the presence of leaders, we help create an ecosystem that helps students distill their ideas and hone critical thinking. <br></p>
            </div>
             <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brainstorming_on_ideas_img.png" class="img-responsive" alt="">
            </div>  
            
        </div>

  <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/impact_lab_img_1.svg" class="img-responsive" alt="">
            </div>          
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Students work with Startup Founders</div>
                <p>A unique opportunity for students to work on live projects as per their passion, skills and goals. Students select their projects from ongoing Impact Lab initiated <a href = "/il-projects.php" target="_blank">projects</a> or projects initiated by businesses in the ecosystem, form a team with other students from various campuses and work in a team setting for a minimum duration of 4 weeks. All participating students who complete the project participation get certificates.</p>
            </div>  

        </div>

        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Business-led challenges</div>
                <p>Young minds work their best when they are challenged through meaningful business-social challenges. Impact Lab brings real life innovation challenges and/or industry validated problems for students to solve so that they develop stronger <b>critical thinking </b>& <b>problem solving abilities</b>. Competition to win awards makes it exciting to all.</p>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/challenges_img.png" class="img-responsive" alt="">
            </div>
        </div>


    
        <div class="col flex_order center">                
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_workshop_img.png" class="img-responsive" alt="">
            </div>
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Integrated technology development</div>
                <p>Business ideas that need technology development need appropriate technology envionment to build protoypes. It is not always easy for all the students in all the campuses to build such an environment wherein technology development can happen smoothly. Lab makes it easy by enabling access to <b> cloud based technology development environment </b>for students. Students directly get into the development without bothering on building the enabling environment for their technology solution.  Best suited to campuses as it allows a continuity in the project with the change in the student coders.</p>
            </div>
            
        </div>

        <div class="col flex_order center">      
                     
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Business incubation</div>
                <p>
                	Students from campuses can put up their ideas for review in the Impact Lab, receive feedback & guidance from leaders in the ecosystem. All the students from the participating campuses can get their queries addressed related to their ideas. 
                </p>
                <p>Startups emerging out from campuses get ecosystem led Business Incubation support. They all get entry into the <a href = "/impact-lab.php" target="_blank">Impact Lab</a> ecosystem for open networking & connect with other key stakeholders. Active presence of stakeholders such as Mentors, Experts, Investors, AICs/Incubatros makes it effective & convenient for the campuses to support students-led startups from the campuses. <br><em>Business leadership | Experts connect | Market access | Investment support</em></p>
            </div>  
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_incubation_img.png" class="img-responsive" alt="">
            </div> 

        </div>

        <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_cocreation_img.png" class="img-responsive" alt="">
            </div>  
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Live projects to co-create solutions to business-social problems</div>
                <p>Many businesses are looking for innovative ideas/solutions to solve their business-social problems. CEL enables campuses to collaborate with corporates on research & product development. CEL enables students to participate and work with businesses to solve these challenges. This helps build meaningful relationships between corporates and campus, paving the way for brighter job prospects for graduates.<br><a href = "/il-projects.php" target="_blank">Explore ongoing projects.</a></p></p>
            </div> 
           

        </div>

         <div class="col flex_order center">        
                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Purpose360</div>
                <p>Many students have wonderful business ideas and aspire to start their own. However, due to lack of mentorship and support their ideas never get the opportunity to take off. Purpose360 attempts to provide an experiential environment to aspiring founders so that they lead on their ideas confidently. Purpose 360 is a 14 week entrepreneurship leadership experience aimed at aspiring entrepreneurs. It streamlines the efforts of students and campuses and increases the success rate of startups born in the campus environment. <br><a href = "/purpose360.php" target="_blank">Explore more on PURPOSE360</a></p>
            </div>
             <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/impact_lab_img_1.png" class="img-responsive" alt="">
            </div>  
            
        </div>


    </div>
</section>






<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">How to join</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Campuses subscribe to the Impact Lab. <br>Impact Lab makes its presence in the campus as <i>Campus Entrepreneurship Lab.</i></div>
        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Simple & easy steps</div>
                <p>Any campus can join the Impact Lab in the following steps </p>
                   
                    <ol><li>Join the platform as an organisation for free (Pls use official email ID only)</li>
                    <li>Impact Lab team assesses the needs and aspirations of the campus</li>
                    <li>Agree on annual calendar </li>
                    <li>Campus activation in the ecosystem</li></ol>

            </div>

            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_howit_works_img.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container sec">
        <div class="heading text-center line fs-scroll fs-slideup fs-slow">More benefits</div>
        <div class="col flex_order center">                
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/build-a-meaningful-industrial-academia-connect.svg" class="img-responsive" alt="">
            </div>
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <p>Campuses with Entrepreneurship Lab get differentiated positioning & visibility.</p>                 
                <ol><li>More number of Startups are expected to emerge from the campuses each year</li>
                
               <li>Campuses find themselves moving up in various rankings year on year</li>
               
                 <li>Improved Industry-Academia relationship makes better job prospects for the students</li>
            
                <li>An opportunity to do collaborative research & product development with other institutes & businesses</li></ol>
        </div>
    </div>
</section>





<section class="section join-us">
    <div class="container sec">
        
        <a href="https://www.sociocharge.com/members/" class="ct-btn"><div class="heading text-center">Join the network</div></a>
        <div class="sub_heading text-center line">Play your part & make a difference</div>            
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
    "Brainstorming on ideas", 
    "Internships with Startup Founders", 
    "Business-led challenges",
    "Business incubation",
    "Live Projects for Students",
    "Integrated tech development",
    "Purpose360"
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