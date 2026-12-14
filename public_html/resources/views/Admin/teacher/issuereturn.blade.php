@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php  

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
  
$students = DB::table('app_program_enquiries')
    ->where('app_program_enquiries.is_admission', '=', '1')
        ->where('app_program_enquiries.upgrade_status', '=', '0')

    ->where('app_program_enquiries.status', '=', 'DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.affiliate_id', $teacherlogin->affiliate_id)
    ->get();
$books = DB::table('app_program_books')
        ->where('avl_status', '=', '1')
        ->where('available_qty', '!=', '0')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->get();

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
    
 .select2-container--default .select2-selection--single {
  height: 38px;
  background-color: #fff;
  border: 1px solid #eee;
  border-radius: 4px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
  margin-top: 4px;
  color: #697a8d;
  line-height: 28px;
}
</style>
<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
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
                        <div class="col-lg-12 p-4">
                            
                          
                            <h4>Issue Book</h4>
                            <div class="content_form">
                                
                                <form id="issue_form" method="POST" action="javascript:void(0);" >
                                    <div class="row">
                                        <div class="col-4">
                                            <label class="form-label">Select Student </label>
                                            
                                             <select class="form-control" aria-label="Default select example" name="student_id" id="enquirySource">
                        
                                              <option >Select Student</option>
                                            @foreach($students as $data)
                                            <option value="{{$data->id}}">{{$data->name}} ( Adm. No : {{$data->admission_no}} )</option>
                                            @endforeach


                                           </select>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label">Select Book </label>
                                            
                                             <select class="form-select" aria-label="Default select example" name="book_id">
                                                 <option selected disabled>Select</option>

                                            @foreach($books as $data)
                                            <option value="{{$data->id}}">{{$data->title}}-{{$data->isbn_no}}</option>
                                            @endforeach


                                           </select>
                                        </div>
                                                <div class="col-4">
                                            <label class="form-label">Issue Date </label>
                                            
               <input type="date" class="form-control" name="issue_date"   />

                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="" style="display: flex;
  justify-content: end;">
                                                 <button class="btn  btn-success me-2" type="submit" >Issue Now</button> 
                                            </div>
                                           
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                            
                            
                     
                            
                        </div>
                      
                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-4">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>


                                         <div class="col-lg-4">
                                            <div class="d-flex mt-4" style="  justify-content: flex-start;">
                                                 <button class="btn  btn-success me-2" id="searchButton" >Search</button>
                                                <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>

                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Issued Books  (<span id="total_inq">0</span>)</b>
                                           
    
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
                                         <th style="white-space: pre !important;">Issue Date</th>
                                         <th style="white-space: pre !important;">Return Date</th>
                                        <th style="white-space: pre !important;">Name </th>
                                        <th style="white-space: pre !important;">Mobile</th>
                                        <th style="white-space: pre !important;">Admission No</th>
                                        <th style="white-space: pre !important;"> Library Card No.</th>
                                        <th style="white-space: pre !important;"> Book Title</th>
                                        <th style="white-space: pre !important;">Author</th>
                                        <th style="white-space: pre !important;">ISBN No.</th>

                                    
                                        
                                    
                            
                                           
                                          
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
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
           <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Parcel   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Name</label>
<input class="form-control" type="text" name="name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-6">
<label class="form-label">Parcel Type</label>
<select class="form-control"  name="parcel_type" aria-label="Default select example">
<option value="Sent">Sent</option>
<option value="Recieved">Recieved</option>


</select>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Refernce No.</label>
<input class="form-control"  type="text" name="reference_no"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Date</label>
<input class="form-control"  type="date" name="date"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="col-md-12 form-group mb-2">
<textarea  name="address" class="form-control required" rows="3" placeholder="Address . . ."></textarea>
</div>

<div class="col-md-12 form-group mb-2">
<textarea  name="note" class="form-control required" rows="3" placeholder="Notes . . ."></textarea>
</div>
<div class="form-group mb-2 col-md-12">
        <label class="form-label">Attach Document</label>
<input class="form-control" type="file" name="documents"   required />
<span class="Error"></span>
</div>


<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact"  >Submit Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Parcel   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Name</label>
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-6">
<label class="form-label">Parcel Type</label>
<select class="form-control"  name="parcel_type" id="parcel_type" aria-label="Default select example">
<option value="Sent">Sent</option>
<option value="Recieved">Recieved</option>


</select>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Refernce No.</label>
<input class="form-control"  type="text" name="reference_no" id="reference_no"  required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Date</label>
<input class="form-control"  type="date" name="date" id="date"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="col-md-12 form-group mb-2">
<textarea  name="address" class="form-control required" id="address" rows="3" placeholder="Address . . ."></textarea>
</div>

<div class="col-md-12 form-group mb-2">
<textarea  name="note" class="form-control required" id="note" rows="3" placeholder="Notes . . ."></textarea>
</div>

<div class="form-group mb-2 col-md-12">
        <label class="form-label">Attach Document</label><br>
        <img src="" class="mb-2 "    style="height:50px;" id="documents" />
<input class="form-control" type="file" name="documents"   />
<span class="Error"></span>
</div>

<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact"  >Submit Now</button>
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
 <div class="modal fade" id="ReturnModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
           <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Return Book </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="return_form">
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="id" id="return_id" value="" />
                   <input type="hidden" name="book_id" id="book_id" value="" />
                   <div class="form-group mb-2">
<label class="form-label">Return Date</label>
<input class="form-control"  type="date" name="return_date"  required placeholder=""/>
<span class="Error"></span>
</div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove"  >Done</button>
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
       let currentPage = 1;
       var  source='';
        var fromDate ='';
        var toDate ='';
        var call_type ='';
        var status ='';
        var searchKeyword='';
$(document).ready(function() {
    
        $('#enquirySource').select2({
        allowClear: true
    });
    
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_postal_api(currentPage, searchKeyword);
        } else {
            view_postal_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
         source = $('#enquirySource').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         call_type = $('#call_type').val();
         searchKeyword = $('.search_data').val();
    

        view_postal_api(currentPage, searchKeyword, source, fromDate, toDate, call_type);
    });

         $('#resetButton').on('click', function() {
    
          source='';
        fromDate ='';
        toDate ='';
        call_type ='';
        searchKeyword='';
         $('#enquiryFromDate').val('');
        $('#enquirytoDate').val('');
        $('#call_type').val('Select');
        

view_postal_api();
});
    view_postal_api(); // Initial load

  
});
  function view_postal_api(page = 1, search = '', source = '', fromDate = '', toDate = '', call_type = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_issued_books_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type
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


                 let return_button ='';
                    
                    if(data.return_date){
                        
                                                return_button ='<a   href="javascript:void(0);"  class="btn btn-sm btn-success "  >Returned</a>';

                    
                    }else{
                                                return_button ='<a href="javascript:void(0);" class="btn btn-sm btn-secondary return_book" data-id="'+data.id+'" data-book_id="'+data.book_id+'" >Return</a>';

                        
                    }
                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                             
                            <td style="white-space: pre !important;">${return_button}</td>
                            <td style="white-space: pre !important;">${data.issue_date}</td>
                            <td style="white-space: pre !important;">${data.return_date || '-'}</td>
                            <td style="white-space: pre !important;">${data.name}</td>
                            <td style="white-space: pre !important;">${data.phone}</td>
                            <td style="white-space: pre !important;">${data.admission_no}</td>
                            <td style="white-space: pre !important;">${data.library_card_no ?? ''}</td>
                            <td style="white-space: pre !important;">${data.title}</td>
                            <td style="white-space: pre !important;">${data.author ?? ''}</td>
                            <td style="white-space: pre !important;">${data.isbn_no ?? ''}</td>
     
                        </tr>
                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_postal_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Update Call Logs

        $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var name = $(this).attr("data-name");
           var parcel_type = $(this).attr("data-parcel_type");
         
           var date = $(this).attr("data-date");
           var reference_no = $(this).attr("data-reference_no");
           var address = $(this).attr("data-address");
           var note = $(this).attr("data-note");
           var documents = $(this).attr("data-documents");


            $('#id').val(id);
            $('#name').val(name);
            $('#parcel_type').val(parcel_type);
            $('#reference_no').val(reference_no);
            $('#date').val(date);
            $('#address').val(address);
            $('#note').val(note);
             $('#documents').attr('src',documents);

         
              if(plan == 'Premium'){
            $('#edit_modal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }
          

});

            //   Delete    
            $('.return_book').on('click', function(e) {
                
            var id = $(this).attr("data-id");
            var book_id = $(this).attr("data-book_id");
           
            $('#return_id').val(id);
            $('#book_id').val(book_id);
            
            
            
            $('#ReturnModal').modal('show');
            
            
            });


                
                
            }
        });
    }
        
        // End Function
        
        
        
        $('.add_new').on('click', function(e) {

$('#add_modal').modal('show');
});

     $('#issue_form').submit(function(e){

$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('issue_books')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

swal("Book Issued Successfully", "", "success");
location.reload();


},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

 
    
    // Edit form



// Delete Yes 

   $('#return_form').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('return_book')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#ReturnModal').modal('hide');
view_postal_api();
$("#remove").prop('disabled', false);
swal("Data Deleted  Successfully", "", "success");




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
        data: {
             affiliate_id: affiliate_id,
             data_name: "postals",
              page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type
        },
        success: function(response) {
            var result = JSON.parse(response);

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
                formData.append('file', blob, 'postals.xlsx');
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
                            downloadLink.download = 'postals.xlsx';  // File name for download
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
     
     saveAs(blob, 'postals.xlsx');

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
        data: {
         affiliate_id: affiliate_id,
             data_name: "postals",
              page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type
        },
        success: function(response) {
            var result = JSON.parse(response);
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
                    formData.append('file', pdfBlob, 'postals.pdf');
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
                                downloadLink.download = 'postals.pdf';  // File name for download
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
                    doc.save('postals.pdf');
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