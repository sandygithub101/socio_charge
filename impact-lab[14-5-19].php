<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();


$metatitle='Leadership Impact Workshops for Mentoring, Financing & Idea Validation';
$metakeyword='Leadership Impact Workshops, Impact workshop, impact workshop for youth';
$metadesc='Impact lab helps to promote social entrepreneurship by helping young working generation align their passion and channelize their talent in right direction, this will result in them contributing to the society and bridge the gap that exists in society.';
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>
<?php /*include("header_new.php")*/?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Impact Lab</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Impact Lab</h3>
            </div>
        </div>
    </div>
</section>
<div class="col-lg-12 tabs-iconbox">
    <div class="row tab-header">
        <div class="container">
            <div class="row">
                <ul class="nav nav-tabs" role="tablist">
                    <!--<li role="presentation" class="active"><a href="#about" aria-controls="about" role="tab" data-toggle="tab">About</a></li>
                    <li role="presentation"><a href="#mentors" aria-controls="mentors" role="tab" data-toggle="tab">Mentors</a></li>
                    <li role="presentation"><a href="#experts" aria-controls="experts" role="tab" data-toggle="tab">Experts</a></li>
                    <li role="presentation"><a href="#resources" aria-controls="resources" role="tab" data-toggle="tab">Resources</a></li>
                    <li role="presentation"><a href="#labs" aria-controls="labs" role="tab" data-toggle="tab">Labs</a></li>
                    <li role="presentation"><a href="#projects" aria-controls="projects" role="tab" data-toggle="tab">Projects</a></li>
                    <li role="presentation"><a href="#investors" aria-controls="investors" role="tab" data-toggle="tab">Investors</a></li>
                    <li role="presentation"><a href="#incubators" aria-controls="incubators" role="tab" data-toggle="tab">Incubators</a></li>-->
                      <li role="presentation" class="active"><a href="impact-lab.php">About</a></li>
                    <li role="presentation"><a href="mentors.php">Mentors</a></li>
                    <li role="presentation"><a href="experts.php">Experts</a></li>
                    <li role="presentation"><a href="resources.php">Resources</a></li>
                    <li role="presentation"><a href="labs.php">Labs</a></li>
                    <li role="presentation"><a href="projects.php">Projects</a></li>
                    <li role="presentation"><a href="investors.php">Investors</a></li>
                    <li role="presentation"><a href="incubators.php">Incubators</a></li>
                </ul>
            </div>
        </div>
    </div>    
    <div class="tab-container">
        <div role="tabpanel" class="tab-pane p-t-30 active" id="about">
            <div class="container e-s-info m-t-20 m-b-20 p-b-20">
                <h4 class="text-center sub-heading em line-top"><strong>"No Idea of impact in the world should suffer due to lack of guidance, support and funding"</strong></h4>
                <h5 class="text-center sub-heading em">"It is cloud (pre) incubation program for impact ideas coming out through students studying in colleges or through independent individuals.  We nurture these ideas with the help of network of well qualified mentors, experts & professionals. Once ideas are matured, we help them connect with right Incubators,Accelerators, and/or Impact investors for further growth."</h5>
            </div>
            <!--<div class="container">
                <div class="col-md-12 m-b-20 m-no-space">
                <p class="m-text-center">Intervention before joining workforce</p>
                <div class="col-md-12 brand-block m-space1 m-no-space">
                    <figure class="text-center h4 m-b-0 m-t-0 bold-font text-green p-lab">Why</figure>
                    <p class="p-b-10 p-t-10 m-b-0 info info-p-lab">Many people struggle to Identify their purpose in life and are unable to channelize their talent in right direction. Purpose driven people always make significant contribution to the society. 2/3rd of people end up doing work that they don't enjoy to do. We intend to help people, specifically those who are about to enter in to workforce, Identify, align and execute their purpose. Social Entrepreneurship is an integral part of this.</p>
                </div>
                <div class="col-md-12 brand-block m-space1 m-no-space">
                    <figure class="text-center h4 m-b-0 m-t-0 bold-font text-green p-lab">How</figure>
                    <p class="p-b-10 p-t-10 m-b-0 info info-p-lab">Reach out to each college/university and engage with students to help them align their passion, caliber and resource engine. Encourage students to come forward and build organizations under purpose economy. Social enterprises and/or conscious capitalism have tremendous potential to bridge the gaps.</p>
                </div>
                <div class="col-md-12 brand-block m-space1 m-no-space">
                    <figure class="text-center h4 m-b-0 m-t-0 bold-font text-green p-lab">What</figure>
                    <p class="p-b-10 p-t-10 m-b-0 info info-p-lab">Social Entrepreneurship Lab comprises of strong network of aspiring Social Entrepreneurs, Mentors, Experts, Impact Investors, Colleges, Universities and leverage this network to support Social Entrepreneurs across the word so that they can build thriving purpose driven Social Enterprises.</p>
                </div>
            </div>
            </div>-->
            <div class="row">
                <div class="col-md-12 p-b-30 p-t-50 light-grey-bg">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-3">
                                <ul class="list-unstyled sel-info right-t">
                                    <li>Talent is everywhere</li>
                                    <li>People want to learn</li>
                                    <li>People want to make change</li>
                                    <li>People are willing to come forward</li>
                                </ul>
                            </div>
                            <div class="col-md-6 text-center">
                                <img src="img/sdg.svg" class="img-resposive">
                                <h4 class="medium-font text-green m-t-20">Sustainable Development Goals(SDGs)</h4>
                            </div>
                            <div class="col-md-3">
                                <ul class="list-unstyled sel-info left-t">
                                    <li>Learning & orientation</li>
                                    <li>Access to well qualified mentors</li>
                                    <li>Access to subject experts</li>
                                    <li>Network of incubators</li>
                                    <li>Network of impact investors</li>
                                    <li>Learning from existing social entrepreneurs</li>
                                    <li>Learn more about initiatives from Governments</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="text-center p-b-15 m-t-30 heading-style m-b-50"><strong>Program Structure</strong></h3>
                        <div class="help-build causes-list">
                            <div class="pdce-col causes text-center m-5 m-b-40">
                                <div class="icon-div"><span>1</span></div>
                                <div class="causes-name m-b-15">Impact workshops</div>
                                <p>
                                    Impact workshops in campus<br>
                                    Enable Social Entrepreneurship cell in campus<br>
                                    Life time membership under SEL<br>
                                    Certificate of participation<br>
                                    Career guidance
                                </p>
                            </div>
                            <div class="pdce-col causes text-center m-5 m-b-40">
                                <div class="icon-div"><span>2</span></div>
                                <div class="causes-name m-b-15">Mentoring</div>
                                <p>Two projects per campus</p>
                                <p>Support Identify Opportunity</p>
                                <ul class="list-unstyled">
                                    <li>Help shaping business model</li>
                                    <li>Help building team</li>
                                    <li>Network support - Experts | Mentors | Investors</li>
                                </ul>
                            </div>
                            <div class="pdce-col causes text-center m-5 m-b-40">
                                <div class="icon-div"><span>3</span></div>
                                <div class="causes-name m-b-15">Idea-Market fit</div>
                                <p>
                                    Help idea validation<br>
                                    Help defining success matrices<br>
                                    Re-adjustment on Business model<br>
                                    Help conducting pilot
                                </p>
                            </div>
                            <div class="pdce-col causes text-center m-5 m-b-40">
                                <div class="icon-div"><span>4</span></div>
                                <div class="causes-name m-b-15">Financing</div>
                                <p>Help arranging the seed Capital/Series A form external Sources<br>or<br>Financing from Sociocharge</p>
                            </div>
                            <div class="pdce-col causes text-center m-5 m-b-40">
                                <div class="icon-div"><span>5</span></div>
                                <div class="causes-name m-b-15">Scaling the enterprise</div>
                                <p>Help navigating the challenges of scaling</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div role="tabpanel" class="tab-pane" id="mentors">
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
        <div role="tabpanel" class="tab-pane" id="experts">
        <?php $expert = array('Personal');?>
        	<?php $objUiUsers->impactLab('Expert',$expert);?>
        </div>
        <div role="tabpanel" class="tab-pane" id="resources">
            <!--<div class="container p-b-30"><img src="img/ComingSoon.svg" class="img-responsive center-block"></div>-->
            <section class="w-c-s">
                <div class="container">
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-founder"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Founder’s Day Series</h4>
                            <p>Brainstorming & discussion on Ideas of impact Sometimes you have idea that you want to bounce off with someone who can appreciate through process and guide for further brainstorming. Yes, this is what we love to do with people who are driven to make change for good. Keep looking our social media pages, we time to time conduct these sessions on weekends.</p>
                        </div>
                    </div>
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-talk"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Impact Talk Series</h4>
                            <p>This is intended to encourage youth, studying in educational institutes, to come forward and build thriving impact enterprises. In college days young minds wander a-lot to identify right career choices basis individual fit & also seek guidance on entrepreneurial ideas that they might have. We conduct 1-2 hours of impact talk on various colleges & universities to help students identify, align & execute their purposes in their lives.</p>
                        </div>
                    </div>
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-startup"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Startup registration and legal services </h4>
                            <p>Once you are fundamentally clear on direction, you come at a point where you need to decide on formalization of company structure. Should it be Proprietorship, LLP, Private Limited or an NGO?  What are the legalities and processes etc. We are willing to help you sort out these issues with the help of well qualified experts & professionals.</p>
                        </div>
                    </div>        
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-consultancy"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Consultancy to align the purpose, vision, mission and strategy</h4>
                            <p>This is something very fundamental when you initiate working on a new idea. Why are you doing it? What are the strong reasons for you to pursue in area that you have decided? What should be your vision, mission and strategy to achieve what you want to achieve. This is something that you should be absolutely clear about before putting much time, energy & money. Yes, there will be few tweaking as you go, but you should be aligned for why you started.</p>
                        </div>
                    </div>
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>        
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-mentorship"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Mentorship through network of well-connected Mentors</h4>
                            <p>Whatever idea you have and irrespective of your experience and qualification, you always need someone who is not only capable but also willing to support us in your journey. Besides membership you also get an opportunity to leverage our Mentor’s network.</p>
                        </div>
                    </div>

                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-expert"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Expert connect as per the domain</h4>
                            <p>Ideas can be in any domain. You also need to have expert advice that may be more technical or very domain specific. Here, we help connect with right expert for your help</p>
                        </div>
                    </div>
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>        
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-support"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Consultancy & support on tech infrastructure </h4>
                            <p>Typically, all the startups need to have digital presence. We bring experts to help you to get expert suggestions and services for your need.</p>
                        </div>
                    </div>
                    <div class="clearfix col-md-12 m-b-20 m-t-10"><div class="row"><hr></div></div>        
                    <div class="col-md-2">
                        <div class="row text-center"><i class="icon im-icon im-help"></i></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <h4 class="bold-font m-t-0 l-h-22">Help raise funding <br>(Seed round)</h4>
                            <p>When you need to identify and reach out to potential investors or incubators, you should be thorough with you deck and financial projections.<br><br> It takes time to bring all these in proper shape. Our team of experts can help you align these and connect. We also help connect with potential investors & incubators.</p>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>    
            </section>
        </div>
        <div role="tabpanel" class="tab-pane" id="labs">
           <!-- <div class="container p-b-30"><img src="img/ComingSoon.svg" class="img-responsive center-block"></div>-->
           <?php $invest = array('Brand','Cause');?>
            <?php $objUiUsers->impactLab('Educational Institute',$invest);?>
        </div>
        <div role="tabpanel" class="tab-pane" id="projects">
             <div class="container p-b-30"><img src="img/ComingSoon.svg" class="img-responsive center-block"></div>
        </div>
        <div role="tabpanel" class="tab-pane" id="investors">
            <!--<div class="container p-b-30"><img src="img/ComingSoon.svg" class="img-responsive center-block"></div>-->
            <?php $invest = array('Brand','Cause','Personal');?>
            <?php $objUiUsers->impactLab('Investor',$invest);?>
        </div>
        <div role="tabpanel" class="tab-pane" id="incubators">
        <?php $invest = array('Brand','Cause');?>
            <?php $objUiUsers->impactLab('Incubator',$invest);?>
            <!--<div class="container p-b-30"><img src="img/ComingSoon.svg" class="img-responsive center-block"></div>-->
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