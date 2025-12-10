<?php
include("conf.php");

$page='es';
$title='Startup Founders: Accelerate your venture';
$metatitle='Founders of early stage startups tap entrepreneurial energy in the ecosystem to grow their startups';
$metakeyword='Growth, Network, scale, marketing, innovation, entrepreneurship, investors, mentors, experts ';
$metadesc='Founders of early stage startups save TIME, EFFORT and MONEY needed to solve some of their business challenges by tapping youth energy, getting leadership support and accessing the the investors';
$postimage=$strSiteUrl. 'img/impact_lab_img_1.png';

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
    .sec_1 .main_heading{font-size: 52px;font-weight: 700;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 40px;}
    .sec_2 .h1{font-size:22px;font-weight:400;line-height: 46px; margin:0px 0 0;}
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

<?php /*include("header_new.php")*/?>

<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl.'/impact-lab'?>">Impact Lab</a></li>
                    <li>Founders of early stage startups</li>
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
                 <div class="main_heading">Impact Lab for founders of early stage startups</div>
                <div class="sub_heading">Build and grow your venture with the Impact Lab by co-creating solutions to your pressing challenges</div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/impact_lab_img_1.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  



<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow"> Founders leading the early stage startups go through multiple challenges in a resource constraint settings. Impact Lab helps such founders save TIME, EFFORT and MONEY needed to solve some of those challenges by enabling them to tap youth energy, get leadership support and access to the the investors.
            <div class="h2 fs-scroll fs-slideup fs-slow">Accelerate with the Impact Lab</div>
            <div class="output fs-scroll fs-slideup fs-slow" id="output">
            <h1 class="cursor typeing"></h1>
        </div>

       </div>
       
    </div>
</section>



<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Ecosystem led actions</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Actions synergised on shared purpose always have greater chances of success. Efforts made in silos not only cost much but also take a good amount of precious time. Explore how being in the Impact Lab ecosystem helps your startup venture grow faster in the right direction. </p>
           
        </div>
    </div>
</section>



<section class="section">
    <div class="container sec">

     <div class="col flex_order center">        
                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Crowdsource solutions to your business problems</div>
                <p>The early stage of business growth is a cocktail of challenges with all resources severely constrained. Youth energy, leadership support, access to investors this is how we can help you! Submitting a business problem in the impact lab is a unique way of solving existing business challenges wherein founders work with talented youths & leaders to solve the challenges in a stipulated time. Challenges could be in - Strategy, Branding, Marketing, Sales, Product management and/or development etc.<br><b>Key benefits: </b><ul><li><b>Visibilty</b> in the network </li><li> <b>Business leadership</b> support </li><li> Team to solve your <b>business challenge</b></li><li>The bonus of finding perfect talent to fit in your team!</li></ul>
                <b>This is how it works:</b></p><ol><li>Founder submits a business challenge in a project form</li><li>Network attracts 2-4 talented youths to join the project</li><li>Impact Lab appoints a leader to facilitate the project</li><li> Founder works with an extended team for 4-8 weeks</li><li>At the end of the project final work is submitted to the founder </li></ol>
                	<b>Sounds interesting? </b><a href = "https://docs.google.com/forms/d/e/1FAIpQLSdbGnfQDSjT_oH1OOgrKHs9D1-8OLkFDDpoXGU9GtsYRAvJhg/viewform?usp=sf_link" target="_blank">Submit your business problem.</a><br>(This is a <b>paid service</b> & founder will be required to pay a platform fee before business problem is made live as a business challenge. Impact Lab team reviews submitted problems and connect back with founders to guide them on the next steps. Minimum platform fee for early stage startups: <del>INR25,000/-</del> INR15,000/- and taxes for 4 weeks of engagement.)
            </div>
             <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_cocreation_img.png" class="img-responsive" alt="">
            </div>  
            
        </div>

  <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/impact_lab_img_1.svg" class="img-responsive" alt="">
            </div>          
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Business Incubation to accelerate your venture</div>
                <p>Business incubation & acceleration are more than just physical facilities. <br><b>Ecosystem-led business incubation-cum-acceleration </b>covers the followings - <br></p><div style ="margin-left:50px;"><em> Purpose | Vision | Mission | Market landscaping | Team | Branding | Marketing | Strategy | Financials | Network connect. <br>
                 <b>Duration:-</b> 3 Months. (Fortnightly interactions & progress assessment)</em></div><br><p>You also get the follwoing opportunities:-<em><ol><li> Physical incubation opportunity at member incubators</li> <li>Access to domain experts, mentors & business leaders in the network</li><li>Participation in Sociocharge <b><u>Connect</u></b>: Members only meetings for founders to solve challenges together, develop synergies and build partnerships. </li></ol></em> Join the platform as an Individual and add your venture details under <b>'My Impact Idea'</b> section to apply. You will be contacted by the team if your idea is found suitable for induction. <br><a href="https://www.sociocharge.com/" target="_blank">Join as an Individual.</a></p> (Mentors & Experts in the Impact Lab ecosystem are chosen after a strict curation process on the basis of their capabilities & passion to support entrepreneurs. Platform fee: <del>INR35,000/-</del> INR30,000/- and taxes.) 
            </div>  

        </div>

<div class="col flex_order center">      
            
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Access Investors</div>
                <p>It is good to have investment but is wonderful to have the right investor. An investor who understands your business vision would make all the difference to your early stage start up. Join the platform as an Individual and add your venture details under 'My Impact Idea' section to apply. Once you add your venture details, Impact Lab team shall reach out to you for a quick discussion to understand your investment readiness & suggest a way forward with the ecosystem. Join as an Individual. <a href="https://www.sociocharge.com/" target="_blank">Join as an Individual.</a></p><em> (This is a paid service.Investors, Angel and/or VCs in the Impact Lab ecosystem are chosen after a strict curation process on the basis of their investment priorities to put the capital in right ventures.)</em>
            </div> 
           <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/il_investors_img_1.png" class="img-responsive" alt="">
            </div>  

        </div>

  <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/pdce_img.png" class="img-responsive" alt="">
            </div>          
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Activate your brand purpose</div>
                <p>Activate your brand purpose by enabling customer participation on shared initiatives through SAAS based solutions. This is a unique way of establishing a connect with customers at an emotion level. Creating a societal impact for your brand has never been easier. Join Sociocharge to make it visible, tangible & sustainable. Collaborate with other brands, social organizations and leverage shared initiatives. We want you to have customers who not only love your brand but share recommendations for it!Explore more on <a href = "/for-brands.php" target="_blank">Purpose connect </a> and reach out to us for more details & demonstration. </p>
            </div>  

        </div>
    </div>
</section>

<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow" >How to join</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow"></div>
        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Simple & easy steps</div>
                 <ol><li>
                 Create profile of your organisation by joining as an organisation</li>
                    <li>For ecosystem led business leadership, market access, collaborations & investment support <br>
                     (<em>Join as an individual founder and add your venture deck under 'My Impact Idea' section.</em>)</li>
                    <li>Venture deck is enabled in the ecosystem after review from the Impact Lab<br>(<em>Only verified mentors, experts & investors can access the details.</em>)</li>
                   <li>Activation in the ecosystem</li></ol>
            </div>

            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_howit_works_img.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>




<section class="section join-us">
    <div class="container sec">
        
        <a href="https://www.sociocharge.com/" class="ct-btn"><div class="heading text-center">Join the network</div></a>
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
    "Projects", 
    "Business incubation", 
    "Investments",
    "Brand purpose activation" 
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