<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
require_once $strSiteAbsPath."classes/main/ui_products.php";
$objFunctions   = new Functions();
$objUiProducts = new UiProducts();

//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();


if($_SESSION['username']=='')
header("Location: index.php");

if($_REQUEST['uid']!=''){
$uid = $_REQUEST['uid'];  
  if($_REQUEST['f']=='1')
  {
    $bol = $objUsers->addFrnd($uid);
  }
  
$friend = $objUsers->isYourFrnd($uid);

}
else
$uid = $_SESSION['uid'];

$userdetail = $objUsers->getUserDetail($uid);
$totalcont = $objFunctions->sociobyCustomer($uid);

$p=1;
$cmdusr1 = $objUsers->otherNetwork($p);



?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header_ini.php")?>

 <div class="container initiatives-detail">       
        <!-- Middle post start-->
        <div class="col_detail">
              <div class="initiatives_cover" style="background-image: url(https://www.sociocharge.com/img_ini/global_citizen.png);">
                    <div class="image">
                        <figure><img src="<?=$userdetail->image?>" class="img-circle"></figure>
                        <?php if($uid==$_SESSION['uid']){  
                          echo  '<a href="/editprofile.php" class="editProfile"><span class="glyphicon glyphicon-edit" aria-hidden="true"></span></a>'; 
                        }?>
                    </div>
              </div>
            <div class="initiatives_info">
                    <div class="name">
                        <h3><?=$userdetail->cust_name?></h3>
                        

                        <h5><?=$userdetail->profession?></h5>
                    </div>
                    <div class="action">
                        <ul class="list-inline">
                            <li>


                              <?php

                              if($uid!=$_SESSION['uid'])
                              {

                                    if($uid!='' and $uid==$friend->fid and $friend->request_status=='Accepted')
                                        {
                                         ?>
                                            <li><a href="/myinbox.php" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Message</a></li>
                                         <?php }
                                         elseif($uid!='' and $uid==$friend->fid and $friend->request_status=='Requested')
                                         {?>
                                          <li><a href="#" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Friend Request Sent</a></li>
                                         <?php
                                         }
                                          elseif($uid!='' and $uid==$friend->uid and $friend->request_status=='Requested')
                                         {?>
                                          <li><a href="#" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Respond to Friend Request</a></li>
                                         <?php
                                         }
                                         elseif($uid!='' and !$friend)
                                         {?>
                                             <li><a href="/profile.php?uid=<?=$uid?>&f=1" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-random" aria-hidden="true" style="margin-right:5px;"></span> Connect</a></li>
                                         <?php
                                         }
                                   }else

                                   {?>
                                        <ul class="list-inline check-list">
                                            <li> Wallet Balance       <?=$userdetail->wallet_socios?></li>
                                            <li> Giving Points        <?=$userdetail->giving_points?></li>
                                        </ul>
                                  <?php }

                                     ?>
                                   </li>
                        </ul>
                        <ul class="list-inline">
                          <li><h5 class="text-muted m-0 medium-font"><?=$userdetail->tags?></h5></li>
                        </ul>
                        
                    </div>
            </div>

            <div class="detail-col">
                <div class="card description m-b-15 p-0">
                    <h4 class="p-15 socio-share">
                      <span>Purpose</span>
                      <span class="label label-success">Socios Invested <?=$totalcont?> </span>
                    </h4>
                    <div class="p-20">
                        <p><?=$userdetail->my_purpose?></p>
                    </div>
                </div>
                 <div class="card description m-b-15 p-0">
                    <h4 class="p-15 socio-share">About</h4>
                    <div class="p-20">
                        <p><?=$userdetail->description?></p>
                    </div>
                </div>
                <div class="card description m-b-15 p-0">
                    <h4 class="p-20">Passionate for causes</h4>
                    <div class="p-20">
                        <ul class="list-inline check-list">
                        <?php

                                if($userdetail->causes!=''){

                                    $cause = $objFunctions->getCategoryName(trim($userdetail->causes,","));
                                    $c = explode(",",$cause);
                                          foreach($c as $ca){ ?>
                                          <li><?=$ca?></li>
                                          <?php 
                                         }
                      }
                      ?>
                        </ul>
                    </div>
                </div>
                <div class="card description m-b-15 p-0">
                  <h4 class="p-20">Engaged with social organisations</h4>
                  <div class="p-20">
                    <ul class="list-inline listProfile m-b-0">
                        <?=$objFunctions->listCausesbyUser('cause')?>
                    </ul>
                      
                  </div>
                </div>
                <div class="card description m-b-15 p-0">
                    <h4 class="p-20">Engaged with brands</h4>
                    <div class="p-20">
                        <ul class="list-inline listProfile m-b-0">
                            <?=$objFunctions->listCausesbyUser('brand')?>
                        </ul>
                        
                    </div>
                </div>
            </div>
              

               

               
        </div>
        <!-- Middle post end-->



                 <!-- Left widget start -->
                 <div class="col_widget">
                    <!-- Initiatives start -->
                                <div class="card m-b-15">
                                    <div class="initiatives carousel slide" id="carousel-example-generic" data-ride="carousel">
                                        <h4 class="p-20">
                                            <span>Initiatives</span>
                                            <p class="controls m-b-0">
                                            <!-- Controls -->
                                            <a href="#carousel-example-generic" role="button" data-slide="prev">
                                                <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a href="#carousel-example-generic" role="button" data-slide="next">
                                                <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                            </p>
                                        </h4>
                                        <!-- Wrapper for slides -->
                                        <div class="carousel-inner" role="listbox">
                                         <?=$objUiProducts->listCampIni($camp->id,'me')?>   
                                        </div>
                                        <button type="button" class="btn btn-link btn-block view_more" onClick="location.href='/initiatives'">Discover & Join Initiatives</button>
                                    </div>            
                                </div>
                  <!-- Initiatives end -->


                  <!-- more people List Start -->
                                  <div class="card list_widget m-b-15">
                                    <h4 class="p-20">Find people & their purpose</h4>
                                    <ul class="list-unstyled people_list m-l-0 m-b-0 p-10">
                                      <?php $objUiUsers->otherNetwork($cmdusr1)?>
                                    </ul>
                                    <a href="/my-friends.php" class="btn btn-link btn-block view_more">Explore More</a>
                                  </div>
                  <!-- more people List End -->
                  </div>
                  <!-- Right widget end -->


      </div>
  </div>





    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>    
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/less.min.js" ></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.touchSwipe.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/theia-sticky-sidebar.js"></script>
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
                $('.col_widget, .col_post, .detail-col .left-col, .detail-col .right-col')
                    .theiaStickySidebar({
                        additionalMarginTop:90,
                        additionalMarginBottom:15
                    });
            });
      // Initiatives Carousel
      $('.carousel').carousel({
        interval:false
      });
      $(".carousel").swipe({
        swipe: function(event, direction, distance, duration, fingerCount, fingerData) {
          if (direction == 'left') $(this).carousel('next');
          if (direction == 'right') $(this).carousel('prev');
        },
        allowPageScroll:"vertical"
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
    </script>
    <?php include("footer.php")?>
  </body>
</html>