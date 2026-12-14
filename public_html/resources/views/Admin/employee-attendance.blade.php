@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$department = DB::table('app_program_department')->where('affiliate_id',$adminlogin->id)->get();
$designation = DB::table('app_program_designation')->where('affiliate_id',$adminlogin->id)->get();
$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$adminlogin->id)->get();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); 
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

$present_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$adminlogin->id)
->where('app_program_present_employee.attendance_value','=','Present')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$absent_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$adminlogin->id)
->where('app_program_present_employee.attendance_value','=','Absent')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$late_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$adminlogin->id)
->where('app_program_present_employee.attendance_value','=','Late')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();


$halfday_student =DB::table('app_program_present_employee')
           ->join('app_program_affiliate_employee','app_program_affiliate_employee.id','app_program_present_employee.employee_id')
           ->select('app_program_present_employee.*','app_program_affiliate_employee.*')
->where('app_program_present_employee.affiliate_id',$adminlogin->id)
->where('app_program_present_employee.attendance_value','=','Half Day')
->whereDate('app_program_present_employee.attendance_date',$currentDateTime)->count();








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
          <!-- Navbar -->

     
          <!-- / Navbar -->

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
      <a href="{{url('employee/attendance-details')}}">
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
        <a href="{{url('employee/attendance-details')}}">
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
        <a href="{{url('employee/attendance-details')}}">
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
        <a href="{{url('employee/attendance-details')}}">
      <div class="row">
          <div class="col-8">
               <h5 class="card-title" style="font-size: 15px;">Today Half Day </h5>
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
          </div>
</div>
</div>
          <div class="card shadow mb-0 mt-2">
              <div class="card-header py-3">
                  
          <div class="d-flex" id="parent_div" style="gap:10px;flex-wrap: wrap">
              
         
              <div class="col-md-3">
                  <label  style="font-weight: 600;color: black;">Department</label>
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($department as $data)
  <option value="{{$data->name}}">{{$data->name}}</option>
 @endforeach
 </select>
                 
              </div>
              <div class="col-md-3">
                  <label   style="font-weight: 600;color: black;">Section</label>
                    <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($designation as $data)
  <option value="{{$data->name}}">{{$data->name}}</option>
 @endforeach

</select>
              </div>
              <!--<div class="col-md-3">-->
              <!--    <label   style="font-weight: 600;color: black;">Date</label>-->
              <!--    <input type="date"  class="form-control" id="attendanceDate"   />-->
              <!--</div>-->
              <div class="col-md-3">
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
            <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Employee</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">(<span id="total_result"></span>)</span>&ensp;
                            

            </h3>
            <div class="d-flex">
                 <a href="javascript:void(0);" style=" " class=" mb-2" id="exportButtonExcel"><img class="" width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
            <a href="javascript:void(0);" class="" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>
  
            </div>
          
          </div>

          <div class="card-body">
                            <a href="javascript:void(0);" class=" btn btn-success attendaance_btn mb-2">Mark Attendance</a>
                      <input type="text" class="form-control search_contact " placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

    <th style="  text-align: center;">
                    <input type="checkbox" id="selectAll" title="Select All" style="    width: 18px;height: 18px;"> 
                    </th>
                                         <th style="white-space: pre !important;text-align: center;">Today Attendance</th>
                                         <th style="white-space: pre !important;text-align: center;">Department</th>
                                         <th style="white-space: pre !important;text-align: center;">Designation</th>
                                        <th style="white-space: pre !important;text-align: center;">Name</th>
                                        <th style="white-space: pre !important;text-align: center;">Phone </th>

                   


                  </tr>
                </thead>
                <tbody>
                 
                </tbody>
              </table>
           

            </div>
  <div id="pagination" class="pagination-container mt-2" style="text-align: center;">
    <button id="prev" class="pagination-btn btn-sm btn-primary" disabled>Previous</button>
    <span id="page-info" class="pagination-info"></span>
    <button id="next" class="pagination-btn btn-sm btn-primary">Next</button>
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
              <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    

<script>
        const { jsPDF } = window.jspdf;

var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';

  
  const ListSelect = document.getElementById('dropdown');
  $(document).ready(function() {
      

     
        
          $("#GetData").click(function() {
            affiliate_id = $("#affiliate_id").val();
           standard= $("#standard").val();
            section= $("#section").val();
            category= $("#category").val();
            attendanceDate= $("#attendanceDate").val();
            
         
           
         fetchData(currentPage,'', standard,section,category,attendanceDate);
      
      $('#exportButtonExcel').css('display','block')
    });
    
     $('#resetButton').on('click', function() {
        $('#standard').val('Select');
        $('#category').val('Select');
        $('#section').val('Select');
        $('#attendanceDate').val('');
        $('.search_data').val('');

        fetchData(1);
    });
    
      $("#ExportData").click(function() {
           
       exportToExcel();
          
      });
      
         $('.search_contact').keyup(function() {
       var searchKeyword = $(this).val(); 
       if (searchKeyword.length >= 3) {
           currentPage = 1;
           fetchData(currentPage, searchKeyword); 
           
       }else{
       fetchData(currentPage);
       
       }
       
   });
   
    
 
  });



 








// Assign List
$('.attendaance_btn').on('click', function() {

$("#AttendanceModal").modal("show");
});


// Export table data 

$('#exportButton').on('click', function() {
      
    $.ajax({
        url: "{{url('export_to_excel')}}",
        type: 'GET',
        data: {
            list_id: newValue,
            export: 1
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
                saveAs(blob, 'export.xlsx');
            }
        }
    });
});


 




  // Assign Contact to Member
 
  function getSelectedCheckboxes() {
      
        // Select the checked radio button
  const selectedRadio = document.querySelector('input[name="inlineRadioOptions"]:checked');
  const attendance_date= $('#attendance_date').val();
   let attendance_value = '';
   
  if (selectedRadio) {
    // Get the value of the selected radio button
    attendance_value = selectedRadio.value;
    
  } else {
    // Handle the case where no radio button is selected
    swal("Please Select any one option ", "", "error");
    return;
  }
   
  if (attendance_date) {

    
  } else {
    // Handle the case where no radio button is selected
    swal("Please Select Date ", "", "error");
    return;
  }
  
      
        var checkboxes = document.querySelectorAll('.common_selector');
    
  

        var employee_ids = [];

        checkboxes.forEach(function (checkbox) {
            if (checkbox.checked) {

                employee_ids.push(checkbox.value);
            }
        });
         
      var affiliate_id=$('#affiliate_id').val();
        
    var formData = new FormData();
    
      formData.append('attendance_value', attendance_value);
      formData.append('employee_ids', employee_ids);
      formData.append('attendance_date', attendance_date);
      formData.append('affiliate_id', affiliate_id);
        // AJAX Start
        $.ajax({
type: "POST",
url: "{{url('mark_employee')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
    $("#AttendanceModal").modal("hide");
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

swal("Mark Attendance  Successfully", "", "success");
fetchData(currentPage);

},error: function(errResponse) {
$("#btn_submit").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});
        
       
    }
    
        
  function exportToExcel() {
        const table = document.getElementById('mystudentTable');
        const wb = XLSX.utils.table_to_book(table, { sheet: 'Sheet 1' });
        XLSX.writeFile(wb, 'leads.xlsx');
         $("#ExportData").css('display','none');
    }
    
    
     function fetchData(page,keyword = '',standard = '',section = '',category='',attendanceDate='') {
         
         var affiliate_id= $('#affiliate_id').val();
    
        var formData = new FormData();
        formData.append('affiliate_id', affiliate_id);
        
    
        formData.append('page', page);
        formData.append('size', pageSize);
        formData.append('searchkeyword', keyword);
        formData.append('standard', standard);
        formData.append('section', section);
        formData.append('category', category);
        formData.append('attendance_date', attendanceDate);

        $.ajax({
            type: "POST",
            url: "{{url('employee_list_for_attendance_api')}}",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            encode: true,
            success: function(data) {
                
                var result = data.data;
                var totalRecords = data.total;
                var present_student = data.present_student;
                
                var absent_student = data.absent_student;
                var late_student = data.late_student;
                var halfday_student = data.halfday_student;
                $("#total_result").text(totalRecords);
                $("#present_student").text(present_student);
                $("#absent_student").text(absent_student);
                $("#late_student").text(late_student);
                $("#halfday_student").text(halfday_student);
                tbody.empty();
                result.forEach(function(data, index) {
     

               
                
                   let attendance = '';
                
                if(data.attendance_value == 'Present'){
                    
                    attendance = '<span class="badge bg-success">Present</span>'
                }
                else if(data.attendance_value == 'Absent'){
                    attendance = '<span class="badge bg-danger">Absent</span>'
                    
                }
                 else if(data.attendance_value == 'Late'){
                    attendance = '<span class="badge bg-warning">Late</span>'
                    
                }
                 else if(data.attendance_value == 'Half Day'){
                    attendance = '<span class="badge bg-info">Half Day</span>'
                    
                }
                 else if(data.attendance_value == 'Holiday'){
                    attendance = '<span class="badge bg-secondary">Holiday</span>'
                    
                }
                else{
                    
                    attendance = '<span class="badge bg-dark">Not Marked</span>'
                }
          
                     tbody.append(`
                    <tr>
                        <td class="text-center"><input type="checkbox" style="width: 18px;height: 18px;" class="common_selector"  value="${data.id}"></a></td>
                <td class="text-center">${attendance}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.department}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.designation}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.first_name} ${data.last_name}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.phone}</td>
                    </tr>
                `);
                });
                
            

       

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

                updatePagination(page, totalRecords);
            },
            error: function(errResponse) {
                console.error(errResponse);
            }
        });
    }

  function updatePagination(currentPage, totalRecords) {
        var totalPages = Math.ceil(totalRecords / pageSize);
        var pageNumbersContainer = $('#page-numbers');
        pageNumbersContainer.empty();

        // Add page numbers
        for (var i = 1; i <= totalPages; i++) {
            var pageNumberBtn = $('<button>', {
                text: i,
                class: 'page-number ' + (i === currentPage ? 'active' : ''),
                click: (function(page) {
                    return function() {
                        currentPage = page;
                        fetchData(page);
                    };
                })(i)
            });
            pageNumbersContainer.append(pageNumberBtn);
        }

        $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
        $('#prev').prop('disabled', currentPage <= 1);
        $('#next').prop('disabled', currentPage >= totalPages);
    }

    $('#prev').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            fetchData(currentPage);
        }
    });

    $('#next').on('click', function() {
        currentPage++;
        fetchData(currentPage);
    });

    // Fetch initial data
    fetchData(currentPage);


$('#exportButtonExcel').on('click', function() {
      
      var affiliate_id = $('#affiliate_id').val();
      
      var standard = $('#standard').val();
     var section= $('#section').val();
     var category= $('#category').val();
  
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            
            affiliate_id: affiliate_id,
             class_type: standard,
             section:section,
             category:category,
             data_name:'emp_attendance'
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
                saveAs(blob, 'Today-Attendance.xlsx');
            }
        }
    });
});


$('#exportButtonPdf').on('click', function() {
     var affiliate_id = $('#affiliate_id').val();
      
      var standard = $('#standard').val();
     var section= $('#section').val();
     var category= $('#category').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
         affiliate_id: affiliate_id,
             class_type: standard,
             section:section,
             category:category,
             data_name:'emp_attendance'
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
                    formData.append('file', pdfBlob, 'Today-Attendance.pdf');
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
                                downloadLink.download = 'Today-Attendance.pdf';  // File name for download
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
                    doc.save('Today-Attendance.pdf');
                }
            }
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