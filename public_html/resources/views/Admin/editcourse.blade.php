@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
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
     
     table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
     }

     td, th {
        border: 1px solid #dddddd;
        text-align: left;
     }

     tr:nth-child(even) {
        background-color: #dddddd;
     }

     @media only screen and (max-width: 600px) {
        #main{ margin-top:6rem; }   
     }

     .select2-container--default .select2-selection--multiple{
        min-height: 42px !important;
        background-color: white !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 8px !important;
        padding: 5px;
     }

     body{ font-size:12px !important; }
     tbody{ color:#000 !important; }
     form{ color:#000 !important; }

     input, select {
        height: unset !important;
        line-height: unset !important;
     }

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
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-modern p-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                                <h4 class="fw-bold m-0 text-primary">✏️ Update Your Course</h4>
                            </div>

                            <input type="hidden" name="selected_payment_mode" id="selected_payment_qr" value="{{$editcourse->payment_qr ?? ''}}"/>
                            <input type="hidden" name="selected_payment_mode" id="selected_payment_upiid" value="{{$editcourse->upi_id ?? ''}}"/>
                            
                            <form method="POST" enctype="multipart/form-data" id="update_course" action="javascript:void(0);">
                                @csrf
                                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                                <input type="hidden" name="id" value="{{$editcourse->id}}">
                                
                                <div class="row">
                                    <div class="col-lg-4 mb-3">
                                        <label class="form-label mb-10">Course Thumbnail <span class="asterisk">*</span></label>
                                        <input type="file" name="thumbnail" accept="image/*" class="form-control" onchange="loadFile(event)" />
                                        <br>
                                        <img src="{{$editcourse->thumbnail}}" height="80px" width="80px" class="rounded border mt-2" alt="Thumbnail">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Course or Subject Name <span class="asterisk">*</span></label>
                                        <input type="text" value="{{$editcourse->course_name}}" class="form-control" name="course_name">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Course Type <span class="asterisk">*</span></label>
                                        <select class="form-select" name="course_type">
                                            <option value="{{$editcourse->course_type}}" selected>{{$editcourse->course_type}}</option>
                                            <option value="online">Online</option>
                                            <option value="offline">Offline</option>
                                            <option value="both">Both</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label mb-10">Full Overview or Description <span class="asterisk">*</span></label>
                                    <textarea name="description" rows="4" class="form-control">{{$editcourse->description}}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Language <span class="asterisk">*</span></label>
                                        <select class="form-control multi_lang_select" name="language[]" multiple="multiple">
                                            <optgroup label="Popular Indian Languages">
                                                <option value="Hindi">Hindi</option>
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
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Want to provide Certificate of Completion? <span class="asterisk">*</span></label>
                                        <select class="form-select" name="certificate">
                                            <option value="{{$editcourse->certificate}}" selected>{{$editcourse->certificate}}</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Selling Price <span class="asterisk">*</span></label>
                                        <input class="form-control" value="{{$editcourse->price}}" name="price" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Discount (%) <small class="text-success">(Optional)</small></label>
                                        <input type="text" value="{{$editcourse->discount}}" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" name="discount" min="0" max="100" maxlength="5">
                                        <input type="hidden" name="course_final_amount" id="course_final_amount">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Duration (In Months) <span class="asterisk">*</span></label>
                                        <input type="text" value="{{$editcourse->duration}}" class="form-control" name="duration" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="2">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Hours <small class="text-success">(Optional)</small></label>
                                        <input type="text" value="{{$editcourse->hour}}" class="form-control" name="hour" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Total Chapters or Sessions <small class="text-success">(Optional)</small></label>
                                        <input type="text" value="{{$editcourse->chapters}}" class="form-control" name="chapters" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Total Video Lectures</label>
                                        <input type="text" value="{{$editcourse->lectures}}" class="form-control" name="lectures" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="3">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Online Price <small class="text-success">(Optional)</small></label>
                                        <input class="form-control" name="online_price" value="{{$editcourse->online_price}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Offline Price <small class="text-success">(Optional)</small></label>
                                        <input class="form-control" name="offline_price" value="{{$editcourse->offline_price}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Course Mode <small class="text-success">(Optional)</small></label>
                                        <select class="form-select" name="course_learning_type">
                                            <option value="{{$editcourse->course_learning_type}}" selected>{{$editcourse->course_learning_type}}</option>
                                            <option value="Online Classes">Online Classes</option>
                                            <option value="Recorded Classes">Recorded Classes</option>
                                            <option value="Offline Classes">Offline Classes</option>
                                            <option value="PDF Course">PDF Course</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label class="form-label mb-10">Payment Mode <small class="text-success">(Optional)</small></label>
                                        <select class="form-select" name="payment_mode" id="payment_mode">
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

                                <button type="submit" class="btn btn-primary px-4 py-2 mt-2" id="course_btn">Update Course</button>
                            </form>
                        </div>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

                <script>
                    $(document).ready(function() {
                        $('.multi_lang_select').select2({
                            placeholder: "Select languages...",
                            width: '100%'
                        });
                    });

                    // Update Course 
                    $('#update_course').submit(function(e) {
                        $("#course_btn").prop('disabled', true);
                        e.preventDefault();
                        var formData = new FormData(this);
                        $.ajax({
                            type: "POST",
                            url: "{{url('digitalclass/updatecourse')}}",
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            encode: true,
                            success: function(data) {
                                swal("Good job!", "Course Updated Successfully", "success", {
                                    button: "OK",
                                }).then((value) => {
                                    window.location = "/digitalclass/courselist";
                                });
                            },
                            error: function(errResponse) {
                                swal("Something Went Wrong!", "Data not Updated", "error");
                                $("#course_btn").prop('disabled', false);
                            }
                        });
                    });

                    // Get the select element by its id
                    var selectElement = document.getElementById('payment_mode');
                    if(selectElement){
                        selectElement.addEventListener('change', function () {
                            var selectedOption = selectElement.value;
                            var selectedPaymentQrValue = $('#selected_payment_qr').val();
                            var selected_payment_upiid = $('#selected_payment_upiid').val();

                            if(selectedOption == "QR"){
                                $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label mb-10"> Payment QR </label><input class="form-control" name="payment_qr" type="file" accept="image/*"><br><img src="' + selectedPaymentQrValue + '" width="80" class="rounded border mt-1"/><br></div>');
                            } else if(selectedOption == "UPI"){
                                $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label mb-10"> UPI Id </label><input class="form-control" name="upi_id" value="'+selected_payment_upiid+'" type="text"></div>');
                            } else {
                                $('#payment_option').html(''); 
                            }
                        });
                    }
                    
                    $(document).ready(function() {
                        var selectedPaymentQrValue = $('#selected_payment_qr').val();
                        var selected_payment_upiid = $('#selected_payment_upiid').val();
                       
                        if(selectedPaymentQrValue){
                            $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label mb-10"> Payment QR </label><input class="form-control" name="payment_qr" type="file" accept="image/*"><br><img src="' + selectedPaymentQrValue + '" width="80" class="rounded border mt-1"/><br></div>');
                        } else if(selected_payment_upiid){
                            $('#payment_option').html('<div class="col-lg-12 mb-3"><label class="form-label mb-10"> UPI Id </label><input class="form-control" name="upi_id" value="'+selected_payment_upiid+'" type="text"></div>');
                        } else {
                            $('#payment_option').html(''); 
                        }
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
</script> 
@endif