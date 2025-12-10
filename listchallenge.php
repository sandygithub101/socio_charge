<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php"; 

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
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
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge: Global Impact Network, Sustainable Development Goals (SDGs)</title>
    <style>
      .loading-screen{position:fixed;top:0;left:0;width:100%;height:100vh;background-color:#f5f5f5;display:flex;align-items:center;justify-content:center;text-align:center;z-index:99999;}
      .loading-logo{width:250px;}
      .loading-bar{width:130px;height:2px;background:#cfcfcf;position:relative;overflow:hidden;margin:30px auto 0;}
      .loading-bar::before{content:'';width:68px;height:2px;background:#33cc00;position:absolute;left:-34px;animation:bluebar 1.5s infinite ease;}
      @keyframes bluebar{50%{left:96px;}}   

      .int_img_challenge{width: 70px;height: 70px;position: absolute;bottom: -38px;left: 13px;border-radius: 60px;box-shadow:0 -3px 3px rgba(0, 0, 0, 0.3);}  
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
        color: #666565; 
      }

      .listing_archive .article figure { 
        height: 180px!important;
      }

      .listing_archive .article figure > img {
        height: 180px!important; 
      }
      .listing_archive .article figure img{
        height: 100%;
      }
      .listing_archive .article {
        border-top: 8px solid #c4c4c4!important;
        border-bottom: 8px solid #c4c4c4!important;
        border-radius: 10px!important;
      }

      .col_listing h1 {
        color: #30c200;
        font-weight: bold;
      }
      .sub-header { 
        background-color: #edf2f6!important;
      }
      .sub-header .inner-breadcrumb > li + li::before {
        color: #768086!important;
      }

      .button {
        background-color: #4CAF50; /* Green */
        border: none;
        color: white;
        padding: 16px 32px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px;
        transition-duration: 0.4s;
        cursor: pointer;
      }

      .nav-pills > li > a{
        text-decoration: none;
        color: #768086!important;
        background-color: #edf2f6!important;
        transition-duration: 0.4s!important;
        border: 1px solid #768086!important;
        border-radius: 50px!important;
        cursor: pointer!important;
      } 

      .nav > li > a:hover {
        text-decoration: none;
        border: none!important;
        background-color: #4CAF50!important;
        color: white!important;
        border-radius: 50px!important;
      }

      .nav > li > .active {
        text-decoration: none;
        border: none!important;
        background-color: #4CAF50!important;
        color: white!important;
        border-radius: 50px!important;
      }
      @media screen and (max-width: 480px) {
        .nav-pills-hide{
          display: none!important;
        }
      } 

      @media screen and (min-width: 480px) {
        .filter-stage{
          display: none!important;
        }
      } 
      .listing_archive .article figure figcaption {
        padding-left: 90px!important;
      } 

      .list-unstyled{
        height: 250px;
overflow-y: auto;
      }
    </style>
    <!-- Less Css -->
    <link rel="stylesheet/less" type="text/css" href="less/styles.less" />
    <link href="css/default.css" rel="stylesheet">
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
   <section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
      <div class="row">
        <div class="container">
          <ul class="list-inline inner-breadcrumb text-dark breadcrumb m-b-5 p-0">
            <li><a href="<?=$strSiteUrl?>" style="text-decoration: none; color: #768086!important;">Sociocharge</a></li>
            <li><a href="<?=$strSiteUrl."challenges.php"?>" style="text-decoration: none;color: #768086!important;">Challenges</a></li>
            <li style="color: #000;">Explore Challenges</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Mobile filter -->
  <a href="javascript:void()" class="filter_m"><i class="i"></i></a>
  <div class="container listing">
    <!-- Left widget start -->
    <div class="col_widget">
      <!-- Brands Making Impact List Start -->
      <div class="card list_widget m-b-15 filter-stage">
        <h4 class="p-20">Filter by<span style="font-size: 20px;color: #000;"><p>Stage</span></h4>
          <div class="p-20 p-b-10">
            <ul class="list-unstyled m-l-0 locations_filter">
              <li>
                <h6>All</h6>
                <label class="switch">	
                  <input type="radio" class="stage_filter" id="all" data="all" name="stage_filter" value="All">
                  <span class="slider round"></span>
                </label>
              </li>
              <li>
                <h6>Yet To Be Open</h6>
                <label class="switch">	
                  <input type="radio" class="stage_filter" id="yet_to_be_open" data="yet_to_be_open" name="stage_filter" value="yet_to_be_open">
                  <span class="slider round"></span>
                </label>
              </li>

              <li>
                <h6>Open</h6>
                <label class="switch">  
                  <input type="radio" class="stage_filter" id="open" data="open" name="open" value="open">
                  <span class="slider round"></span>
                </label>
              </li>
              <li>
                <h6>Registration Closed</h6>
                <label class="switch">	
                  <input type="radio" class="stage_filter" id="registration_closed" data="registration_closed" name="stage_filter" value="registration_closed">
                  <span class="slider round"></span>
                </label>
              </li>
              <li>
                <h6>Ongoing</h6>
                <label class="switch">	
                  <input class="stage_filter" id="ongoing" data="ongoing" type="radio" name="stage_filter" value="ongoing">
                  <span class="slider round"></span>
                </label>
              </li>
              <li>
                <h6>Closed</h6>
                <label class="switch">  
                  <input class="stage_filter" id="closed" data="closed" type="radio" name="stage_filter" value="closed">
                  <span class="slider round"></span>
                </label>
              </li>
              <li>
                <h6>Awarded</h6>
                <label class="switch">  
                  <input class="stage_filter" id="awarded" data="awarded" type="radio" name="stage_filter" value="closed">
                  <span class="slider round"></span>
                </label>
              </li>
            </ul>
          </div>
        </div>
        <!-- Brands Making Impact List End -->

        <!-- second filter start -->
        <div class="card list_widget m-b-15">
          <h4 class="p-20">Filter by<span style="font-size: 20px;color: #000;"><p>Skill</span></h4>
            <div class="p-20 p-b-10">
              <ul class="list-unstyled m-l-0 locations_filter">
                <?php
                $objFunctions->getAllCategoryFilter('skill');
                ?>
                <!-- <li>
                  <h6>Technology</h6>
                  <label class="switch">  
                    <input type="radio" class="location" name="locations" value="Refresh">
                    <span class="slider round"></span>
                  </label>
                </li>
                <li>
                  <h6>Branding</h6>
                  <label class="switch">  
                    <input type="radio" class="location" name="locations" value="Global">
                    <span class="slider round"></span>
                  </label>
                </li>
                <li>
                  <h6>Marketing</h6>
                  <label class="switch">  
                    <input type="radio" name="locations" value="National">
                    <span class="slider round"></span>
                  </label>
                </li>
                <li>
                  <h6>Manufacturing</h6>
                  <label class="switch">  
                    <input type="radio" name="locations" value="Local">
                    <span class="slider round"></span>
                  </label>
                </li> -->
              </ul>
            </div>
          </div>
          <!-- second filter end-->

          <!-- third filter start -->
          <div class="card list_widget m-b-15">
            <h4 class="p-20">Filter by<span style="font-size: 20px;color: #000;"><p>Industry</span></h4>
              <div class="p-20 p-b-10">
                <ul class="list-unstyled m-l-0 locations_filter">
                  <?php
                  $objFunctions->getAllCategoryFilter('brand');
                  ?>
                  <!-- <li>
                    <h6>Automotive</h6>
                    <label class="switch">  
                      <input type="radio" class="location" name="locations" value="Refresh">
                      <span class="slider round"></span>
                    </label>
                  </li>
                  <li>
                    <h6>Education</h6>
                    <label class="switch">  
                      <input type="radio" class="location" name="locations" value="Global">
                      <span class="slider round"></span>
                    </label>
                  </li>
                  <li>
                    <h6>Electronics</h6>
                    <label class="switch">  
                      <input type="radio" name="locations" value="National">
                      <span class="slider round"></span>
                    </label>
                  </li>
                  <li>
                    <h6>FMCG</h6>
                    <label class="switch">  
                      <input type="radio" name="locations" value="Local">
                      <span class="slider round"></span>
                    </label>
                  </li> -->
                </ul>
              </div>
            </div>
            <!-- third filter end-->
            <!--  -->
            <div class="card list_widget m-b-15">
              <h4 class="p-20">SDGs</h4>
              <ul class="list-unstyled sdgs_filter p-20 m-b-0 m-l-0">
                <?php for($i=1;$i<=17;$i++){?>
                  <li>
                    <div class="checkbox">
                      <label>
                        <input type="checkbox" value="<?=$i?>" class="sdgcheck">
                        <figure>
                          <img src="img_ini/SDGs/<?=$i?>.png">
                        </figure>
                      </label>
                    </div>
                  </li>
                <?php }?>
              </ul>
            </div>
          </div>
          <!-- Left widget end -->
          <!-- Middle post start-->
          <div class="col_listing"> 
            <ul class="listing_sort list-inline" style=" padding-bottom: 0px !important; ">
              <li><h1>CHALLENGES</h1></li>
              <li>
               <!-- <div class="form-horizontal">
                  <div class="form-group m-b-0">
                    <label for="inputEmail3" class="col-sm-5 control-label hidden-xs">Sort by:</label>
                    <div class="col-sm-7">
                      <select id="sorting" class="form-control">
                        <option value="">Select</option>
                        <option value="id desc">Recent</option>
                          </select>
                        </div>
                      </div>
                    </div>-->
                  </li>
                </ul>
                <div class="container">
                  <div class="row nav-pills-hide m-b-30">
                    <ul class="nav nav-pills">
                      <li class="m-r-5"><a href="#" class="stage_filter" id="all" data="all">All</a></li>
                      <li class="m-r-5"><a href="#" class="stage_filter" id="yet_to_be_open" data="yet_to_be_open">Yet to be open</a></li>
                      <li class="m-r-5"><a href="#" class="stage_filter" id="open" data="open">Open</a></li>
                      <li class="m-r-5"><a href="#" class="stage_filter" id="registration_closed" data="registration_closed">Registration closed</a></li>
                      <li class="m-r-5"><a href="#" class="stage_filter" id="ongoing" data="ongoing">Ongoing</a></li>
                      <li class="m-r-5"><a href="#" class="stage_filter" id="closed" data="closed">Closed</a></li>
                      <li class=""><a href="#" class="stage_filter" id="awarded" data="awarded">Awarded</a></li>
                    </ul>
                  </div>
                </div>
                <div class="listing_archive" id="listinitiatives">
                  <?=$objUiProducts->listChallenge($tmp)?>

                </div>
              </div>
              <!-- Middle post end-->
            </div>
            <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->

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
  <script>
    // Post Image Upload
    function readURL(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
          $('#blah').attr('src', e.target.result);
        }
        
        reader.readAsDataURL(input.files[0]);
      }
    }
    $("#imgInp").change(function() {
      readURL(this);
    });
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
    // Locations filter
    $(document).ready(function() {
      $("input[name$='locations']").click(function() {
        var test = $(this).val();
        $("div.national_filter").hide();
        $("div.local_filter").hide();
        $("#locations-" + test).show();
      });
    });
var stage_filter='';
    $(document).ready(function(){ 
       function myfunction(stage_filter=''){ 
         var values = []; 
                  var sorting = $("#sorting").val();
                  $('.sdgcheck:checked').each(function() 
                  {
                    //if(values.indexOf($(this).val()) === -1){
                      values.push($(this).val());
                    // }
                  });
                    var categories_val = []; 
                  $('.categories:checked').each(function(){
                    categories_val.push($(this).val());
                  });

                  var categories_industry_val = []; 
                  $('.categories_industry:checked').each(function(){
                    categories_industry_val.push($(this).val());
                  }); 
          // $('input[name="name_of_your_radiobutton"]:checked').val();
          if(sorting=='id desc') srt = " order by reg_open_date desc";
          else srt = " order by reg_open_date desc";
          
          var dataString = 'stage_filter='+stage_filter+'&srt='+srt+'&categories_industry='+categories_industry_val+'&categories='+categories_val+'&sdg='+values+'&ctype=challenge';
         // alert(dataString);
                  $.ajax({
                      type: "POST",
                      url: "listchal.php",
                      data: dataString,
                      success: function(data)
                      {
                      //  alert(data);
                        $("#listinitiatives").html(data);

                      }
                      });
      }

      $("#awarded").click(function() { 
        alert('asdsa');
      });

      $( ".stage_filter" ).click(function() { 
        stage_filter = $(this).attr('data');
        myfunction(stage_filter);
      });
      $('.sdgcheck, .categories, .categories_industry, #sorting').change(function(e){
                  // alert("test123"); 
                  myfunction();
                });

    });
  </script>
</body>
</html>