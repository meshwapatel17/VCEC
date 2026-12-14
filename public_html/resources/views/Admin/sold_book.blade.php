@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
$books = DB::table('app_program_books_stock')
            ->where('stock_left', '>', 0) // 'stock_left' is greater than 0
            ->get(); // Fetch all matching records
 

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
   

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body> 
   
    <section class="main" style="">
  
        <!-- DataTales Example -->
        <div class="card shadow mb-4">

          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Sold Book List</b> <a href="javascript:void(0);" class="btn btn-sm btn-primary add_sold_books" >Add + </a>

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
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
              
                <thead>
                  <tr>
                    <th style="white-space:nowrap;">Sr no.</th>
                    <th style="white-space:nowrap;">Receipet</th>
                     <th style="white-space: pre !important;">Share on </th>
                    <th style="white-space:nowrap;">Book Name</th>
                    <th>Price</th>
                    <th style="white-space:nowrap;">Student Name</th>
                    <th style="white-space:nowrap;">Student Contact</th>
                    <th style="white-space:nowrap;">Sold Date</th>
                    <th style="white-space:nowrap;">Payment Mode</th>
                    <th style="white-space:nowrap;">Payment Method</th>
                    <th style="white-space:nowrap;">Transaction Id</th>
                  </tr>
                </thead>
                <tbody>  </tbody>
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
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Sale Transaction </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>  
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form">
                       @csrf
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                     <div class="row">
                                <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Book Name</label>
                      <select class="form-select" aria-label="Default select example" name="book_id">
  <option selected disabled>Select Book</option>
  @foreach($books as $data)
  <option value="{{$data->id}}">{{$data->book_name}}</option>
  @endforeach
</select>
                      
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Student Name</label>
                      <input class="form-control" type="text" name="student_name"  required />
                      <span class="Error"></span>
                    </div>
        
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Student Contact</label>
                      <input class="form-control" type="number" name="student_contact"  required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Sold Date</label>
                      <input class="form-control" type="date" name="sold_date"  required />
                      <span class="Error"></span>
                    </div>
                    
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Payment Mode</label>
                                   <select class="form-select" name="payment_mode" id="selecetion_payment_mode"  aria-label="Default select example">
  <option Value="Online">Online</option>
  <option Value="Offline">Offline</option>

</select>
                    </div>
                 <div class="col-sm-6">
                              <div class="row" id="payment_selected_option"></div>
                            </div>
                            
                            
                               <div class="col-sm-6">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control" name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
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
                  <form method="post" id="edit_form">
                       @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                     <div class="row">
                    
                    <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Book Name</label>
                      <input class="form-control" type="text" name="book_name" id="book_name" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Price</label>
                      <input class="form-control" type="number" name="price" id="price" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Total Stock</label>
                      <input class="form-control" type="number" name="total_stock" id="total_stock" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Stock Left</label>
                      <input class="form-control" type="number" name="stock_left" id="stock_left" required />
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

     let currentPage = 1;
    $(document).ready(function() {
        
             // Get the select element by its id
              var selectElement = document.getElementById('selecetion_payment_mode');
              // Add a change event listener to the select element
              selectElement.addEventListener('change', function(){
                  // Get the selected option value
                  var selectedOption = selectElement.value;
                  if (selectedOption == "Online") {
                    $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label" class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control" name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                        $('#cheque_no_div').html(''); 
                        $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control"  name="transaction_id" required  type="text">'); 
                        }
                        else if (selectedOption == "Offline") {
                          $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_id"  type="text">'); 
                          $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"    class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"   name = "online_offline_payment_option"    id = "online_offline_payment_option" > <option value = "CASH" > CASH </option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                            // cheque function 
                            var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                            console.log(cheqyesselectElement);
                            cheqyesselectElement.addEventListener('change', function() {
                                var chequeselectedOption = cheqyesselectElement.value;
                                if (chequeselectedOption == "CHEQUE") {
                                 $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_id"  required type="text">'); 
                                  $('#cheque_no_div').html('<label class = "form-label"    class = "control-label mb-10" > Cheque No. </label> <input class = "form-control"   type = "text"   name = "cheque_no" />');
                                  }
                                  else {
                                    $('#cheque_no_div').html('');
                                    
                                     $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_id" required type="text">'); 
                                  }
                                });
                            }
                            else {
                              $('#payment_selected_option').html('');
                            }
                          });
                        // already select
                        var selectElement = document.getElementById('selecetion_payment_mode');
                        var selectedOption = selectElement.value;
                        if (selectedOption == "Online") {
                          $('#payment_selected_option').html('<div class = "col-lg-12" ><label class = "form-label"    class = "control-label mb-10" >Select Option<small style = "color:green;"></label><select class = "form-control"    name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                          }
                          else if (selectedOption == "Offline") {
                            $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"  class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"  name = "online_offline_payment_option"  id = "online_offline_payment_option" > <option value = "CASH" > CASH < /option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                              // cheque function 
                              var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                              
                              cheqyesselectElement.addEventListener('change', function() {
                                  var chequeselectedOption = cheqyesselectElement.value;
                                  if (chequeselectedOption == "CHEQUE") {
                                    $('#cheque_no_div').html('<label class = "form-label"  class = "control-label mb-10" > Cheque No. </label>');
                                    }
                                    else {
                                      $('#cheque_no_div').html('');
                                    }
                                  });
                              }
                              else {
                                $('#payment_selected_option').html('');
                              }
                              
                               // End already select
   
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
    
    $('.add_sold_books').on('click', function() {
       
       $('#add_modal').modal('show');
    });
    
       $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        view_income_api(currentPage);
    });

    view_income_api(); // Initial load

  
});
  function view_income_api(page = 1, search = '', income_head_search = '', fromDate = '', toDate = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_sold_books_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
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
                pagination.empty();

                $.each(response.data, function(key, data) {
                let row = `
                    <tr>
                        <td>${key + 1}</td>
                        
                        <td>
                         <form action="{{url('book/receipt')}}" method="GET" target="_blank" >
                    <input type="hidden" name="id" value="${data.id}" />
                    <input type="hidden" name="payment_mode" value="${data.payment_mode}" />
                    <input type="hidden" name="price" value="${data.price}" />

                    <button type="submit"  target="_blank"  class="btn btn-sm btn-info "  style="white-space: pre !important;" >Generate</button>
                  </form>
                        </td>
                <td class="text-center"><a class="shareButton" data-phone="${data.student_contact}" data-url="https://theoraclecrm.com/book/receipt?id=${data.id}&payment_mode=${data.payment_mode}&price=${data.price}" href="javascript:void(0);"><img width="30" height="30" src="https://img.icons8.com/color/30/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>

                        <td style="white-space:nowrap;" >${data.book_name ?? ''}</td>
                        <td style="white-space:nowrap;">₹ ${data.price ?? ''}</td>
                        <td style="white-space:nowrap;" >${data.student_name}</td>
                        <td style="white-space:nowrap;" >${data.student_contact}</td>
                    
                        <td style="white-space:nowrap;" >${data.sold_date}</td>
                        <td style="white-space:nowrap;" >${data.payment_mode}</td>
                        <td style="white-space:nowrap;" >${data.payment_method}</td>
                        <td style="white-space:nowrap;" >${data.transaction_id}</td>
                      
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
        var book_name = $(this).attr("data-book_name");
        var price = $(this).attr("data-price");
        var total_stock = $(this).attr("data-total_stock");
        var stock_left = $(this).attr("data-stock_left");
        var documents = $(this).attr("data-document");
        var description = $(this).attr("data-description");
        var invoice_no = $(this).attr("data-invoice_no");
        $('#id').val(id);
        $('#book_name').val(book_name);
        $('#price').val(price);
        $('#total_stock').val(total_stock);
        $('#stock_left').val(stock_left);
    
        $('#edit_modal').modal('show');
      });
      
        // Share on Whatsapp
 // Add event listeners to all elements with the class 'shareButton'
    document.querySelectorAll('.shareButton').forEach(button => {
        button.addEventListener('click', sharePdfOnWhatsApp);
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
          url: "{{url('add_sold_books')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
         swal("Transaction Added Successfully", "", "success")
  .then(() => {
    location.reload(); // Reload the page
  });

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
     

      
      $('#exportButtonExcel').on('click', function() {
      
      var affiliate_id = $('#affiliate_id').val();
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            
            affiliate_id: affiliate_id,
             data_name: "sold_book_list",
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
                saveAs(blob, 'sold_books.xlsx');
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
            data_name: "sold_book_list",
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
                doc.save('sold_books.pdf');
            }
        }
    });
});



    function sharePdfOnWhatsApp(event) {
        // Prevent default link behavior
        event.preventDefault();

        // Get the clicked element
        const button = event.currentTarget;
        
        // Retrieve the data attributes
        const phoneNumber = button.getAttribute('data-phone');
        
        const pdfUrl = button.getAttribute('data-url');
    
        // Message to be sent
        const message = encodeURIComponent('Check out this PDF: ' + pdfUrl);

        // WhatsApp API URL
        const whatsappUrl = `https://wa.me/+91${phoneNumber}?text=${message}`;

        // Open the WhatsApp sharing URL
        window.open(whatsappUrl, '_blank');
    }
    </script>
  </body>

            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        </div>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif