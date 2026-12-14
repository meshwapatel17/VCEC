@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 

$student_class = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

$income_head = DB::table('app_program_income_head')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$incomes = DB::table('app_program_incomes')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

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

 <div class="layout-page">
          <!-- Navbar -->

       

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body>
   
   <input type="hidden" id="affiliate_id"  value="{{$teacherlogin->affiliate_id}}"   />
   <input type="hidden" id="batch_id"  value="{{$batch_detail->id}}"   />

    <section class="main" style="">
      <!-- Begin Page Content -->
      <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;"> Batch Detail </b>
            </h3>
            <div class="card-body">
              <div class="contact_form">
                  <div class="row">
                   
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Batch Name</label>
                      <input class="form-control" type="text" value="{{$batch_detail->batch_name}}" readonly />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Class </label>
                      <input class="form-control" type="text" value="{{$batch_detail->standard}}" readonly />
                      <span class="Error"></span>
                    </div>
                  
                 
                 
                  
                  </div>
              
              </div>
            </div>
          </div>
        </div>
<hr>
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
                                     


                                       

                                         </div>
                                         
                                      
                                         

                                         <div class="col-lg-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                     
                                    <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Student List</b>

            </h3>
            <div class="row">
                <div class="col-lg-6">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                
                 <div class="col-lg-6">

                <a href="javascript:void(0);" class=" btn btn-info attendaance_btn mb-2">Mark Attendance </a>


                </div>
               
             
               
               
            </div>
                                             

          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
              
                <thead>
                  <tr>
                    <th>Sr no.</th>
                     <th style=" text-align: center;">
                    <input type="checkbox" id="selectAll" title="Select All" style=" width: 18px;height: 18px;">
                    </th>
                    <th>Student Name</th>
                    <th>Class</th>
                    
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
      <!-- /.container-fluid -->
      <!--Edit Modal-->
      
      <div class="modal fade" id="AttendanceModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h5 class="modal-title" id="staticBackdropLabel">Attendance Modal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
     
         <div class="modal-body text-center">
          <div class="form-label mt-2" style=" border-radius: 7px;
    border: 1px solid #ebebeb;
    padding: 13px;">
   <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="Present" checked>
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
   
    <input type="date" class="form-control" id="attendance_date" />
</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="getSelectedCheckboxes()">Mark</button>
      </div>
    </div>
  </div>
</div>

      <!--Edit Modal-->
      <!--Delete Modal-->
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
        var batch_id = $("#batch_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/student_for_batch2_attendance') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                batch_id: batch_id,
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
                console.log(result);

                tbody.empty();

                $.each(response.data, function(key, data) {
                    



                let row = `
                    <tr>
                        <td>${key + 1}</td>
                         <td class="text-center"><input type="checkbox" style="width: 18px;height: 18px;" class="common_selector" value="${data.id}"></td>
                        <td style="white-space:nowrap;" >${data.name}</td>
                        <td>${data.standard}</td>
                     
                    </tr>
                `;
                tbody.append(row);
            });






                
                
                // Select 
                            var selectAllCheckbox = document.getElementById('selectAll');

                   var checkboxes = document.querySelectorAll('.common_selector');
            if (selectAllCheckbox) {
                // Remove existing event listeners by cloning
                var newSelectAll = selectAllCheckbox.cloneNode(true);
                selectAllCheckbox.parentNode.replaceChild(newSelectAll, selectAllCheckbox);
                selectAllCheckbox = newSelectAll;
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
            }
           
                
                // Select 
               // Delete
                $('.delete').on('click', function(e) {
        var id = $(this).attr("data-id");
        $('#deleted_id').val(id);
        $('#deleteModal').modal('show');
      });
                
                // Edit 
               $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var income_head = $(this).attr("data-income_head");
        var name = $(this).attr("data-name");
        var amount = $(this).attr("data-amount");
        var date = $(this).attr("data-date");
        var documents = $(this).attr("data-document");
        var description = $(this).attr("data-description");
        var invoice_no = $(this).attr("data-invoice_no");
        $('#id').val(id);
        $('#income_head').val(income_head);
        $('#description').val(description);
        $('#amount').val(amount);
        $('#date').val(date);
        $('#invoice_no').val(invoice_no);
        $('#name').val(name);
        $('#document').attr('src', documents);
        $('#edit_modal').modal('show');
      });

            }
        });
    }
    
    
    // 
    
    $('.attendaance_btn').on('click', function() {
    $("#AttendanceModal").modal("show");
    // Set default attendance to "Present"
});


// Get Check Box 

function getSelectedCheckboxes() {
    const selectedRadio = document.querySelector('input[name="inlineRadioOptions"]:checked');
    const attendance_date = $('#attendance_date').val();
    let attendance_value = '';
  
    if (selectedRadio) {
        attendance_value = selectedRadio.value;
    } else {
        swal("Please Select any one option", "", "error");
        return;
    }
  
    if (!attendance_date) {
        swal("Please Select Date", "", "error");
        return;
    }
   
    var checkboxes = document.querySelectorAll('.common_selector');
    var student_ids = [];
    checkboxes.forEach(function (checkbox) {
        if (checkbox.checked) {
            student_ids.push(checkbox.value);
        }
    });
   
    if (student_ids.length === 0) {
        swal("Please select at least one student", "", "error");
        return;
    }
    
    var affiliate_id = $('#affiliate_id').val();
    var batch_id = $('#batch_id').val();
    var formData = new FormData();
   
    formData.append('attendance_value', attendance_value);
    formData.append('student_ids', student_ids);
    formData.append('attendance_date', attendance_date);
    formData.append('affiliate_id', affiliate_id);
    formData.append('batch_id', batch_id);
   
    $.ajax({
        type: "POST",
        url: "{{url('submit_batch_attendance')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(data) {
            $("#AttendanceModal").modal("hide");
            swal("Mark Attendance Successfully", "", "success");
            fetchData(currentPage, searchKeyword, standard, section, category);
        },
        error: function(errResponse) {
            $("#btn_submit").prop('disabled', false);
            $(".spinner-border-sm").css("display", "none");
        }
    });
}

// Get Check Box 
  
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_incomes')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Income  Added  Successfully", "", "success");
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
          url: "{{url('delete_incomes')}}",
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
          url: "{{url('edit_incomes')}}",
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
window.location = "{{ url('staff/login')}}";
</script> @endif