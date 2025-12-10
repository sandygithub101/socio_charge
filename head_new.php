
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <?php if($metatitle!=''){?>
    <title><?=$metatitle?></title>
	<meta name="keywords" content="<?=$metakeyword?>" />
	<meta name="description" content="<?=$metadesc?>" />
    <?php } else{
		$metatitle="::SocioCharge::";
		$metadesc="::SocioCharge::";
		?>
    <title>::SocioCharge::</title>
    <?php }
	if($page1 != 'pf'){
	
	
	if($ogimage!='') $ogimage = $strUploadUrl.$ogimage;
	elseif($postimage!='') $ogimage = $postimage;
	else $ogimage='https://www.sociocharge.com/img/og-logo.jpeg'; 
	
	
		
	?>
	<link rel="canonical" href="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>" />
     <meta property="og:title" content="<?=$metatitle?>">
  <meta property="og:description" content="<?=$metadesc?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>">
  <meta property="og:image" content="<?=$ogimage?>">
  <meta property="og:type" content="article">
  
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="<?=$strSiteUrl.ltrim($_SERVER['REQUEST_URI'],"/")?>" />
  <meta property="twitter:title" content="<?=$metatitle?>" />
  <meta property="twitter:description" content="<?=$metadesc?>"/>
  <meta property="twitter:image" content="<?=$ogimage?>" />
  <meta property="fb:app_id" content="167536923942731" />
  
    <?php } if($page1=='pf'){?>
    
    
    <link rel="canonical" href="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:title" content="<?=$row->title?>">
  <meta property="og:description" content="If you really need it, you can get it for free<?php //echo(substr($row->description,0,100));?>">
  <meta property="og:site_name" content="sociocharge.com">
  <meta property="og:url" content="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>">
  <meta property="og:image" content="<?=$strMainUploadUrl.$img[0]?>">
  <meta property="og:type" content="article">
  <meta property="fb:app_id" content="167536923942731" />
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@sociocharge.com" />
  <meta property="twitter:url" content="https://www.sociocharge.com/product/<?=str_replace(" ","-",trim($row->title))?>-<?=$id?>" />
  <meta property="twitter:title" content="<?=$row->title?>" />
  <meta property="twitter:description" content="If you really need it, you can get it for free"/>
  <meta property="twitter:image" content="<?=$strMainUploadUrl.$img[0]?>" />
  
    <?php }?>
    <!--favicon-->    
    <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/img/favicon.ico" type="image/x-icon">    
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
    <link rel="shortcut icon" type="image/png" href="//www.sociocharge.com/img/favicon.png"/>
    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="<?=$strCssUrl?>bootstrap.min.css" rel="stylesheet">
    <link href="<?=$strCssUrl?>icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/owl.carousel.min.css">
    <link href="<?=$strCssUrl?>default_new.css" rel="stylesheet">
    <link href="<?=$strCssUrl?>account.css" rel="stylesheet">
    <?php if($page!='mt'){?>
    <link href="<?=$strCssUrl?>innerstyle.css" rel="stylesheet">
    <?php } if($page=='chat'){?>
     <link href="/css/chat-app-page.css" rel="stylesheet">
    <?php }?>

    <link href="/css/switchery.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="/css/product-slider.css">
    <link rel="stylesheet" href="/css/dropify.css">
    <?php if($page1=='2'){?>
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