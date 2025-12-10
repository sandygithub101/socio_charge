<?php
include("conf.php");
header("Location: http://www.sociocharge.com/employers.php"); 
die();

$page='es';
$title='Network linked solutions for businesses';
$metatitle='Network linked solutions for businesses';
$metakeyword='Brand Purpose marketing, Crowdsourcing, customer engagement solutions, customer data insight, corporate social responsibility initiatives';
$metadesc='Activate brand purpose with unique network linked solutions from Sociocharge';
$postimage=$strSiteUrl. 'img/brand_solutions_header_img.png';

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
    
        .card-strategy{display: flex; flex-wrap: wrap; padding:20px 0;}
        .card-strategy li{background-color: white; padding:20px 20px 40px; border:6px solid #fff9d6; width:calc(33% - 30px);margin-right:30px;margin-bottom:30px;}
        .card-strategy li h3{font-size:28px;font-weight:500;line-height:38px;}
        .card-strategy li a{font-size:14px;color: green;}
        @media only screen and (max-width: 600px) {
            .card-strategy li{width:100%;margin-right:0;}
        }
      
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
    .sec_1 .main_heading{font-size: 56px;font-weight: 700;}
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
    <!-- added by hemant, as there was error can not find $ | Color code of box changed by hemant from #eafae5; to #fff9d6;-->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>

<?php /*include("header_new.php")*/?>

<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Network linked solutions for brands</li>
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
                <div class="main_heading">Network linked solutions for brands</div>
                <div class="sub_heading">Enabling brands to activate their brand purpose and thrive in the purpose economy.</div>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/brand_solutions_header_img.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>  



<section class="section light_green">
    <div class="container sec_2 text-center">
        <div class="h1 fs-scroll fs-slideup fs-slow">Use Sociocharge network to do the following.<div class="h2 fs-scroll fs-slideup fs-slow">Crowdsource business solutions & Connect customers on purpose.</div></div>
    </div>
</section>


<!--
<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Why brands can not ignore PURPOSE</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">

                        <div class="container">
                                <ul class="card-strategy list-inline">
                                    <li class="text-center">
                                        <h3>23%</h3>
                                        <p>more revenue comes from customers who love your brand.</p>   
                                    </li>
                                    <li class="text-center">
                                        <h3>81%</h3>
                                        <p>of millennials are willing to spend more on product/service if it comes from sustainable brands.</p>   
                                    </li>
                                    <li class="text-center">
                                        <h3>9 out of 10</h3>
                                        <p>people would switch brands to one associated with causes.</p>   
                                    </li>

                                   <li class="text-center">
                                        <h3>Customers want</h3>
                                        <p>brands to actively invested in the betterment of the society and solutions of social problems.</p>   
                                    </li>
                                    <li class="text-center">
                                        <h3>Customers want</h3>
                                        <p>an opportunity to give back whether its with gift of their time or their money.</p>   
                                    </li>

                                    <li class="text-center">
                                        <h3>Truth is</h3>
                                        <p>sustainability, social impact & corporate governance are becoming more relevant today.</p>   
                                    </li>
                                </ul>
                            </div>

                   
                    <p>
                    	<div class="heading text-center fs-scroll fs-slideup fs-slow">To thrive in the Purpose Economy</div>
                        Brands must lead on purpose.<br>
                        Accelerate purpose driven innovations.<br>
                        Respect customers' values & aspirations.<br>
                        Become brand customers want to see.<br>
                        Involve customers in brand's purpose driven initiatives.<br>
                        Remain relevant to the community.  
                    </p>
                    
                </div>
    </div>
</section>


-->

<section class="section">
    <div class="container sec">

        <div class="heading text-center fs-scroll fs-slideup fs-slow">Crowdsource solutions</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow" >Are you looking for new ideas in revenue generation, product management,
technology, marketing or branding? Are you considering entering into a new market & want to understand competitions, market trends & opportunities? Are you seeking inputs to boost your sustainability related efforts? Would an independent fact-based insights, recommendations and execution plan help improve your strategy? Crowdsource innovative ideas & solutions to your business problems from the creative problem solvers at Sociocharge.</div>
        

        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Sociocharge challenges</div>
                <p>Sociocharge <a href="https://www.sociocharge.com/challenges.php" ><strong>challenges </strong></a> bring opportunities to businesses to leverage crowd-intelligence in solving ambiguous or complex business problems through a competition based problem solving framework. Organizations also find ready to hire fresh talent already familiar with their processes.<br>
                Problems could be in any of the following domains: <br>

                Digital product management | Branding | Marketing | Strategy | Sales | Design | Technology tool | Sustainability | New market entry | Operations

                </p>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/challenges_img.png" class="img-responsive" alt="">
            </div>
        </div>


         <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_cocreation_img.png" class="img-responsive" alt="">
            </div>          
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Sociocharge projects: Co-create solutions to your business problems</div>
                <p>Sociocharge projects bring opportunities to businesses to leverage pre-screened management resources to solve business problems in a defined time period.  Management resources are either students in leading campuses with previous work experience or professionals in management consulting domain.  They are screened on the basis of their profile, experience and personal interviews. <br>
                Projects could be in any of the following domains: <br>

                Digital product management | Branding | Marketing | Strategy | Competitive  analysis | Market research | Financial models/analysis | Social media strategy | Social media audit
               </p>
            </div>  

        </div>

        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Training & workshops</div>
                <p>Elevate your brand and build lasting relationships with Startups, Entrepreneurs and Community Leaders. Brand your product and services to key stakeholders. Help people meet their challenges through your products and/or services.</p>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_workshop_img.png" class="img-responsive" alt="">
            </div>
        </div>

        <div class="col flex_order center">      
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_incubation_img.png" class="img-responsive" alt="">
            </div>          
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Business Incubation</div>
                <p>Extend support to entrepreneurs to develop their businesses in the initial stages of starting up. Partner with potential startups that are building products/services which are strategically relevant to your brand.</p>
            </div>  

        </div>


    </div>
</section>



<section class="section">
    <div class="container sec">

        <div class="heading text-center fs-scroll fs-slideup fs-slow">Customer connect</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">Activate your brand purpose by enabling customer participation on shared initiatives through <b>network </b>linked solutions. Promoting the  societal impact of your brand has never been this easy. Leverage network likned solutions at Sociocharge to make it visible, tangible & sustainable. We want you to have customers who not only love your brand but share recommendations for it!
 </div>
        

        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Connect customers on shared values</div>
                <p>At Sociocharge, you have the opportunity to invite customers to connect to the values that your brand stands for. Mulitple touchpoints can be leveraged to connect customers on brand purpose. You receive great details and insights on what your customers value most. </p>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/pdce_img.png" class="img-responsive" alt="">
            </div>
        </div>



        <div class="col flex_order center">     
              <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_advocates_img.png" class="img-responsive" alt="">
            </div>           
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                
                <div class="col_heading">Build brand advocates</div>
                <p>Amplify brand advocacy through word of mouth. At Sociocharge your brand will be the story of a larger good than merely a one time transaction. This will help set up a chain reaction of brand advocacy and furthermore, convey unique value to other businesses associating with your brand. </p>
          </div>

            
        </div>

         <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Be different</div>
                <p>Solutions help your brand amass collaborators rather than customers. For this transformation solutions help you position your brand as a conscious brand which cares about the communities in which it operates. This will lead to a deeper connection with the customer and brand loyalty.</p>
            </div>
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brandsolutions_different_img.png" class="img-responsive" alt="">
            </div>
        </div>

         <div class="col flex_order center"> 
         <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_relevant_img.png" class="img-responsive" alt="">
            </div>               
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                
                <div class="col_heading">Be relevant</div>
                <p>Brands living an authentic purpose and making a positive difference in the community always stand out and create value. Take bold initiatives that matter to the community where your brand operates. Sincerity, responsibility, ethics and reliability are the touchpoints which will attract your customer and make you stand out from competitors. </p>
            </div>
            
        </div>


    </div>
</section>





<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">How it works</div>
        <div class="sub_heading text-center line fs-scroll fs-slideup fs-slow">DIY framework to activate brand purpose through network linked solutions</div>
        <div class="col flex_order center">                
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
                <div class="col_heading">Simple & easy steps</div>
                <p>Brands take community relevant initiatives that are aligned to brand purpose and activate campaigns where customers actively participate & join hands to make a difference. </p><ol>
                   
                    <li>Create brand impact profile in the platform. (Use official email ID only)</li>

                    <li>Work out your plan that works for you with Sociocharge team.</li>

                   <li>Sociocharge team helps you manage & execute your crowdsourcing needs.</li>

                    <li>Take initiatives aligned to your brand purpose.</li>
                  
                    <li>Activate <b>customer connect</b> campaigns under the initiatives taken.</li>
                      
                    <li>Let the platform help you make impact transparently visible to all the stakeholders.</li></ol>
                    
            </div>

            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/brand_solutions_howit_works_img.png" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>


<section class="section">
    <div class="container sec">
        <div class="heading text-center line fs-scroll fs-slideup fs-slow">Premium benefits</div>
        <div class="col flex_order center">                
            <div class="col-md-5 flex_1 fs-scroll fs-slideup fs-slow">
                <img src="img/build-a-meaningful-industrial-academia-connect.svg" class="img-responsive" alt="">
            </div>
            <div class="col-md-7 flex_2 fs-scroll fs-slideup fs-slow">
            	<p> Brands can leverage the following premium modules to optimise their offerings & increase sales.</p><br>
                <uL><li><b>Instant ad/coupon serving technology:</b>
                Serve relevant deals instantly to the participating customers & improve conversion rate.</li>
                
               <li><b>Flexible feeback mechanism:</b>
                Get instant feedback from customers to track NPS. Customize feedback questions as per location and track in run time.</li>
               
           
                <li><b>Data insights and personalization:</b>
                Derive data insights and re-engage with customers to increase sales.</li>
            
                <!--<li><b>CSR and Sustainability management solution (advanced):</b>
                Manage your CSR & Sustainability efforts in a simple, transparent & measurable manner by actively engaging employees & customers.</li>--></ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container sec">
        <div class="heading text-center fs-scroll fs-slideup fs-slow">Lead on purpose & let the community find your brand meaningful</div> 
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