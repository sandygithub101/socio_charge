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
<?php include("head.php")?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<body class="light-grey-bg">
<?php include("header.php")?>
<!--<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Messaging</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Messaging</h3>
            </div>
        </div>
    </div>
</section>-->
<div class="container app">
      <div class="row app-one">
        <div class="col-sm-4 side">
          <div class="side-one">
            <div class="row chat-heading">
              <div class="heading-avatar">
                <img src="https://bootdey.com/img/Content/avatar/avatar1.png">
              </div>
              <div class="chat_heading_div">
                  <div class="heading-compose pull-right">
                    <i class="glyphicon glyphicon-comment" aria-hidden="true"></i>
                  </div>
              </div>
            </div>

            <div class="row searchBox">
              <div class="col-sm-12 searchBox-inner">              
                <div class="form-group has-feedback m-b-0">
                  <input id="searchText" type="text" class="form-control" name="searchText" placeholder="Search">
                </div>
              </div>
            </div>

            <div class="row sideBar">
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar2.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>

              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar3.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar4.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar5.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar6.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar7.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar8.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar1.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar2.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar3.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar4.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar5.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar6.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
            </div>
          </div>

          <div class="side-two">
            <div class="row newMessage-heading">
              <div class="row newMessage-main">
                <div class="col-sm-1 col-xs-1 newMessage-back">
                  <i class="glyphicon glyphicon-chevron-left" aria-hidden="true"></i>
                </div>
                <div class="col-sm-11 col-xs-11 newMessage-title">
                  New Chat
                </div>
              </div>
            </div>

            <div class="row composeBox">
              <div class="col-sm-12 composeBox-inner">
                <div class="form-group has-feedback m-b-0">
                  <input id="composeText" type="text" class="form-control" name="searchText" placeholder="Search People">
                </div>
              </div>
            </div>
            <div class="row compose-sideBar">
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar2.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>

              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar3.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar4.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar5.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar6.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar7.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar8.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar1.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar2.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar3.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar4.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar5.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
              <div class="row sideBar-body">
                <div class="sideBar-avatar">
                  <img src="https://bootdey.com/img/Content/avatar/avatar6.png">
                </div>
                <div class="sideBar-main">
                    <div class="sideBar-name">
                      <span class="name-meta">John Doe
                    </span>
                    </div>
                    <div class="sideBar-time">
                      <span class="time-meta pull-right">18:18
                    </span>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-8 conversation"  id="conversationm">
          <div class="row chat-heading disabled">
            <a class="hidden-sm hidden-md hidden-lg chat-back"><i class="glyphicon glyphicon-chevron-left" aria-hidden="true"></i></a>
            <div class="heading-avatar">
              <img src="https://bootdey.com/img/Content/avatar/avatar6.png">
            </div>
            <div class="chat_heading_div_new">
                <div class="heading-name pull-left">
                  <a class="heading-name-meta">John Doe</a>
                  <span class="heading-online">Online</span>
                </div>
            </div>
          </div>
          <div class="row new_message">
            <h1 class="text-center"><i class="icon chat-start-icon m-b-15"></i><br> Select User to Start Chat</h1>
          </div>
          <div class="row message" id="conversation">
            <div class="row message-previous">
              <div class="col-sm-12 previous">
                <a onclick="previous(this)" id="ankitjain28" name="20">
                Show Previous Message!
                </a>
              </div>
            </div>

            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-receiver">
                <div class="receiver">
                  <div class="message-text">
                   Hi, what are you doing?!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
            <div class="row message-body">
              <div class="col-sm-12 message-main-sender">
                <div class="sender">
                  <div class="message-text">
                    I am doing nothing man!
                  </div>
                  <span class="message-time pull-right">
                    Sun
                  </span>
                </div>
              </div>
            </div>
              
          </div>
            
            

          <div class="row reply">
            <div class="reply-main">
              <textarea class="form-control" rows="1" id="comment" disabled></textarea>
            </div>
            <div class="reply-send">
              <a href="javascript:void(0)" class="disabled"><i class="glyphicon glyphicon-send" aria-hidden="true"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/script.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
	$(".userchat").click(function(e){
		id = $(this).attr('title');
		var dataString = 'id='+id;
		 var id = $(this).attr('title');
		 
		 $("#"+id).addClass('active');
		$.ajax({
		type: "POST",
		url: "/chat.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('#loading-image').hide();
			$("#chat-content").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
        
        $(".m-chat").show();
        $("body").addClass('chat');
		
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
    
    
<style>
html,body{height:100%;/*width:100%;*/overflow:hidden;padding:0;margin:0;box-sizing:border-box;}
body{/*background:url("http://shurl.esy.es/y") no-repeat fixed center;background-size:cover;*/background-color: #edf2f6;}
.fa-2x{font-size:0.9em;}
.app{position:relative;overflow:hidden;top:19px;height:calc(100% - 100px);margin:auto;padding:0;box-shadow:0 1px 1px 0 rgba(0, 0, 0, .06), 0 2px 5px 0 rgba(0, 0, 0, .2);}
.app:after{content: '';height: 127px;position: fixed;top:8px;left:0;width: 100%;z-index: -1;background-color:#33cc00;}
.app-one{background-color:#f7f7f7;height:100%;overflow:hidden;margin:0;padding:0;box-shadow:0 1px 1px 0 rgba(0, 0, 0, .06), 0 2px 5px 0 rgba(0, 0, 0, .2);}
.side{padding:0;margin:0;height:100%;}
.side-one{padding:0;margin:0;height:100%;width:100%;z-index:1;position:relative;display:block;top:0;}
.side-two{padding:0;margin:0;height:100%;width:100%;z-index:2;position:relative;top:-100%;left:-100%;-webkit-transition:left 0.3s ease;transition:left 0.3s ease;}
.chat-heading{padding:10px 16px 10px 15px;margin:0;height:60px;width:100%;background-color:#eee;z-index:1000;display: flex;}
.chat-heading.disabled{opacity:0;cursor: not-allowed;}
.chat-heading .heading-avatar{padding:0;cursor:pointer;width:40px;}
.chat-heading .heading-avatar img{border-radius:50%;height:40px;width:40px;display:block;}
.heading-name{padding:0 !important;cursor:pointer;}
.heading-name-meta{font-weight:700;font-size:20px;padding:5px;padding-bottom:0;text-align:left;text-overflow:ellipsis;white-space:nowrap;color:#000;display:inline-block;}
.heading-name-meta:hover{color: black;}
.chat-back{color:white;display:flex;align-items: center;width: 30px;}
.heading-online{display:none;padding:0 5px;font-size:12px;color:#93918f;}
.heading-compose{padding:0;}
.heading-compose i{text-align:center;padding:10px;color:#93918f;cursor:pointer;font-size:20px;}
.heading-compose i:hover{color:#0fb542}
.chat-heading .chat_heading_div,.chat-heading .chat_heading_div_new{width:calc(100% - 50px)}
.heading-dot{padding:0;margin-left:10px;}
.heading-dot i{text-align:right;padding:10px;color:#93918f;cursor:pointer;font-size:20px;}
.heading-dot i:hover{color:#0fb542}
.searchBox{padding:0 !important;margin:0 !important;height:55px;width:100%;}
.searchBox-inner{height:100%;width:100%;padding:10px !important;background-color:#fbfbfb;}
.searchBox-inner input:focus{outline:none;border:none;box-shadow:none;background-color:#eee;}
.sideBar{padding:0 !important;margin:0 !important;background-color:#fff;overflow-y:auto;border:1px solid #f7f7f7;height:calc(100% - 115px);}
.sideBar-body{position:relative;padding:10px !important;border-bottom:1px solid #f7f7f7;margin:0 !important;cursor:pointer; display: flex;}
.sideBar-body:hover{background-color:#f2f2f2;}
.sideBar-avatar{text-align:center;padding:0 !important; width:auto;}
.sideBar-avatar img{border-radius:50%;height:50px;width:50px;}
.sideBar-main{padding:0 !important; width:calc(100% - 50px); display: flex;}
.sideBar-main .row{padding:0 !important;margin:0 !important;}
.sideBar-name{padding:0 10px; width: 100%; display: flex; align-items: center;}
.name-meta{font-size:100%;padding:1% !important;text-align:left;text-overflow:ellipsis;white-space:nowrap;color:#000;}
.sideBar-time{padding:0 10px; width: auto; display: flex; align-items: center;}
.time-meta{text-align:right;font-size:12px;padding:1% !important;color:rgba(0, 0, 0, .4);vertical-align:baseline;}
.newMessage{padding:0 !important;margin:0 !important;height:100%;position:relative;left:-100%;}
.newMessage-heading{padding:0 16px 10px 0 !important;margin:0 !important;height:60px;width:100%;background-color:#0fb542;z-index:1001;}
.newMessage-main{padding:10px 16px 0 15px !important;margin:0 !important;height:60px;/*margin-top:30px !important;*/width:100%;z-index:1001;color:#fff;}
.newMessage-title{font-size:18px;font-weight:700;padding:10px 5px !important;}
.newMessage-back{text-align:center;vertical-align:baseline;padding:12px 5px !important;display:block;cursor:pointer;}
.newMessage-back i{margin:auto !important;}
.composeBox{padding:0 !important;margin:0 !important;height:55px;width:100%;}
.composeBox-inner{height:100%;width:100%;padding:10px !important;background-color:#fbfbfb;}
.composeBox-inner input:focus{outline:none;border:none;box-shadow:none;}
.compose-sideBar{padding:0 !important;margin:0 !important;background-color:#fff;overflow-y:auto;border:1px solid #f7f7f7;height:calc(100% - 114px);}
.conversation{padding:0 !important;margin:0 !important;height:100%;border-left:1px solid rgba(0, 0, 0, .08);}
.message{padding:0 !important;margin:0 !important;background:url("img/background.png") repeat fixed center;/*background-size:cover;*/overflow-y:auto;border:1px solid #f7f7f7;height:calc(100% - 120px);background-color:#eae4dd;}
.new_message{padding:0 !important;margin:0 !important;background:url("img/background.png") repeat fixed center;/*background-size:cover;*/overflow-y:auto;border:1px solid #f7f7f7;height:calc(100% - 120px);background-color:#eae4dd;position: absolute; z-index: 9; display: flex; align-items: center; justify-content: center;width: 100%;}
.new_message>h1{font-size:24px;font-weight: 600; color: #adadad;}
.new_message .chat-start-icon {width: 120px;height: 120px;}
.message-previous{margin:0 !important;padding:0 !important;height:auto;width:100%;}
.previous{font-size:15px;text-align:center;padding:10px !important;cursor:pointer;}
.previous a{text-decoration:none;font-weight:700;}
.message-body{margin:0 0 10px!important;padding:0 !important;width:auto;height:auto;}
.message-main-receiver{max-width:60%;}
.message-main-sender{padding:3px 20px !important;margin-left:40% !important;max-width:60%;}
.message-text{margin:0 !important;padding:5px !important;word-wrap:break-word;font-size:14px;padding-bottom:0 !important;line-height:16px;}
.message-time{margin:0 !important;margin-left:50px !important;font-size:12px;text-align:right;color:#9a9a9a;}
.receiver{width:auto !important;padding:4px 10px 7px !important;border-radius:10px 10px 10px 0;background:white;font-size:12px;word-wrap:break-word;display:inline-block;box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.2);}
.sender{float:right;width:auto !important;background:#dcf8c6;border-radius:10px 10px 0 10px;padding:4px 10px 7px !important;font-size:12px;display:inline-block;word-wrap:break-word;box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.2);}
.reply{height:60px;width:100%;background-color:#f5f1ee;padding:10px 5px 10px 5px !important;margin:0 !important;z-index:1000; display: flex;}
.reply-send{width:50px;display: flex; align-items: center;}
.reply-send a{display: inline-block;}
.reply-send a.disabled{opacity: 0;cursor: not-allowed;}
.reply-send i{text-align:center;padding:0 !important;color:#93918f;cursor:pointer;font-size:24px;}
.reply-send i:hover{color:#0fb542}
.reply-main{padding:0 8px !important; width: calc(100% - 50px);}
.reply-main textarea{width:100%;resize:none;overflow:hidden;padding:5px !important;outline:none;border:none;text-indent:5px;box-shadow:none;height:100%;font-size:16px;}
.reply-main textarea:focus{outline:none;border:none;text-indent:5px;box-shadow:none;}
@media screen and (max-width:700px){
  .app{top:0;height:calc(100% - 53px);}
 .chat-heading{height:70px;background-color:#33cc00;}
 /*.chat-heading.disabled{opacity:1;cursor:inherit;}*/
 .newMessage-heading,.newMessage-main{height:70px;}
 .newMessage-main{padding-top:15px !important;}
 .heading-avatar{padding:0 !important;}
 .heading-avatar-icon img{height:50px;width:50px;}
 .heading-compose{padding:5px !important;}
 .heading-compose i{color:#fff;cursor:pointer;}
 .heading-dot{padding:5px !important;margin-left:10px !important;}
 .heading-dot i{color:#fff;cursor:pointer;}
 .sideBar{height:calc(100% - 125px);}
 .sideBar-avatar{text-align:left;}
 .avatar-icon img{height:55px;width:55px;}
 .sideBar-main{padding:0 !important;}
 .sideBar-main .row{padding:0 !important;margin:0 !important;}
 .name-meta{font-size:16px;}
 .time-meta{text-align:right;font-size:14px;padding:4% !important;color:rgba(0, 0, 0, .4);vertical-align:baseline;}
 .conversation{padding:0 !important;margin:0 !important;height:100%;border-left:1px solid rgba(0, 0, 0, .08);}
 .conversation.active-chat{position: absolute;z-index: 99999;width: 100%;top: 0;background-color: white;}
 .message{height:calc(100% - 140px);}
 .reply{height:70px;}
 .reply-send{width:40px;}
 /*.reply-send a.disabled{opacity:1;cursor:inherit;}*/
 .reply-main{padding:0 8px !important;width: calc(100% - 40px);}
 .reply-main textarea{padding:8px !important;font-size:18px;}
 .reply-recording{padding:5px 0 !important;}
 .reply-recording i{padding:5px 0 !important;font-size:1.8em !important;}
 .reply-send{padding:5px 0 !important;}
 .reply-send i{padding:5px 2px 5px 0 !important;font-size:1.8em !important;}
 .chat-heading .heading-avatar{width: 50px;}
 .chat-heading .heading-avatar img{width: 50px; height: 50px;}
 .chat-heading .chat_heading_div_new{width:calc(100% - 80px)}
 .heading-name-meta{color: white; line-height: 40px; padding-left: 10px;}
 .heading-compose i:hover,.heading-dot i:hover{color: white;}
    
}      
</style>
<script>
    $(function(){
    $(".heading-compose").click(function() {
      $(".side-two").css({
        "left": "0"
      });
    });

    $(".newMessage-back").click(function() {
      $(".side-two").css({
        "left": "-100%"
      });
    });
    $(".sideBar-body").click(function(){
        //alert("hellow");
        $(".new_message").hide();
        $(".chat-heading").removeClass("disabled");
        $(".reply-send a").removeClass("disabled");
        $(".reply-main textarea").removeAttr("disabled");
    });
})
if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
    $(".new_message").hide();
    $(".sideBar-body").click(function(){
        //alert("hellow");
        $(".conversation").addClass('active-chat');
    });
    $(".chat-back").click(function(){
        //alert("hellow");
        $(".conversation").removeClass('active-chat');
    });
}
</script>
</body>
</html>