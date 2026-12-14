@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
$income_head = DB::table('app_program_income_head')->where('affiliate_id',$adminlogin->id)->get();
$incomes = DB::table('app_program_incomes')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();

$all_pdf = DB::table('app_program_pdf_doc')->where('affiliate_id',$adminlogin->id)->orderby('id','DESC')->get();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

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

      
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body>
 
    <section class="main" style="">
      <!-- Begin Page Content -->
      <div class="card shadow mb-2">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 25px;">
              <b style="font-size:18px;"> Add PDF</b>
            </h3>
            <div class="card-body">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row">
                    
               
                    <div class="form-group mb-2 col-md-6">
                        @if($adminlogin->id == '2977') 
                      <label class="form-label">Course</label>
                      @else
                      <label class="form-label">Class</label>
                      @endif
                      <select class="form-select" aria-label="Default select example" name="standard">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach

</select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        @if($adminlogin->id == '2977') 
                      <label class="form-label">Batch</label>
                      @else
                      <label class="form-label">Section</label>
                      @endif
                    <select class="form-select" aria-label="Default select example" name="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Subject</label>
                      <input class="form-control" type="text"  name="subject" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">PDF Document</label>
                      <input class="form-control" type="file" accept="pdf/*" name="pdf_doc" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-3">
                      <label class="form-label">Date</label>
                      <input class="form-control" type="date" name="doc_date" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-9">
                      <label class="form-label">PDF Description</label>
                      <input class="form-control" type="text" name="description" required />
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

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
                              
<div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                             
              
                                                       <div class="col-lg-4 mt-2">
    @if($adminlogin->id == '2977')                                                        
<label class="form-label">Course </label>
@else
<label class="form-label">Class </label>
@endif
                                             <select class="form-select" aria-label="Default select example" id="class_type">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach

</select>

                                         </div>
                                         <div class="col-lg-4 mt-2">
    @if($adminlogin->id == '2977')                                          
<label class="form-label">Batch </label>
@else
<label class="form-label">Section </label>
@endif
                                             <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>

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
              <b style="font-size:18px;">PDF List</b>

            </h3>
            <div class="row">
                <div class="col-lg-6">
                                                                                   <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
  
                </div>
                <div class="col-lg-6">
                                         <a href="javascript:void(0);" style="  width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-5" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                </div>
            </div>
                                             

          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_pdf" width="100%" cellspacing="0">
               
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Standard</th>
                    <th>Section</th>
                    <th>Subject</th>
                 
                    <th>PDF</th>
                    <th>Date</th>

                    <th>Action</th>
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
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                       <div class="row">
                     
               
                    <div class="form-group mb-2 col-md-6">
                        @if($adminlogin->id == '2977') 
                      <label class="form-label">Batch</label>
                      @else
                      <label class="form-label">Class</label>
                      @endif
                      <select class="form-select" aria-label="Default select example" name="standard" id="standard">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach

</select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        @if($adminlogin->id == '2977') 
                      <label class="form-label">Batch</label>
                      @else
                      <label class="form-label">Section</label>
                      @endif
                    <select class="form-select" aria-label="Default select example" name="section" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>
                    </div>
                    
                       <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Subject</label>
                      <input class="form-control" type="text"  name="subject"  id="subject" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">PDF Document</label>
                      <input class="form-control" type="file" accept="pdf/*" name="pdf_doc" />
                      <span class="Error"></span>
                    </div>
                        <div class="form-group mb-2 col-md-3">
                      <label class="form-label">Date</label>
                      <input class="form-control" type="date" name="doc_date" id="doc_date" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-9">
                      <label class="form-label">PDF Description</label>
                      <input class="form-control" type="text" name="description" id="description" required />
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
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
            const { jsPDF } = window.jspdf;

     var currentPage = 1;
     var class_type ='';
     var section ='';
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
        var class_type = $('#class_type').val();
       
        var section = $('#section').val();
        var searchKeyword = $('.search_data').val();
    

        view_income_api(currentPage, searchKeyword, income_head_search, class_type, section);
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#section').val('Select');
        $('#class_type').val('Select');
        $('.search_data').val('');

        view_income_api(currentPage);
    });

    view_income_api(); // Initial load

  
});
  function view_income_api(page = 1, search = '', income_head_search = '', class_type = '', section = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_pdf_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                income_head_search: income_head_search,
                class_type: class_type,
                section: section
            },
            success: function(response) {
                var tbody = $('#myTable_pdf tbody');
                var pagination = $('#pagination');

                var result = response.data;
                currentPage = response.current_page;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

                $.each(response.data, function(key, data) {
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                        <td style="" >${data.standard ?? ''}</td>
                        <td style="" >${data.section ?? ''}</td>
                        <td style="" >${data.subject ?? ''}</td>
                        <td><a href="${data.pdf_doc}" target="_blank" > <img  src="https://img.icons8.com/ios-filled/30/link--v1.png" alt="link--v1"/> </a></td>

                         <td style="" >${data.doc_date ?? ''}</td>
                        <td class="d-flex" style="gap:5px;">
                            <a href="javascript:void(0);" data-id="${data.id}" data-doc_date="${data.doc_date}" data-subject="${data.subject}"  data-standard="${data.standard}" data-section="${data.section}" data-description="${data.description}"  class="edit">
                                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                            </a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete">
                                <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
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
        var standard = $(this).attr("data-standard");
        var section = $(this).attr("data-section");
        var description = $(this).attr("data-description");
        var subject = $(this).attr("data-subject");
        var doc_date = $(this).attr("data-doc_date");
        
        $('#id').val(id);
        $('#standard').val(standard);
        $('#description').val(description);
        $('#section').val(section);
        $('#subject').val(subject);
        $('#doc_date').val(doc_date);
        
        $('#edit_modal').modal('show');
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
          url: "{{url('add_pdf_doc')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Document  Added  Successfully", "", "success");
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
          url: "{{url('delete_pdf_doc')}}",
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
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_pdf_doc')}}",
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
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            
            affiliate_id: affiliate_id,
             data_name: "pdf_list",
               class_type: class_type,
                section: section
        },
        success: function(result) {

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
                saveAs(blob, 'pdf_list.xlsx');
            }
        }
    });
});


          
$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "pdf_list",
              class_type: class_type,
                section: section
        },
        success: function(result) {
            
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
                doc.save('pdf_list.pdf');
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
window.location = "{{ url('admin/login')}}";
</script> @endif