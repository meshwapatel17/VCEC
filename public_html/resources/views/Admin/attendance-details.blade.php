@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();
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
                  
          <div class="row" >
              
         
              <div class="col-md-4 mb-2">
                  @if($adminlogin->id == '2977') 
                  <label  style="font-weight: 600;color: black;">Course</label>
                  @else
                  <label  style="font-weight: 600;color: black;">Class</label>
                  @endif
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
 </select>
                 
              </div>
              <div class="col-md-4 mb-2">
                  @if($adminlogin->id == '2977') 
                  <label   style="font-weight: 600;color: black;">Batch</label>
                  @else
                  <label   style="font-weight: 600;color: black;">Section</label>
                  @endif
                    <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>
              </div>
                <div class="col-md-4">
                  <label   style="font-weight: 600;color: black;">From Date</label>
                  <input type="date"  class="form-control" id="from_attendance_date"   />
              </div>
              
              <div class="col-md-4 mb-2">
                  <label   style="font-weight: 600;color: black;">To Date</label>
                  <input type="date"  class="form-control" id="attendance_date"   />
              </div>
            
                            <div class="col-md-4">
                  <label   style="font-weight: 600;color: black;">Status</label>
                    <select class="form-select" aria-label="Default select example" id="attendance_value">
<option selected disabled>Select</option>
 
  <option value="Present">Present</option>
  <option value="Absent">Absent</option>
  <option value="Late">Late</option>
  <option value="Leave">Leave</option>
  <option value="Holiday">Holiday</option>


</select>
              </div>
              <div class="col-md-4">
                  <div class="d-flex align-items-center" style="margin-top: 21px;"> 
                  <button type="button" class="btn btn-primary me-2" id="GetData">Search</button>
                  <button type="button" class="btn btn-danger me-3" id="Resetfilter">Reset</button>
                  <a href="javascript:void(0);" style="" class="me-2" id="exportButtonExcel" title="Download Attendance Excel Report"><img class="" width="35" height="35" src="https://img.icons8.com/color/35/export-excel.png" alt="ms-excel"/></a>
                  <a href="javascript:void(0);" style="" class="" id="exportButtonPdf" title="Download Attendance PDF Report"><img class="" width="35" height="35" src="https://img.icons8.com/color/35/pdf.png" alt="pdf"/></a>
                </div>
                  </div>
                  
  
              
          </div>
</div>
</div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4 mt-2">
          <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
            <h3 class="mt-2 d-flex align-items-center mb-0">
              <b style="font-size:18px;" >Total Attendance</b>&ensp;<span style="font-size: 15px;">( <span id="total_result"></span> )</span>&ensp;<input type="text" class="form-control search_contact me-2" style="width:250px;" placeholder="Search Contact / Name" />
            </h3>
          </div>
          <div class="card-body">

            <div class="table-responsive">
              <table class="table table-bordered" id="mystudentTable" width="100%" cellspacing="0">
                <thead>
                  <tr>

                                          <th style=" white-space: pre !important; text-align: center;">Sr no. </th>
                                         <th style="white-space: pre !important;text-align: center;">Delete</th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance</th>
                                         <th style="white-space: pre !important;text-align: center;">Roll No.</th>
                                         <th style="white-space: pre !important;text-align: center;">Admission No</th>
                                         <th style="white-space: pre !important;text-align: center;">Attendance Date</th>
                                          @if($adminlogin->id == '2834')
                                        <th style="white-space: pre !important;text-align: center;">First Name</th>
                                        <th style="white-space: pre !important;text-align: center;">Last Name</th>
                                        @else
                                          <th style="white-space: pre !important;text-align: center;"> Name</th>

                                        
                                        @endif
                                           <th style="white-space: pre !important;text-align: center;">Father Name</th>
                                          @if($adminlogin->id == '2834')
                                         <th style="white-space: pre !important;text-align: center;">Marked By</th>
                                         @endif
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
                                    <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>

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
        
        
             
              <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>


<script>
    
    var pageSize = 25;
var currentPage = 1;
var tbody = $('#mystudentTable tbody');
var searchKeyword = '';
var standard = '';
var section = '';
var attendance_date = '';
var from_attendance_date = '';
var attendance_value = '';

$(document).ready(function() {
    $("#GetData").click(function() {
        standard = $("#standard").val();
        section = $("#section").val();
        attendance_date = $("#attendance_date").val();
        from_attendance_date = $("#from_attendance_date").val();
        attendance_value = $("#attendance_value").val();
        fetchData(1, searchKeyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        
    });
    $("#Resetfilter").click(function() {
    $("#standard").val('Select');
    $("#section").val('Select');
    $("#attendance_date").val('');
    $("#from_attendance_date").val('');
    $("#attendance_value").val('Sekect');
    
    searchKeyword = '';
    standard = '';
    section = '';
    attendance_date = '';
    from_attendance_date = '';
    attendance_value = '';
    
    fetchData(currentPage);
    });


    $('.search_contact').keyup(function() {
        searchKeyword = $(this).val();
        if (searchKeyword.length >= 3 || searchKeyword.length === 0) {
            fetchData(1, searchKeyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        }
    });

    fetchData(currentPage);
});

function fetchData(page, keyword = '', standard = '', section = '', attendance_date = '', from_attendance_date = '', attendance_value = '') {
    var affiliate_id = $('#affiliate_id').val();

    var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('page', page);
    formData.append('size', pageSize);
    formData.append('searchkeyword', keyword);
    formData.append('standard', standard);
    formData.append('section', section);
    formData.append('to_attendance_date', attendance_date);
    formData.append('from_attendance_date', from_attendance_date);
    formData.append('attendance_value', attendance_value);

    $.ajax({
        type: "POST",
        url: "{{url('student_list_for_attendance_details')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            tbody.empty();

            var result = response.data;
            console.log(result);
            var totalRecords = response.total;
            var per_page = response.per_page;
            var start_serial_number = (page - 1) * pageSize;

            var affiliate_id = $('#affiliate_id').val();
            
            
            
           

            $("#total_result").text(totalRecords);

            result.forEach(function(data, index) {
                let roll_no = data.roll_no || '-';
                let admission_no = data.admission_no || '-';
                let std = data.standard || '-';
                let sec = data.section || '-';
                let attendance = '';
                let show_teacher_name =''; 
                let show_lname =''; 
                 if(affiliate_id == '2834'){
                
                show_teacher_name =`<td class="text-center" style="white-space:nowrap;">${data.teacher_name || '-'}</td>`;
                show_lname =`<td class="text-center" style="white-space:nowrap;">${data.l_name || '-'}</td>`;
            }
                
                if (data.attendance_value === 'Present') attendance = '<span class="badge bg-success">Present</span>';
                else if (data.attendance_value === 'Absent') attendance = '<span class="badge bg-danger">Absent</span>';
                else if (data.attendance_value === 'Late') attendance = '<span class="badge bg-warning">Late</span>';
                else if (data.attendance_value === 'Leave') attendance = '<span class="badge bg-info">Leave</span>';
                else if (data.attendance_value === 'Holiday') attendance = '<span class="badge bg-secondary">Holiday</span>';
                else attendance = '<span class="badge bg-dark">Not Marked</span>';

                tbody.append(`
                    <tr>
                        <td>${start_serial_number + index + 1}</td>


                        <td class="text-center">
                        
<a href="javascript:void(0);" 
   class=" delete_attendance" 
   data-id="${data.id}">
   <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/trash--v1.png" alt="trash--v1"/>
</a>                        
                        </td>
                        <td class="text-center">${attendance}</td>
                        <td class="text-center" style="white-space:nowrap;">${roll_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${admission_no}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.attendance_date}</td>
                        <td class="text-center" style="white-space:nowrap;">${data.name}</td>
                          ${show_lname}
                            <td class="text-center" style="white-space:nowrap;">${data.father_name}</td>
                         ${show_teacher_name}
                        <td class="text-center" style="white-space:nowrap;">${std}</td>
                        <td class="text-center" style="white-space:nowrap;">${sec}</td>
                    </tr>
                `);
            });

            currentPage = page;
            updatePagination(page, totalRecords, keyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        },
        error: function(err) {
            console.error(err);
        }
    });
}

$(document).on('click', '.delete_attendance', function () {

    let id = $(this).data('id');

    swal({
        title: "Are you sure?",
        text: "This attendance will be deleted permanently!",
        icon: "warning",
        buttons: ["Cancel", "Yes, Delete"],
        dangerMode: true,
    })
    .then((willDelete) => {

        if (willDelete) {

            $.ajax({
                url: "{{ url('delete_student_attendance') }}",
                type: "POST",
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },

                success: function (res) {


fetchData(currentPage, searchKeyword, standard, section, attendance_date, from_attendance_date, attendance_value);

                    swal("Deleted!", "Attendance deleted successfully.", "success")
                    .then(() => {
                    });

                },

                error: function () {
                    swal("Error!", "Something went wrong.", "error");
                }
            });

        }

    });
});

function updatePagination(currentPage, totalRecords, keyword, standard, section, attendance_date, from_attendance_date, attendance_value) {
    var totalPages = Math.ceil(totalRecords / pageSize);
    var container = $('#pagination');
    container.empty();

    if (totalPages <= 1) {
        $('#page-info').text(`Page 1 of 1`);
        $('#prev').prop('disabled', true);
        $('#next').prop('disabled', true);
        return;
    }

    function createPageItem(i) {
        var li = $('<li>').addClass('page-item').toggleClass('active', i === currentPage);
        var a = $('<a>').addClass('page-link').attr('href', '#').text(i).click(function(e) {
            e.preventDefault();
            fetchData(i, keyword, standard, section, attendance_date, from_attendance_date, attendance_value);
        });
        li.append(a);
        return li;
    }

    if (totalPages <= 8) {
        for (let i = 1; i <= totalPages; i++) {
            container.append(createPageItem(i));
        }
    } else {
        for (let i = 1; i <= 4; i++) {
            container.append(createPageItem(i));
        }
        var ellipsis = $('<li>').addClass('page-item disabled').append($('<span>').addClass('page-link').text('...'));
        container.append(ellipsis);
        for (let i = totalPages - 1; i <= totalPages; i++) {
            container.append(createPageItem(i));
        }
    }

    $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
    $('#prev').prop('disabled', currentPage <= 1);
    $('#next').prop('disabled', currentPage >= totalPages);

    // Update prev/next handlers if using buttons outside ul, otherwise integrate in pagination below
}




// Helper to clean and format data for both Excel and PDF export
function formatAttendanceExportRows(rawItems) {
    return rawItems.map(function(item, idx) {
        return {
            "Sr No.": idx + 1,
            "Attendance Status": item.attendance_value || 'Not Marked',
            "Attendance Date": item.attendance_date || '-',
            "Student Name": item.name || '-',
            "Class": item.standard || '-',
            "Section": item.section || '-'
        };
    });
}

// EXCEL EXPORT
$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    var btn = $(this);

    swal({
        title: "Generating Excel...",
        text: "Please wait while your attendance report is being prepared.",
        buttons: false,
        closeOnClickOutside: false,
        closeOnEsc: false
    });

    $.ajax({
        url: "{{url('partner/seprate_student_attendance_all_list')}}",
        type: 'GET',
        dataType: 'json', 
        data: {
            affiliate_id: affiliate_id,
            standard: standard,
            section: section, 
            to_attendance_date: attendance_date, 
            from_attendance_date: from_attendance_date, 
            attendance_value: attendance_value, 
            searchkeyword: searchKeyword
        },
        success: function(result) {
            swal.close();

            if (!result.data || result.data.length === 0) {
                swal("No Records", "No attendance records found for the selected filters.", "warning");
                return;
            }

            var cleanedData = formatAttendanceExportRows(result.data);
            var workbook = XLSX.utils.book_new();
            var worksheet = XLSX.utils.json_to_sheet(cleanedData);

            // Set column widths
            worksheet['!cols'] = [
                { wch: 8 },  // Sr No
                { wch: 18 }, // Attendance Status
                { wch: 16 }, // Attendance Date
                { wch: 25 }, // Student Name
                { wch: 14 }, // Class
                { wch: 12 }  // Section
            ];

            XLSX.utils.book_append_sheet(workbook, worksheet, 'Attendance Report');
            var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

            var isAndroid = /Android/i.test(navigator.userAgent);
            var fileName = 'Attendance_Report_' + (new Date().toISOString().slice(0, 10)) + '.xlsx';

            if (isAndroid) {
                var formData = new FormData();
                formData.append('file', blob, fileName);
                formData.append('affiliate_id', affiliate_id);

                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.data) {
                            var downloadLink = document.createElement('a');
                            downloadLink.href = response.data;
                            downloadLink.download = fileName;
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);
                        } else {
                            saveAs(blob, fileName);
                        }
                    },
                    error: function() {
                        saveAs(blob, fileName);
                    }
                });
            } else {
                saveAs(blob, fileName);
            }
        },
        error: function() {
            swal.close();
            swal("Error", "Failed to generate Excel report. Please try again.", "error");
        }
    });
});

// PDF EXPORT
$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();

    swal({
        title: "Generating PDF...",
        text: "Please wait while your attendance PDF report is being created.",
        buttons: false,
        closeOnClickOutside: false,
        closeOnEsc: false
    });

    $.ajax({
        url: "{{url('partner/seprate_student_attendance_all_list')}}",
        type: 'GET',
        dataType: 'json', 
        data: {
            affiliate_id: affiliate_id,
            standard: standard,
            section: section, 
            to_attendance_date: attendance_date, 
            from_attendance_date: from_attendance_date, 
            attendance_value: attendance_value, 
            searchkeyword: searchKeyword
        },
        success: function(result) {
            swal.close();

            if (!result.data || result.data.length === 0) {
                swal("No Records", "No attendance records found for the selected filters.", "warning");
                return;
            }

            var cleanedData = formatAttendanceExportRows(result.data);
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('l', 'mm', 'a4'); // Landscape A4

            // Institute Title & Header
            var instituteName = "{{ $adminlogin->business_name ?? 'ASCENT INSTITUTE' }}";
            doc.setFontSize(16);
            doc.setTextColor(40, 50, 70);
            doc.text(instituteName, 14, 14);

            doc.setFontSize(11);
            doc.setTextColor(100, 110, 130);
            doc.text("Student Attendance Report (Absent / Present Details)", 14, 21);

            // Filter summary info
            var filterInfo = [];
            if (from_attendance_date && attendance_date) {
                filterInfo.push("Date: " + from_attendance_date + " to " + attendance_date);
            } else if (from_attendance_date) {
                filterInfo.push("Date: " + from_attendance_date);
            } else if (attendance_date) {
                filterInfo.push("Date: " + attendance_date);
            }
            if (standard && standard !== 'Select') filterInfo.push("Class: " + standard);
            if (section && section !== 'Select') filterInfo.push("Section: " + section);
            if (attendance_value && attendance_value !== 'Select') filterInfo.push("Status: " + attendance_value);
            filterInfo.push("Total: " + cleanedData.length + " records");

            doc.setFontSize(9);
            doc.setTextColor(120, 130, 145);
            doc.text(filterInfo.join("  |  "), 14, 27);

            // Table Columns
            var headers = [
                "Sr No.",
                "Status",
                "Attendance Date",
                "Student Name",
                "Class",
                "Section"
            ];

            var bodyRows = cleanedData.map(function(row) {
                return [
                    row["Sr No."],
                    row["Attendance Status"],
                    row["Attendance Date"],
                    row["Student Name"],
                    row["Class"],
                    row["Section"]
                ];
            });

            doc.autoTable({
                head: [headers],
                body: bodyRows,
                startY: 31,
                theme: 'striped',
                styles: {
                    fontSize: 8,
                    cellPadding: 2,
                    overflow: 'linebreak',
                    valign: 'middle'
                },
                headStyles: {
                    fillColor: [105, 108, 255], // Theme primary purple
                    textColor: [255, 255, 255],
                    fontStyle: 'bold',
                    fontSize: 8.5
                },
                alternateRowStyles: {
                    fillColor: [248, 249, 255]
                },
                didParseCell: function(data) {
                    // Color code attendance status
                    if (data.section === 'body' && data.column.index === 1) {
                        var val = String(data.cell.raw).toLowerCase();
                        if (val.indexOf('present') !== -1) {
                            data.cell.styles.textColor = [40, 167, 69];
                            data.cell.styles.fontStyle = 'bold';
                        } else if (val.indexOf('absent') !== -1) {
                            data.cell.styles.textColor = [220, 53, 69];
                            data.cell.styles.fontStyle = 'bold';
                        } else if (val.indexOf('late') !== -1) {
                            data.cell.styles.textColor = [255, 171, 0];
                            data.cell.styles.fontStyle = 'bold';
                        } else if (val.indexOf('leave') !== -1) {
                            data.cell.styles.textColor = [3, 195, 236];
                            data.cell.styles.fontStyle = 'bold';
                        }
                    }
                },
                didDrawPage: function(data) {
                    // Page footer
                    var str = "Page " + doc.internal.getNumberOfPages();
                    doc.setFontSize(8);
                    doc.setTextColor(150, 150, 150);
                    var pageSize = doc.internal.pageSize;
                    var pageHeight = pageSize.height ? pageSize.height : pageSize.getHeight();
                    doc.text(str, data.settings.margin.left, pageHeight - 8);
                    doc.text("Generated on: " + new Date().toLocaleString(), pageSize.width - data.settings.margin.right - 55, pageHeight - 8);
                },
                margin: { top: 12, left: 14, right: 14, bottom: 12 }
            });

            var isAndroid = /Android/i.test(navigator.userAgent);
            var pdfFileName = 'Attendance_Report_' + (new Date().toISOString().slice(0, 10)) + '.pdf';

            if (isAndroid) {
                var pdfBlob = doc.output('blob');
                saveAs(pdfBlob, pdfFileName);
            } else {
                doc.save(pdfFileName);
            }
        },
        error: function() {
            swal.close();
            swal("Error", "Failed to generate PDF report. Please try again.", "error");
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