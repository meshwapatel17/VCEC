@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$fee_setup = null;
$plan = null;
try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_account')) {
        $fee_setup = DB::table('app_program_affiliate_account')->where('id', $adminlogin->id ?? 1487)->first();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
        $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id ?? 1487)->first();
    }
} catch (\Exception $e) {}

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));
@endphp
<style>
 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
    @media only screen and (max-width: 768px) {
     
           .dt-button{
           display:none !important;
       } 
       
   }
   @media only screen and (min-width: 768px) {
     
           .mobile_excel{
         display:none !important;
     }
      }
    .container{
        padding:unset !important;
    }
    .dt-button{
        
        float:right;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }
</style>
 <div class="layout-page">
          <!-- Navbar -->

     
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
<body>
   
    
    <section class="main" style="">
      
           <!-- Begin Page Content -->
         


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 ">
                        <div class="card-header py-3">
  <h3 class="mt-2" style="margin-top: 10px;"><b style="font-size:18px;">Fee Receipet Setup</b>
  

  
  </h3>                        </div>
                        
                        
                        <div class="card-body">
                            <div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-7">
<label class="form-label">Receipet Series No</label>
<input class="form-control" type="text" name="series_no" value="{{$fee_setup->series_no ?? ''}}"   required />
</div>



<div class="form-group mb-2 col-md-7">
    <label class="form-label">Status</label>
    <select class="form-select" aria-label="Default select example" name="auto_receipet">
        <option value="1" {{ isset($fee_setup->auto_receipet) && $fee_setup->auto_receipet == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ isset($fee_setup->auto_receipet) && $fee_setup->auto_receipet == 0 ? 'selected' : '' }}>Not Active</option>
    </select>
</div>



<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Update Now</button>
</div>
</div>
</form>
</div>
</div>
                        </div>
                    </div>

             




    </section>
   
    
    
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
        $('.add_new').on('click', function(e) {

$('#add_modal').modal('show');
});

     $('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('auto_receipet_update')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Data Updated Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


},
error: function(errResponse) {
swal("Somthing Went Wrong!", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


    
            $('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);
$('#deleteModal').modal('show');

 

});


// Delete Yes 

    $('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_fee_group')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


// Update Call Logs

        $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var name = $(this).attr("data-name");
           var description = $(this).attr("data-description");
         
     


            $('#id').val(id);
            $('#name').val(name);
            $('#description').val(description);
       

         
            
            $('#edit_modal').modal('show');

});

     $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_fee_group')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#visitors_modal').modal('hide');

swal("Details  Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

      $('.close').on('click', function(e) {

$('#add_modal').modal('hide');
});
      $('.close').on('click', function(e) {

$('#edit_modal').modal('hide');
});




$('.all_plan_modal').on('click', function(e) {

$('#getpremiummodal').modal('show');

});

$('.ifstartup').on('click', function(e) {
  
$('#getpremiummodal').modal('show');

});


 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
  });

    </script>
</body>
      </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif