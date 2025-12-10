
<?php
include("conf.php");
if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
{
    header('Location: '.$strSiteUrl);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge[d] Framework on Motivation : Learn what drives your behaviour and decision making</title>
	<meta name="keywords" content="Motivation, Growth Mindset, Scale" />
	<meta name="description" content="This is based on 16 factors motivation scale" />
    <!--favicon-->
    <link rel="shortcut icon" type="image/png" href="img/favicon.png"/>
    <style>
      html,body{height:100%;padding: 0;margin: 0;}
      iframe{height:100vh;width:100%}
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}     
    </style>
   <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/icons-home.css" rel="stylesheet">
    <!--<link rel="stylesheet" href="css/owl.carousel.min.css">-->
    <link href="css/default.css" rel="stylesheet">
    <link href="css/home.css" rel="stylesheet">
  
  
  </head>
  <body>



  <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSe3Bz49cRWsTKbiXhTBZEJkif4UzpXh-qNE1CdvVCewQb0Ycw/viewform?embedded=true" width="640" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe>

</body>
</html>