<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objFunctions 	= new Functions();
//die("testing");
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();
$n=10;
if($_REQUEST['accept']=='1' or $_REQUEST['reject']=='1')
{
	$objUsers->updFrnd($_REQUEST);
}
if($_SESSION['username']=='')
    header("Location: index.php");
$userdetail = $objUsers->getUserDetail($_SESSION['uid']);
$totalcont = $objFunctions->sociobyCustomer($_SESSION['uid']);
if(isset($_GET['id']) && !empty($_GET['id'])){
$id = $_GET['id'];
}else{
$id = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<style type="text/css">
    .activeFilter{
                /*background-color: #33cc00;
                color: #fff!important;*/
                color: #777 !important;
                font-weight: 900!important;
            }
@media only screen and (max-width: 600px) {
  .alert-msg{
                padding: 5px!important;
            }
            .alert-msg > div { 
  display: block!important; 
}
}

        </style>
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
                                <li>My activities</li>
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
                        <div class="row m-r-0 m-l-0 m-b-15">
                            <div class="col-md-10 col-xs-10 col-sm-10 col-lg-10  m-0 p-0">
                                <div class="btn-group pull-left">
                                    <a href="#" class="text-uppercase btn text-left grey-color postFilter activeFilter" data-val="All" id="allFilter" style="color: #8f9090;font-size:12px;">All</a>

                                    <a class="text-uppercase btn text-left grey-color postFilter" id="problemFilter" data-val="Problem" style="font-size: 12px;color: #8f9090;" href="#"> Problem</a>

                                    <a href="#" id="postFilter" class="text-uppercase btn text-left grey-color postFilter" data-val="Post" style="color: #8f9090;font-size:12px;">Post</a>
                                </div>
                                <!-- <hr class="m-t-15"> -->
                            </div>
                        </div>
                        <div class="card">
                           <input type="hidden" name="postno" id="postno" value="1">
                           <div class="card-body p-20 p-t-10 p-b-10 m-b-10" id="sortActivity">
                            <?php #$objUiUsers->activity();?>  
                        </div> 
                         <h3 id="notFound" style="text-align:center; font-size:12px; color:#ccc;" class="hidden">No User Activity Found</h3>
                         <h4 style="text-align:center; font-size:12px; color:#ccc;"><a id="clickmore" style="color:#33cc00" href="javascript:;">View More activity</a></h4>
                        <h4 style="text-align:center; font-size:12px; color:#ccc;"><a style="color:#33cc00" href="https://www.sociocharge.com/profile.php"><i class="glyphicon glyphicon-arrow-left"></i> Back</a></h4>
                    </div>
                </div>
            </div>
        </div>
    </section> 

    <?php include("footer.php")?>
    <script>
        $(document).ready(function(){  
            var nn='';
            $.ajax({
                url: 'ajax/activitySorting.php?nn=1&mn=<?php echo $n;?>&id=<?php echo $id;?>',
                type: 'POST',
                success: function (data) {
                    if(data == 2){
                        $("#notFound").removeClass('hidden');
                        $("#clickmore").hide();
                    }else{
                        $("#sortActivity").append(data); 
                        $("#notFound").addClass('hidden');
                        $("#clickmore").show();   
                    }
                },
                cache: false,
                contentType: false,
                processData: false
            });

$(document).on("click", '#clickmore', function(){ 
        var pn = $("#postno").val(); 
        var filter_by = $(".activeFilter").attr("data-val");
        // alert(filter_by); 
        // var cmnt = $("#shareid"+id).val(); 
        nn = parseInt(pn)+1;
        $("#postno").val(nn);
        //alert(pn+" tess "+nn);
        $.ajax({
            url: 'ajax/activitySorting.php?nn='+nn+'&mn=<?=$n?>&id=<?php echo $id;?>&filter_by='+filter_by,
            type: 'POST',
            success: function (data) {
                 if(data == 2){
                        $("#notFound").removeClass('hidden');
                        $("#clickmore").hide();
                    }else{
                        $("#sortActivity").append(data);    
                        $("#notFound").addClass('hidden');
                        $("#clickmore").show();
                    }
                //$("#sharemsg"+id).html("You have shared this post successfully.");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    }); 

            $(".notification-list").click(function(){
                $(this).addClass('alert-default');
            });

            $(document).on("click", '#allFilter', function(){
                $('#allFilter').removeClass('activeFilter');
                $('#allFilter').addClass('activeFilter');
                $('#postFilter').removeClass('activeFilter');
                $('#problemFilter').removeClass('activeFilter');
            });

            $(document).on("click", '#postFilter', function(){
                $('#allFilter').removeClass('activeFilter');
                $('#postFilter').addClass('activeFilter');
                $('#problemFilter').removeClass('activeFilter');
            });

            $(document).on("click", '#problemFilter', function(){
                $('#allFilter').removeClass('activeFilter');
                $('#postFilter').removeClass('activeFilter');
                $('#problemFilter').addClass('activeFilter');
            });

            $(document).on("click", '.postFilter', function(){
                $("#postno").val(1);
                $("#sortActivity").html(''); 
                var pn = $("#postno").val();
                var filter_by = $(this).attr("data-val");  
                var id = "<?php echo $id;?>";  
                    nn = parseInt(pn);
            $.ajax({
                type: "POST",
                url: "ajax/activitySorting.php?nn="+nn+"&mn=<?=$n?>",
                data: {filter_by:filter_by,id:id},
                success: function(data)
                {  
                    if(data == 2){
                        $("#notFound").removeClass('hidden');
                        $("#clickmore").hide();
                    }else{
                        $("#sortActivity").append(data); 
                        $("#notFound").addClass('hidden');
                        $("#clickmore").show();   
                    }                        
                }
            });
        });
        }); 
    </script>
</body>
</html>