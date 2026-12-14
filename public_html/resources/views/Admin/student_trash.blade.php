@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$student_class = collect();
$student_section = collect();
$plan = null;
$student_category = collect();

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
        $student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
        $student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_premuim')) {
        $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id ?? 1487)->first();
    }
} catch (\Exception $e) {}

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
        $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $adminlogin->id ?? 1487)->get();
    }
} catch (\Exception $e) {}

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s'); 
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));
@endphp
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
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
        .add-subject{
    
        margin-bottom: 5px;
        margin-top: 5px;
        
    font-weight: bolder;
    width: 35px;
    border-radius: 50%;
    border: unset;
    float: right;
    background: #039BE5;
    color: white;
    font-size: 22px;
}
.remove-subject{
    
    margin-bottom: 5px;
    font-weight: bolder;
    width: 35px;
    border-radius: 50%;
    border: unset;
    float: right;
    background: #f44336;
    color: white;
    font-size: 22px;
}
 .form-container {
     max-width:650px;
            border: 1px solid #ddd;
            padding: 30px;
         
            background: #fff;
        }
        .form-header img {
            max-width: 100%;
        }
        .form-header, .form-footer {
            text-align: center;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .signature {
            border-bottom: 1px solid #000;
            width: 150px;
        }
   
   td input{
       font-size:11px !important;
   }
   .table td{
       padding:10px !important;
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
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                        
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-3">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-3">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         <div class="col-lg-3">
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
                                         <div class="col-lg-3">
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
                                          <h3 class="mt-2" ><b style="font-size:18px;">Trash Admission List  (<span id="total_inq">0</span>)</b>
                                         
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-8">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                    </div>
                                    <div class="col-lg-4">
                                       
                                            
                                             <a href="javascript:void(0);" class="" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                     
                                       
                                    </div>
                                   
                                </div>
                            <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                         <th style="white-space: pre !important;">Restore</th>

                                          <th style="white-space: pre !important;">Date</th>
                                         <th style="white-space: pre !important;">Admission No.</th>
                                          <th style="white-space: pre !important;">Roll No.</th>
                                          @if($adminlogin->id == '2977') 
                                            <th style="white-space: pre !important;">Course</th>
                                            @else
                                            <th style="white-space: pre !important;">Class/Course</th>
                                            @endif
                                             @if($adminlogin->id == '2834')
                                            <th style="white-space: pre !important;">First Name</th>
                                              <th style="white-space: pre !important;">Last Name</th>
                                              
                                              @else
                                             <th style="white-space: pre !important;">Student Name</th>
                                              @endif
                                         <th style="white-space: pre !important;">Mobile</th>
                                        
                                       
                                      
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





 <!--Delete Modal-->
 <div class="modal fade" id="restoreModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Restore Record  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <form method="POST" id="restore_yes">

      <div class="modal-body">
              @csrf
              
                   <input type="hidden" name="student_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to restore record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success" id="remove" >Done</button>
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
     let plan = $('#plan').val();
       // Ensure jsPDF and autoTable are available in the global scope
        const { jsPDF } = window.jspdf;
         var source = '';
        var fromDate = '';
        var toDate = '';
        var class_type = '';
        var section = '';
        var searchKeyword = '';
        
       let currentPage = 1;
$(document).ready(function() {

    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_admission_trash_api(currentPage, searchKeyword);
        } else {
            view_admission_trash_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        source = $('#enquirySource').val();
        fromDate = $('#enquiryFromDate').val();
        toDate = $('#enquiryToDate').val();
        class_type = $('#class_type').val();
        section = $('#section').val();
        searchKeyword = $('.search_data').val();
    

        view_admission_trash_api(currentPage, searchKeyword, source, fromDate, toDate, class_type,section);
    });
    
        $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_admission_trash_api(1);
    });

    view_admission_trash_api(); // Initial load

  
});
function view_admission_trash_api(page = 1, search = '', source = '', fromDate = '', toDate = '', class_type = '', section = '') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();

    $.ajax({
        url: "{{ url('partner/view_admission_trash_api') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            class_type: class_type,
            section: section
        },
        success: function(response) {
            var tbody = $('#myTable_enq tbody');
            var pagination = $('#pagination');

            var result = response.data;
            var totalEntries = response.total;
            
            $('#total_inq').text(totalEntries);
            var perPage = response.per_page;
            var currentPage = response.current_page;
           var affiliate_id = $('#affiliate_id').val();

            // Empty tbody and pagination before appending new data
            tbody.empty();
            pagination.empty();

            result.forEach(function(data, index) {
                // Calculate the descending serial number
                let serialNumber = totalEntries - (index + (currentPage - 1) * perPage);
                let show_names ='';
                 if(affiliate_id == '2834'){
        
        show_names =`<td><span>${data.name ?? '-'}</span></td><td><span>${data.l_name ?? '-'}</span></td>`;
    }else{
        
        show_names =`<td><span>${data.name ?? '-'}</span></td>`;
    }

                var row = `
                    <tr>
                        <td>${serialNumber}</td>
                        <td class="text-center">
                            <a href="javascript:void(0)" data-id="${data.id}" class="btn btn-sm btn-success restore_btn">
                                Restore
                            </a>
                        </td>
                     
                        <td style="white-space:nowrap;">${data.admission_date}</td>
                        <td style="white-space:nowrap;">${data.admission_no}</td>
                        <td style="white-space:nowrap;">${data.roll_no}</td>
                        <td style="white-space:nowrap;">${data.standard}</td>
                        ${show_names}
                        <td style="white-space:nowrap;">${data.phone}</td>
                    </tr>
                `;

                tbody.append(row);
            });

     
            // Pagination links
            if (response.last_page > 1) {
                for (let i = 1; i <= response.last_page; i++) {
                    pagination.append(`
                        <li class="page-item ${i === response.current_page ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0);" onclick="view_admission_trash_api(${i})">${i}</a>
                        </li>
                    `);
                }
            }

        
            $('.restore_btn').on('click', function() {
                var id = $(this).data('id');
                $('#deleted_id').val(id);
                $('#restoreModal').modal('show');
            });

         

          
        }
    });
}



        // End Function
        
        

          
        $('.add_new').on('click', function(e) {

$('#add_modal').modal('show');
});

     $('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');
view_admission_trash_api();
swal("Admission  Added  Successfully", "", "success");

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 


 
    
 

// Delete Yes 

    $('#restore_yes').submit(function(e){

$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('restore_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#restoreModal').modal('hide');

swal("Reason Deleted  Successfully", "", "success");
view_admission_trash_api();




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


 
 // Edit
 $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');
view_admission_trash_api();
swal("Admission Details  Updated  Successfully", "", "success");


$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "", "error");
$("#btn_contact").prop('disabled', false);


}
});

});   

// Fee Set
$('#feeset_form').submit(function(e){
    
    const inputFields = document.querySelectorAll('.transaction-amount');
    var total_fee=$('#total_fee').val();
    
  let total_transaction_amount = 0;

      
        inputFields.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total_transaction_amount += value;
        });

 
  
  if(total_transaction_amount == total_fee){
      
  }else{
      swal("Total Amount sholud be equal to Total Fee!", "", "error");

     return; 
  }
  

$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('fee_schedule')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#FeesetModal').modal('hide');
view_admission_trash_api();

swal("Fee Setup  Successfull", "", "success");
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {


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
        dataType: 'json',
        data: {
            
            affiliate_id: affiliate_id,
             data_name: "trash_student",
             page: currentPage,
            source: source,
            from_date: fromDate,
            to_date: toDate,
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
                saveAs(blob, 'admission_trash.xlsx');
            }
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
             data_name: "trash_student",
             page: currentPage,
            source: source,
            from_date: fromDate,
            to_date: toDate,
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

                // Save the Excel file as a Blob
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    var isAndroid = /Android/i.test(navigator.userAgent);
 if (isAndroid) {
     
                // Prepare FormData to send the file
                var formData = new FormData();
                formData.append('file', blob, 'admission_trash.xlsx');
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
                            downloadLink.download = 'admission_trash.xlsx';  // File name for download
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
     
     saveAs(blob, 'admission_trash.xlsx');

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
             data_name: "trash_student",
             page: currentPage,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            class_type: class_type,
            section: section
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
                    formData.append('file', pdfBlob, 'admission_trash.pdf');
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
                                downloadLink.download = 'admission_trash.pdf';  // File name for download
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
                    doc.save('admission_trash.pdf');
                }
            }
        }
    });
});




 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
  });


// Fee Set

    let subjectCounter = 'a'; // Initialize counter as 'a'

// Call calculateSum function whenever an rf_value[] input field changes
document.addEventListener('input', function(event) {
  if (event.target.matches('input[name="rf_value[]"]')) {
    calculateSum();
  }
  if (event.target.matches('input[name="rf_gst_value[]"]')) {
    calculateSum();
  }
});

// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-subject')) {
    addSubject(event); // Call addSubject function when "Add" button is clicked
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-subject')) {
    removeSubject(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addSubject(event) {
  // Increment subjectCounter
  subjectCounter = nextAlphabetic(subjectCounter);

  // Create new subject div
  const newSubject = document.createElement('div');
  newSubject.classList.add('subject');
  newSubject.innerHTML = `
    <div class="row subject">
     
    
      <div class="col-sm-6">
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">Transaction Amount</label>
          <input class="form-control transaction-amount" type="text" name="transaction_amount[]" placeholder="Transaction Amount">
        </div>
      </div>
      <div class="col-sm-6">
        <div class="mb-2">
          <button class="remove-subject" type="button" >-</button>
          <label class="form-label">Date</label>
          <input class="form-control" type="date" name="transaction_date[]" placeholder="">
        </div>
      </div>
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('subject-container').appendChild(newSubject);
}

// Function to remove a subject
function removeSubject(event) {
  const subject = event.target.closest('.subject');
  subject.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}

// Print Form

 $('.print_form').click(function(){
     
const invoice = document.getElementById("print_div");
          
          var opt = {
            margin: 1,
            filename: 'admission-form.pdf',
            image: {
              type: 'jpeg',
              quality: 0.98
            },
            html2canvas: {
              scale: 2
            },
            jsPDF: {
              unit: 'mm',
              format: [270, 297],
              orientation: 'portrait'
            }
          };
          html2pdf().from(invoice).set(opt).save();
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
</script>
@endif