@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)
@extends('Admin.student.master') 
@section('testcontent')
@php 


$plan = DB::table('app_program_premuim')->where('affiliate_id',$studentlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($studentlogin->name, 0, 1));


$student_class = DB::table('app_program_student_class')->where('affiliate_id',$studentlogin->affiliate_id)->get();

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
   }
</style>


    <input type="hidden" id="student_id"  value="{{$studentlogin->id}}"  />

   <div class="layout-page">
          <!-- Navbar -->
         
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body> 
    <section class="main" style="">
      <!-- Begin Page Content -->

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
                               <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                           
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Class</label>
<select class="form-control"  id="income_head_search" aria-label="Default select example">
                               <option selected disabled>Select</option>
                                  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
                               
                               </select>
              </div>
                                     


                                         <div class="col-lg-4 mt-2">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4 mt-2">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         
                                      
                                         

                                         <div class="col-lg-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>

          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Batches </b>

            </h3>
            <div class="row">
                <div class="col-lg-6">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                <!--<div class="col-lg-6">-->
                <!--                         <a href="javascript:void(0);" style="  width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>-->
                <!--                            <a href="javascript:void(0);" class="mt-5" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>-->

                <!--</div>-->
            </div>
                                             

          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
             
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>View Attendance</th>
                    <th>Batch Name</th>
                    <th>Class</th>
                    <th>Date</th>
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
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$studentlogin->affiliate_id ?? ''}}">
                    <div class="row">
                     
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Class</label>
                        <input class="form-control" type="text"  id="standard" readonly required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Batch Name</label>
                        <input class="form-control" type="text" name="batch_name" id="batch_name" required />
                        <span class="Error"></span>
                      </div>
                   
                    
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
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
              <div class="modal-body"> @csrf <input type="hidden" name="id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$studentlogin->affiliate_id}}" />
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
            const { jsPDF } = window.jspdf;

     let currentPage = 1;
    $(document).ready(function() {
   
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_income_api(currentPage, searchKeyword);
        } else {
            view_income_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        var income_head_search = $('#income_head_search').val();
        var fromDate = $('#enquiryFromDate').val();
        var toDate = $('#enquiryToDate').val();
        var call_type = $('#call_type').val();
        var searchKeyword = $('.search_data').val();
    

        view_income_api(currentPage, searchKeyword, income_head_search, fromDate, toDate);
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#income_head_search').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_income_api(currentPage);
    });

    view_income_api(); // Initial load

  
});
  function view_income_api(page = 1, search = '', income_head_search = '', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var student_id = $("#student_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_student_batch_api2') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                student_id: student_id,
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

                tbody.empty();
                pagination.empty();

                const dayNames = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
                const dayLabels = { monday:'Mon', tuesday:'Tue', wednesday:'Wed', thursday:'Thu', friday:'Fri', saturday:'Sat', sunday:'Sun' };
                const dayColors = { monday:'#696cff', tuesday:'#03c3ec', wednesday:'#ffab00', thursday:'#71dd37', friday:'#ff3e1d', saturday:'#8592a3', sunday:'#e91e63' };

                let today = new Date().toISOString().split('T')[0];

                // Update table header to show all batch details
                $('#myTable_enq thead tr').html(` 
                    <th style="width:40px; text-align:center;">#</th>
                    <th style="min-width:160px;">Batch Name</th>
                    <th style="min-width:110px;">Class & Section</th>
                    <th style="min-width:110px;">Topic & Room</th>
                    <th style="min-width:140px;">Assigned Faculty</th>
                    <th style="min-width:130px;">From → To Date</th>
                    <th style="min-width:240px;">Weekly Timetable</th>
                    <th style="min-width:130px; text-align:center;">Attendance</th>
                `);

                if (!result || result.length === 0) {
                    tbody.html('<tr><td colspan="8" class="text-center text-muted py-4"><i class="bx bx-calendar-x fs-1"></i><p class="mt-2 mb-0">No assigned batches found.</p></td></tr>');
                    return;
                }

                $.each(result, function(key, data) {
                    // Parse schedule JSON
                    let schedule = {};
                    try { 
                        schedule = data.schedule ? JSON.parse(data.schedule) : (data.week_schedule ? JSON.parse(data.week_schedule) : {}); 
                    } catch(e) {}

                    let dayPills = '';
                    let activeDaysCount = 0;
                    dayNames.forEach(function(day) {
                        let info = schedule[day];
                        if (info && (info.enabled || info.enabled == '1')) {
                            activeDaysCount++;
                            let fmt = function(t) {
                                if(!t) return '';
                                let parts = t.split(':');
                                let h = parseInt(parts[0]);
                                let m = parts[1];
                                let ampm = h >= 12 ? 'PM' : 'AM';
                                return ((h % 12) || 12) + ':' + m + ' ' + ampm;
                            };
                            dayPills += `<span class="badge me-1 mb-1 shadow-sm" style="background:${dayColors[day]}; font-size:11px; font-weight:600; padding:5px 8px; border-radius:6px; color:#fff;">
                                ${dayLabels[day]} <span style="opacity:0.9; font-weight:400;">(${fmt(info.start)}–${fmt(info.end)})</span>
                            </span>`;
                        }
                    });
                    if (activeDaysCount === 0) {
                        dayPills = '<span class="badge bg-light text-secondary">No Schedule Set</span>';
                    }

                    let statusBadge = (data.to_date && data.to_date < today)
                        ? '<span class="badge bg-danger ms-1" style="font-size:11px;">Ended</span>'
                        : (data.from_date && data.from_date > today)
                            ? '<span class="badge bg-info ms-1" style="font-size:11px;">Upcoming</span>'
                            : '<span class="badge bg-success ms-1" style="font-size:11px;">Active</span>';

                    let className = data.class_name || data.standard || '-';
                    let sectionName = data.section_name || data.section || '-';
                    let teacherName = data.teacher_name || data.teacher || 'Faculty Not Assigned';
                    let topicName = data.topic || '-';
                    let classroomName = data.classroom || '-';

                    let row = `
                        <tr style="vertical-align:middle;">
                            <td class="text-center fw-bold text-muted">${key + 1}</td>
                            <td>
                                <span style="font-size:15px; font-weight:700; color:#1a1d42;">${data.batch_name || '-'}</span><br>
                                ${statusBadge}
                            </td>
                            <td>
                                <span class="badge bg-primary text-white mb-1" style="font-size:12px;">${className}</span><br>
                                <span class="badge bg-secondary text-white" style="font-size:11px;">${sectionName}</span>
                            </td>
                            <td>
                                <strong class="text-dark" style="font-size:13px;">${topicName}</strong><br>
                                <span class="text-muted small"><i class="bx bx-building-house me-1"></i>${classroomName}</span>
                            </td>
                            <td>
                                <span class="badge bg-info text-white" style="font-size:12px; padding:6px 10px; font-weight:600;">
                                    <i class="bx bx-user me-1"></i>${teacherName}
                                </span>
                            </td>
                            <td style="white-space:nowrap; font-size:12px; font-weight:500;">
                                <span class="text-primary">📅 ${data.from_date || '-'}</span><br>
                                <span class="text-danger">→ ${data.to_date || '-'}</span>
                            </td>
                            <td style="min-width:240px;">${dayPills}</td>
                            <td class="text-center" style="white-space:nowrap;">
                                <a href="{{ url('student/') }}/${data.id}/view/batch2/attendance" class="btn btn-sm btn-primary fw-semibold shadow-sm" style="font-size:12px; padding:6px 12px;">
                                    <i class="bx bx-calendar-check me-1"></i>View Attendance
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
                                <a class="page-link" href="javascript:void(0);" onclick="view_income_api(${i})">${i}</a>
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
                
                // Edit 
               $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
      
      
        $('#id').val(id);
        $('#standard').val($(this).attr("data-standard"));
        $('#batch_name').val($(this).attr("data-batch_name"));
       
        $('#edit_modal').modal('show');
      });
      
                $('.assign_btn').on('click', function(e) {
                    
                var batch_id = $(this).attr("data-batch_id");
                
                
                $('#batch_id').val(batch_id);
                

                $('#AssignStudentModal').modal('show');
                });


            }
        });
    }
  
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_batches')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Batch  Added  Successfully", "", "success");
           $('#add_form')[0].reset();

            view_income_api(currentPage);
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
     
      // Delete Yes 
      $('#delete_yes').submit(function(e) {
        $("#remove").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_batches')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#deleteModal').modal('hide');
            swal("Data Deleted  Successfully", "", "success");
            view_income_api(currentPage);
            $("#remove").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not deleted ", "error");
            $("#remove").prop('disabled', false);
          }
        });
      });
      // Update Call Logs
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_batches')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Details  Updated  Successfully", "", "success");
            view_income_api(currentPage);
            
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_contact").prop('disabled', false);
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
             data_name: "income_list",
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
                saveAs(blob, 'income.xlsx');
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
            data_name: "income_list",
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
                doc.save('income.pdf');
            }
        }
    });
});




        $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
        
 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
    </script>
  </body>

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
window.location = "{{ url('student/login')}}";
</script> @endif