// JavaScript Document
   $(window).on('load', function() 
   {
		
	var str = $('#socio123').attr('title');
	var vtype1 = str.split("-");
	var vtype = vtype1[0];
	var vid = vtype1[1];
	//alert(vtype+" testing "+vid);
	
	currenturl = location.href;
$.ajax({
    url: 'https://www.sociocharge.com/widget.php?vid='+vid+'&vtype='+vtype+'&url='+currenturl,  //<== just add it to the end of url ***
    contentType: false,
    processData: false,
	crossDomain:true,
    type: 'POST',
	datatype: 'application/json',
    success: function(data){
     //   alert('testing'+data);
	$('#socio123').html(data);	
	  if(sitename=='jagranjosh')
	  $('#result').html("Your feedback is important to us. Thank you for taking the time to provide us with your feedback.");
	  else
		$('#result').html("Your message has been sent.<br> Thank you for taking the time to provide us with your feedback");
		$('#formhtml').hide(); 
    },
	error:function(jqXHR,textStatus,errorThrown)
         {
            alert("You can not send Cross Domain AJAX requests: "+errorThrown);
		   $('#result').html("Thank you for your information, We will look on it soon."+errorThrown);
			//$('#frmReport').hide(); 
         }
		 
});

		 
		 
		 

 
    });
 

 


function location1() {
        var script = document.createElement("script");
        script.type = "text/javascript";
        script.src = "https://api.ipify.org?format=jsonp&callback=DisplayIP";
        document.getElementsByTagName("head")[0].appendChild(script);
    };
    function DisplayIP(response) {
        document.getElementById("ipaddress").value = response.ip;
    }
	function blankField1(field, message, a_field)
	{	
		if(isNull(field.value))
		{
			a_field.innerHTML = '<br />'+message;
			field.focus();
			return true;
		}
		return false;
	 }
	 function isEmailReport(aStr)
	{
		
		var reEmail=/^[0-9a-zA-Z_\.-]+\@[0-9a-zA-Z_\.-]+\.[a-zA-Z]+$/;
		if(!reEmail.test(aStr)) {
			return false;
		}
		return true;
	}
	function frmSetup()
	{	
		theObjects = document.getElementsByTagName("span");
		for (var i = 0; i < theObjects.length; i++)
		{
			if(theObjects[i].id.indexOf('a_') != -1) {
				theObjects[i].innerHTML = '';
			}
		} 
	}
	
	