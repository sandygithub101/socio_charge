<?php
include("conf.php");
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php //include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Leadership</li>
                </ul>
                <h3 class="text-white m-t-0">Leadership</h3>
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg container-fluid">
    <div class="container e-s-info m-t-5 m-b-5 p-b-5 p-t-5">
         <h2 class="text-black m-t-0 m-b-5">Advisors</h2>
    
    </div>
</section>

<section class="team">
    <div class="container">
        <div class="leader_list list-inline">
            <li>
                <div class="single-team"> 
                    <img src="img/MrRajeevKrishnan.jpg" alt="" class="img-fluid" />
                    <h2>Rajeev Krishnan</h2>
                    <p>A corporate veteran who has varied and successful Global Retail and Consumer Goods life journey with Target, Wal-Mart, McKinsey & SPAR, in the US and India.He is passionate about ensuring that business is making a difference in the communities around him and impacting the youth in a positive and inspiring way. A well known speaker at numerous top colleges across India, Rajeev is a mentor and coach to many students and executives with a focus on self development and the Inner EQ</p>
                    <div class="social-link">
                        <a href="https://www.linkedin.com/in/rajeev-krishnan-117a9a6/" target="blank"><i class="icon linkedIn"></i></a>
                    </div>
                </div>
            </li>
             <li>
            <div class="single-team">
                    <img src="img/arshad-shamsi.jpg" alt="" class="img-fluid" />
                    <h2>Arshad Shamsi</h2>
                    <p>Is a business consultant and certified happiness at work coach who believes organizations that make a positive impact on people and planet are the organizations of the future.</p>
                    <div class="social-link">
                        <a href="https://www.linkedin.com/in/arshadshamsi/" target="blank"><i class="icon linkedIn"></i></a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="light-grey-bg container-fluid">
    <div class="container e-s-info m-t-5 m-b-5 p-b-5 p-t-5">
         <h2 class="text-black m-t-0 m-b-5">Executive team</h2>
    </div>
</section>
<!--Start Team Area-->
<section class="team">
    <div class="container">
        <div class="leader_list list-inline">
            <li>
                <div class="single-team"> 
                    <img src="img/hemant.jpg" alt="" class="img-fluid" />
                    <h2>Hemant Shrivastava</h2>
                    <p>Founder & CEO, Sociocharge;
                    Purpose driven individual who passionately believes in power of network to change things. He has worked in corporates and startups for 14+ years before starting Sociocharge. He is an alumnus of IIT Kharagpur & Purdue University (USA).</p>
                    <div class="social-link">
                        <a href="https://www.linkedin.com/in/hemantkshrivastava/" target="blank"><i class="icon linkedIn"></i></a>
                    </div>
                </div>
            </li>
            
            <li>
                <div class="single-team"> 
                    <img src="img/Vivek.jpg" alt="" class="img-fluid" />
                    <h2>Vivek Tripathi</h2>
                    <p>Director, Impact Lab Entrepreneur, Academician He is passionate to bring out best in students.</p>
                    <div class="social-link">
                        <a href="https://www.linkedin.com/in/vivek-tripathi-80bb5318/" target="blank"><i class="icon linkedIn"></i></a>
                    </div>
                </div>
            </li>
            <!--
            <li>
                <div class="single-team">
                    <img src="img/judith-manshanden.jpg" alt="" class="img-fluid" />
                    <h2>Judith Manshanden</h2>
                    <p>Is a psychologist, TEDx speaker, social entrepreneur and author. She believes that being connected to yourself, to others and to your environment brings out new opportunities in business.</p>
                    <div class="social-link">
                        <a href="https://www.linkedin.com/in/judith-manshanden-41281a1/" target="blank"><i class="icon linkedIn"></i></a>
                    </div>
                </div>
            </li>

        -->
        </ul>
    </div>
</section>

<?php include("footer.php")?>
<script>
    $(document).ready(function(){
        $(".single-team").click(function(){
            $(this).find('p').toggleClass('fulltext');
            $(this).parent().toggleClass('fullcol');
        });
    });
</script>
<style>
.leader_list{list-style:none;display:flex;flex-wrap:wrap;}
.leader_list li{width:23%;margin:0 1%;}
@media screen and (max-width: 900px){
    .leader_list li{width:48%;margin:0 1%;}
    .fullcol{width:100% !important;}
    .fulltext{white-space:normal !important;}
}
</style>
</body>
</html>