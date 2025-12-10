<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$page='chat';

if($_SESSION['username']=='')
header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>::Sociocharge::</title>

    <!-- Style -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/chat-app-page.css" rel="stylesheet">
    <link href="css/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link href="css/default.css" rel="stylesheet">
    <link href="css/account.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script language="javascript" src="//code.jquery.com/jquery-1.8.3.js"></script>
<!--<script type="text/javascript" src="js/chat.js"></script>-->
 <script type="text/javascript">
	$(document).ready(function () {
	$(".userchat").click(function(e){
		id = $(this).attr('title');
		var dataString = 'id='+id;
		 var id = $(this).attr('title');
		 
		 $("#"+id).addClass('active');
		$.ajax({
		type: "POST",
		url: "/chatdata.php",
		data: dataString,
		success: function(data){
			alert(data);
			//$('#loading-image').hide();
			$("#chat-content").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	$("#keyword").on("keypress", function(e){
		 if (e.keyCode == 13) {
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  keyword = $("#keyword").val();
			$('.loader').show();
			var dataString = 'cids='+cids+'&ctype=brand&keyword='+keyword;
			//alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('.loader').hide();
			$("#causes").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		 }
		
		
	});
	
 });
 
 

 
</script>
</head>
<body>
<?php include("header.php")?>


<div class="container-fluid light-grey-bg p-b-30 p-t-30">
        <!-- ============================================================== -->
        <!-- box -->
        <!-- ============================================================== -->
        <div class="row">
          <div class="container">
          <!-- Column -->
            <div class="card">
              <div class="card-body p-20">
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <div class="row">
                  <div class="col-md-4">
                      
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                    <div class="col-md-8 col-sm-8 col-xs-8 h5 medium-font m-t-0">Messaging</div>
                                    <div class="col-md-4 col-sm-4 col-xs-4 text-right h5 m-t-0">
                                        <ul class="list-inline m-b-0">
                                            <li><a href="#" id="start-chat-new"><i class="icon add-user"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                        </div>
                        <div class="col-lg-12 m-b-15">
                            <input class="form-control" type="text" placeholder="Search Contact">
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="chat-list">
                          <ul class="chat-list-wrap mt-3 list-unstyled">
                          <div id="slimtest">
                                  <li>
                                    <div class="chat-body">
                                    <?php $objUiUsers->inboxFrnds()?>
                                       <!-- <a href="javascript:void(0)">
                                            <div class="chat-data active"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Peter Wyatt</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                              <div class="unread">5</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Vivian Rox</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status offline"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Mr. Danielle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">3</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Suzi Cole</span> <span class="time block truncate txt-grey">Neque porro quisquam est..</span></div>
                                              <div class="status online"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Frank Handricks</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">8</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Mitch Blue</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">1</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Jason Rudd</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status away"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Michelle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Peter Wyatt</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                              <div class="unread">5</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Vivian Rox</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status offline"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Mr. Danielle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">3</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Suzi Cole</span> <span class="time block truncate txt-grey">Neque porro quisquam est..</span></div>
                                              <div class="status online"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-2.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Frank Handricks</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">8</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-1.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Mitch Blue</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                                <div class="unread">1</div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-3.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Jason Rudd</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status away"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <div class="chat-data"> <img class="user-img img-circle" src="img/user-4.jpg" alt="user">
                                              <div class="user-data"> <span class="name block capitalize-font">Michelle</span> <span class="time block truncate txt-grey">Neque porro quisquam est.</span></div>
                                              <div class="status online"></div>
                                              <div class="clearfix"></div>
                                            </div>
                                        </a>-->
                                      </div>
                                  </li>
                                </div>
                        </ul>
                      </div>
                      <div class="clearfix"></div>
                  </div>
                  <div  id="chat-content">
                  
                  </div>
                </div>
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
              </div>
            </div>
          <!-- Column -->
          </div>
        </div>
        <!-- Column -->
      </div>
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
</body>
</html>