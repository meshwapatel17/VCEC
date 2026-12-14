@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
$modules = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$today = \Carbon\Carbon::now()->format('Y-m-d');
$total_class = DB::table('app_program_batch_attendance')
    ->where('batch_id', $batch->id)
    ->distinct()
    ->count('date');
    
        $teachers = DB::table('app_program_admin_teacher')->get();
        $classrooms = DB::table('app_program_class_room')->get();
        
$suspend = DB::table('affiliate_batch_class_suspend')->where('batch_id', $batch->id)->where('dates',$today)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

<style>
    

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


              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
<input type="hidden" id="affiliate_id" value="{{$adminlogin->id}}"   />
<input type="hidden" id="module_id" value="{{$batch->module_id}}"   />
        <input type="hidden" id="batch_id"  value="{{$batch->id}}"  />
<div class="container mt-2"> 
    <div class="card p-2"> 
         
    

                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h2 style="  text-decoration: underline;">{{$batch->batch_name}} <span style="float:right;">
                                     
                                      <a href="javascript:void(0);" title="EDIT" data-id="{{$batch->id}}" data-batch_name="{{$batch->batch_name}}" data-module_id="{{$batch->module_id}}" data-start_time="{{$batch->start_time}}" data-teacher_id="{{$batch->teacher_id}}" data-classroom_id="{{$batch->classroom_id}}"  data-end_time="{{$batch->end_time}}" data-from_date="{{$batch->from_date}}" data-to_date="{{$batch->to_date}}" class="edit">
                                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                            </a>
                            <a href="javascript:void(0);" title="DELETE"class="delete">
                                <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                            </a>
                                     
                                     </span></h2>
                                     <h4><span>Class Scheduled : {{$total_class ?? '0'}}</span></h4>
                                     <div class="row">
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Software (Module) </label>
<input type="text" class="form-control"  value="{{$batch->module}}" readonly />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Teacher  </label>
<input type="text" class="form-control"  value="{{$batch->teacher}}" readonly />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Start Date</label>
<input type="date" class="form-control"  value="{{$batch->from_date}}"   />

                                         </div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">To Date</label>
<input type="date" class="form-control" value="{{$batch->to_date}}"  />

                                         </div>
                                       
                                     
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label">Start Time</label>
<input type="time" class="form-control" value="{{$batch->start_time}}"  />

</div>
                                         <div class="col-lg-4 mb-2">
<label class="form-label">End Time</label>
<input type="time" class="form-control" value="{{$batch->end_time}}"    />

</div>
                                         
                                         
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Student List  (<span id="total_inq">0</span>)</b>
                                          
                                           <span class="d-flex" style="float:right;gap:10px;">
                                              
                                             

                         <a style="float:right;" href="{{ url('batch/report/' . $batch->id) }}"  class="btn btn-sm btn-warning " >Batch Report</a>

                                          </span>
                                       
                                        

    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-12">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                    </div>
            
                                   
                                </div>
                            <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                    <th>Sr No.</th>
                                    <th>Today Attendance</th>
                                    <th>All Attendance</th>
                                    <th>Progress</th>
                                    <th>Student Name</th>
                                    <th>Course</th>
                                    <th>Roll No.</th>
               
                                          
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
</div>



<!-- Modal -->
<div class="modal fade" id="mark_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Mark Attendance</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="from-content">
            
             <form method="POST" id="mark_form"   action="javascript:void(0);">
        @csrf
        
        <input type="hidden" name="batch_id"  value="{{$batch->id}}"  />
        <input type="hidden" name="student_id"  id="student_id"  />
        <input type="hidden" name="module_id"  id="newmodule_id"  />
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text"  class="form-control" id="student_name" readonly required>
        </div>
      
         <div class="row">
            
          
                
                      
                        <div class="col-6">
                  
                    <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" readonly class="form-control" id="dateField" required>
        </div>
                  </div>
              
          
            <div class="col-6">
                 <div class="mb-3">
            <label class="form-label">Status</label>
           
           <select class="form-control"  name="status">
               
               <option value="Present">Present</option>
               <option value="Absent">Absent</option>
    
           </select>
        </div>
                
            </div>
                </div>
                
      
    
       
        <button type="submit" class="btn btn-success" id="btn_contact">Done</button>
    </form>
        </div>
      </div>
     
    </div>
  </div>
</div>


<div class="modal fade" id="progress_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Progress</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body " >
        <div class="from-content">
            <div class="table-responsive">
           <table class="table table-bordered">
    <thead>
        <tr>
            <th>Student</th>
            <th>Module</th>
            <th>Progress</th>
            <th>Total Classes</th>
            <th>Attend Classes</th>
        </tr>
    </thead>
    <tbody id="progress_table">
       
    </tbody>
</table>

           </div>




        </div>
      </div>
     
    </div>
  </div>
</div>

<!--Add Modal-->

<!--Add Modal-->

<!-- Modal -->
<div class="modal fade" id="edit_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Batch</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="from-content">
            
             <form method="POST" id="edit_form"   action="javascript:void(0);">
        @csrf
        <input type="hidden" name="id"  value="{{$batch->id}}"   />
        <div class="mb-3">
            <label>Batch Name</label>
            <input type="text" name="batch_name" id="batch_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Subject</label>
          <select class="form-control"  aria-label="Default select example" name="module_id" id="module_id">
    @foreach($modules as $data)
  <option value="{{$data->id}}">{{$data->class_name}}</option>
 @endforeach
</select>
        </div>
         <div class="row">
            
            <div class="col-6">
                
                  <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" id="teacher_id">
                @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>
                </div>
                
                  <div class="col-6">
                      
                      <div class="mb-3">
            <label>Classroom</label>
            <select name="classroom_id" class="form-control" id="classroom_id">
                @foreach($classrooms as $classroom)
                <option value="{{ $classroom->id }}">{{ $classroom->room_no }}</option>
                @endforeach
            </select>
        </div>   
                      
                      </div>
                      
                       <div class="col-6">
                  
                    <div class="mb-3">
            <label>From Date</label>
            <input type="date" name="from_date" class="form-control" id="from_date" required>
        </div>
                  </div>
              <div class="col-6">
                  
                    <div class="mb-3">
            <label>To Date</label>
            <input type="date" name="to_date" class="form-control"  id="to_date" required>
        </div>
                  </div>
            
            <div class="col-6">
                
                <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" id="start_time" required>
        </div> 
            </div>
            <div class="col-6">
                 <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" id="end_time" required>
        </div>
                
            </div>
                </div>
           
      
        
       
        <button type="submit" class="btn btn-success" id="btn_contact">Update</button>
    </form>
        </div>
      </div>
     
    </div>
  </div>
</div>
<!--Add Modal-->

  <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
                   <input type="hidden" name="id"  value="{{$batch->id}}" />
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
 
 <!--Suspend Modal-->
 
 <div class="modal fade" id="SuspendModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Suspend Class</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body " >
          <form id="suspend_form" method="POST" action="javascript:void(0);">
              
                      <input type="hidden" name="batch_id"   value="{{$batch->id}}"  />
                      <input type="hidden" name="dates"   value=""   />

        
        <div class="from-content mb-3">
       <p class="text-center">Are you sure to suspend Today Class ?</p>



        </div>
        
        
        <button type="submit" class="btn btn-danger">Submit</button>
              
          </form>
      </div>
     
    </div>
  </div>
</div>


</div>
</div>
      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>


$('.suspend_class').on('click', function(e) {
    e.preventDefault();

    var batch_id = $(this).data('batch_id');
    var days = $(this).data('days'); // MWF or TTS

    var today = new Date();
    var formattedDate = today.toISOString().split('T')[0]; // Format: YYYY-MM-DD
    $('input[name="dates"]').val(formattedDate);
    var day = today.getDay(); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday

    var validDays = {
        'MWF': [1, 3, 5],
        'TTS': [2, 4, 6]
    };

    if (validDays[days] && validDays[days].includes(day)) {
        
        $('#SuspendModal').modal('show');
    } else {
        alert('There is no class today.');
        return;
    }
});

$('#suspend_form').submit(function(e) {
    e.preventDefault(); 

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ url('suspend_classes') }}", 
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode: true,
        success: function(response) {
             $('#SuspendModal').modal('hide');
            
swal("Today Class Suspended!", "", "success").then(function() {
    location.reload();
});
        },
        error: function() {
            swal("Something Went Wrong!", "", "error");
        }
    });
});
    
         $('.add_btn').on('click', function(e) {
            
                    $('#Addmodal').modal('show');
               
            });
            
            
            // Add Form
            
               $('#mark_form').submit(function(e) {
    e.preventDefault(); 
    $("#btn_contact").prop('disabled', true);

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ url('mark_batch_student_attendance') }}", 
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode: true,
        success: function(response) {
            if (response.success === '1') {
                view_visitors_api();
                swal("Success", response.message, "success");
                $('#mark_modal').modal('hide');
                $('#mark_form')[0].reset();
                 $("#btn_contact").prop('disabled', false);
                
            } else {
                swal("Error", response.message, "error");
            }
            $("#btn_contact").prop('disabled', false);
        },
        error: function() {
            swal("Something Went Wrong!", "Enquiry not submitted", "error");
            $("#btn_contact").prop('disabled', false);
        }
    });
});



$(document).ready(function() {
    
   
    var currentPage = 1;
    var currentFilter = '';

    $('.search_data').keyup(function() {
         searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_visitors_api(currentPage, searchKeyword);
        } else {
            view_visitors_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         filtersubject = $('#filtersubject').val();
         filterteacher = $('#filterteacher').val();
         filterclassroom = $('#filterclassroom').val();
         filterStartTime = $('#filterStartTime').val();
         filterEndTime = $('#filterEndTime').val();
         searchKeyword = $('.search_data').val();
    

        view_visitors_api(currentPage, searchKeyword, fromDate, toDate,filtersubject,filterteacher,filterclassroom,filterStartTime,filterEndTime);
    });
    
      $('#resetButton').on('click', function() {
    
      
        fromDate ='';
        toDate ='';
        filtersubject ='';
        filterteacher ='';
        filterclassroom ='';
        filterStartTime ='';
        filterEndTime ='';
        searchKeyword='';
        
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#filtersubject').val('Select');
        $('#filterteacher').val('Select');
        $('#filterclassroom').val('Select');
        $('#filterStartTime').val('');
        $('#filterEndTime').val('');

view_visitors_api(1);
});

    view_visitors_api(); // Initial load

  
});
  function view_visitors_api(page = 1, search = '', fromDate = '', toDate = '', filtersubject = '',filterteacher='',filterclassroom='',filterStartTime='',filterEndTime='') {
        var affiliate_id = $("#affiliate_id").val();
        var module_id = $("#module_id").val();
        var batch_id = $("#batch_id").val();
        
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_student_batches') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                batch_id: batch_id,
                module_id: module_id,
                search: search_data,
                page: page,
                from_date: fromDate,
                to_date: toDate,
                start_time: filterStartTime,
                end_time: filterEndTime,
                classroom_id: filterclassroom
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
                    
                    let attendance_btn =``;
                    let attendance_value =``;
                    
                    
                                     if (data.attendance_status === 'Present' || data.attendance_status === 'Late') {
    attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary">Already Mark</a>`;
}
                    else if(data.attendance_status == 'Absent'){
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary  " >Already Mark</a>`;
                        
                    }else{
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-primary mark_attendance" data-student_id="${data.student_id}" data-module_id="${data.module_id}" data-student_name="${data.name}"  >Mark</a>`;
                    }
                    
                    if(data.attendance_status == 'Present'){
                        
                    attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-success  " >Present</a>`;

                    }else if(data.attendance_status == 'Absent'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-danger  " >Absent</a>`;
                        
                    }
                     else if(data.attendance_status == 'Late'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-warning  " >Late</a>`;
                        
                    }
                    else{
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-dark "  >Not Mark</a>`;
                    }
                   

                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                            <td>${attendance_value}</td>
                            
                               <td class="text-center">
                            <a class="btn btn-sm btn-dark" href="{{ url('adminview/student-attendance/${data.student_id}') }}">
                               Attendance
                            </a> 
                        </td>
                            <td><a href="javascript:void(0);" class="btn btn-sm btn-success view_progress" data-student_id="${data.student_id}"  data-module_id="${data.module_id}" data-student_name="${data.name}"  >View</a></td>
                 
                            <td style="white-space: pre !important;">${data.name}</td>
                            <td style="white-space: pre !important;">${data.standard}</td>
                            <td style="white-space: pre !important;">${data.roll_no}</td>
                                  

                      
     
                        </tr>
                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_visitors_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Edit Visitor
               $('.mark_attendance').on('click', function(e) {
    
    var student_id = $(this).attr("data-student_id");
    var module_id = $(this).attr("data-module_id");
    var student_name = $(this).attr("data-student_name");
 
 
    
        let today = new Date().toISOString().split('T')[0]; // Get current date in YYYY-MM-DD format
        document.getElementById("dateField").value = today; // Set default value
    $('#student_id').val(student_id);
    $('#newmodule_id').val(module_id);
    $('#student_name').val(student_name);
 
   
    $('#mark_modal').modal('show');
   
    });
    
               $('.view_progress').on('click', function(e) {
    
    var student_id = $(this).attr("data-student_id");
    var student_name = $(this).attr("data-student_name");
 
                loadProgress(student_id,module_id,student_name)
 
   
    });
                // Delete Visitor
              $('.delete').on('click', function(e) {
                

$('#deleteModal').modal('show');


});

                
                
                
            }
        });
    }
        
        
        
    
function loadProgress(student_id, module_id, student_name) {
    $.ajax({
        url: "{{ url('get_student_progress') }}/" + student_id + "/" + module_id,
        type: "POST",
        dataType: "json",
        success: function(response) {
            if (!response || !response.module_name) {
                alert("No progress data available.");
                return;
            }

            let rows = `
                <tr>
                    <td>${student_name}</td>
                    <td>${response.module_name}</td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar bg-success text-dark" role="progressbar"
                                style="width: ${parseFloat(response.progress_percentage)}%; min-width: 5px;"
                                aria-valuenow="${parseFloat(response.progress_percentage)}"
                                aria-valuemin="0" aria-valuemax="100">
                                ${response.progress_percentage}
                            </div>
                        </div>
                    </td>
                    <td>${response.total_sessions}</td>
                    <td>${response.attended_sessions}</td>
                </tr>`;

            $("#progress_table").html(rows);

           

            $("#progress_modal").modal("show");
        }
    });
}



// Edit Data 

    $('.edit').on('click', function() {
        
        
        var id = $(this).data('id');
        var batch_name = $(this).data('batch_name');
        var classroom_id = $(this).data('classroom_id');
        var teacher_id = $(this).data('teacher_id');
        var module_id = $(this).data('module_id');
        var from_date = $(this).data('from_date');
        var to_date = $(this).data('to_date');
        var start_time = $(this).data('start_time');
        var end_time = $(this).data('end_time');
        
        
        $('#id').val(id);
        $('#batch_name').val(batch_name);
        $('#teacher_id').val(teacher_id);
        $('#classroom_id').val(classroom_id);
        $('#module_id').val(module_id);
        $('#from_date').val(from_date);
        $('#to_date').val(to_date);
        $('#start_time').val(start_time);
        $('#end_time').val(end_time);
        
        
    
    
    $('#edit_modal').modal('show');

    });
    
         $('#edit_form').submit(function(e) {
    e.preventDefault(); 
    $("#btn_contact").prop('disabled', true);

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ url('batches/update') }}", 
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode: true,
        success: function(response) {
            if (response.success === '1') {
                view_visitors_api();
                swal("Success", response.message, "success");
                $('#edit_modal').modal('hide');
                $('#edit_form')[0].reset();
                 $("#btn_contact").prop('disabled', false);
                
            } else {
                swal("Error", response.message, "error");
            }
            $("#btn_contact").prop('disabled', false);
        },
        error: function() {
            swal("Something Went Wrong!", "Enquiry not submitted", "error");
            $("#btn_contact").prop('disabled', false);
        }
    });
});
    
    
    // Delete Yes 

$('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_batch')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted Successfully", "", "success").then(() => {
    window.location.href = "https://partner.digitalclassworld.com/admin/batches";
});






},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#remove").prop('disabled', false);


}
});

}); 

      
</script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif
