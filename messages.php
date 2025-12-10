<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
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
$mid = $_REQUEST['mid'];
//$uid = $_REQUEST['uid'];
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>


<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <div class="col-md-3">
                <div class="card m-b-15">
                   <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                    <div id="msgs">
                    <?php $objUiUsers->messages($mid);?>
                    </div>
                        <div class="reply-msg">
                                                    <form name="frmneed" method="post">
                                                    <input type="hidden" id="mid" name="mid" value="<?=$mid?>" />
                                                        <div class="form-group">
                                                            <label>Reply :</label>
                                                            <textarea class="form-control" rows="2" name="msg" id="msg"></textarea>
                                                        </div>
                                                        <a type="submit" class="btn btn-success submit-request" title="<?=$row->id."-".$row->uid?>">Submit</a>
                                                    </form>
                                                </div>
                        <!--<h4 class="medium-font text-center">coming soon!</h4>
                        <div class="alert alert-info" role="alert">
                            You have received freind request form Sandy Singh
                            <ul class="list-inline pull-right">
                                <li class="p-0"><a href="#" class="btn btn-primary btn-xs" data-dismiss="alert" aria-label="Close">View Profile</a></li>
                                <li class="p-0"><a href="#" class="btn btn-success btn-xs" data-dismiss="alert" aria-label="Close">Accept</a></li>
                                <li class="p-0"><a href="#" class="btn btn-danger btn-xs" data-dismiss="alert" aria-label="Close">Ignore</a></li>
                            </ul>
                        </div>
                        <div class="alert alert-warning notification-list">
                            <strong>SCO</strong> Supported by you recived fund
                        </div>
                        <div class="alert alert-success notification-list">
                            you have new request for product to be given free (<a href="#" class="alert-link">Clicking</a> on it should lead to products uploaded section)
                        </div>
                        <div class="alert alert-success notification-list">
                            you request for product to get it free is accepted by Rahul Singh (<a href="#" class="alert-link">Clicking</a> on it should lead to products requested)
                        </div>-->
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>
<footer>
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
</footer>

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/script.js"></script>
<script>
    $(document).ready(function(){
        $(".notification-list").click(function(){
            $(this).addClass('alert-default');
        });
		var refreshId = setInterval(function() {
      $("#msgs").load('reqmsg.php?mid=<?=$_REQUEST['mid']?>&reply=1');
   }, 5000);
		
		$(".submit-request").click(function(){
        var mid = $("#mid").val();
		var msg = $("#msg").val();
		if(msg==''){ alert("Kindly write some message"); return false;}
		//alert(pid+" "+uid);
		$.ajax({
			type: "GET",
			url: "/reqmsg.php",
			data:"mid="+mid+"&msg="+msg+"&reply=1",
			success: function(data){
				$("#msg").val('');
					$('#msgs').html(data);
			}
		});
			
        });
    });
</script>
</body>
</html>