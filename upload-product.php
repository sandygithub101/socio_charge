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

if($_REQUEST['submit']!='')
{
	$bol = $objProducts->addProduct($_REQUEST);
	if($bol=='Image not')
	header("Location: upload-product.php?notimg=1");
	else
	header("Location: product-uploaded.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Upload Product</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Upload Product</h3>
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
             <?php $objUiProducts->leftProdMenu(1) ?>
            <div class="col-md-9">
                <div class="row">
                  <!-- Column -->
                  <div class="col-lg-12 col-md-12">
                    <div class="card">
                      <div class="card-body p-20">
                        <div class="form-wrap form-wrap2">
                        <?php if($_REQUEST['notimg']=='1'){ echo("Your image was not uploaded successfully due to more than 2 mb.<br>"); }?>
                                <?php $objUiProducts->addProduct()?>
                              </div>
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
</body>
</html>