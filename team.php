<?php
//phpinfo();

include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/products.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";  
require_once $strSiteAbsPath."classes/main/users.php";

$objFunctions 	= new Functions();
$objUsers = new AllUsers();
$page1 = '2';
$objProducts = new AllProducts();
	
//$objVendor = new Vendor();
$objUiProducts = new UiProducts();
//if($_SESSION['username']=='')
//header("Location: index.php");

if($_REQUEST['submit']!='')
{
//$objProducts->setUserDetail($_REQUEST);
//header("Location: profile.php");
}
$tmp= array();
$products = $objProducts->listChallenge($tmp);

$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;
?>
<!doctype html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title> 
    <link rel="stylesheet/less" type="text/css" href="less/styles.less" />
    <link href="css/default.css" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <style>
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}   

      .int_img_challenge{width: 70px;height: 70px;position: relative;bottom: -10px;left: 75px;border-radius: 60px;}
      .team-images-card{
        width: 50px;
border-radius: 50px;
height: 50px;
      }
      .listing_archive .article .challenge_text {
        margin-top: 25px;
      }
      .listing_archive .article .challenge_text p {
        font-size: 10px;
        font-weight: 400;
        margin: 0;
        color: #000;
        font-weight: bold;
      }
      .listing_archive .article .challenge_text small {
        color: #000; 
      }
      .listing_archive .article h4 {
  font-size: 11px;
  font-weight: 600;
  margin-bottom: 0;
  margin-top: 28px;
  margin-left: 15px;
  margin-bottom: 8px;
}

      .listing_archive .article figure { 
        height: 180px!important;
      }

      .listing_archive .article figure > img {
        height: 180px!important; 
      }

      .listing_archive .article {
        border-top: 8px solid #c4c4c4!important;
        border-bottom: 8px solid #c4c4c4!important;
        border-radius: 10px!important;
      } 
      .listing_archive .article figure figcaption {
        padding-left: 90px!important;
      } 
      .edit_champ { 
  position: absolute;  
right: -10px;
bottom: 0px; 
background-color: #33cc00; border-radius: 30px; overflow: hidden;width: 30px;height: 30px;text-align: center;padding: 5px;
} 
    </style>
  </head>
  <body>
   <?php include("header_ini.php")?>
   <section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
      <div class="row">
        <div class="container">
          <ul class="list-inline inner-breadcrumb text-dark breadcrumb m-b-5 p-0">
            <li><a href="<?=$strSiteUrl?>" style="text-decoration: none; color: #768086!important;">Sociocharge</a></li>
            <li><a href="<?=$strSiteUrl."impact-lab.php"?>" style="text-decoration: none;color: #768086!important;">Impact Lab</a></li>
            <li style="color: #000;">Challenge Teams</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Mobile filter -->
  <a href="javascript:void()" class="filter_m"><i class="i"></i></a>
  <div class="container listing">
  </div>
  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <div class="container">
    <div class="row">
<?php 
$cid = "1";
$team_list = $objFunctions->getChallengeTeam($cid);
//var_dump($team_list);
foreach($team_list as $team_detail){
  if($team_detail->team_type == "customer"){
    $userdetail = $objUsers->getUserDetail($team_detail->team_captain_id);
    $team_type = "Team";
    $team_logo =  "../members/upload/".$team_detail->participant_logo;
    $team_captain_pic =  $userdetail->image;
    $team_name =  $userdetail->cust_name;
    
    // var_dump($userdetail);
  }
  else if($team_detail->team_type == "brand"){
    $team_type = "Start-up";
    $userdetail = $objUsers->getUserDetail($team_detail->team_captain_id);
    $team_captain_pic =  $userdetail->company_name;
    $team_name =  $userdetail->logo;
  }
  //var_dump($userdetail);

  ?> 
<!-- <div class="col-md-3"> 
<div class="p-20">
  <div class="profile_card"> 
<figure><img src="<?=$team_logo?>" class="img-circle"></figure>
<div class="text-dark f-s-22 bold-font text-center"><?=$team_name?></div>
<div class="text-secondary f-s-12 light-font text-center"><?=$team_type?></div>
</div>
</div>
</div> -->
  <?php
}
?> 
  <div class="listing_archive">
                 
                  <?=$objUiProducts->listTeam($tmp)?>

                </div> 
    </div>
 </div>
  

  <script>
    $(window).load(function() {
      // Animate loader off screen
      $(".loading-screen").fadeOut("slow");
    });
  </script>
  <!-- Include all compiled plugins (below), or include individual files as needed -->
  <script src="js_ini/less.min.js" ></script>
  <script src="js_ini/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <script type="text/javascript" src="js_ini/theia-sticky-sidebar.js"></script> 
</body>
</html>