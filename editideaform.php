<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/users.php";

require_once $strSiteAbsPath."classes/main/ui_users.php";

$objFunctions 	= new Functions();

$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
if($_SESSION['username']=='')
header("Location: index.php");

if($_REQUEST['submit']!='')
{
	$objUsers->addIdea($_REQUEST);
	header("Location: editidea.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
 <script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript">
// jQuery Document
$(document).ready(function() {
	var s=600;d=3000;
            $('#problem_solve').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc1').text(s - len);
            });
			$('#how_solve').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc2').text(s - len);
            });
			$('#how_differ').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc3').text(s - len);
            });
			$('#major_challenge').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc4').text(s - len);
            });
			$('#competition').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc5').text(s - len);
            });
			$('#team').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc6').text(s - len);
            });
			
			
			$('input[type="checkbox"]').click(function(){
            if($(this).prop("checked") == true){
				
				//document.frmAddArticle.descr.value  = mceu_23.getHTMLBody()
				$("#submit").removeAttr('disabled');
            }
            else if($(this).prop("checked") == false){
				$("#submit").attr('disabled','disabled');
            }
        });
		
		});
		
		
 </script> 
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Edit idea</li>
                </ul>
                
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
        <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
            
            <div class="col-md-9">
                <!--<div class="card">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                        <h4 class="medium-font">Edit Profile</h4>
                    </div>
                </div>-->
                <div class="card">
                    <div class="card-body p-20">
                        <div class="row">
                            <div class="col-lg-12 p-t-15">
                            <?php $objUiUsers->editIdea($arr);?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include("footer.php")?>
<script src="js/switchery.js"></script>
<script>
$(function() {
    // Switchery
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch').each(function() {
        new Switchery($(this)[0], $(this).data());
    });
});

</script>
</body>
</html>