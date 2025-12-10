<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUiUsers = new UiUsers();
$page='chat';
//if($_REQUEST['keyword']!=''){
$keyword = $_REQUEST['keyword'];
$objUiUsers->inboxMyFrnds($keyword);
//}

?>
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
		url: "/mychat.php",
		data: dataString,
		success: function(data){
			//alert(data);
			//$('#loading-image').hide();
			$("#conversationm").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	});
	</script>