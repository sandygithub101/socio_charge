<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Sociocharge</title>

    <!-- CSS -->
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400i,700i|Roboto:400,500,700" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/icon.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
<script type="text/javascript" src="js/jquery.min.js"></script>

<script type="text/javascript">
// jQuery Document
$(document).ready(function(){
	
	$("#abhi").click(function(){
		alert("testing");
	});
	
	$("#submit").click(function(){
		var code1 = $('#code1').val();
		if(code1=='')
		{
			document.getElementById('a_code').innerHTML = 'Please enter your code';
			return false;
		}
		$.ajax({
			type: "POST",
			url: "post.php",
			data:"code="+code1,
			success: function(data){
				if(data=='Code is not valid')
				$('#a_code').html(data);
				else if(data=='Code has already been used')
				$('#a_code').html(data);
				else
				$('#body').html(data);
				
				
			}
		});
		
			
	});
	$("#abc").live('change', function(){
		var causeid = $("input[name='abc']:checked").val();
		var code1 = $('#code1').val();
		
		$.ajax({
			type: "POST",
			url: "post.php",
			data:"code="+code1+"&causeid="+causeid+"&login=1",
			success: function(data){
				
				$('#login2').html(data);
				$('#body').hide();
				$('#login').show();
				
				
			}
		});
		
		
	});
	$("#causedetail").live('change', function(){
		var causeid = $("input[name='causedetail']:checked").val();
		var code1 = $('#code1').val();
		
		$.ajax({
			type: "POST",
			url: "post.php",
			data:"code="+code1+"&causeid="+causeid+"&cause=1",
			success: function(data){
				//alert(data);
				$('#body').html(data);
			
				
				
			}
		});
		
		
	});
	
	
	
	
	$("#loginsave").click(function(){
		//alert("testing");
		//var causeid = $("input[name='abc']:checked").val();
		var causeid = $('#causeid1').val();
		var code1 = $('#code1').val();
		var email = $('#email').val();
		if(email=='')
	{
		document.getElementById('a_email').innerHTML = 'Please enter your email id';
		return false;
	}
	if(!isEmailReport(email) & email!='')
	{
		document.getElementById('a_email').innerHTML = 'Please enter valid email address';
		return false;
	}
	//alert(email);
		$.ajax({
			type: "POST",
			url: "post.php",
			data:"code="+code1+"&causeid="+causeid+"&email="+email+"&thankyou=1",
			
			success: function(data){
				//alert(data);
				$('#body').html(data);
				$('#body').show();
				$('#login').hide();	
			
			}
		});
		
		
			
	});
	
	
});

function isEmailReport(aStr)
	{
		
		var reEmail=/^[0-9a-zA-Z_\.-]+\@[0-9a-zA-Z_\.-]+\.[a-zA-Z]+$/;
		if(!reEmail.test(aStr)) {
			return false;
		}
		return true;
	}
</script>
</head>
<body>
<div  id="body">
<!-- Validate Code  -->
    <div class="validate-code" id="code">
        <div class="center-div">
            <div class="heading text-center white-text">Together for <strong>Good</strong></div>
            <!--<form class=""><a href="whatsapp://send?text=http://dev.sociocharge.com/" data-action="share/whatsapp/share" target="_blank">Share via Whatsapp</a>-->
                <span id="a_code"></span>
                <div class="form-wrap flex-div validate-form"><br><br>
                    <input type="text" name="code" id="code1" placeholder="Please enter your code here">
                    <button id="submit" name="submit">Validate</button>
                </div>
           <!-- </form>-->
            <small class="copyright pull-right">Powered by Sociocharge</small>
        </div>
    </div>
</div>
<div id="login" style="display:none">
 <div class="causes-header" id="login2">
       
    </div>
    <div class="confirm">
        <h4 class="text-center">Confirm your selection with one click</h4>
        <span id="a_email"></span>
		
        <div class="email-confirm">Email: <input type="text" name="email" id="email" value="" /><input type="submit" name="loginsave" id="loginsave" value="GO" /></div>
        <div class="or text-center">OR</div>
        <ul class="social-login">
            <li><a class="facebook white-text"><span class="icon"><i class="facebook-icon"></i></span> Sign In with Facebook</a></li>
            <li><a href="step5.php" class="linkedin white-text"><span class="icon"><i class="linkedin-icon"></i></span> Sign In with Linkedin</a></li>
            <li><a href="step5.php" class="google white-text"><span class="icon"><i class="google-icon"></i></span> Sign In with Google+</a></li>
        </ul>
        <small class="login-msg text-center">We do not post anything on your account or share any information with others.</small>
        <h5 class="sub-heading">People Participated to support</h5>
        <ul class="social-img">
            <li><img src="img/social-img/1.jpg"></li>
            <li><img src="img/social-img/2.jpg"></li>
            <li><img src="img/social-img/3.jpg"></li>
            <li><img src="img/social-img/4.jpg"></li>
            <li><img src="img/social-img/5.jpg"></li>
            <li><img src="img/social-img/6.jpg"></li>
            <li><img src="img/social-img/1.jpg"></li>
            <li><img src="img/social-img/2.jpg"></li>
            <li><img src="img/social-img/2.jpg"><span class="caption white-text text-center">100+</span></li>
        </ul>
    </div></div>
</body>
</html>