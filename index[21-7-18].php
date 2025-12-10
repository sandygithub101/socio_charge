<?php
include("conf.php");

//require_once $strSiteAbsPath."classes/common/functions.php";
//require_once $strSiteAbsPath."classes/common/database.php";

//die($strSiteAbsPath."classes/common/functions.php");
//$objFunctions = new Functions();
$page='home';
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
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link href="css/default.css" rel="stylesheet">
    <link href="css/home.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-76506125-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-76506125-1');
</script>
</head>
<body>
<?php include("header.php")?>
<section class="p-t-20">
    <div class="container social-causes">
        <h2 class="heading text-center">Social Causes</h2>
        <h5 class="sub-heading text-center">Causes that need our attention, explore to know more</h5>
        <div class="owl-carousel p-t-15 p-b-20">
            <?php $objFunctions->listCategory();?>
        </div>
    </div>
</section>
<section class="light-grey-bg p-t-20 p-b-20">
    <div class="container p-t-20 p-b-20">
        <h2 class="heading text-center">Brands Supporting Causes</h2>
        <h5 class="sub-heading text-center">Socially conscious businesses supporting causes with their customers</h5>
        <ul class="brands">
            <?php $objFunctions->listBrands();?>
           
        </ul>
    </div>
</section>
<section id="about-us">
    <div class="container p-t-20 m-t-20">
        <div class="about-info">
            <div class="info p-b-20 m-b-20">
                <div class="a-heading p-b-10 m-b-20">About Socio<span class="text-green">Charge</span></div>
                <p class="text-justify">Sociocharge intends to connect brands, people and causes. Here at Sociocharge, we are driven by a single goal; to do our part in making the world a better place for all. Our decision-making process is informed by comprehensive empirical studies and high-quality data evaluation. We strive to build productive relationships and make a positive impact with all our pursuits.<br><br>

Sociocharge is a “social impact network”, connecting brands, people and causes to help solving pressing social & environmental issues our society is facing. We help you become aware about pressing social & environmental issues along with information on brands and civil society organizations working upon those issues. We strive to build impact clusters across the world to solve the local as well as global issues efficiently and effectively.<br><br>

We are always looking for talented individuals who would like to work with us to make this world better.<br><br>

If you represent a brand, please explore <strong>products</strong> section to know more about how our cloud native purpose driven customer engagement solution helps brands grow.</p>

            </div>
            <div class="img-div text-right p-t-20">
                <img src="img/about-us.png">
            </div>
        </div>
    </div>
</section>
<?php include("footer.php")?>
</body>
</html>