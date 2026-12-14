<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - {{ $adminlogin->business_name ?? 'Institute' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 40px;
            margin-top: 40px;
            margin-bottom: 40px;
        }
        .institute-logo {
            max-height: 100px;
            max-width: 250px;
            object-fit: contain;
        }
        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            margin-top: 35px;
            margin-bottom: 25px;
        }
        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #444;
        }
        .form-control, .form-select {
            border-radius: 6px;
            font-size: 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .btn-submit {
            background-color: #3498db;
            border: none;
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background-color: #2980b9;
        }
        .asterisk {
            color: #e74c3c;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="form-container">
                
                <!-- Header -->
                <div class="text-center mb-4">
                    @if(!empty($adminlogin->logo))
                        <img src="{{ $adminlogin->logo }}" class="institute-logo mb-3" alt="Institute Logo">
                    @endif
                    <h2 class="fw-bold" style="color: #2c3e50;">{{ strtoupper($adminlogin->business_name ?? 'INSTITUTE') }}</h2>
                    <p class="text-muted">Online Admission Application Form</p>
                </div>

                <form id="public_admission_form" enctype="multipart/form-data">
                    @csrf
                    <!-- Hidden Affiliate ID required by your backend -->
                    <input type="hidden" name="affiliate_id" value="{{ $adminlogin->id }}">

                    <!-- Personal Details -->
                    <div class="section-title">Personal Details</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name <span class="asterisk">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Enter First Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name <span class="asterisk">*</span></label>
                            <input type="text" name="l_name" class="form-control" required placeholder="Enter Last Name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option selected disabled>Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Blood Group</label>
                            <input type="text" name="blood_group" class="form-control" placeholder="e.g. O+">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Religion</label>
                            <select name="religion" class="form-select">
                                <option selected disabled>Select Religion</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Muslim">Muslim</option>
                                <option value="Christian">Christian</option>
                                <option value="Sikh">Sikh</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option selected disabled>Select Category</option>
                                @foreach($student_category as $cat)
                                    <option value="{{ $cat->category }}">{{ $cat->category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Parents Information -->
                    <div class="section-title">Parents Information</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Father/Guardian's Name</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Enter Father's Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mother's Name</label>
                            <input type="text" name="mother_name" class="form-control" placeholder="Enter Mother's Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Father's Occupation</label>
                            <input type="text" name="father_occuption" class="form-control" placeholder="Occupation">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mother's Occupation</label>
                            <input type="text" name="mother_occupation" class="form-control" placeholder="Occupation">
                        </div>
                    </div>

                    <!-- Identity Details -->
                    <div class="section-title">Identity Details (Optional)</div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Student Aadhar No.</label>
                            <input type="text" name="student_adhar_no" class="form-control" maxlength="12" placeholder="12 Digits">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Father Aadhar No.</label>
                            <input type="text" name="father_adhar_no" class="form-control" maxlength="12" placeholder="12 Digits">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mother Aadhar No.</label>
                            <input type="text" name="mother_adhar_no" class="form-control" maxlength="12" placeholder="12 Digits">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Family ID</label>
                            <input type="text" name="family_id" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SRN No.</label>
                            <input type="text" name="srn_no" class="form-control">
                        </div>
                    </div>

                    <!-- Contact & Address -->
                    <div class="section-title">Contact & Address</div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Student Mobile <span class="asterisk">*</span></label>
                            <input type="text" name="phone" class="form-control" required pattern="[0-9]{10}" maxlength="10" placeholder="10 Digits">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Father's Mobile</label>
                            <input type="text" name="father_phone" class="form-control" pattern="[0-9]{10}" maxlength="10" placeholder="10 Digits">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mother's Mobile</label>
                            <input type="text" name="mother_phone" class="form-control" pattern="[0-9]{10}" maxlength="10" placeholder="10 Digits">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="student@example.com">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Residence Address <span class="asterisk">*</span></label>
                            <textarea name="address" class="form-control" rows="2" required placeholder="Full Address"></textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pin Code</label>
                            <input type="text" name="pin_code" class="form-control">
                        </div>
                    </div>

                    <!-- Academic Details -->
                    <div class="section-title">Previous Academic Details</div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Education Qualification</label>
                            <input type="text" name="edu_qualification" class="form-control" placeholder="e.g. 10th Passed">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Previous School Name & Address</label>
                            <textarea name="school_name_address" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Prev. Class Marks (%)</label>
                            <input type="text" name="previous_marks_percentage" class="form-control" placeholder="e.g. 85%">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Science Marks</label>
                            <input type="text" name="science_marks" class="form-control" placeholder="e.g. 90">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Maths Marks</label>
                            <input type="text" name="maths_marks" class="form-control" placeholder="e.g. 88">
                        </div>
                    </div>

                    <!-- Admission Selection -->
                    <div class="section-title">Admission Selection</div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                {{ $adminlogin->id == '2977' ? 'Course' : 'Class' }} <span class="asterisk">*</span>
                            </label>
                            <select name="standard[]" class="form-select" required>
                                <option selected disabled>Select...</option>
                                @foreach($student_class as $class)
                                    <option value="{{ $class->class_name }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                {{ $adminlogin->id == '2977' ? 'Batch' : 'Section' }}
                            </label>
                            <select name="section" class="form-select">
                                <option selected disabled>Select...</option>
                                @foreach($student_section as $sec)
                                    <option value="{{ $sec->section }}">{{ $sec->section }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Admission Session</label>
                            <select name="session_name" class="form-select">
                                <option selected disabled>Select...</option>
                                @foreach($admission_session as $session)
                                    <option value="{{ $session->session_name }}">{{ $session->session_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Location</label>
                            <select name="location" class="form-select">
                                <option selected disabled>Select Location...</option>
                                @foreach($admission_location as $loc)
                                    <option value="{{ $loc->location_name }}">{{ $loc->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Transfer To</label>
                            <select name="transfer_name" class="form-select">
                                <option selected disabled>Select Transfer...</option>
                                @foreach($student_transfer as $trans)
                                    <option value="{{ $trans->transfer }}">{{ $trans->transfer }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">How did you find out about us?</label>
                            <select name="source" class="form-select">
                                <option selected disabled>Select Source...</option>
                                @foreach($sources as $src)
                                    <option value="{{ $src->source }}">{{ $src->source }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Document Uploads -->
                    <div class="section-title">Document Uploads</div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Student Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">ID Proof</label>
                            <input type="file" name="id_proof" class="form-control" accept="image/*,application/pdf">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Address Proof</label>
                            <input type="file" name="address_proof" class="form-control" accept="image/*,application/pdf">
                        </div>
                    </div>

                    <div class="form-check mt-4 mb-4">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label text-muted" for="termsCheck">
                            I declare that all the information provided above is true and accurate to the best of my knowledge. I agree to abide by the terms and conditions of the institute.
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-2">
                        <button type="submit" class="btn btn-submit text-white w-100 fw-bold shadow-sm" id="btn_submit">
                            Submit Application
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script>
$(document).ready(function() {
    $('#public_admission_form').submit(function(e) {
        e.preventDefault(); 
        
        // Disable button to prevent multiple clicks
        $("#btn_submit").prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting... Please wait');

        var formData = new FormData(this);

        $.ajax({
            type: "POST",
            url: "{{ url('/public/submit-admission') }}", // Points to your add_admission function Route
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json', 
            success: function(data) {
                if(data.success) {
                    swal("Application Submitted!", "Your admission form has been successfully submitted.", "success")
                    .then(() => {
                        window.location.reload(); 
                    });
                } else {
                    swal("Submission Failed", data.message || "Something went wrong.", "error");
                    $("#btn_submit").prop('disabled', false).html('Submit Application');
                }
            },
            error: function(err) {
                swal("Network Error!", "Could not connect to the server. Please try again.", "error");
                $("#btn_submit").prop('disabled', false).html('Submit Application');
            }
        });
    }); 
});
</script>

</body>
</html>