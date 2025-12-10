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
	$objProducts->addProduct($_REQUEST);
	header("Location: product-uploaded-edit.php?pid=".$_REQUEST['pid']);
}
$row = $objProducts->getProductDetail($_REQUEST['pid']);
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Product Uploaded</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Product Uploaded</h3>
            </div>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container p-t-20">
        <div class="row m-b-20">
           <?php $objUiProducts->leftProdMenu() ?>
            <div class="col-md-9">
                <!-- Info box -->
        <!-- ============================================================== -->
        <div class="row">
          <!-- Column -->
          <div class="col-lg-12 col-md-12">
            <div class="card">
              <div class="card-body p-20">
                <div class="row">
                  <div class="col-lg-4 col-md-4">
                    <div class="relative">
                    <?php $img = explode(",",$row->image);?>
                      <div id="amazingslider-wrapper-1" class="m-b-40">
                        <div id="amazingslider-1" style="display:block;position:relative;margin:0 auto;">
                          <ul class="amazingslider-slides" style="display:none;">
                          <?php 
												$i=1;
												foreach($img as $im){
													if($i==1) $as = " active";
													else $as ='';
													?>
                                                    <li><a href="<?=$strMainUploadUrl.$im?>" class="html5lightbox"><img src="<?=$strMainUploadUrl.$im?>" alt="" title="" class="img-responsive" /></a> </li>
                                                <?php $i++;}?>
                          </ul>
                          <ul class="amazingslider-thumbnails" style="display:none;">
                          <?php 
						  $img = explode(",",$row->image);
												$i=1;
												foreach($img as $im){
													if($i==1) $as = " active";
													else $as ='';
													?>
                                                    <li><img src="<?=$strMainUploadUrl.$im?>" alt="" title="" /></li>
                                                    
                                                <?php $i++;}?>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End of product slider -->
                  <div class="col-lg-8 col-md-8">
                    <div class="form-wrap form-wrap2">
                                <form  class="form-horizontal" name="profile" method="post" enctype="multipart/form-data">
            <input type="hidden" name="userid" value="<?=$_SESSION['uid']?>" />
                                <input type="hidden" name="pid" value="<?=$_REQUEST['pid']?>">
                                    <ul class="list-inline edit-thumb">
                                        <?php 
						  $img = explode(",",$row->image);
												$i=1;
												foreach($img as $im){
													if($i==1) $as = " active";
													else $as ='';
													?>
                                                     <li id="im<?=$i?>">
                                            <a href="javascript:void()"><i class="icon close-thumb" id="<?php echo($_REQUEST['pid']."-".$i)?>"></i></a>
                                            <img src="<?=$strMainUploadUrl.$im?>">
                                        </li><?php $i++;}?>
                                    </ul>
                                <div class="form-group m-b-0">
                                    <div class="col-sm-12 col-xs-12 m-b-15">
                                        <div class="upload-photo">
                                            <label class="m-b-5">Upload another image</label>
                                            <input type="file" name="image1" id="image1" class="dropify" />
                                        </div>
                                    </div>
                                </div>
                                  <div class="form-group m-b-0">
                                    <div class="col-md-6 col-xs-12 m-b-15">
                                        <label class="control-label font-14 m-b-5">Product title</label>
                                        <input type="text" name="title" class="form-control"  placeholder="Enter product title" value="<?=$row->title?>">
                                      </div>
                                      <div class="col-sm-6 col-xs-12 m-b-15">
                                        <label class="control-label font-14 m-b-5">Product bought</label>
                                        <select name="buyyear" class="form-control font-14 m-b-5" data-style="btn-default btn-outline">
                                            <option value="">Select product bought year</option>
                                             <?php for($y=1980;$y<=date('Y');$y++){?>
                                            <option value="<?=$y?>" <?php if($row->buy_year==$y){?>selected<?php }?> ><?=$y?></option>
                                            <?php }?>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="form-group row m-b-15">
                                    <div class="col-sm-12">
                                      <label class="col-12 p-t-0 m-b-5">Description</label>
                                      <textarea class="form-control" name="descr" rows="5"><?=$row->description?></textarea>
                                    </div>
                                  </div>
                                  <div class="form-group row m-l-0 m-b-10">
                                    <div class="col-md-6 col-xs-12 m-b-10">
                                      <div class="p-l-15 p-r-15">
                                        <input type="checkbox" name="opengive" value="1" <?php if($row->prod_status=='Open to Give'){?>checked<?php }?> class="js-switch" data-color="#4886ff" data-size="small">
                                        <label class="m-l-10"> Open to give</label>
                                      </div>
                                    </div>
                                    <div class="col-md-6  col-xs-12 text-right">
                                      <div class="p-l-15 p-r-15">
                                        <button type="submit" name="submit" value="Submit" class="btn waves-effect waves-light btn-rounded btn-success">Save</button>
                                        <button type="button" class="btn btn-rounded waves-effect waves-light btn-outline-default">Cancel</button>
                                      </div>
                                    </div>
                                  </div>
                                </form>
                              </div>
                  </div>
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
    });
	$('.close-thumb').on('click', function(e) {
       id1 = $(this).attr("id");
	   var dataString = 'im='+id1;
			//	alert(dataString);
			$.ajax({
		type: "POST",
		url: "delimage.php",
		data: dataString,
		success: function(data)
		{
		//	alert(data);
			$("#im"+data.trim()).hide();
		}
		});
    });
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