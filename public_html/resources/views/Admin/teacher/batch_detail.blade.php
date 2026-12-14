@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$today = \Carbon\Carbon::now()->format('Y-m-d');

$modules = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->id)->get();

$total_class = DB::table('app_program_batch_attendance')
    ->where('batch_id', $batch->id)
    ->distinct()
    ->count('date');
    
$suspend = DB::table('affiliate_batch_class_suspend')->where('batch_id', $batch->id)->where('dates',$today)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

@endphp
 <div class="layout-page">
          <!-- Navbar -->


          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">

<input type="hidden" id="affiliate_id" value="{{$teacherlogin->affiliate_id}}"   />
<input type="hidden" id="staff_id" value="{{$teacherlogin->id}}"   />
<input type="hidden" id="module_id" value="{{$batch->module_id}}"   />
<input type="hidden" id="batch_days" value="{{$batch->days}}"   />
<input type="hidden" id="batch_id" value="{{$batch->id}}"   />
<div class="container mt-2">
    <div class="card p-2">
        
    

                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h2 style="  text-decoration: underline;">{{$batch->batch_name}} </h2>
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
                                          <a href="javascript:void(0);" class="btn btn-sm btn-primary get_student_btn">Add Students</a>
                                          <button href="javascript:void(0);" class="btn btn-sm btn-success mark_all">Mark Present</button>
                                          <span class="d-flex" style="float:right;gap:10px;">
                                              
                                             

                         <a style="float:right;" href="{{ url('staff/batch/report/' . $batch->id) }}"  class="btn btn-sm btn-warning " >Batch Report</a>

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
                                       <th>View</th>
                                       <th scope="col" class="text-center"><input type="checkbox" id="attendanceselectAll"   style="  height: 22px;width: 22px;" /></th>
                                       <th>Mark</th>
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
               <option value="Late">Late</option>
               
    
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


<div class="modal fade" id="allmark_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Mark Attendance</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="from-content">
            
            
       

      
         <div class="row">
            
          
                
                      
                        <div class="col-6">
                  
                    <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date"  readonly class="form-control" id="alldateField" required>
        </div>
                  </div>
              
          
            <div class="col-6">
                 <div class="mb-3">
            <label class="form-label">Status</label>
           
           <select class="form-control"  name="status" id="allstatus">
               
               <option value="Present">Present</option>
               <option value="Absent">Absent</option>
               <option value="Late">Late</option>
               
    
           </select>
        </div>
                
            </div>
                </div>
                
      
    
       
        <button type="button" class="btn btn-success" onclick="attendancegetSelectedCheckboxes()"  >Done</button>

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
<!--Add Modal-->
 <div class="modal fade" id="Addmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Student to Batch</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <button class=" mb-2 btn btn-sm btn-success" onclick="getSelectedCheckboxes()" data-exam_id="" id="assign_button">Assign</button> 
        <table class="table table-bordered " id="myTableStudent"  cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th scope="col">#</th>
            <th scope="col" class="text-center"><input type="checkbox" id="selectAll"   style="  height: 22px;width: 22px;" /></th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Roll No.</th>

            <th scope="col">Course</th>
        </tr>
    </thead>
    <tbody >
        <tr>
            
        </tr>
    </tbody>
</table>   
        
      </div>
      </div>
      
    </div>
  </div>
</div>

<!--Marksheet-->
 <div class="modal fade" id="Marksheetmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">All Student <span style="font-weight:800;"> [ Subject : {{$batch->module}} ]</span></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <form id="marksheetForm" method="POST" action="javascript:void(0);">

        <table class="table table-bordered " id="mymarksheetStudent"  cellspacing="0" role="grid">
    <thead>
        <tr role="row">
            <th scope="col">#</th>
            <th scope="col">Student Name</th>
            <th scope="col">Course</th>
            <th scope="col">Internal [Out of 20]</th>
            <th scope="col">Subject Presentation Ration [Out of 25]</th>
            <th scope="col" style="white-space: nowrap;">Surprise Test</th>
        </tr>
    </thead>
    <tbody >
        <tr>
            
        </tr>
    </tbody>
</table>   
         <button type="submit" class="btn btn-primary">Update Marks</button>
       </form>
      </div>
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
    
        $('.get_student_btn').on('click', function(e) {
    e.preventDefault(); // prevent default action if it's a link/button
    
 

    // Optional: clear previous content
    $('#student_list').html('<p>Loading...</p>');
var affiliate_id=$('#affiliate_id').val();
 var module_id = $("#module_id").val();

 var formData = new FormData();
    
      formData.append('affiliate_id', affiliate_id);
      formData.append('module_id', module_id);
    // Run AJAX to get student data
   $.ajax({
type: "POST",
url: "{{url('get-all-student-for-batches')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(reponse)
{
    
    
    
       let tbodyp = $('#myTableStudent tbody');
           
            let result = reponse.data;
       

            tbodyp.empty();
          

            result.forEach(function(data, index) {
              
                tbodyp.append(`
                    <tr>
                        <td>${index + 1}</td>
                        
                        <td class="text-center" style="white-space: pre !important;"><input type="checkbox" value="${data.id}"  class="common_selector" style="  height: 22px;width: 22px;"  /></td>
                        <td style="white-space: pre !important;">${data.name}</td>
                        <td style="white-space: pre !important;">${data.roll_no}</td>
                        <td style="white-space: pre !important;">${data.standard}</td>

                    </tr>
                `);
            });
            
            
                // Show the modal
                $('#Addmodal').modal('show');
            
                    // Select All functionality
            var selectAllCheckbox = document.getElementById('selectAll');
            var checkboxes = document.querySelectorAll('.common_selector');

            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    var allChecked = Array.from(checkboxes).every(function (checkbox) {
                        return checkbox.checked;
                    });
                    selectAllCheckbox.checked = allChecked;
                });
            });

},
error: function(errResponse) {



}
});
});

// Mark All
        $('.mark_all').on('click', function(e) {
    
    var newtoday = new Date().toISOString().split('T')[0]; // Get current date in YYYY-MM-DD format
        document.getElementById("alldateField").value = newtoday; // Set default value
    
      $('#allmark_modal').modal('show');
    
 
});

// Marksheet
        $('.make_marksheet').on('click', function(e) {
    e.preventDefault(); // prevent default action if it's a link/button
    
 

    // Optional: clear previous content
    $('#student_list').html('<p>Loading...</p>');
var affiliate_id=$('#affiliate_id').val();
 var batch_id = $("#batch_id").val();

 var formData = new FormData();
    
      formData.append('affiliate_id', affiliate_id);
      formData.append('batch_id', batch_id);
    // Run AJAX to get student data
   $.ajax({
type: "POST",
url: "{{url('student_for_marksheet')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
    
    
    
       let tbodyp = $('#mymarksheetStudent tbody');
let result = response.data;

tbodyp.empty();

result.forEach(function(data, index) {
    tbodyp.append(`
        <tr>
            <td>${index + 1}</td>
            <td style="white-space: pre !important;">${data.name}</td>
            <td style="white-space: pre !important;">${data.standard}</td>

            <td >
                <input type="text" name="students[${index}][internal_score]" value="${data.internal_score || ''}" class="form-control" />
            </td>
            <td >
                <input type="text" name="students[${index}][ratings]" value="${data.ratings || ''}" class="form-control" />
            </td>
           <td>
  <select name="students[${index}][attendance]" class="form-control">
    <option value="Present" ${data.attendance === 'Present' ? 'selected' : ''}>Present</option>
    <option value="Absent" ${data.attendance === 'Absent' ? 'selected' : ''}>Absent</option>
  </select>
</td>


          <input type="hidden" name="students[${index}][id]" value="${data.id}" />
        </tr>
    `);
});

            
                // Show the modal
                $('#Marksheetmodal').modal('show');
            
            

},
error: function(errResponse) {



}
});
});


 function getSelectedCheckboxes() {
      
        var checkboxes = document.querySelectorAll('.common_selector');
        var batch_id = $("#batch_id").val();

       


        var student_ids = [];

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {

                student_ids.push(checkbox.value);
            }
        });
        

  if (student_ids.length > 0) {

    var formData = new FormData();
    
     var affiliate_id = $('#affiliate_id').val();
    
      formData.append('affiliate_id', affiliate_id);
      formData.append('batch_id', batch_id);
      formData.append('student_ids', student_ids);
        // AJAX Start
        $.ajax({
type: "POST",
url: "{{url('partner/assignbatchstudent')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    
    $('#Addmodal').modal('hide');
    
    swal("Batch Assigned Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });


},error: function(errResponse) {
$("#btn_submit").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

}else{
    
    
    swal("Please select atleast one student!", "", "error");
    return;
}
        
       
    }
    
 function attendancegetSelectedCheckboxes() {
      
        var checkboxes = document.querySelectorAll('.attendancecommon_selector');
        var affiliate_id = $("#affiliate_id").val();
        var batch_id = $("#batch_id").val();
        var module_id = $("#module_id").val();
        var batch_days = $("#batch_days").val();
        var newtoday = new Date().toISOString().split('T')[0]; 
        var status = $("#allstatus").val();

       
var today = new Date();
var formattedDate = today.toISOString().split('T')[0]; // Format: YYYY-MM-DD

var day = today.getDay(); // 0 = Sunday

if (day == 0) {
     swal("There is no class today", "", "error");
    return;
} 


        var student_ids = [];

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {

                student_ids.push(checkbox.value);
            }
        });
        

  if (student_ids.length > 0) {

    var formData = new FormData();
    

      formData.append('affiliate_id', affiliate_id);
      formData.append('batch_id', batch_id);
      formData.append('module_id', module_id);
      formData.append('batch_days', batch_days);
      formData.append('student_ids', student_ids);
      formData.append('date', newtoday);
      formData.append('status', status);
      
      
        // AJAX Start
        $.ajax({
type: "POST",
url: "{{url('mark_batch_student_attendance')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    
    $('#allmark_modal').modal('hide');
    
    swal("Marked Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });


},error: function(errResponse) {
$("#btn_submit").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

}else{
    
    
    swal("Please select atleast one student!", "", "error");
    return;
}
        
       
    }
            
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
        
        swal("There is no class today", "", "error");
        return;
    }
});

            
            
            // Suspend Form
            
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

// Marksheet form
               $('#marksheetForm').submit(function(e) {
    e.preventDefault(); 

    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ url('update_mark_batch_student') }}", 
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode: true,
        success: function(response) {
             $('#Marksheetmodal').modal('hide');
            
swal("Marks Updated Successfully !", "", "success").then(function() {
    location.reload();
});
        },
        error: function() {
            swal("Something Went Wrong!", "", "error");
        }
    });
});

                  // Mark form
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
        var teacher_id = $("#staff_id").val();
        var module_id = $("#module_id").val();
        var batch_id = $("#batch_id").val();
        
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_student_batches') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                batch_id: batch_id,
                teacher_id: teacher_id,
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

                var batch_days = $('#batch_days').val();
                var batch_id = $('#batch_id').val();
                var result = response.data;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

                result.forEach(function(data, index) {
                    
                    let attendance_btn =``;
                    let attendance_value =``;
                    
                    
                    
                   if (data.attendance_status === 'Present' || data.attendance_status === 'Late') {
    attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary" style="white-space: nowrap;">Already Mark</a>`;
}
else if(data.attendance_status == 'Absent'){
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-secondary  " >Already Mark</a>`;
                        
                    }else{
                        
                        attendance_btn = `<a href="javascript:void(0);" class="btn btn-sm btn-primary mark_attendance"   data-batch_days="${batch_days}"  data-student_id="${data.student_id}" data-module_id="${data.module_id}" data-student_name="${data.name}"  >Mark</a>`;
                    }
                    
                    if(data.attendance_status == 'Present'){
                        
                    attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-success  " >Present</a>`;

                    }
                    else if(data.attendance_status == 'Absent'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-danger  " >Absent</a>`;
                        
                    }
                    else if(data.attendance_status == 'Late'){
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-warning  " >Late</a>`;
                        
                    }
                    else{
                        
                        attendance_value = `<a href="javascript:void(0);" class="btn btn-sm btn-dark " >Not Mark</a>`;
                    }
                   

                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                             <td class="text-center">
                            <a href="{{ url('digitalclass/${data.student_id}/staff/student-details') }}">
                                <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                            </a>
                        </td>
                          <td class="text-center" style="white-space: pre !important;"><input type="checkbox"   value="${data.student_id}"  class="attendancecommon_selector" style="  height: 22px;width: 22px;"  /></td>

                            <td class="text-center" >${attendance_value}</td>
                                 <td class="text-center">
                            <a class="btn btn-sm btn-dark" href="{{ url('staffview/student-attendance/${data.student_id}') }}">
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

                              // Select All functionality
            var selectAllCheckbox = document.getElementById('attendanceselectAll');
            var checkboxes = document.querySelectorAll('.attendancecommon_selector');

            selectAllCheckbox.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    var allChecked = Array.from(checkboxes).every(function (checkbox) {
                        return checkbox.checked;
                    });
                    selectAllCheckbox.checked = allChecked;
                });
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
 
 
    
        let newtoday = new Date().toISOString().split('T')[0]; // Get current date in YYYY-MM-DD format
        document.getElementById("dateField").value = newtoday; // Set default value
        document.getElementById("alldateField").value = newtoday; // Set default value
    $('#student_id').val(student_id);
    $('#newmodule_id').val(module_id);
    $('#student_name').val(student_name);
    
var today = new Date();
var formattedDate = today.toISOString().split('T')[0]; // Format: YYYY-MM-DD
$('input[name="dates"]').val(formattedDate);

var day = today.getDay(); // 0 = Sunday

if (day !== 0) {
    $('#mark_modal').modal('show');
} else {
    swal("There is no class today", "", "error");
    return;
}

 
   
  
   
    });
    
               $('.view_progress').on('click', function(e) {
    
    var student_id = $(this).attr("data-student_id");
    var student_name = $(this).attr("data-student_name");
 
                loadProgress(student_id,module_id,student_name)
 
   
    });
                // Delete Visitor
              $('.delete').on('click', function(e) {
                
                
var id = $(this).attr("data-id");
$('#deleted_id').val(id);
$('#deleteModal').modal('show');


});

                
                
                
            }
        });
    }
        
        
        
        //Edit form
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


        
</script>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script> @endif
