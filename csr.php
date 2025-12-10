<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
//$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();


$_SESSION['code'] = $_REQUEST['code'];
$cid = explode("-",$_REQUEST['cid']);

if(sizeof($cid)==2){
$catid = $cid[sizeof($cid)-2];
if($cid[sizeof($cid)-1]=='newest')
$oby = " order by vendor_id desc";
elseif($cid[sizeof($cid)-1]=='highest')
$oby = " order by rating desc";
}
else
$catid = $cid[sizeof($cid)-1];
//die($catid);
//die($strSiteAbsPath."classes/common/functions.php");
if($catid=='0')
$catname = 'All';
else
$catname = $objFunctions->getCategoryDetail($catid);


$products = $objProducts->listCSR();

if($catid !='' and $catid !='0') $c = $catid;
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
			$('.loader').show();
			var dataString = 'cids='+cids+'&ctype=csr&keyword='+keyword;
			//alert('getcats.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/getcats.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$('.loader').hide();
			$("#csr").html(data);
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
		
		
	});
	
	$(".paging").click(function(){
           
        var s = $(this).attr("title");
		var cp = $("#cur_page").val();
		if(s=='Prev') n=parseInt(cp)-1;
		else if(s=='Next') n=parseInt(cp)+1;
		else n = s;
		
		var cat = [];
		$("input:checkbox[name=searchcat]:checked").each(function(){
   			 cat.push($(this).attr('value'));
			});
		
			var cids = cat.join(",")
			$("#catids").val(cids);
			  keyword = $("#keyword").val();
			$('.loader').show();
		$(".paging").removeClass('active');
		var dataString = 'cids='+cids+'&ctype=cause&keyword='+keyword+'&n='+n;
		//alert('getcats.php?'+dataString);
		//alert(pid+" "+uid);
		$.ajax({
			type: "POST",
			url: "/getcats.php",
			data:dataString,
			success: function(data){
			//	alert(data);
			$("#id"+n).addClass('active');
			$("#cur_page").val(n);
				$('.loader').hide();
				$('#paging').show();
				$("#causes").html(data);
				 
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
			var dataString = 'cids='+cids+'&ctype=cause&keyword='+keyword;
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
	
	$(".ratereview").click(function(e){
		
		var id = $(this).attr('id');
		$("#vid").val(id);
		$("#reviewmsg").html('');
	});
	$("#submit1").click(function(e){
		var vid = $("#vid").val();
		var rating = $("#rating").val();
		var title = $("#title").val();
		var comment = $("#comment").val();
		var dataString = 'vid='+vid+"&rating="+rating+"&title="+title+"&comment="+comment;
		//	alert('updrr.php?'+dataString);
			$.ajax({
		type: "POST",
		url: "/updrr.php",
		data: dataString,
		success: function(data){
			//alert(data);
			$("#rating").val('');
			$("#title").val('');
			$("#comment").val('');
			$("#reviewmsg").html(data);
			
			//$("#que").hide();
			//$("#quetype").hide();
		}
		});
		
	});
	
 });
</script>
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto p-b-20">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-0 p-0">
                <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                <li>NGO projects</li>
            </ul>
            <!--<h2 class="text-white m-t-0">Social Causes</h2>
            <h5 class="text-white m-b-20 p-b-20 cat-short-info text-justify">Causes that need our attention</h5>-->
        </div>
    </div>
</section>
<!--<section class="light-grey-bg p-b-15 p-t-15">
    <div class="container">
        <div class="search-form">
            <input type="text" class="search-input" id="keyword" name="keyword" placeholder="Search your favorites causes...">
            <button class="search-btn" id="searchcso" name="searchcso"><i class="icon i-search"></i></button>
        </div>
    </div>
</section>-->
<section class="light-grey-bg">
    <br><div class="container">
        <div class="row m-b-20">
            <div class="col-md-3 tags">
                <aside class="widget widget-categories">
                    <h3 class="sidebar-title m-0">CAUSES</h3>
                    <ul class="list-unstyled sidebar-menu m-t-10" id="filters">
                        <?php $objFunctions->Categories('csr',$catid)?>                        
                    </ul>
                </aside>
            </div>
            <div class="col-md-9 col-sm-12" id="causes">
                <div class="loader" style="display:none"><div class="img"><img src="/img/preloader.gif" id="loading-image"></div></div>
                <div class="col-lg-12 m-b-10">
                    <div class="row">
                        <div class="col-md-6 col-xs-6">
                           <h3 class="text-black m-t-0 m-b-5">NGO projects</h3><!-- <p class="m-b-0 short-label"><span class="hidden-xs">Showing</span> 1 to 12 of 22 total</p>-->
                        </div>
                        <div class="col-md-6 col-xs-6 text-right">
                            <ul class="list-inline">
                                <li class="hidden-xs">Sort by:</li>
                                <li>
                                    <div class="dropdown">
                                        <button class="btn btn-default dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Sort by options
                                            <!--<span class="caret"></span>-->
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                                            <li><a href="#" id="newest" title="newest">Funds needed</a></li>
                                            <li><a href="#" id="highest" title="highest">Recency</a></li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="causes-item-wrap results" id="csr">
                <div class="loader" style="display:none"><div class="img"><img src="/img/preloader.gif" id="loading-image"></div></div>
                    <?php $objUiProducts->listCSR($products,$ptype) ?>
                    
                    
                </div>
                
            </div>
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
              <?php if($_SESSION['uid']!=''){
		//	$contBrand = $objFunctions->brandSupport();	
				?>
               <div class="reviewmsg" id="reviewmsg"></div> 
            <form name="frmrate" method="post">
            <input type="hidden" id="vid" name="vid" value="">
                <div class="modal-body">
                    <div class="form-group">
                        <!--<label>Give Rating</label>-->
                        <input id="rating" value="0" type="text" name="rating" class="rating" data-min=0 data-max=5 data-step=0.2 data-size="sm" required title="">
                    </div>
                    <div class="form-group">
                        <!--<label>Title</label>-->
                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter your title">
                    </div>
                    <div class="form-group m-b-0">
                        <!--<label>Comment</label>-->
                        <textarea class="form-control" rows="3" id="comment" name="comment" placeholder="Enter your comment"></textarea>
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" name="submit" id="submit1" class="btn btn-primary">Submit</button>
                </div>
            </form>
            <?php } else{?>
             <div class="modal-body">
             Kindly Login First
             </div>
            
            <?php }?>
        </div>
    </div>
</div>
<?php include("footer.php")?>
<link href="/css/star-rating.css" media="all" rel="stylesheet" type="text/css"/>
<script src="/js/star-rating.js" type="text/javascript"></script>



</body>
</html>