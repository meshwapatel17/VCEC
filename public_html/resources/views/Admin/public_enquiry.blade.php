<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Enquiry Form | VCEC</title>
    <link rel="icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="shortcut icon" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="apple-touch-icon" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
        }
        .form-wrapper { 
            background: #ffffff; 
            border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            padding: 50px; 
            margin-top: 40px; 
            margin-bottom: 40px; 
        }
        .institute-logo { 
            max-height: 90px; 
            margin-bottom: 15px; 
        }
        .institute-title { 
            font-weight: 700; 
            color: #1a365d; 
            font-size: 26px; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .institute-subtitle { 
            color: #6c757d; 
            font-size: 16px; 
            margin-bottom: 40px; 
        }
        .section-title { 
            font-size: 17px; 
            font-weight: 600; 
            color: #2c3e50; 
            border-bottom: 2px solid #2980b9;
            padding-bottom: 8px; 
            margin-bottom: 25px; 
            margin-top: 35px; 
        }
        .form-label { 
            font-weight: 600; 
            color: #495057; 
            font-size: 14px; 
            margin-bottom: 8px;
        }
        .required::after { 
            content: " *"; 
            color: #e74c3c; 
        }
        .form-control, .form-select { 
            border-radius: 5px; 
            border: 1px solid #ced4da; 
            padding: 10px 15px; 
            font-size: 14px; 
            background-color: #fdfdfd;
        }
        .form-control:focus, .form-select:focus { 
            border-color: #3498db; 
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15); 
            background-color: #ffffff;
        }
        .btn-submit {
            background-color: #2980b9;
            border-color: #2980b9;
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background-color: #1c6392;
            border-color: #1c6392;
        }
        .btn-submit:disabled {
            background-color: #95a5a6;
            border-color: #95a5a6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="form-wrapper">
                <!-- Branding Header -->
                <div class="text-center">
                    <img src="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827" alt="VCEC" class="institute-logo" style="max-height: 90px; object-fit: contain;">
                    <h2 class="institute-title">VCEC (VIDHYARTHI CAREER EDUCATION CENTER)</h2>
                    <p class="institute-subtitle">Online Enquiry Application Form</p>
                </div>

                <!-- Hidden Success Message (Triggered via JS) -->
                <div id="success-alert" class="alert alert-success alert-dismissible fade show mt-3" style="display: none;" role="alert">
                    <strong>Thank you!</strong> Your enquiry has been submitted successfully. We will get back to you soon.
                    <button type="button" class="btn-close" onclick="document.getElementById('success-alert').style.display='none'" aria-label="Close"></button>
                </div>

                <form method="post" action="{{ route('public.enquiry.store') }}" id="admission_enquiry_form">
                    @csrf
                    
                    <!-- Hidden Controller Fields -->
                    <input type="hidden" name="affiliate_id" value="{{ $affiliate_id ?? '' }}">
                    <input type="hidden" name="staff_id" value=""> 
                    <input type="hidden" name="source" value="Web Form">
                    <input type="hidden" name="status" value="Active">
                    <input type="hidden" name="demo_taken" value="No">
                    <input type="hidden" name="enquiry_category" value="Medium">
                    <input type="hidden" name="follow_date" value="">
                    <input type="hidden" name="next_date" value="">
                    
                    <!-- Section 1: Personal Details -->
                    <h4 class="section-title mt-0">Personal Details</h4>
                    <div class="row">
                        @if(isset($affiliate_id) && $affiliate_id == '2834')
                            <div class="form-group mb-4 col-md-6">
                                <label class="form-label required">First Name</label>
                                <input class="form-control" type="text" name="name" required placeholder="Enter First Name"/>
                            </div>
                            <div class="form-group mb-4 col-md-6">
                                <label class="form-label required">Last Name</label>
                                <input class="form-control" type="text" name="l_name" required placeholder="Enter Last Name"/>
                            </div>
                        @else
                            <div class="form-group mb-4 col-md-6">
                                <label class="form-label required">Full Name</label>
                                <input class="form-control" type="text" name="name" required placeholder="Enter Full Name"/>
                            </div>
                            <!-- Hidden l_name to prevent null errors in controller if needed -->
                            <input type="hidden" name="l_name" value="">
                        @endif

                        <div class="form-group mb-4 col-md-6">
                             <label class="form-label required">Email</label>
                             <input class="form-control" type="email" name="email" required placeholder="Enter Email Address"/>
                        </div>
                        
                        <div class="form-group mb-4 col-md-6">
                             <label class="form-label required">Phone Number</label>
                             <input class="form-control" type="text" name="phone" required oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" title="Exact 10 Digits" minlength="10" maxlength="10" placeholder="10-digit Mobile Number"/>
                        </div>
                    </div>

                    <!-- Section 2: Enquiry Details -->
                    <h4 class="section-title">Enquiry Details</h4>
                    <div class="row">
                        <div class="form-group mb-4 col-md-6">
                            <label class="form-label required">Enquire For Course Or Class</label>
                            <select class="form-select" name="subject" required>
                                <option selected disabled value="">Select Course/Training</option>
                                <option value="Course">Course</option>
                                <option value="Training">Training</option>
                                @foreach($enquiry_reason as $data)
                                    <option value="{{$data->reason}}">{{$data->reason}}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mb-4 col-md-6">
                            <label class="form-label required">Enquiry Date</label>
                            <input class="form-control" type="date" name="enquiry_date" required value="{{ date('Y-m-d') }}"/>
                        </div>
                        
                        @if(isset($affiliate_id) && $affiliate_id == '2834')
                            <div class="form-group mb-4 col-md-6">
                                <label class="form-label required">Location</label>
                                <select class="form-select" name="location" required>
                                    <option selected disabled value="">Select Location</option>
                                    @foreach($admission_location as $data)
                                        <option value="{{$data->location_name}}">{{$data->location_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    <!-- Section 3: Address & Additional Info -->
                    <h4 class="section-title">Address & Additional Details</h4>
                    <div class="row">
                        <div class="form-group mb-4 col-md-6">
                            <label class="form-label">City</label>
                            <input class="form-control" type="text" name="city" placeholder="e.g. Ahmedabad"/>
                        </div>
                        
                        <div class="form-group mb-4 col-md-6">
                            <label class="form-label">State</label>
                            <input class="form-control" type="text" name="state" placeholder="e.g. Gujarat"/>
                        </div>
                        
                        <div class="col-md-12 form-group mb-4">
                            <label class="form-label">Full Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Enter complete address"></textarea>
                        </div>
                        
                        <div class="col-md-12 form-group mb-4">
                             <label class="form-label">Remarks / Message</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Any specific questions or remarks?"></textarea>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary btn-lg btn-submit px-5 py-2" id="submit_btn">Submit Application</button>
                        </div>
                    </div>

                </form>
            </div>
            
        </div>
    </div>
</div>

<!-- Include Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AJAX Form Submission Script -->
<script>
    document.getElementById('admission_enquiry_form').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent normal page refresh
        
        let form = this;
        let submitBtn = document.getElementById('submit_btn');
        let successAlert = document.getElementById('success-alert');
        let formData = new FormData(form);

        // Change button state to loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Submitting...';

        // Send AJAX request
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest' // Tells Laravel it's an AJAX request
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success === 'success') {
                // Show success message, reset form, scroll to top
                successAlert.style.display = 'block';
                form.reset();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                alert('Something went wrong. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('A network error occurred. Please check your connection and try again.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Submit Application';
        });
    });
</script>

</body>
</html>