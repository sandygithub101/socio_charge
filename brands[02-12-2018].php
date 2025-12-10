<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
$_SESSION['code'] = $_REQUEST['code'];
$cid = explode("-",$_REQUEST['cid']);

if(sizeof($cid)==3){
$catid = $cid[sizeof($cid)-2];
if($cid[sizeof($cid)-1]='newest')
$oby = "order by vendor_id desc";
elseif($cid[sizeof($cid)-1]='highest')
$oby = "order by rating desc";
}
else
$catid = $cid[sizeof($cid)-1];
//die($catid);
//die($strSiteAbsPath."classes/common/functions.php");
$catname = $objFunctions->getCategoryDetail($catid);

if($catid !='') $c = $catid;
else $c='All'; 
//die('test12345');
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<script language="javascript" src="//code.jquery.com/jquery-1.8.3.js"></script>
 <script type="text/javascript">


    $(window).load(function(){
      
$(document).ready(function () {
           

            $('div.tags').find('input:checkbox').live('click', function () {
                $('.results > li').hide();
                if($('div.tags').find('input:checked').length > 0){
                $('div.tags').find('input:checked').each(function () {
                    $('.results > li.' + $(this).attr('rel')).show();
                });
                }
                else{
                    $('.results > li').show();
                }
            });
			
			
			
			
			
        });
		
		      

    });
	
	$(document).ready(function () {
	$("input[type='checkbox'],#searchcso").click(function(e){
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  keyword = $("#keyword").val();
			$('#loading-image').show();
			var dataString = 'cids='+cids+'&ctype=brand&keyword='+keyword;
			//alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('#loading-image').hide();
			$("#causes").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	$("#keyword").on("keypress", function(e){
		 if (e.keyCode == 13) {
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  keyword = $("#keyword").val();
			$('.loader').show();
			var dataString = 'cids='+cids+'&ctype=brand&keyword='+keyword;
			//alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('.loader').hide();
			$("#causes").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		 }
		
		
	});
	/*$("#newest,#highest").click(function(e){
			var cids = $("#catids").val();
			ctype = $(this).attr('title'); 
			var dataString = 'cids='+cids+"&ctype="+ctype;
			alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			alert(data);
			$("#causes").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});*/
 });
</script>
<body>
<?php include("header.php")?>
<section class="sub-header auto p-b-25">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-15 p-0">
                <li><a href="<?=$strSiteUrl?>">Home</a></li>
                <li>Brands Supporting Causes</li>
            </ul>
            <!--<h2 class="text-white m-t-0">Brands Supporting Causes</h2>
            <h5 class="text-white m-b-20 p-b-20 cat-short-info text-justify">Socially conscious businesses supporting causes with their customers</h5>-->
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container">
        <div class="search-form">
            <input type="text" class="search-input" id="keyword" name="keyword" placeholder="Search your favorites brands...">
            <button class="search-btn" id="searchcso" name="searchcso"><i class="icon i-search"></i></button>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container">
        <div class="row m-b-20">
            <div class="col-md-3">
                <aside class="widget widget-categories">
                    <h3 class="sidebar-title m-0">Business types</h3>
                    <ul class="list-unstyled sidebar-menu m-t-10">
                      <?php $objFunctions->Categories('brand',$catid)?>
                    </ul>
                </aside>
            </div>
            <div class="col-md-9 col-sm-12" id="causes">
                <img src="/img/download.png" id="loading-image" style="display:none">
                 <?php $objFunctions->listAllBrands($c,$oby) ?>
            </div>
        </div>
    </div>
</section>
<!-- Modal -->
<div class="modal fade" id="rateReview" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Ratings and Reviews</h4>
            </div>
            <form>
                <div class="modal-body">
                    <div class="form-group">
                        <!--<label>Give Rating</label>-->
                        <input id="input-21b" value="0" type="text" class="rating" data-min=0 data-max=5 data-step=0.2 data-size="sm" required title="">
                    </div>
                    <div class="form-group">
                        <!--<label>Title</label>-->
                        <input type="text" class="form-control" placeholder="Enter your title">
                    </div>
                    <div class="form-group m-b-0">
                        <!--<label>Comment</label>-->
                        <textarea class="form-control" rows="3" placeholder="Enter your comment"></textarea>
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include("footer.php")?>
<link href="/css/star-rating.css" media="all" rel="stylesheet" type="text/css"/>
<script src="/js/star-rating.js" type="text/javascript"></script>
</body>
</html>