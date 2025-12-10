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

$id = $_REQUEST['id'];
$userfrnd = $objUsers->getUserDetail($id);

?>

<script language="javascript">
 //var chat =  new Chat();
    	$(function() {
    	
    		// chat.getState(); 
    		 
    		 // watch textarea for key presses
             $("#message-to-send").keydown(function(event) {  
             
                 var key = event.which;  
           
                 //all keys including return.  
                 if (key >= 33) {
                   
                     var maxLength = $(this).attr("maxlength");  
                     var length = this.value.length;  
                     
                     // don't allow new content if length is maxed out
                     if (length >= maxLength) {  
                         event.preventDefault();  
                     }  
                  }  
    		 																																																});
    		 // watch textarea for release of key press
    		 $('#message-to-send').on("keypress",function(e) {	
    		 					 
    			  if (e.keyCode == 13) { 
    			  
                    var msg = $('#message-to-send').val();
    				//var maxLength = $(this).attr("maxlength");  
                   var from = $('#fromu').val();
					var to = $('#tou').val();
				//	alert(msg);
    				$.ajax({
							type: "GET",
							url: "/updmsg.php",
							data:"fromu="+from+"&tou="+to+"&msg="+msg+"&reply=1",
							success: function(data){
								//alert(data);
								
								$("#message-to-send").val('');
								var d = $('#msgs');
								d.scrollTop(d.prop("scrollHeight"));
								
							}
					});
    				
    				
    			  }
             });
			// var refreshId = setInterval(function() {
    //  $("#msgs").load('updmsg.php?fromu=<?=$_SESSION['uid']?>&tou=<?=$id?>&reply=1');
	  //var d = $('#msgs');
	//	d.scrollTop(d.prop("scrollHeight"));
   //}, 5000);
			 
			 $('#sendmessage').click(function(e)
			 {
				 
				 var msg = $('#message-to-send').val();
    				//var maxLength = $(this).attr("maxlength");  
                   var from = $('#fromu').val();
					var to = $('#tou').val();
				//	alert(msg);
    				$.ajax({
							type: "GET",
							url: "/updmsg.php",
							data:"fromu="+from+"&tou="+to+"&msg="+msg+"&reply=1",
							success: function(data){
								//alert(data);
								
								$("#message-to-send").val('');
								var d = $('#msgs');
								d.scrollTop(d.prop("scrollHeight"));
							}
					});
    				
				 
			 });
            
    	});
 
</script>
<!--start add new chat-->
                      <div class="new-chat">
                        <div class="chat">
                      <div class="chat-header clearfix">
                          <div class="row">
                             <div class="col-md-12 col-xs-10"><input class="form-control src-contact" type="text" placeholder="Search Contact"></div>
                             <div class="col-md-12 col-xs-2"><a href="javascript:void(0)" id="chat-new-close" class="pull-right visible-m m-t-5"><i class="icon chat-close"></i></a></div>
                          </div>
                      </div>
                      <!-- end chat-header -->
                      <div class="chat-history" id="slimtest2">
                        <!--<ul>
                          <li class="clearfix">
                            <div class="message-data text-right"> <span class="message-data-time" >10:10 AM, Today</span> &nbsp; &nbsp; <span class="message-data-name" >Me</span> <i class="fa fa-circle me"></i> </div>
                            <div class="message other-message pull-right"> Guterres was elected a member of parliament some </div>
                          </li>
                          <li>
                            <div class="message-data"> <span class="message-data-name"><i class="fa fa-circle online"></i> Frank Handricks</span> <span class="message-data-time">10:12 AM, Today</span> </div>
                            <div class="message my-message"> Drawing is creating a picture with a variety of tools. </div>
                          </li>
                          <li class="clearfix">
                            <div class="message-data text-right"> <span class="message-data-time" >10:14 AM, Today</span> &nbsp; &nbsp; <span class="message-data-name" >Me</span> <i class="fa fa-circle me"></i> </div>
                            <div class="message other-message pull-right"> Visit my site www.example.com </div>
                          </li>
                          <li>
                            <div class="message-data"> <span class="message-data-name"><i class="fa fa-circle online"></i> Frank Handricks</span> <span class="message-data-time">10:20 AM, Today</span> </div>
                            <div class="message my-message"> Actually everything was fine. I'm very excited to show this to our team. </div>
                          </li>
                          <li>
                            <div class="message my-message">
                              <div class="box">
                                <div class="loader10"></div>
                              </div>
                            </div>
                          </li>
                        </ul>-->
                      </div>
                      <!-- end chat-history -->
                      <div class="chat-message clearfix">
                        <textarea name="message-to-send1" class="form-control m-b-10" id="message-to-send1" placeholder ="Type your message" rows="3"></textarea>
                        <button class="btn btn-success">Send</button>
                      </div>
                      <!-- end chat-message -->
                    </div>
                      </div>
                      <!--end add new chat-->
                      
                      <div class="m-chat">
                        <div class="chat">
                      <div class="chat-header clearfix">
                        <a href="javascript:void(0)" id="chat-close" class="pull-right visible-m m-t-5"><i class="icon chat-close"></i></a>
                        <img class="user-img img-circle" src="<?=$userfrnd->image?>" width="40" alt="user">
                        <div class="chat-about">
                          <div class="chat-with text-dark"><?=$userfrnd->cust_name?></div>
                          <div class="chat-num-status">Online</div>
                        </div>
                      </div>
                      <!-- end chat-header -->
                      <div class="chat-history" id="msgs">
                         <?=$objUiUsers->chatScript($id)?>
                        
                      </div>
                      <!-- end chat-history -->
                      <form id="send-message-area">
                      <input type="hidden" name="fromu" id="fromu" value="<?=$_SESSION['uid']?>">
                      <input type="hidden" name="tou" id="tou" value="<?=$id?>">
                      <div class="chat-message clearfix">
                        <textarea name="message-to-send" class="form-control m-b-10" id="message-to-send" placeholder ="Type your message"  maxlength = '100' rows="3"></textarea>
                        <button type="button" class="btn btn-success" id="sendmessage">Send</button>
                      </div>
                      </form>
                      <!-- end chat-message -->
                    </div>
                      </div>
                  </div>
                  <!-- end chat -->