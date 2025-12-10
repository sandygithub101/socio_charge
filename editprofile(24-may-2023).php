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

if($_SESSION['uid']!='')
{
    $userdetail = $objUsers->getUserDetail($_SESSION['uid']);
}

if($_REQUEST['submit']!='')
{
	$objUsers->setUserDetail($_REQUEST);
	header("Location: profile.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?> 
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
<style type="text/css">
    .removeTag, .insertTag{
            color:#fff;
            padding:5px;
            margin-left:5px;
            border-left:1px solid #f2eaea54;
            width: 25px;
            display: inline-block;
            text-align:center;
            }
    .tagSuggest{
            display:inline-block;
            margin:5px; 
            }
</style>
<body>
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Edit profile</li>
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
                            <?php $objUiUsers->editForm($userdetail);?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> 
<?php include("footer.php")?> 
<script type="text/javascript">
    $(document).ready(function(){
    var sdgLength = 0;
    sdgLength = $("input[name='selectSdg[]']:checked").length;
    // alert(sdgLength);
    if(sdgLength >= 3){
        $("input[name='selectSdg[]']:not(:checked)").parent().addClass("disabled");
    }
        $("input[name='selectSdg[]']").change(function(){
            //alert( $("input[name='selectSdg[]']:checked").map(function(){return $(this).val();}).get());
            //alert( $("input[name='selectSdg[]']:checked").length);
            sdgLength = $("input[name='selectSdg[]']:checked").length;
            // alert(sdgLength); 
            if(sdgLength > 0){
                if(sdgLength >= 3){ 
                    $("input[name='selectSdg[]']:not(:checked)").parent().addClass("disabled");
                }
                else{
                    $("input[name='selectSdg[]']:not(:checked)").parent().removeClass("disabled");
                } 
                } 
        }); 

        var takeAction = true;
        $(".addToTag").click(function(e){
            e.preventDefault(); 
            
            if(takeAction){
                console.log('action clicked'); 
                $(this).removeClass('btn-secondary').addClass('btn-sociocharge');
                $(this).children(".insertTag").addClass('hidden');
                $(this).children(".removeTag").removeClass('hidden');
                // alert($(this).data("tag-value"));
                $("#inputor").val($(this).data("tag-value"));
                $("#inputor").attr("readonly","readonly");
                $("button.addToTag").not('.btn-sociocharge').each(function(e) { 
                    $(this).prop("disabled",true);
                });
            }
            else{
                console.log('no action clicked');
                changeTagButtonStatus(false);
                takeAction = true; // for next round
            }
        });

        $(".removeTag").click(function(e){
            e.preventDefault(); 
            $("#inputor").val('');
            $("#inputor").removeAttr("readonly"); 
            $(this).addClass('hidden');
            $(this).parent().removeClass('btn-sociocharge').addClass('btn-secondary');
            $(this).parent().children(".insertTag").removeClass('hidden');
            takeAction = false;
            //alert($(this).html());
        });
        
        function changeTagButtonStatus(status){
            $("button.addToTag").each(function(e) {  
                $(this).prop("disabled", false);
                $(this).removeProp("disabled");
                $(this).removeAttr("disabled");
                //alert($(this).prop("disabled"));
            });
        }
        }); 
</script>
</body>
</html>