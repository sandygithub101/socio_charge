<?php
include("conf.php");

$page='es';
$title='Build your own impact network';
$metatitle='Connect with people & organisations on shared purpose';
$metakeyword='Network, purpose economy, impact, innovation, entrepreneurship, mentors, experts ';
$metadesc='People connecting on shared values & aspirations makes up biggest force for the positive change';
//$postimage =$strSiteUrl.'home/Let-the-community-know-your-purpose.png';
$postimage=$strSiteUrl. 'img/il_projects_img_2.png';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>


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
    .sec_1 .main_heading{font-size: 72px;font-weight: 700;}
    .sec_1 .sub_heading{font-size: 24px;font-weight:600;}
    .sec_1 p{font-size: 16px;color: #777;line-height: 40px;}
    .sec_2 .h1{font-size:26px;font-weight:600;line-height: 46px; margin:0px 0 0;}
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
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Individuals</li>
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
                <div class="main_heading">Sociocharge for individuals</div>
                <div class="sub_heading">Discover your passion for a cause & collaborate with like-minded members to create the change you want to see.</div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/il_projects_img_2.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  



<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow"><b>Success is a measure of how authentically you live your purpose.</b>
            <div class="h2 fs-scroll fs-slideup fs-slow"> Let your purpose <b><i> glow</i></b> <i>&</i> <b><i>flow</i></b> through you. </div></div>
    </div>
</section>


<section class="section">
    <div class="container sec">
        
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Actions </div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow" >Purpose without actions has no meaning.<br>Explore various actions that you can take to lead on your purpose with Sociocharge.</div>

        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Express your purpose</div>
                <p>Sociocharge is a unique platform wherein people and organizations connect on the basis of shared purpose & make a positive difference. There are many ways you can express your purpose and chalk your path. Begin your journey at Sociocharge!
                	<br> <ul><li>Meet people & organisations with a shared purpose, <a href="/" targe="_blank"><strong>create your profile.</strong></a></li>

                	<li>Share a business or a community <b>problem you wish to solve </b>& let community help you move ahead.
                    </li>

                    <li>Apply your learning & experience in solving pressing problems put forward by other commnunity members.</li>

                    <li>Explore <a href="https://www.sociocharge.com/initiatives" targe="_blank"><strong>initiatives</strong></a> that arouse your passion and where you can play a part. </li></ul></p>
                <em> Please make sure you add your <i>Purpose</i> & <i>Profession</i> clearly in your profile.</em>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/home/Let-the-community-know-your-purpose.png" class="img-responsive" alt="">
            </div>
        </div>

        <div class="col flex_order center"> 

            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/home/ImpactLab.svg" class="img-responsive" alt="">
            </div>      
                    
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Play your part to solve pressing challenges through entrepreneurship</div>
                <p>Long term & sustainable changes happen when problems are solved through sustainable business solutions. Depending upon your skills, passion & profession you can engage in the Impact Lab and progress and advance business-social solutions through innovation & entrepreneurship.  You could be a - <b>Student | Aspiring founder | Founder/Entrepreneur | Mentor | Expert | Investor</b>. <br><a href="https://www.sociocharge.com/impact-lab" targe="_blank"><strong> Explore more on the Impact Lab.</strong></a></p>
            </div>  
             

        </div>

         <div class="col flex_order center">      
                   
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Participate in sharing economy & save the environment</div>
                <p>Whatever we do, a clean environment is imperative to our wellbeing. Everything that has been produced and not utilized extensively is wasteful. Nearly everything can be recycled, reused or repurposed to reduce avoidable environmental cost. If we look around there are many unused items lying in our offices & homes. At Sociocharge, we will help you share what you don't need with the community. You'll be helping a community member and the Earth.This will help everyone reduce their carbon footprint in a smart and effective manner! When you give you earn <b>giving points</b> too. <a href="https://www.sociocharge.com/recycle-free.php" targe="_blank"><strong>Explore more.</strong></a> </p>
            </div>  
             <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/home/participate-in-sharing-economy-to-save-environment.svg" class="img-responsive" alt="">
            </div>  

        </div>

        <div class="col flex_order center">   
             <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/home/CompaniesYouLove.svg" class="img-responsive" alt="">
            </div>             
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Discover companies that share your values & aspirations</div>
                <p>‘Every time you spend money, you're casting a vote for the kind of world you want.’<br> No matter what you do, you are always a consumer of one thing or another. Is your buying aligned to your purpose? Do you buy products from a company that is not serious on sustainability? Will you be happy to buy products from companies that are not following ethical business practices? Beyond product, price & quality there are more important aspects to look for. <br> Participate in projects & campaigns initiated by various companies and startups. Become a conscious consumer and be the beginning of change. Encourage companies to take more meaningful initiatives that are truly relevant to the community you live in.<a href="https://www.sociocharge.com/brands" targe="_blank"> <strong>Explore more.</strong></a></p>
            </div>
            
        </div>

    </div>
</section>



<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">BE THE CHANGE YOU WISH TO SEE AT SOCIOCHARGE</div>
        
    </div>
</section><br>

<section class="section join-us">
    <div class="container sec">
        <img src="img/join-us-img.png" class="img-responsive" alt="">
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
    "Sustainable agriculture", 
    "Zero food wastage", 
    "Access to quality education",
    "Access to quality healthcare",
    "Access to potable water",
    "Positive climate actions",
    "Access to clean energy"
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