<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";
$objFunctions = new Functions();
$_SESSION['code'] = $_REQUEST['code'];
$cid = explode("-",$_REQUEST['cid']);
$catid = $cid[sizeof($cid)-1];
//die($catid);
//die($strSiteAbsPath."classes/common/functions.php");
$catname = $objFunctions->getCategoryDetail($catid);
//die('test12345');
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>
<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="container">
            <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-15 p-0">
                <li><a href="<?=$strSiteUrl?>">Home</a></li>
                <li><?=$catname->category?></li>
            </ul>
            <h2 class="text-white m-t-0"><?=$catname->category?></h2>
            <h5 class="text-white m-b-20 p-b-20 cat-short-info text-justify"><?=$catname->descr?></h5>

        </div>
    </div>
</section>
<div class="container">
    <div class="search-form"><form name="frmsearch" action="" method="post">
        <input type="text" class="search-input" name="searchkey" placeholder="Search your favorites causes...">
        <button class="search-btn" type="submit"><i class="icon i-search"></i></button>
        </form>
    </div>
</div>
<section>
    <div class="container m-b-20">
        <div class="row m-b-20">
            <div class="col-md-12 col-sm-12">
                <div class="row">
                    <div class="causes-item-wrap">
                        <?php $objFunctions->listCauses($catid)?>
                    </div>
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
                            <li><a href="#">5</a></li>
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