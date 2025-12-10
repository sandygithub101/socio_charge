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

if($_REQUEST['submit']!='')
{
	$objUsers->addIdea($_REQUEST);
	header("Location: editidea.php");
}
if($_REQUEST['st']!='')
{
	$objUsers->changeIdea($_REQUEST);
	header("Location: editidea.php?success=1");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?>
 <script type="text/javascript" src="js/jquery.min.js"></script>

<script type="text/javascript">
// jQuery Document
$(document).ready(function() {
	var s=600;d=3000;
            $('#problem_solve').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc1').text(s - len);
            });
			$('#how_solve').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc2').text(s - len);
            });
			$('#how_differ').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc3').text(s - len);
            });
			$('#major_challenge').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc4').text(s - len);
            });
			$('#competition').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc5').text(s - len);
            });
			$('#team').keyup(function() {
                var len = this.value.length;
                if (len >= s) {
                    this.value = this.value.substring(0, s);
                }
                $('#sc6').text(s - len);
            });
			
			
			$('input[type="checkbox"]').click(function(){
            if($(this).prop("checked") == true){
				
				//document.frmAddArticle.descr.value  = mceu_23.getHTMLBody()
				$("#submit").removeAttr('disabled');
            }
            else if($(this).prop("checked") == false){
				$("#submit").attr('disabled','disabled');
            }
        });
		
		});
		
		
 </script> 
<body class="light-grey-bg">
<?php include("header_ini.php")?>
<section class="sub-header auto">
    <div class="container-fluid sub-header-opicity p-t-15">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-5 p-0">
                    <li><a href="<?=$strSiteUrl?>">Sociocharge</a></li>
                    <li>Impact Idea</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container p-t-20">
        <div class="row m-b-20">
        <div class="col-md-3 hidden-xs">
                <div class="card m-b-15">
                <?php $objUiUsers->leftMenu() ?>
                </div>
            </div>
            
            <div class="col-md-9">
               <div class="card">
                    <div class="card-body p-20 p-t-10 p-b-10 m-b-20">
                        <h4 class="medium-font">My Ideas <a href="editideaform.php" class="btn btn-success btn-sm pull-right" style="margin:-5px;">Add New Idea</a></h4>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body p-10">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th width="25%">Date</th>
                                        <th width="55%">Title</th>
                                        <th width="10%">Edit</th>
                                        <th width="10%" class="text-center">Active/Deactive</th>
                                    </tr>
                                </thead>                                            
                                   <?php $objUiUsers->myIdeas();?>                                            
                            </table>
                        </div>
                    </div>
                 </div>
                
                
               <!-- <ul class="list-inline impact-list-brand p-t-30">
                   <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                   <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                    <li>
                      <div class="img m-b-10"><img src="https://dummyimage.com/400x400/ddd/000&text=Sociocharge" alt="" class="img-fluid"></div>
                      <div class="name m-b-5 text-center">Sociocharge</div>
                      <p class="text-center m-b-0"><a href="editideaform.php" class="btn btn-success btn-sm">Edit</a></p>
                   </li>
                </ul> -->               
            </div>
        </div>
    </div>
</section>
<?php include("footer.php")?>
</body>
</html>