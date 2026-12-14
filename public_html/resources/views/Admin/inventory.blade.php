
@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
$enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();
$categories = DB::table('inventory_categories')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('category_name', 'asc')
    ->get();
$issued_to_options = DB::table('inventory_issued_to')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('recipient_name', 'asc')
    ->get();
$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

<style>
@media only screen and (max-width: 600px) {
    .main_heading { display: none; }
}
@media only screen and (max-width: 768px) {
    .dt-button { display: none !important; }
}
@media only screen and (min-width: 768px) {
    .mobile_excel { display: none !important; }
}
.dt-button { float: right; }
.buttons-html5 { background: unset; border: unset; }
.dataTables_filter { margin-bottom: 15px; }
.custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 30px;
}
.custom-switch input { 
    opacity: 0;
    width: 0;
    height: 0;
}
.custom-switch-indicator {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: red;
    -webkit-transition: .4s;
    transition: .4s;
}
.custom-switch-indicator:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 5px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
}
input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
}
input:checked + .custom-switch-indicator:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
}
.custom-switch-indicator {
    border-radius: 34px;
}
.custom-switch-indicator:before {
    border-radius: 50%;
}
</style>

<input type="hidden" name="plan" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">


 <div class="layout-page">
          <!-- Navbar -->

          
<div class="content-wrapper">
    <div class="container flex-grow-1 container-p-y">
        <body>
            <section class="main">
                <div class="card shadow mb-4">
                    <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                        <h5>Select Criteria</h5>
                        <div class="row">
                            <div class="col-lg-4">
                                <label class="form-label">From Date</label>
                                <input type="date" class="form-control" id="enquiryFromDate" />
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label">To Date</label>
                                <input type="date" class="form-control" id="enquiryToDate" />
                            </div>
                            
                            <div class="col-lg-4">
                                <label class="form-label">Category</label>
                                <div class="input-group">
                                    <select class="form-select" id="category">
                                        <option selected disabled>Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary" type="button" id="addCategoryBtn">Add</button>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label">Issued To</label>
                                <div class="input-group">
                                    <select class="form-select" id="issued_to">
                                        <option selected disabled>Select Recipient</option>
                                        @foreach($issued_to_options as $recipient)
                                            <option value="{{ $recipient->recipient_name }}">{{ $recipient->recipient_name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary" type="button" id="addIssuedToBtn">Add</button>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="d-flex mt-4" style="justify-content: end;">
                                    <button class="btn btn-success me-2" id="searchButton">Search</button>
                                    <button class="btn btn-danger me-3" id="resetButton">Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-header py-3">
    <h3 class="mt-2">
        <b style="font-size:18px;">Inventory List (<span id="total_inq">0</span>)</b>
        <a href="javascript:void(0);" class="btn btn-primary btn-sm add_calls">Add New+</a>
        <button class="btn btn-success btn-sm" id="exportButtonExcel">Export to Excel</button>
    </h3>
</div>
                    <div class="card-body">
                        <div class="row d-flex mb-2">
                            <div class="col-lg-8">
                                <input type="text" class="form-control mb-2 search_data" placeholder="Search Data...." />
                            </div>
                            
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                        <th class="text-center">Action</th>
                                        <th style="white-space: pre !important;">Item ID</th>
                                        <th style="white-space: pre !important;">Item Name</th>
                                        <th style="white-space: pre !important;">Category</th>
                                        <th style="white-space: pre !important;">Description</th>
                                        <th style="white-space: pre !important;">Qty Available</th>
                                        <th style="white-space: pre !important;">Qty Allotted</th>
                                        <th style="white-space: pre !important;">Qty Remaining</th>
                                        <th style="white-space: pre !important;">Issue Date</th>
                                        <th style="white-space: pre !important;">Issued To</th>
                                        <th style="white-space: pre !important;">Issued By</th>
                                        <th style="white-space: pre !important;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <nav class="mt-2">
                                <ul id="pagination" class="pagination" style="display: flex; justify-content: center;"></ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Add Modal -->
                <div class="modal fade" id="calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Inventory Item</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="contact-cotant">
                                    <div class="contact_form">
                                        <form method="post" id="calls_form">
                                            @csrf
                                            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                                            <div class="row">
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Item ID</label>
                                                    <input class="form-control" type="text" name="item_id" required placeholder="Unique Item ID"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Item Name</label>
                                                    <input class="form-control" type="text" name="item_name" required placeholder="e.g., Educational Kit"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Category</label>
                                                    <select class="form-control" name="category" required>
                                                        <option value="" disabled selected>Select Category</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Description</label>
                                                    <input class="form-control" type="text" name="description" required placeholder="e.g., bag + t-shirt"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Quantity Available</label>
                                                    <input class="form-control" type="number" name="quantity_available" required placeholder="Total available"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Quantity Allotted</label>
                                                    <input class="form-control" type="number" name="quantity_allotted" required placeholder="Allotted quantity"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issue Date</label>
                                                    <input class="form-control" type="date" name="issue_date" required/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issued To</label>
                                                    <select class="form-control" name="issued_to" required>
                                                        <option value="" disabled selected>Select Recipient</option>
                                                        @foreach($issued_to_options as $recipient)
                                                            <option value="{{ $recipient->recipient_name }}">{{ $recipient->recipient_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issued By</label>
                                                    <input class="form-control" type="text" name="issued_by" required placeholder="Admin/Staff Name"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-12">
                                                    <label class="form-label">Remarks</label>
                                                    <input class="form-control" type="text" name="remarks" placeholder="e.g., Once allotted, can’t be reversed"/>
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

                <!-- Edit Modal -->
                <div class="modal fade" id="edit_calls_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Inventory Item</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="contact-cotant">
                                    <div class="contact_form">
                                        <form method="post" id="edit_calls_form">
                                            @csrf
                                            <input type="hidden" name="id" id="id" value="">
                                            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                                            <div class="row">
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Item ID</label>
                                                    <input class="form-control" type="text" name="item_id" id="item_id" required placeholder="Unique Item ID"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Item Name</label>
                                                    <input class="form-control" type="text" name="item_name" id="item_name" required placeholder="e.g., Educational Kit"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Category</label>
                                                    <select class="form-control" name="category" id="category" required>
                                                        <option value="" disabled>Select Category</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Description</label>
                                                    <input class="form-control" type="text" name="description" id="description" required placeholder="e.g., bag + t-shirt"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Quantity Available</label>
                                                    <input class="form-control" type="number" name="quantity_available" id="quantity_available" required placeholder="Total available"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Quantity Allotted</label>
                                                    <input class="form-control" type="number" name="quantity_allotted" id="quantity_allotted" required placeholder="Allotted quantity"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Quantity Remaining</label>
                                                    <input class="form-control" type="number" name="quantity_remaining" id="quantity_remaining" readonly placeholder="Remaining quantity"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issue Date</label>
                                                    <input class="form-control" type="date" name="issue_date" id="issue_date" required/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issued To</label>
                                                    <select class="form-control" name="issued_to" id="issued_to" required>
                                                        <option value="" disabled>Select Recipient</option>
                                                        @foreach($issued_to_options as $recipient)
                                                            <option value="{{ $recipient->recipient_name }}">{{ $recipient->recipient_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-6">
                                                    <label class="form-label">Issued By</label>
                                                    <input class="form-control" type="text" name="issued_by" id="issued_by" required placeholder="Admin/Staff Name"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 col-md-12">
                                                    <label class="form-label">Remarks</label>
                                                    <input class="form-control" type="text" name="remarks" id="remarks" placeholder="e.g., Once allotted, can’t be reversed"/>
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

                <!-- Add Category Modal -->
                <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="addCategoryModalLabel">Add New Category</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="contact-cotant">
                                    <div class="contact_form">
                                        <form method="post" id="add_category_form">
                                            @csrf
                                            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                                            <div class="row">
                                                <div class="form-group mb-2 col-md-12">
                                                    <label class="form-label">Category Name</label>
                                                    <input class="form-control" type="text" name="category_name" required placeholder="e.g., Books"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 contact-btn pl-3">
                                                    <button type="submit" class="btn btn-primary" id="btn_add_category">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Issued To Modal -->
                <div class="modal fade" id="addIssuedToModal" tabindex="-1" aria-labelledby="addIssuedToModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="addIssuedToModalLabel">Add New Issued To</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="contact-cotant">
                                    <div class="contact_form">
                                        <form method="post" id="add_issued_to_form">
                                            @csrf
                                            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                                            <div class="row">
                                                <div class="form-group mb-2 col-md-12">
                                                    <label class="form-label">Recipient Name</label>
                                                    <input class="form-control" type="text" name="recipient_name" required placeholder="e.g., Guest"/>
                                                    <span class="Error"></span>
                                                </div>
                                                <div class="form-group mb-2 contact-btn pl-3">
                                                    <button type="submit" class="btn btn-primary" id="btn_add_issued_to">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" id="delete_yes">
                                <div class="modal-body">
                                    @csrf
                                    <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                                    <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record, press Done</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" id="remove">Done</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Visitor Modal -->
                <div class="modal fade" id="VisitorModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Move To Visitors</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="javascript:void(0);" method="POST" id="visitor_form">
                                <div class="modal-body">
                                    @csrf
                                    <input type="hidden" name="id" id="visitor_id" value="" />
                                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                                    <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to move to visitors, press Done</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" id="move_visitor">Done</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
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
                let plan = $('#plan').val();
                const { jsPDF } = window.jspdf;
                let currentPage = 1;
                var source = '';
                var fromDate = '';
                var toDate = '';
                var call_type = '';
                var category = '';
                var issued_to = '';
                var searchKeyword = '';

                $(document).ready(function() {
                    $('.search_data').keyup(function() {
                        searchKeyword = $(this).val();
                        if (searchKeyword.length >= 3) {
                            currentPage = 1;
                            view_generalcalls_api(currentPage, searchKeyword);
                        } else {
                            view_generalcalls_api(currentPage);
                        }
                    });

                    $('#searchButton').on('click', function() {
                        fromDate = $('#enquiryFromDate').val();
                        toDate = $('#enquiryToDate').val();
                        call_type = $('#call_type').val();
                        category = $('#category').val();
                        issued_to = $('#issued_to').val();
                        searchKeyword = $('.search_data').val();
                        view_generalcalls_api(currentPage, searchKeyword, fromDate, toDate, call_type, category, issued_to);
                    });

                    $('#resetButton').on('click', function() {
                        fromDate = '';
                        toDate = '';
                        call_type = '';
                        category = '';
                        issued_to = '';
                        searchKeyword = '';
                        $('#enquiryFromDate').val('');
                        $('#enquiryToDate').val('');
                        $('#call_type').val('Status');
                        $('#category').val('Select Category');
                        $('#issued_to').val('Select Recipient');
                        view_generalcalls_api(1);
                    });

                    $('#addCategoryBtn').on('click', function() {
                        $('#add_category_form')[0].reset();
                        $('#addCategoryModal').modal('show');
                    });

                    $('#addIssuedToBtn').on('click', function() {
                        $('#add_issued_to_form')[0].reset();
                        $('#addIssuedToModal').modal('show');
                    });

                    view_generalcalls_api(); // Initial load
                });

                function view_generalcalls_api(page = 1, search = '', fromDate = '', toDate = '', call_type = '', category = '', issued_to = '') {
                    var affiliate_id = $("#affiliate_id").val();
                    var search_data = search || $("#search_data").val();

                    $.ajax({
                        url: "{{ url('partner/view_inventory_api') }}",
                        type: 'POST',
                        data: {
                            affiliate_id: affiliate_id,
                            search: search_data,
                            page: page,
                            from_date: fromDate,
                            to_date: toDate,
                            call_type: call_type,
                            category: category,
                            issued_to: issued_to
                        },
                        success: function(response) {
                            var tbody = $('#myTable_enq tbody');
                            var pagination = $('#pagination');

                            var result = response.data;
                            $('#total_inq').text(response.total);

                            tbody.empty();
                            pagination.empty();

                            result.forEach(function(data, index) {
                                let status = data.status;
                                let button_status;
                                let move_button;

                                if (data.move_to_visitor == 1) {
                                    move_button = '<a href="javascript:void(0);" style="white-space: nowrap;" class="btn btn-sm btn-secondary" disabled>Already Moved</a>';
                                } else {
                                    move_button = '<a href="javascript:void(0);" style="white-space: nowrap;" data-id="' + data.id + '" class="btn btn-sm btn-info move_visitor_btn">Move To Visitor</a>';
                                }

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
                                        <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                                        <td class="d-flex" style="gap:5px;">
                                            <a href="javascript:void(0);" data-id="${data.id}" data-item_id="${data.item_id}" data-item_name="${data.item_name}" data-category="${data.category}" data-description="${data.description}" data-quantity_available="${data.quantity_available}" data-quantity_allotted="${data.quantity_allotted}" data-quantity_remaining="${data.quantity_remaining}" data-issue_date="${data.issue_date}" data-issued_to="${data.issued_to}" data-issued_by="${data.issued_by}" data-remarks="${data.remarks}" class="edit"><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
                                            <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
                                        </td>
                                        <td style="white-space: pre !important;">${data.item_id}</td>
                                        <td style="white-space: pre !important;">${data.item_name}</td>
                                        <td style="white-space: pre !important;">${data.category}</td>
                                        <td style="white-space: pre !important;">${data.description}</td>
                                        <td style="white-space: pre !important;">${data.quantity_available}</td>
                                        <td style="white-space: pre !important;">${data.quantity_allotted}</td>
                                        <td style="white-space: pre !important;">${data.quantity_remaining}</td>
                                        <td style="white-space: pre !important;">${data.issue_date}</td>
                                        <td style="white-space: pre !important;">${data.issued_to}</td>
                                        <td style="white-space: pre !important;">${data.issued_by}</td>
                                        <td style="white-space: pre !important;">${data.remarks || 'N/A'}</td>
                                    </tr>
                                `);
                            });

                            if (response.last_page > 1) {
                                for (let i = 1; i <= response.last_page; i++) {
                                    pagination.append(`
                                        <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                            <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${i})">${i}</a>
                                        </li>
                                    `);
                                }
                            }

                            $('.edit').on('click', function(e) {
                                var id = $(this).attr("data-id");
                                var item_id = $(this).attr("data-item_id");
                                var item_name = $(this).attr("data-item_name");
                                var category = $(this).attr("data-category");
                                var description = $(this).attr("data-description");
                                var quantity_available = $(this).attr("data-quantity_available");
                                var quantity_allotted = $(this).attr("data-quantity_allotted");
                                var quantity_remaining = $(this).attr("data-quantity_remaining");
                                var issue_date = $(this).attr("data-issue_date");
                                var issued_to = $(this).attr("data-issued_to");
                                var issued_by = $(this).attr("data-issued_by");
                                var remarks = $(this).attr("data-remarks");

                                $('#id').val(id);
                                $('#item_id').val(item_id);
                                $('#item_name').val(item_name);
                                $('#edit_calls_form #category').val(category);
                                $('#description').val(description);
                                $('#quantity_available').val(quantity_available);
                                $('#quantity_allotted').val(quantity_allotted);
                                $('#quantity_remaining').val(quantity_remaining);
                                $('#issue_date').val(issue_date);
                                $('#edit_calls_form #issued_to').val(issued_to);
                                $('#issued_by').val(issued_by);
                                $('#remarks').val(remarks);

                                $('#edit_calls_modal').modal('show');
                            });

                            $('.delete').on('click', function(e) {
                                var id = $(this).attr("data-id");
                                $('#deleted_id').val(id);
                                if (plan == 'Premium') {
                                    $('#deleteModal').modal('show');
                                } else {
                                    $('#getpremiummodal').modal('show');
                                }
                            });

                            $('.move_visitor_btn').on('click', function(e) {
                                var id = $(this).attr("data-id");
                                $('#visitor_id').val(id);
                                $('#VisitorModal').modal('show');
                            });
                        }
                    });
                }

                $('.add_calls').on('click', function(e) {
                    $('#calls_form')[0].reset();
                    $('#calls_modal').modal('show');
                });

                $('#calls_form').submit(function(e) {
                    $("#btn_contact").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('add_inventory_item')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#calls_modal').modal('hide');
                            swal("Item Added Successfully", "", "success");
                            $('#calls_form')[0].reset();
                            view_generalcalls_api();
                            $("#btn_contact").prop('disabled', false);
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Item not submitted", "error");
                            $("#btn_contact").prop('disabled', false);
                        }
                    });
                });

                $('#edit_calls_form').submit(function(e) {
                    $("#btn_contact").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('edit_inventory_item')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#edit_calls_modal').modal('hide');
                            swal("Item Updated Successfully", "", "success");
                            view_generalcalls_api();
                            $("#btn_contact").prop('disabled', false);
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Item not updated", "error");
                            $("#btn_contact").prop('disabled', false);
                        }
                    });
                });

                $('#add_category_form').submit(function(e) {
                    $("#btn_add_category").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('add_inventory_category')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#addCategoryModal').modal('hide');
                            swal("Category Added Successfully", "", "success");
                            $('#add_category_form')[0].reset();
                            // Refresh category dropdowns
                            $.ajax({
                                url: "{{ url('get_inventory_categories') }}",
                                type: 'POST',
                                data: { affiliate_id: $("#affiliate_id").val() },
                                success: function(response) {
                                    var categorySelects = ['#category', '#calls_form select[name="category"]', '#edit_calls_form select[name="category"]'];
                                    categorySelects.forEach(function(selector) {
                                        $(selector).html('<option value="" disabled selected>Select Category</option>');
                                        response.categories.forEach(function(cat) {
                                            $(selector).append(`<option value="${cat.category_name}">${cat.category_name}</option>`);
                                        });
                                    });
                                    view_generalcalls_api();
                                    $("#btn_add_category").prop('disabled', false);
                                }
                            });
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Category not added", "error");
                            $("#btn_add_category").prop('disabled', false);
                        }
                    });
                });

                $('#add_issued_to_form').submit(function(e) {
                    $("#btn_add_issued_to").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('add_inventory_issued_to')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#addIssuedToModal').modal('hide');
                            swal("Recipient Added Successfully", "", "success");
                            $('#add_issued_to_form')[0].reset();
                            // Refresh issued_to dropdowns
                            $.ajax({
                                url: "{{ url('get_inventory_issued_to') }}",
                                type: 'POST',
                                data: { affiliate_id: $("#affiliate_id").val() },
                                success: function(response) {
                                    var issuedToSelects = ['#issued_to', '#calls_form select[name="issued_to"]', '#edit_calls_form select[name="issued_to"]'];
                                    issuedToSelects.forEach(function(selector) {
                                        $(selector).html('<option value="" disabled selected>Select Recipient</option>');
                                        response.recipients.forEach(function(rec) {
                                            $(selector).append(`<option value="${rec.recipient_name}">${rec.recipient_name}</option>`);
                                        });
                                    });
                                    view_generalcalls_api();
                                    $("#btn_add_issued_to").prop('disabled', false);
                                }
                            });
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Recipient not added", "error");
                            $("#btn_add_issued_to").prop('disabled', false);
                        }
                    });
                });

                $('#delete_yes').submit(function(e) {
                    $("#remove").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('delete_inventory_item')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#deleteModal').modal('hide');
                            swal("Data Deleted Successfully", "", "success");
                            $("#remove").prop('disabled', false);
                            view_generalcalls_api();
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Data not deleted", "error");
                            $("#remove").prop('disabled', false);
                        }
                    });
                });

                $('#visitor_form').submit(function(e) {
                    $("#move_visitor").prop('disabled', true);
                    e.preventDefault();
                    var formData = new FormData(this);
                    $.ajax({
                        type: "POST",
                        url: "{{url('call_to_visitor')}}",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        encode: true,
                        success: function(data) {
                            $('#VisitorModal').modal('hide');
                            swal("Moved To Visitor Successfully", "", "success");
                            $("#move_visitor").prop('disabled', false);
                            view_generalcalls_api();
                        },
                        error: function(errResponse) {
                            swal("Something Went Wrong!", "Data not moved", "error");
                            $("#move_visitor").prop('disabled', false);
                        }
                    });
                });

                $('#exportButtonExcel').on('click', function() {
                    var affiliate_id = $('#affiliate_id').val();
                    $.ajax({
                        url: "{{url('partner/export_to_excel_new')}}",
                        type: 'GET',
                        data: {
                            affiliate_id: affiliate_id,
                            data_name: "inventory_list",
                            from_date: fromDate,
                            to_date: toDate,
                            call_type: call_type,
                            category: category,
                            issued_to: issued_to
                        },
                        success: function(response) {
                            var result = JSON.parse(response);
                            if (result.data) {
                                var cleanedData = result.data.map(function(row) {
                                    var cleanedRow = Object.assign({}, row);
                                    for (var key in cleanedRow) {
                                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                                        }
                                    }
                                    return cleanedRow;
                                });
                                var workbook = XLSX.utils.book_new();
                                var worksheet = XLSX.utils.json_to_sheet(cleanedData);
                                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
                                var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                                var isAndroid = /Android/i.test(navigator.userAgent);
                                if (isAndroid) {
                                    var formData = new FormData();
                                    formData.append('file', blob, 'inventory_list.xlsx');
                                    formData.append('affiliate_id', affiliate_id);
                                    $.ajax({
                                        url: "{{url('save_excel_file/inventory')}}",
                                        type: 'POST',
                                        data: formData,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {
                                            if (response.data) {
                                                var downloadLink = document.createElement('a');
                                                downloadLink.href = response.data;
                                                downloadLink.download = 'inventory_list.xlsx';
                                                document.body.appendChild(downloadLink);
                                                downloadLink.click();
                                                document.body.removeChild(downloadLink);
                                            } else {
                                                console.log('File uploaded but no download link found.');
                                            }
                                        },
                                        error: function() {
                                            console.log('Failed to upload file.');
                                        }
                                    });
                                } else {
                                    saveAs(blob, 'inventory_list.xlsx');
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
                            data_name: "inventory_list",
                            from_date: fromDate,
                            to_date: toDate,
                            call_type: call_type,
                            category: category,
                            issued_to: issued_to
                        },
                        success: function(response) {
                            var result = JSON.parse(response);
                            if (result.data) {
                                var cleanedData = result.data.map(function(row, index) {
                                    var cleanedRow = Object.assign({}, row);
                                    cleanedRow["Sr No."] = index + 1;
                                    for (var key in cleanedRow) {
                                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                                        }
                                    }
                                    return cleanedRow;
                                });
                                let headers = Object.keys(cleanedData[0]);
                                headers = ["Sr No.", ...headers.filter(header => header !== "Sr No.")];
                                const doc = new jsPDF('l', 'mm', 'a4');
                                const fontSize = 8;
                                doc.setFontSize(fontSize);
                                const pageWidth = doc.internal.pageSize.width - 20;
                                const columnCount = headers.length;
                                const columnWidth = pageWidth / columnCount;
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
                                    pageBreak: 'auto',
                                    startY: 20
                                });
                                var isAndroid = /Android/i.test(navigator.userAgent);
                                if (isAndroid) {
                                    var pdfBlob = doc.output('blob');
                                    var formData = new FormData();
                                    formData.append('file', pdfBlob, 'inventory_list.pdf');
                                    formData.append('affiliate_id', affiliate_id);
                                    $.ajax({
                                        url: "{{url('save_excel_file/inventory')}}",
                                        type: 'POST',
                                        data: formData,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {
                                            if (response.data) {
                                                var downloadLink = document.createElement('a');
                                                downloadLink.href = response.data;
                                                downloadLink.download = 'inventory_list.pdf';
                                                document.body.appendChild(downloadLink);
                                                downloadLink.click();
                                                document.body.removeChild(downloadLink);
                                            } else {
                                                console.log('File uploaded but no download link found.');
                                            }
                                        },
                                        error: function() {
                                            console.log('Failed to upload PDF file.');
                                        }
                                    });
                                } else {
                                    doc.save('inventory_list.pdf');
                                }
                            }
                        }
                    });
                });
                
                
                $('#exportButtonExcel').on('click', function() {
    $(this).prop('disabled', true).text('Exporting...');

    var excelData = [];
    $('#myTable_enq tbody tr').each(function(index) {
        var row = {
            "Sr No.": $(this).find('td').eq(0).text(),
            "Item ID": $(this).find('td').eq(2).text(),
            "Item Name": $(this).find('td').eq(3).text(),
            "Category": $(this).find('td').eq(4).text(),
            "Description": $(this).find('td').eq(5).text(),
            "Qty Available": $(this).find('td').eq(6).text(),
            "Qty Allotted": $(this).find('td').eq(7).text(),
            "Qty Remaining": $(this).find('td').eq(8).text(),
            "Issue Date": $(this).find('td').eq(9).text(),
            "Issued To": $(this).find('td').eq(10).text(),
            "Issued By": $(this).find('td').eq(11).text(),
            "Remarks": $(this).find('td').eq(12).text()
        };
        excelData.push(row);
    });

    if (excelData.length > 0) {
        var headers = ["Sr No.", "Item ID", "Item Name", "Category", "Description", "Qty Available", "Qty Allotted", "Qty Remaining", "Issue Date", "Issued To", "Issued By", "Remarks"];
        var workbook = XLSX.utils.book_new();
        var worksheet = XLSX.utils.json_to_sheet(excelData, { header: headers });
        XLSX.utils.book_append_sheet(workbook, worksheet, 'Inventory');
        worksheet['!cols'] = headers.map(() => ({ wch: 15 }));

        var excelDataBinary = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
        var blob = new Blob([excelDataBinary], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

        saveAs(blob, 'inventory_list.xlsx');
        swal("Excel Downloaded Successfully", "", "success");
    } else {
        swal("No Data", "No records found to export.", "warning");
    }

    $(this).prop('disabled', false).text('Export to Excel');
});

                $(".common_modal_btn").click(function() {
                    $("#commonmodal").modal('show');
                });
            </script>
        </body>
    </div>
    <div class="content-backdrop fade"></div>
</div>
</div>
@endsection
@endforeach
@else
<script>
window.location = "{{ url('admin/login')}}";
</script>
@endif
