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
	$("input[type='checkbox']").click(function(e){
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  
			$('#loading-image').show();
			var dataString = 'cids='+cids;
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
                <li>Social Causes</li>
            </ul>
            <!--<h2 class="text-white m-t-0">Social Causes</h2>
            <h5 class="text-white m-b-20 p-b-20 cat-short-info text-justify">Causes that need our attention</h5>-->
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container">
        <div class="search-form">
            <input type="text" class="search-input" placeholder="Search your favorites causes...">
            <button class="search-btn"><i class="icon i-search"></i></button>
        </div>
    </div>
</section>
<section class="light-grey-bg">
    <div class="container">
        <div class="row m-b-20">
            <div class="col-md-3 tags">
                <aside class="widget widget-categories">
                    <h3 class="sidebar-title m-0">Causes</h3>
                    <ul class="list-unstyled sidebar-menu m-t-10" id="filters">
                        <?php $objFunctions->Categories('cause',$catid)?>
                        
                    </ul>
                </aside>
            </div>
            <div class="col-md-9 col-sm-12" id="causes">
                <img src="/img/download.png" id="loading-image" style="display:none">
                        <?php $objFunctions->listAllCauses($c,$oby) ?>
                        
                         <!--<nav aria-label="Page navigation" class="text-center pagination-nav">
                        <ul class="pagination">
                            <li>
                                <a href="#" aria-label="Previous">
                                    <i class="icon i-paging-arrow-left"></i>
                                </a>
                            </li>
                            <li><a href="#" class="active">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li>
                                <a href="#" aria-label="Next">
                                    <i class="icon i-paging-arrow-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>-->
                       </div>
            </div> 
                    
        </div>
    </div>
</section>
<?php include("footer.php")?>

</body>
</html>