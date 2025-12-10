<?php
include("conf.php");
//die($_SESSION['userid']." test123");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge</title>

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
<?php //include("header.php")?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container text-center">
            <ul class="img-info m-t-20">
                <li class="sponser sponser-logo-border"><div class="img-col"><div class="img"><img src="img/ccd-logo.jpg"></div></div></li>
                <li><div class="border"></div></li>
                <li class="user"><div class="img-col"><div class="img"><img src="<?=$_SESSION['userid']['picture']?>"></div></div></li>
                <li><div class="border"></div></li>
                <li class="causes-img causes-logo-border"><div class="img-col"><div class="img"><img src="img/p-g-logo.jpg"></div></div></li>
            </ul>
            <div class="sp-name text-white text-center">Great Job <?=$_SESSION['userid']['name']?></div>
            <div class="wallet text-center text-white">
                <i class="icon rupee"></i> <strong><?=$_SESSION['userid']['amount']?></strong>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-lg-12 p-t-20">
                <div class="thanks-msg">
                    <blockquote class="text-center"><p><i class="quoteStart"></i>Thank you <strong class="text-green">
					<?=$_SESSION['userid']['name']?></strong> for Participating and Choosing us as your favorite cause<i class="quoteEnd"></i></p></blockquote>
                    <h3 class="causes-sign text-green text-right"><?=$_SESSION['userid']['causename']?></h3>
                    <p class="share-info text-center">Help us spread the word, share happiness with your friends</p>
                    <ul class="share-btn text-center">
                        <li><a href="#"><i class="icon facebook-share"></i></a></li>
                        <li><a href="#"><i class="icon linkedin-share"></i></a></li>
                        <li><a href="#"><i class="icon google-plus-share"></i></a></li>
                        <li><a href="#"><i class="icon whatsapp-share"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php //include("footer.php")?>
</body>
</html>