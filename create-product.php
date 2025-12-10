<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();

$objProducts = new AllProducts();
$objUiProducts = new UiProducts();
if($_SESSION['username']=='')
header("Location: index.php");


$allowuser = $objFunctions->getUserDetail($_SESSION['uid']);
if($allowuser->address1=='' or $allowuser->zip=='')
{
	echo("<script>alert('Kindly complete your profile first.');
	window.location='/editprofile.php';
	</script>");
}


if($_REQUEST['submit']!='')
{
	$objProducts->setUserDetail($_REQUEST);
	header("Location: profile.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
    <!-- added by hemant, as there was error can not find $ -->
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Give for free</li>
                </ul>
               
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
            <?php $objUiProducts->leftProdMenu() ?>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="chat chat-start create-product-col">
                          <div class="loader-view text-center">
                                <i class="icon create-product"></i>
                                <?php $userd = $objFunctions->getUserDetail($_SESSION['uid']);
							if($userd->zip!=''){?>
                                <h2 class="medium-font chat-start-heading">Click here to start <a href="upload-product.php">Upload Product</a></h2>
                                <?php } else{?>
                                 <h2 class="medium-font chat-start-heading">Kindly complete your <a href="/editprofile.php">Profile</a></h2>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>                    
            </div>
      <!-- Column -->
    </div>
  </div>
</section>
<?php include("footer.php")?>
<!-- product jquery -->
<script src="js/product-slider.js"></script>
<script src="js/product-slider.init.js"></script>
<!-- jQuery file upload -->
<script src="js/dropify.min.js"></script>
<script src="js/switchery.js"></script>
<script>
$(function() {
    // Basic
    $('.dropify').dropify();

    // Translated
    $('.dropify-fr').dropify({
        messages: {
            default: 'Glissez-déposez un fichier ici ou cliquez',
            replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
            remove: 'Supprimer',
            error: 'Désolé, le fichier trop volumineux'
        }
    });

    // Used events
    var drEvent = $('#input-file-events').dropify();

    drEvent.on('dropify.beforeClear', function(event, element) {
        return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
    });

    drEvent.on('dropify.afterClear', function(event, element) {
        alert('File deleted');
    });

    drEvent.on('dropify.errors', function(event, element) {
        console.log('Has Errors');
    });

    var drDestroy = $('#input-file-to-destroy').dropify();
    drDestroy = drDestroy.data('dropify')
    $('#toggleDropify').on('click', function(e) {
        e.preventDefault();
        if (drDestroy.isDropified()) {
            drDestroy.destroy();
        } else {
            drDestroy.init();
        }
    })
});
$(function() {
    // Switchery
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch').each(function() {
        new Switchery($(this)[0], $(this).data());
    });

});
</script>
<script src="js/script.js"></script>
</body>
</html>