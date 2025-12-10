<?php
include("conf.php");
require_once $strSiteAbsPath."classes/main/users.php";
require_once $strSiteAbsPath."classes/main/ui_users.php";
$objUsers = new AllUsers();
$objUiUsers = new UiUsers();


$metatitle='Leadership Impact Workshops for Mentoring, Financing & Idea Validation';
$metakeyword='Leadership Impact Workshops, Impact workshop, impact workshop for youth';
$metadesc='Impact lab helps to promote social entrepreneurship by helping young working generation align their passion and channelize their talent in right direction, this will result in them contributing to the society and bridge the gap that exists in society.';
?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
<link href="css/switchery.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="css/product-slider.css">
<link rel="stylesheet" href="css/dropify.css">
<script src="js/modernizr.custom.js"></script>
<body>
<?php include("header_ini.php")?>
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
<div class="col-lg-12 tabs-iconbox">
    <div class="row tab-header">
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
                        <div class="col-md-3">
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
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 p-0">
                                    <div class="col-md-8 p-b-10">
                                        <h5>Showing 1 – 12 products of 80 products</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="nav nav-tabs">
                                            <li><a href="projects.php">Business</a></li>
                                            <li class="active"><a href="projects-idea.php">Idea</a></li>
                                          </ul>
                                    </div>
                                </div>
                              <!-- Column -->
                              <div class="col-lg-12 col-md-12 p-0">
                                <div id="grid-gallery" class="grid-gallery">
                                    <section class="grid-wrap">
                                        <ul class="grid">
                                            <li class="grid-sizer"></li><!-- for Masonry column width -->
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img01"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img02"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img01"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img02"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img03"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>                                
                                            <li>
                                                <figure>
                                                    <img src="img/idea.png" alt="img04"/>
                                                    <figcaption>
                                                        <h3>iPhone 6s</h3>
                                                    </figcaption>
                                                </figure>
                                            </li>
                                        </ul>
                                    </section><!-- // grid-wrap -->
                                    <section class="slideshow">
                                        <ul>
                                            <li>
                                                <figure>
                                                    <h3 class="m-0 m-b-15">iPhone 6s</h3>
                                                    <div class="col-md-6 p-0 p-b-15 full-slide">
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                                        <div id="myCarousel" class="carousel slide item-slider" data-ride="carousel">
                                                          <!-- Wrapper for slides -->
                                                          <div class="carousel-inner" role="listbox">
                                                            <div class="item active">
                                                              <img src="img/idea.png" alt="img01"/>
                                                            </div>                                                            
                                                          </div>
                                                          <!-- Controls -->
                                                          <!--<a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                                                            <span class="glyphicon icon-left" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                          </a>
                                                          <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                                                            <span class="glyphicon icon-right" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                          </a>-->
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
                                  <nav class="text-center" aria-label="...">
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
                                  </nav>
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
<script src="js/imagesloaded.pkgd.min.js"></script>
<script src="js/masonry.pkgd.min.js"></script>
<script src="js/classie.js"></script>
<script src="js/cbpGridGallery.js"></script>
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