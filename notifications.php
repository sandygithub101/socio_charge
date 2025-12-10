<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
$n=10;
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();

if($_REQUEST['accept']=='1' or $_REQUEST['reject']=='1')
{
	$objUsers->updFrnd($_REQUEST);
}
if($_SESSION['username']=='')
header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
// var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
    <!-- added by hemant, as there was error can not find $ -->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<?php include("header_ini.php")?>


<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Notifications</li>
                </ul>
            </div>
        </div>
    </div>
</section>


<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                   <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <input type="hidden" name="postno" id="postno" value="1">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20" id="notificationData">
                    <?php #$objUiUsers->notifications();?> 
                    </div>
                    <!-- <div id="notFound" class="card hidden-xs">
                                <div class="p-20 m-b-20 text-center">
                                    You do not have any notification yet.
                                </div>
                            </div> -->
                     <h3 id="notFound" style="text-align:center; font-size:12px; color:#ccc;" class="hidden">You do not have any notification yet.</h3>
                         <h4 style="text-align:center; font-size:12px; color:#ccc;"><a id="clickmore" style="color:#33cc00" href="javascript:;">View more notifications</a></h4>
                        <h4 style="text-align:center; font-size:12px; color:#ccc;"><a style="color:#33cc00" href="https://www.sociocharge.com/welcome.php"><i class="glyphicon glyphicon-arrow-left"></i> Back to home</a></h4>
                </div>
            </div>
        </div>
    </div>
</section>
<!--<footer>
    <div class="container-fluid dark-grey-bg">
        <div class="container footer-link">
            <div class="col-md-3 col-sm-3"><img src="img/footer-logo.svg"></div>
            <div class="col-md-3 col-sm-3 address">
                <p class="m-b-0">409, Tara Nagar, Dwarka,<br>
                    New Delhi - 110078</p>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 contact-info">
                    <li>Phone: <a href="tel:+91 99532 79997">+91 99532 79997</a></li>
                    <li>Email : <a href="mailto:info@sociocharge.com">info@sociocharge.com</a></li>
                </ul>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 link">
                    <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact us</a></li>
                    <li><a href="faqs.html">FAQs</a></li>
                    <li><a href="concept-case-studies.html">Concept Case Studies</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container-fluid darker-grey-bg">
        <div class="container footer-bottom">
            <div class="col-md-6 col-sm-6"><p class="m-b-0 copyright">Copyrights ©sociocharge 2018</p></div>
            <div class="col-md-6 col-sm-6">
                <ul class="list-inline social m-b-0 p-b-0">
                    <li><a href="#"><i class="icon i-facebook"></i></a></li>
                    <li><a href="#"><i class="icon i-twitter"></i></a></li>
                    <li><a href="#"><i class="icon i-google-plus"></i></a></li>
                    <li><a href="#"><i class="icon i-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>-->

<?php include("footer.php")?>
<script>
    $(document).ready(function(){
        $(".notification-list").click(function(){
            $(this).addClass('alert-default');
        });

        $.ajax({
                url: 'ajax/userNotification.php?nn=1&mn=<?php echo $n;?>',
                type: 'POST',
                success: function (data) {
                    if(data == 2){
                        $("#notFound").removeClass('hidden');
                        $("#clickmore").hide();
                    }else{
                        $("#notificationData").append(data); 
                        $("#notFound").addClass('hidden');
                        $("#clickmore").show();   
                    }
                },
                cache: false,
                contentType: false,
                processData: false
            });

        $(document).on("click", '#clickmore', function(){ 
        var pn = $("#postno").val(); 
        // var cmnt = $("#shareid"+id).val(); 
        nn = parseInt(pn)+1;
        $("#postno").val(nn);
        //alert(pn+" tess "+nn);
        $.ajax({
            url: 'ajax/userNotification.php?nn='+nn+'&mn=<?=$n?>',
            type: 'POST',
            success: function (data) {
                // alert(data);
                 if(data == 2){
                        $("#notFound").removeClass('hidden');
                        $("#clickmore").hide();
                    }else{
                        $("#notificationData").append(data);    
                        $("#notFound").addClass('hidden');
                        $("#clickmore").show();
                    }
                //$("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 

    });
</script>
</body>
</html>