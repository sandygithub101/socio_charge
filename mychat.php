<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die($_REQUEST['id']." testing ".$_SESSION['uid']);
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$page='chat';
$_SESSION['chatid'][] = $_SESSION['uid'];
if($_SESSION['username']=='')
header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);

$id = $_REQUEST['id'];
$userfrnd = $objUsers->getUserDetail($id);
if(!file_exists($strSiteAbsPath."/ctxt/".$_SESSION['uid']."-".$id.".txt") and !file_exists($strSiteAbsPath."/ctxt/".$id."-".$_SESSION['uid'].".txt"))
{
	$file = $strSiteAbsPath."/ctxt/".$_SESSION['uid']."-".$id.".txt";
	//die("test /ctxt/".$_SESSION['uid']."-".$id.".txt");
	fopen($file, 'a');
	chmod($file, 0777);
}
else
{
	if(file_exists($strSiteAbsPath."/ctxt/".$_SESSION['uid']."-".$id.".txt"))
	 $lines = file($strSiteAbsPath."/ctxt/".$_SESSION['uid']."-".$id.".txt");
	 else
	 $lines = file($strSiteAbsPath."/ctxt/".$id."-".$_SESSION['uid'].".txt");
	// die($lines[0]);
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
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
							url: "/updmymsg.php",
							data:"fromu="+from+"&tou="+to+"&msg="+msg+"&reply=1",
							success: function(data){
								//alert(data);
								
								$("#message-to-send").val('');
								$("#conversation").html(data);
								var d = $('#conversation');
								d.scrollTop(d.prop("scrollHeight"));
								
							}
					});
    				
    				
    			  }
             });
			 var refreshId = setInterval(function() {
				 var from = $('#fromu').val();
					var to = $('#tou').val();
					//alert('updmymsg.php?fromu='+from+'&tou='+to+'&reply=1');
      $("#conversation").load('updmymsg.php?fromu='+from+'&tou='+to+'&reply=1');
	  var d = $('#conversation');
		d.scrollTop(d.prop("scrollHeight"));
   }, 5000);
			  $(".chat-back").click(function(){
        //alert("hellow");
        $(".conversation").removeClass('active-chat');
    });
			 $('#sendmessage').click(function(e)
			 {
				 
				 var msg = $('#message-to-send').val();
    				//var maxLength = $(this).attr("maxlength");  
                   var from = $('#fromu').val();
					var to = $('#tou').val();
					//alert(msg);
    				$.ajax({
							type: "GET",
							url: "/updmymsg.php",
							data:"fromu="+from+"&tou="+to+"&msg="+msg+"&reply=1",
							success: function(data){
								//alert(data);
								
								$("#message-to-send").val('');
								$("#conversation").html(data);
								var d = $('#conversation');
								d.scrollTop(d.prop("scrollHeight"));
							}
					});
    				
				 
			 });
            
    	});
 
</script>
<!--start add new chat-->
                     
       
          <div class="row chat-heading">
            <a class="hidden-sm hidden-md hidden-lg chat-back"><i class="glyphicon glyphicon-chevron-left" aria-hidden="true"></i></a>
            <div class="heading-avatar">
              <a class="heading-name-meta" href="profile.php?uid=<?=$userfrnd->id?>"><img src="<?=$userfrnd->image?>"></a>
            </div>
            <div class="chat_heading_div_new">
                <div class="heading-name pull-left">
                  <a class="heading-name-meta" href="profile.php?uid=<?=$userfrnd->id?>"><?=$userfrnd->cust_name?></a>
                  <span class="heading-online">Online</span>
                </div>
            </div>
          </div>
          <div class="row message" id="conversation">
          <!-- <div class="row message-previous">
              <div class="col-sm-12 previous">
                <a onclick="previous(this)" id="ankitjain28" name="20">
                Show Previous Message!
                </a>
              </div>
            </div>-->
			<?=$objUiUsers->myChatScript($id)?>
          </div>
            
             <form id="send-message-area">
                      <input type="hidden" name="fromu" id="fromu" value="<?=$_SESSION['uid']?>">
                      <input type="hidden" name="tou" id="tou" value="<?=$id?>">
           <div class="row reply">
            <div class="reply-main">
              <textarea class="form-control" rows="1" id="message-to-send"></textarea>
            </div>
            <div class="reply-send">
            <button type="button" class="btn btn-success" id="sendmessage">Send</button>
              <!--<a href="javascript:void(0)" class="disabled"><i class="glyphicon glyphicon-send" aria-hidden="true"></i></a>-->
            </div>
          </div>
                     </form>
