<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

$metatitle='Indstry leaders & experts engaged as mentors at Impact Lab';
$metakeyword='Entrepreneurship, Student entrepreneurs';
$metadesc='Impact lab Ecosystem - Supporting student entrepreneurs.';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<style>
    body{font-family: 'Open Sans', sans-serif;}
    .section{padding: 80px 0 0;}
    .section.light_green{background-color: #eafae5; padding-bottom: 100px; margin-top: 100px;}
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
                    <li><a href="<?=$strSiteUrl.'impact-lab.php'?>">Impact Lab</a></li>
                    <li>Mentors</li>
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
                    <li role="presentation"><a href="impact-lab.php">About</a></li>
                     <li role="presentation"><a href="startups.php">Startups</a></li>
                    <li role="presentation" class="active"><a href="mentors.php">Mentors</a></li>
                    <li role="presentation"><a href="experts.php">Experts</a></li>
                    <li role="presentation"><a href="labs.php">Labs</a></li>
                   <li role="presentation"><a href="incubators.php">Incubators</a></li>
                    <li role="presentation"><a href="investors.php">Investors</a></li>
                    
                </ul>
            </div>
        </div>
    </div>  
    <section class="section first">
    <div class="container">
        <div class="flex_order sec_1 end">
            <div class="col-md-7 flex_2">
                <div class="main_heading">Mentors</div>
                <div class="sub_heading">Passionate mentors to help screened startup teams in the ecosystem.</div>
                <p>All the mentors are verified through a strict process before enabling in the ecosystem </p>
            </div>
            <div class="col-md-5 flex_1">
                <img src="img/impact_lab_img_1.svg" class="img-responsive" alt="">
            </div>
        </div>
    </div>
</section>   
    <div class="tab-container">
        <div role="tabpanel" class="tab-pane active">
           <?php $mentor = array('Personal');?>
                
                    
                        <?php $objUiUsers->impactLab('Mentor',$mentor);?>
                        
                       <!-- <div class="row lighterGreyBg p-t-20"><div class="container p-b-50 p-t-50"><ul class="list-inline impact-list-brand"> <li>
                            <div class="img m-b-10"><img src="img/hemant.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Hemant Shrivastava</div>
                            <p class="text-center m-b-5">B.Tech (IIT), MBA (Purdue)</p>
                            <p class="text-center m-b-0">Founder &amp; CEO</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/arun.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Arun Pathak</div>
                            <p class="text-center m-b-5">B.Tech (REC), IBM, USA</p>
                            <p class="text-center m-b-0">Advisor</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/Vivek.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Vivek Tripathi</div>
                            <p class="text-center m-b-5">B.Tech, MBA</p>
                            <p class="text-center m-b-0">Academician, Researcher & Mentor <br>Core team @SEL</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/Arjun.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Arjun Sarin</div>
                            <p class="text-center m-b-5">B.Tech, MBA</p>
                            <p class="text-center m-b-0">Product Management, TOI <br>Core team @SEL</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/Umesh.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Umesh Kumar</div>
                            <p class="text-center m-b-5">B.Tech (IIT), GMAT 720</p>
                            <p class="text-center m-b-0">Founder, Urvar Technologies Pvt. Ltd<br>Mentor @SEL</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/Trilok-Kumar-Jain.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Prof. Trilok Kumar Jain</div>
                            <p class="text-center m-b-5">Director, Ecosystem for Innovations & Entrepreneurship at SGVU<br>Mentor @SEL</p>
                        </li>
                        <li>
                            <div class="img m-b-10"><img src="img/Shobha.jpg" alt="" class="img-fluid"></div>
                            <div class="name m-b-5 text-center">Shobha M</div>
                            <p class="text-center m-b-5">Founder, BestElaaj.com</p>
                            <p class="text-center m-b-5">M.Sc. (Biotech), <br>Mentor @ SEL</p>
                        </li></ul></div></div>-->
        </div>
    </div>
</div>
<div class="clearfix"></div>
<section class="query-form">
    <div class="container text-white">
        <h2 class="text-center m-b-20">For any query, please get in touch</h2>
        <!--<h5 class="s-heading text-center p-b-20">Causes that need our attention, explore to know more</h5>-->
        <p class="text-center"><button type="button" class="ct-btn" data-toggle="modal" data-target="#contactUs">Contact Us</button></p>
    </div>
</section>
<!--<section class="testimonial-bg">
    <div class="container">
        <div id="testi-control" class="carousel slide" data-ride="carousel">
             Indicators 
            <ol class="carousel-indicators">
                <li data-target="#testi-control" data-slide-to="0" class="active"></li>
                <li data-target="#testi-control" data-slide-to="1"></li>
                <li data-target="#testi-control" data-slide-to="2"></li>
            </ol>

             Wrapper for slides 
            <div class="carousel-inner" role="listbox">
                <div class="item active">
                    <div class="col-lg-8 col-lg-offset-2 text-center testimonial text-white">
                        <i class="icon i-quote m-b-20"></i>
                        <div class="name text-uppercase"><strong>sam jones</strong></div>
                        <div class="post-name m-b-20"><small>Director</small></div>
                        <p class="quote">Corem ipsum dolor sit amet consecter adipsicing elit sed usm tempor incididunt  aret dolore magna aliqua dolor quis nostru alexercitation ulamco laborisa tempor sed bceaoan lorem ipsum dolor comoda sit amet ipsum dolor consecteuter lorem dolor sit amet consectetur adipisicing elit sed eiusmod tempor incididunt labore.</p>
                    </div>
                </div>
                <div class="item">
                    <div class="col-lg-8 col-lg-offset-2 text-center testimonial text-white">
                        <i class="icon i-quote m-b-20"></i>
                        <div class="name text-uppercase"><strong>sam jones</strong></div>
                        <div class="post-name m-b-20"><small>Director</small></div>
                        <p class="quote">Corem ipsum dolor sit amet consecter adipsicing elit sed usm tempor incididunt  aret dolore magna aliqua dolor quis nostru alexercitation ulamco laborisa tempor sed bceaoan lorem ipsum dolor comoda sit amet ipsum dolor consecteuter lorem dolor sit amet consectetur adipisicing elit sed eiusmod tempor incididunt labore.</p>
                    </div>
                </div>
                <div class="item">
                    <div class="col-lg-8 col-lg-offset-2 text-center testimonial text-white">
                        <i class="icon i-quote m-b-20"></i>
                        <div class="name text-uppercase"><strong>sam jones</strong></div>
                        <div class="post-name m-b-20"><small>Director</small></div>
                        <p class="quote">Corem ipsum dolor sit amet consecter adipsicing elit sed usm tempor incididunt  aret dolore magna aliqua dolor quis nostru alexercitation ulamco laborisa tempor sed bceaoan lorem ipsum dolor comoda sit amet ipsum dolor consecteuter lorem dolor sit amet consectetur adipisicing elit sed eiusmod tempor incididunt labore.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>-->
<?php include("footer.php")?>
<script>
$(document).ready(function() {
    $(".tabs-menu a").click(function(event) {
        event.preventDefault();
        $(this).parent().addClass("active");
        $(this).parent().siblings().removeClass("active");
        var tab = $(this).attr("href");
        $(".tab-content").not(tab).css("display", "none");
        $(tab).fadeIn();
        //$(".tree").hide();
    });
});
</script>
</body>
</html>