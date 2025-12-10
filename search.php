<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$keyw = $_REQUEST['keyword'];

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body class="lighterGreyBg">
<?php include("header_ini.php")?>
<div class="search_result">
    <div class="container">
        <div class="row">
            <!-- Nav tabs -->
              <ul class="nav nav-tabs search_tab" role="tablist">
                <li role="presentation" class="active"><a href="#all" aria-controls="all" role="tab" data-toggle="tab">All</a></li>
                <li role="presentation"><a href="#people" aria-controls="people" role="tab" data-toggle="tab">People</a></li>
                <li role="presentation"><a href="#brands" aria-controls="brands" role="tab" data-toggle="tab">Brands</a></li>
                <li role="presentation"><a href="#ngos" aria-controls="ngos" role="tab" data-toggle="tab">NGOs</a></li>
                <li role="presentation"><a href="#post" aria-controls="post" role="tab" data-toggle="tab">Post</a></li>
              </ul>              
        </div>
    </div>
</div>
<!-- Tab panes -->
<div class="container">
    <div class="row">
        <div class="tab-content search_col" style="display:block">            
            <div role="tabpanel" class="tab-pane active" id="all">
             <?php $mentor = array('Personal','Brand','Cause','Post');?>
                    <?php $objUiUsers->searchUsers($keyw,$mentor);?>
                <!--<ul class="list-unstyled search_list m-t-10 m-b-0">
                    
                    
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/fbuser/uSZQbTHp.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Hemant Shrivastava</a></h5>
                            <p><a href="#">Help people and organizations idetify, communicate and live their purposes.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/fbuser/iWqoCpf1.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">vivek tripathi</a></h5>
                            <p><a href="#">supporting</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1529145643linkedin-profile.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Sociocharge</a></h5>
                            <p><a href="#">Sociocharge is a Social Impact Network, a digital ecosystem comprises of brands, people and causes; harnessing power of sharing & collaboration for greater impact. We strongly believe that pressing societal and environmental challenges our society is facing can only be solved through collective efforts from all of us.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1534770265Turtle_Logo2.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">TURTLE</a></h5>
                            <p><a href="#">Turtle`s journey began in Kolkata, in 1993 as an aspiring yet steadfast enterprise that went on to become one of India`s fastest growing companies in the industry. From a company primarily into men`s readymade shirts, to a leading brand in menswear fashion, Turtle has indeed, come a long way.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1534135671NLF.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">New Line Foundation</a></h5>
                            <p><a href="#">We work for Leprosy people old age homes and now focusing on poor School Children education</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1533043347ARYA%20BHARAT%20NGO%20LOGO.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Arya Bharat Manav Seva Samiti</a></h5>
                            <p><a href="#">A charitable not-for-profit all India entity, established in June 2007. We work to provide global support and assistance of any kind where there is humanitarian, ecological, environmental, education and sports welfare need. We are a community of outward-focused volunteers, guided by the principle of doing what needs to be done to achieve the greatest good for the greatest number.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/upload/feed/1549960209NGOs.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                         <h5><a href="#">Arya Bharat Manav Seva Samiti</a></h5>
                            <p><a href="#">NGOs which are genuinely committed on purpose of making this worl better should not only get more visibility but also get sufficient funds so that they can operate effectively. People working with such NGOs should not be paid any less than they would have been earning if working corporates. There is general perception that people working in development sector should accept lower wages.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/upload/feed/1549347087Light.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                          <h5><a href="#">Arya Bharat Manav Seva Samiti</a></h5>
                            <p><a href="#">If your business idea is for making an impact, driven with purpose and touches any of the goal in #sdgs we would want to be with you and help till the outcomes are visible.</a></p>
                        </div>
                    </li>
                </ul>-->
            </div>
            <div role="tabpanel" class="tab-pane" id="people">
            <?php $mentor = array('Personal');?>
                    <?php $objUiUsers->searchUsers($keyw,$mentor);?>
            
               <!-- <ul class="list-unstyled search_list m-t-10 m-b-0">
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/fbuser/uSZQbTHp.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Hemant Shrivastava</a></h5>
                            <p><a href="#">Help people and organizations idetify, communicate and live their purposes.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/fbuser/iWqoCpf1.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">vivek tripathi</a></h5>
                            <p><a href="#">supporting</a></p>
                        </div>
                    </li>                    
                </ul>-->
            </div>
            <div role="tabpanel" class="tab-pane" id="brands">
             <?php $mentor = array('Brand');?>
                    <?php $objUiUsers->searchUsers($keyw,$mentor);?>
                <!--<ul class="list-unstyled search_list m-t-10 m-b-0">
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1529145643linkedin-profile.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Sociocharge</a></h5>
                            <p><a href="#">Sociocharge is a Social Impact Network, a digital ecosystem comprises of brands, people and causes; harnessing power of sharing & collaboration for greater impact. We strongly believe that pressing societal and environmental challenges our society is facing can only be solved through collective efforts from all of us.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1534770265Turtle_Logo2.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">TURTLE</a></h5>
                            <p><a href="#">Turtle`s journey began in Kolkata, in 1993 as an aspiring yet steadfast enterprise that went on to become one of India`s fastest growing companies in the industry. From a company primarily into men`s readymade shirts, to a leading brand in menswear fashion, Turtle has indeed, come a long way.</a></p>
                        </div>
                    </li>                    
                </ul>-->
            </div>
            <div role="tabpanel" class="tab-pane" id="ngos">
             <?php $mentor = array('Cause');?>
                    <?php $objUiUsers->searchUsers($keyw,$mentor);?>
               <!-- <ul class="list-unstyled search_list m-t-10 m-b-0">
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1534135671NLF.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">New Line Foundation</a></h5>
                            <p><a href="#">We work for Leprosy people old age homes and now focusing on poor School Children education</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/members/upload/1533043347ARYA%20BHARAT%20NGO%20LOGO.jpg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            <h5><a href="#">Arya Bharat Manav Seva Samiti</a></h5>
                            <p><a href="#">A charitable not-for-profit all India entity, established in June 2007. We work to provide global support and assistance of any kind where there is humanitarian, ecological, environmental, education and sports welfare need. We are a community of outward-focused volunteers, guided by the principle of doing what needs to be done to achieve the greatest good for the greatest number.</a></p>
                        </div>
                    </li>                    
                </ul>-->
            </div>
            <div role="tabpanel" class="tab-pane" id="post">
            <?php $mentor = array('Post');?>
                    <?php $objUiUsers->searchUsers($keyw,$mentor);?>
                <!--<ul class="list-unstyled search_list m-t-10 m-b-0">
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/upload/feed/1549960209NGOs.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            
                            <p><a href="#">NGOs which are genuinely committed on purpose of making this worl better should not only get more visibility but also get sufficient funds so that they can operate effectively. People working with such NGOs should not be paid any less than they would have been earning if working corporates. There is general perception that people working in development sector should accept lower wages.</a></p>
                        </div>
                    </li>
                    <li class="people_pro">
                        <a href="#" class="edit_btn"><span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span></a>
                        <div class="img"><img src="https://www.sociocharge.com/upload/feed/1549347087Light.jpeg" class="img-responsive img-circle"></div>
                        <div class="contant">
                            
                            <p><a href="#">If your business idea is for making an impact, driven with purpose and touches any of the goal in #sdgs we would want to be with you and help till the outcomes are visible.</a></p>
                        </div>
                    </li>
                </ul>-->
            </div>
            <!--<p class="bg-danger m-b-10 m-t-10 p-15">No results matched your search term</p>-->
        </div>
    </div>
</div>
    <!--<div class="container">
        <div class="search_col">
            <p>Showing 9 results</p>
            <ul class="list-unstyled search_list m-t-20 m-b-0">
                <li>
                    <h5><a href="https://www.sociocharge.com/recycle-free.php">Recycle Free</a></h5>
                    <small class="m-b-5">https://www.sociocharge.com/recycle-free.php</small>
                    <p><a href="https://www.sociocharge.com/recycle-free.php">There are many unused items which are still good to use but we do not use them any longer. Why not give it to someone who really needs and build transformational relationships. In a process we also help environment by avoiding unnecessary landfills.</a></p>
                </li>
                <li>
                    <h5><a href="https://www.sociocharge.com/sdgs.php">SDGs</a></h5>
                    <small class="m-b-5">https://www.sociocharge.com/sdgs.php</small>
                    <p><a href="https://www.sociocharge.com/sdgs.php">IN THE YEAR 2015, LEADERS FROM 193 COUNTRIES OF THE WORLD CAME TOGETHER TO FACE THE FUTURE.<br>
                        And what they saw was daunting. Famines. Drought. Wars. Plagues. Poverty. Not just in some faraway place, but in their own cities and towns and villages.<br>
                        They knew things didn’t have to be this way. They knew we had enough food to feed the world, but that it wasn’t getting shared. They knew there were medicines for HIV and other diseases, but they cost a lot. They knew that earthquakes and floods were inevitable, but that the high death tolls were not.</a></p>
                </li>
                <li>
                    <h5><a href="https://www.sociocharge.com/impact-lab.php">Impact Lab</a></h5>
                    <small class="m-b-5">https://www.sociocharge.com/impact-lab.php</small>
                    <p><a href="https://www.sociocharge.com/impact-lab.php">Many people struggle to Identify their purpose in life and are unable to channelize their talent in right direction. Purpose driven people always make significant contribution to the society. 2/3rd of people end up doing work that they don't enjoy to do. We intend to help people, specifically those who are about to enter in to workforce, Identify, align and execute their purpose. Social Entrepreneurship is an integral part of this.</a></p>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/brand/turtle-3"><img alt="" class="img-responsive" src="https://www.sociocharge.com/members/upload/1534770265Turtle_Logo2.jpeg"></a></div>
                    <div class="srch_cnt">
                        <h5><a href="https://www.sociocharge.com/brand/turtle-3">TURTLE</a></h5>
                        <small class="m-b-5">https://www.sociocharge.com/brand/turtle-3</small>
                        <p><a href="https://www.sociocharge.com/brand/turtle-3">Turtle`s journey began in Kolkata, in 1993 as an aspiring yet steadfast enterprise that went on to become one of India`s fastest growing companies in the industry. From a company primarily into men`s readymade shirts, to a leading brand in menswear fashion, Turtle has indeed, come a long way. After all, what started with a production capacity of just 20 shirts a day, today has an exhaustive in-house retail unit that caters to more than 100 exclusive stores and 1200 multi-brand outlets across the country.</a></p>
                    </div>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/cause/pragyata-foundation-0-7"><img alt="" class="img-responsive" src="https://www.sociocharge.com/members/upload/1536689832Pragyata%20Logo.jpg"></a></div>
                    <div class="srch_cnt">
                        <h5><a href="https://www.sociocharge.com/cause/pragyata-foundation-0-7">Pragyata Foundation</a></h5>
                        <small class="m-b-5">https://www.sociocharge.com/cause/pragyata-foundation-0-7</small>
                        <p><a href="https://www.sociocharge.com/cause/pragyata-foundation-0-7">Pragyata Foundation, as the name suggests, aims for substantial growth in our highly potent society, focusing on its underprivileged sections. Established on 28th October 2015, the foundation has ever since organised multi-level events under various aspects. Their work for the social cause, indeed, began much earlier than the foundation’s registration.</a></p>
                    </div>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/index_post.php?id=119"><img alt="" class="img-responsive" src="https://www.sociocharge.com/upload/feed/1549960209NGOs.jpeg"></a></div>
                    <div class="srch_cnt">
                        <small class="m-b-5">4 Days ago</small>
                        <p><a href="https://www.sociocharge.com/index_post.php?id=119">NGOs which are genuinely committed on purpose of making this worl better should not only get more visibility but also get sufficient funds so that they can operate effectively. People working with such NGOs should not be paid any less than they would have been earning if working corporates. There is general perception that people working in development sector should accept lower wages. We want to raise voice against it. Why people working in development sector should earn less. They also have right to lead life with their families happily. In fact, kind of work that these people do is no less than work done by people in corporates. In fact, it is more valuable work as it is directly impact life of people who are getting benefitted by the impact work done by people working in those NGOs. We, at #sociocharge , intend to bring more visibility for such #NGOs but also intend to help fundraising efforts for them. If your NGOs is one of them, we would love to have you on our platform.</a></p>
                    </div>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/index_post.php?id=113"><img alt="" class="img-responsive" src="https://www.sociocharge.com/upload/feed/1548786649CIRD%20-%20Library%20Book%20of%20the%20week-2017-1.jpg"></a></div>
                    <div class="srch_cnt">
                        <small class="m-b-5">17 Days ago</small>
                        <p><a href="https://www.sociocharge.com/index_post.php?id=113">We invite the passionate people who are working on cervical cancer ... DO JOIN US FOR THE EVENT.... TARGET POPULATION : Medical doctors, Representatives from NGOs aiming for cancer management, research scholars and other social workers ...</a></p>
                    </div>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/profile.php?uid=3"><img alt="" class="img-responsive" src="https://www.sociocharge.com/fbuser/uSZQbTHp.jpg"></a></div>
                    <div class="srch_cnt">
                        <h5><a href="https://www.sociocharge.com/cause/pragyata-foundation-0-7">Hemant Shrivastava</a></h5>
                        <p><a href="https://www.sociocharge.com/profile.php?uid=3">Help people and organizations idetify, communicate and live their purposes.</a></p>
                    </div>
                </li>
                <li class="flex_col">
                    <div class="img"><a href="https://www.sociocharge.com/blog/physical-retailers-why-worry-you-already-have-goldmine-with-you/"><img alt="" class="img-responsive" src="https://www.insider-trends.com/wp-content/uploads/2017/09/6.-Physical-Retail-Retail-Strategy.jpg"></a></div>
                    <div class="srch_cnt">
                        <h5><a href="https://www.sociocharge.com/blog/physical-retailers-why-worry-you-already-have-goldmine-with-you/">Physical Retailers – Why Worry? You Already Have Goldmine With You!</a></h5>
                        <small class="m-b-5">https://www.sociocharge.com/blog/physical-retailers-why-worry-you-already-have-goldmine-with-you/</small>
                        <p><a href="https://www.sociocharge.com/blog/physical-retailers-why-worry-you-already-have-goldmine-with-you/">Impact of online commerce on physical retail has been being debated consistently for quite some time.<br>
                            Though share of online commerce in over all industry is fairly low at  present, growth rate of online commerce is something to be watched for. In last two and half decades things have changed very dramatically, especially in technology. Internet has revolutionized everything. People spend significant time of their lives on their virtual world such as various social media and other content driven sites.</a></p>
                    </div>
                </li>
            </ul>
        </div>
    </div>-->
<?php include("footer.php")?>
</body>
</html>