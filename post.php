<?php 
	require_once "conf.php";
	require_once $strSiteAbsPath."classes/common/functions.php";

	$objFunctions = new Functions();
	if(strstr($_SERVER['HTTP_REFERER'],$strSiteUrl)!=''){
	if($_POST['thankyou']=='1')
	{
		$result = $objFunctions->insertCode($_POST);
		$c = $objFunctions->getCause($_POST['causeid']);
		$v = $objFunctions->getVendor($_POST['code']);
		$cause='<div class="thanks-header" id="thankyou">
        <div class="thanks-contant">
            <ul class="img-info">
                <li class="sponser sponser-logo-border"><div class="img-col"><div class="img"><img src="admin/upload/'.$v->logo.'"></div></div></li>
                <li><div class="border"></div></li>
                <li class="user"><div class="img-col"><div class="img"><img src="img/user-img.jpg"></div></div></li>
                <li><div class="border"></div></li>
                <li class="causes-img causes-logo-border"><div class="img-col"><div class="img"><img src="admin/upload/'.$c->logo.'"></div></div></li>
            </ul>
            <div class="sp-name white-text text-center">Great Job '.$_POST['email'].'</div>
            <div class="wallet text-center white-text">
                <i class="icon rupee"></i> <strong>'.$v->couponamount.'</strong>
            </div>
        </div>
    </div>
    <div class="thanks-msg" id="thankyou1">
        <blockquote class="text-center"><p><i class="quoteStart"></i>Thank you <strong class="text-green">Chirag</strong> for Participating and Choosing us as your favorite cause<i class="quoteEnd"></i></p></blockquote>
        <h3 class="causes-sign text-green text-right">'.$c->company_name.'</h3>
        <p class="share-info text-center">Help us spread the word, share happiness with your friends</p>
        <ul class="share-btn text-center">
            <li><a href="#"><i class="icon facebook-share"></i></a></li>
            <li><a href="#"><i class="icon linkedin-share"></i></a></li>
            <li><a href="#"><i class="icon google-plus-share"></i></a></li>
            <li><a href="#"><i class="icon whatsapp-share"></i></a></li>
        </ul>
    </div>';
	echo($cause);
	}
	elseif($_POST['login']=='1')
	{
		$c = $objFunctions->getCause($_POST['causeid']);
		$cause = '
		
	<input type="hidden" id="code1" name="code1" value="'.$_POST['code'].'">
		<input type="hidden" id="causeid1" name="causeid1" value="'.$_POST['causeid'].'">
        <div class="banner" style="background-image: url(img/png-banner-main.jpg);">
            <div class="causes-logo"><img src="admin/upload/'.$c->logo.'"></div>
        </div>
        <div class="title">
            <div class="name white-text">'.$c->company_name.'</div>
        </div>
    ';
	echo($cause);
	}
	elseif($_POST['login11']=='1')
	{
		$c = $objFunctions->getCause($_POST['causeid']);
		$cause = '
		
	<div class="causes-header">
        <div class="banner" style="background-image: url(img/png-banner-main.jpg);">
            <div class="causes-logo"><img src="admin/upload/'.$c->logo.'"></div>
        </div>
        <div class="title">
            <div class="name white-text">'.$c->company_name.'</div>
        </div>
    </div>
    <div class="confirm">
        <h4 class="text-center">Confirm your selection with one click</h4>
		<input type="hidden" id="code1" name="code1" value="'.$_POST['code'].'">
		<input type="hidden" id="causeid1" name="causeid1" value="'.$_POST['causeid'].'">
        <div class="email-confirm">Email: <input type="text" name="email" id="email" value="" /><span id="a_email"></span><input type="submit" name="loginsave" id="loginsave" value="GO" /></div>
        <div class="or text-center">OR</div>
        <ul class="social-login">
            <li><a class="facebook white-text"><span class="icon"><i class="facebook-icon"></i></span> Sign In with Facebook</a></li>
            <li><a href="step5.html" class="linkedin white-text"><span class="icon"><i class="linkedin-icon"></i></span> Sign In with Linkedin</a></li>
            <li><a href="step5.html" class="google white-text"><span class="icon"><i class="google-icon"></i></span> Sign In with Google+</a></li>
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
    </div>';
	echo($cause);
	}
	elseif($_POST['cause']=='1')
	{
		$c = $objFunctions->getCause($_POST['causeid']);
		$cause = ' <input type="hidden" id="code1" name="code1" value="'.$_POST['code'].'">
		<div class="causes-header">
        <div class="banner" style="background-image: url(img/png-banner-main.jpg);">
            <div class="causes-logo"><img src="img/p&g-logo.jpg"></div>
        </div>
        <div class="title">
            <div class="name white-text">'.$c->company_name.'</div>
        </div>
    </div>
    <div class="causes-info">
        <ul>
            <li><strong>Category:</strong> '.$c->category.'</li>
            <li><strong>Working Since:</strong> '.$c->est_year.'</li>
            <li><strong>Registration Number:</strong> '.$c->regist_num.'</li>
            <li><strong>Head Office:</strong> '.$c->street.','.$c->city.'</li>
        </ul>
        <p>'.$c->descr.'</p>
        <h5 class="sub-heading">'.$c->short_desc.'</h5>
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
        <div class="action-sticky text-center">
		  <span class="btn btn-grey"><input type="radio" id="causedetail" name="causedetail" value="'.$c->vendor_id.'"> View Detail</span>
                    <!--<a id="causedetail" name="causedetail" class="btn btn-grey">View Detail</a>-->
		  <span class="btn btn-green"><input type="radio" id="abc" name="abc" value="'.$c->vendor_id.'"> Select</span>
                    <!--<a id="'.$objRow->vendor_id.'" class="btn btn-green">Select</a>-->
            
        </div>
    </div>';
	echo($cause);
	}
	else{
	$result = $objFunctions->useCode($_POST);
	
	if($result=='2' || $result=='3'){
	if($result=='2')$error = "Code is not valid";
	if($result=='3')$error = "Code has already been used";
	/*$cause = ' <div class="validate-code" id="code">
        <div class="center-div">
            <div class="heading text-center white-text">Together for <strong>Good</strong></div>
            <!--<form class="">-->
                <span id="a_code">'.$error.'</span>
                <div class="form-wrap flex-div validate-form"><br><br>
                    <input type="text" name="code" id="code1" placeholder="Please enter your code here">
                    <button id="submit" name="submit">Validate</button>
                </div>
           <!-- </form>-->
            <small class="copyright pull-right">Powered by Sociocharge</small>
        </div>
    </div>';*/
	echo($error);
	}
	else{
		$_SESSION['usecode']==$_POST['code'];
		$cause = "code is valid";
	/*$cause='<input type="hidden" id="code1" name="code1" value="'.$_POST['code'].'"><div class="sponser-header">
        <div class="container">
            <div class="sp-logo"><img src="img/ccd-logo.jpg"></div>
            <div class="sp-name white-text text-center">Café Coffee Day</div>
            <div class="wallet text-center white-text">
                <i class="icon rupee"></i> <strong>10</strong>
            </div>
            <form class="search-form" >
                <div class="form-wrap flex-div">
                    <input type="text" placeholder="Search your favorites causes">
                    <button formaction="step2.html"><i class="icon search"></i></button>
                </div>
            </form>
        </div>
    </div>
    <div class="causes">
        
    ';	
	while($objRow=mysqli_fetch_object($result))
	{
		$cause .= '<div class="causes-item">
            <div class="causes-img">
                <img src="img/png-banner.jpg">
            </div>
            <div class="causes-contant">
                <div class="name">'.$objRow->company_name.'</div>
                <p>Education : +3</p>
                <p>People supported : 20</p>
                <p>Amount Committed : 3000</p>
                <div class="action-btn">
				<span class="btn btn-grey"><input type="radio" id="causedetail" name="causedetail" value="'.$objRow->vendor_id.'"> View Detail</span>
                    <!--<a id="causedetail" name="causedetail" class="btn btn-grey">View Detail</a>-->
				<span class="btn btn-green"><input type="radio" id="abc" name="abc" value="'.$objRow->vendor_id.'"> Select</span>
                    <!--<a id="'.$objRow->vendor_id.'" class="btn btn-green">Select</a>-->
                </div>
            </div>
        </div>';
	}
	$cause .= '</div>';*/
	echo($cause);
	}
	}
	}
?>