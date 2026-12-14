@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$fee_type = DB::table('app_program_fee_type')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

   $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  /* border: 0px solid #ddd; */
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #6c757d;
  color: white;
}

   @media only screen and (max-width: 768px) {
     
        
       
   }
   @media only screen and (min-width: 768px) {
     
          
      }
                .form-control-sm {
    height: 30px !important;
}
</style>    
</head>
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
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
  <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Fee Type List</b> <a href="javascript:void(0);" style="font-size:10px;"  class="btn btn-primary add_new">Add New+</a></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Name</th>
                                            <th>Fee Code</th>
                                            <th>Description</th>
                                            
                                
                                      
                                            <th>Date</th> 
                                            <th>Action</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($fee_type as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->fee_code}}</td>
    <td>{{$data->description}}</td>
    <td>{{$data->created_at}}</td>
 


    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-name="{{$data->name}}" data-fee_code="{{$data->fee_code}}" data-description="{{$data->description}}"  class="btn btn-info edit">Edit</a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>
        </td>
  </tr>
  @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Fee Type</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-12">
<label>Name</label>
<input class="form-control" type="text" name="name"   required />
<span class="Error"></span>
</div>

<div class="form-group col-md-12">
<label>Fee Code</label>
<input class="form-control"  type="text" name="fee_code"   required />
<span class="Error"></span>
</div>

<div class="form-group col-md-12">
<label>Description</label>
<input class="form-control"  type="text" name="description"   required />
<span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->

<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Edit Fee Type</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group col-md-12">
<label>Name</label>
<input class="form-control" type="text" name="name" id="name"  required />
<span class="Error"></span>
</div>

<div class="form-group col-md-12">
<label>Fee Code</label>
<input class="form-control"  type="text" name="fee_code" id="fee_code"   required />
<span class="Error"></span>
</div>

<div class="form-group col-md-12">
<label>Description</label>
<input class="form-control"  type="text" name="description" id="description"  required />
<span class="Error"></span>
</div>


<div class="form-group contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>

<!--Edit Modal-->


 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
     <div class="modal-content">
       <div class="modal-header">
         <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
           <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
           <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
       </div>
       <div class="modal-footer">
         <button type="submit" class="btn btn-primary" id="remove">Done</button>
       </div>
       </form>
     </div>
   </div>
 </div>

 <!--Delete Modal-->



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
url: "{{url('add_fee_type')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Fee Type  Added  Successfully", "", "success", {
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
url: "{{url('delete_fee_type')}}",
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
           var fee_code = $(this).attr("data-fee_code");
         
     


            $('#id').val(id);
            $('#name').val(name);
            $('#description').val(description);
            $('#fee_code').val(fee_code);
       

         
            
            $('#edit_modal').modal('show');

});

     $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_fee_type')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');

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
window.location = "{{ url('staff/login')}}";
</script> @endif