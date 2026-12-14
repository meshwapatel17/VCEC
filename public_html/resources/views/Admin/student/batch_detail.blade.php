@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)
@extends('Admin.student.master') 
@section('testcontent')
@php 

$modules = DB::table('app_program_student_class')->where('affiliate_id',$studentlogin->affiliate_id)->get();

$total_class = DB::table('app_program_batch_attendance')
    ->where('batch_id', $batch->id)
    ->distinct()
    ->count('date');
    
        $teachers = DB::table('app_program_admin_teacher')->where('affiliate_id',$studentlogin->affiliate_id)->get();
        $classrooms = DB::table('app_program_class_room')->where('affiliate_id',$studentlogin->affiliate_id)->get();
        


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($studentlogin->name, 0, 1));
@endphp

<style>
    

</style>

 <!-- Layout container -->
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
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;
    font-weight: 300;
    color: #000000;">{{$formattedDateTime}} </h2>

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
                      <a class="dropdown-item btn_logout" href="javascript:void(0);" >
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

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
<input type="hidden" id="affiliate_id" value="{{$studentlogin->affiliate_id}}"   />
<input type="hidden" id="module_id" value="{{$batch->module_id}}"   />
<input type="hidden" id="batch_id" value="{{$batch->id}}"   />
<input type="hidden" id="student_id" value="{{$studentlogin->id}}"   />
<div class="container mt-2"> 
    <div class="card p-2"> 
         
    

                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h2 style="  text-decoration: underline;">{{$batch->batch_name}}</h2>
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
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Your Progress</b>
                                          
                                          
                                      
    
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
                                       <th>Progress</th>
                                   
                <th>Student Name</th>
                <th>Course</th>
               
                                          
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
        var student_id = $("#student_id").val();
        var batch_id = $("#batch_id").val();
        
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/by_student_view_student_batches') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                batch_id: batch_id,
                module_id: module_id,
                student_id: student_id,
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
                

                tbody.empty();
                pagination.empty();

                result.forEach(function(data, index) {
                    
                    let attendance_btn =``;
                    let attendance_value =``;
                    
                    
                    if(data.attendance_status == 'Present'){
                        
                    attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary  " >Already Mark</a>`;

                    }else if(data.attendance_status == 'Absent'){
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary  " >Already Mark</a>`;
                        
                    }else{
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-primary mark_attendance" data-student_id="${data.student_id}" data-module_id="${data.module_id}" data-student_name="${data.name}"  >Mark</a>`;
                    }
                    
                    if(data.attendance_status == 'Present'){
                        
                    attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-success  " >Present</a>`;

                    }else if(data.attendance_status == 'Absent'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-danger  " >Absent</a>`;
                        
                    }else{
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-dark "  >Not Mark</a>`;
                    }
                   

                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                            <td>${attendance_value}</td>
                            <td><a href="javascript:void(0);" class="btn btn-sm btn-success view_progress" data-student_id="${data.student_id}"  data-module_id="${data.module_id}" data-student_name="${data.name}"  >View</a></td>
                 
                            <td style="white-space: pre !important;">${data.name}</td>
                            <td style="white-space: pre !important;">${data.standard}</td>
                                  

                      
     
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
        },error:function(reponse){
            
             swal("Progress Not Found", 'Class not attend !', "error");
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
    window.location.href = "https://inframetech.com/batches";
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
window.location = "{{ url('student/login')}}";
</script> @endif
