<?php header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Method: GET,POST,REQUEST,FILES');
include("conf.php");



//echo("".$vendorname."<br><br>");
//echo("Socios Contributed : ".$cause."<br>");
//echo("Vendor : ".$vendor."<br>");
//echo("Customer : ".$customer."<br>");
//echo("Causes Benefited : ".$cb."<br>");
if($_REQUEST['vtype']=='Transact'){
	$vendor = $objFunctions->getVendorDetail($_GET['vid'],'vendor');
$list = $objFunctions->listRecentCustomer($vendor->vendor_id,6,'vendor');
$cust = $objFunctions->listLastCustomer($vendor->vendor_id);

$cause = $objFunctions->listRecentCauses($vendor->vendor_id,6);
$total = $objFunctions->sociosContribute($vendor->vendor_id,'vendor_id');
//die($list);
echo('
<link href="https://fonts.googleapis.com/css?family=Noto+Sans:400,700|Open+Sans:400,600,700" rel="stylesheet">
    <style type="text/css">
        /*reset*/
        article,aside,details,figcaption,figure,footer,header,hgroup,main,menu,nav,section,summary{display:block}
        mark{color:#000;background:#ff0}
        small{font-size:80%}
        sub,sup{position:relative;font-size:75%;line-height:0;vertical-align:baseline}
        sup{top:-.5em}
        sub{bottom:-.25em}
        img{border:0}
        svg:not(:root){overflow:hidden}
        figure{margin:1em 40px}
        hr{height:0;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box}
        pre{overflow:auto}
        nav ul{list-style:none;}
        a{margin:0;padding:0;font-size:100%;vertical-align:baseline;background:transparent;}
        body{font-family: Open Sans, Noto Sans, sans-serif;color: #777;}
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .light-font{font-weight:300;}
        .medium-font{font-weight:600;}
        .bold,strong,b{font-weight:700;}
        .text-white{color:white;}
        .text-black{color:black;}
        .text-green{color:#33cc00;}
        .green-bg{background-color:#33cc00;}
        .light-grey-bg{background-color:#f7f7f8;}
        .dark-grey-bg{background-color:#181818;}
        .darker-grey-bg{background-color:#131313;}
        .btn-success{background-color: #33cc00;}
        .btn.btn-grey{background-color: #e0e0e0; color: #666; border:1px solid #ccc; }
        .btn.btn-grey:hover,.btn.btn-grey:focus{background-color:#cacaca; color: #666; border-color:#999;}
        .icon{display:inline-block; background-size: cover; vertical-align: middle;}
        a,a:hover,a:focus{text-decoration:none;outline:none;}
        button,input[type="radio"],input[type="checkbox"]{outline: none;}
        img{max-width:100%;}
        .m-5{margin:5px!important;}.m-10{margin:10px!important;}.m-15{margin:15px!important;}.m-20{margin:20px!important;}
        .m-0{margin:0!important;}.m-b-0{margin-bottom:0!important;}.m-b-5{margin-bottom:5px!important;}.m-b-10{margin-bottom:10px!important;}.m-b-15{margin-bottom:15px!important;}.m-b-20{margin-bottom:20px!important;}.m-b-25{margin-bottom:25px!important;}.m-b-30{margin-bottom:30px!important;}.m-b-35{margin-bottom:35px!important;}.m-b-40{margin-bottom:40px!important;}.m-b-45{margin-bottom:45px!important;}.m-b-50{margin-bottom:50px!important;}
        .m-t-0{margin-top:0!important;}.m-t-5{margin-top:5px!important;}.m-t-10{margin-top:10px!important;}.m-t-15{margin-top:15px!important;}.m-t-20{margin-top:20px!important;}.m-t-25{margin-top:25px!important;}.m-t-30{margin-top:30px!important;}.m-t-35{margin-top:35px!important;}.m-t-40{margin-top:40px!important;}.m-t-45{margin-top:45px!important;}.m-t-50{margin-top:50px!important;}
        .p-5{padding:5px!important;}.p-10{padding:10px!important;}.p-15{padding:15px!important;}.p-20{padding:20px!important;}
        .p-0{padding:0!important;}.p-b-0{padding-bottom:0!important;}.p-b-5{padding-bottom:5px!important;}.p-b-10{padding-bottom:10px!important;}.p-b-15{padding-bottom:15px!important;}.p-b-20{padding-bottom:20px!important;}.p-b-25{padding-bottom:25px!important;}.p-b-30{padding-bottom:30px!important;}.p-b-35{padding-bottom:35px!important;}.p-b-40{padding-bottom:40px!important;}.p-b-45{padding-bottom:45px!important;}.p-b-50{padding-bottom:50px!important;}
        .p-t-0{padding-top:0!important;}.p-t-5{padding-top:5px!important;}.p-t-10{padding-top:10px!important;}.p-t-15{padding-top:15px!important;}.p-t-20{padding-top:20px!important;}.p-t-25{padding-top:25px!important;}.p-t-30{padding-top:30px!important;}.p-t-35{padding-top:35px!important;}.p-t-40{padding-top:40px!important;}.p-t-45{padding-top:45px!important;}.p-t-50{padding-top:50px!important;}
        /*code apply widget*/
        body,html{width: 100%;height: 100%;padding: 0;margin: 0;}
        .flexbox{width: 100%;height: 100%;display: flex;flex-direction: column;justify-content: flex-start;align-items: stretch;align-content: stretch;}
        .flexbox .flex-header{background-color:white; border-bottom: 1px solid #d3d3d3; height:90px; display:flex; justify-content: flex-start;align-items: flex-start;}
        .flexbox .flex-header .col{width:33.33333333333333%; height: 90px; padding:0 4%; display: flex;}
        .flexbox .flex-header .col.left{justify-content: flex-start; align-items: center;}
        .flexbox .flex-header .col.mid{justify-content: center; align-items: center;flex-direction: column;}
        .flexbox .flex-header .col.mid h1{font-size: 30px;white-space: nowrap;}
        /*.flexbox .flex-header .col.mid h1 span{font-size: 26px;}*/
        .flexbox .flex-header .col.mid h5{font-size: 14px;}

        .flexbox .flex-header .col.right{justify-content: flex-end; align-items: center;}
        .flexbox footer{background-color:#f1f1f1; height:30px; display:flex; justify-content: flex-end;align-items: center; padding: 0% 4%;}
        .flexbox .flex-contant{flex:1; display: flex; padding:3% 3% 2%; background-color:#f1f1f1;}
        .flexbox .flex-contant .flex-col{width:33.33333333333333%; margin:0 1%; display:flex; flex-wrap: wrap; justify-content:inherit;align-items:inherit; flex-direction: column;}
        .flexbox .flex-contant .white{background-color:white;-webkit-box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);-moz-box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);border-radius:4px;}
        .flexbox .flex-contant .flex-col .div-heading{ display: flex; align-items: center; padding: 0 3%; width:94%; height: 50px; font-size: 18px;text-overflow: ellipsis;overflow: hidden;white-space: nowrap;}
        .flexbox .flex-contant .flex-col .div-contant{width: 100%; flex: 1; overflow-y: auto;}
        .flexbox .flex-contant .flex-col .div-contant.info{width: 100%; display: flex; justify-content: center; align-items: center;}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant{padding:5% 0;}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant figure img{display: inline-block; padding:5px; border-radius: 100%; -webkit-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);-moz-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant .gb{font-size: 24px;}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant .name{font-size: 34px;text-overflow: ellipsis;overflow: hidden;white-space: nowrap;}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant .em{font-style: italic;}
        .flexbox .flex-contant .flex-col .div-contant.info .info-contant .price{font-size: 44px; white-space: nowrap;}
        /*.flexbox .flex-contant .flex-col .div-contant.info .info-contant .price span{font-size: 40px;}*/
        .flexbox .flex-contant .flex-col .div-contant .contributors-list{list-style: none;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li{display: flex; align-items: center; width: 95%; padding:2.5%; border-bottom: 1px solid #ebebeb;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li figure{width:70px;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li figure img{ display: block;-webkit-box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);-moz-box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);box-shadow: 2px 2px 3px 0px rgba(0,0,0,0.2);}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li figure.circle img{border-radius: 100%;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li figure.round img{border-radius:4px;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li p{width:100%;text-overflow: ellipsis;overflow: hidden;white-space: nowrap; font-size:14px; padding: 0 10px;}
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li h6{width: auto; font-size:18px; white-space: nowrap;}
        /*.flexbox .flex-contant .flex-col .div-contant .contributors-list li h6 span{font-size:16px;}*/
        .flexbox .flex-contant .flex-col .div-contant .contributors-list li h6 .rupee{display: inline-block; width: 12px; height: 12px; background-size: cover; position: relative; top: 1px;}
        .copyright{font-size: 11px; color: #9ca3aa;}
        .copyright>span{padding-left: 3px;}
        canvas {overflow-y: hidden;overflow-x: hidden;width: 100%;margin: 0;position: fixed;top: 0;}
        @media screen and (max-width:768px) {
            body,html,.flexbox{height: auto;}
            .flexbox .flex-header .col{padding:0;}
            .flexbox .flex-header .col.right{font-size: 12px; padding-right: 10px;}
            .flexbox .flex-header .col.left{padding-left:10px;}
            .flexbox .flex-header .col.mid{width:100%;}
            .flexbox .flex-header .col.mid h1{font-size:24px;}
            .flexbox .flex-header .col.mid h1 .rupee{width: 16px; height: 16px;}
            .flexbox .flex-header .col.mid h5{font-size: 12px;}
            .flexbox .flex-contant{flex-wrap: wrap;}
            .flexbox .flex-contant .flex-col{width: 100%; margin-bottom:20px;}
            .flexbox .flex-contant .flex-col:nth-child(1){order: 2}
            .flexbox .flex-contant .flex-col:nth-child(2){order: 1}
            .flexbox .flex-contant .flex-col:nth-child(3){order: 3}
            .flexbox .flex-contant .flex-col .div-contant.info .info-contant .gb{font-size:100%;}
            .flexbox .flex-contant .flex-col .div-contant.info .info-contant .name{font-size:130%;}
        }
    </style>

<canvas id="confetti"></canvas>
<div class="flexbox">
    <div class="flex-header">
        <div class="col left"><img src="https://www.sociocharge.com/members/upload/'.$vendor->logo.'" width=80 heigh=80></div>
        <div class="col mid">
            <h1 class="m-0 text-green"><span>₹</span> '.$total.'</h1>
            <h5 class="m-0 medium-font">Amount Committed</h5>
        </div>
        <div class="col right">
            <p class="text-right medium-font">'.date('h:i A').'<br>
                '.date('d/m/Y').'</p>
        </div>
    </div>
    <div class="flex-contant">
        <div class="flex-col">
            <div class="div-heading medium-font white m-b-10">Recent Participants</div>
            <div class="div-contant white">
                <ul class="contributors-list m-0 p-0">
                    '.$list.'
					
                </ul>
            </div>
        </div>
        <div class="flex-col">
            <div class="div-heading medium-font white m-b-10">Latest Participant</div>
            <div class="div-contant white info text-center">
                <div class="info-contant">
                    <figure>
                        <img src="https://www.sociocharge.com/'.$cust->image.'">
                    </figure>
                    <h3 class="light-font gb m-t-0 m-b-5">Great Job</h3>
                    <h2 class="name medium-font m-t-0 m-b-5">'.$cust->cust_name.'</h2>
                    <h2 class="price m-0 text-green"><span>₹</span> '.$cust->amount.'</h2>
                </div>
            </div>
        </div>
        <div class="flex-col">
            <div class="div-heading medium-font white m-b-10">Causes Supported</div>
            <div class="div-contant white">
                <ul class="contributors-list m-0 p-0">
                    '.$cause.'
                </ul>
            </div>
        </div>
    </div>
    <footer class="text-right copyright p-b-10">Powered by <span class="medium-font text-green"> Sociocharge</span></footer>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script type="text/javascript">
    let W = window.innerWidth;
    let H = window.innerHeight;
    const canvas = document.getElementById("confetti");
    const context = canvas.getContext("2d");
    const maxConfettis = 150;
    const particles = [];

    const possibleColors = [
        "DodgerBlue",
        "OliveDrab",
        "Gold",
        "Pink",
        "SlateBlue",
        "LightBlue",
        "Gold",
        "Violet",
        "PaleGreen",
        "SteelBlue",
        "SandyBrown",
        "Chocolate",
        "Crimson"
    ];

    function randomFromTo(from, to) {
        return Math.floor(Math.random() * (to - from + 1) + from);
    }

    function confettiParticle() {
        this.x = Math.random() * W; // x
        this.y = Math.random() * H - H; // y
        this.r = randomFromTo(11, 33); // radius
        this.d = Math.random() * maxConfettis + 11;
        this.color =
            possibleColors[Math.floor(Math.random() * possibleColors.length)];
        this.tilt = Math.floor(Math.random() * 33) - 11;
        this.tiltAngleIncremental = Math.random() * 0.07 + 0.05;
        this.tiltAngle = 0;

        this.draw = function() {
            context.beginPath();
            context.lineWidth = this.r / 2;
            context.strokeStyle = this.color;
            context.moveTo(this.x + this.tilt + this.r / 3, this.y);
            context.lineTo(this.x + this.tilt, this.y + this.tilt + this.r / 5);
            return context.stroke();
        };
    }

    function Draw() {
        const results = [];

        // Magical recursive functional love
        requestAnimationFrame(Draw);

        context.clearRect(0, 0, W, window.innerHeight);

        for (var i = 0; i < maxConfettis; i++) {
            results.push(particles[i].draw());
        }

        let particle = {};
        let remainingFlakes = 0;
        for (var i = 0; i < maxConfettis; i++) {
            particle = particles[i];

            particle.tiltAngle += particle.tiltAngleIncremental;
            particle.y += (Math.cos(particle.d) + 3 + particle.r / 2) / 2;
            particle.tilt = Math.sin(particle.tiltAngle - i / 3) * 15;

            if (particle.y <= H) remainingFlakes++;

            // If a confetti has fluttered out of view,
            // bring it back to above the viewport and let if re-fall.
            if (particle.x > W + 30 || particle.x < -30 || particle.y > H) {
                particle.x = Math.random() * W;
                particle.y = -30;
                particle.tilt = Math.floor(Math.random() * 10) - 20;
            }
        }

        return results;
    }

    window.addEventListener(
        "resize",
        function() {
            W = window.innerWidth;
            H = window.innerHeight;
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        },
        false
    );

    // Push new confetti objects to `particles[]`
    for (var i = 0; i < maxConfettis; i++) {
        particles.push(new confettiParticle());
    }

    // Initialize
    canvas.width = W;
    canvas.height = H;
    Draw();
    /*hide canvas id*/
    setTimeout(function() {
        $("#confetti").fadeOut("slow", function() {
            $("#confetti").remove();
        });
    }, 3000); // 5 seconds

</script>
');
}
if($_REQUEST['vtype']=='brand'){
	
$vendor = $objFunctions->getVendorDetail($_GET['vid'],'vendor');
$list = $objFunctions->listRecentCustomer($vendor->vendor_id,6,'vendor_id');

$brand = $objFunctions->listRecentBrands($vendor->vendor_id,'vendor_id',6);
$totalbrand = $objFunctions->sociosContribute($vendor->vendor_id,'totalcause');
$total = $objFunctions->sociosContribute($vendor->vendor_id,'vendor_id');

$totalcust = $objFunctions->sociosContribute($vendor->vendor_id,'totalcustbrand');
	
	echo('<link href="body{font-family: Open Sans, Noto Sans, sans-serif;color: #777;}" rel="stylesheet">
    <link rel="stylesheet" href="'.$strSiteUrl.'css/swiper.min.css">
    <style type="text/css">
        /*reset*/
        article,aside,details,figcaption,figure,footer,header,hgroup,main,menu,nav,section,summary{display:block}
        mark{color:#000;background:#ff0}
        small{font-size:80%}
        sub,sup{position:relative;font-size:75%;line-height:0;vertical-align:baseline}
        sup{top:-.5em}
        sub{bottom:-.25em}
        img{border:0}
        svg:not(:root){overflow:hidden}
        figure{margin:1em 40px}
        hr{height:0;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box}
        pre{overflow:auto}
        nav ul{list-style:none;}
        a{margin:0;padding:0;font-size:100%;vertical-align:baseline;background:transparent;}
        body{font-family: Open Sans, Noto Sans, sans-serif;color: #777;}
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .light-font{font-weight:300;}
        .medium-font{font-weight:600;}
        .bold,strong,b{font-weight:700;}
        .text-white{color:white;}
        .text-black{color:black;}
        .text-green{color:#33cc00;}
        .green-bg{background-color:#33cc00;}
        .light-grey-bg{background-color:#f7f7f8;}
        .dark-grey-bg{background-color:#181818;}
        .darker-grey-bg{background-color:#131313;}
        .btn-success{background-color: #33cc00;}
        .btn.btn-grey{background-color: #e0e0e0; color: #666; border:1px solid #ccc; }
        .btn.btn-grey:hover,.btn.btn-grey:focus{background-color:#cacaca; color: #666; border-color:#999;}
        .icon{display:inline-block; background-size: cover; vertical-align: middle;}
        a,a:hover,a:focus{text-decoration:none;outline:none;}
        button,input[type="radio"],input[type="checkbox"]{outline: none;}
        img{max-width:100%;}
        .m-5{margin:5px!important;}.m-10{margin:10px!important;}.m-15{margin:15px!important;}.m-20{margin:20px!important;}
        .m-0{margin:0!important;}.m-b-0{margin-bottom:0!important;}.m-b-5{margin-bottom:5px!important;}.m-b-10{margin-bottom:10px!important;}.m-b-15{margin-bottom:15px!important;}.m-b-20{margin-bottom:20px!important;}.m-b-25{margin-bottom:25px!important;}.m-b-30{margin-bottom:30px!important;}.m-b-35{margin-bottom:35px!important;}.m-b-40{margin-bottom:40px!important;}.m-b-45{margin-bottom:45px!important;}.m-b-50{margin-bottom:50px!important;}
        .m-t-0{margin-top:0!important;}.m-t-5{margin-top:5px!important;}.m-t-10{margin-top:10px!important;}.m-t-15{margin-top:15px!important;}.m-t-20{margin-top:20px!important;}.m-t-25{margin-top:25px!important;}.m-t-30{margin-top:30px!important;}.m-t-35{margin-top:35px!important;}.m-t-40{margin-top:40px!important;}.m-t-45{margin-top:45px!important;}.m-t-50{margin-top:50px!important;}
        .p-5{padding:5px!important;}.p-10{padding:10px!important;}.p-15{padding:15px!important;}.p-20{padding:20px!important;}
        .p-0{padding:0!important;}.p-b-0{padding-bottom:0!important;}.p-b-5{padding-bottom:5px!important;}.p-b-10{padding-bottom:10px!important;}.p-b-15{padding-bottom:15px!important;}.p-b-20{padding-bottom:20px!important;}.p-b-25{padding-bottom:25px!important;}.p-b-30{padding-bottom:30px!important;}.p-b-35{padding-bottom:35px!important;}.p-b-40{padding-bottom:40px!important;}.p-b-45{padding-bottom:45px!important;}.p-b-50{padding-bottom:50px!important;}
        .p-t-0{padding-top:0!important;}.p-t-5{padding-top:5px!important;}.p-t-10{padding-top:10px!important;}.p-t-15{padding-top:15px!important;}.p-t-20{padding-top:20px!important;}.p-t-25{padding-top:25px!important;}.p-t-30{padding-top:30px!important;}.p-t-35{padding-top:35px!important;}.p-t-40{padding-top:40px!important;}.p-t-45{padding-top:45px!important;}.p-t-50{padding-top:50px!important;}
        /*code apply widget*/
        body,html{width: 100%;height: 100%;padding: 0;margin: 0;color: #485563;background-color: #f1f1f1;}
        .dashboard-widget{width: 100%;height: 100%;display: flex;flex-direction: column;justify-content: flex-start;align-items: stretch;align-content: stretch;}
        .dashboard-widget .header{height: 30px; align-items: center; display: flex; justify-content: flex-end; border-bottom: 1px solid #dedede;padding:3px 15px;}
        .dashboard-widget .header .date-time{font-size: 14px;}
        .dashboard-widget .header .date-time span{background-color: #dadcde; border-radius:4px; display: inline-block; padding:1px 5px; margin-left: 5px;}
        footer{height: auto;}
        h5.sub-heading{font-size: 14px; color: #848484;}
        .social-img{display: flex;align-items: center;justify-content: center;flex-direction: row;flex-wrap: wrap;align-content: stretch; margin: 0 auto;}
        .social-img li{width: 40px;height: 40px; border-radius: 32px;overflow: hidden; position: relative; margin: 0 2px 5px;}
        .social-img li img{width: 100%;}
        .social-img li .caption{position: absolute; color: #b3b3b3; background-color:rgba(0, 0, 0, 0.5); width: 100%; height:40px; line-height:40px; top: 0; left: 0; font-size: 11px;}
        .contant{flex:1; display: flex; width: 100%;justify-content: center;align-items: center;}
        .contant .info-contant{width: 100%;}
        .contant .info-contant figure img{display: inline-block; background-color: white; -webkit-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);-moz-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);}
        .contant .info-contant figure img.circle{border-radius: 100%;}
        .contant .info-contant figure img.round{border-radius:4px;}
        .swiper-container {max-width:100%;height:80px;margin: 0 auto;overflow: hidden;}
        .swiper-slide {display: -webkit-box;display: -ms-flexbox;display: -webkit-flex;display: flex;-webkit-box-pack: center;-ms-flex-pack: center;-webkit-justify-content: center;justify-content: center;-webkit-box-align: center;-ms-flex-align: center;-webkit-align-items: center;align-items: center;width: 50px; height: 50px;}
        .swiper-button-next, .swiper-button-prev{background-size: 20px 25px;outline: none;}
        .swiper-button-next{right:50%; margin-right: -55px;}
        .swiper-button-prev{left:50%; margin-left: -55px;}
        .copyright{font-size: 11px; color: #9ca3aa;  padding: 0 15px;}
        .copyright>span{padding-left: 3px;}
    </style>
 <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesnt work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

<div class="dashboard-widget">
    <div class="header">
        <p class="date-time medium-font">'.date('d/m/Y').' <span>'.date('h:i A').'</span></p>
    </div>
    <div class="contant">
        <div class="info-contant text-center">
            <figure class="m-b-5">
                <img src="'.$strSiteUrl.'members/upload/'.$vendor->logo.'" class="circle p-15" width=80 height=80>
            </figure>
            <h4 class="medium-font m-t-0 m-b-5">'.$totalbrand.' Brands Supported</h4>
            <div class="swiper-container p-b-20 p-t-20">
                <div class="swiper-wrapper">
                    '.$brand.'
                </div>

                <div class="swiper-pagination"></div>

                <div class="swiper-button-next m-t-20"></div>
                <div class="swiper-button-prev m-t-20"></div>
            </div>
            <h2 class="m-0 text-green">₹ '.$total.'</h2>
            <h5 class="m-0 medium-font">Amount Committed</h5>
        </div>
    </div>
    <footer class="text-center">
        <h5 class="sub-heading medium-font m-b-10">'.$totalcust.' People Participated</h5>
        <ul class="social-img p-0">
            '.$list.'
        </ul>
        <p class="copyright p-b-5 text-right">Powered by <span class="medium-font text-green"> Sociocharge</span></p>
    </footer>
</div>
<!-- jQuery (necessary for Bootstraps JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="'.$strSiteUrl.'js/swiper.min.js"></script>
<script>
    var swiper = new Swiper(".swiper-container", {
        slidesPerView:5,
        spaceBetween:15,
        slidesPerGroup:5,
        loop: true,
        loopFillGroupWithBlank: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>');
}	
	
if($_REQUEST['vtype']=='cause')
{
	
	$vendor = $objFunctions->getVendorDetail($_GET['vid'],'cause');
$list = $objFunctions->listRecentCustomer($vendor->vendor_id,6,'cause');

$brand = $objFunctions->listRecentBrands($vendor->vendor_id,'cause',6);
$totalbrand = $objFunctions->sociosContribute($vendor->vendor_id,'totalbrand');
$total = $objFunctions->sociosContribute($vendor->vendor_id,'cause');

$totalcust = $objFunctions->sociosContribute($vendor->vendor_id,'totalcust');
	
	echo('<link href="body{font-family: Open Sans, Noto Sans, sans-serif;color: #777;}" rel="stylesheet">
    <link rel="stylesheet" href="'.$strSiteUrl.'css/swiper.min.css">
    <style type="text/css">
        /*reset*/
        article,aside,details,figcaption,figure,footer,header,hgroup,main,menu,nav,section,summary{display:block}
        mark{color:#000;background:#ff0}
        small{font-size:80%}
        sub,sup{position:relative;font-size:75%;line-height:0;vertical-align:baseline}
        sup{top:-.5em}
        sub{bottom:-.25em}
        img{border:0}
        svg:not(:root){overflow:hidden}
        figure{margin:1em 40px}
        hr{height:0;-webkit-box-sizing:content-box;-moz-box-sizing:content-box;box-sizing:content-box}
        pre{overflow:auto}
        nav ul{list-style:none;}
        a{margin:0;padding:0;font-size:100%;vertical-align:baseline;background:transparent;}
        body{font-family:Open Sans, Noto Sans, sans-serif;color: #777;}
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .light-font{font-weight:300;}
        .medium-font{font-weight:600;}
        .bold,strong,b{font-weight:700;}
        .text-white{color:white;}
        .text-black{color:black;}
        .text-green{color:#33cc00;}
        .green-bg{background-color:#33cc00;}
        .light-grey-bg{background-color:#f7f7f8;}
        .dark-grey-bg{background-color:#181818;}
        .darker-grey-bg{background-color:#131313;}
        .btn-success{background-color: #33cc00;}
        .btn.btn-grey{background-color: #e0e0e0; color: #666; border:1px solid #ccc; }
        .btn.btn-grey:hover,.btn.btn-grey:focus{background-color:#cacaca; color: #666; border-color:#999;}
        .icon{display:inline-block; background-size: cover; vertical-align: middle;}
        a,a:hover,a:focus{text-decoration:none;outline:none;}
        button,input[type="radio"],input[type="checkbox"]{outline: none;}
        img{max-width:100%;}
        .m-5{margin:5px!important;}.m-10{margin:10px!important;}.m-15{margin:15px!important;}.m-20{margin:20px!important;}
        .m-0{margin:0!important;}.m-b-0{margin-bottom:0!important;}.m-b-5{margin-bottom:5px!important;}.m-b-10{margin-bottom:10px!important;}.m-b-15{margin-bottom:15px!important;}.m-b-20{margin-bottom:20px!important;}.m-b-25{margin-bottom:25px!important;}.m-b-30{margin-bottom:30px!important;}.m-b-35{margin-bottom:35px!important;}.m-b-40{margin-bottom:40px!important;}.m-b-45{margin-bottom:45px!important;}.m-b-50{margin-bottom:50px!important;}
        .m-t-0{margin-top:0!important;}.m-t-5{margin-top:5px!important;}.m-t-10{margin-top:10px!important;}.m-t-15{margin-top:15px!important;}.m-t-20{margin-top:20px!important;}.m-t-25{margin-top:25px!important;}.m-t-30{margin-top:30px!important;}.m-t-35{margin-top:35px!important;}.m-t-40{margin-top:40px!important;}.m-t-45{margin-top:45px!important;}.m-t-50{margin-top:50px!important;}
        .p-5{padding:5px!important;}.p-10{padding:10px!important;}.p-15{padding:15px!important;}.p-20{padding:20px!important;}
        .p-0{padding:0!important;}.p-b-0{padding-bottom:0!important;}.p-b-5{padding-bottom:5px!important;}.p-b-10{padding-bottom:10px!important;}.p-b-15{padding-bottom:15px!important;}.p-b-20{padding-bottom:20px!important;}.p-b-25{padding-bottom:25px!important;}.p-b-30{padding-bottom:30px!important;}.p-b-35{padding-bottom:35px!important;}.p-b-40{padding-bottom:40px!important;}.p-b-45{padding-bottom:45px!important;}.p-b-50{padding-bottom:50px!important;}
        .p-t-0{padding-top:0!important;}.p-t-5{padding-top:5px!important;}.p-t-10{padding-top:10px!important;}.p-t-15{padding-top:15px!important;}.p-t-20{padding-top:20px!important;}.p-t-25{padding-top:25px!important;}.p-t-30{padding-top:30px!important;}.p-t-35{padding-top:35px!important;}.p-t-40{padding-top:40px!important;}.p-t-45{padding-top:45px!important;}.p-t-50{padding-top:50px!important;}
        /*code apply widget*/
        body,html{width: 100%;height: 100%;padding: 0;margin: 0;font-family: "Open Sans", sans-serif;color: #485563;background-color: #f1f1f1;}
        .dashboard-widget{width: 100%;height: 100%;display: flex;flex-direction: column;justify-content: flex-start;align-items: stretch;align-content: stretch;}
        .dashboard-widget .header{height: 30px; align-items: center; display: flex; justify-content: flex-end; border-bottom: 1px solid #dedede;padding:3px 15px;}
        .dashboard-widget .header .date-time{font-size: 14px;}
        .dashboard-widget .header .date-time span{background-color: #dadcde; border-radius:4px; display: inline-block; padding:1px 5px; margin-left: 5px;}
        footer{height: auto;}
        h5.sub-heading{font-size: 14px; color: #848484;}
        .social-img{display: flex;align-items: center;justify-content: center;flex-direction: row;flex-wrap: wrap;align-content: stretch; margin: 0 auto;}
        .social-img li{width: 40px;height: 40px; border-radius: 32px;overflow: hidden; position: relative; margin: 0 2px 5px;}
        .social-img li img{width: 100%;}
        .social-img li .caption{position: absolute; color: #b3b3b3; background-color:rgba(0, 0, 0, 0.5); width: 100%; height:40px; line-height:40px; top: 0; left: 0; font-size: 11px;}
        .contant{flex:1; display: flex; width: 100%;justify-content: center;align-items: center;}
        .contant .info-contant{width: 100%;}
        .contant .info-contant figure img{display: inline-block; background-color: white; -webkit-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);-moz-box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);box-shadow: 2px 1px 4px 1px rgba(0,0,0,0.2);}
        .contant .info-contant figure img.circle{border-radius: 100%;}
        .contant .info-contant figure img.round{border-radius:4px;}
        .swiper-container {max-width:100%;height:80px;margin: 0 auto;overflow: hidden;}
        .swiper-slide {display: -webkit-box;display: -ms-flexbox;display: -webkit-flex;display: flex;-webkit-box-pack: center;-ms-flex-pack: center;-webkit-justify-content: center;justify-content: center;-webkit-box-align: center;-ms-flex-align: center;-webkit-align-items: center;align-items: center;width: 50px; height: 50px;}
        .swiper-button-next, .swiper-button-prev{background-size: 20px 25px;outline: none;}
        .swiper-button-next{right:50%; margin-right: -55px;}
        .swiper-button-prev{left:50%; margin-left: -55px;}
        .copyright{font-size: 11px; color: #9ca3aa;  padding: 0 15px;}
        .copyright>span{padding-left: 3px;}
    </style>
 <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesnt work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

<div class="dashboard-widget">
    <div class="header">
        <p class="date-time medium-font">'.date('d/m/Y').' <span>'.date('h:i A').'</span></p>
    </div>
    <div class="contant">
        <div class="info-contant text-center">
            <figure class="m-b-5">
                <img src="'.$strSiteUrl.'members/upload/'.$vendor->logo.'" class="circle p-15" width=80 height=80>
            </figure>
            <h4 class="medium-font m-t-0 m-b-5">'.$totalbrand.' Brands Supported</h4>
            <div class="swiper-container p-b-20 p-t-20">
                <div class="swiper-wrapper">
                    '.$brand.'
                </div>

                <div class="swiper-pagination"></div>

                <div class="swiper-button-next m-t-20"></div>
                <div class="swiper-button-prev m-t-20"></div>
            </div>
            <h2 class="m-0 text-green">₹ '.$total.'</h2>
            <h5 class="m-0 medium-font">Amount Committed</h5>
        </div>
    </div>
    <footer class="text-center">
        <h5 class="sub-heading medium-font m-b-10">'.$totalcust.' People Participated</h5>
        <ul class="social-img p-0">
            '.$list.'
        </ul>
        <p class="copyright p-b-5 text-right">Powered by <span class="medium-font text-green"> Sociocharge</span></p>
    </footer>
</div>
<!-- jQuery (necessary for Bootstraps JavaScript plugins) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="'.$strSiteUrl.'js/swiper.min.js"></script>
<script>
    var swiper = new Swiper(".swiper-container", {
        slidesPerView:5,
        spaceBetween:15,
        slidesPerGroup:5,
        loop: true,
        loopFillGroupWithBlank: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>');
}


?>