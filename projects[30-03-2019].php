<?php
include("conf.php");
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/products.php";

require_once $strSiteAbsPath."classes/main/ui_products.php";

$objFunctions 	= new Functions();
$page1 = '2';
$objProducts = new AllProducts();
$objUiProducts = new UiProducts();


$metatitle='Leadership Impact Workshops for Mentoring, Financing & Idea Validation';
$metakeyword='Leadership Impact Workshops, Impact workshop, impact workshop for youth';
$metadesc='Impact lab helps to promote social entrepreneurship by helping young working generation align their passion and channelize their talent in right direction, this will result in them contributing to the society and bridge the gap that exists in society.';
$ptype=$_REQUEST['ptype'];
if($ptype=='business') $ptype = '_vendor';
else $ptype = 'idea';
$products = $objProducts->listIdeas($ptype);

$t = mysqli_num_rows($products);
if($t>12) $n = 12;
else $n=$t;
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<link href="css/switchery.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="css/product-slider.css">
<link rel="stylesheet" href="css/dropify.css">
<script src="js/modernizr.custom.js"></script>
<body>
<?php include("header.php")?>
<?php /*include("header_new.php")*/?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Impact Lab</li>
                </ul>
                <h3 class="text-white m-t-0 m-b-5">Impact Lab</h3>
            </div>
        </div>
    </div>
</section>
<div class="col-lg-12">
    <div class="row tab-header tabs-iconbox">
        <div class="container">
            <div class="row">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation"><a href="impact-lab.php">About</a></li>
                    <li role="presentation"><a href="mentors.php">Mentors</a></li>
                    <li role="presentation"><a href="experts.php">Experts</a></li>
                    <li role="presentation"><a href="resources.php">Resources</a></li>
                    <li role="presentation"><a href="labs.php">Labs</a></li>
                    <li role="presentation" class="active"><a href="projects.php">Projects</a></li>
                    <li role="presentation"><a href="investors.php">Investors</a></li>
                    <li role="presentation"><a href="incubators.php">Incubators</a></li>
                </ul>
            </div>
        </div>
    </div>    
    <div class="tab-container">
        <div role="tabpanel" class="tab-pane active">
            <section class="light-grey-bg">
                <div class="container p-t-20">
                    <div class="row m-b-20">
                        <div class="clearfix"></div>
                       <!-- <div class="col-md-3">
                            <div class="card m-b-15">
                                <div class="card-body p-20 oHidden">
                                    <select class="form-control  m-b-20">
                                      <option>India</option>
                                    </select>
                                    <div class="checkbox m-b-15">
                                        <label>
                                            <input type="checkbox" />
                                            <i class="input-helper"></i>
                                            <span>Open to give for free</span>
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" />
                                            <i class="input-helper"></i>
                                            <span>Already given</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>-->
                        <div class="col-md-12">
                            <div class="row">                                
                               <div class="clearfix"></div>
                              <div class="col-md-3">
                                <aside class="widget widget-categories">
                    <h3 class="sidebar-title m-0">Ideas Categories</h3>
                    <ul class="list-unstyled sidebar-menu m-t-10">
                      <!--<li>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" checked />
                                    <i class="input-helper"></i>
                                    <span>All Selected</span>
                                    <span class="count">(6)</span>
                                </label>
                            </div>
                        </li>--> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-41" rel="41" name="searchcat" value="41"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Automotive</span>
                                    <span class="count">(2)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-42" rel="42" name="searchcat" value="42"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Durables</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-43" rel="43" name="searchcat" value="43"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Electronics</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-44" rel="44" name="searchcat" value="44"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Fashion & Lifestyle</span>
                                    <span class="count">(2)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-45" rel="45" name="searchcat" value="45"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">FMCG</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-46" rel="46" name="searchcat" value="46"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Healthcare</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-47" rel="47" name="searchcat" value="47"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Hospitality</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-48" rel="48" name="searchcat" value="48"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Manufacturing & Infrastructure</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-49" rel="49" name="searchcat" value="49"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Power</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-50" rel="50" name="searchcat" value="50"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Social Imapct Business</span>
                                    <span class="count">(1)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-51" rel="51" name="searchcat" value="51"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Technology</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-52" rel="52" name="searchcat" value="52"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Telecom</span>
                                    <span class="count">(0)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-53" rel="53" name="searchcat" value="53"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Others</span>
                                    <span class="count">(2)</span>
                                </label>
                            </div>
                        </li> <li>
                            <div class="checkbox ">
                                <label>
                                    <input type="checkbox"  id="filter-54" rel="54" name="searchcat" value="54"  />
                                    <i class="input-helper"></i>
                                    <span class="labelinfo">Startup</span>
                                    <span class="count">(1)</span>
                                </label>
                            </div>
                        </li>                    </ul>
                </aside>
                            </div>
                            <div class="col-md-9">
                              <div class="col-lg-12 col-md-12 p-0 p-b-10">
                                    <div class="col-md-8 p-b-10">
                                        <h5>Showing 1 – <?=$n?> products of <?=$t?> ideas</h5>
                                    </div>
                                    <div class="col-md-4">
                                       <!-- <ul class="nav nav-tabs pro-tab">
                                            <li role="presentation" class="<?php if($ptype=='idea' or $ptype==''){?>active<?php }?>"><a href="projects.php?ptype=idea">Idea</a></li>
                                            <li role="presentation" class="<?php if($ptype=='_vendor'){?>active<?php }?>"><a href="projects.php?ptype=business">Business</a></li>
                                          </ul>
                                        <form class="form-horizontal">
                                          <div class="form-group">                                            
                                            <div class="col-sm-6 col-xs-6">
                                                <div class="radio radio-opt">
                                                  <label>
                                                    <a href="projects-idea.php">
                                                        <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2" <?php if($ptype=='idea' or $ptype==''){?>checked<?php }?>  onClick="location.href='projects.php?ptype=idea'">
                                                        Idea
                                                    </a>
                                                  </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-xs-6">
                                                <div class="radio radio-opt active">
                                                  <label>
                                                    <a href="projects.php">
                                                        <input type="radio" name="optionsRadios" id="optionsRadios2" value="option2" <?php if($ptype=='_vendor'){?>checked<?php }?> onClick="location.href='projects.php?ptype=business'">
                                                        Business
                                                    </a>
                                                  </label>
                                                </div>
                                            </div>
                                          </div>
                                        </form>-->
                                    </div>
                                </div>
                              <!-- Column -->
                              <div class="col-lg-12 col-md-12 p-0">
                                <div id="grid-gallery" class="grid-gallery">
                                    <section class="grid-wrap">
                                        <ul class="grid">
                                            <li class="grid-sizer"></li><!-- for Masonry column width -->
                                            <?php $objUiProducts->listIdeas($products,$ptype) ?>
                                           <!-- <li>
                                                <figure>
                                                    <img src="img/phone/1.jpg" alt="img01"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/13408.jpg" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/15533.jpg" alt="img02"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/phone/15298.jpg" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/phone/11.jpg" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/1.jpg" alt="img01"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/13408.jpg" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/15533.jpg" alt="img02"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/phone/15298.jpg" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/phone/11.jpg" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/phone/15298.jpg" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/phone/11.jpg" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>-->
                                        </ul>
                                    </section><!-- // grid-wrap -->
                                    <section class="slideshow">
                                        <ul>
                                            <li>
                                                <figure class="idea_poup p-0">
                                                    <div class="col-lg-12">
                                                        <div class="row">
                                                            <div class="col-md-3 m-b-15">
                                                                <img src="img/idea.jpg" alt="idea"/>
                                                            </div>
                                                            <div class="col-md-9">
                                                                <h2 class="m-t-0 m-b-10">Title Statement</h2>
                                                                <div class="idea_list">
                                                                    <p>Automotive</p>
                                                                    <p>Durables</p>
                                                                    <p>Electronics</p>
                                                                    <p>Fashion & Lifestyle</p>
                                                                    <p>Social Imapct</p>
                                                                    <p>Business</p>
                                                                    <p>Startup</p>
                                                                    <p>Technology</p>
                                                                    <p>Healthcare</p>
                                                                    <p>Hospitality</p>
                                                                    <p>Others</p>
                                                                    <p>Power</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <h5>Investment Need</h5>
                                                                <h3 class="bold-font m-t-0">$123456</h3>
                                                            </div>
                                                            <div class="col-md-4 col-xs-6 popup-text-center">
                                                                <h5>Stage: <span class="text-green">Growth</span></h5>
                                                            </div>
                                                            <div class="col-md-4 col-xs-6 popup-text-right">
                                                                <a href="#" class="btn btn-success btn-sm">Public Profile</a>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-7">
                                                                <h5>Team</h5>
                                                                <div class="idea_tam m-b-15">
                                                                    <p>Hemant Shrivastava</p>
                                                                    <p>Shourya magotra</p>
                                                                    <p>Sandeep Shrivastava </p>
                                                                    <p>Saurabh Chandra</p>
                                                                </div>
                                                                <h5>Mentors</h5>
                                                                <div class="expert_list m-b-10">
                                                                    <p class="m-b-10 mentor_pro">
                                                                        <img src="https://www.sociocharge.com/fbuser/Rl25KHtv.jpg" alt="..." class="img-circle">
                                                                        <span>Hemant Shrivastava</span>
                                                                    </p>
                                                                </div>
                                                                <h5>Experts</h5>
                                                                <p class="m-b-15">Not assigned yet</p>
                                                            </div>
                                                            <div class="col-md-5">
                                                                <div class="circle_graph">
                                                                    <div class="tam">TAM $1000</div>
                                                                    <div class="sam">SAM $600</div>
                                                                    <div class="som">SOM $400</div>
                                                                </div>
                                                            </div>
                                                        </div>                                                    

                                                        <h5>Proposed Solution</h5>
                                                        <p class="m-b-15">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries,</p>
                                                        <h5>Problem</h5>
                                                        <p class="m-b-15">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries,</p>
                                                        <h5>Proposed Solution</h5>
                                                        <p class="m-b-15">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries,</p>
                                                        <h5>Challenges</h5>
                                                        <p class="m-b-15">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries,</p>
                                                        <h5>Unique about approach</h5>
                                                        <p class="m-b-15">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries,</p>
                                                    </div>
                                                </figure>
                                            </li>
                                            <?php /*$objUiProducts->listIdeasSlide($ptype)*/ ?>
                                            <!--<li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/1.jpg" alt="img01"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/2.jpg" alt="img02"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/3.jpg" alt="img03"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/4.jpg" alt="img03"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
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
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse2" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/13408.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse2" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse2" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse3" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/15533.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse3" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse3" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse4" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/15298.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse4" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse4" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse5" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/11.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse5" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse5" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse6" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/1.jpg" alt="img01"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/2.jpg" alt="img02"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/3.jpg" alt="img03"/>
                                                            </div>
                                                            <div class="item">
                                                              <img src="img/phone/4.jpg" alt="img03"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse6" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse6" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse7" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/13408.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse7" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse7" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse8" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/15533.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse8" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse8" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarouse9" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/15298.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarouse9" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarouse9" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarousel0" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/11.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarousel0" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel0" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarousel1" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/15298.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarousel1" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel1" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarousel2" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides --\\\>
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/phone/11.jpg" alt="img01"/>
                                                            </div>
                                                          </div>
                                                          <!-- Controls --\\\>
                                                          <a class="left carousel-control" href="#myCarousel2" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel2" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>
                                                        </div>    
                                                    </div>
                                                    <div class="col-md-6 full-slide p-b-15">
                                                        <figcaption class="p-0">                                                
                                                            <table class="table table-bordered">
                                                              <tr>
                                                                <td class="nowrap">Posted by :</td>
                                                                <td>Raj Aryan</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Posted on :</td>
                                                                <td>15.07.2017</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Request received :</td>
                                                                <td>3</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Location :</td>
                                                                <td>Sultanpur, New Delhi, India</td>
                                                              </tr>
                                                              <tr>
                                                                <td class="nowrap">Zip Code :</td>
                                                                <td>110030</td>
                                                              </tr>
                                                            </table>
                                                            <a href="javascript:void(0)" class="btn btn-success btn-lg btn-block m-t-10 need-it">Need it</a>
                                                            <div class="request-msg">
                                                                                <form>
                                                                                  <div class="form-group">
                                                                                    <label>Why you are need it?</label>
                                                                                    <textarea class="form-control" rows="2"></textarea>
                                                                                  </div>
                                                                                  <a type="submit" class="btn btn-success submit-request">Submit</a>
                                                                                </form>                                                
                                                            </div>
                                                            <div class="alert alert-success thank-request-msg text-center" href="javascript:void(0)">Your request has been sent</div>
                                                        </figcaption>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                    <p class="text-justify">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                                </figure>
                                            </li>-->
                                        </ul>
                                        <nav>
                                            <span class="icon nav-prev"></span>
                                            <span class="icon nav-next"></span>
                                            <span class="icon nav-close"></span>
                                        </nav>
                                        <div class="info-keys icon">Navigate with arrow keys</div>
                                    </section><!-- // slideshow -->
                                </div><!-- // grid-gallery -->
                                  <div class="clearfix"></div>
                                 <!-- <nav class="text-center" aria-label="...">
                                      <ul class="pagination pagination-lg">
                                          <li class="disabled"><a href="#" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                                          <li class="active"><a href="#">1 <span class="sr-only">(current)</span></a></li>
                                          <li><a href="#">2</a></li>
                                          <li><a href="#">3</a></li>
                                          <li><a href="#">4</a></li>
                                          <li><a href="#">5</a></li>
                                          <li><a href="#">6</a></li>
                                          <li><a href="#" aria-label="Next"><span aria-hidden="true">»</span></a></li>
                                      </ul>
                                  </nav>-->
                              </div>
                            </div>
                          </div>
                  <!-- Column -->
                </div>    
                    </div>
            </section>


        </div>
    </div>
</div>
<div class="clearfix"></div>
<section class="query-form">
    <div class="container text-white">
        <h2 class="text-center m-b-20">For any query, please get in touch</h2>
        <!--<h5 class="s-heading text-center p-b-20">Causes that need our attention, explore to know more</h5>-->
        <p class="text-center"><button type="button" class="ct-btn" data-toggle="modal" data-target="#contactUs">Contact Us</button></p>
    </div>
</section>
<?php include("footer.php")?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/imagesloaded.pkgd.min.js"></script>
<script src="js/masonry.pkgd.min.js"></script>
<script src="js/classie.js"></script>
<script src="js/cbpGridGallery.js"></script>
<script src="js/script.js"></script>
<script>
	new CBPGridGallery( document.getElementById( 'grid-gallery' ) );
    $(document).ready(function(){
        $(".request-msg").hide();
        $(".thank-request-msg").hide();
        $(".need-it").click(function(){
            $(this).next().show();
            $(this).hide();
        });
        $(".submit-request").click(function(){
            $('.thank-request-msg').show();
            $(this).parent().hide();
        });
        $(".full-slide .item-slider .carousel-inner .item img").click(function(){
            $(".full-slide").toggleClass('full');
        });
    });
    jQuery(document).ready(function($) {
        $('#myCarousel,#myCarouse2,#myCarouse3,#myCarouse4,#myCarouse5,#myCarouse6,#myCarouse7,#myCarouse8,#myCarouse9,#myCarousel0,#myCarousel1,#myCarousel2').carousel({
            interval: 3000
        });
    });
</script>
<!--<script>
$(document).ready(function() {
    $(".tabs-menu a").click(function(event) {
        event.preventDefault();
        $(this).parent().addClass("active");
        $(this).parent().siblings().removeClass("active");
        var tab = $(this).attr("href");
        $(".tab-content").not(tab).css("display", "none");
        $(tab).fadeIn();
        //$(".tree").hide();
    });
});
</script>-->
</body>
</html>