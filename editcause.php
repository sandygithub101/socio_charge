<?php
include("conf.php");

require_once $strSiteAbsPath."classes/admin/customer.php";
	
	require_once $strSiteAbsPath."classes/admin/ui_customer.php";
	$page='cause';
	//Functions::checkSession("");
	
	
	$objCustomer = new Customer();
	
	$objUiCustomer	= new UiCustomer();
	
	
	
	if(isset($_REQUEST['submit'])) {
		$bolIsCustomer = $objCustomer->addCause($_REQUEST);	
		if($bolIsCustomer) {
			//$objMsg->setMessage("AO_CAUSEADD");
			@header("Location: ./editcause.php?color=success");
			exit;
		}
		else {			
			//$objMsg->setMessage("MO_CAUSEEDITNON");
			$color="error";
		}
	}

if($_SESSION['uid']!='')
	{
		$objRow = $objFunctions->getCause($_SESSION['uid']);
		$tmpQueryValue['company_name'] = $objRow->company_name;
		$tmpQueryValue['category'] = $objRow->category;
		$tmpQueryValue['email'] = $objRow->email;
		$tmpQueryValue['contact_name'] = $objRow->contact_name;
		$tmpQueryValue['designation'] = $objRow->designation;
		$tmpQueryValue['street'] = $objRow->street;
		$tmpQueryValue['city'] = $objRow->city;
		$tmpQueryValue['zip'] = $objRow->zip;
		$tmpQueryValue['country'] = $objRow->country;
		$tmpQueryValue['region'] = $objRow->region;
		$tmpQueryValue['telephone'] = $objRow->telephone;
		$tmpQueryValue['fax'] = $objRow->fax;
		$tmpQueryValue['regist_num'] = $objRow->regist_num;
		$tmpQueryValue['est_year'] = $objRow->est_year;
		
		$tmpQueryValue['short_desc'] = $objRow->short_desc;
		$tmpQueryValue['descr'] = $objRow->descr;
		$tmpQueryValue['image1'] = $objRow->image1;
		$tmpQueryValue['image2'] = $objRow->image2;
		$tmpQueryValue['account_name'] = $objRow->account_name;
		$tmpQueryValue['account_num'] = $objRow->account_num;
		$tmpQueryValue['ifsc'] = $objRow->ifsc;
		$tmpQueryValue['logo'] = $objRow->logo;
		$tmpQueryValue['website'] = $objRow->website;
		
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
<?php include("header.php")?>

<section class="sub-header">
    <div class="container-fluid sub-header-opicity p-t-20">
        <div class="row">
            <div class="container">
                <ul class="list-inline inner-breadcrumb text-white breadcrumb m-b-20 p-0">
                    <li><a href="<?=$strSiteUrl?>">Home</a></li>
                    <li>Edit Profile</li>
                </ul>
                <h2 class="text-white m-t-0">Edit Profile</h2>
                <p class="text-white">Please complete your profile</p>
            </div>
        </div>
    </div>
</section>
<section> <form name="frmSocial" method="post" enctype="multipart/form-data" action="">
    <div class="container w-w-d">
        <div class="row"><input type="hidden" name="id" value="<?=$_SESSION['uid']?>"/>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Name of CSO</label><br />
                                                    <input type="text" class="form-control" name="company_name" value="<?=$tmpQueryValue['company_name']?>" readonly required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Category</label><br />
                                                    <!--<input type="text" class="form-control" name="category">-->
                                                    <select  class="form-control" <?=$read1?> name="category[]" required="required" multiple="multiple" style="width:150px;height:100px"><?php $objDropdown->listAllCategory($tmpQueryValue['category'],'Select Category');?></select>
                                                </div>
                                            </div>
                                             <div class="col-md-4">
                                                <div class="form-group">
                                                   
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Contact Name</label><br />
                                                    <input type="text" class="form-control" name="contact_name" value="<?=$tmpQueryValue['contact_name']?>" <?=$read1?> required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Designation</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="designation" value="<?=$tmpQueryValue['designation']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Email address</label><br />
                                                    <input readonly type="email" class="form-control" name="email" value="<?=$tmpQueryValue['email']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                   <!-- <label class="bmd-label-floating">Password</label><br />
                                                    <input <?=$read1?> type="password" class="form-control" name="password" value="" >-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Address</label><br />
                                                    <input type="text" style="width:500px" <?=$read1?> class="form-control" name="street" value="<?=$tmpQueryValue['street']?>" required />
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Country</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="country" value="<?=$tmpQueryValue['country']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">State</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="state" value="<?=$tmpQueryValue['region']?>" required>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">City</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="city" value="<?=$tmpQueryValue['city']?>" required>
                                                </div>
                                            </div>
                                           
                                        </div>
                                        <div class="row">
                                         <div class="col-md-4">
                                                <div class="form-group">
                                                <?php if($tmpQueryValue['zip']=='' or $tmpQueryValue['zip']=='0'){
												$tmpQueryValue['zip']='';
												}
													?>
                                                
                                                    <label class="bmd-label-floating">Zip</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="zip" value="<?=$tmpQueryValue['zip']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Telephone</label><br />
                                                    <input <?=$read2?> class="form-control" type="tel" pattern="^\+?\d{0,13}" maxlength="13" name="phone" value="<?=$tmpQueryValue['telephone']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                   <label class="bmd-label-floating">Website</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="website" value="<?=$tmpQueryValue['website']?>">
                                                </div>
                                            </div>
                                           
                                        </div>
                                         <div class="row">
                                         
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Registration Number</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="regist_num" value="<?=$tmpQueryValue['regist_num']?>"  required="required">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Year of Establishment</label><br />
                                                    <select name="est_year" class="form-control" <?=$read1?> required="required">
                                                    <option value="">Select Year</option>

<?php for($y=1950;$y<=date('Y');$y++){?>
<option value="<?=$y?>" <?php if($tmpQueryValue['est_year']==$y){?>selected<?php }?>><?=$y?></option>
<?php }?>

                                                    </select>
                                                </div>
                                            </div>
                                             <div class="col-md-4">
                                                <div class="form-group">
                                                   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Account Name</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="account_name" value="<?=$tmpQueryValue['account_name']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">Account No</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="account_no" value="<?=$tmpQueryValue['account_num']?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="bmd-label-floating">IFSC Code</label><br />
                                                    <input <?=$read1?> type="text" class="form-control" name="ifsc" value="<?=$tmpQueryValue['ifsc']?>" required>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div >
                                                    <label class="bmd-label-floating">Profile Image 1</label><br />
                                                    <input type="file" class="form-control" <?=$read1?>  name="image1">
                                                     <?php if($tmpQueryValue['image1']!=''){?>
                                                 <br /> <img src="/admin/upload/<?=$tmpQueryValue['image1']?>" width="100" height="100" />
                                                  <?php }?>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div>
                                                    <label class="bmd-label-floating">Profile Image 2</label><br />
                                                    <input type="file"  class="form-control" <?=$read1?> name="image2">
                                                      <?php if($tmpQueryValue['image2']!=''){?>
                                                 <br /> <img src="/admin/upload/<?=$tmpQueryValue['image2']?>" width="100" height="100" />
                                                  <?php }?>  
                                                </div>
                                            </div>
                                             <div class="col-md-4">
                                                <div>
                                                    <label class="bmd-label-floating">Logo</label><br />
                                                    <input type="file" <?=$read1?> class="form-control" name="logo">
                                                  <?php if($tmpQueryValue['logo']!=''){?>
                                                 <br /> <img src="/admin/upload/<?=$tmpQueryValue['logo']?>" width="100" height="100" />
                                                  <?php }?>  
                                                </div>
                                            </div>
                                           
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                   
                                                    <div class="form-group">
                                                         <label>Short Description (<span id="remain1">600</span> Characters)</label><br />
                                                        <textarea id="short_desc" required <?=$read1?> class="form-control" rows="5" cols="100" name="short_desc"><?=$tmpQueryValue['short_desc']?></textarea><br/>
<span id="sc"> </span>  Characters left
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    
                                                    <div class="form-group">
                                                       <label>Long Description (<span id="remain1">3000</span> Characters)</label><br />
                                                        <textarea id="descr" name="descr" class="form-control" rows="5" cols="100"><?=$tmpQueryValue['descr']?></textarea><br/>
<span id="des"> </span>  Characters left
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                   
                                                    <div class="form-group">
                                                     <input type="checkbox" name="terms" id="terms" value="terms" /> &nbsp;<label>I agree <a href="terms-conditions.php" target="_blank">Terms & Conditions</a></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         
                                        <button type="submit" disabled="disabled" id="editcause" name="submit" value="Submit" class="btn btn-success btn-lg">Submit</button>
                                       
                                         <div class="clearfix"></div>
		
    </div></form>
</section>

<?php include("footer.php")?>
</body>
</html>