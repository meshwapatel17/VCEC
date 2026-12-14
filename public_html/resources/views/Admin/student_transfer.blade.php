    @if(Session::get('admin_login'))
    @php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp
    @extends('Admin.layouts.testmaster') 
    @section('testcontent')
    @php 

    try {
    $sources = DB::table('app_program_enquiry_source')->where('affiliate_id', $adminlogin->id ?? 1487)->orderBy('created_at', 'desc')->get();
} catch (\Exception $e) { $sources = collect(); }

try {
    $enquiry_reason = DB::table('app_program_enquiry_reason')->where('affiliate_id', $adminlogin->id ?? 1487)->orderBy('created_at', 'desc')->get();
} catch (\Exception $e) { $enquiry_reason = collect(); }

try {
    $enquiry = DB::table('app_program_enquiries')->where('affiliate_id', $adminlogin->id ?? 1487)->where('is_admission', '0')->orderBy('id', 'desc')->get();
} catch (\Exception $e) { $enquiry = collect(); }

try {
    $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id ?? 1487)->first();
} catch (\Exception $e) { $plan = null; }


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
    <input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
    <input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
    <div class="layout-page">
            <!-- Navbar -->

            <!-- / Navbar -->

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->

                <div class="container flex-grow-1 container-p-y">
    <body>
        

            <section class="main" style="">
        
            <!-- Begin Page Content -->
                        <div class="card shadow mb-4 p-2">
            <div class="row">
                        <div class="col-lg-2 p-2" style="border-right:1px solid #ebebeb;">
            
            
            <ul class="nav nav-tabs" role="tablist" style="
    display: flex;
    flex-direction: column;gap:10px;">
            <li class="nav-item" role="presentation">
            <a href="javascript:void(0);"  href="/student/category" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;" tabindex="-1">Category</a>
            </li>
            <li class="nav-item" role="presentation">
            <a href="/student/section" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;"  tabindex="-1">Section</a>
            </li>
            
            <li class="nav-item" role="presentation">
            <a href="/student/class" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;"  tabindex="-1">Class</a>
            </li>
            
            <li class="nav-item" role="presentation">
            <a href="/admission/session" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;"  tabindex="-1">Session</a>
            </li>
            <li class="nav-item" role="presentation">
            <a href="/student/location" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;"  tabindex="-1">Location</a>
            </li>
        
            <li class="nav-item" role="presentation">
            <a href="javascript:void(0);" class="nav-link" style="text-align:left;  justify-content: left;"  tabindex="-1">Transfer</a>
            </li>
        </ul>  
                                
                            
                            
                            
                            
                                </div>
                                
                                <div class="col-lg-10 p-2">

                        <!-- DataTales Example -->
                    
                            <div class="card-header py-3">
                                            <h3 class="mt-2" ><b style="font-size:18px;"> Student Transfer  (<span id="total_inq">0</span>)</b>
                                                @if(!empty($plan))
                                                                                        @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
    <a href="javascript:void(0);"   class="btn btn-primary btn-sm add" >Add New+</a> 
    @else

    @endif
                                                @else
    <a href="javascript:void(0);"   class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> 

    @endif
        
        </h3> 
                            </div>
                            <div class="card-body">
                                <div class="row d-flex mb-2">
                                    
                                        <div class="col-lg-8">
                                        <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                        </div>
                        <div class="col-lg-4">
                                        <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                                <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                    </div>
                                    
                                    </div>
                                <div class="table-responsive">
                                
                                
                    <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                        <thead>
                                            <tr>
                                            <th style="white-space: pre !important;">Sr no.</th>
                                            <th>Action</th>
                                            <th style="white-space: pre !important;">Transfer Name</th>
                                        
                                                <th style="white-space: pre !important;">Date</th>
                                                
                                    
                                            
                                        
                                        
                                
                                            
                                            
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                        
    

                                        
                                        </tbody>
                                    </table>
                                    
                                    <nav class="mt-2">
            <ul id="pagination" class="pagination" style="display: flex;
    justify-content: center;">
                <!-- Pagination links will be populated here -->
            <li class="nav-item" role="presentation">
            <a href="javascript:void(0);" class="nav-link" style="text-align:left;  justify-content: left;"  tabindex="-1">Transfer</a>
            </li>
        </ul>
        </nav>
                                </div>
                            </div>
                    
    </div>
            
            </div>
            </div>
                    <!-- /.container-fluid -->

        </section>
        
    <!--Add Modal-->
    <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
    <div class="modal-content">

                <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Transfer </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div> 

    <div class="modal-body">
    <div class="contact-cotant">

    <div class="contact_form">
    <form method="post" id="add_form">

    @csrf
    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
    <div class="form-group mb-2 col-md-12">
    <label class="form-label">Student Transfer</label>
    <input class="form-control" type="text" name="transfer"   required placeholder=" "/>
    <span class="Error"></span>
    </div>


    <div class="form-group mb-2 contact-btn pl-3">
    <button type="submit" class="btn btn-primary" id="btn_contact"  >Submit Now</button>
    </div>
    </form>
    </div>
    </div>
    </div>

    </div>
    </div>
    </div>
    <!--Add Modal -->


    <!--Edit Modal-->
    <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
    <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Transfer </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>    

    <div class="modal-body">
    <div class="contact-cotant">

    <div class="contact_form">
    <form method="post" id="edit_form">

    @csrf
    <input type="hidden" name="id" id="id" value="">
    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
    <div class="form-group mb-2 col-md-12">
    <label class="form-label">Student Transfer</label>
    <input class="form-control" type="text" name="transfer" id="transfer"  required placeholder=" "/>
    <span class="Error"></span>
    </div>


    <div class="form-group mb-2 contact-btn pl-3">
    <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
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
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record  </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div> 
        <form method="POST" id="delete_yes">
        <div class="modal-body">
            
                @csrf
                
                    <input type="hidden" name="deleted_id" id="deleted_id" value="" />
            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
            <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="remove" >Done</button>
        </div>
            </form>
        
    </div>
        </div>
    </div>

    <!--Delete Modal -->   

        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        
    
        <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

        
        <script>
        let plan = $('#plan').val();
        // Ensure jsPDF and autoTable are available in the global scope
            const { jsPDF } = window.jspdf;
        let currentPage = 1;
    $(document).ready(function() {
        var currentPage = 1;
        var currentFilter = '';

        $('.search_data').keyup(function() {
            var searchKeyword = $(this).val();
            if (searchKeyword.length >= 3) {
                currentPage = 1;
                student_transfer_api(currentPage, searchKeyword);
            } else {
                student_transfer_api(currentPage);
            }
        });

        $('#searchButton').on('click', function() {
            var source = $('#enquirySource').val();
            var fromDate = $('#enquiryFromDate').val();
            var toDate = $('#enquiryToDate').val();
            var status = $('#enquiryStatus').val();
            var searchKeyword = $('.search_data').val();
        

            student_transfer_api(currentPage, searchKeyword, source, fromDate, toDate, status);
        });

        student_transfer_api(); // Initial load

    
    });
    function student_transfer_api(page = 1, search = '', source = '', fromDate = '', toDate = '', status = '') {
            var affiliate_id = $("#affiliate_id").val();
            var search_data = search || $("#search_data").val();

            $.ajax({
                url: "{{ url('partner/student_transfer_api') }}",
                type: 'POST',
                data: {
                    affiliate_id: affiliate_id,
                    search: search_data,
                    page: page,
                    source: source,
                    from_date: fromDate,
                    to_date: toDate,
                    status: status
                },
                success: function(response) {
                    var tbody = $('#myTable_enq tbody');
                    var pagination = $('#pagination');

                    var result = response.data;
                    
                    $('#total_inq').text(response.total);
                    console.log(result);

                    tbody.empty();
                    pagination.empty();

                    result.forEach(function(data, index) {
                        let status = data.status;
                        let button_status;

                        switch (status) {
                            case "Done":
                                button_status = '<button class="btn btn-sm btn-success" style="width: -webkit-fill-available;">Done</button>';
                                break;
                            case "Active":
                                button_status = '<button class="btn btn-sm btn-warning" style="width: -webkit-fill-available;">Active</button>';
                                break;
                            case "Inactive":
                                button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Inactive</button>';
                                break;
                            default:
                                button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';
                                break;
                        }

                        

                        tbody.append(`
                            <tr>
                                <td>${index + 1 + (response.current_page ? (response.current_page - 1) * response.per_page : 0)}</td>
            <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" data-id="${data.id}" data-transfer="${data.transfer}" class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
            <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
            </td>
                                <td style="white-space: pre !important;">${data.transfer}</td>
                            
                            
                                        <td style="white-space: pre !important;">${data.created_at}</td>
                                    
                    
                        
        
                            </tr>
                        `);
                    });

                    // Pagination links
                    if (response.last_page > 1) {
                        for (let i = 1; i <= response.last_page; i++) {
                            pagination.append(`
                                <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                    <a class="page-link" href="javascript:void(0);" onclick="student_transfer_api(${i})">${i}</a>
                                </li>
                            `);
                        }
                    }
                    
                    // Edit Visitor
                
    $('.edit').on('click', function(e) {

    var id = $(this).attr("data-id");

    var transfer = $(this).attr("data-transfer");

    

        $('#id').val(id);

        $('#transfer').val(transfer);


    
        
        $('#edit_modal').modal('show');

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
            
            
    $('.add').on('click', function(e) {

    $('#add_modal').modal('show');
    });

        $('#add_form').submit(function(e){

    $("#btn_contact").prop('disabled', true);
    $(".spinner-border-sm").css("display","inline-block");


    e.preventDefault(); 

    var formData = new FormData(this);


    $.ajax({
    type: "POST",
    url: "{{url('add_transfer_student')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(data)
    {
    $('#add_modal').modal('hide');
    student_transfer_api();
    $('#add_form')[0].reset();
    swal("Category  Added  Successfully", "", "success");

    $("#btn_contact").prop('disabled', false);

    },
    error: function(errResponse) {
    swal("Somthing Went Wrong!", "Call Log not Submited", "error");
    $("#btn_contact").prop('disabled', false);


    }
    });

    });   

    
        
        
        


            


    $('#edit_form').submit(function(e){

    $("#btn_contact").prop('disabled', true);
    $(".spinner-border-sm").css("display","inline-block");


    e.preventDefault(); 

    var formData = new FormData(this);


    $.ajax({
    type: "POST",
    url: "{{url('edit_transfer_student')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(data)
    {
    $('#edit_modal').modal('hide');
    student_transfer_api();
    swal("Category  Updated  Successfully", "", "success");

    $("#btn_contact").prop('disabled', false);

    },
    error: function(errResponse) {
    swal("Somthing Went Wrong!", "", "error");
    $("#btn_contact").prop('disabled', false);


    }
    });

    }); 



    // Delete Yes 

    // Delete Yes 

        $('#delete_yes').submit(function(e){

    $("#remove").prop('disabled', true);
    $(".spinner-border-sm").css("display","inline-block");


    e.preventDefault(); 

    var formData = new FormData(this);

    $.ajax({
    type: "POST",
    url: "{{url('delete_transfer_student')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(data)
    {
    $('#deleteModal').modal('hide');
    student_transfer_api();
    $("#remove").prop('disabled', false);
    swal("Data Deleted  Successfully", "", "success");




    $("#btn_contact").prop('disabled', false);

    },
    error: function(errResponse) {
    swal("Somthing Went Wrong!", "Data not deleted ", "error");
    $("#btn_contact").prop('disabled', false);


    }
    });

    });  

    $('.all_plan_modal').on('click', function(e) {
    $('#getpremiummodal').modal('show');

    });

    $('.ifstartup').on('click', function(e) {
    
    $('#getpremiummodal').modal('show');

    });






    $('#exportButtonExcel').on('click', function() {
        var affiliate_id = $('#affiliate_id').val();

        $.ajax({
            url: "{{url('partner/export_to_excel')}}",
            type: 'GET',
            data: {
            affiliate_id: affiliate_id,
            data_name: "student_category",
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
                    formData.append('file', blob, 'student_category.xlsx');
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
                                downloadLink.download = 'student_category.xlsx';  // File name for download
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
        
        saveAs(blob, 'student_category.xlsx');

    }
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
                data_name: "student_category",
                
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
                        formData.append('file', pdfBlob, 'student_category.pdf');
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
                                    downloadLink.download = 'student_category.pdf';  // File name for download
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
                        doc.save('student_category.pdf');
                    }
                }
            }
        });
    });



    $(".common_modal_btn").click(function() {
                $("#commonmodal").modal('show');
    });

        </script>
        


    </div>
                <!-- / Content -->

                

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
            </div>

    @endsection
    
    @else
    <script>
    window.location = "{{ url('admin/login')}}";
    </script> @endif