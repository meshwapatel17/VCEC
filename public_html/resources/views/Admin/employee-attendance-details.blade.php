@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();

$department = DB::table('app_program_department')->where('affiliate_id',$adminlogin->id)->get();
$designation = DB::table('app_program_designation')->where('affiliate_id',$adminlogin->id)->get();
$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$adminlogin->id)->get();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

$present_student =DB::table('app_program_present_student')->where('affiliate_id',$adminlogin->id)->where('attendance_value','=','Present')->whereDate('attendance_date',$currentDateTime)->count();

$absent_student =DB::table('app_program_present_student')->where('attendance_value','=','Absent')->whereDate('attendance_date',$currentDateTime)->count();
$late_student =DB::table('app_program_present_student')->where('attendance_value','=','Late')->whereDate('attendance_date',$currentDateTime)->count();
$halfday_student =DB::table('app_program_present_student')->where('attendance_value','=','Half Day')->whereDate('attendance_date',$currentDateTime)->count();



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
              
         
              <div class="col-md-4 mb-2">
                  <label  style="font-weight: 600;color: black;">Department</label>
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($department as $data)
  <option value="{{$data->name}}">{{$data->name}}</option>
 @endforeach
 </select>
                 
              </div>
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">Designation</label>
                    <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($designation as $data)
  <option value="{{$data->name}}">{{$data->name}}</option>
 @endforeach

</select>
              </div>
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">Attendance From Date</label>
                  <input type="date"  class="form-control" id="attendance_date"   />
              </div>
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">Attendance To Date</label>
                  <input type="date"  class="form-control" id="attendance_todate"   />
              </div>
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">Status</label>
                    <select class="form-select" aria-label="Default select example" id="attendance_value">
<option selected disabled>Select</option>
 
  <option value="Present">Present</option>
  <option value="Absent">Absent</option>
  <option value="Late">Late</option>
  <option value="Half Day">Half Day</option>
  <option value="Holiday">Holiday</option>


</select>
              </div>
              <div class="col-md-4 mb-2">
                  <div class="d-flex" style="  margin-top: 21px;"> 
                   <button type="button" class="btn btn-primary me-3 "id="GetData" >Search</button>
                  <button type="button" class="btn btn-danger "id="Resetfilter" >Reset</button>
                  <a href="javascript:void(0);"  id="exportButtonExcel"><img class="" width="35" height="35" src="https://img.icons8.com/color/35/export-excel.png" alt="ms-excel"/></a>
                </div>
                  </div>
                  
  
              
          </div>
</div>
</div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3">
            <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Attendance</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">( <span id="total_result"></span> )</span>&ensp;<input type="text" class="form-control search_contact me-2" style="width:50%;" placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />
            </h3>
          </div>
          <div class="card-body">

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

                                          <th style=" white-space: pre !important; text-align: center;">Sr no. </th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance</th>
                                         <th style="white-space: pre !important;text-align: center;">Department</th>
                                         <th style="white-space: pre !important;text-align: center;">Designation</th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance Date</th>
                                        <th style="white-space: pre !important;text-align: center;">Name</th>
                                        <th style="white-space: pre !important;text-align: center;">Contact </th>
                                        <th style="white-space: pre !important;text-align: center;">Email </th>
                                      
                   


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
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script>

var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';
var standard ='';
var section='';
var attendance_date='';
var attendance_todate='';
var attendance_value='';
  
  const ListSelect = document.getElementById('dropdown');
  $(document).ready(function() {
      

     
        
          $("#GetData").click(function() {
            affiliate_id = $("#affiliate_id").val();
           standard= $("#standard").val();
            section= $("#section").val();
            attendance_date= $("#attendance_date").val();
            attendance_todate= $("#attendance_todate").val();
            attendance_value= $("#attendance_value").val();
            
         
           
         fetchData(currentPage,'', standard,section,attendance_date,attendance_todate,attendance_value);
      
    });
    
       $("#Resetfilter").click(function() {
    $("#standard").val('Select');
    $("#section").val('Select');
    $("#attendance_date").val('');
    $("#attendance_todate").val('');
    $("#attendance_value").val('Sekect');
    
    searchKeyword = '';
    standard = '';
    section = '';
    attendance_date = '';
    attendance_todate = '';
    attendance_value = '';
    
    fetchData(currentPage);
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
      
     var newValue= $('#edit_list_id').val();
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

    
    
     function fetchData(page,keyword = '',standard = '',section = '',attendance_date='',attendance_todate='',attendance_value='') {
         
         var affiliate_id= $('#affiliate_id').val();
    
        var formData = new FormData();
        formData.append('affiliate_id', affiliate_id);
        
    
        formData.append('page', page);
        formData.append('size', pageSize);
        formData.append('searchkeyword', keyword);
        formData.append('standard', standard);
        formData.append('section', section);
        formData.append('attendance_date', attendance_date);
        formData.append('attendance_todate', attendance_todate);
        formData.append('attendance_value', attendance_value);

        $.ajax({
            type: "POST",
            url: "{{url('employee_list_for_attendance_details')}}",
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            encode: true,
            success: function(data) {
                
                var result = data.data;
                var totalRecords = data.total;
            
                $("#total_result").text(totalRecords);
             
                tbody.empty();
                result.forEach(function(data, index) {
     

                let roll_no = data.roll_no || '-';
                let admission_no = data.admission_no || '-';
                let standard = data.standard || '-';
                let section = data.section || '-';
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
                        <td class="text-center">${index +1}</td>
                <td class="text-center">
                         ${attendance}
                        </td>
                        <td class="text-center" style="white-space:nowrap;">${data.department ?? ''}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.designation ?? ''}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.attendance_date}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.first_name} ${data.last_name}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.emergency_contact ?? ''}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.email ?? ''}</td>
                    </tr>
                `);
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

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
            data_name: "employee_attendance_all_list",
            standard: standard,
            section: section, 
            attendance_date: attendance_date, 
            attendance_todate: attendance_todate, 
            attendance_value: attendance_value, 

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
                formData.append('file', blob, 'employee_attendance.xlsx');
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
                            downloadLink.download = 'employee_attendance.xlsx';  // File name for download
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
     
     saveAs(blob, 'employee_attendance.xlsx');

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