@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

$student_batches= DB::table('student_batches')->where('affiliate_id',$adminlogin->id)->get();

@endphp

<style>

  
    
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
 <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">{{$formattedDateTime}} </h2>

                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
      
           <!-- Style Switcher -->
          <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <i class='bx bx-sm'></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                  <span class="align-middle"><i class='bx bx-sun me-2'></i>Light</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                  <span class="align-middle"><i class="bx bx-moon me-2"></i>Dark</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                  <span class="align-middle"><i class="bx bx-desktop me-2"></i>System</span>
                </a>
              </li>
            </ul>
          </li>
       
                @if(!empty($plan))
              
              @if($plan->package == 'Premium')
   
@else
    <li>
        <a href="javascript:void(0);" 
           style="background-color: #696cff; color: #fff; font-size:16px;" 
           class="btn common_modal_btn">
            Upgrade Plan ðŸš€
        </a>
    </li>
@endif

                
              @else
            
          @endif
          <!-- / Style Switcher-->
          
          <li>&emsp;</li>
          <li>&emsp;</li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow"  style="color: #ffffff;
    border-radius: 50%;
    background: #696cff;padding:3px;" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar ">
                        
                      <span style="font-size:25px;display: block;text-align:center;">{{$firstLetter ?? 'A'}}</span>
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                  
                    
                    <li>
                      <a class="dropdown-item" href="/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/purchase">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                          <span class="flex-grow-1 align-middle">Billing</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item " href="{{route('logout')}}" >
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

   <input type="hidden" id="subfolder_id"  value="{{$subfolder_detail->id ?? ''}}"   />

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
 
      <section class="main" style="">
      
           <!-- Begin Page Content -->
                <div class="container">
<div class="card shadow mb-4" >
    <div class="card-header py-3">
         <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;"> Add Content in <span style="font-size:30px;text-decoration: underline;"> {{$subfolder_detail->subfolder_name}}</span></b></h3>   
        <div class="card-body">
            <div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<input type="hidden" name="subfolder_id" value="{{$subfolder_detail->id ?? ''}}">
<div class="row">




<div class="form-group col-md-8 mb-2">
  <label class="form-label">Content Type</label>
  <select id="content_type" class="form-control" name="content_type" required>
    <option value="">Select Content Type</option>
    <option value="url">URL</option>
    <option value="document">Document</option>
    <option value="image">Image</option>
  </select>
  <span class="Error"></span>
</div>

<div class="form-group col-md-8 mb-2" id="input_container">
  <!-- Dynamic input will be inserted here -->
</div>





<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>

        </div>
    </div>
</div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                                           

                        <div class="card-header py-3">
              <h3 class="mt-2" ><b style="font-size:18px;">Content List</b></h3>  
                                                  <div class="row">
                <div class="col-lg-12">
         <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
               
            </div> 

              </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                               
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr no.</th>
                                             <th style="white-space: pre !important;" class="text-center" >Assign to Batch</th>
                                            <th class="text-center" style="white-space: pre !important;">Batch List</th>
                                            <th class="text-center">Content</th>

                                            <th class="text-center">Delete</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
                             
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-md">
<div class="modal-content">

 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<input type="hidden" name="folder_id" value="{{$subfolder_detail->id ?? ''}}">
<div class="row">



<div class="form-group col-md-12 mb-2">
  <label class="form-label">Subfolder Name</label>
  <input class="form-control" type="text" name="subsubfolder_name" id="subsubfolder_name" required />
  <span class="Error"></span>
</div>



<div class="form-group contact-btn pl-3 mt-2">
<button type="submit" class="btn btn-primary" id="editbtn_contact" >Submit Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <form method="POST" id="delete_yes">
       <div class="modal-body">
         @csrf <input type="hidden" name="id" id="deleted_id" value="" />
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


     <!--Assign Modal-->
 
       <div class="modal fade" id="BatchModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h5 class="modal-title" id="staticBackdropLabel">Assign To Batch</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
     
      <div class="modal-body ">
  



<div class="form-group mb-2 col-md-12">
  <label class="form-label">Select Batch</label>
  <input type="hidden" id="assigncontent_id"  >
  <input type="text" id="batchSearchInput" class="form-control mb-2" placeholder="Search batches...">
  <div class="d-flex flex-wrap gap-2" style="max-height: 200px; overflow-y: auto; border: 1px solid #ced4da; padding: 10px; border-radius: 5px;">
      <ol id="batchList">
        @foreach($student_batches as $data)
        <li> 
          <div class="form-check" style="min-width: 150px;">
            <input class="form-check-input batch-checkbox" type="checkbox" name="batch_id[]" id="batch_{{$data->id}}" value="{{$data->id}}">
            <label class="form-check-label" for="batch_{{$data->id}}">
              {{$data->batch_name}}
            </label>
          </div>
        </li>
        @endforeach
      </ol>
  </div>
</div>

<script>
  document.getElementById('batchSearchInput').addEventListener('keyup', function(){
    var filter = this.value.toLowerCase();
    var batches = document.querySelectorAll('#batchList li');

    batches.forEach(function(batch){
      var label = batch.querySelector('label').textContent.toLowerCase();
      if(label.indexOf(filter) > -1){
        batch.style.display = '';
      } else {
        batch.style.display = 'none';
      }
    });
  });
</script>



      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="getSelectedCheckboxes()">Assign</button>
      </div>
    </div>
  </div>
</div>

 
 <!--Assign Modal-->
 
 <!--Assigned Folder to Batch Modal -->
 
 
     <div class="modal fade" id="AssignBatchModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h5 class="modal-title" id="AssignBatchModalLabel">Assigned To Batches</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead class="table-light">
              <tr>
                <th>Sr no.</th>
                <th>Batch Name</th>
                <th>Content Type</th>
                <th>Status</th>
                <th>Delete</th>
              </tr>
            </thead>
            <tbody>
              <!-- AJAX dynamically appends rows here -->
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      
    </div>
  </div>
</div>

    
 
 
 <!--Assigned Folder to Batch Modal -->
    </section>
  
 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<script>

  $('#content_type').on('change', function() {
    var selectedType = $(this).val();
    var inputHtml = '';

    if(selectedType === 'url') {
      inputHtml = `
        <label class="form-label">Enter URL</label>
        <input type="url" name="content_value" class="form-control" placeholder="https://example.com" required />
      `;
    } else if(selectedType === 'document') {
      inputHtml = `
        <label class="form-label">Upload Document</label>
        <input type="file" name="content_value" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx" required />
      `;
    } else if(selectedType === 'image') {
      inputHtml = `
        <label class="form-label">Upload Image</label>
        <input type="file" name="content_value" class="form-control" accept="image/*" required />
      `;
    } else {
      inputHtml = '';
    }

    $('#input_container').html(inputHtml);
  });
  
            const { jsPDF } = window.jspdf;

      
        let currentPage = 1;
        let fromDate = '';
        let toDate = '';
        let income_head_search = '';
    $(document).ready(function() {
   
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_expense_api(currentPage, searchKeyword);
        } else {
            view_expense_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
         income_head_search = $('#income_head_search').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         call_type = $('#call_type').val();
         searchKeyword = $('.search_data').val();
    

        view_expense_api(currentPage, searchKeyword, income_head_search, fromDate, toDate);
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#income_head_search').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_expense_api(currentPage);
    });

    view_expense_api(); // Initial load

  
});
  function view_expense_api(page = 1, search = '', income_head_search = '', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var subfolder_id = $("#subfolder_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_econtent_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                subfolder_id: subfolder_id,
                search: search_data,
                page: page,
                income_head_search: income_head_search,
                from_date: fromDate,
                to_date: toDate
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

            $.each(response.data, function(key, data) {
    let contentDisplay = '';

    if (data.content_type === 'url') {
        // Display clickable URL link
        contentDisplay = `<a href="${data.content_value}" target="_blank" rel="noopener noreferrer"><img width="50" height="50" src="https://img.icons8.com/ios-glyphs/50/link--v1.png" alt="link--v1"/></a>`;
    } else if (data.content_type === 'document') {
        // Display document link (you can customize icon or text)
        contentDisplay = `<a href="${data.content_value}" target="_blank" rel="noopener noreferrer"><img width="50" height="50" src="https://img.icons8.com/avantgarde/50/document.png" alt="document"/></a>`;
    } else if (data.content_type === 'image') {
        // Display image preview
        contentDisplay = `<a href="${data.content_value}" target="_blank" rel="noopener noreferrer"><img src="${data.content_value}" alt="Image Content" style="max-height:50px; max-width:100px;" /></a>`;
    } else {
        contentDisplay = 'No content available';
    }

    let row = `
        <tr>
            <td class="text-center">${key + 1}</td>
            
             <td class="text-center" >
                        
                         <a href="javascript:void(0);" data-content_id="${data.id}" class="btn btn-sm btn-success assign_to_batch">
                            Assign
                            </a>

                        </td>
                          <td class="text-center">
                          
                          <a href="javascript:void(0);" class="btn btn-sm btn-secondary assigned_batch" data-id="${data.id}">
                          View
                            </a>
                          
                          </td>
                          
            <td class="text-center">
                ${contentDisplay}
            </td>
            <td class="text-center" >
               
                <a href="javascript:void(0);" data-id="${data.id}" class="delete">
                    <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                </a>
            </td>
        </tr>
    `;
    tbody.append(row);
});


                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_expense_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
              // Delete
                 $('.delete').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    $('#deleted_id').val(id);
                    $('#deleteModal').modal('show');
                    
                    
                    
                    });
                    
                    
                   // Assign E content to batch 
                    
                        $('.assign_to_batch').on('click', function() {
                            
                            $('#assigncontent_id').val($(this).attr("data-content_id"));
                            
                        $("#BatchModal").modal("show");
                        
                        });
                        
                    // View Assigned Batches
                    
                        $('.assigned_batch').on('click', function(e) {
        var id = $(this).attr("data-id");

        $.ajax({
            url: '/get_content_assigned_batches', // Backend route to get assigned batches by student ID
            type: 'POST',
            data: { content_id: id, _token: '{{ csrf_token() }}' }, // Include CSRF token
            success: function(response) {
                $('#AssignBatchModal table tbody').empty();

                var batches = response.data; // Array of batch objects

                if (batches.length > 0) {
                    batches.forEach(function(batch, index) {
                        var serialNo = index + 1;
                        var row = `<tr>
                            <td>${serialNo}</td>
                            <td>${batch.batch_name}</td>
                            <td>${batch.content_type}</td>
                            <td>
                              <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input login_StatusSwitch" value="${batch.id}" ${batch.content_assign_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                            
                            </td>
                            <td><button type="button" class="btn btn-danger btn-sm delete-row" data-batch-id="${batch.id}">Delete</button></td>
                        </tr>`;
                        $('#AssignBatchModal table tbody').append(row);
                    });
                } else {
                    var row = `<tr><td colspan="3">No batches assigned</td></tr>`;
                    $('#AssignBatchModal table tbody').append(row);
                }

                $('#AssignBatchModal').modal('show');
            },
            error: function() {
                alert('Error fetching assigned batches');
            }
        });
    });
    
        // Delete batch assignment via AJAX
    $('#AssignBatchModal').on('click', '.delete-row', function() {
        var $row = $(this).closest('tr');
        var batchId = $(this).data('batch-id');

        if (!batchId) {
            alert('Batch ID not found.');
            return;
        }

        if (!confirm('Are you sure you want to delete this batch?')) {
            return;
        }

        $.ajax({
            url: '/delete-contentassigned-to-batch',   // Backend route to delete batch assignment
            method: 'POST',
            data: {
                id: batchId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $row.remove();
                   swal("Data Deleted Successfully", " ", "success");
                } else {
                    swal("Something Went Wrong !", " ", "error");
                }
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });
    });
    
    // Status Change 
    
    $('#AssignBatchModal').on('change', '.login_StatusSwitch', function() {
    var checkbox = $(this);
    var batchId = checkbox.val();
    var newStatus = checkbox.is(':checked') ? 1 : 0;

    $.ajax({
        url: '/content-batch-student-status',  // Laravel route to handle update
        type: 'POST',
        data: {
            id: batchId,
            status: newStatus,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                swal("Status Updated Successfully", "", "success");
            } else {
                swal("Failed to Update Status", "", "error");
                // revert checkbox state on failure
                checkbox.prop('checked', !newStatus);
            }
        },
        error: function(xhr, status, error) {
            swal("Error Updating Status", "", "error");
            // revert checkbox state on error
            checkbox.prop('checked', !newStatus);
        }
    });
});


            }
        });
    }
  

$('#add_form').submit(function(e){
    $("#btn_contact").prop('disabled', true);
    $(".spinner-border-sm").css("display", "inline-block");

    e.preventDefault(); 
    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('add_econtent')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(data) {
            $("#btn_contact").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
            
            // Check success status
            if (data.success === 'success') {
                $('#add_modal').modal('hide');
                swal("Content Added Successfully", "", "success", {
                    button: "OK",
                }).then((value) => {
                    location.reload();
                });
            } else if (data.success === 'error') {
                // Duplicate folder or other error
                swal(data.message || "Something Went Wrong!", "error");
            } else {
                swal("Unexpected Response!", "error");
            }
        },
        error: function(errResponse) {
            $(".spinner-border-sm").css("display", "none");
            swal("Something Went Wrong!", "error");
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
url: "{{url('delete_econtent')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success");
view_expense_api(1);





$("#remove").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#remove").prop('disabled', false);


}
});

});  




      $('#exportButtonExcel').on('click', function() {
      
      var affiliate_id = $('#affiliate_id').val();
     var newValue= $('#edit_list_id').val();
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            
            affiliate_id: affiliate_id,
             data_name: "expense_list",
              income_head_search: income_head_search,
                from_date: fromDate,
                to_date: toDate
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

                // Save the Excel file
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                saveAs(blob, 'expense.xlsx');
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
            data_name: "expense_list",
             income_head_search: income_head_search,
                from_date: fromDate,
                to_date: toDate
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

                // Save the PDF
                doc.save('expense.pdf');
            }
        }
    });
});





// Assign E Content to Batch


function getSelectedCheckboxes() {
   

  
    var affiliate_id = $('#affiliate_id').val();
    var content_id = $('#assigncontent_id').val();

    // Get selected batch checkboxes
    var batch_ids = [];
    document.querySelectorAll('.batch-checkbox:checked').forEach(function(checkbox) {
        batch_ids.push(checkbox.value);
    });

    if(batch_ids.length === 0){
        swal("Please select at least one batch", "", "error");
        return;
    }

    var formData = new FormData();


    // Append each batch ID individually as batch_id[]
    batch_ids.forEach(function(batch_id) {
        formData.append('batch_id[]', batch_id);
    });

    formData.append('affiliate_id', affiliate_id);
    formData.append('content_id', content_id);

    $.ajax({
        type: "POST",
        url: "{{url('content_assign_to_batch')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(data) {
            $("#BatchModal").modal("hide");
            swal("Content Assigned Successfully", "", "success");
            view_income_api();
        },
        error: function(errResponse) {
            $("#btn_submit").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
        }
    });
}
    </script>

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