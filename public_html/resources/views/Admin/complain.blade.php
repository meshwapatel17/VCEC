@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));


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
<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
 <div class="layout-page">
          <!-- Navbar -->


          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
<body>
    

        <section class="main" style="">
      
           <!-- Begin Page Content -->
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-3">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-3">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         <div class="col-lg-3">
<label class="form-label"> Complain Type</label>
                                             <select class="form-select" aria-label="Default select example" id="call_type">
<option selected disabled>Select</option>
<option value="Course">Course</option>
<option value="Admission">Admission</option>
<option value="Fee">Fee</option>
<option value="Other">Other</option>

</select>

                                         </div>
                                         <div class="col-lg-3">
<label class="form-label"> Complain Status</label>
 
                                             <select class="form-select" aria-label="Default select example" id="status">
                                                 <option selected disabled>Select</option>
<option value="Solved">Solved</option>
<option value="Unsolved">Unsolved</option>
<option value="Inprogress">Inprogress</option>

</select>

                                         </div>
                                         
                                         <div class="col-lg-4">
                                             
                                              
                                         </div>
                                         
                                         <div class="col-lg12">
                                            <div class="d-flex mt-4" style="  justify-content: end;">
                                                 <button class="btn  btn-success me-2" id="searchButton" >Search</button>
                                                <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>

                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Complains  (<span id="total_inq">0</span>)</b>
                                            @if(!empty($plan))
                                                                                       @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_complain" >Add New+</a> 
@else

@endif
                                            @else
<a href="javascript:void(0);"   class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> 

@endif
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-8">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                    </div>
                                   <div class="col-lg-4">
                                       <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                </div>
                                   
                                </div>
                            <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                         <th>Action</th>
                                         <th style="white-space: pre !important;">Complain By</th>
                                        <th style="white-space: pre !important;">Complain Type </th>
                                        <th style="white-space: pre !important;">Complain Status </th>
                                        <th style="white-space: pre !important;">Phone</th>
                                        <th style="white-space: pre !important;"> Date</th>
                                        <th style="white-space: pre !important;"> Description</th>
                                        <th style="white-space: pre !important;"> Documents</th>
                                        <th style="white-space: pre !important;">ACTION TAKEN</th>
                                        <th style="white-space: pre !important;">ASSIGNED To</th>
                                     
                                    
                                       
                                    
                            
                                           
                                          
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
  

                                      
                                    </tbody>
                                </table>
                                
                                <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>
                            </div>
                        </div>
                    </div>

          
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="complain_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Complain   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="complain_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain By</label>
<input class="form-control" type="text" name="complain_by"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain Type</label>
<select class="form-control"  name="complain_type" aria-label="Default select example">
<option value="Course">Course</option>
<option value="Admission">Admission</option>
<option value="Fee">Fee</option>
<option value="Other">Other</option>

</select>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain Status</label>
<select class="form-control"  name="status" aria-label="Default select example">
<option value="Solved">Solved</option>
<option value="Unsolved">Unsolved</option>
<option value="Inprogress">Inprogress</option>

</select>
</div>

<div class="form-group mb-2 col-md-12">
<label class="form-label">Date</label>
<input class="form-control"  type="date" name="date"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="col-md-12 form-group mb-2">
<textarea  name="description" class="form-control required" rows="3" placeholder="Call description . . ."></textarea>
</div>
<div class="col-md-6 form-group mb-2">
<label class="form-label">Action Taken</label>
<select class="form-control"  name="action_taken" aria-label="Default select example">
<option value="Yes">Yes</option>
<option value="No">No</option>


</select>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Assigned (Name)</label>
<input class="form-control"  type="text" name="assigned"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
        <label class="form-label">Attach Document</label>
<input class="form-control" type="file" name="documents"    />
<span class="Error"></span>
</div>


<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Complain   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain By</label>
<input class="form-control" type="text" id="complain_by" name="complain_by"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Phone</label>
<input class="form-control" type="text" id="phone" name="phone"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain Type</label>
<select class="form-control"  name="complain_type" id="complain_type" aria-label="Default select example">

<option value="Course">Course</option>
<option value="Admission">Admission</option>
<option value="Fee">Fee</option>
<option value="Other">Other</option>

</select>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Complain Status</label>
<select class="form-control"  name="status" id="status" aria-label="Default select example">
<option value="Solved">Solved</option>
<option value="Unsolved">Unsolved</option>
<option value="Inprogress">Inprogress</option>

</select>
</div>
<div class="form-group mb-2 col-md-12">
<label class="form-label">Date</label>
<input class="form-control"  type="date" name="date" id="date"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="col-md-12 form-group mb-2">
<textarea  name="description" class="form-control required" id="description" rows="3" placeholder="Call description . . ."></textarea>
</div>
<div class="col-md-6 form-group mb-2">
<label class="form-label">Action Taken</label>
<select class="form-control"  name="action_taken" id="action_taken" aria-label="Default select example">
<option value="Yes">Yes</option>
<option value="No">No</option>


</select>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Assigned (Name)</label>
<input class="form-control"  type="text" name="assigned" id="assigned"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
        <label class="form-label">Attach Document</label><br>
        <img src="" class="mb-2 "    style="height:50px;" id="documents" />
<input class="form-control" type="file" name="documents"   />
<span class="Error"></span>
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove" >Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->
    </section>
    
    

      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
    <script>
     let plan = $('#plan').val();
       // Ensure jsPDF and autoTable are available in the global scope
        const { jsPDF } = window.jspdf;
        var    source='';
        var fromDate ='';
        var toDate ='';
        var call_type ='';
        var status ='';
        var searchKeyword='';
       var currentPage = 1;
$(document).ready(function() {
    
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_complains_api(currentPage, searchKeyword);
        } else {
            view_complains_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
         source = $('#enquirySource').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         call_type = $('#call_type').val();
         status = $('#status').val();
         searchKeyword = $('.search_data').val();
    

        view_complains_api(currentPage, searchKeyword, source, fromDate, toDate, call_type,status);
    });
    
          $('#resetButton').on('click', function() {
    
          source='';
        fromDate ='';
        toDate ='';
        call_type ='';
        status ='';
        searchKeyword='';

view_complains_api(1);
});

    view_complains_api(); // Initial load

  
});
  function view_complains_api(page = 1, search = '', source = '', fromDate = '', toDate = '', call_type = '',status = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_complains_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type,
                status: status
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

                result.forEach(function(data, index) {
                    let status = data.status;
                    let button_status;

                    switch (status) {
                        case "Solved":
                            button_status = '<button class="btn btn-sm btn-success" style="width: max-content;">Solved</button>';
                            break;
                        case "Inprogress":
                            button_status = '<button class="btn btn-sm btn-warning" style="width:max-content;">Inprogress</button>';
                            break;
                        case "Unsolved":
                            button_status = '<button class="btn btn-sm btn-danger" style="width: max-content;">Unsolved</button>';
                            break;
                        default:
                            button_status = '<button class="btn btn-sm btn-danger" style="width:max-content;">Rejected</button>';
                            break;
                    }

                    let source_data = data.source || 'Not Available';
                    let followup_date = data.follow_date || 'Not Available';

               let documents ='';
                    
                    if(data.documents){
                        
                    
                        documents ='<img src="' + data.documents + '" style="height:50px;"  />';
                    }else{
                        
                        documents='Not Avilable';
                    }

                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                                 <td class="d-flex" style="gap:5px;">
        <a href="javascript:void(0);" data-id="${data.id}"  data-documents="${data.documents}" data-complain_by="${data.complain_by}" data-phone="${data.phone}" data-date="${data.date}"
        data-complain_type="${data.complain_type}" data-description="${data.description}" data-action_taken="${data.action_taken}" data-assigned="${data.assigned}" class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
                            <td style="white-space: pre !important;">${data.complain_by}</td>
                            <td style="white-space: pre !important;">${data.complain_type}</td>
                            <td style="white-space: pre !important;">${button_status}</td>
                            <td style="white-space: pre !important;">${data.phone}</td>
                            <td style="white-space: pre !important;">${data.date}</td>
                            <td style="white-space: pre !important;">${data.description}</td>
                            <td style="white-space: pre !important;">${documents}</td>
                            <td style="white-space: pre !important;">${data.action_taken}</td>
                            <td style="white-space: pre !important;">${data.assigned}</td>
  
                        </tr>
                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_complains_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Update Call Logs

        $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var complain_by = $(this).attr("data-complain_by");
           var phone = $(this).attr("data-phone");
           var date = $(this).attr("data-date");
           var complain_type = $(this).attr("data-complain_type");
           var description = $(this).attr("data-description");
           var action_taken = $(this).attr("data-action_taken");
           var assigned = $(this).attr("data-assigned");
          
           var note = $(this).attr("data-note");
            var documents = $(this).attr("data-documents");

            $('#id').val(id);
            $('#complain_by').val(complain_by);
            $('#phone').val(phone);
            $('#date').val(date);
            $('#complain_type').val(complain_type);
            $('#description').val(description);
            $('#note').val(note);
            $('#action_taken').val(action_taken);
            $('#assigned').val(assigned);
            $('#documents').attr('src',documents);
         
            
              if(plan == 'Premium'){
            $('#edit_modal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }

});

            //   Delete    
$('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);


 
  if(plan == 'Premium'){
           $('#deleteModal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }
});

                
                
            }
        });
    }
        
        
          $('.add_complain').on('click', function(e) {

$('#complain_modal').modal('show');
});

     $('#complain_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_complain')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#complain_modal').modal('hide');

swal("Complain  Added  Successfully", "", "success");
 $('#complain_form')[0].reset();
view_complains_api();

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  
    
    // Edit form
     $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_complain')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');

swal("Complain  Updated  Successfully", "", "success");
view_complains_api();

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 



// Delete Yes 

  $('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_complain')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');
$("#remove").prop('disabled', false);

swal("Data Deleted  Successfully", "", "success");
view_complains_api();




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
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








$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
           affiliate_id: affiliate_id,
             data_name: "complains",
                page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type,
                status: status
        },
        success: function(result) {

            if (result.data) {
                // Create a new Workbook and Worksheet
                var workbook = XLSX.utils.book_new();

                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row) {
                    var cleanedRow = Object.assign({}, row);

                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }

                    return cleanedRow;
                });

                // Convert the data to a worksheet
                var worksheet = XLSX.utils.json_to_sheet(cleanedData);

                // Add the Worksheet to the Workbook
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                // Convert the Workbook to an Excel file
                var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });

                // Save the Excel file as a Blob
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    var isAndroid = /Android/i.test(navigator.userAgent);
 if (isAndroid) {
     
                // Prepare FormData to send the file
                var formData = new FormData();
                formData.append('file', blob, 'complains.xlsx');
                formData.append('affiliate_id', affiliate_id); // additional data

                // Send the file to the server
                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Assuming the response contains the file path
                        if (response.data) {

                            // Trigger file download
                            var downloadLink = document.createElement('a');
                            downloadLink.href = response.data;  // Path to the file
                            downloadLink.download = 'complains.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            console.log('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        console.log('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'complains.xlsx');

 }
            }
        }
    });
});


$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
         affiliate_id: affiliate_id,
             data_name: "complains",
                page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type,
                status: status
        },
        success: function(result) {
            if (result.data) {
                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row, index) {
                    var cleanedRow = Object.assign({}, row);
                    cleanedRow["Sr No."] = index + 1; // Add "Sr No." column with sequential numbers
                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }
                    return cleanedRow;
                });

                // Get the table headers from the keys of the first object
                let headers = Object.keys(cleanedData[0]);

                // Move "Sr No." to the first column position
                headers = ["Sr No.", ...headers.filter(header => header !== "Sr No.")];

                // Create a new jsPDF instance in landscape mode
                const doc = new jsPDF('l', 'mm', 'a4');

                // Set font size to be smaller
                const fontSize = 8; // Smaller font size
                doc.setFontSize(fontSize);

                // Calculate column widths
                const pageWidth = doc.internal.pageSize.width - 20; // Page width with margin
                const columnCount = headers.length;
                const columnWidth = pageWidth / columnCount; // Divide the available page width by the number of columns

                // Generate the PDF table
                doc.autoTable({
                    head: [headers],
                    body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                    theme: 'grid', // Optional: 'grid', 'striped', 'plain'
                    styles: {
                        fontSize: fontSize, // Apply the smaller font size
                        cellPadding: 1, // Adjust padding for smaller font
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [22, 160, 133], // Custom header background color
                        textColor: [255, 255, 255], // Custom header text color
                        fontSize: fontSize + 1, // Slightly larger font size for headers
                        fontStyle: 'bold'
                    },
                    columnStyles: headers.reduce((styles, header, index) => {
                        styles[index] = { cellWidth: columnWidth };
                        return styles;
                    }, {}),
                    margin: { top: 10 }, // Adjust margin as needed
                    pageBreak: 'auto', // Automatically handle page breaks if needed
                    startY: 20 // Adjust the starting vertical position
                });
                
                // Detect Android Device
                var isAndroid = /Android/i.test(navigator.userAgent);
                
                if (isAndroid) {
                    // Convert PDF to Blob
                    var pdfBlob = doc.output('blob');
                    
                    // Prepare FormData to send the file
                    var formData = new FormData();
                    formData.append('file', pdfBlob, 'complains.pdf');
                    formData.append('affiliate_id', affiliate_id); // additional data

                    // Send the PDF file to the server
                    $.ajax({
                        url: "{{url('save_excel_file/admission_inquiry')}}",
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            // Assuming the response contains the file path
                            if (response.data) {
                                // Trigger file download from server
                                var downloadLink = document.createElement('a');
                                downloadLink.href = response.data;  // Path to the file on the server
                                downloadLink.download = 'complains.pdf';  // File name for download
                                document.body.appendChild(downloadLink);
                                downloadLink.click();
                                document.body.removeChild(downloadLink);  // Clean up
                            } else {
                                console.log('File uploaded but no download link found.');
                            }
                        },
                        error: function() {
                            console.log('Failed to upload PDF file.');
                        }
                    });
                } else {
                    // Non-Android devices: Directly download the PDF
                    doc.save('complains.pdf');
                }
            }
        }
    });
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
</script>
@endif