<?php
include("conf.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>::Sociocharge::</title>

    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link href="css/default.css" rel="stylesheet">
    <link href="css/innerstyle.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
<?php include("header.php")?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-20 p-0">
                <li><a href="index.php">Home</a></li>
                <li>Product</li>
            </ul>
            <h2 class="text-white m-t-0">Products</h2>
            <p class="text-white">Causes that need our attention, explore to know more</p>
        </div>
    </div>
</section>
<section>
    <div class="container product-info">
        <div class="row">
            <div class="col-md-6">
                <h4 class="title-heading text-uppercase">Who Are We and What We Do</h4>
                <h2 class="heading">Cloud Native Purpose Driven Customer Engagement platform</h2>
                <h3 class="sub-heading"><strong>We Synergistically connect Businesses, Customers and Causes</strong></h3>
                <ul class="list-unstyled list-info">
                    <li>We assist brands to engage with their customers around shared causes they both care about</li>
                    <li>We help building emotional connect between brands & their customers and make customers brand supporters</li>
                    <li>We help customers support the causes they care about</li>
                    <li>We help causes raise fund to support their worthy work</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="info-circle text-center">
                    <div class="business-circle"></div>
                    <div class="causes-circle"></div>
                    <div class="customers-circle"></div>
                    <a href="#" class="play-btn text-center video-btn" data-toggle="modal" data-src="https://www.youtube.com/embed/Jfrjeg26Cwk" data-target="#videoModal"><i class="icon i-play"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="close close-video" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <!-- 16:9 aspect ratio -->
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always">></iframe>
                </div>
            </div>

        </div>
    </div>
</div>
<section class="light-grey-bg how-work">
    <div class="container">
        <h2 class="text-center">How We Do</h2>
        <p class="text-center m-b-20">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been <br>the industry's standard dummy text ever since the 1500s</p>
        <div class="clearfix m-b-20 m-t-20"></div>
        <div class="col-md-3 col-sm-3">
            <div class="step text-center">
                <div class="icon-col">
                    <i class="icon i-cause-selection"></i>
                    <span>1</span>
                </div>
                <div class="name">Cause Selection and Commitment by Businesses</div>
                <p>Euismod tincidunt ut laoreet dolore magna aliquam erat volutpat</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="step text-center">
                <div class="icon-col">
                    <i class="icon i-campaign-creation"></i>
                    <span>2</span>
                </div>
                <div class="name">Campaign Creation</div>
                <p>Euismod tincidunt ut laoreet dolore magna aliquam erat volutpat</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="step text-center">
                <div class="icon-col">
                    <i class="icon i-activation-viral-push"></i>
                    <span>3</span>
                </div>
                <div class="name">Activation & Viral Push</div>
                <p>Euismod tincidunt ut laoreet dolore magna aliquam erat volutpat</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="step text-center no-arrow">
                <div class="icon-col">
                    <i class="icon i-contribution-management"></i>
                    <span>4</span>
                </div>
                <div class="name">Contribution Management</div>
                <p>Euismod tincidunt ut laoreet dolore magna aliquam erat volutpat</p>
            </div>
        </div>
    </div>
</section>
<section class="benefits">
    <div class="container">
        <h2 class="text-center">Benefits to the Stakeholders</h2>
        <p class="text-center m-b-20">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been <br>the industry's standard dummy text ever since the 1500s</p>
        <div class="clearfix m-t-20 m-b-20"></div>
        <div class="div-flex m-t-20">
            <div class="benefits-list p-20">
                <div class="icon-col text-center m-b-20">
                    <i class="icon i-businesses"></i>
                </div>
                <h3 class="name text-center m-b-20">Businesses</h3>
                <ul class="list-unstyled listing">
                    <li>Customer data and insights</li>
                    <li>More brand supporters</li>
                    <li>Loyal customers</li>
                    <li>Increase in repeat sale</li>
                    <li>Brand building</li>
                    <li>Retargeting capabilities</li>
                    <li>Contribute where people live</li>
                    <li>Increased employees’ morale</li>
                    <li>Helps hiring along with low attrition</li>
                </ul>
            </div>
            <div class="benefits-list p-20">
                <div class="icon-col text-center m-b-20">
                    <i class="icon i-customers"></i>
                </div>
                <h3 class="name text-center m-b-20">Customers</h3>
                <ul class="list-unstyled listing">
                    <li>Sense of participation</li>
                    <li>Pleasant shopping experience</li>
                    <li>No need to spend out of their way to</li>
                    <li>support cause they stand for</li>
                </ul>
            </div>
            <div class="benefits-list p-20">
                <div class="icon-col text-center m-b-20">
                    <i class="icon i-causes"></i>
                </div>
                <h3 class="name text-center m-b-20">Causes</h3>
                <ul class="list-unstyled listing">
                    <li>Increased visibility of their work</li>
                    <li>Sustained source of funding</li>
                    <li>Ability to increase operations</li>
                    <li>Reduced dependency on other sources of funding</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php include("footer.php")?>
</body>
</html>