<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
/*die($_REQUEST['cid']);
$c = explode("-",$_REQUEST['cid']);
$pid = $cid[sizeof($c)-2];
$cid = $cid[sizeof($c)-1];*/
//die($pid." ".$cid);
if($_REQUEST['pid']!='' && $_REQUEST['cid']!='')
{
	$objRow = $objFunctions->getCause($_REQUEST['pid']);
	$catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
	$objRsCust = $objFunctions->customersbyCause($_REQUEST['pid']);
	$socio = $catname->category;
}
elseif($_REQUEST['acode']!='' && $_REQUEST['cid']!='')
{
	$objRow = $objFunctions->getCause($_REQUEST['cid']);
	$socio = 'Socios';
	//$catname = $objFunctions->getCategoryDetail($_REQUEST['cid']);
}
else
{
	header('Location: index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php if($_REQUEST['acode']==''){
	include("header.php");
	}?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container"><?php if($_REQUEST['acode']==''){?>
            <ul class="list-inline inner-breadcrumb text-white text-right breadcrumb m-b-20 p-0">
                <li><a href="<?=$strSiteUrl?>">Home</a></li>
               
                <li><a href="/causes/<?=strtolower($socio)."-".$_REQUEST['cid']?>"><?=$socio?></a></li>
                <!--<li>P&G</li>-->
            </ul><?php }?>
            <div class="col-md-offset-3">
                <h2 class="text-white m-t-0"><?php echo($objRow->company_name);?></h2>
                 <?php $category = $objFunctions->getCategoryName($objRow->category)?>
                <p class="text-white"><strong>Category:</strong> <?=$category?></p>
            </div>
        </div>
    </div>
</section>
<?php 
// and file_exists($strUploadUrl.$objRow->image1)
if($objRow->logo!='')
					{
						$img = $strUploadUrl.$objRow->logo;
					}
					else
					{
						$img='https://dummyimage.com/260x200/d4d2d4/b3b3b3.jpg&text=sociocharge';
					}
?>
<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-md-3 affix-container">
                <div class="thumbnail p-0 c-short-info filter" data-spy="affix" data-offset-top="60" data-offset-bottom="560">
                    <img alt="260x200" class="img-responsive" src="<?=$img?>">
                    <div class="caption p-t-20">
                        <p>Working Since:<br> <strong><?php echo($objRow->est_year);?></strong>
                        <p>Registration Number:<br> <strong><?php echo($objRow->regist_num);?></strong></p>
                        <?php if($_REQUEST['acode']!=''){?>
                        <p class="p-t-10">
                            <a href="#" onclick="history.go(-1)" class="btn btn-grey btn-sm text-uppercase list-btn">Go Back</a>
                            <a href="/socio/<?php echo(strtolower(str_replace(" ","-",$objRow->company_name))."-".$objRow->vendor_id);?>" class="btn btn-success btn-sm text-uppercase list-btn">Select</a>
                        </p>
                        <?php }?>
                    </div>
                </div>
            </div>
            <div class="col-md-9 p-t-20">
                <h4>Description</h4>
                <p class="text-justify m-b-20"><?php echo(nl2br($objRow->descr));?></p>
            </div>
            <div class="col-md-9 col-md-offset-3">
                <h5 class="sub-heading text-center">People Participated to support</h5>
                <ul class="social-img">
                
                 <?php
				$i=1; 
				  $custno = mysqli_num_rows($objRsCust);
				   while($objRow1 = mysqli_fetch_object($objRsCust)){
					   if($i<$custno or $i<10){
						   if(is_array(getimagesize($strSiteUrl.$objRow1->image)))
						   $img = $strSiteUrl.$objRow1->image;
						   else
						   $img = "https://dummyimage.com/50x50/d4d2d4/b3b3b3.jpg&text=sociocharge";
					   ?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"></li>
                     <?php } else{?>
                     <li><img src="<?=$img?>" title="<?=$objRow1->cust_name?>"><span class="caption white-text text-center">100+</span></li>
                    <?php } 
					$i++;
					}?>
                   
                </ul>
            </div>
        </div>
    </div>
</section>
<?php if($_REQUEST['acode']==''){
	include("footer.php"); 
	
	}?>
</body>
</html>