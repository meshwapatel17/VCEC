@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$student_class = collect();
$student_section = collect();
$student_category = collect();
$admission_location = collect();
$present_student = 0;
$absent_student = 0;
$late_student = 0;
$halfday_student = 0;

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F'); 
$ongoingSeconds = $currentDateTime->format('s'); 
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
        $student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
        $student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
        $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_location')) {
        $admission_location = DB::table('app_program_student_location')->where('affiliate_id', $adminlogin->id)->get();
    }

    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_present_student') && \Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
        $present_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.affiliate_id', $adminlogin->id)
            ->where('app_program_enquiries.upgrade_status', '=', '0')
            ->where('app_program_present_student.attendance_value', '=', 'Present')
            ->whereDate('app_program_present_student.attendance_date', $currentDateTime)->count();

        $absent_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.affiliate_id', $adminlogin->id)
            ->where('app_program_enquiries.upgrade_status', '=', '0')
            ->where('app_program_present_student.attendance_value', '=', 'Absent')
            ->whereDate('app_program_present_student.attendance_date', $currentDateTime)->count();

        $late_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.affiliate_id', $adminlogin->id)
            ->where('app_program_enquiries.upgrade_status', '=', '0')
            ->where('app_program_present_student.attendance_value', '=', 'Late')
            ->whereDate('app_program_present_student.attendance_date', $currentDateTime)->count();

        $halfday_student = DB::table('app_program_present_student')
            ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_present_student.student_id')
            ->select('app_program_present_student.*', 'app_program_enquiries.*')
            ->where('app_program_present_student.affiliate_id', $adminlogin->id)
            ->where('app_program_enquiries.upgrade_status', '=', '0')
            ->where('app_program_present_student.attendance_value', '=', 'Holiday')
            ->whereDate('app_program_present_student.attendance_date', $currentDateTime)->count();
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
</style>
<input type="hidden" id="affiliate_id" value="{{$adminlogin->id}}"/>
 <div class="layout-page">
      
          <!-- Content wrapper -->
           <div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="row ">
       
          <div class="card shadow mb-0 mt-2">
              <div class="card-header py-3">
                  
          <div class="row">
              
              
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
      <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Today Present </h5>
        <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="present_student">{{$present_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img style="height:42px;width:42px;" src="/public/present_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Today Absent </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="absent_student">{{$absent_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img style="height:50px;width:50px;"  src="/public/absent_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Today Late </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="late_student">{{$late_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img   style="height:55px;width:55px;"   src="/public/late_icon.png" alt="students"/>
              
          </div>
      </div>
      
      </a>
   
  </div>
</div>
              </div>
              <div class="col-lg-3">
                  <div class="card" >
  <div class="card-body">
        <a href="{{url('attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Today Holiday </h5>
    <h6 class="card-subtitle mb-2 mt-4 text-body-secondary" id="halfday_student">{{$halfday_student ?? '0'}}</h6>
  
          </div>
          <div class="col-4">
              <img   style="height:47px;width:47px;"   src="/public/halfday_icon.png" alt="students"/>
              
          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              
              @if($adminlogin->id == '2792')
              <div class="col-lg-3 mt-2">
                  <div class="card" >
  <div class="card-body">
        <a href="/biometric/attendance/{{$adminlogin->id}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Biometric Attendance </h5>

          </div>
          <div class="col-4">
              <img width="47" height="47" src="https://img.icons8.com/external-icongeek26-outline-icongeek26/47/external-biometric-office-icongeek26-outline-icongeek26.png" alt="external-biometric-office-icongeek26-outline-icongeek26"/>

          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              @endif
              
               @if($adminlogin->id == '1574')
              <div class="col-lg-3 mt-2">
                  <div class="card" >
  <div class="card-body">
        <a href="/biometric/attendance/{{$adminlogin->id}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Biometric Attendance </h5>

          </div>
          <div class="col-4">
              <img width="47" height="47" src="https://img.icons8.com/external-icongeek26-outline-icongeek26/47/external-biometric-office-icongeek26-outline-icongeek26.png" alt="external-biometric-office-icongeek26-outline-icongeek26"/>

          </div>
      </div>
   </a>
  </div>
</div>
              </div>
              @endif
              
          </div>
</div>
</div>
          <div class="card shadow mb-0 mt-2">
              <div class="card-header py-3">
                  
          <div class="row" >
              
         
              <div class="col-md-4 mb-2">
                  @if($adminlogin->id == '2977') 
                  <label  class="form-label" >Course</label>
                  @else
                  <label  class="form-label" >Class</label>
                  @endif
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
 </select>
                 
              </div>
              
              @if($adminlogin->id == '2834')
                                       <div class=" mb-2 col-md-4">
<label class="form-label">Location</label>
<select class="form-control" id="locationsearch" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($admission_location as $data)
  <option value="{{$data->location_name}}">{{$data->location_name}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>

@endif
              <div class="col-md-4 mb-2">
                  @if($adminlogin->id == '2977') 
                  <label   class="form-label">Batch</label>
                  @else
                  <label   class="form-label">Section</label>
                  @endif
                    <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>
              </div>
              <div class="col-md-4">
                  <label   class="form-label">Date</label>
                  <input type="date"  class="form-control" id="date"   />
              </div>
              <div class="col-md-4">
                  <div class="d-flex" style="  margin-top: 21px;"> 
                                    <button type="button" class="btn btn-primary me-3" id="GetData" style="background:#000000;color:#ffffff;" >Search </button>

                                     <button class="btn  btn-danger " id="resetButton" >Reset</button>

                </div>
                  </div>
                  
  
              
          </div>
</div>
</div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3">
          
       
          </div>

          <div class="card-body">
                 <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Students</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">(<span id="total_result"></span>)</span>&ensp;
                  <input type="date" style="float:right;max-width:300px;"  class="form-control me-2" id="prevattendance_date"  />  
                  <button id="saveAttendanceBtn" class="btn btn-primary">Save Attendance</button>
            </h3>
      
                      <input type="text" class="form-control search_contact mb-3 " placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

                                         <th tyle="white-space: pre !important;text-align: center;" >Sr no.</th>
                                           @if($adminlogin->id == '2834')
                                            <th style="white-space: pre !important;text-align: center;">First Name</th>
                                            <th style="white-space: pre !important;text-align: center;">Last Name</th>
                                           @else
                                           
                                            <th style="white-space: pre !important;text-align: center;">Name</th>
                                           @endif
                                            <th style="white-space: pre !important;text-align: center;">Father Name</th>
                                         @if($adminlogin->id == '2834')
                                         <th style="white-space: pre !important;text-align: center;">Marked By</th>
                                         <th style="white-space: pre !important;text-align: center;">Location</th>
                                         @endif
                                         <th style="white-space: pre !important;text-align: center;">Admission No</th>
                                         
                                           
                                             <th style="white-space: pre !important;text-align: center;">Present</th>
                                             <th style="white-space: pre !important;text-align: center;">Absent</th>
                                             <th style="white-space: pre !important;text-align: center;">Holiday</th>
                                             <th style="white-space: pre !important;text-align: center;">Late</th>
                                             <th style="white-space: pre !important;text-align: center;">Leave</th>

                                        <th style="white-space: pre !important;text-align: center;">Reason </th>
                                         @if($adminlogin->id == '2977') 
                                        <th style="white-space: pre !important;text-align: center;">Course </th>
                                        <th style="white-space: pre !important;text-align: center;">Batch </th>
                                        @else
                                        <th style="white-space: pre !important;text-align: center;">Class </th>
                                        <th style="white-space: pre !important;text-align: center;">Section </th>
                                        @endif
                                       
                                      
                   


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
<div class="modal fade" id="AttendanceModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h5 class="modal-title" id="staticBackdropLabel">Mark Attendance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body text-center">
          <div class="form-label mt-2" style="    border-radius: 7px;
    border: 1px solid #ebebeb;
    padding: 13px;">
   <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="Present">
  <label class="form-check-label" for="inlineRadio1">Present</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="Absent">
  <label class="form-check-label" for="inlineRadio2">Absent</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3" value="Late">
  <label class="form-check-label" for="inlineRadio3">Late</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio4" value="Half Day">
  <label class="form-check-label" for="inlineRadio4">Half Day</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio5" value="Holiday">
  <label class="form-check-label" for="inlineRadio5">Holiday</label>
</div>
</div>

<div class="mt-2">
    <label class="form-label">Select Date</label>
    
    <input type="date" class="form-control"  id="attendance_date"   />
</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="getSelectedCheckboxes()">Mark</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="Reason_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h5 class="modal-title" id="staticBackdropLabel">Add Reason</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
          
          
<form id="reason_form" method="POST" action="javascript:void(0);">
    
    <input type="hidden" name="student_id"  id="reason_id"   />
    
    <div class="row">
        
      <div class="mt-2">
    <label class="form-label">Reason</label>
    
    <input type="text" class="form-control"  name="reason"   />
</div>  

      <div class="mt-2">

        <button type="submit" class="btn btn-primary" id="btn_contact">Submit</button>
</div>  
    </div>
    
</form>

      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
              <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    

<script>
    var currentPage = 1;
    var pageSize = 15;
    var searchKeyword = '';

    function fetchData(page = 1, keyword = '', standardFilter = '', locationFilter = '', staffFilter = '') {
        currentPage = page;
        searchKeyword = keyword;

        // Get current form values
        var staff_id = $('#searchstaff').val() || '';
        var date = $('#date').val() || '';
        var affiliate_id = $('#affiliate_id').val() || '';
        var standard = $('#standard').val() || standardFilter;
        var locationsearch = $('#locationsearch').val() || locationFilter;
        var section = $('#section').val() || '';

        var formData = new FormData();
        formData.append('affiliate_id', affiliate_id);
        formData.append('page', page);
        formData.append('size', pageSize);
        formData.append('searchkeyword', keyword);
        formData.append('standard', standard);
        formData.append('source', locationsearch);
        formData.append('staff_id', staff_id);
        formData.append('date', date);
        formData.append('section', section);

        $.ajax({
            type: "POST",
            url: "{{url('student_list_for_attendance_api')}}",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            encode: true,
            success: function (data) {
                var result = data.data || [];
                $("#total_result").text(data.total || 0);
                $("#present_student").text(data.present_student || 0);
                $("#absent_student").text(data.absent_student || 0);
                $("#halfday_student").text(data.halfday_student || 0);

                // Build all rows in one go
                let rows = '';
                result.forEach(function (d, index) {
                    // NO DEFAULT PRESENT - only use actual attendance_value
                    let rowClass = '';
                  // Default to "Present" if null/empty
if (!d.attendance_value || d.attendance_value === null || d.attendance_value === '') {
    d.attendance_value = 'Present';
}

if (d.attendance_value === 'Present') {
    rowClass = 'table-success';
} else if (d.attendance_value === 'Absent') {
    rowClass = 'table-danger';
} else if (d.attendance_value === 'Holiday') {
    rowClass = 'table-warning';
} else if (d.attendance_value === 'Late') {
    rowClass = 'table-secondary';
}
 else if (d.attendance_value === 'Leave') {
    rowClass = 'table-info';
}


                    let teacher_show = '';
                    let location_show = '';
                    let lname_show = '';
                    
                    if (d.affiliate_id == '2834') {
                        teacher_show = `<td><span style="white-space:nowrap;">${d.teacher_name ?? '-'}</span></td>`;
                        location_show = `<td><span style="white-space:nowrap;">${d.location ?? '-'}</span></td>`;
                        lname_show = `<td><span style="white-space:nowrap;">${d.l_name ?? '-'}</span></td>`;
                    }

                    rows += `
                        <tr class="${rowClass}">
                            <td class="text-center">${index + 1}</td>
                            <td class="text-center" style="white-space: nowrap;">${d.name}</td>
                            ${lname_show}
                             <td class="text-center" style="white-space: nowrap;">${d.father_name}</td>
                            ${teacher_show}
                            ${location_show}
                            <td class="text-center">${d.admission_no ?? ''}</td>
                            
                            <!-- Present -->
                            <td class="text-center" style="white-space: nowrap;">
                                <input type="checkbox"
                                    class="attendance_checkbox form-check-input"
                                    data-student_id="${d.id}"
                                    data-type="Present"
                                    ${d.attendance_value === 'Present' ? 'checked' : ''}
                                    style="accent-color: #dc3545; width: 22px; height: 22px;">
                                <span class="text-success ms-2" style="font-weight:600;">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Present
                                </span>
                            </td>
                            
                            <!-- Absent -->
                            <td class="text-center" style="white-space: nowrap;">
                                <input type="checkbox"
                                    class="attendance_checkbox form-check-input"
                                    data-student_id="${d.id}"
                                    data-type="Absent"
                                    ${d.attendance_value === 'Absent' ? 'checked' : ''}
                                    style="accent-color: #dc3545; width: 22px; height: 22px;">
                                <span class="text-danger ms-2" style="font-weight:600;">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Absent
                                </span>
                            </td>
                            
                            <!-- Holiday -->
                            <td class="text-center" style="white-space: nowrap;">
                                <input type="checkbox"
                                    class="attendance_checkbox form-check-input"
                                    data-student_id="${d.id}"
                                    data-type="Holiday"
                                    ${d.attendance_value === 'Holiday' ? 'checked' : ''}
                                    style="accent-color: #ffc107; width: 22px; height: 22px;">
                                <span class="text-warning ms-2" style="font-weight:600;">
                                    <i class="bi bi-star-fill"></i>
                                    Holiday
                                </span>
                            </td>
                            
                            <!-- Late -->
                            <td class="text-center" style="white-space: nowrap;">
                                <input type="checkbox"
                                    class="attendance_checkbox form-check-input"
                                    data-student_id="${d.id}"
                                    data-type="Late"
                                    ${d.attendance_value === 'Late' ? 'checked' : ''}
                                    style="accent-color: #ffc107; width: 22px; height: 22px;">
                                <span class="text-secondary ms-2" style="font-weight:600;">
                                    <i class="bi bi-clock-fill"></i>
                                    Late
                                </span>
                            </td>
                            <!-- Late -->
                            <td class="text-center" style="white-space: nowrap;">
                                <input type="checkbox"
                                    class="attendance_checkbox form-check-input"
                                    data-student_id="${d.id}"
                                    data-type="Leave"
                                    ${d.attendance_value === 'Leave' ? 'checked' : ''}
                                    style="accent-color: #ffc107; width: 22px; height: 22px;">
                                <span class="text-info ms-2" style="font-weight:600;">
                                    <i class="bi bi-clock-fill"></i>
                                    Leave
                                </span>
                            </td>
                            
                            <!-- Remark -->
                            <td class="text-center">
                                <input type="text" 
                                    class="form-control remark_input"  
                                    style="min-width:200px;"
                                    placeholder="Remark"
                                    value="${d.reason ?? ''}" 
                                    data-student_id="${d.id}">
                            </td>
                            <td class="text-center" style="white-space: nowrap;">${d.standard ?? '-'}</td>
                            <td class="text-center" style="white-space: nowrap;">${d.section ?? '-'}</td>
                        </tr>
                    `;
                });
                
                $('#mystudentTable tbody').html(rows);

                // Delegated handler for attendance checkboxes - single binding
                $(document).off('change', '.attendance_checkbox').on('change', '.attendance_checkbox', function() {
                    var $row = $(this).closest('tr');
                    
                    // Uncheck all other checkboxes in this row
                    $row.find('.attendance_checkbox').not(this).prop('checked', false);
                    
                    // Update row color based on new status
                    var newStatus = $(this).data('type');
                    $row.removeClass('table-info table-success table-danger table-warning table-secondary');
                    
                    if (newStatus === "Present") {
                        $row.addClass('table-success');
                    } else if (newStatus === "Absent") {
                        $row.addClass('table-danger');
                    } else if (newStatus === "Holiday") {
                        $row.addClass('table-warning');
                    } else if (newStatus === "Late") {
                        $row.addClass('table-secondary');
                    }
                });
            },
            error: function (errResponse) {
                console.error('Error:', errResponse);
                $('#mystudentTable tbody').html('<tr><td colspan="12" class="text-center text-danger">Error loading data</td></tr>');
            }
        });
    }

    function saveAttendance() {
        var attendanceData = [];
        
        $('#mystudentTable tbody tr').each(function () {
            let student_id = $(this).find('.attendance_checkbox').first().data('student_id');
            let status = 'Present'; // default
            
            let main_date = '';
            var prevattendance_date = $('#prevattendance_date').val();
            var affiliate_id = $('#affiliate_id').val();
            
            if(prevattendance_date) {
                main_date = prevattendance_date;
            } else {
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
                main_date: main_date,
                affiliate_id: affiliate_id,
                attendance_value: status,
                remark: remark
            });
        });

        // Send attendanceData to server as a JSON AJAX call
        $.ajax({
            type: "POST",
            url: "{{url('mark_student')}}",
            data: JSON.stringify({data: attendanceData}),
            contentType: "application/json",
            success: function(resp) {
                swal("Attendance Updated Successfully!", "", "success");
                // Refresh with current filter values
                fetchData(currentPage, searchKeyword, $('#standard').val() || '', $('#locationsearch').val() || '', $('#searchstaff').val() || '');
            },
            error: function() {
                swal("Error!", "Failed to save attendance.", "error");
            }
        });
    }

    $(document).ready(function() {
        // Set today's date
        const dateInput = document.getElementById('prevattendance_date');
        if (dateInput) {
            dateInput.value = new Date().toISOString().split('T')[0];
        }

        // Hide dropdown if clicking outside
        $(document).on('mousedown', function(e) {
            if(!$(e.target).closest('#batch_search, #batch_list').length){
                $('#batch_list').hide();
            }
        });

        // Search on keyup
        $('.search_contact').keyup(function() {
            var searchKeyword = $(this).val(); 
            if (searchKeyword.length >= 3) {
                fetchData(1, searchKeyword, $('#standard').val() || '', $('#locationsearch').val() || '', $('#searchstaff').val() || '');
            } else {
                fetchData(currentPage, '', $('#standard').val() || '', $('#locationsearch').val() || '', $('#searchstaff').val() || '');
            }
        });

        // Filter button click
        $("#GetData").on('click', function() {
            fetchData(1, '', $('#standard').val() || '', $('#locationsearch').val() || '', $('#searchstaff').val() || '');
        });

        // Reset button
        $('#resetButton').on('click', function() {
            $('#standard').val('Select');
            $('#locationsearch').val('Select');
            $('#category').val('Select');
            $('#section').val('Select');
            $('#searchstaff').val('Select');
            $('#date').val('');
            $('.search_contact').val('');
            $('#mystudentTable tbody').html('');
            fetchData(1, '', '', '', '');
        });

        // Save attendance button
        $('#saveAttendanceBtn').on('click', saveAttendance);

        // Reason modal
        $(document).on('click', '.reason_btn', function() {
            var id = $(this).data("id");
            $('#reason_id').val(id);
            $('#Reason_modal').modal('show');
        });

        // Select All handlers
        $(document).on('change', '#selectAll', function() {
            $('.common_selector').prop('checked', this.checked);
        });
        
        $(document).on('change', '.common_selector', function() {
            $('#selectAll').prop('checked', $('.common_selector').length === $('.common_selector:checked').length);
        });

        // Bulk attendance (if buttons exist)
        $(document).on('click', '.present_all, .absent_all, .holiday_all', function() {
            let attendance_value = 'Present';
            if ($(this).hasClass('absent_all')) attendance_value = 'Absent';
            else if ($(this).hasClass('holiday_all')) attendance_value = 'Holiday';
            // Implement bulkMarkAttendance if needed
            console.log('Bulk mark:', attendance_value);
        });

        // Initial load
        fetchData(1, '', '', '', '');
    });

    // Add remark form submission
    $(document).on('submit', '#add_remark_form', function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = form.serialize();

        $.ajax({
            type: "POST",
            url: '/student/add-remark',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#AddRemarkModal').modal('hide');
                    swal("Remark added!", "", "success");
                    form[0].reset();
                    fetchData(currentPage, searchKeyword, $('#standard').val() || '', $('#locationsearch').val() || '', $('#searchstaff').val() || '');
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