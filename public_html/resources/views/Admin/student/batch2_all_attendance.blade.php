@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)
@extends('Admin.student.master') 
@section('testcontent')
@php 

$student_class = DB::table('app_program_student_class')->where('affiliate_id',$student_login->affiliate_id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$student_login->affiliate_id)->get();
$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$student_login->affiliate_id)->get();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($student_login->name, 0, 1));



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
<input type="hidden" id="affiliate_id" value="{{$student_login->affiliate_id}}"/>

    <input type="hidden" id="student_id"  value="{{$student_login->id}}"  />

   <div class="layout-page">
        
          <!-- Content wrapper -->
           <div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="row ">
       
    <div class="card shadow mb-4" style="border-radius:14px; border:1px solid #e0e4f0;">
      <div class="card-header py-3" style="background: linear-gradient(135deg, #696cff, #5f61e6); color:#fff; border-radius:14px 14px 0 0;">
        <h5 class="mb-0 text-white font-weight-bold"><i class="bx bx-detail me-2"></i>Batch & Faculty Information</h5>
      </div>
      <div class="card-body p-4" style="background:#fcfdfe;">
        <div class="row g-3">
          <div class="col-md-3">
            <span class="text-muted small d-block fw-semibold">Batch Name</span>
            <span class="fw-bold text-dark fs-5">{{$batch_detail->batch_name ?? '-'}}</span>
          </div>
          <div class="col-md-3">
            <span class="text-muted small d-block fw-semibold">Class & Section</span>
            <span class="badge bg-primary fs-6 px-3 py-2">{{$batch_detail->class_name ?? $batch_detail->standard ?? '-'}}</span>
            @if(!empty($batch_detail->section_name || $batch_detail->section))
              <span class="badge bg-secondary fs-6 px-2 py-2">{{$batch_detail->section_name ?? $batch_detail->section}}</span>
            @endif
          </div>
          <div class="col-md-3">
            <span class="text-muted small d-block fw-semibold">Assigned Faculty / Teacher</span>
            <span class="badge bg-info text-white fs-6 px-3 py-2"><i class="bx bx-user me-1"></i>{{$batch_detail->teacher_name ?? 'Faculty Not Assigned'}}</span>
          </div>
          <div class="col-md-3">
            <span class="text-muted small d-block fw-semibold">Topic & Room</span>
            <div class="fw-semibold text-dark fs-6">{{$batch_detail->topic ?? '-'}}</div>
            <small class="text-muted"><i class="bx bx-building-house me-1"></i>{{$batch_detail->classroom ?? 'No room set'}}</small>
          </div>
          <div class="col-md-6 mt-3">
            <span class="text-muted small d-block fw-semibold">Duration</span>
            <span class="fw-semibold text-primary"><i class="bx bx-calendar me-1"></i>From: {{$batch_detail->from_date ?? '-'}} &nbsp; → &nbsp; To: {{$batch_detail->to_date ?? '-'}}</span>
          </div>
        </div>
      </div>
    </div>
          <div class="card shadow mb-0 mt-2">
              <div class="card-header py-3">
                  
          <div class="row"  >
              
         
              <div class="col-md-2">
                  <label  style="font-weight: 600;color: black;">Class</label>
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
 </select>
                 
              </div>
           
              <div class="col-md-2">
                  <label   style="font-weight: 600;color: black;">Attendance Date</label>
                  <input type="date"  class="form-control" id="attendance_date"   />
              </div>
            <div class="col-md-2">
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
              <div class="col-md-2">
                  <button type="button" class="btn btn-primary mt-4"id="GetData" >Get Data</button>
                
                  </div>
              <div class="col-md-2">
              
                  </div>
                  
  
              
          </div>
</div>
</div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3">
            <h3 class="mt-2 d-flex">
              <b style="font-size:18px;margin-top:10px;" >Total Attendance</b>&ensp;<span style="margin-top: 14px;font-size: 15px;">( <span id="total_result"></span> )</span>&ensp;<input type="text" class="form-control search_contact me-2" style="width:50%;" placeholder="Search Contact" pattern="\d*" title="Please enter only contact" />
           
            <!--<div class="d-flex" > -->
            <!--          <a href="javascript:void(0);" style="  width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>-->
            <!--                                <a href="javascript:void(0);" class="" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>-->

            <!--    </div>-->
            </h3>
               
          </div>
          <div class="card-body">

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

                                          <th style=" white-space: pre !important; text-align: center;">Sr no. </th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance</th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance Date</th>
                                        <th style="white-space: pre !important;text-align: center;">Name</th>
                                        <th style="white-space: pre !important;text-align: center;">Class </th>

                   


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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<script>

var page = 1;
var currentPage = 1;
var pageSize = 15;
var totalRecords =0;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';
let standard ='';
let section ='';
let attendance_date ='';
let attendance_value ='';

   const { jsPDF } = window.jspdf;
  const ListSelect = document.getElementById('dropdown');
  $(document).ready(function() {
      

     
        
          $("#GetData").click(function() {
            affiliate_id = $("#affiliate_id").val();
           standard= $("#standard").val();
            section= $("#section").val();
            attendance_date= $("#attendance_date").val();
            attendance_value= $("#attendance_value").val();
            
         
           
         fetchData(currentPage,'', standard,section,attendance_date,attendance_value);
      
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



 












    
    
     function fetchData(page,keyword = '',standard = '',section = '',attendance_date='',attendance_value='') {
         
         var affiliate_id= $('#affiliate_id').val();
         var student_id= $('#student_id').val();
    
        var formData = new FormData();
        formData.append('affiliate_id', affiliate_id);
        formData.append('student_id', student_id);
        formData.append('batch_id', '{{$batch_detail->id}}');
        
    
        formData.append('page', page);
        formData.append('size', pageSize);
        formData.append('searchkeyword', keyword);
        formData.append('standard', standard);
        formData.append('section', section);
        formData.append('attendance_date', attendance_date);
        formData.append('attendance_value', attendance_value);

        $.ajax({
            type: "POST",
            url: "{{url('student_list_for_batch_attendance_details2')}}",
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
                        <td class="text-center" style="white-space:nowrap;">${data.attendance_date}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.name}</td>
                        <td class="text-center" style="white-space:nowrap;">${standard}</td>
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
             standard: standard,
             section:section,
             attendance_date:attendance_date,
             attendance_value:attendance_value,
              data_name: "all_student_attendance",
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
                saveAs(blob, 'attendance.xlsx');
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
             standard: standard,
             section:section,
             attendance_date:attendance_date,
             attendance_value:attendance_value,
              data_name: "all_student_attendance",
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
                doc.save('attendance.pdf');
            }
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