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
   
   
         .custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 30px;
  }
  
  .custom-switch input { 
    opacity: 0;
    width: 0;
    height: 0;
  }
  
  .custom-switch-indicator {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: red;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  .custom-switch-indicator:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 5px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
  }
  
  
  
  input:checked + .custom-switch-indicator:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
  }
  
  /* Rounded sliders */
  .custom-switch-indicator {
    border-radius: 34px;
  }
  
  .custom-switch-indicator:before {
    border-radius: 50%;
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
<label class="form-label"> Available</label>
                                             <select class="form-select" aria-label="Default select example" id="call_type">
                                                 
  <option selected disabled>Status</option>
  <option value="1">In Stock</option>
  <option value="0">Out of Stck</option>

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
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Book Lists  (<span id="total_inq">0</span>)</b>
                                            @if(!empty($plan))
                                                                                       @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_calls" >Add New+</a> 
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
                                        
                                        <th class="text-center">Action</th>
                                       
                                         <th class="text-center" style="white-space: pre !important;">Book Title</th>
                                        <th style="white-space: pre !important;">Description </th>
                                        <th style="white-space: pre !important;">Book No.</th>
                                        <th style="white-space: pre !important;">ISBN No.</th>
                                        <th style="white-space: pre !important;">Publisher</th>
                                        <th style="white-space: pre !important;">Author</th>
                                        <th style="white-space: pre !important;">Subject</th>
                                        <th style="white-space: pre !important;">Rack No.</th>
                                        <th style="white-space: pre !important;">Qty</th>
                                        <th style="white-space: pre !important;">Available QTY</th>
                                        <th style="white-space: pre !important;">Available</th>
                                        <th style="white-space: pre !important;">Book Price</th>
                                        <th style="white-space: pre !important;">Post Date</th>
                                    
                                          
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
<div class="modal fade" id="calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Book   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="calls_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Book Title</label>
<input class="form-control" type="text" name="title"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Description</label>
<input class="form-control" type="text" name="description"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Book No.</label>
<input class="form-control" type="text" name="book_no"    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">ISBN No.</label>
<input class="form-control" type="text" name="isbn_no"     placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group mb-2 col-md-6">
<label class="form-label">Publisher</label>
<input class="form-control" type="text"  name="publisher"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Author</label>
<input class="form-control"  type="text" name="author"    placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Subject</label>
<input class="form-control" type="text" name="subject"    required />
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Rack No.</label>
<input class="form-control" type="text" name="rack_no"     />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Qty</label>
<input class="form-control" type="text" name="qty"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   title="Exact 10 Digits"   required />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Price</label>
<input class="form-control" type="text" name="price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   title="Exact 10 Digits"    required />
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Post Date</label>
<input class="form-control" type="date" name="post_date"     required />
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

<div class="modal fade" id="edit_calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Book Details  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_calls_form">

@csrf
<input type="hidden" name="id" id="id" value="">

<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-6">
<label class="form-label">Book Title</label>
<input class="form-control" type="text" name="title" id="title"   required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Description</label>
<input class="form-control" type="text" name="description" id="description"     required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Book No.</label>
<input class="form-control" type="text" name="book_no"  id="book_no"    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">ISBN No.</label>
<input class="form-control" type="text" name="isbn_no"   id="isbn_no"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group mb-2 col-md-6">
<label class="form-label">Publisher</label>
<input class="form-control" type="text"  name="publisher" id="publisher"    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Author</label>
<input class="form-control"  type="text" name="author"  id="author"   required placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Subject</label>
<input class="form-control" type="text" name="subject"  id="subject"    required />
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Rack No.</label>
<input class="form-control" type="text" name="rack_no" id="rack_no"    required />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Qty</label>
<input class="form-control" type="text" name="qty"  id="qty"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   title="Exact 10 Digits"   required />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Price</label>
<input class="form-control" type="text" name="price" id="price"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"   title="Exact 10 Digits"    required />
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Post Date</label>
<input class="form-control" type="date" name="post_date"  id="post_date"     required />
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

<!--Edit Modal-->
 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>       <form method="POST" id="delete_yes">
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
 
 <!--Visitor Modal-->
 <div class="modal fade" id="VisitorModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Move To Visitors   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>       <form  action="javascript:void(0);"  method="POST" id="visitor_form">
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="id" id="visitor_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to move to visitors,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="move_visitor" >Done</button>
      </div>
          </form>
     
    </div>
    </div>
  </div>

 <!--Visitor Modal-->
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
           var source = '';
        var fromDate = '';
        var toDate = '';
        var call_type = '';
        var searchKeyword = '';
    var currentFilter = '';
    
$(document).ready(function() {

  

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_generalcalls_api(currentPage, searchKeyword);
        } else {
            view_generalcalls_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        source = $('#enquirySource').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         call_type = $('#call_type').val();
         searchKeyword = $('.search_data').val();
    

        view_generalcalls_api(currentPage, searchKeyword, source, fromDate, toDate, call_type);
    });
    
          $('#resetButton').on('click', function() {
    
          source='';
        fromDate ='';
        toDate ='';
        call_type ='';
        searchKeyword='';
         $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#call_type').val('Status');

view_generalcalls_api(1);
});

    view_generalcalls_api(); // Initial load

  
});
  function view_generalcalls_api(page = 1, search = '', source = '', fromDate = '', toDate = '', call_type = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_books_api') }}",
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
                    let status = data.status;
                    let button_status;
                    let move_button;
                    
                    if(data.move_to_visitor == 1){
                       move_button = '<a href="javascript:void(0);" style="white-space: nowrap;"   class="btn btn-sm btn-secondary" diabled>Already Moved</a>';  
                    }else{
                         
                     move_button = '<a href="javascript:void(0);" style="white-space: nowrap;" data-id="'+data.id+'"  class="btn btn-sm btn-info move_visitor_btn">Move To Visitor</a>';

                    }

                    switch (status) {
                        case "Done":
                            button_status = '<button class="btn btn-sm btn-success" style="width: -webkit-fill-available;">Done</button>';
                            break;
                        case "Active":
                            button_status = '<button class="btn btn-sm btn-warning" style="width: -webkit-fill-available;">Active</button>';
                            break;
                        case "Inactive":
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Inactive</button>';
                            break;
                        default:
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';
                            break;
                    }

                    let source_data = data.source || 'Not Available';
                    let followup_date = data.follow_date || 'Not Available';

                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                            <td class="d-flex" style="gap:5px;">
                            <a href="javascript:void(0);" data-id="${data.id}" data-title="${data.title}" data-book_no="${data.book_no}" data-post_date="${data.post_date}"
                            data-book_no="${data.book_no}" data-description="${data.description}" data-isbn_no="${data.isbn_no}" data-duration="${data.duration}" data-publisher="${data.publisher}" data-author="${data.author}" data-subject="${data.subject}" data-rack_no="${data.rack_no}" data-qty="${data.qty}" data-price="${data.price}"  class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
                            </td>
                           
                            
                            <td style="white-space: pre !important;">${data.title}</td>
                            
                            <td style="white-space: pre !important;">${data.description ?? ''}</td>
                            <td style="white-space: pre !important;">${data.book_no}</td>
                            <td style="white-space: pre !important;">${data.isbn_no ?? ''}</td>
                            <td style="white-space: pre !important;">${data.publisher ?? ''}</td>
                            <td style="white-space: pre !important;">${data.author ?? ''}</td>
                            <td style="white-space: pre !important;">${data.subject}</td>
                            <td style="white-space: pre !important;">${data.rack_no ?? ''}</td>
                            <td style="white-space: pre !important;">${data.qty}</td>
                            <td style="white-space: pre !important;">${data.available_qty}</td>
                             <td class="text-center">
                            <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="${data.id}" ${data.avl_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                           </td>
                            <td style="white-space: pre !important;">${data.price}</td>
                            <td style="white-space: pre !important;">${data.post_date}</td>

    
                        </tr>
                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Edit Visitor
                $('.edit').on('click', function(e) {
            
           var id = $(this).attr("data-id");
           var title = $(this).attr("data-title");
           var book_no = $(this).attr("data-book_no");
           var post_date = $(this).attr("data-post_date");
           var isbn_no = $(this).attr("data-isbn_no");
           var publisher = $(this).attr("data-publisher");
           var author = $(this).attr("data-author");
           var subject = $(this).attr("data-subject");
           var rack_no = $(this).attr("data-rack_no");
           var qty = $(this).attr("data-qty");
           var price = $(this).attr("data-price");
           var description = $(this).attr("data-description");
          
            $('#id').val(id);
            $('#title').val(title);
            $('#book_no').val(book_no);
            $('#post_date').val(post_date);
            $('#isbn_no').val(isbn_no);
            $('#publisher').val(publisher);
            $('#author').val(author);
            $('#subject').val(subject);
            $('#description').val(description);
            $('#rack_no').val(rack_no);
            $('#qty').val(qty);
            $('#price').val(price);
            
            
            $('#edit_calls_modal').modal('show');
            

});
                // Delete Visitor
              $('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);


   if(plan == 'Premium'){
           $('#deleteModal').modal('show');
            
            }else{
                $('#getpremiummodal').modal('show');
            }

});
//Status
 $('.StatusSwitch').change(function() {
            var isChecked = $(this).is(':checked');
            var switchLabel = this.value;
            var checkedVal = isChecked ? 1 : 0;

            var formData = new FormData();
            formData.append('id', switchLabel);
            formData.append('status', checkedVal);

            $.ajax({
                type: "POST",
                url: "{{url('booklist_status')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Status Updated Successfully", " ", "success");
                    view_generalcalls_api();
                }
            });
        });

                $('.move_visitor_btn').on('click', function(e) {
                var id = $(this).attr("data-id");
            
                $('#visitor_id').val(id);
                
                
                
                $('#VisitorModal').modal('show');
                
                
                });
                
                
                
            }
        });
    }
        
        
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
url: "{{url('add_book_list')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#calls_modal').modal('hide');

swal("Book Added  Successfully", "", "success");
 $('#calls_form')[0].reset();
view_generalcalls_api();

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 
    
    
    


        $('#edit_calls_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_book_list')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
 $('#edit_calls_modal').modal('hide');

swal("Book Updated  Successfully", "", "success");
view_generalcalls_api();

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
url: "{{url('delete_book_list')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success");
$("#remove").prop('disabled', false);
view_generalcalls_api();




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

    $('#visitor_form').submit(function(e){

$("#move_visitor").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('call_to_visitor')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#VisitorModal').modal('hide');

swal("Move To Visitor   Successfully", "", "success");
$("#move_visitor").prop('disabled', false);
view_generalcalls_api();





},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#move_visitor").prop('disabled', false);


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
             data_name: "book_list",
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
                formData.append('file', blob, 'book_list.xlsx');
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
                            downloadLink.download = 'book_list.xlsx';  // File name for download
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
     
     saveAs(blob, 'book_list.xlsx');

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
            data_name: "book_list",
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
                    formData.append('file', pdfBlob, 'book_list.pdf');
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
                                downloadLink.download = 'book_list.pdf';  // File name for download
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
                    doc.save('book_list.pdf');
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
window.location = "{{ url('staff/login')}}";
</script>
@endif