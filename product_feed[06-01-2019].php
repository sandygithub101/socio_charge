<?php
include("conf.php");
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<body>
<?php include("header.php")?>

<div class="container p-b-30 p-t-30 product_feed">
    <!--use below id for ajex feed-->
    <div id="product_feed">
        <ol class="list-inline shr-this">
            <span>Share in your network</span>
            <span><a href="javascript:void(0)"><img src="img/icon/facebook.svg"></a></span>
            <span><a href="javascript:void(0)"><img src="img/icon/linkedin.svg"></a></span>
        </ol>
        <h3 class="m-0 m-b-15 m-t-15">Electric Kettle</h3>
        <div class="col-md-6 p-0 p-b-15 full-slide">
          <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
             <!-- Wrapper for slides -->
             <div class="carousel-inner" role="listbox">
                <div class="item active">
                   <img src="https://www.sociocharge.com/upload/1545298320IMG_20181220_144418.jpg" alt="img01">
                </div>
                 <div class="item">
                   <img src="https://www.sociocharge.com/upload/1545298320IMG_20181220_144418.jpg" alt="img01">
                </div>
             </div>
             <!-- Controls -->
             <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
             <span class="glyphicon icon-left" aria-hidden="true"></span>
             <span class="sr-only">Previous</span>
             </a>
             <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
             <span class="glyphicon icon-right" aria-hidden="true"></span>
             <span class="sr-only">Next</span>
             </a>
          </div>
       </div>
       <div class="col-md-6 full-slide p-b-15">
          <figcaption class="p-0">
             <table class="table table-bordered">
                <tbody>
                   <tr>
                      <td class="nowrap">Posted by :</td>
                      <td>vivek tripathi</td>
                   </tr>
                   <tr>
                      <td class="nowrap">Posted on :</td>
                      <td>20.Dec.2018</td>
                   </tr>
                   <tr>
                      <td class="nowrap">Request received :</td>
                      <td>0</td>
                   </tr>
                   <tr>
                      <td class="nowrap">Location :</td>
                      <td>
                         <p></p>
                         <p></p>
                         <p>Mathura, India</p>
                      </td>
                   </tr>
                   <tr>
                      <td class="nowrap">Zip Code :</td>
                      <td>281006</td>
                   </tr>
                </tbody>
             </table>
             <!--<div id="msg"></div>-->
             <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
             <div class="request-msg" style="display: none;">
                <form name="frmneed" method="post">
                   <input type="hidden" id="pid" name="pid" value="9">
                   <input type="hidden" id="uid" name="uid" value="79">
                   <div class="form-group">
                      <label>Please write your message to giver</label>
                      <textarea class="form-control" rows="2" name="msg9" id="msg9"></textarea>
                   </div>
                   <a type="submit" class="btn btn-success submit-request" title="9-79">Submit</a>
                </form>
             </div>
             <div class="alert alert-success thank-request-msg text-center" id="msg9" role="alert" style="display: none;">Your request has been sent</div>
          </figcaption>
       </div>
       <div class="clearfix"></div>
       <p class="text-justify">This is a electric Kettle at my office , 3 months used. I wish to give it to any needy elder couple living alone to assist them in winters  . It is in good working condition. </p>
   </div>
</div>
    
<?php /*include("footer.php")*/?>
<?php include("footer.php")?>
</body>
</html>