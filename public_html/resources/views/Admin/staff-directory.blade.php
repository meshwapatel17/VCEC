@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.master') 
@section('main_material')
@php 
$calls = DB::table('app_program_affiliate_calls')->where('affiliate_id',$adminlogin->id)->get();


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
<body>
    <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container-fluid">


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
  <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Absent Calling List</b> <a href="javascript:void(0);" style="font-size:10px;" class="btn btn-primary add_calls">Add New+</a></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th> Name</th>
                                            <th>Phone</th>
                                            
                                
                                            <th>Date</th>
                                            <th>Next Follow Up Date</th>
                                            <th>Call Type</th>
                                            <th>Duration</th>
                                            <th>Description</th>
                                            <th>Notes</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                                       @foreach($calls as $key=>$data)
  <tr>
    <td>{{$key+1}}</td>
    <td>{{$data->name}}</td>
    <td>{{$data->phone	}}</td>
    <td>{{$data->date}}</td>
    <td>{{$data->next_date}}</td>
    <td>{{$data->call_type}}</td>
    <td>{{$data->duration}}</td>
    <td>{{$data->description}}</td>
    <td>{{$data->note}}</td>
    <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-name="{{$data->name}}" data-phone="{{$data->phone}}" data-date="{{$data->date}}"
        data-next_date="{{$data->next_date}}" data-description="{{$data->description}}" data-call_type="{{$data->call_type}}" data-duration="{{$data->duration}}" data-note="{{$data->note}}" class="btn btn-info edit">Edit</a>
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
<div class="modal fade" id="calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Add Call Log</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="calls_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group col-md-6">
<label>Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Phone</label>
<input class="form-control" type="text" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group col-md-6">
<label>Call Type</label>
<select class="form-control"  name="call_type" aria-label="Default select example">
<option value="Outgoing">Outgoing</option>
<option value="Incoming">Incoming</option>

</select>
</div>

<div class="form-group col-md-6">
<label>Duration</label>
<input class="form-control" type="text"  name="duration"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Date</label>
<input class="form-control"  type="date" name="date"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
<label>Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" value="1"  pattern="[0-9]{10}"    required />
<span class="Error"></span>
</div>

<div class="col-md-12 form-group">
<textarea  name="description" class="form-control required" rows="3" placeholder="Call description . . ."></textarea>
</div>
<div class="col-md-12 form-group">
<textarea  name="note" class="form-control required" rows="3" placeholder="Call additional notes . . ."></textarea>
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
                <div class="modal fade" id="edit_calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h3>
Edit Call Log</h3>
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>

</div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_calls_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">

<div class="row">
<div class="form-group col-md-6">
     <label>Name</label>
<input class="form-control" type="text" name="name" id="name" title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
      <label>Phone</label>
<input class="form-control" type="text" id="phone" name="phone"  pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group col-md-6">
     <label>Call Type</label>
<select class="form-control"  name="call_type" id="call_type" aria-label="Default select example">
      <option value="Outgoing">Outgoing</option>
  <option value="Incoming">Incoming</option>

</select>
</div>

<div class="form-group col-md-6">
    <label>Duration</label>
<input class="form-control" type="text" id="duration" name="duration"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
    <label>Date</label>
<input class="form-control" type="date" id="date" name="date"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group col-md-6">
      <label>Next Follow Up Date</label>
<input class="form-control" type="date" id="next_date" name="next_date"   pattern="[0-9]{10}"    required />
<span class="Error"></span>
</div>

<div class="col-md-12 form-group">
<textarea  name="description" class="form-control required" id="description" val="" rows="2" placeholder="Call description . . ."></textarea>
</div>
<div class="col-md-12 form-group">
<textarea  name="note" class="form-control required" rows="2" id="note" placeholder="Call additional notes . . ."></textarea>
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
      <div class="modal-body">
          <form method="POST" id="delete_yes">
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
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
        $('.add_calls').on('click', function(e) {

$('#calls_modal').modal('show');
});

     $('#calls_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_calls')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#visitors_modal').modal('hide');

swal("Call Log Added  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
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
url: "{{url('delete_calls')}}",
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
           var phone = $(this).attr("data-phone");
           var duration = $(this).attr("data-duration");
           var date = $(this).attr("data-date");
           var next_date = $(this).attr("data-next_date");
           var call_type = $(this).attr("data-call_type");
           var description = $(this).attr("data-description");
          
           var note = $(this).attr("data-note");

            $('#id').val(id);
            $('#name').val(name);
            $('#phone').val(phone);
            $('#date').val(date);
            $('#next_date').val(next_date);
            $('#call_type').val(call_type);
            $('#note').val(note);
            $('#duration').val(duration);
            $('#description').val(description);
            
            $('#edit_calls_modal').modal('show');

});

     $('#edit_calls_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_calls')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#visitors_modal').modal('hide');

swal("Call Log Updated  Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

   $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
    </script>
</body>
</html>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif