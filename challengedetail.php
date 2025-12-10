<?php
include("conf.php"); 
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";
// var_dump($_SESSION['username']);
$objFunctions   = new Functions();
$page1 = '2';
$solveBtn  = '';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
//header("Location: index.php");
$checkParticipant = $objFunctions->checkParticipantEmailExist($_SESSION['username']);
if($checkParticipant == true){
$showUpdatesParticepant = true; 
}else{
  $showUpdatesParticepant = false; 
}
$shoUpdatesTab = false;
$id = $_REQUEST['pid'];
if($_REQUEST['submit']!='')
{
  //$objProducts->setUserDetail($_REQUEST);
  //header("Location: profile.php");
}
if($_REQUEST['postcomment']!='')
{
  $objProducts->setPostComment($_REQUEST,'Initiative');
  header("Location: /challenge/".$_SERVER['REQUEST_URI']."?updcom=1");
}
$row = $objProducts->getChallenge($id);
// var_dump($row);
if(!empty($row->max_team_member)){
// $memberTobeAdded = $row->max_team_member - $row->min_team_member;
$memberTobeAdded = $row->max_team_member;
}else{
  $memberTobeAdded = 4;
}
$allUpdates = $objFunctions->getChallengeUpdates($id);
//if($row->user_type=='brand')
if($row->challenge_created_for == 'cause'){ 
  $brand = $objFunctions->getCause($row->cause_id);
  $brandurl = '/cause/'.strtolower(str_replace(" ","-",$brand->company_name)).'-0-'.$brand->vendor_id.'';
}else if($row->challenge_created_for == 'brand'){
  $brand = $objFunctions->getBrand($row->select_organisation);
  $brandurl = '/brand/'.strtolower(str_replace(" ","-",$brand->company_name)).'-'.$brand->vendor_id.'';
}
$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;

// $teamMemberDetail = $objFunctions->getTeamDetail(5,406);
// var_dump($teamMemberDetail);
$title = $row->challenge_title_msg;


$metatitle=$row->challenge_title_msg;
$metakeyword=$row->challenge_title_msg;
$metadesc=$row->brief_message;
$ogimage = $row->picture;
if(isset($_SESSION['adminid'])){
  $vendorDetails = $objFunctions->getVendorAllDetail($_SESSION['adminid']);
}

if(isset($_SESSION['uid'])){
  $customerDetails = $objFunctions->getUserDetail($_SESSION['uid']);
}
$tmp =array(
  "challenge_id" => $row->id
);

function slugify($text,  $divider = '-')
{
  // replace non letter or digits by divider
  $text = preg_replace('~[^\pL\d]+~u', $divider, $text);

  // transliterate
  //$text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);

  // trim
  $text = trim($text, $divider);

  // remove duplicate divider
  $text = preg_replace('~-+~', $divider, $text);

  // lowercase
  $text = strtolower($text);

  if (empty($text)) {
    return 'n-a';
  }

  return $text;
}

$url = "https://www.sociocharge.com/challenge/".slugify($row->challenge_title_msg)."-".$row->id;
// if(date('Y-m-d') < date('Y-m-d',strtotime($row->reg_open_date))) {
//               $statusShow = "Yet to open"; //&& (date('H:i') < strtotime($objRowObj->reg_open_Time) )
//             }
//             else if(date('Y-m-d') == date('Y-m-d',strtotime($row->reg_open_date)) ){
//               if(date('H:i') <= date('H:i',strtotime($row->reg_open_Time))){
//                 $statusShow = "Open";
//               }else{
//                 $statusShow = "Ongoing";
//               }
//             }

//             if(date('Y-m-d') < date('Y-m-d',strtotime($row->reg_close_date)) ){
//               $statusShow = "Ongoing";
//             }

//             if((date('Y-m-d') >= date('Y-m-d',strtotime($row->reg_close_date))) ) {
//               if((date('Y-m-d') == date('Y-m-d',strtotime($row->reg_close_date))) ) {
//                 if(date('H:i') <  date($row->reg_close_time)) {
//                   $statusShow = "Ongoing";
//                 }
//                 else{
//                   if($row->winner_declared > 0){
//                     $statusShow = "Awarded";
//                   }else{
//                     $statusShow = "Registration closed";
//                   }
//                 }
//               //$statusShow = "Registration closed";
//               }
//               else{
//                if($row->winner_declared > 0){
//                 $statusShow = "Awarded";
//               }else{
//                 $statusShow = "Registration closed";
//               }
//             }
//           } 
if($row->challenge_status == '1'){
  $statusShow = "Challenge on hold";
}else if($row->challenge_status == '2'){
  $statusShow = "Challenge canceled";
}else {
  if(date('Y-m-d') < date('Y-m-d',strtotime($row->reg_open_date))) {
              $statusShow = "Yet to open"; //&& (date('H:i') < strtotime($objRowObj->reg_open_Time) )
            }
            else if((date('Y-m-d') >= date('Y-m-d',strtotime($row->reg_open_date))) &&  (date('Y-m-d') < date('Y-m-d',strtotime($row->reg_close_date)))){ 
              $statusShow = "Open"; 
            }else if((date('Y-m-d') == date('Y-m-d',strtotime($row->reg_close_date)))) {
              if(date('H:i') <  date($row->reg_close_time)) {
                $statusShow = "Open"; 
              }
              else{
                $statusShow = "Registration closed"; 
              }
              //$statusShow = "Registration closed";
            }else if((date('Y-m-d') >= date('Y-m-d',strtotime($row->reg_close_date))) && (date('Y-m-d') <= date('Y-m-d',strtotime($row->final_sub_date)))) {
              $statusShow = "Ongoing"; 
            }else if(date('Y-m-d') >= date('Y-m-d',strtotime($row->final_sub_date))){
              $statusShow = "Closed";
            } 

            if($statusShow == "Closed"){
              if($row->winner_declared > 0){
                $statusShow = "Awarded";
              }else{
                $statusShow = "Closed";
              }
            }
          }

          if(isset($_SESSION["adminid"]) && !empty($_SESSION["adminid"])) {
            $idCheck = $_SESSION["adminid"];
          }else if(isset($_SESSION["uid"]) && !empty($_SESSION["uid"])){
            $idCheck = $_SESSION["uid"];
          }
          $participantCheck = $objFunctions->checkParticipant($row->id,$idCheck,$_SESSION['username']);
          $existTeamId = $participantCheck['teamId']; 
          $challengeImage = "https://www.sociocharge.com/members/upload/".$row->picture;
          $brandImage = "https://www.sociocharge.com/members/upload/".$brand->logo;
            // var_dump($participantCheck);
            //array(8) { ["captcha_code"]=> string(6) "10f913" ["uid"]=> string(4) "1359" ["username"]=> string(22) "kumarkush108@gmail.com" ["name"]=> string(10) "Kush Kumar" ["img"]=> string(20) "/fbuser/dm8LGXkV.jpg" ["tags"]=> NULL ["utype"]=> string(8) "Facebook" ["logged"]=> bool(true) } 
          ?>
          <!doctype html>
            <html lang="en">
            <head>

             <title><?=$title?></title>
             <meta name="title" content="<?=$title?>" />
             <meta name="keywords" content="<?=$title?>">
             <meta name="description" content="<?=$title?>">

             <link rel="canonical" href="<?=$url?>">
             <meta property="og:title" content="<?=$title?>">
             <meta property="og:description" content="<?php echo(substr($row->importance,0,100));?>">
             <meta property="og:site_name" content="sociocharge.com">
             <meta property="og:url" content="<?=$url?>">
             <meta property="og:image" content="<?=$strUploadUrl.$row->picture?>">
             <meta property="og:type" content="article">

             <meta charset="utf-8">
             <meta http-equiv="X-UA-Compatible" content="IE=edge">
             <meta name="viewport" content="width=device-width, initial-scale=1">
             <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
             <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
             <link rel="stylesheet" href="//code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
             <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
             <style>

              .challenges_cover {
               height: 270px;
               background-size: 100% 100%;
               display: flex;
               align-items: flex-end;
               border-radius: 4px;
               position: relative;
             }
             .challenges_cover::before {
               position: absolute;
               width: 100%;
               height: 50%;
               z-index: 0;
               content: "";
               bottom: 0;
               left: 0;
               background: -moz-linear-gradient(top,rgba(0,0,0,0) 0%,rgba(0,0,0,0.99) 99%,#000000 100%);
               background: -webkit-linear-gradient(top,rgba(0,0,0,0) 0%,rgba(0,0,0,0.99) 99%,#000000 100%);
               background: linear-gradient(to bottom,rgba(0,0,0,0) 0%,rgba(0,0,0,0.99) 99%,#000000 100%);
               filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#00000000',endColorstr='#000000',GradientType=0);
             }
             @media {
               .challenges_cover {
                 height: 100px;
               }
             }
             .challenges_cover .image {
               width: 150px;
               margin-bottom: -75px;
               z-index: 1;
               position: relative;
             }
             @media {
               .challenges_cover .image {
                 width: 90px;
               }
             }
             .challenges_cover .image figure {
               width: 150px;
               height: 150px;
               border-radius: 150px;
               display: flex;
               align-items: center;
               justify-content: center;
               overflow: hidden;
               margin-left: 5px;
               background-color: white;
               border: 5px solid #f7f8f9;
               box-shadow: 0 -5px 5px rgba(0,0,0,0.3);
             }
             @media {
               .challenges_cover .image figure {
                 width: 55px;
                 height: 55px;
                 border-width: 2px;
               }
             }
             .challenges_cover .image figure img {
               max-height: 150px;
               min-height: 150px;
               max-width: 100%;
               min-width: 100%;
             }
             @media {
               .challenges_cover .image figure img {
                 max-height: 100%;
                 min-height: 100%;
               }
             }
             .challenges_cover .image .editProfile {
               color: white;
               background-color: #33cc00;
               width: 40px;
               height: 40px;
               display: flex;
               align-items: center;
               justify-content: center;
               border-radius: 50%;
               position: absolute;
               top: 30px;
               right: -20px;
               border: 3px solid white;
             }
             @media {
               .challenges_cover .image .editProfile {
                 width: 30px;
                 height: 30px;
                 top: 0px;
                 right: 15px;
                 border: 2px solid white;
               }
             }
             .challenges_cover .name {
               width: calc(-280%);
               margin: 0 50px;
               z-index: 1;
               position: relative;
             }
             .challenges_cover .name.full {
               width: calc(-110%);
             }
             @media {
               .challenges_cover .name.full {
                 width: calc(10%);
               }
             }
             @media screen and (max-width: 768px) {
               .challenges_cover .name {
                width: calc(54%)!important;
                margin: 0 0 3px 0 !important;
              }
              .challenges_cover .action {
               position: absolute!important;
               width: 100%!important;
               top: 30px!important;
             }
             butn-css-b:hover.butn-css-b:Hover{
              width:auto!important;
              max-width:100%!important;
            }
            .butn-css-b {
              width: auto!important; 
              max-width: 100%!important;
            }
            .challenges_cover{
              height: 350px!important;
            }
          }
          @media {
           .challenges_cover .name {
             width: calc(30%);
             overflow: hidden;
             margin: 0 50px;
           }
         }
         .challenges_cover .name p {
           color: white;
           text-shadow: -1px 1px 1px black;
           font-size: 13px;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
         }
         .challenges_cover .name h2 {
           font-size: 24px;
           font-weight: 500;
           color: white;
           text-shadow: -1px 1px 2px black;
           margin-bottom: 20px;
         }
         @media {
           .challenges_cover .name h2 {
             font-size: 16px;
             white-space: nowrap;
             overflow: hidden;
             text-overflow: ellipsis;
             margin-bottom: 15px;
           }
         }
         .challenges_cover .action {
           width: 260px;
           padding-right: 3px;
           z-index: 1;
           position: relative;  
         }
         @media {
           .challenges_cover .action {
             /*position: absolute;
             width: 100%; */
           }
         }
         .challenges_cover .action .btn {
           border: none;
           box-shadow: 0 0 5px rgba(0,0,0,0.5);
           display: flex;
           align-items: center;
           color: #4b4f56;
           font-size: 13px;
           font-weight: 600;
           outline: none;
         }
         .challenges_cover .action .btn i {
           width: 18px;
           height: 18px;
           display: inline-block;
           margin-right: 3px;
         }
         .challenges_cover .action .btn i.share {
           background-position: 0 -306px;
         }
         .challenges_cover .action .btn i.support {
           background-position: 0 -324px;
         }
         .challenges_cover .action .btn.active {
           color: white;
           background-color: #33cc00;
         }
         .challenges_cover .action .btn.active i.support {
           background-position: 0 -342px;
         }
         .challenges_cover .action .dropdown-menu li a {
           display: flex;
           align-items: center;
         }
         .challenges_cover .action .dropdown-menu li a i {
           width: 20px;
           height: 20px;
           display: inline-block;
           margin-right: 3px;
           border-radius: 2px;
         }
         .challenges_cover .action .dropdown-menu li a i.facebook {
           background-position: 0 -540px;
           background-color: #4267b2;
         }
         .challenges_cover .action .dropdown-menu li a i.linkedin {
           background-position: 0 -580px;
           background-color: #006699;
         }
         .challenges_cover .action .dropdown-menu li a i.whatsapp {
           background-position: 0 -620px;
           background-color: #64b161;
         }

         .challenges_cover .image figure {

          width: 100px!important;
          height: 100px!important; 
          margin-bottom: 30px!important;
          border: none!important;
          background-color: transparent!important;
          margin-left: 30px!important;


          border-radius: 100px;
          display: flex;
          align-items: center;
          justify-content: center;
          overflow: hidden; 
          box-shadow: 0 -5px 5px rgba(0, 0, 0, 0.3);
        }


        .modal {
          overflow-y:auto!important;
          z-index: 9999 !important;
        }
        .grey_opaque{ 
          color: #d5d5d5 !important;
        }
        .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
        .loading-logo{width:250px;}
        .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
        .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
        @keyframes bluebar{50%{left:96px;}}     


        .challenges_cover {
          height: 400px;
          background-size: 100% 100%;
          display: flex;
          align-items: flex-end;
          border-radius: 4px;
          position: relative;
        }

        .nav-pils-top-button > li > a{
          text-decoration: none;
          color: #6b6d6f!important;
          background-color: #edf2f6!important;
          transition-duration: 0.4s!important;
          border: 2px solid #6b6d6f!important;
          border-radius: 50px!important;
          cursor: pointer!important;
          font-weight: bold!important;
        } 

                /*.nav > li > a:hover {
                  text-decoration: none;
                  border: none!important;
                  background-color: #4CAF50!important;
                  color: white!important;
                  border-radius: 50px!important;
                }*/

                .nav > li > a { 
                  padding: 4px 12px!important;
                }

                .challenges_cover .action .btn > i{
                  color: #fff!important;
                }
                .challenges_cover .action .btn {
                  border: 2px solid #fff!important;
                  border-radius: 30px;
                  color: #fff!important;
                  background-color: transparent!important;
                  padding: 3px 12px!important;;
                }

                .challenges_cover .name p{ 
                  font-size: 17px !important;
                  font-weight: bold!important;
                }

                .lable-dark{
                  background-color: #000;
                  color: #fff;
                }

                .breif-tab .nav-justified > li > a {
                  color: #6b6d6f!important;
                }

                .breif-tab > li > a:hover {
                  /*background-color: transparent!important;
                  color: #33cc00 !important;
                  border-radius: 50px !important;*/
                  background-color: #33cc00 !important;
                  color: #fff !important;
                  border-radius: 50px !important;
                }

                .breif-tab > li > a {
                  color: #6b6d6f!important;
                }

                .breif-tab > li.active > a {
                  color: #33cc00!important;
                  border: 0!important;
                  background-color: transparent!important;
                }

                .solve-btn:hover, .solve-btn:focus, .solve-btn.focus {
                  color: #fff!important;
                  text-decoration: none!important;
                  background-color: #33cc00!important;
                }
                .mob-view-breif{
                  display: none!important;
                }
                @media screen and (max-width: 480px) {
                  .desktop-view-breif{
                    display: none!important;
                  }

                  .mob-view-breif{
                    display: block!important;
                  }
                  .challenges_cover > .name > small{
                   margin-left: 15px;
                 }

                 .challenges_cover .image figure {
                  margin-left: 15px!important;
                  width: 80px !important;
                  height: 80px !important;
                  /*margin-bottom: -40px !important;*/
                }

                .challenges_cover .name p {
                  margin-bottom: 5px;
                  margin-left: 15px;
                }

                .mob-view-margin{
                  margin-top: 50px;
                }
                .edit_champ { 
                  padding: 3px!important;  
                } 
              }
              .panel-heading .accordion-toggle:after {
/* symbol for "opening" panels */
font-family: 'Glyphicons Halflings'; /* essential for enabling glyphicon */
content: "\e114"; /* adjust as needed, taken from bootstrap.css */
float: right; /* adjust as needed */
color: grey; /* adjust as needed */
}
.panel-heading .accordion-toggle.collapsed:after {
/* symbol for "collapsed" panels */
content: "\e080"; /* adjust as needed, taken from bootstrap.css */
}



#integration-list { 
  width: 100%;
  margin: 0;
  display: table;
}
#integration-list ul {
  padding: 0;
  margin: 20px 0;
  color: #555;
}
#integration-list ul > li {
  list-style: none;
  border-bottom: 2px solid #6b6d6f;
  display: block; 
  overflow: hidden;
}
#integration-list ul:last-child {
  border-bottom: 1px solid #ddd;
}
#integration-list ul > li:hover {
  /*background: #efefef;*/
}
.expand {
  display: block;
  text-decoration: none;
  color: #555;
  cursor: pointer;
}
h2 {
  padding: 0;
  margin: 0;
  font-size: 17px;
  font-weight: 400;
}
span {
  font-size: 12.5px;
}
#left,#right{
  display: table;
}
#sup{
  display: table-cell;
  vertical-align: middle;
  width: 80%;
}
.detail a:not("#detail_link_team") {
  text-decoration: none;
  color: #C0392B;
  border: 1px solid #C0392B;
  padding: 6px 10px 5px;
  font-size: 14px;
}
.detail {
  margin: 10px 0 10px 0px;
  display: none;
  line-height: 22px;
  height: auto!important;
}
.detail span{
  margin: 0;
}
.right-arrow {
  margin-top: 0px;
  margin-right: 10px;
  width: 10px;
  height: 100%;
  float: right;
  font-weight: bold;
  font-size: 20px;
}
.icon {
  height: 75px;
  width: 75px;
  float: left;
  margin: 0 15px 0 0;
} 

.arrow {
  border: solid black;
  border-width: 0 3px 3px 0;
  display: inline-block;
  padding: 3px;
}

.down {
  transform: rotate(45deg);
  -webkit-transform: rotate(45deg);
}

div#integration-list:hover > ul:hover > li:hover > a.expand:hover > h2:hover {
  color: #33cc00!important;
  text-decoration: none!important;
}

div#integration-list:active > ul:active > li:active > a.expand:active > h2:active {
  color: #33cc00!important;
  text-decoration: none!important;
}

div#integration-list:active > ul:active > li:active > a.expand:active > h2:active:focus {
  color: #33cc00!important;
  text-decoration: none!important;
}

div#integration-list:active > ul:active > li:active > a.expand:active > h2:active:focus-within {
  color: #33cc00!important;
  text-decoration: none!important;
}

div#integration-list:active > ul:active > li:active > a.expand:active > div.right:active > i.arrow.down:hover {
  color: #33cc00!important;
  text-decoration: none!important;
}
</style>
<style >
  .imgcss{
    background-color: white;
    /* box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);*/
    height: 120px;
    width: 120px;
    border-radius:50%;
    background-size: cover;
    /*object-fit: cover;*/
    background-repeat: no-repeat;
    object-fit: fill;
        /*box-shadow:  0 0 10px  rgba(0,0,0,0.6);
        -moz-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -webkit-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -o-box-shadow: 0 0 10px  rgba(0,0,0,0.6);*/
      }
      
      .butn-css{
        background-color: black;
        color: white;
        border-radius:20px 20px;
        font-weight: bold;
        
      }
      .butn-css:Hover{
        background-color:#39B54A;
        color:white;
        font-weight: bold;
      }
      .butn-css-b{
        background-color: black;
        color: white;
        width:300px;
        /*border-radius:20px 20px;*/
        font-weight: bold;
      }
      .butn-css-b:Hover{
        background-color:#39B54A;
        width:300px;
        color:white;
        font-weight: bold;
      }
      .iconcss{
        padding-left:3px;
        margin-left: 3px;
      } 
      .butn-with-p-icon{
        margin:58px 5px;
        font-weight: bold;
        background-color: white;
        color: black;
        border-radius:20px 20px;
        border: 2px solid #00FF00;

      }
      .butn-with-p-icon:Hover{
        background-color:#00FF00;
        color:white;
      }
      .butn-with-p-icon-remove{
        margin:58px 5px;
        font-weight: bold;
        background-color: white;
        color: black;
        border-radius:20px 20px;
        border: 2px solid #f05663;
      }
      .butn-with-p-icon-remove:Hover{
        background-color:#f05663;
        color:white;
      }
      .txtclr{
        color: grey;
      }
      /*for cards DOWN*/
      .imgcss-card{ 
        margin-bottom:2px;
        background-color: white;
        /* box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);*/
        height:60px;
        width: 60px;
        border-radius:50%;
        background-size: cover;
        /*object-fit: cover;*/
        background-repeat: no-repeat;
        object-fit: fill;
        /*box-shadow:  0 0 10px  rgba(0,0,0,0.6);
        -moz-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -webkit-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -o-box-shadow: 0 0 10px  rgba(0,0,0,0.6);*/
      }
      .card{
        border-radius:10px;
        background-color:white;
        /*border: 1px solid grey;*/
       /* box-shadow:  0 0 10px  rgba(0,0,0,0.6);
        -moz-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -webkit-box-shadow: 0 0 10px  rgba(0,0,0,0.6);
        -o-box-shadow: 0 0 10px  rgba(0,0,0,0.6);*/
      }
      /*for cards UP*/
      .profile-pic {
        position: relative;
        display: inline-block;
      }
/*.profile-pic > .edit {
  display: block;
}*/
.edit {
  padding-top: 7px; 
  padding-right: 7px;
  position: absolute;
  right: 0;
  top: 0;
  /*display: none;*/
}
.edit a {
  color: #000;
}
.addMemberBtn{
  color: gray!important;
  border: 1px solid gray!important;
  border-radius: 20px!important;
}

.addMemberBtn:hover {
  background-color: #39B54A!important;
  color: #fff!important;
  border: 0px!important;
}

.listing_archive .article figure figcaption {
  padding-left: 90px!important;
} 
.listing_archive .article {
  border-top: 8px solid #c4c4c4!important;
  border-bottom: 8px solid #c4c4c4!important;
  border-radius: 10px!important;
} 
.edit_champ { 
  position: absolute;  
  right: 4px;
  bottom: 40px; 
  background-color: #33cc00; border-radius: 23px; overflow: hidden;width: 35px;height: 35px;text-align: center;padding: 10px 6px 6px 6px;
  font-size: 13px;
} 
.int_img_challenge{margin: 0px auto;width: 100px;height: auto;position: relative; border-radius: 60px;overflow: hidden;}
.team-images-card-larger{
  width: 75px;
  border-radius: 75px;
  height: 75px;
} 

.team-images-card{
  width: 50px;
  border-radius: 50px;
  height: 50px;
} 
.team-member-images-card{
  width: 40px;
  border-radius: 40px;
  height: 40px;
} 
.swal-button{
  background-color: #39b54a!important;
}

.nav-tabs.nav-justified > li > a {
  border-bottom: 0!important;
}
</style>

<style>
  .panel {
    margin-bottom: 20px;
    background-color: #fff;
    border: 1px solid transparent;
    border-radius: 4px;
    -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
    box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
  }
  .panel-body {
    padding: 15px;
  }
  .panel-heading {
    padding: 10px 15px;
    border-bottom: 1px solid transparent;
    border-top-left-radius: 3px!important;
    border-top-right-radius: 3px!important;
  }

  .panel-group .panel-heading + .panel-collapse > .panel-body{
    border: 1px solid #ddd!important;
    border-top: 0;
  }
  .panel-group .panel-footer {
    border-top: 0;
  }
  .panel-group .panel-footer + .panel-collapse .panel-body {
    border-bottom: 1px solid #ddd!important;
  } 

  div.panel-group > div.panel > div.panel-heading > h4.panel-title > .active::after {
    font-family: 'Ionicons';
    content: '\f218';
    position: absolute;
    float: right;
    right: 1rem;
    font-size: 1rem;
    color: #50b748;
    padding: 5px;
    width: 30px;
    height: 30px;
    -webkit-border-radius: 50%;
    -moz-border-radius: 50%;
    border-radius: 50%;
    border: 1px solid #50b748;
    text-align: center;
    line-height: 20px;
    margin-top: -1px;
    right: 30px;
  }

  #accordion {
    margin: auto;
    /*max-width: 500px;*/
    max-width: 100%;
  }#accordionMob {
    margin: auto;
    /*max-width: 500px;*/
    max-width: 100%;
  }

  .panel-heading a {
    display: block;
    position: relative;
    font-weight: bold;
  }
  .panel-heading a::after {
    content: "";
    border: solid #33cc00;
    border-width: 0 3px 3px 0;
    display: inline-block;
    padding: 5px;
    position: absolute;
    right: 0;
    top: 0;
    transform: rotate(45deg);
  }
  .panel-heading a[aria-expanded=true]::after {
    transform: rotate(-135deg);
    top: 5px;
  }
</style>

<!-- Less Css -->
<link rel="stylesheet/less" type="text/css" href="/less/styles.less" />
<link href="/css/default.css" rel="stylesheet">
<!--favicon-->
<link rel="shortcut icon" type="image/png" href="/img/favicon.png"/>

<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
     <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
   </head>
   <body>
    <?php include("header_ini.php")?>
    <div class="container challenges-detail">       
      <!-- Middle post start-->
      <div class="row p-15">
        <div class="col-md-7">
          <div class="challenges_cover" style="background-image: url('<?php echo $challengeImage;?>');">
            <div class="image">
              <figure><img src="<?php echo $challengeImage;?>" style="display:none" class="img-circle"><img src="<?php echo $brandImage;?>" class="img-circle"></figure>
            </div>
            <div class="name">
              <small style="color:#fff;">Challenge by</small><p><a style="color:#fff;" href="<?=$brandurl?>"><?=$brand->company_name?></a></p>
            </div>
            <script language="javascript">
              // $(document).ready(function(){
              //   $("#iSupports,#iSupport").click(function(e){

              //     id = $("#iSupport").val();
              //     var dataString = 'sid='+id+'&ctype=initiative';
              //     $.ajax({
              //       type: "POST",
              //       url: "/supportsave.php",
              //       data: dataString,
              //       success: function(data)
              //       {
              //       //  alert(data);
              //       if($.trim(data)=='not done')
              //       {
              //         alert("You have already supported this initiative.")
              //       }
              //       else{
              //        $("#iSupports").text('Endorsed');
              //      }

              //    }
              //  });
              //   });
              // });
            </script>
            <div class="action text-right">
              <ul class="list-inline m-b-10 m-r-10">

                <li class="dropdown">
                  <a href="javascript:void(0)" class="btn btn-default" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><!-- <i class="i share"></i> --><span>Share</span></a><!-- <a href="javascript:void(0)" class="btn btn-default" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span class="hidden-xs">Share</span></a> -->
                  <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                    <li><a href="<?='http://www.facebook.com/sharer.php?u='.urlencode($url).''?>" target="_blank"><i class="i facebook"></i> Share with Facebook</a></li>
                    <!-- <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?=$url?>&title=Happy to support - <?=$row->initiative?>, an initiative by <?=$brand->company_name?>. Show your support.&summary=<?=substr($row->importance,0,100)?>&source=Sociocharge" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>-->
                    <li><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?=urlencode($url)?>" target="_blank"><i class="i linkedin"></i> Share with LinkedIn</a></li>

                    <li class="hidden-lg"><a href="whatsapp://send?text=<?=urlencode($row->challenge_title_msg.", a challenge by ".$brand->company_name.". Click here to know more - ".$url) ?>" target="_blank"><i class="i whatsapp"></i> Share with WhatsApp</a></li>
                  </ul>
                </li> 
              </ul>
            </div>
          </div>
          <!-- <div class="initiatives_info" style="padding-left: 143px!important;">
              <div class="name" style="margin-top: -12px!important;">
                  <h3 style="font-size: 15px;"><small>Challenge by</small> <a href="<?php #echo $brandurl?>"><?php #echo $brand->company_name?></a></h3>
              </div>
            </div> -->
          </div>
          <div class="col-md-5 mob-view-margin card description">  
            <p style="font-size: 18px;color: #000;font-weight: bold;margin-top: 15px;"><?=$row->challenge_title_msg;?></p>  
            <p style="color: #000;"><?=$row->brief_message;?></p>
            <ul class="nav nav-pills nav-pils-top-button m-t-30">
              <?php
              $objFunctions->challengeCategoriesPills('skill',$row->categories);
              ?>
            </ul>
            <div class="row m-t-30 p-10" style="border-top: 1px solid #6b6d6f;border-bottom: 1px solid #6b6d6f;">
              <span style="float: left;">STATUS: <span style="color: #000;"><?=$statusShow?></span></span>
              <?php
              if(!empty($row->amount)){
                ?>
                <span style="float: right;">PRIZE: <span style="color: #000;"><?php echo $row->currency;?><?php echo $row->amount;?></span></span>
                <?php
              }
              ?>
            </div>  
            <?php
            if($statusShow == "Awarded" || $statusShow == "Closed" || $statusShow == "Yet to open" || $statusShow == "Challenge on hold" || $statusShow == "Challenge canceled"){
              $solveBtn = '';
            }else if($statusShow == "Registration closed" || $statusShow == "Ongoing"){
              if($participantCheck['allowed'] == false){
                if($participantCheck['editallow'] == true){
                  $shoUpdatesTab = true;
                  if(!empty($row->communication_medium_link)){
                    $groupLink = '<p>You can join the '.$row->communication_medium.' group for a smoother communication: <a href="'.$row->communication_medium_link.'">Click here to join.</a></p>';
                  }else{
                    $groupLink='';
                  }
                  $solveBtn = '<center><h4><span style="font-size: inherit;color: #33cc00 !important;"><i class="fa fa-check-circle"></i></span> '.$participantCheck['msg'].'</h4><button data-toggle="modal" data-target="#startUpTeamModal" class="btn btn-md lable-dark solve-btn startUpTeamModal">Edit Your Team</button><br><br>'.$groupLink.'</center>';
                }else if($participantCheck['editallow'] == false){
                  if(!empty($row->communication_medium_link)){
                  if($showUpdatesParticepant == true){
                  $groupLink = '<p>You can join the '.$row->communication_medium.' group for a smoother communication: <a href="'.$row->communication_medium_link.'">Click here to join.</a></p>';
                }else{
                  $groupLink='';
                }
                }else{
                 $groupLink=''; 
                }
                $solveBtn = '<center><h4><span style="font-size: inherit;color: #33cc00 !important;"><i class="fa fa-check-circle"></i></span> '.$participantCheck['msg'].'</h4><br><br>'.$groupLink.'</center>';
                }
              }
            }
            else{
             if((!isset($_SESSION['username']) && empty($_SESSION['username'])) || $_SESSION['logged'] == false){ 
$solveBtn = '<button data-toggle="modal" data-target="#loginModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
            //   // if(isset($_SESSION['type']) || isset($_SESSION['utype'])) {
            //     if($row->teams_type == 2 && $_SESSION['type'] == "brand"){ 
            //       $solveBtn = '<button data-toggle="modal" data-target="#loginModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
            //     }
            //     else if(($row->teams_type == 1) && ($_SESSION['type'] == "customer" || $_SESSION['utype'] == 'Facebook' || $_SESSION['utype'] == 'personal' || $_SESSION['utype'] == 'Personal')){ 
            //      $solveBtn = '<button data-toggle="modal" data-target="#loginModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
            //    }else if($row->teams_type == 3){
            //     $solveBtn = '<button data-toggle="modal" data-target="#loginModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
            //   }else{
            //     if($row->teams_type == 1){
            //       $forThe = 'INDIVIDUAL';
            //     }else{
            //       $forThe = 'START-UP';
            //     }
            //     $solveBtn = '<center><p><b>You can not apply for this challenge because this challenge is only for the '.$forThe.'</b></p></center>';
            //   }
            // // }

          }
          else{

            if($participantCheck['allowed'] == false){
              if($participantCheck['editallow'] == true){
                $shoUpdatesTab = true;
                if(!empty($row->communication_medium_link)){
                  $groupLink = '<p>You can join the '.$row->communication_medium.' group for a smoother communication: <a href="'.$row->communication_medium_link.'">Click here to join.</a></p>';
                }else{
                  $groupLink='';
                }
                $solveBtn = '<center><h4><span style="font-size: inherit;color: #33cc00 !important;"><i class="fa fa-check-circle"></i></span> '.$participantCheck['msg'].'</h4><button data-toggle="modal" data-target="#startUpTeamModal" class="btn btn-md lable-dark solve-btn startUpTeamModal">Edit Your Team</button><br><br>'.$groupLink.'</center>';
              }else if($participantCheck['editallow'] == false){
                if(!empty($row->communication_medium_link)){
                if($showUpdatesParticepant == true){
                  $groupLink = '<p>You can join the '.$row->communication_medium.' group for a smoother communication: <a href="'.$row->communication_medium_link.'">Click here to join.</a></p>';
                }else{
                  $groupLink='';
                }
                }else{
                  $groupLink='';
                }
                $solveBtn = '<center><h4><span style="font-size: inherit;color: #33cc00 !important;"><i class="fa fa-check-circle"></i></span> '.$participantCheck['msg'].'</h4><br><br>'.$groupLink.'</center>';
              }
            }
            else{
                // $solveBtn = '<button data-toggle="modal" data-target="#solveChallengeModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
              if(isset($_SESSION['type']) || isset($_SESSION['utype'])) {
                if($row->teams_type == 2 && $_SESSION['type'] == "brand"){ 
                  $solveBtn = '<button data-toggle="modal" data-target="#solveChallengeModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
                }
                else if(($row->teams_type == 1) && ($_SESSION['type'] == "customer" || $_SESSION['utype'] == 'Facebook' || $_SESSION['utype'] == 'personal' || $_SESSION['utype'] == 'Personal')){ 
                 $solveBtn = '<button data-toggle="modal" data-target="#solveChallengeModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
               }else if($row->teams_type == 3){
                $solveBtn = '<button data-toggle="modal" data-target="#solveChallengeModal" class="btn btn-block lable-dark m-t-25 m-b-5 solve-btn">SOLVE THIS CHALLENGE</button>';
              }else{
                if($row->teams_type == 1){
                  $forThe = 'INDIVIDUAL';
                }else{
                  $forThe = 'START-UP';
                }
                $solveBtn = '<center><p><b>You can not apply for this challenge because this challenge is only for the '.$forThe.'</b></p></center>';
              }
            }
          }  
        }

      }
      ?>

      <?php 
      if(isset($_SESSION['adminid']) && !empty($_SESSION['adminid'])){
        if($vendorDetails->status==1 && $_SESSION['type']!='cause'){
          echo $solveBtn;
        }
      }else{
        echo $solveBtn;
      }
      ?>
    </div>
    <div class="col-md-12 m-t-60 desktop-view-breif card p-10" style="border-top: 1px solid #6b6d6f;border-bottom: 1px solid #6b6d6f;">
      <ul class="nav nav-tabs nav-justified breif-tab">
        <li class="active"><a data-toggle="tab" href="#OVERVIEW">OVERVIEW</a></li>
        <!-- <li><a data-toggle="tab" href="#CHALLENGE">CHALLENGE</a></li> -->
        <li><a data-toggle="tab" href="#DETAILS">DETAILS</a></li>
        <li><a data-toggle="tab" class="teamShow" href="#TEAM">TEAM</a></li>
        <!-- <li><a data-toggle="tab" href="#WHO-CAN-PARTICIPATE">WHO CAN PARTICIPATE</a></li> -->
        <li><a data-toggle="tab" href="#GUIDELINES">GUIDELINES</a></li>
        <li><a data-toggle="tab" href="#LEGALITIES">LEGALITIES</a></li>
        <li><a data-toggle="tab" href="#TIMELINE">TIMELINE</a></li>
        <li><a data-toggle="tab" href="#PRIZE">BENEFITS</a></li>
          <li><a data-toggle="tab" href="#UPDATES">UPDATES</a></li>
      </ul> 
    </div>
    <div class="col-md-12 desktop-view-breif card">
      <div class="tab-content">
        <div id="OVERVIEW" class="tab-pane fade in active m-t-50">
          <!-- <h3>OVERVIEW</h3> -->
          <p><?php echo nl2br($row->overview_message);?></p>
        </div>
        <!-- <div id="CHALLENGE" class="tab-pane fade in m-t-50">
          <h3>CHALLENGE</h3>
          <p><?php #echo $row->brief_message;?></p>
        </div> -->
        <div id="DETAILS" class="tab-pane fade in m-t-50">
          <!-- <h3>CHALLENGE</h3> -->
          <div class="listing_archive">
            <ol>
              <li><h3>Current scenario</h3>
                <p><?php echo nl2br($row->current_scenario);?></p>
              </li>
              <li><h3>Expected scenario</h3>
                <p><?php echo nl2br($row->expected_scenario);?></p>
              </li>
              <li><h3>Scope</h3>
                <p><?php echo nl2br($row->scope);?></p>
              </li>
              <?php
              if(!empty($row->constraints)){
                ?>
                <li><h3>Constraints</h3>
                  <p><?php echo nl2br($row->constraints);?></p>
                </li>
                <?php
              }
              ?>
              <li><h3>Evaluation criteria</h3>
                <p><?php echo nl2br($row->evaluation_criteria);?></p>
              </li>
            </ol>
          </div>
        </div>
        <div id="TEAM" class="tab-pane fade in m-t-50">
          <!-- <h3>CHALLENGE</h3> -->
          <div class="listing_archive teamDataDisplay"><div class="loading-image-filter" style="width:100%"><center><img style="height: auto;width: 25px;" src="https://www.sociocharge.com/upload/loading2.gif"></center></div></div>
        </div>
        <!-- <div id="WHO-CAN-PARTICIPATE" class="tab-pane fade in m-t-50">
          <h3>WHO CAN PARTICIPATE</h3>
          <p><?php #echo $row->guide_participate;?></p>
        </div> -->
        <div id="GUIDELINES" class="tab-pane fade in m-t-50">
         <ol>
          <li><h3>Who can participate?</h3>
            <p><?php echo nl2br($row->guide_participate);?></p>
          </li>
          <li><h3>How to submit solutions for review?</h3>
            <p><?php echo nl2br($row->soln_review);?></p>
          </li>
        </ol>
      </div> 
      <div id="LEGALITIES" class="tab-pane fade in m-t-50">
        <?php echo nl2br($row->legal_terms);?>
      </div>
      <div id="TIMELINE" class="tab-pane fade in m-t-50">
        <div class="table-responsive ">
          <center><h3>TIMELINE</h3></center>
          <table class="table table-bordered">
            <tr>
              <th>Registration Open Date and Time</th>
              <td><?php echo date('F d, Y', strtotime($row->reg_open_date));?> <?php echo date('h:i A', strtotime($row->reg_open_Time));?></td>
            </tr> 
            <tr>
              <th>Registration Close Date and Time</th>
              <td><?php echo date('F d, Y', strtotime($row->reg_close_date));?> <?php echo date('h:i A', strtotime($row->reg_close_time));?></td>
            </tr> 
            <tr>
              <th>Final Submission Date and Time</th>
              <td><?php echo date('F d, Y', strtotime($row->final_sub_date));?> <?php echo date('h:i A', strtotime($row->final_sub_time));?></td>
            </tr> 
            <?php
            $temp = explode(',', $row->phase_title);
            $tempTime = explode(',', $row->phase_title_time);
            $tempDate = explode(',', $row->phase_title_date);
            if(!empty($row->phase_title)){
            ?>
            <tr>
              <td colspan="2" style="text-align: center;font-weight: bold;"><h3>OTHERS</h3></td>
            </tr>
            <?php
            for ($i=0; $i < count($temp) ; $i++) { 
              ?>
              <tr>
                <th><?=$temp[$i];?></th>
                <td><?php echo date('F d, Y', strtotime($tempDate[$i]));?> <?php echo date('h:i A', strtotime($tempTime[$i]));?></td>
              </tr> 
              <?php
            }
            }
            ?>  
          </table>
        </div>
      </div>
      <div id="PRIZE" class="tab-pane fade in m-t-50">
        <h3>Fiscal benefits</h3>
        <p><?php echo nl2br($row->fis_ben_msg);?></p>
        <h3>Non Fiscal benefits</h3>
        <p><?php echo nl2br($row->non_fisc_ben_msg);?></p>
      </div> 
        <div id="UPDATES" class="tab-pane fade in m-t-50">
          <?php
          if(($shoUpdatesTab == true) || ($showUpdatesParticepant == true)){
          if(count($allUpdates) > 0){ 
            ?>
            <!----------------------------- ACORDIAN START -----------------------------------> 
            <div class="panel-group" id="accordion">
              <?php 
              for ($i=0; $i < count($allUpdates); $i++) { 
                ?>
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $i;?>"><?php echo $allUpdates[$i]->title;?> 
                    </a>
                  </h4>
                </div>
                <div id="collapse<?php echo $i;?>" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="row">
                      <div class="col-md-12">
                       <p><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $allUpdates[$i]->create_date_time;?></p>
                       <i class="fa fa-list-alt" aria-hidden="true"></i> <?php echo $allUpdates[$i]->content;?>
                       <?php
                       if(!empty($allUpdates[$i]->updates_doc) && $allUpdates[$i]->uplod_doc == "yes"){
                        ?>
                        <p><i class="fa fa-link" aria-hidden="true"></i> Link to download <a target="_blank" href="https://www.sociocharge.com/members/upload/<?php echo $allUpdates[$i]->updates_doc?>"> Click here to download</a></p>
                        <?php
                      }
                      ?> 

                      <?php
                      if(!empty($allUpdates[$i]->added_link) && $allUpdates[$i]->assoc_link == "yes"){
                        ?>
                        <p><i class="fa fa-link" aria-hidden="true"></i> Associated Document Link<a target="_blank" href="<?php echo $allUpdates[$i]->added_link?>"> Click here to view</a></p>
                        <?php
                      }
                      ?> 
                    </div>
                  </div>

                </div>
              </div>
            </div>
            <?php
          } 
          ?>
          <!----------------------------- ACORDIAN  END ------------------------------------>
        </div>
        <?php
      }else{
        ?>
        <p>No update posted.</p>
        <?php
      }
    }else{
?>
<center><b>This section is accessible to the participants of this challenge only.</b></center>
<?php
    }
    ?>  
  </div>
  </div>
  </div>
    <div class="desktop-view-breif m-t-25">
      <div class="col-md-4"></div>
      <div class="col-md-4 p-50"><?php 
      if(isset($_SESSION['adminid']) && !empty($_SESSION['adminid'])){
        if($vendorDetails->status==1 && $_SESSION['type']!='cause'){
          echo $solveBtn;
        }
      }else{
        echo $solveBtn;
      }
    ?></div>
    <div class="col-md-4"></div>
  </div>
  <div class="col-md-12 mob-view-breif"><!--mob-view-breif-->
    <div id="integration-list">
      <ul>
        <li>
          <a class="expand">
           <!-- <div class="right-arrow">+</div> -->
           <div class="right-arrow"><i class="arrow down"></i></div>
           <h2>Overview</h2> 
         </a>
         <div class="detail"> 
          <div id="right">
            <div id="sup">
              <div><span><?php echo nl2br($row->overview_message);?></span>
                <br />

              </div>
            </div>
          </div>
        </div>
      </li> 
      <li>
        <a class="expand">
         <!-- <div class="right-arrow">+</div> -->
         <div class="right-arrow"><i class="arrow down"></i></div>
         <h2>Details</h2> 
       </a>
       <div class="detail"> 
        <div id="right">
          <div id="sup">
            <div> <ol>
              <li>Current scenario
                <p><?php echo nl2br($row->current_scenario);?></p>
              </li>
              <li>Expected scenario
                <p><?php echo nl2br($row->expected_scenario);?></p>
              </li>
              <li>Scope
                <p><?php echo nl2br($row->scope);?></p>
              </li>
              <?php
              if(!empty($row->constraints)){
                ?>
                <li><h3>Constraints</h3>
                  <p><?php echo nl2br($row->constraints);?></p>
                </li>
                <?php
              }
              ?>
              <li>Evaluation criteria
                <p><?php echo nl2br($row->evaluation_criteria);?></p>
              </li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </li>

      <!--   <li>
          <a class="expand"> 
            <div class="right-arrow"><i class="arrow down"></i></div>
            <h2>Challenge</h2> 
          </a>
          <div class="detail"> 
            <div id="right">
              <div id="sup">
                <div><span><?php #echo $row->brief_message;?></span>
                  <br />

                </div>
              </div>
            </div>
          </div>
        </li> -->

        <li>
          <a class="expand teamShow">
            <!-- <div class="right-arrow">+</div> -->
            <div class="right-arrow"><i class="arrow down"></i></div>
            <h2>Team</h2> 
          </a>
          <div class="detail"> 
            <div id="right">
              <div id="sup">
                <div><div class="listing_archive teamDataDisplayMob"><div class="loading-image-filter" style="width:100%"><center><img style="height: auto;width: 25px;" src="https://www.sociocharge.com/upload/loading2.gif"></center></div></div>
              </div>
            </div>
          </div>
        </div>
      </li>
      <li>
        <a class="expand">
          <!-- <div class="right-arrow">+</div> -->
          <div class="right-arrow"><i class="arrow down"></i></div>
          <h2>Guidelines</h2> 
        </a>
        <div class="detail"> 
          <div id="right">
            <div id="sup">
              <div><ol>
                <li>Who can participate?
                  <p><?php echo nl2br($row->guide_participate);?></p>
                </li>
                <li>How to submit solutions for review?
                  <p><?php echo nl2br($row->soln_review);?></p>
                </li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </li>

    <li>
      <a class="expand">
        <!-- <div class="right-arrow">+</div> -->
        <div class="right-arrow"><i class="arrow down"></i></div>
        <h2>Legalities</h2> 
      </a>
      <div class="detail"> 
        <div id="right">
          <div id="sup">
            <div><?php echo nl2br($row->legal_terms);?></div>
          </div>
        </div>
      </div>
    </li>

       <!--  <li>
          <a class="expand">
            <div class="right-arrow"><i class="arrow down"></i></div>
            <h2>Who can participate</h2> 
          </a>
          <div class="detail"> 
            <div id="right">
              <div id="sup">
                <div><span><?php echo $row->guide_participate;?></span>
                  <br />

                </div>
              </div>
            </div>
          </div>
        </li> -->

        <li>
          <a class="expand">
            <!-- <div class="right-arrow">+</div> -->
            <div class="right-arrow"><i class="arrow down"></i></div>
            <h2>Benefits</h2> 
          </a>
          <div class="detail"> 
            <div id="right">
              <div id="sup">
                <div>
                  <h3>Fiscal benefits</h3>
                  <?php echo nl2br($row->fis_ben_msg);?></div>
                  <div>
                    <h3>Non Fiscal benefits</h3>
                    <?php echo nl2br($row->non_fisc_ben_msg);?></div>
                  </div>
                </div>
              </div>
            </li>

            <li>
              <a class="expand">
                <!-- <div class="right-arrow">+</div> -->
                <div class="right-arrow"><i class="arrow down"></i></div>
                <h2>Timeline</h2>
              </a>
              <div class="detail">
                <div id="right">
                  <div id="sup"> 
                    <center><h3>TIMELINE</h3></center> 
                    <ol>
                      <li><b>Registration Open Date and Time
                        </b><br><?php echo date('F d, Y', strtotime($row->reg_open_date));?> <?php echo date('h:i A', strtotime($row->reg_open_Time));?>
                      </li>
                      <li><b>Registration Close Date and Time</b><br>
                        <?php echo date('F d, Y', strtotime($row->reg_close_date));?> <?php echo date('h:i A', strtotime($row->reg_close_time));?> </li>

                        <li><b>Final Submission Date and Time</b><br>
                         <?php echo date('F d, Y', strtotime($row->final_sub_date));?> <?php echo date('h:i A', strtotime($row->final_sub_time));?></li>
                         <?php
                         $temp = explode(',', $row->phase_title);
                         $tempTime = explode(',', $row->phase_title_time);
                         $tempDate = explode(',', $row->phase_title_date);
                         if(!empty($row->phase_title)){
                         for ($i=0; $i < count($temp) ; $i++) { 
                          ?> 
                          <li><b><?=$temp[$i];?>
                          </b><br><?php echo date('F d, Y', strtotime($tempDate[$i]));?> <?php echo date('h:i A', strtotime($tempTime[$i]));?>
                        </li>
                        <?php
                      }
                      }
                      ?>  
                    </ol>
                  </div>
                </div>
              </div>
            </li>
            <li>
              <a class="expand">
                <!-- <div class="right-arrow">+</div> -->
                <div class="right-arrow"><i class="arrow down"></i></div>
                <h2>Updates</h2>
              </a>
              <div class="detail">
                <div id="right">
                  <div id="sup"> 
                    <center><h3>UPDATES</h3></center> 
                    <?php
          if(($shoUpdatesTab == true) || ($showUpdatesParticepant == true)){
          if(count($allUpdates) > 0){ 
            ?>
            <!----------------------------- ACORDIAN START -----------------------------------> 
            <div class="panel-group" id="accordionMob">
              <?php 
              for ($i=0; $i < count($allUpdates); $i++) { 
                ?>
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <h4 class="panel-title">
                      <a data-toggle="collapse" data-parent="#accordionMob" href="#collapseMob<?php echo $i;?>"><?php echo $allUpdates[$i]->title;?> 
                    </a>
                  </h4>
                </div>
                <div id="collapseMob<?php echo $i;?>" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="row">
                      <div class="col-md-12">
                       <p><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $allUpdates[$i]->create_date_time;?></p>
                       <i class="fa fa-list-alt" aria-hidden="true"></i> <?php echo $allUpdates[$i]->content;?>
                       <?php
                       if(!empty($allUpdates[$i]->updates_doc) && $allUpdates[$i]->uplod_doc == "yes"){
                        ?>
                        <p><i class="fa fa-link" aria-hidden="true"></i> Link to download <a target="_blank" href="https://www.sociocharge.com/members/upload/<?php echo $allUpdates[$i]->updates_doc?>"> Click here to download</a></p>
                        <?php
                      }
                      ?> 

                      <?php
                      if(!empty($allUpdates[$i]->added_link) && $allUpdates[$i]->assoc_link == "yes"){
                        ?>
                        <p><i class="fa fa-link" aria-hidden="true"></i> Associated Document Link<a target="_blank" href="<?php echo $allUpdates[$i]->added_link?>"> Click here to view</a></p>
                        <?php
                      }
                      ?> 
                    </div>
                  </div>

                </div>
              </div>
            </div>
            <?php
          } 
          ?>
          <!----------------------------- ACORDIAN  END ------------------------------------>
        </div>
        <?php
      }else{
        ?>
        <p>No update posted.</p>
        <?php
      }
    }else{
?>
<center><b>This section is accessible to the participants of this challenge only.</b></center>
<?php
    }
    ?>  
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>  
      </div>
    </div> 
  </div>
  <!-- Challenge Modal Box //tzi solutions-->
  <div class="modal fade bs-example-modal-sm" id="solveChallengeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">    
    <div class="modal-dialog modal-sm modal-login" style="height: auto;"role="document">         
      <div class="modal-content login-modal">
        <button type="button" class="close solveChallengeModalClose" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div class="row p-b-10">
          <div class="col-md-12 p-50">
            <h3><b><span style="font-size: inherit;color: #33cc00 !important;">CHOOSE</span> HOW YOU WANT TO PARTICIPATE</b></h3>
            <h4 class="m-b-20 m-t-20">You can participate in two ways:-</h4>
            <?php
            $team_indivisual = "";
            $team_startup = "";
        // var_dump($_SESSION);
            if(isset($_SESSION['type']) || isset($_SESSION['utype'])) {

              if($_SESSION['type'] == "brand"){
                $team_indivisual = "grey_opaque";
                $team_startup = "";
                if(!empty($_SESSION['type'])){
                  $team_type = $_SESSION['type'];
                }else if(!empty($_SESSION['utype'])){
                  $team_type = $_SESSION['utype'];
                } 
              }
              else if($_SESSION['type'] == "customer" || $_SESSION['utype'] == 'Facebook' || $_SESSION['utype'] == 'personal' || $_SESSION['utype'] == 'Personal'){
                if(!empty($_SESSION['type'])){
                  $team_type = $_SESSION['type'];
                }else if(!empty($_SESSION['utype'])){
                  $team_type = $_SESSION['utype'];
                } 
                $team_indivisual = "";
                $team_startup = "grey_opaque";
              }
            }
            ?>
            <ol>
              <li class="p-b-10 <?php echo $team_startup; ?>">
                <p>Participate as a <b>START-UP</b><br>
                  <small>If you want to participate as a Start-Up, sign-in to your sociocharge start-up account, conferm the details and participate.<br><small><p>If you are currently signed-in through your personal account, no worries, just sign-out and comeback through your start-up account We're waiting...</p></small></small>
                </p>
              </li>
              <li class="<?php echo $team_indivisual; ?>">
                <p>Participate as a <b>TEAM / INDIVIDUAL</b><br>
                  <small>If you want to participate as a Team/Individual, sign-in to your sociocharge account, fill the details of your team and participate</small>
                </p>
              </li>
            </ol>
            <center><button data-toggle="modal" data-target="#startUpTeamModal" class="btn btn-md lable-dark solve-btn m-t-30 startUpTeamModal">Next&nbsp;&#8594;</button></center>
          </div>
        </div> 
      </div>        
    </div>
  </div>

  <?php 
  if(isset($_SESSION['type']) || isset($_SESSION['utype'])) {
    if($_SESSION['type'] == "brand"){ 
      $editButton = '<form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURL(this)" id="participant_logo" style="display:none;"></form>';
      $addMemberBtn = '';
      $teamName = $_SESSION['vendorname'];
      if(!empty($vendorDetails->logo)){
        $profileImage = "https://www.sociocharge.com/members/upload/".$vendorDetails->logo;
      }else{
        $profileImage = "https://www.sociocharge.com/upload/default-user.png";
      }
      $topHeading = '<h4 class="modal-title" style="align-items:center; text-align: center;"><small>Participating as a <b>Start-UP</b></small></h4>';
      $team_captain_id = $_SESSION['adminid'];
      $participant_logo = $vendorDetails->logo;
    }
    else if($_SESSION['type'] == "customer" || $_SESSION['utype']== 'Facebook' || $_SESSION['utype']== 'personal' || $_SESSION['utype']== 'Personal'){
      $editButton = '<div style="background-color: grey; border-radius: 35px; overflow: hidden;width: 35px;height: 35px;text-align: center;padding: 7px;" class="edit"><a href="#" type="button"  id="participant_logo_pencil"><i style="color: white;"class="fa fa-pencil fa-lg"></i></a> <form id="participant_details_form" role="form" enctype= "multipart/form-data" ><input type="file" name="participant_logo" onchange="readURL(this)" id="participant_logo" style="display:none;"></form></div>';
      if($memberTobeAdded == 1){
        $addMemberBtn = '';
      }else{
        $addMemberBtn = '<div style="display:flex;flex-direction:column;align-items:flex-end;">
      <button id="addMemberBtn" type="button" class="btn addnewform butn-with-p-icon addMemberBtn">Add Member<span  class="glyphicon glyphicon-plus   iconcss "></span></button>
      </div>';
      }
      $teamName = $_SESSION['name'];
      if(!empty($customerDetails->image)){
        $profileImage = "https://www.sociocharge.com/".$customerDetails->image;
      }else{
        $profileImage = "https://www.sociocharge.com/upload/default-user.png";
      }
      $topHeading = '<h4 class="modal-title" style="align-items:center; text-align: center;"><small>Participating as a <b>Team / Individual</b></small></h4>';
      $team_captain_id = $_SESSION['uid'];
      $participant_logo = $participantCheck['participant_logo'];
    }
  }
  if(!empty($participantCheck['teamName'])){
    $teamName = $participantCheck['teamName'];
  }if(!empty($participantCheck['campusName'])){
    $campusName = $participantCheck['campusName'];
  }
  if($participantCheck['editallow'] == true){
 // $addMemberBtn = '<div style="display:flex;flex-direction:column;align-items:flex-end;">
 // <button id="editMemberBtn" type="button" class="btn butn-with-p-icon addMemberBtn">Edit Member<span  class="glyphicon glyphicon-edit iconcss"></span></button>
 // </div>';
    if($_SESSION['type'] == "brand"){ 
      $addMemberBtn = '';
    }else{
      if($memberTobeAdded == 1){
        $addMemberBtn = '';
      }else{
        $addMemberBtn = '<div style="display:flex;flex-direction:column;align-items:flex-end;">
      <button id="addMemberBtn" type="button" class="btn addnewform butn-with-p-icon addMemberBtn">Add Member<span  class="glyphicon glyphicon-plus   iconcss "></span></button>
      </div>';
      }
    }
    $teamAllDetail = $objFunctions->getTeamDetail($row->id,$participantCheck['teamId']);
    if(!empty($participantCheck['participant_logo'])){
      $teamProfileImageEdit = '<img id="participant_logo_image" class="imgcss saturate " src="https://www.sociocharge.com/members/upload/'.$participantCheck['participant_logo'].'">';
    }else{
      $teamProfileImageEdit = '<img id="participant_logo_image" class="imgcss saturate " src="https://www.sociocharge.com/upload/default-user.png">'; 
    }  
  }else{
   $teamProfileImageEdit = '<img id="participant_logo_image" class="imgcss saturate " src="https://www.sociocharge.com/upload/default-user.png">'; 
 }
 ?>
 <!-- Start-up team  Modal Box //tzi solutions-->
 <div class="modal fade bs-example-modal-sm" id="startUpTeamModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">    
  <div class="modal-dialog modal-sm modal-login" style="height: auto;"role="document">         
    <div class="modal-content login-modal">
      <button type="button" class="close startUpTeamModalClose" data-dismiss="modal" aria-hidden="true">&times;</button>
      <?=$topHeading?>

      <div id="errorMsgTeam" class="hidden">
        <div class="p-20 bg-danger text-black bold-font">
          Error(s)<br>
          <ol id="errorMsgContent"></ol>
        </div>
      </div>
      <!-- <div class="row p-b-10">
        <div class="col-md-12 p-50">
          <center><small>Participating as a <b>Start-UP</b></small></center>
        </div>
      </div>  -->
      <div class="modal-body"> 


        <div style="display:flex;flex-direction: column ;align-items: center;">
          <div class="profile-pic"  >
            <?=$teamProfileImageEdit?>
            <?php echo $editButton;?>
          </div>
        </div>

        <form  id="my-form" data-parsley-validate="">
          <div class="form-group ">
            <label class="txtclr">Team Name</label>
            <input type="text" id="team_name" name="team_name" value="<?php echo $teamName;?>" class="form-control input-sm" id="team_name" data-parsley-required-message="Please insert Team Name" required>

            <input type="hidden" id="challenge_id" name="challenge_id" value="<?=$row->id;?>">
            <input type="hidden" id="team_captain_id" name="team_captain_id" value="<?php echo $team_captain_id;?>">
            <input type="hidden" id="team_type" name="team_type" value="<?php echo $team_type;?>">
            <input type="hidden" name="existTeamId" id="existTeamId" value="<?=$existTeamId?>">
            <input type="hidden" name="existTeamMemberIdForDelete" id="existTeamMemberIdForDelete" value="">
            <input type="hidden" name="prevFile" id="prevFile" value="<?=$participant_logo?>">
          </div>
          <?php
          if($_SESSION['type'] == "customer" || $_SESSION['utype']== 'Facebook' || $_SESSION['utype']== 'personal' || $_SESSION['utype']== 'Personal'){
            ?>
            <div class="form-group ">
              <label class="txtclr">Campus Name</label>
              <input type="text" id="campus_name" name="campus_name" value="<?php echo $campusName;?>" class="form-control input-sm">
            </div>
            <?php
          }
          ?>
          <div class="row  card_row"> 
           <div class="col-md-8"  style="margin-top:20px; padding:auto auto;" >
            <h4 class="txtclr">Members</h4>
            <div class="card-block" >

              <div class="pull-left m-r-10">
                <img class="imgcss-card" src="<?=$profileImage?>" alt="Card image"> 
              </div>
              <div>
                <p style="font-size: 12px;color: #666363;margin: 10px 0 0 0;padding-top:10px;" class="card-subtitle text-muted"><?php echo $teamName;?></p>
                <p style="font-size: 10px;color: #a2a1a1;" class="card-title">Team Lead</p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <?php echo $addMemberBtn;?> 
          </div>
        </div>
        <!-- please don't remove this div -->
        <div id="newform">
          <?php
          if(!empty($row->min_team_member) && empty($teamAllDetail)){
            ?>
            <center><p><b>(<?php echo $row->min_team_member;?> Team member must be in the team.)</b></p></center>
            <?php
            if($row->min_team_member > 1){
           for ($i=1; $i <= $row->min_team_member; $i++) {  
            ?>
            <div id="newsetFormRow">         
              <div class="form-group">
                <input type="hidden" id="member<?php echo $i;?>" value="member<?php echo $i;?>" name="member_number[]">
                <label class="txtclr" ><strong>Name</strong></label>
                <input type="text" id="member<?php echo $i;?>_name"  class="form-control input-sm" name="member_name[]"  data-parsley-required-message="Please insert Name." required >
              </div>
              <div class="form-group">
                <label class="txtclr" ><strong>Email</strong></label>
                <input type="email" id="member<?php echo $i;?>_email" class="form-control input-sm" name="member_email[]" data-parsley-required-message="Please insert Email." required >
                <input type="hidden" id="" value="add_email" name="member_email_nature[]">
                <input type="hidden" id="member<?php echo $i;?>_id" value="" name="member_id[]">
              </div>
              <div class="form-group "  style="display:flex;justify-content:end; " >
              </div>
            </div>
            <?php
          }
          }
        }
        ?>
      </div> 
      <?php
      if(!empty($teamAllDetail)){
        ?> 
        <div id="editForm"> 
         <?php
         for ($i=0; $i < count($teamAllDetail); $i++) {  
          ?>
          <div id="newsetFormRow"> 
            <div class="form-group">
              <label class="txtclr" ><strong>Name</strong></label>
              <input type="text" id=""  class="form-control input-sm" value="<?=$teamAllDetail[$i]->member_name?>" name="member_name[]"  data-parsley-required-message="Please insert Name." required >
            </div>
            <div class="form-group">
              <label class="txtclr" ><strong>Email</strong></label>
              <input type="email" id="" value="<?=$teamAllDetail[$i]->member_email?>" class="form-control input-sm" name="member_email[]" data-parsley-required-message="Please insert Email." required >
              <input type="hidden" id="" value="<?=$teamAllDetail[$i]->id?>" name="member_id[]">
              <input type="hidden" id="" value="same_email" name="member_email_nature[]">
            </div> 
            <button type="button" id="" tobeDel="<?=$teamAllDetail[$i]->id?>" class="removenewform btn btn-sm pull-right btn-danger m-b-5">Remove <span  class="glyphicon glyphicon-minus   iconcss "></span></button>
          </div>
          <?php
        }
        ?>
      </div>
      <?php
    }
    ?>
  </div>
  <div id="get_started_parent" class="m-t-20" style="display:flex;flex-direction:column;justify-content:center;align-items: center; ">
    <div style="display:flex;flex-direction:row;justify-content:space-evenly; align-items: center; " >
      <div style="width:10%" >
        <input type="checkbox" id="check_get_started" value="">
      </div>
      <div style="width:90%">
        <span>we agree to the terms & conditions of this business challenge.</span>
      </div>
    </div>

    <div class="row">
      <?php
      if($memberTobeAdded == 1){
        ?>
        <center><button class="btn butn-css-b m-t-10"  id="get_started" disabled type="button" >Get Started</button>
      <button type="button" class="btn butn-css-b m-t-10 name" id="add_member">Get Started</button></center>
        <?php
      }else{
        ?>
<center><button class="btn butn-css-b m-t-10"  id="get_started" type="button" >Get Started</button>
      <button type="button" class="btn butn-css-b m-t-10 name" id="add_member">Add Members Details</button></center> 
        <?php
      }
      ?>
    </div> 
  </div>
        <!--  <div class="modal-footer">
              <div style="align-items:center; text-align: center;">
                <p  class="txtclr">You can add upto 5 members.</p>
                <button type="button" class="btn   name butn-css" id="add_member">Add Members Details</button>
              </div>
            </div> -->
            <div id="alertmsg">

            </div>

          </form>
        </div>

      </div>        
    </div>
  </div>
  <div class="alert alert_home alert-success hidden">
    <div class="alert_msg"><a href="#" class="close" data-dismiss="alert">&times;</a>
      <div id="successMsg"></div>
    </div>
  </div>
  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->

  <script>
    $(window).load(function() {
        // Animate loader off screen
        $(".loading-screen").fadeOut("slow");
      });
    </script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="/js_ini/less.min.js" ></script>
    <script src="/js_ini/bootstrap.min.js"></script>
    <script src="/js_ini/jquery.touchSwipe.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="/js_ini/theia-sticky-sidebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
    <script> 
      // Sticky Sidebar
      $(document).ready(function() {
        $('.col_widget, .col_post')
        .theiaStickySidebar({
          additionalMarginTop:90,
          additionalMarginBottom:15
        });
      });
      // Initiatives Carousel
      $('.carousel').carousel({
        interval:false
      });
      // Sidebar hamburger
      $(".hamburger>a,#hamburger_m").click(function(){
        $(".sidebar_nav_main").fadeIn();
          //$(".hamburger").hide();
          $("body").addClass("overflow");
          event.preventDefault();
        });
      $(".close_a, .overlay_nav").click(function(){
        $(".sidebar_nav_main").fadeOut();
        $("body").removeClass("overflow");
      });
      $(".filter_m").click(function(){
        $(this).toggleClass("filter_close");
        $(".col_widget").toggle();
        $("body").toggleClass("overflow");
      });
      $("#iSupport").click(function(){
        $(this).toggleClass("active");
      });

      $(function() {
        $(".expand").on( "click", function() {
          $(this).next().slideToggle(200);
          $expand = $(this).find(">:first-child");

          // if($expand.text() == "+") {
          //   $expand.text("-");
          // } else {
          //   $expand.text("+");
          // }
        });
      });

      $(".startUpTeamModal").click(function () { 
        $('.solveChallengeModalClose').trigger('click');
      });
    </script>
    <script type="text/javascript">
    // add row
    var counter = 2, limit =<?php echo $memberTobeAdded;?>, editCounter=<?php echo count($teamAllDetail);?>,memberId='';
    // alert(editCounter);
    if(editCounter != ''){
      counter = editCounter+2;
    }else{
      counter = 2;
    }
    // alert(counter);
    $(".addnewform").click(function () {
      // alert("addnewform");
      if(counter <= limit){
        var newform='';
        newform+='<div id="newsetFormRow">';         
        newform+='<div class="form-group">';
        newform+= '<input type="hidden" id="member'+counter+'" value="member'+counter+'" name="member_number[]">';
        newform+= '<label class="txtclr" ><strong>Name</strong></label>';
        newform+= '<input type="text" id="member'+counter+'_name"  class="form-control input-sm" name="member_name[]"  data-parsley-required-message="Please insert Name." required >';
        newform+='</div>';
        newform+='<div class="form-group">';
        newform+= '<label class="txtclr" ><strong>Email</strong></label>';
        newform+= '<input type="email" id="member'+counter+'_email" class="form-control input-sm" name="member_email[]" data-parsley-required-message="Please insert Email." required >';
        newform+= '<input type="hidden" id="" value="add_email" name="member_email_nature[]">';
        newform+= '<input type="hidden" id="member'+counter+'_id" value="" name="member_id[]"';
        newform+='</div>';
        newform+='<div class="form-group "  style="display:flex;justify-content:end; " >';
        newform+='<button type="button" id="removenewform" class="btn btn-sm float-right btn-danger">Remove <span  class="glyphicon glyphicon-minus   iconcss "></span> '
        '</button>';
        newform+='</div>';
        newform+='</div>';
              // newform+='<div style="display:flex;flex-direction:column;align-items:flex-end;">';
              // newform+='<button id="addnewform" type="button" class="btn butn-with-p-icon">Add more Member<span  class="glyphicon glyphicon-plus   iconcss "></span></button>';
              // newform+='</div>';

              $('#newform').append(newform);
              counter++;
            }
            else{
              // alert("Team limit is exceed."); 
              swal(
                'You can add only '+limit+' members',
                '',
                'info'
                );
            }
          });

    // remove row
    $(document).on('click', '#removenewform', function () {
      counter--
      $(this).closest('#newsetFormRow').remove();
    });

    $('.removenewform').on('click', function () {
      memberId = $(this).attr('tobeDel')+',';
      $("#existTeamMemberIdForDelete").val($("#existTeamMemberIdForDelete").val() + memberId);
    // // alert(memberId);
    // $.ajax({
    //   type:"POST",
    //   url:"../ajax/delete_team_member.php",
    //   data:{memberId:memberId},
    //   dataType:'json',
    //   success: function(response){  
    //       // alert(response); 
    //       if (response) { 
    //        // $(".card_row").html(response); 
    //        alert('member deleted successfully.');
    //      }else{
    //       $(".card_row").hide();
    //          // $("#team_name").reset();
    //          $("#newsetFormRow").trigger("reset");
    //        } 

    //      }  

    //    });
    counter-- 
    $(this).closest('#newsetFormRow').remove();
  }); 
</script>


<script type="text/javascript">
  //   $(function () {
  //     $('#my-form').parsley().on('field:validated', function() {
  //       var ok = $('.parsley-error').length === 0;
  //       $('.bs-callout-info').toggleClass('hidden', !ok);
  //       $('.bs-callout-warning').toggleClass('hidden', ok);
  //     })
  //     .on('form:submit', function() {
  //   return false; // Don't submit form for this demo
  // });
  //   });
</script>

<script>

  function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
  }

  function checkEmail(arr) {
      // empty object
      let sizeOfEmail = arr.length;
      for(let i = 0; i < arr.length; i++) {
    //arr[i] = arr[i].trim();
    if(!validateEmail(arr[i])){
      sizeOfEmail--;
    }
  }
//alert(sizeOfEmail);
if(sizeOfEmail == arr.length){
  return false;
}
else{
  return true;
}

}

function checkDuplicate(arr) {
      // empty object
      let map = {};
      let result = false;
      for(let i = 0; i < arr.length; i++) {
        // alert(arr[i]);
         // check if object contains entry with this element as key
         if(map[arr[i]]) {
          result = true;
            // terminate the loop
            break;
          }
         // add entry in object with the element as key
         map[arr[i]] = true;
         $.ajax({
          type:"POST",
          url:"../ajax/check_team_member.php",
          data:{team_email:arr.join(','), challenge_id:<?php echo $tmp['challenge_id'];?>},
          dataType:'json',
          success: function(response){  
            result = response;
          // alert(response); 
         //  if (response) { 
         //   $(".card_row").html(response); 

         // }else{
         //  $(".card_row").hide();
         //     // $("#team_name").reset();
         //     $("#newsetFormRow").trigger("reset");
         //   } 

       }  

     });
       }
       return result;
     }
     $(document).ready(function(){
    // checkDuplicate();
    var arr=[];
   // $(".alert").hide();
  //----------------------------------for Get Started -DOWN
  $(".modal-footer").hide();
  // $("#editForm").hide();

  $("#add_member").hide();
  $("#check_get_started").click(function(){

    if ($('#check_get_started').is(":checked")) {
      $("#get_started").hide();
      $("#add_member").show();
    }else{
      $("#get_started").show();
      $("#add_member").hide();
    }
  });
  //----------------------------------for Get Started -UP

  //----------------------------------for team check -Down
  var team_name=$("#team_name").val();
  $("#team_name").on('input',function(){

  });
  //----------------------------------for team check -Up

  //----------------------------------for Insert Member -DOWN
  var member_name, member_email,team_name,campus_name, challenge_id, team_captain_id, team_type, member_id, existTeamId, prevFile, existTeamMemberIdForDelete, member_email_nature;
  $("#participant_details_form").submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append("team_name", team_name);
    formData.append("campus_name", campus_name);
    formData.append("challenge_id", challenge_id);
    formData.append("team_type", team_type);
    formData.append("existTeamId", existTeamId);
    formData.append("team_captain_id", team_captain_id);
    formData.append("member_name", member_name);
    formData.append("member_email", member_email);
    formData.append("member_id", member_id);
    formData.append("member_email_nature", member_email_nature);
    formData.append("existTeamMemberIdForDelete", existTeamMemberIdForDelete);
    formData.append("prevFile", prevFile);
    $.ajax({
      type:'POST',
      url:"../ajax/insert_team_member.php",
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success:function(data){
        console.log("success");
        console.log(data);
                 // $("#alertmsg").html(data);
                 var json = $.parseJSON(data); 
                 if(json.status == 1){
                  $("#successMsg").html(json.msg);
                  $('.startUpTeamModalClose').trigger('click');
                 //$(".alert").show();
                 swal(
                   json.msg,
                   'Team details added Successfully',
                   'success',

                   ).then(function() {
                    location.reload(); 
                  });
                 }else if(json.status == 3){
                  $("#successMsg").html(json.msg);
                  $('.startUpTeamModalClose').trigger('click');
                 //$(".alert").show();
                 swal(
                   "Please Check once",
                   json.errorMsg,
                   'warning',

                   ).then(function() {
                    location.reload(); 
                  });
                 }
                 else  if(json.status == 2){
                  swal(
                   "Error(s) Found. Please Check once",
                   "",
                   'error',

                   )
                  $("#errorMsgTeam").removeClass("hidden");
                  $("#errorMsgContent").html(json.errorMsg);
                }

              },
              error: function(data){
                console.log("error");
                console.log(data);
                $("#errorMsgTeam").removeClass("hidden");
                $("#errorMsgContent").html("<li>Something went wrong. Please retry after sometime.</li>");
              }
            }); 
  }); 


  $("#editMemberBtn").click(function(){
    $("#editForm").show();
  });
  $("#add_member").click(function(e){
    e.preventDefault();

    for (var i = 2; i <counter; i++) {
    //alert("counter = "+counter+"\nName = "+$("#member"+i+"_name").val()+"\nEmail = "+$("#member"+i+"_email").val());
  }
  team_name= $("#team_name").val();
  campus_name= $("#campus_name").val();
  challenge_id= $("#challenge_id").val();
  team_captain_id= $("#team_captain_id").val();
  prevFile= $("#prevFile").val();
  team_type= $("#team_type").val();
  existTeamId= $("#existTeamId").val();
  existTeamMemberIdForDelete= $("#existTeamMemberIdForDelete").val();
  member_name = $("input[name='member_name[]']").map(function(){return $(this).val();}).get(); 
  member_email = $("input[name='member_email[]']").map(function(){return $(this).val();}).get(); 
  member_id = $("input[name='member_id[]']").map(function(){return $(this).val();}).get(); 
  member_email_nature = $("input[name='member_email_nature[]']").map(function(){return $(this).val();}).get();
  // var emailArray =  Object.values(member_email);
  var member_email_arr = Object.keys(member_email).map((key) => [member_email[key]]);


   //alert(member_email_arr+" "+typeof member_email_arr);
   if(checkEmail(member_email_arr) == true){
     swal(
      'Email Address Not Valid',
      'Team members email should be a valid email address.',
      'error'
      )
     $("#errorMsgTeam").removeClass("hidden");
     $("#errorMsgContent").html('<li>Team members email should be a valid email address.</li>');


   }
   else if(checkDuplicate(member_email_arr) == true){
     swal(
      'Duplicate Entry Found',
      'Team members can not have same email id. Duplicate entry not allowed.',
      'error'
      );
     $("#errorMsgTeam").removeClass("hidden");
     $("#errorMsgContent").html('<li>Team members can not have same email id. Duplicate entry not allowed.</li>');


   }else{
    $("#participant_details_form").trigger('submit');
  }
}); 
});

function readURL(input) {
 var allowedExtensions = 
 /(\.jpg|\.jpeg|\.png|\.gif)$/i;
 var filePath = input.value;
 if (!allowedExtensions.exec(filePath)) {
                //alert('Invalid file type');
                swal(
                 "Invalid file type",
                 "Only Image File Types Are Allowed",
                 'error',

                 )

                fileInput.value = '';
                return false;
              } 
              else{
                if (input.files && input.files[0]) {
                  var reader = new FileReader();

                  reader.onload = function (e) {
            //alert("url('"+e.target.result+"');");
            //$('#blah').attr('src', e.target.result); 
            //" url('"+e.target.result+"'); "
            $('#participant_logo_image').attr("src",e.target.result);   
          }
          reader.readAsDataURL(input.files[0]);
        }
      }
    }

    $("#participant_logo_pencil").click(function(e){
      e.preventDefault();
         //alert("fjdw");
         $("#participant_logo").click();
          //document.frmUpload.txtFakeText.value = document.frmUpload.myFile.value;
          // readURL(this);
        });

    $(document).on("click", '.teamShow', function(){  
     $.ajax({
      type: "POST",
      url: "https://www.sociocharge.com/ajax/showTeamDetails.php",
      data: {challenge_id:<?php echo $tmp['challenge_id'];?>},
      success: function(data)
      {
        setTimeout(function () {
          $('.loading-image-filter').addClass('hidden');
          $(".teamDataDisplay").html(data);                
          $(".teamDataDisplayMob").html(data);
        } , 1000);  

      }
    });
   });


//----------------------------------for Insert Member -UP

$("#toggleBtn").click(function(){
  if ($(this).data("display") == true) {
                        //alert();
                        //$(this).removeClass('active');
                        $(this).html("<i class='ionicons ion-minus-circled' style='font-size: 20px;'></i>&nbsp;&nbsp; Collapse All"); 
                        $(this).data("display",false);
                        $(this).removeClass("btn-success").addClass("btn-danger");
                        $('#accordion .collapse').removeAttr("data-parent");
                        $('#accordion .collapse').collapse('show');
                        $('#accordionMob .collapse').removeAttr("data-parent");
                        $('#accordionMob .collapse').collapse('show');
                      }
                      else {

                        $(this).html("<i class='ionicons ion-plus-circled' style='font-size: 20px;'></i>&nbsp;&nbsp; Expand All");
                        $(this).removeClass("btn-danger").addClass("btn-success");
                        $(this).data("display",true);
                        $('#accordion .collapse').attr("data-parent","#accordion");
                        $('#accordionMob .collapse').attr("data-parent","#accordion");
                        $('#accordion .collapse').collapse('hide');
                        $('#accordionMob .collapse').collapse('hide');
                      }

                      $( ".form-desc-header" ).each(function( index ) {
                        $( this ).trigger("click");

                      });

                    // save last state
                    //$(this).data("close",!$(this).data("close")); 
                  }); 
                </script>
              </body>
              </html>