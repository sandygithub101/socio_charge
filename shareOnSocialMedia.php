<?php
require_once("conf.php");
require_once $strSiteAbsPath."classes/main/ui_productstest.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/common/functions_dropdown.php";
require_once $strSiteAbsPath."classes/common/functions.php";
// var_dump($_SESSION);
$objUiProducts = new UiProducts();
$objDropdown  = new Dropdown();
$objFunction  = new Functions();
$page='home';
$n=10;
if($_COOKIE['u_i']!='' && $_COOKIE['u_t']!='')
{
    $objFunctions->enableLogin();
}
if($_SESSION['uid']=='' or !isset($_SESSION['uid']))
{
    header('Location: '.$strSiteUrl);
}

$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
// var_dump($_SESSION['type']);
if($_SESSION['uid']!='')
{

    $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
    // var_dump($userdetail);
    if($_SESSION['type'] == 'brand'){
        $totalcont = $objFunctions->sociobyBrand($_SESSION['uid']); 
    }else{
        $totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']); 
    }

    $totalProblemUser = $objFunctions->getTotalProblemUser($_SESSION['uid']);
    if($totalcont=='')
    {
      $totalcont =0;
  }
}
if($userdetail->image!='')
{
    $user_img = "https://www.sociocharge.com/".$userdetail->image;
}
else
{
    $user_img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
}

if($userdetail->utype=='vendor')
{ 
    $bid = $objFunctions->getBrand($userdetail->uvid);
    $profile = "/brand/".str_replace(" ","-",$bid->company_name)."-".$userdetail->uvid;
}
elseif($uname->utype=='cause')
{
    $bid = $objFunctions->getCause($userdetail->uvid);
    $profile = "/cause/".str_replace(" ","-",$bid->company_name)."-0-".$userdetail->uvid;
}
else
{
    $profile ='/profile/'.str_replace(" ","-",strtolower($userdetail->cust_name)).'-'.$userdetail->id;
}

$p=8; 
    // var_dump($user_img);
    // var_dump($_POST);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta property='og:title' content='Title of the article'/>
    <meta property='og:image' content='https://www.sociocharge.com/upload/feed/165503813720200221_141657.jpg'/>
    <meta property='og:description' content='Description that will show in the preview'/>
    <meta property='og:url' content='https://www.sociocharge.com/index_post.php?id=223'/>
</head>
<body>
    </body>
</html>
<?php
if($_GET['share'] == 'fb'){
    $url = "https://www.sociocharge.com/index_post.php?id=".$_GET['id'];
    header('Location:https://www.facebook.com/sharer.php?u='.urlencode($url));
    exit();
}else if($_GET['share'] == 'linkdin'){
    $url = "https://www.sociocharge.com/index_post.php?id=".$_GET['id'];
    header('Location:https://www.linkedin.com/sharing/share-offsite/?url='.urlencode($url));
    exit();
}else if($_GET['share'] == 'whatsapp'){
$url = "https://www.sociocharge.com/index_post.php?id=".$_GET['id'];
// var_dump($_GET["text"]);exit();
header('Location:whatsapp://send?text='.$_GET["text"].'-%20'.urlencode($url));
    exit();
}
?>
    
