<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

$title='Impact Lab: Global ecosystem to solve problems that matter';
$metatitle='Impact Lab: Global Entrepreneurship Support System - Enabling entrepreneurial actions to solve critical challenges of our time';
$metakeyword='Entrepreneurship, Social Impact, Purpsoe driven business solutions';
$metadesc='Impact lab Ecosystem - Channelizing mission driven entrepreneurial actions to accelerate positive change for global good';

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
<style type="text/css">
    .network-cloud li:before,.im-arrow-list li:before,.im-icon-col i{background-image: url(img/sprite-icon-impact-lab.png); background-size: cover; display: inline-block;}
</style>
<body>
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
                    <li>Impact Lab</li>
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
                      <li role="presentation" class="active"><a href="impact-lab.php">About</a></li>
                      <li role="presentation"><a href="il-projects.php">Projects</a></li>
                      <li role="presentation"><a href="projects.php">Startups</a></li>
                    <li role="presentation"><a href="mentors.php">Mentors</a></li>
                    <li role="presentation"><a href="experts.php">Experts</a></li>  
                    <li role="presentation"><a href="labs.php">Labs</a></li>
                    <li role="presentation"><a href="incubators.php">Incubators</a></li>
                    <li role="presentation"><a href="investors.php">Investors</a></li>
                    
                </ul>
            </div>
        </div>
    </div>    
    <div class="row light-grey-bg">
        <div class="container e-s-info m-t-40 m-b-20 p-b-20 impact-heading">
             <!--<center><img src="img_ini/ImpactLabHeader.png" class="img-responsive"></center><br>-->
           
        
            <h1 class="text-black m-t-0 m-b-5">Impact Lab</h1>
            <h3 class="text-black m-t-0 m-b-5">Global ecosystem to solve pressing challenges through entrepreneurial actions.</h3>
            <!--<em>An open platform where Students, Entrepreneurs, Mentors, Experts, Professionals, Investors & institutional <br>stakeholders  such as Campuses, Incubators & Accelerators from around the world engage to solve <br>pressing challenges through innovations & entrepreneurial actions.</em><br>--><br><h4 class="text-black m-t-0 m-b-5">Focus Areas</h4><h5 class="text-grey m-t-0 m-b-5">Agriculture | Food | Health | Education | Water | Energy | Climate</h5><br>
            <h4 class="text-black m-t-0 m-b-5">Stakeholders</h4><h5 class="text-grey m-t-0 m-b-5">Students | Entrepreneurs | Mentors | Experts | Investors | Incubators | Campuses | Research institutes</h5>
        
        </div>
    </div>
    
    <div class="row">
        <div class="container m-b-50">
            <div class="flex-col-im p-t-50">            
                <div class="col-left flex-center textLeft">
                    <div>
                        <h4 class="text-black m-t-0 m-b-5">Benefits to various stakeholders -</h4>
                        
                        <ol>
                            <li><b>University Students:</b> If you are a student who is passionate to solve critical problems through entrepreneurial mindset & actions, there are specific intiatives from the Impact Lab to uncover your hidden entrepreneurial leadership potential.<br>
                                a) <b>Dedicated Impact Lab Telegram group -</b> where students can get their entrepreneurship related queries addressed by the leaders. It is free to join.<br><a href = "https://bit.ly/3i51rtN" target="_blank">Click to join</a>.<br>
                                
                                b) <b>Impact workshop </b> - 60 min workshop for University students to help them discover their true purpose so that they can lead their life on purpose by aligning their various actions such as types of <i><b>internships, academic projects, jobs and/or entrepreneurial actions.</i></b> This is open to all students run e-cells.<br>  
                                Reach out to us at connect@sociocharge.com to schedule it in your campus.<br>

                                c) <b>Internship on purpose</b> - 4 weeks long internship to help students identify their purpose and live it through right jobs/careers/entrepreneurial actions.<br><a href = "/img_ini/Internship_on_purpose_with_Sociocharge.pdf"  target="_blank" download >Download details</a> |
                                <a href = "https://bit.ly/2FBvDyc" target="_blank">Click to apply</a><br>
                                 d) <b>Foundation360 -</b> A unique initiative for college going students to develop strong entrepreneurial mindset before they enter into the corporate world or start their own.
                                <br><a href = "/img_ini/Foundation360_From_Sociocharge.pdf"  target="_blank" download >Download details</a> | <a href = "https://bit.ly/2Roi0oO" target="_blank">Click to apply</a>  <br>
                                e) <b>Students-led startups</b> - Access ecosystem level support to build & grow your startup. Please follow the following steps to join the Impact Lab ecosystem.<br>
                                <ul class="list-unstyled">
                                    <li><em>1. Join Sociocharge as an individual</em></li>
                                    <li><em>2. Submit venture deck under 'My Impact Ideas' section</em></li>
                                    <li><em>3. Impact Lab team reviews it</em></li>
                                    <li><em>4. Selected venture ideas are enabled in the ecosystem</em></li>
                                </ul>
                                <b>Year long</b> assisted support to Students-led startups - <b>Incubation, Business Leadership, Market access & Investments</b>. Write at <a href="mailto:connect@sociocharge.com">connect@sociocharge.com</a> for more details on assisted services.
                            </li>

                            <li><b>Entrepreneurs:</b> If you are working on a mission to solve critical challenges through your own entrepreneurial venture, this ecosystem is designed to accelerate impact of your entrepreneurial actions. Impact Lab exists to nurture, promote & accelerate mission driven entrepreneurial actions. It is easy to submit business idea deck to get access into the Impact Lab network for open & assisted support.
                                <ul class="list-unstyled">
                                    <li><em>1. Join Sociocharge as an individual</em></li>
                                    <li><em>2. Submit venture deck under 'My Impact Ideas' section</em></li>
                                    <li><em>3. Impact Lab team reviews it</em></li>
                                    <li><em>4. Selected venture ideas are enabled in the ecosystem</em></li>

                                </ul>
                                Assisted services: Incubation, Business Leadership, Market access, Synergy based collaborations & Investments. Write at <a href="mailto:connect@sociocharge.com">connect@sociocharge.com</a> for more details on assisted services.
                            </li>

                            <li><b>Other Individuals:</b> If you can mentor a startup in your passionate area - you find such startups/teams here. If you can provide expertise to a startup - you find such startups/teams here. If you are an investor - you find startups/teams here who are working in areas where you wish to invest. It is easy to get engaged.
                                <ul class="list-unstyled">
                                    <li><em>Sign up as an individual at sociocharge.com and let us know role you wish to play. 
                                        <br>Write at <a href="mailto:connect@sociocharge.com">connect@sociocharge.com</a></em></li>
                                </ul>
                            </li>
                            <li><b>Organizations:</b> Institutional stakeholders such as Incubators, Accelerators, Campuses and/or Investment firms can find startups/teams that are pre-screened in terms of business model & team. It is easy to get engaged.
                                <ul class="list-unstyled">
                                    <li><em>Sign up as an organisation at sociocharge.com and let us know role you wish to play. 
                                        Write at <a href="mailto:connect@sociocharge.com">connect@sociocharge.com</a></em></li>
                                </ul>
                            </li>

                        </ol>
                    </div>
                </div>
                <div valign="middle" class="col-right image text-center">
                    <img src="/img/engage-in-impact-lab.svg">
                                 <ul class="list-unstyled">
                                    <li><h4>Impact Lab ecosystem</h4></li>
                                    <li><h4>---</h4></li>
                                </ul>
                </div>
            </div>        
        </div>
    </div>


</div>
<div class="clearfix"></div>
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