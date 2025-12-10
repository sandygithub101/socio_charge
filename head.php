<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <?php if($title!=''){?> 
    <title><?=$title?></title>
	<meta name="keywords" content="<?=$metakeyword?>" />
	<meta name="description" content="<?=$metadesc?>" />
    <?php } else{
		$metatitle="::SocioCharge::";
		$metadesc="::SocioCharge::";
		?>
    <title>::SocioCharge::</title>
    <?php }
	function clean($string) 
{
   //$string = str_replace(' ', ' ', $string); // Replaces spaces with hyphens.

   return preg_replace('/[^A-Za-z0-9\-\.\ ]/', '', $string); // Removes special chars.
}
	if($page1 != 'pf'){
	
	
	if($ogimage!='') $ogimage = $strUploadUrl.$ogimage;
	elseif($postimage!='') $ogimage = $postimage;
	else $ogimage='https://www.sociocharge.com/img/og-logo.jpeg'; 
		
	?>
	<link rel="canonical" href="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>" />
  <meta property="og:title" content="<?=$metatitle?>">
  <meta property="og:image" content="<?=$ogimage?>">
	<meta property="og:description" content="<?=clean(substr(strip_tags($metadesc),0,150))."...";?>">
  <meta property="og:url" content="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>&rand=<?php echo rand(0,9999); ?>">
  <meta property="og:site_name" content="sociocharge.com"> 
  <meta property="og:type" content="article">
  
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>&rand=<?php echo rand(0,9999); ?>" />
  <meta property="twitter:title" content="<?=$metatitle?>" />
  <meta property="twitter:description" content="<?=clean(substr(strip_tags($metadesc),0,100))."...";?>"/>
  <meta property="twitter:image" content="<?=$ogimage?>" />
  <meta property="fb:app_id" content="167536923942731" />
  
    <?php } if($page1=='pf'){?>
    
    
    <link rel="canonical" href="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:title" content="<?=$row->title?>">
  <meta property="og:description" content="If you really need it, you can get it for free<?php //echo(substr($row->description,0,100));?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:image" content="<?php echo $strMainUploadUrl.$img[0];?>">
  <meta property="og:type" content="article">
  <meta property="fb:app_id" content="167536923942731" />
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>" />
  <meta property="twitter:title" content="<?=$row->title?>" />
  <meta property="twitter:description" content="If you really need it, you can get it for free"/>
  <meta property="twitter:image" content="<?php echo $strMainUploadUrl.$img[0];?>" />
  
    <?php }?>
    <!--favicon-->    
    <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon">    
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
    <link rel="shortcut icon" type="image/png" href="//www.sociocharge.com/img/favicon.png"/>    
    <!-- Style -->
    <style>
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}     
    </style>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <!-- <link href="<?=$strCssUrl?>bootstrap.min.css" rel="stylesheet"> -->
    <!-- Less Css -->
    <link rel="stylesheet/less" type="text/css" href="https://www.sociocharge.com/less/styles.less" />



    <style>body{display:block!important;}</style>
    <link href="<?=$strCssUrl?>icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link href="<?=$strCssUrl?>default.css" rel="stylesheet">
    <link href="<?=$strCssUrl?>account.css" rel="stylesheet">
    <?php if($page!='mt'){?>
    <link href="<?=$strCssUrl?>innerstyle.css" rel="stylesheet">
    <?php } if($page=='chat'){?>
     <link href="/css/chat-app-page.css" rel="stylesheet">
    <?php }?>

    <link href="/css/switchery.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="/css/product-slider.css">
    <link rel="stylesheet" href="/css/dropify.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
    
    






    <?php if($page1=='2'){?>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="/js/modernizr.custom.js"></script>
    <script src="/js/script.js"></script>
    <?php }?>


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