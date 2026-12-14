@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F'); 
$ongoingSeconds = $currentDateTime->format('s'); 
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
@endphp

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
    .dt-button{ float:right; }
    .buttons-html5{ background:unset; border:unset; }
    .dataTables_filter{ margin-bottom:15px; }

    .custom-switch {
      position: relative; display: inline-block; width: 50px; height: 30px;
    }
    .custom-switch input { opacity: 0; width: 0; height: 0; }
    .custom-switch-indicator {
      position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px;
    }
    .custom-switch-indicator:before {
      position: absolute; content: ""; height: 20px; width: 20px; left: 0px; bottom: 5px; background-color: white; transition: .4s; border-radius: 50%;
    }
    input:checked + .custom-switch-indicator { background-color: #2196F3; }
    input:checked + .custom-switch-indicator:before { transform: translateX(26px); }

    #customers { font-family: Arial, Helvetica, sans-serif; border-collapse: collapse; }
    #customers tr{ text-align: center; }
    #customers td, #customers th { border: 1px solid #ddd; padding: 1px; }
    #customers tr:nth-child(even){ background-color: #f2f2f2; text-align: center; }
    #customers tr:hover { background-color: #ddd; }
    #customers th { padding-top: 12px; padding-bottom: 12px; text-align: center; background-color: #c9c9c9; color: white; }

    @media only screen and (max-width: 600px) {
       .select2-container{ width: -webkit-fill-available !important; }
       .select2-container--default .select2-selection--multiple{ width:-webkit-fill-available !important; }
    }
    @media only screen and (min-width: 768px) {
       .select2-container--default .select2-selection--multiple{ width:100% !important; }
    }
    .select2-container--default .select2-selection--multiple{
        min-height: 42px !important; background-color: white !important; border: 1px solid #dee2e6 !important; border-radius: 6px !important; padding: 5px;
    }
    body{ font-size:12px !important; }
    tbody{ color:#000 !important; }
    form{ color:#000 !important; }
    
    .card-modern {
        border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); background: #ffffff;
    }
    .form-control, .form-select {
        border-radius: 8px; border: 1px solid #d9dee3; padding: 10px 15px; font-size: 13px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #696cff; box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.1);
    }
    .form-label { font-weight: 600; color: #566a7f; margin-bottom: 6px; }
    .asterisk { color: #ff6620; font-weight: bold; }
</style>

<div class="layout-page">
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <body>
                <!-- Begin Page Content -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-modern mb-4 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                                <h4 class="fw-bold m-0 text-primary">📚 Add New Course</h4>
                            </div>

                            <form method="POST" enctype="multipart/form-data" id="upload_course" action="javascript:void(0);">
                                @csrf
                                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                                
                                <div class="row">
                                    <div class="col-lg-4 mb-3">
                                        <label class="form-label">Course Image <span class="asterisk">*</span></label>
                                        <input type="file" name="thumbnail" accept="image/*" class="form-control" required>
                                        <small class="text-muted mt-1 d-block">Perfect size: 400x600 (Px)</small>
                                    </div>
                                    <div class="col-lg-5 mb-3">
                                        <label class="form-label">Course or Subject Name <span class="asterisk">*</span></label>
                                        <input type="text" placeholder="Enter course name..." class="form-control" name="course_name" required>
                                    </div>
                                    <div class="col-lg-3 mb-3">
                                        <label class="form-label">Course Type <span class="asterisk">*</span></label>
                                        <select class="form-select" name="course_type" required>
                                            <option value="online" selected>Online</option>
                                            <option value="offline">Offline</option>
                                            <option value="both">Both</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Full Overview or Description <span class="asterisk">*</span></label>
                                    <textarea name="description" rows="3" class="form-control" minlength="100" placeholder="Provide detailed course description (min 100 characters)..." required></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Languages <span class="asterisk">*</span></label>
                                        <select class="form-control multi_lang_select" name="language[]" multiple="multiple" required>
                                            <optgroup label="Popular Indian Languages">
                                                <option value="Hindi" selected>Hindi</option>
                                                <option value="English">English</option>
                                                <option value="Bengali">Bengali</option>
                                                <option value="Marathi">Marathi</option>
                                                <option value="Telugu">Telugu</option>
                                                <option value="Tamil">Tamil</option>
                                                <option value="Gujarati">Gujarati</option>
                                                <option value="Urdu">Urdu</option>
                                                <option value="Kannada">Kannada</option>
                                                <option value="Odia">Odia</option>
                                                <option value="Punjabi">Punjabi</option>
                                                <option value="Malayalam">Malayalam</option>
                                                <option value="Assamese">Assamese</option>
                                                <option value="Maithili">Maithili</option>
                                                <option value="Sanskrit">Sanskrit</option>
                                            </optgroup>
                                            <optgroup label="Other Languages">
                                                <option value="Arabic">Arabic</option>
                                                <option value="French">French</option>
                                                <option value="German">German</option>
                                                <option value="Spanish">Spanish</option>
                                                <option value="Japanese">Japanese</option>
                                                <option value="Korean">Korean</option>
                                                <option value="Chinese">Chinese</option>
                                            </optgroup>
                                        </select>
                                        <small class="text-muted">You can select multiple languages.</small>
                                    </div>

                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Want to provide Certificate of Completion? <span class="asterisk">*</span></label>
                                        <select class="form-select" name="certificate" required>
                                            <option value="" selected disabled>Select Option</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Selling Price <small class="text-success">(Optional)</small></label>
                                        <input placeholder="e.g. 999" class="form-control" name="price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Discount (%) <small class="text-success">(Optional)</small></label>
                                        <input type="text" placeholder="e.g. 10" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="discount" min="0" max="100" maxlength="5">
                                        <input type="hidden" name="course_final_amount" id="course_final_amount">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Duration (In Months) <small class="text-success">(Optional)</small></label>
                                        <input type="text" placeholder="e.g. 6" class="form-control" name="duration" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="2">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Hours <small class="text-success">(Optional)</small></label>
                                        <input type="text" placeholder="e.g. 45" class="form-control" name="hour" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Total Chapters or Sessions <small class="text-success">(Optional)</small></label>
                                        <input type="text" placeholder="e.g. 20" class="form-control" name="chapters" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Total Video Lectures <small class="text-success">(Optional)</small></label>
                                        <input type="text" placeholder="e.g. 50" class="form-control" name="lectures" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Online Price <small class="text-success">(Optional)</small></label>
                                        <input placeholder="e.g. 499" class="form-control" name="online_price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Offline Price <small class="text-success">(Optional)</small></label>
                                        <input placeholder="e.g. 1999" class="form-control" name="offline_price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Course Mode <small class="text-success">(Optional)</small></label>
                                        <select class="form-select" name="course_learning_type">
                                            <option value="Online Classes">Online Classes</option>
                                            <option value="Recorded Classes">Recorded Classes</option>
                                            <option value="Offline Classes">Offline Classes</option>
                                            <option value="PDF Course">PDF Course</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label">Payment Mode <small class="text-success">(Optional)</small></label>
                                        <select class="form-select" name="payment_mode" id="payment_mode">
                                            <option value="Select">Select Mode</option>
                                            <option value="QR">Payment QR</option>
                                            <option value="UPI">UPI Id</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row" id="payment_option"></div>

                                <div class="mb-3 form-check mt-3">
                                    <input type="checkbox" class="form-check-input" id="onhomepage" name="onhomepage" value="yes">
                                    <label class="form-check-label fw-semibold" for="onhomepage">Show On Homepage</label>
                                </div>

                                <button type="submit" class="btn btn-primary px-4 py-2 mt-2" id="course_btn">Publish Course</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card card-modern shadow mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold m-0 text-primary">📋 Courses List</h4>
                            <a class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'courses_list']) }}">
                                <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="excel"/>
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="myTable3" width="100%" cellspacing="0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Course Name</th>
                                        <th>Course Price</th>
                                        <th>Show/Hide</th>
                                        <th>Course Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  @foreach($courses as $key => $data)
                                  <tr>
                                    <td>{{$key+1}}</td>
                                    <td class="fw-semibold">{{$data->course_name}}</td>
                                    <td>₹ {{$data->price}}</td>
                                    <td>
                                       @if($data->active == 1)
                                        <label class="custom-switch">
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="{{$data->id}}" checked>
                                            <span class="custom-switch-indicator"></span>
                                        </label>
                                        @else
                                        <label class="custom-switch">
                                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="{{$data->id}}">
                                            <span class="custom-switch-indicator"></span>
                                        </label>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-label-primary">{{$data->course_type}}</span></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/digitalclass/editcourse/{{$data->id}}" class="btn btn-sm btn-primary">Edit</a>
                                            <form method="post" class="delete_course_form m-0">
                                                @csrf
                                                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                                                <input type="hidden" name="id" value="{{$data->id}}">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                  </tr>
                                  @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </body>
        </div>
        <!-- / Content -->
        <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

<script>
$(document).ready(function() {
    $('.multi_lang_select').select2({
        placeholder: "Select languages...",
        width: '100%'
    });
});

// Course Listing
$('#upload_course').submit(function(e){
    $("#course_btn").prop('disabled', true);
    e.preventDefault(); 
    var formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('digitalclass/listcourses')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode: true,
        success: function(data) {
            swal("Course Listed Successfully!", "", "success", { button: "OK" }).then((value) => {
                location.reload();
            });
            $("#course_btn").prop('disabled', false);
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Data not saved", "error");
            $("#course_btn").prop('disabled', false);
        }
    });
});

// Delete Course 
$(document).on('submit', '.delete_course_form', function(e){
    e.preventDefault(); 
    var formData = new FormData(this);

    swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this course!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                type: "POST",
                url: "{{url('digitalclass/deletecourse')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json', 
                encode: true,
                success: function(data) {
                    swal("Good job!", "Course Deleted Successfully", "success", { button: "OK" }).then((value) => {
                        location.reload();
                    });
                },
                error: function(errResponse) {
                    swal("Something Went Wrong!", "Something went wrong!", "error");
                }
            });
        }
    });
});

// Show And Hide
$('.StatusSwitch').change(function() {
    var isChecked = $(this).is(':checked');
    var switchLabel = this.value;
    var checkedVal = isChecked ? 1 : 0;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
    $.ajax({
        type: 'get',
        url: "{{url('course/status')}}",
        data: {checkedVal: checkedVal, toggleVal: switchLabel},
        success: function(data){}
    });
});

// Payment Mode Dropdown change
var selectElement = document.getElementById('payment_mode');
if(selectElement){
    selectElement.addEventListener('change', function () {
        var selectedOption = selectElement.value;
        if(selectedOption == "QR"){
             $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label">Upload QR Code</label><input class="form-control" name="payment_qr" type="file"></div>');
        } else if(selectedOption == "UPI"){
             $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label">UPI ID</label><input placeholder="e.g. merchant@upi" class="form-control" name="upi_id" type="text"></div>');
        } else {
             $('#payment_option').html(''); 
        }
    });
}
</script>

@endsection
@endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> 
@endif