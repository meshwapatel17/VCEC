@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster')
@section('testcontent')
@php
$student_class = collect();
$student_section = collect();
$student_category = collect();
$staff = collect();
$student_batches = collect();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
        $student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('student_batches')) {
        $student_section = DB::table('student_batches')->where('affiliate_id', $adminlogin->id)->get();
        $student_batches = $student_section;
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
        $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_admin_teacher')) {
        $staff = DB::table('app_program_admin_teacher')->where('affiliate_id', $adminlogin->id)->get();
    }
} catch (\Exception $e) {}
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
    
      /* Custom Search Dropdown Styling */
.search-dropdown-wrapper {
    position: relative;
}

.search-input {
    width: 100%;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 14px;
}

.search-input:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
}

.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    max-height: 250px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    margin-top: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}




</style>
          <!-- Content wrapper -->
          
           <div class="layout-page">
          <!-- Navbar -->
<input type="hidden" id="affiliate_id" value="{{$adminlogin->id}}"/>

 
           <div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
     
      <div class="row ">
    
          <div class="card shadow mb-0 mt-2">
              <div class="card-header py-3">
                 
          <div class="row" >
             
        
              <div class="col-md-6">
                  <label style="font-weight: 600;color: black;">Class</label>
                  <select class="form-select" aria-label="Default select example" id="standard" >
                  <option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
 </select>
                
              </div>
              
<div class="col-md-6" style="position:relative;">
  <label class="form-label">Select Batch</label>
  <input type="text" id="batch_search" class="form-control"
         autocomplete="off" placeholder="Search batches..." style="width: -webkit-fill-available;;">
 <ul class="dropdown-menu w-100" id="batch_list"
    style="display:none; position:absolute; left:0; top:65px; max-height:250px; overflow-y:auto;">
    @foreach($student_batches as $data)
      <li>
        <a class="dropdown-item" href="#" data-value="{{ $data->id }}">{{ $data->batch_name }}</a>
      </li>
    @endforeach
</ul>

  <input type="hidden" name="batch_id" id="selected_batch_id">
</div>





              
              <div class="col-md-3">
                  <label style="font-weight: 600;color: black;">Staff</label>
                    <select class="form-select" aria-label="Default select example" id="searchstaff">
<option selected disabled>Select</option>
   @foreach($staff as $data)
  <option value="{{$data->id}}">{{$data->name}}</option>
 @endforeach
</select>
              </div>
              <div class="col-md-3">
                  <label style="font-weight: 600;color: black;">Date</label>
                  <input type="date" class="form-control" id="date" />
              </div>
              <div class="col-md-3">
                  <div class="d-flex" style=" margin-top: 21px;">
                                    <button type="button" class="btn btn-primary me-3" id="GetData" style="background:#000000;color:#ffffff;" >Search </button>
                                     <button class="btn btn-danger " id="resetButton" >Reset</button>
                </div>
                  </div>
                 
 
             
          </div>
</div>
</div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3">
            <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Students</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">(<span id="total_result"></span>)</span>&ensp;
                  <input type="date" style="float:right;max-width:300px;"  class="form-control me-2" id="prevattendance_date"  />  
                  <button id="saveAttendanceBtn" class="btn btn-primary">Save Attendance</button>
            </h3>
      
         
          </div>
          <div class="card-body">
                        
                      <input type="text" class="form-control search_contact mb-2 " placeholder="Search Contact" pattern="\d*"  />
            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
            
<tr>
    <th>Sr No</th>
    <th>Admission No.</th>
    <th>Student Name</th>
    <th>Present</th>
    <th>Absent</th>
    <th>Leave</th>
    <th>Remark</th>
</tr>


                </thead>
                <tbody>
                
                </tbody>
              </table>
          
            </div>

          </div>
        </div>
      </div>
      <!-- Examples -->
    </div>
    <!-- / Content -->
    <!-- Footer -->
 
    <!-- / Footer -->
    <div class="content-backdrop fade"></div>
  </div>
          <!-- Content wrapper -->
        </div>
       
        <!-- Modal -->
<!-- Add Remark Modal -->
<div class="modal fade" id="AddRemarkModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="javascript:void(0);" method="POST" id="add_remark_form">
        <input type="hidden" id="add_remark_student_id" name="student_id">
        <div class="modal-header"><h5>Add Remark</h5></div>
        <div class="modal-body">
          <textarea class="form-control" name="remark" placeholder="Enter remark"></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </form>
    </div>
  </div>
</div>





    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
   
<script>
    
    var currentPage = 1;
    var pageSize  =15;
    
    
function fetchData(page, keyword = '', standardFilter = '', searchstaff = '') {
    currentPage = page;
    searchKeyword = keyword;
    
    var staff_id = $('#searchstaff').val() || '';
    var date = $('#date').val() || '';
    var affiliate_id = $('#affiliate_id').val();
    var batch_id = $('#selected_batch_id').val();
    var standard = $('#standard').val();
    
    var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('page', page);
    formData.append('size', pageSize);
    formData.append('searchkeyword', keyword);
    formData.append('standard', standard);
    formData.append('staff_id', staff_id);
    formData.append('batch_id', batch_id);
    formData.append('date', date);

    $.ajax({
        type: "POST",
        url: "{{url('batch2_student_list_for_attendance_api')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function (data) {
            var result = data.data || [];
            $("#total_result").text(data.total);
            $("#present_student").text(data.present_student);
            $("#absent_student").text(data.absent_student);
            $("#halfday_student").text(data.halfday_student);

            // Optimize: Build all rows in one go
let rows = '';
result.forEach(function (d, index) {
    // Default to "Present" checked if not set, else mark status
    let status = d.attendance_value || 'Present';
let rowClass = '';
if (!d.attendance_value || d.attendance_value === 'Present') {
    rowClass = 'table-success';
} else if (d.attendance_value === 'Absent') {
    rowClass = 'table-danger';
} else if (d.attendance_value === 'Leave') {
    rowClass = 'table-warning';
}

rows += `
    <tr class="${rowClass}">
        <td class="text-center">${index + 1}</td>
        <td class="text-center">${d.admission_no}</td>
        <td class="text-center">${d.name}</td>
        <td class="text-center">
            <input type="checkbox"
                class="attendance_checkbox form-check-input"
                data-student_id="${d.student_id}"
                data-batch_id="${d.batch_id}"
                data-type="Present"
                ${(!d.attendance_value || d.attendance_value === 'Present') ? 'checked' : ''}
                style="accent-color: #28a745; width: 22px; height: 22px;">
            <span class="text-success ms-2" style="font-weight:600;">
                <i class="bi bi-check-circle-fill"></i>
                Present
            </span>
        </td>
        <td class="text-center">
            <input type="checkbox"
                class="attendance_checkbox form-check-input"
                data-student_id="${d.student_id}"
                data-batch_id="${d.batch_id}"
                data-type="Absent"
                ${d.attendance_value === 'Absent' ? 'checked' : ''}
                style="accent-color: #dc3545; width: 22px; height: 22px;">
            <span class="text-danger ms-2" style="font-weight:600;">
                <i class="bi bi-x-circle-fill"></i>
                Absent
            </span>
        </td>
        <td class="text-center">
            <input type="checkbox"
                class="attendance_checkbox form-check-input"
                data-student_id="${d.student_id}"
                data-batch_id="${d.batch_id}"
                data-type="Leave"
                ${d.attendance_value === 'Leave' ? 'checked' : ''}
                style="accent-color: #ffc107; width: 22px; height: 22px;">
            <span class="text-warning ms-2" style="font-weight:600;">
                <i class="bi bi-star-fill"></i>
                Leave
            </span>
        </td>
         <td class="text-center">
            <input type="text" class="form-control remark_input" 
                placeholder="Remark"
                value="${d.remark ?? ''}" 
                data-student_id="${d.student_id}"
                data-batch_id="${d.batch_id}">
        </td>
      
    </tr>
`;


});
$('#mystudentTable tbody').html(rows);

            // Pagination update
            
            
            // Delegated handler for Add Remark
$(document).on('click', '.add_remark', function() {
    var student_id = $(this).data('student_id');

    // Set student/batch info into hidden fields or modal
    $('#add_remark_student_id').val(student_id);

    // Show Add Remark modal
    $('#AddRemarkModal').modal('show');
});

// Enforce only one attendance per row and change color instantly
$(document).on('change', '.attendance_checkbox', function() {
    var $row = $(this).closest('tr');
    
    // Uncheck all checkboxes in this row except the current one
    $row.find('.attendance_checkbox').not(this).prop('checked', false);

    // Determine new status
    var newStatus = $(this).data('type');

    // Remove any previous Bootstrap classes
    $row.removeClass('table-success table-danger table-warning');

    // Add the new class based on status
    if (newStatus === "Present") {
        $row.addClass('table-success');
    } else if (newStatus === "Absent") {
        $row.addClass('table-danger');
    } else if (newStatus === "Leave") {
        $row.addClass('table-warning');
    }
});


// Delegated handler for View Remark

        },
        error: function (errResponse) {
            console.error(errResponse);
        }
    });
}

// Helper function for attendance badge
function getAttendanceBadge(val) {
    switch (val) {
        case 'Present': return '<span class="badge bg-success">Present</span>';
        case 'Absent': return '<span class="badge bg-danger">Absent</span>';
        case 'Half Day': return '<span class="badge bg-info">Half Day</span>';
        case 'Holiday': return '<span class="badge bg-secondary">Holiday</span>';
        default: return '<span class="badge bg-dark">Not Marked</span>';
    }
}

// Helper function for Add Reason button
function getReasonBtn(val, id) {
    if (val === 'Absent'  || val === 'Half Day') {
        return `<a href="javascript:void(0);" data-id="${id}" class="btn btn-sm btn-info reason_btn">Add Reason +</a>`;
    }
    return `<a href="javascript:void(0);" data-id="${id}" class="btn btn-sm btn-secondary" disabled>Add Reason +</a>`;
}


function handleAttendanceAction($btn) {
    const row = $btn.closest('tr');
    const student_id = $btn.data('id');
    const batch_id = $btn.data('batch_id');
    let attendance_value = 'Present';
    if ($btn.hasClass('absent_indi'))      attendance_value = 'Absent';
    else if ($btn.hasClass('holiday_indi'))attendance_value = 'Holiday';

    const today = new Date().toISOString().split('T')[0];
    const affiliate_id = $('#affiliate_id').val();

    $.post('/mark-individual-attendance', {
        student_id, batch_id, attendance_value, attendance_date: today, affiliate_id
    }, function(res) {
        // Update badge and reason-btn in this row only
        row.find('td').eq(3).html(getAttendanceBadge(attendance_value));
        row.find('td').eq(4).html(getReasonBtn(attendance_value, student_id));
        // Optionally: Update totals (call fetchData for stats only if needed)
    });
}

$(document).on('change', '.attendance_checkbox', function () {
    // Uncheck other checkboxes in this row
    let $row = $(this).closest('tr');
    $row.find('.attendance_checkbox').not(this).prop('checked', false);
});


$('#saveAttendanceBtn').on('click', saveAttendance);


function saveAttendance() {
    var attendanceData = [];
    
    $('#mystudentTable tbody tr').each(function () {
        let student_id = $(this).find('.attendance_checkbox').first().data('student_id');
        let batch_id = $(this).find('.attendance_checkbox').first().data('batch_id');
        let status = 'Present'; // default
        
        let main_date ='';
        
        var prevattendance_date = $('#prevattendance_date').val();
        var affiliate_id = $('#affiliate_id').val();
        
        
        if(prevattendance_date){
            
            main_date = $('#prevattendance_date').val();
        }else{
            
            main_date = new Date().toISOString().split('T')[0];
        }

        $(this).find('.attendance_checkbox').each(function () {
            if ($(this).is(':checked')) {
                status = $(this).data('type');
            }
        });
        
        let remark = $(this).find('.remark_input').val() || '';

        attendanceData.push({
            student_id: student_id,
            student_id: student_id,
            batch_id: batch_id,
            main_date: main_date,
            affiliate_id: affiliate_id,
            attendance_value: status,
            remark: remark
        });
    });

    // Send attendanceData to server as a JSON AJAX call
    // Example:
    
    $.ajax({
        type: "POST",
        url: "{{url('mark_batch2_student')}}",
        data: JSON.stringify({data: attendanceData}),
        contentType: "application/json",
        success: function(resp) {
             swal("Attendance Updated Successfully!", "", "success");
            fetchData(1, '', standard);
        }
    });
    
}



    $(document).ready(function() {
        
         const dateInput = document.getElementById('prevattendance_date');
    if (dateInput) {
        // Set to today's date in YYYY-MM-DD format
        dateInput.value = new Date().toISOString().split('T')[0];
    }
        
        // Show dropdown-menu on input focus/click
$('#batch_search').on('focus click', function() {
  $('#batch_list').show();
});

// Search filter
$('#batch_search').on('input', function() {
  var filter = $(this).val().toLowerCase();
  $('#batch_list a').each(function() {
    var text = $(this).text().toLowerCase();
    $(this).toggle(text.indexOf(filter) > -1);
  });
  $('#batch_list').show();
});

// Select batch
$('#batch_list').on('click', '.dropdown-item', function(e) {
  e.preventDefault();
  var val = $(this).attr('data-value');
  var text = $(this).text();
  $('#batch_search').val(text);
  $('#selected_batch_id').val(val);
  $('#batch_list').hide();
});

// Hide dropdown if clicking outside
$(document).on('mousedown', function(e) {
  if(!$(e.target).closest('#batch_search, #batch_list').length){
    $('#batch_list').hide();
  }
});


    // Delegated handler: attendance actions
    $(document).on('click', '.present_indi, .absent_indi, .holiday_indi', function() {
        handleAttendanceAction($(this));
    });

    // Delegated handler: reason modal
    $(document).on('click', '.reason_btn', function() {
        var id = $(this).data("id");
        $('#reason_id').val(id);
        $('#Reason_modal').modal('show');
    });

    // Select All, single handler
    $(document).on('change', '#selectAll', function() {
        $('.common_selector').prop('checked', this.checked);
    });
    $(document).on('change', '.common_selector', function() {
        $('#selectAll').prop('checked', $('.common_selector').length === $('.common_selector:checked').length);
    });

    // Filter triggers, etc: keep as is
    
        // When filters/search submitted and batch exist, call fetchData
 $("#GetData").on('click', function() {
    if ($('#selected_batch_id').val()) {
        fetchData(1, '', standard); // Only pass what's needed, fetchData will read staff/date itself
    } else {
        $('#mystudentTable tbody').html('');
        swal("Please select a batch first!", "", "warning");
    }
});


  $('#resetButton').on('click', function() {
        $('#standard').val('Select');
        $('#category').val('Select');
        $('#section').val('Select');
        $('#searchstaff').val('Select');
        $('#date').val('');
        $('.search_data').val('');
       
        // Reset filter variables
        searchKeyword = '';
        standard = '';
        section = '';
        category = '';
        searchstaff ='';
           $('#mystudentTable tbody').html('');
    });
    
    // ...
    
    

    // This should be in your $(document).ready(function() {...})
$(document).on('click', '.present_all, .absent_all, .holiday_all', function() {
    let attendance_value = 'Present';
    if ($(this).hasClass('absent_all')) attendance_value = 'Absent';
    else if ($(this).hasClass('holiday_all')) attendance_value = 'Holiday';

    bulkMarkAttendance(attendance_value);
});






});

$(document).on('submit', '#add_remark_form', function(e) {
    e.preventDefault();

    var form = $(this);
    var formData = form.serialize(); // serializes input[name], textarea[name], etc.

    $.ajax({
        type: "POST",
        url: '/student/add-remark', // Change to your actual endpoint
        data: formData,
        dataType: 'json',
        success: function(response) {
            if(response.success) {
                $('#AddRemarkModal').modal('hide');
                swal("Remark added!", "", "success");
                form[0].reset();
            fetchData(1, '', standard);
            } else {
                swal("Error!", response.message || "Could not add remark.", "error");
            }
        },
        error: function(xhr) {
            swal("Error!", "Failed to add remark.", "error");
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