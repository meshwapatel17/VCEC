@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$income_head = DB::table('app_program_income_head')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$incomes = DB::table('app_program_incomes')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); 
    $ongoingSeconds = $currentDateTime->format('s'); 
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
@endphp

<style>
 @media only screen and (max-width: 600px) {
  .main_heading{ display:none; }
}
 @media only screen and (max-width: 768px) {
    .dt-button{ display:none !important; } 
 }
 @media only screen and (min-width: 768px) {
    .mobile_excel{ display:none !important; }
 }
 .container{ padding:unset !important; }
 
 /* Styles for Calculation Boxes */
 .summary-box { border-radius: 8px; padding: 20px; color: #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
 .box-income { background: linear-gradient(45deg, #3498db, #2980b9); }
 .box-fee { background: linear-gradient(45deg, #2ecc71, #27ae60); }
 .box-overall { background: linear-gradient(45deg, #9b59b6, #8e44ad); }
 .summary-box h5 { color: rgba(255,255,255,0.9); font-size: 14px; text-transform: uppercase; font-weight: 600; margin-bottom: 5px; }
 .summary-box h3 { color: #ffffff; font-size: 28px; font-weight: 700; margin: 0; }
</style>

 <div class="layout-page">
         <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
            
   <body> 
    <section class="main" style="">
      
      <!-- Begin Page Content -->
      <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;"> Add Income Head</b>
            </h3>
            <div class="card-body">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">INCOME Head</label>
                      <select class="form-control" name="income_head"> @foreach($income_head as $data) <option value="{{$data->income_head}}">{{$data->income_head}}</option> @endforeach </select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Name</label>
                      <input class="form-control" type="text" name="name" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Invoice no.</label>
                      <input class="form-control" type="text" name="invoice_no" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">date</label>
                      <input class="form-control" type="date" name="date" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Amount</label>
                      <input class="form-control" type="number" name="amount" required />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Attach Document</label>
                      <input class="form-control" type="file" accept="image/*" name="document" />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Description</label>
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
        
        <!-- CALCULATION SUMMARY BOXES -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="summary-box box-income">
                    <h5>Other Income (Manual)</h5>
                    <h3 id="box_other_income">₹0</h3>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="summary-box box-fee">
                    <h5>Fee Collected</h5>
                    <h3 id="box_fee_income">₹0</h3>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="summary-box box-overall">
                    <h5>Overall Total</h5>
                    <h3 id="box_overall_income">₹0</h3>
                </div>
            </div>
        </div>

        <!-- Filter Example -->
        <div class="card shadow mb-4">
             <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
               <h5>Select Criteria</h5>
               <div class="row">                                       
                   <div class="col-lg-4 mt-2">
                      <label  class="form-label">Income Head</label>
                      <select class="form-control"  id="income_head_search">
                           <option selected disabled>Select</option>
                           <option value="Student Fee">Student Fee</option>
                           @foreach($income_head as $data) 
                           <option value="{{$data->income_head}}">{{$data->income_head}}</option>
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
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="mt-2 mb-0" style="margin-left: 10px;">
                  <b style="font-size:18px;">Income List</b>
                </h3>
                
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input border-primary bg-primary" type="checkbox" id="includeFeeToggle" style="width: 45px; height: 23px; cursor: pointer;">
                    <label class="form-check-label fw-bold ms-2 mt-1" for="includeFeeToggle" style="cursor: pointer; font-size: 15px;">Include Fees in Table</label>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-lg-6">
                     <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   /> 
                </div>
                <div class="col-lg-6">
                     <a href="javascript:void(0);" style="width: max-content;" class="me-2" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                     <a href="javascript:void(0);" class="mt-5" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>
                </div>
            </div>
          </div>
          
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'income_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Receipt</th>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Ref/Invoice No.</th>
                    <th>Amount</th>
                    <th>Document</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> 
                    <!-- Handled by Ajax Now -->
                </tbody>
              </table>
              <nav class="mt-2">
                <ul id="pagination" class="pagination" style="display: flex; justify-content: center;"></ul>
              </nav>
            </div>
          </div>
        </div>

      <!-- Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Income Details </h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>  
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Income Head</label>
                        <select class="form-control" name="income_head" id="income_head" aria-label="Default select example"> @foreach($income_head as $data) <option value="{{$data->income_head}}">{{$data->income_head}}</option> @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Name</label>
                        <input class="form-control" type="text" name="name" id="name" required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Invoice no.</label>
                        <input class="form-control" type="text" name="invoice_no" id="invoice_no" required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">date</label>
                        <input class="form-control" type="date" name="date" id="date" required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Amount</label>
                        <input class="form-control" type="number" name="amount" id="amount" required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Attach Document</label>
                        <img src="" class="mb-2" id="document" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="document" />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Description</label>
                        <input class="form-control" type="text" id="description" name="description" required />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact_edit">Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> 
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove">Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </section>
  
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

    <script>
      const { jsPDF } = window.jspdf;
      let currentPage = 1;

      $(document).ready(function() {
          // Force buttons to be enabled on load
          $('#resetButton, #searchButton, #includeFeeToggle').prop('disabled', false);

          $('.search_data').keyup(function() {
              var searchKeyword = $(this).val();
              if (searchKeyword.length >= 3 || searchKeyword.length === 0) {
                  currentPage = 1;
                  view_income_api(currentPage, searchKeyword);
              }
          });

          $('#searchButton').on('click', function() {
              var searchKeyword = $('.search_data').val();
              view_income_api(currentPage, searchKeyword);
          });
          
          $('#resetButton').on('click', function() {
              $('#income_head_search').prop('selectedIndex',0);
              $('#enquiryFromDate').val('');
              $('#enquiryToDate').val('');
              $('.search_data').val('');
              $('#includeFeeToggle').prop('checked', false);
              view_income_api(1);
          });

          // Trigger table refresh when toggle switch is clicked
          $('#includeFeeToggle').on('change', function() {
              view_income_api(1);
          });

          view_income_api(); 
      });

      function view_income_api(page = 1, search = '') {
            var affiliate_id = $("#affiliate_id").val();
            var search_data = search || $(".search_data").val();
            var fromDate = $('#enquiryFromDate').val();
            var toDate = $('#enquiryToDate').val();
            var income_head_search = $('#income_head_search').val();
            var include_fee = $('#includeFeeToggle').is(':checked') ? 'true' : 'false';

            // Disable buttons during refresh
            $('#resetButton, #searchButton, #includeFeeToggle').prop('disabled', true);

            $.ajax({
                url: "{{ url('partner/view_income_api') }}",
                type: 'POST',
                data: {
                    affiliate_id: affiliate_id,
                    search: search_data,
                    page: page,
                    income_head_search: income_head_search,
                    from_date: fromDate,
                    to_date: toDate,
                    include_fee: include_fee
                },
                success: function(response) {
                    // Update calculation boxes and force strings to Numbers safely
                    $('#box_other_income').text('₹' + Number(response.total_standard_income || 0).toLocaleString('en-IN'));
                    $('#box_fee_income').text('₹' + Number(response.total_fee_income || 0).toLocaleString('en-IN'));
                    $('#box_overall_income').text('₹' + Number(response.overall_total || 0).toLocaleString('en-IN'));

                    var tbody = $('#myTable_enq tbody');
                    var pagination = $('#pagination');
                    
                    tbody.empty();
                    pagination.empty();

                    $.each(response.data, function(key, data) {
                        
                        let typeBadge = data.record_type === 'Fee' 
                            ? `<span class="badge bg-success" style="font-size:12px;">Fee</span> <br> <small>${data.income_head}</small>` 
                            : `<span class="badge bg-primary" style="font-size:12px;">Income</span> <br> <small>${data.income_head}</small>`;
                        
                        let actionButtons = '';
                        if (data.record_type === 'Fee') {
                            actionButtons = `<span class="text-muted" style="font-size:12px;">Auto Generated</span>`;
                        } else {
                            actionButtons = `
                                <a href="javascript:void(0);" data-id="${data.id}" data-date="${data.date}" data-document="${data.document}" data-amount="${data.amount}" data-invoice_no="${data.invoice_no}" data-income_head="${data.income_head}" data-name="${data.name}" data-description="${data.description}" class="edit">
                                    <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit" />
                                </a>
                                <a href="javascript:void(0);" data-id="${data.id}" class="delete">
                                    <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="delete" />
                                </a>
                            `;
                        }

                        let documentImg = data.document && data.record_type === 'Income' 
                            ? `<img src="${data.document}" style="height:50px;width:50px;" />` 
                            : `-`;

                        let receiptButtonForm = '';
                        if (data.record_type === 'Fee') {
                            receiptButtonForm = `
                               <form action="/invoice/receipt" method="GET" target="_blank">
                                  <input type="hidden" name="id" value="${data.student_id || ''}" />
                                  <input type="hidden" name="trans_id" value="${data.id || '00000'}" />
                                  <input type="hidden" name="student_id" value="${data.student_id || ''}" />
                                  <input type="hidden" name="submited_fee" value="${data.amount || 0}" />
                                  <button type="submit" class="btn btn-sm btn-info">Receipt</button>
                               </form>
                            `;
                        } else {
                            receiptButtonForm = `
                               <form action="/income/invoice" method="GET" target="_blank">
                                  <input type="hidden" name="id" value="${data.id}" />
                                  <input type="hidden" name="invoice_no" value="${data.invoice_no}" />
                                  <input type="hidden" name="amount" value="${data.amount}" />
                                  <input type="hidden" name="affiliate_id" value="${data.affiliate_id}" />
                                  <button type="submit" class="btn btn-sm btn-info">Receipt</button>
                               </form>
                            `;
                        }

                        let row = `
                            <tr>
                                <td>${key + 1 + ((response.current_page - 1) * 10)}</td>
                                <td>${receiptButtonForm}</td>
                                <td style="white-space:nowrap;">${typeBadge}</td>
                                <td style="white-space:nowrap;">${data.name}</td>
                                <td>${data.invoice_no}</td>
                                <td style="white-space:nowrap;" class="text-success fw-bold">₹${data.amount}</td>
                                <td>${documentImg}</td>
                                <td style="white-space:nowrap;">${data.date}</td>
                                <td class="d-flex" style="gap:10px;">${actionButtons}</td>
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
                    
                    // Attach Modals
                    $('.delete').on('click', function(e) {
                        var id = $(this).attr("data-id");
                        $('#deleted_id').val(id);
                        $('#deleteModal').modal('show');
                    });
                    
                    $('.edit').on('click', function(e) {
                        $('#id').val($(this).attr("data-id"));
                        $('#income_head').val($(this).attr("data-income_head"));
                        $('#description').val($(this).attr("data-description"));
                        $('#amount').val($(this).attr("data-amount"));
                        $('#date').val($(this).attr("data-date"));
                        $('#invoice_no').val($(this).attr("data-invoice_no"));
                        $('#name').val($(this).attr("data-name"));
                        $('#document').attr('src', $(this).attr("data-document"));
                        $('#edit_modal').modal('show');
                    });
                },
                error: function(err) {
                    console.error("AJAX Error:", err);
                },
                complete: function() {
                    // Re-enable buttons after data is fully loaded, regardless of success/error
                    $('#resetButton, #searchButton, #includeFeeToggle').prop('disabled', false);
                }
            });
        }
        
      // Add Income Submit
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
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
            swal("Income Added Successfully", "", "success");
            $('#add_form')[0].reset();
            view_income_api(currentPage);
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Something Went Wrong!", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      
      // Delete Yes 
      $('#delete_yes').submit(function(e) {
        $("#remove").prop('disabled', true);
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
            swal("Data Deleted Successfully", "", "success");
            view_income_api(currentPage);
            $("#remove").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Something Went Wrong!", "Data not deleted", "error");
            $("#remove").prop('disabled', false);
          }
        });
      });

      // Edit Form Submit
      $('#edit_form').submit(function(e) {
        $("#btn_contact_edit").prop('disabled', true);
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
            swal("Details Updated Successfully", "", "success");
            view_income_api(currentPage);
            $("#btn_contact_edit").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Something Went Wrong!", "error");
            $("#btn_contact_edit").prop('disabled', false);
          }
        });
      });
      
      // Export Excel
      $('#exportButtonExcel').on('click', function() {
        var affiliate_id = $('#affiliate_id').val();
        $.ajax({
            url: "{{url('partner/export_to_excel')}}",
            type: 'GET',
            dataType: 'json',
            data: {
                affiliate_id: affiliate_id,
                data_name: "income_list",
            },
            success: function(result) {
                if (result.data && result.data.length > 0) {
                    var workbook = XLSX.utils.book_new();
                    var cleanedData = result.data.map(function(row) {
                        var cleanedRow = Object.assign({}, row);
                        for (var key in cleanedRow) {
                            if (typeof cleanedRow[key] === 'string') {
                                cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '$1');
                            }
                        }
                        return cleanedRow;
                    });
                    var worksheet = XLSX.utils.json_to_sheet(cleanedData);
                    XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
                    var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                    var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                    saveAs(blob, 'income.xlsx');
                } else {
                    alert('No data found');
                }
            },
            error: function(err) {
                console.log(err);
                alert('Something went wrong');
            }
        });
      });

      // Export PDF
      $('#exportButtonPdf').on('click', function() {
        var affiliate_id = $('#affiliate_id').val();
        $.ajax({
            url: "{{url('partner/export_to_excel')}}",
            type: 'GET',
            dataType: 'json', 
            data: {
                affiliate_id: affiliate_id,
                data_name: "income_list",
            },
            success: function(result) {
                if (result.data && result.data.length > 0) {
                    var cleanedData = result.data.map(function(row, index) {
                        var cleanedRow = Object.assign({}, row);
                        cleanedRow["Sr No."] = index + 1;
                        for (var key in cleanedRow) {
                            if (typeof cleanedRow[key] === 'string') {
                                cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '$1');
                            }
                        }
                        return cleanedRow;
                    });
                    let headers = Object.keys(cleanedData[0]);
                    headers = ["Sr No.", ...headers.filter(h => h !== "Sr No.")];
                    const doc = new jsPDF('l', 'mm', 'a4');
                    const fontSize = 8;
                    doc.setFontSize(fontSize);
                    const pageWidth = doc.internal.pageSize.width - 20;
                    const columnWidth = pageWidth / headers.length;
                    doc.autoTable({
                        head: [headers],
                        body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                        theme: 'grid',
                        styles: { fontSize: fontSize, cellPadding: 1, overflow: 'linebreak' },
                        headStyles: { fillColor: [22, 160, 133], textColor: [255, 255, 255], fontSize: fontSize + 1, fontStyle: 'bold' },
                        columnStyles: headers.reduce((styles, header, index) => {
                            styles[index] = { cellWidth: columnWidth };
                            return styles;
                        }, {}),
                        margin: { top: 10 },
                        startY: 20
                    });
                    doc.save('income.pdf');
                } else {
                    alert('No data found');
                }
            },
            error: function(err) {
                console.log(err);
                alert('Something went wrong');
            }
        });
      });
    </script>
  </body>
            </div>
         </div>
      </div>
@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script> 
@endif