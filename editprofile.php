<?php
include("conf.php");
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
require_once $strSiteAbsPath."classes/common/functions.php";

require_once $strSiteAbsPath."classes/main/users.php";

require_once $strSiteAbsPath."classes/main/ui_users.php";

require_once $strSiteAbsPath."classes/common/functions_dropdown.php";

$objFunctions 	= new Functions();

$objDropdown = new Dropdown();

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
	// $objUsers->setUserDetail($_REQUEST);
    $res = $objUsers->setUserDetail($_REQUEST);
    // var_dump($res);
	// header("Location: profile.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include("head.php")?> 
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/4.5.6/css/ionicons.min.css"/>
<style type="text/css">
    .swal2-styled.swal2-confirm{
        background-color: #39b54a!important;
    }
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
    .input-field-1{
        height: 40px;
        border-color: #ccc;
        border-left: 4px solid #ccc;
        border-right: 4px solid #ccc;
        border-top: 2px solid #ccc;
        border-bottom: 2px solid #ccc;
        border-radius: 8px;
        display: block;
        width: 100%;
        padding: 0px 5px;
        font-size: 14px;
        line-height: 2.429;
        color: inherit;
        background-color: #fff;
        background-image: none;
        -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
        box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
        -webkit-transition: border-color ease-in-out .15s,-webkit-box-shadow ease-in-out .15s;
        -o-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
        transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
        font-weight: 500;
    }

    .d-none{
        display: none!important;
    }

    .d-block{
        display: block!important;
    }

    .clear-fix{
        clear: both;
    }

    .position-relative{
        position: relative;
    }

    .d-inlineblock{
        display: inline-block!important;
    }

    .selected2{
        border-color: #33CC00!important;
        border-left: 4px solid #33CC00!important;
        border-right: 4px solid #33CC00!important;
        border-top: 2px solid #33CC00!important;
        border-bottom: 2px solid #33CC00!important;
        border-radius: 8px!important;
    }
    .select2-container{
        width: 100%!important;
    }


    .panel {
      margin-bottom: 20px;
      background-color: #fff;
      border: 1px solid transparent;
      border-radius: 4px;
      -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
      box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
  }
  .panel-body {
      padding: 15px;
  }
  .panel-heading {
      padding: 10px 15px;
      border-bottom: 1px solid transparent;
      border-top-left-radius: 3px;
      border-top-right-radius: 3px;
  }

  .panel-group .panel-heading + .panel-collapse > .panel-body{
      border: 1px solid #ddd;
      border-top: 0;
  }
  .panel-group .panel-footer {
      border-top: 0;
  }
  .panel-group .panel-footer + .panel-collapse .panel-body {
      border-bottom: 1px solid #ddd;
  }
  .panel-title { 
      font-size: 15px!important; 
  }
  div.panel-group > div.panel > div.panel-heading > h4.panel-title > a::after {
      font-family: 'Ionicons';
      content: '\f1fc';
      position: absolute;
      float: right;
      right: 1rem;
      font-size: 2rem;
      color: #50b748;
      padding: 5px;
      width: 30px;
      height: 30px;
      -webkit-border-radius: 50%;
      -moz-border-radius: 50%;
      border-radius: 50%;
      border: 1px solid #50b748;
      text-align: center;
      line-height: 20px;
      margin-top: -5px;
      right: 30px;
  }

  div.panel-group > div.panel > div.panel-heading > h4.panel-title > .active::after {
      font-family: 'Ionicons';
      content: '\f102';
      position: absolute;
      float: right;
      right: 1rem;
      font-size: 2rem;
      color: #50b748;
      padding: 5px;
      width: 30px;
      height: 30px;
      -webkit-border-radius: 50%;
      -moz-border-radius: 50%;
      border-radius: 50%;
      border: 1px solid #50b748;
      text-align: center;
      line-height: 20px;
      margin-top: -5px;
      right: 30px;
  }

  .bg-light {
      background-color: #f8f9fa !important;
  }

.panel{
    cursor: pointer;
}

.addFieldButton{
    position: relative;
    z-index: 9999;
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    var res = "<?php echo $res;?>";
    // alert(res);
    if(res == 22){
        Swal.fire(
           "Resume not uploaded!",
           'Please upload resume only .pdf format.',
           'warning',
           )
    }
    if(res == 23){
        Swal.fire(
           "Resume not uploaded!",
           'Please upload resume only less then 1mb.',
           'warning',
           )
    }

    if(res == 1){
        Swal.fire(
           "profile updated!",
           'Your profile details updated.',
           'success',
           )
    }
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

    $(".timeCommitment").click(function() {
        var timeCommitmentVal = $(this).val();   
        // alert(timeCommitmentVal);
        if(timeCommitmentVal == 1){
            $('#fulltimeLabel').addClass('selected2');
            $('#parttimeLabel').removeClass('selected2');
            $('#bothLabelTemp').removeClass('selected2');
        }
        if(timeCommitmentVal == 2){
            $('#fulltimeLabel').removeClass('selected2');
            $('#parttimeLabel').addClass('selected2');
            $('#bothLabelTemp').removeClass('selected2');
        }
        if(timeCommitmentVal == 3){
            $('#fulltimeLabel').removeClass('selected2');
            $('#parttimeLabel').removeClass('selected2');
            $('#bothLabelTemp').addClass('selected2');
        }
    });

    $(document).on('click', '.yearpicker', function() {
        for (i = new Date().getFullYear(); i > 1900; i--)
        {
            $(this).append($('<option />').val(i).html(i));
        }
    });

    $(".jobType").click(function() {
        var jobTypeVal = $(this).val();   
        // alert(jobTypeVal);
        if(jobTypeVal == 1){
            $('#internshipLabel').addClass('selected2');
            $('#jobLabel').removeClass('selected2');
            $('#bothJobLabelTemp').removeClass('selected2');
        }
        if(jobTypeVal == 2){
            $('#internshipLabel').removeClass('selected2');
            $('#jobLabel').addClass('selected2');
            $('#bothJobLabelTemp').removeClass('selected2');
        }
        if(jobTypeVal == 3){
            $('#internshipLabel').removeClass('selected2');
            $('#jobLabel').removeClass('selected2');
            $('#bothJobLabelTemp').addClass('selected2');
        }
    });

    $(".mode").click(function() {
        var modeVal = $(this).val();   
        // alert(modeVal);
        if(modeVal == 1){
            $('#wfhLabel').addClass('selected2');
            $('#onsiteLabel').removeClass('selected2');
            $('#hybridLabel').removeClass('selected2');
        }
        if(modeVal == 2){
            $('#wfhLabel').removeClass('selected2');
            $('#onsiteLabel').addClass('selected2');
            $('#hybridLabel').removeClass('selected2');
        }
        if(modeVal == 3){
            $('#wfhLabel').removeClass('selected2');
            $('#onsiteLabel').removeClass('selected2');
            $('#hybridLabel').addClass('selected2');
        }
    });   
    $(".myJobLocation").select2();
    $(".campus,.skillTools").select2();
    $(".mySelectCity,.myJobIndustry").select2({
      maximumSelectionLength: 3
  });

    $(".skillToolsProject,.myJobIndustryProject").select2({
          maximumSelectionLength: 3
      }); 
//     $('.mySelectCity').select2({
//   ajax: {
//     url: 'https://www.sociocharge.com/ajax/cityList.php',
//     data: function (params) {
//       var query = {
//         search: params.term,
//         type: 'public'
//       }

//       // Query parameters will be ?search=[term]&type=public
//       return query;
//     },
//     processResults: function (params) {
//       return {
//         results: $.map(params, function (key,value) {
//                  // alert(value);
//                  return {
//                   text: key,
//                   id: value,
//                   data: key.value
//                 };
//               })
//       }
//     },
//     cache: true,
//   }
// });

    var add_button      = $(".addFieldButton");
    var max_fields      = 10;
    var inputs = 0;

    $(document).on("click",".addFieldButton", function(e){
        e.preventDefault();
        var service_id= $('#flexCheckServiceType option:selected').val();
        var add;
        var value;

        var form=`<div class="card p-15 subAddConn m-b-10">`;
        form+=`<div class="row">`;

        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Title</label>`;
        form+=`<input type="text" class="form-control" name="project_title[]" value="" required="required">`;
        form+=`</div>`;
        form+=`</div>`; 


        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Company</label>`;
        form+=`<input type="text" class="form-control" name="project_company[]" value="" required="required">`;
        form+=`</div>`;
        form+=`</div>`; 


        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Start Date</label>`;
        form+=`</div>`;
        form+=`<div class="row">`;

        form+=`<div class="col-md-6">`;
        form+=`<div class="form-group-div">`;
        form+=`<select id='gMonth2' name="start_date_month[]" style="width: 100%;" class="form-control">`;
        form+=`<option value=''>--Select Month--</option><option value='Janaury'>Janaury</option><option value='February'>February</option><option value='March'>March</option><option value='April'>April</option><option value='May'>May</option><option value='June'>June</option><option value='July'>July</option><option value='August'>August</option><option value='September'>September</option><option value='October'>October</option><option value='November'>November</option><option value='December'>December</option>`;
        form+=`</select>`;
        form+=`</div>`;
        form+=`</div>`;

        form+=`<div class="col-md-6">`;
        form+=`<div class="form-group-div">`;
        form+=`<select name="start_date_year[]"  style="width: 100%;" class="form-control yearpicker">`;
        form+=`<option value=''>--Select Year--</option>`;
        form+=`</select>`;
        form+=`</div>`;
        form+=`</div>`;

        form+=`</div>`;
        form+=`</div>`;


        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">End Date</label>`;
        form+=`</div>`;
        form+=`<div class="row">`;

        form+=`<div class="col-md-6">`;
        form+=`<div class="form-group-div">`;
        form+=`<select id='gMonth2' name="end_date_month[]" style="width: 100%;" class="form-control">`;
        form+=`<option value=''>--Select Month--</option><option value='Janaury'>Janaury</option><option value='February'>February</option><option value='March'>March</option><option value='April'>April</option><option value='May'>May</option><option value='June'>June</option><option value='July'>July</option><option value='August'>August</option><option value='September'>September</option><option value='October'>October</option><option value='November'>November</option><option value='December'>December</option>`;
        form+=`</select>`;
        form+=`</div>`;
        form+=`</div>`;

        form+=`<div class="col-md-6">`;
        form+=`<div class="form-group-div">`;
        form+=`<select name="end_date_year[]" style="width: 100%;" class="form-control yearpicker">`;
        form+=`<option value=''>--Select Year--</option>`;
        form+=`</select>`;
        form+=`</div>`;
        form+=`</div>`;

        form+=`</div>`;
        form+=`</div>`;


        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Describe Your Role</label>`;
        form+=`<textarea type="text" class="form-control" name="project_role[]" value=""></textarea>`;
        form+=`</div>`;
        form+=`</div>`; 

        form+=`<div class="col-md-4">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Strengths</label>`;
        form+=`<select  class="form-control myJobIndustryProject" style="height:150px;" name="project_strength[`+inputs+`][]" multiple="multiple"><?php $objDropdown->listAllStrength('','Select strength');?></select>`;
        form+=`</div>`;
        form+=`</div>`; 


        form+=`<div class="col-md-4">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Skills</label>`;
        form+=`<select  class="form-control skillToolsProject" style="height:150px;" name="project_skills[`+inputs+`][]" multiple="multiple"><?php $objDropdown->listAllSkill('','Select skills');?></select>`;
        form+=`</div>`;
        form+=`</div>`; 


        form+=`<div class="col-md-4">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Tools</label>`;
        form+=`<select  class="form-control skillToolsProject" style="height:150px;" name="project_tool[`+inputs+`][]" multiple="multiple"><?php $objDropdown->listAllTool('','Select tools');?></select>`;
        form+=`</div>`;
        form+=`</div>`; 


        form+=`<div class="col-md-12">`;
        form+=`<div class="form-group-div">`;
        form+=`<label class="bmd-label-floating">Project link:</label>`;
        form+=`<input type="url" class="form-control" name="project_link[]" value="">`;
        form+=`</div>`;
        form+=`</div>`; 

        form+=`<div class="col-md-12 m-t-10">`;
        form+=`<a class="btn btn-sm pull-right btn-danger deleteField" href="javascript:;">`;
        form+=`<i class="fa fa-times-circle"></i>`;
        form+=`</a>`;
        form+=` </div>`;

        form+=`</div>`;
        form+=`</div>`;

        

        form+=` </div>`;
        form+=`<div class="clearfix">`;
        form+=` </div>`;

        add = $(form);
        if(inputs < max_fields){


         $(".formBoxArea").append(add); //add input box
         $(".skillToolsProject,.myJobIndustryProject").select2({
          maximumSelectionLength: 3
      }); 
         inputs++;
     }
     else
     {
       alert('You Reached the limits')
   }
});
$(document).on("click",".deleteField", function(e){
        e.preventDefault();$(this).closest(".subAddConn").remove(); /*$(this).parent('div').remove(); */inputs--;
});


$(document).on("click",".deleteFieldUpdate", function(e){
    var delProjectId = $(this).attr('del-id');
    var thisClass  = $(this);
    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#ff5909',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, completed it!'
  }).then((result) => {

      if (result.isConfirmed) {
         $.ajax({
            url:"https://www.sociocharge.com/ajax/delProject.php",
            type:"POST",
            data:{'id':delProjectId},
            success:function(result){
        // alert(result);
              if(result==200){
               Swal.fire(
                'Completed!',
                'Your project is removed.',
                'success'
                )
        thisClass.closest(".subAddConnUpdate").remove(); /*$(this).parent('div').remove(); */inputs--;
           }if(result==400){
               Swal.fire(
                'error!',
                'Something went wrong.',
                'error'
                )
           } 
       }
   })
     }else{
       Swal.fire(
        'Cancelled!',
        'Process has been Cancelled.',
        'success'
        )
   }

})

});



$(document).ready(function(){
    
    $('.panel').on('shown.bs.collapse', function(){
            $(this).find(".form-desc-header").removeClass("active");
        }).on('hidden.bs.collapse', function(){
            $('.panel').find(".collapsed").addClass("active"); 
    }); 
     
 });


// $(document).ready(function(){
    
//  $('.collapse').on('shown.bs.collapse', function(){
//  $(this).parent().find(".glyphicon-plus").removeClass("glyphicon-plus").addClass("glyphicon-minus");
//  }).on('hidden.bs.collapse', function(){
//  $(this).parent().find(".glyphicon-minus").removeClass("glyphicon-minus").addClass("glyphicon-plus");
//  }); 
     
//  });


var major_degree = "<?php echo $userdetail->major_degree;?>";
if(major_degree != ''){
var degree = $('#degree').val();
    $("#majorDegree").html('');
    $.ajax({
      type: 'POST',
      url: 'ajax/getMajorDegree.php',
      data:{degree:degree,major_degree:major_degree},
      success: function(result) {
              // $.each(result,function(key,value){
              //     $("#city").append('<option value="'+key+'">'+value+'</option>');
              // });
        $("#majorDegree").html(result);
    }
});
}

$(document).on("change","#degree",function() { 
    var degree = $('#degree').val();
    $("#majorDegree").html('');
    $.ajax({
      type: 'POST',
      url: 'ajax/getMajorDegree.php',
      data:{degree:degree,major_degree:major_degree},
      success: function(result) {
              // $.each(result,function(key,value){
              //     $("#city").append('<option value="'+key+'">'+value+'</option>');
              // });
        $("#majorDegree").html(result);
    }
});
});


 $("#resumeUploader").change(function () {
        var fileExtension = ['pdf'];
        if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
            // alert("Only formats are allowed : "+fileExtension.join(', '));
            $("#resumeUploader").val('');
            Swal.fire(
        'Please upload pdf file only.',
        '',
        'warning'
        )
        }
    }); 

 $('#class_of').each(function() {

  var year = (new Date()).getFullYear();
  var selectClassOf = "<?php echo $userdetail->class_of;?>";
  if(selectClassOf != ''){
    var current = selectClassOf;
}else{
    var current = year;
}
year -= 10;
for (var i = 0; i < 16; i++) {
    if ((year+i) == current)
        $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
    else
        $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
}
})
</script>
</body>
</html>