<!--<footer>
    <div class="container-fluid dark-grey-bg">
        <div class="container footer-link">
            <div class="col-md-3 col-sm-3"><img src="<?=$strImageUrl?>footer-logo.svg"></div>
            <div class="col-md-3 col-sm-3 address">
                <p class="m-b-0">409, Tara Nagar, Dwarka,<br>
                    New Delhi - 110078</p>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 contact-info">
                    <li>Phone: <a href="tel:+91 99532 79997">+91 99532 79997</a></li>
                    <li>Email : <a href="mailto:hemant@sociocharge.com">hemant@sociocharge.com</a></li>
                </ul>
            </div>
            <div class="col-md-3 col-sm-3">
                <ul class="list-unstyled m-b-0 link">
                    <li><a href="about-us.php">About Us</a></li>
                    <li><a href="/blog/" target="_blank">Blog</a></li>
                    <li><a href="<?=$strSiteUrl?>leadership.php">Leadership</a></li>
                    <li><a href="#" data-toggle="modal" data-target="#contactUs">Contact us</a></li>
                    <li><a href="<?=$strSiteUrl?>faq.php">FAQs</a></li>
                    <li><a href="<?=$strSiteUrl?>concept-case-studies.php">Concept Case Studies</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container-fluid darker-grey-bg">
        <div class="container footer-bottom">
            <div class="col-md-6 col-sm-6"><p class="m-b-0 copyright">Copyrights ©sociocharge 2018</p></div>
            <div class="col-md-6 col-sm-6">
                <ul class="list-inline social m-b-0 p-b-0">
                    <li><a href="https://www.facebook.com/sociocharge/" target="_blank"><i class="icon i-facebook"></i></a></li>
                    <li><a href="https://twitter.com/sociocharged" target="_blank"><i class="icon i-twitter"></i></a></li>
                    <li><a href="https://www.linkedin.com/company/sociocharge/" target="_blank"><i class="icon i-linkedin"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>-->
<div id="gdprbx">
    <div class="cookiebox">
        This website uses cookie or similar technologies, to enhance your browsing experience and provide personalised recommendations. By continuing to use our website, you agree to our 
        <a href="/terms-conditions.php" target="_blank">Privacy Policy</a> and <a href="/terms-conditions.php" target="_blank">Cookie Policy</a>.
    </div>
    <a id="close" href="JavaScript:void(0)" class="closeCookie">Accept</a>
</div>
<style> 
    #gdprbx{display:none;padding:10px;position:fixed;bottom:-100px;z-index:9999;left:0;right:0;background:#fff;box-shadow:0 0 6px #a99e9e1c;text-align:center;animation:slideup 5s 1s 1 ease forwards;-webkit-animation:slideup 5s 1s 1 ease forwards;-moz-animation:slideup 5s 1s 1 ease forwards}
    #gdprbx .closeCookie{background:#33cc00;padding:4px 0 6px;color:#fff;border-radius:20px;font-size:12px;display:block;width:77px;margin:6px auto 0 auto; text-transform:uppercase;}
    .cookiebox{padding:3px 0;font-size:14px;line-height:22px;color:#777575;max-width:1200px;margin:0 auto}
    .cookiebox a{color:#33cc00;font-weight:700}
    @keyframes slideup{100%{transform:translateY(-100px)}}
    @-webkit-keyframes slideup{100%{-webkit-transform:translateY(-100px)}}
    @-moz-keyframes slideup{100%{-moz-transform:translateY(-100px)}}
</style>
<?php if($page1==''){?>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<!-- <script src="<?=$strJsUrl?>jquery.min.js"></script> -->
<script>
// Sidebar hamburger
$(".hambur>a,#hamburger_m").click(function(){
    $(".sidebar_nav_main").fadeIn();
    //$(".hamburger").hide();
    $("body").addClass("overflow");
    event.preventDefault();
});
$(".close_a, .overlay_nav").click(function(){
    $(".sidebar_nav_main").fadeOut();
    $("body").removeClass("overflow");
});
</script>
<script>
$(window).load(function() {
    // Animate loader off screen
    $(".loading-screen").fadeOut("slow");
});
</script>
<script type="text/javascript">
    $(document).ready(function() {
        // If the 'hide cookie is not set we show the message
        if (!readCookie('hide')) 
        {
            $('#gdprbx').show();
        }
        // Add the event that closes the popup and sets the cookie that tells us to
        // not show it again until one day has passed.
        $('#close').click(function() 
        {
            $('#gdprbx').hide();
            createCookie('hide', true, 60);
            return false;
        });
    });

    // ---
    // And some generic cookie logic
    // ---
    function createCookie(name,value,days) {
    if (days) {
        var date = new Date();
        date.setTime(date.getTime()+(days*24*60*60*1000));
        var expires = "; expires="+date.toGMTString();
    }
    else var expires = "";
    document.cookie = name+"="+value+expires+"; path=/";
    }

    function readCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for(var i=0;i < ca.length;i++) {
        var c = ca[i];
        while (c.charAt(0)==' ') c = c.substring(1,c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
    }
    return null;
    }
</script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="https://www.sociocharge.com/js_ini/less.min.js" defer></script>
<script src="https://www.sociocharge.com/js_ini/bootstrap.min.js" defer></script>
<!-- <link rel="stylesheet" href="https://www.delac.io/wow/css/libs/animate.css"> -->
<!-- <script src="https://www.delac.io/wow/dist/wow.min.js"></script> -->
<!-- Include all compiled plugins (below), or include individual files as needed -->
<!-- <script>
    new WOW().init();
</script> -->
<!-- <script src="js/TweenMax.min.js"></script>
<script src="js/TweenMax_custom.js"></script> -->
<!--<script src="<?/*=$strJsUrl*/?>owl.carousel.js"></script>-->
<script src="<?=$strJsUrl?>script.js" defer></script>
<?php }?>
<style>body{display:block!important;}</style>