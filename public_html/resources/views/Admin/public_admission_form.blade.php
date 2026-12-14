<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - {{ strtoupper($student_detail->name ?? 'Student') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #e9ecef;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            padding: 20px;
            font-size: 14px;
        }
        
        /* The main wrapper setup */
        .form-wrapper {
            max-width: 800px;
            background: #fff;
            padding: 40px;
            margin: 0 auto;
            border: 2px solid #000;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-height: 1100px; 
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .content-area {
            flex-grow: 1;
            width: 100%;
        }

        /* Underline style for form values */
        .field-row {
            display: flex;
            margin-bottom: 12px;
            align-items: flex-end;
            width: 100%;
            flex-wrap: wrap; /* Prevents right-side cutoff */
        }
        .label-text {
            font-weight: bold;
            margin-right: 5px;
        }
        .value-text {
            border-bottom: 1px solid #000;
            flex-grow: 1;
            min-height: 22px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            padding-left: 10px;
            color: #333;
        }
        
        .photo-box {
            width: 120px;
            height: 150px;
            border: 1px solid #000;
            text-align: center;
            font-size: 10px;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            float: right;
        }
        .photo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        .header-quotes {
            text-align: center;
            font-weight: bold;
            font-style: italic;
            font-size: 13px;
        }

        /* --- EXACT A4 PRINT OPTIMIZATIONS --- */
        @media print {
            @page {
                size: A4 portrait;
                margin: 5mm; /* Tiny hardware margin */
            }
            html, body { 
                background: #fff; 
                padding: 0; 
                margin: 0;
                width: 210mm;
                height: 297mm;
            }
            .no-print { display: none !important; }
            
            .form-wrapper { 
                width: 198mm !important; /* 210mm minus safe margins */
                height: 285mm !important; /* 297mm minus safe margins */
                border: 2px solid #000 !important; 
                box-shadow: none !important; 
                padding: 25px !important; 
                margin: 0 auto !important; 
                box-sizing: border-box !important;
                font-size: 14px !important; /* Normal font size */
                overflow: hidden !important; /* Forces 1 page */
            }
            
            .field-row {
                margin-bottom: 10px !important; 
            }
            .value-text { 
                border-bottom: 1px solid #000 !important; 
                min-height: 20px !important;
                color: #000 !important;
            }
            .photo-box {
                width: 110px !important; 
                height: 140px !important;
            }
            p {
                margin-bottom: 8px !important;
                line-height: 1.4 !important;
            }
            h3 {
                font-size: 20px !important;
                margin-bottom: 15px !important;
            }
            .signature-section {
                margin-top: auto !important; /* Pins to bottom of the 285mm box */
                padding-top: 10px;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="text-center mb-4 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-lg">🖨️ Print Admission Form</button>
</div>

<div class="form-wrapper">
    
    <!-- TOP CONTENT AREA -->
    <div class="content-area">
        <!-- Header Section -->
        <div class="row mb-3 align-items-center">
            <div class="col-4">
                @if(!empty($adminlogin->logo))
                    <img src="{{ $adminlogin->logo }}" style="max-width:180px; max-height:80px; object-fit: contain;" alt="Institute Logo">
                @else
                    <h3 class="fw-bold">{{ strtoupper($adminlogin->business_name ?? 'INSTITUTE') }}</h3>
                @endif
            </div>
            <div class="col-4 header-quotes">
                <p class="mb-1">"Your success is our Endeavour"</p>
                <p class="mb-0">"Adds Value to Your preparation"</p>
            </div>
            <div class="col-4">
                <div class="photo-box">
                    @if(!empty($student_detail->photo))
                        <img src="{{ $student_detail->photo }}" alt="Student Photo">
                    @else
                        Affix your recent passport size photograph here.
                    @endif
                </div>
            </div>
        </div>

        <!-- Title Section -->
        <div class="field-row" style="width: 250px;">
            <span class="label-text">No:-</span>
            <span class="value-text">{{ strtoupper($student_detail->admission_no ?? '') }}</span>
        </div>

        <h3 class="text-center fw-bold text-decoration-underline mb-3">ADMISSION FORM</h3>

        <!-- Declaration -->
        <p class="mb-2">Respected Sir,</p>
        <p style="text-align: justify;">
            I want to take admission in <strong>{{ $adminlogin->business_name ?? 'VCEC' }}</strong>. I have read the "Terms & Conditions" of the institute mentioned in the given overleaf. I agree to abide by the same. My particulars are given below:
        </p>
        <p class="text-center mb-3">
            <em>(It is compulsory to fill the form clearly in CAPITAL LETTERS only)</em>
        </p>

        <!-- Form Fields -->
        <div class="field-row">
            <span class="label-text">First Name:</span>
            <span class="value-text">{{ strtoupper($student_detail->name ?? '') }}</span>
            
            <span class="label-text ms-3">Last Name:</span>
            <span class="value-text">{{ strtoupper($student_detail->l_name ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Father/Guardian's Name:</span>
            <span class="value-text">{{ strtoupper($student_detail->father_name ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Mother's Name:</span>
            <span class="value-text">{{ strtoupper($student_detail->mother_name ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Parent/Guardian's Occupation: (Father):</span>
            <span class="value-text">{{ strtoupper($student_detail->father_occuption ?? '') }}</span>
            
            <span class="label-text ms-3">(Mother):</span>
            <span class="value-text">{{ strtoupper($student_detail->mother_occupation ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Date of Birth:</span>
            <span class="value-text" style="flex-grow: 0; width: 130px;">{{ $student_detail->dob ?? '' }}</span>
            
            <span class="label-text ms-3">Gender:</span>
            <span class="ms-2 me-3" style="font-weight: bold;">
                {{ ($student_detail->gender ?? '') == 'Male' ? '☑' : '☐' }} Male &nbsp;
                {{ ($student_detail->gender ?? '') == 'Female' ? '☑' : '☐' }} Female
            </span>

            <span class="label-text ms-3">Blood Group:</span>
            <span class="value-text">{{ strtoupper($student_detail->blood_group ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Residence Address:</span>
            <span class="value-text">{{ strtoupper($student_detail->address ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">City:</span>
            <span class="value-text">{{ strtoupper($student_detail->city ?? '') }}</span>
            
            <span class="label-text ms-3">Pin Code:</span>
            <span class="value-text">{{ strtoupper($student_detail->pin_code ?? '') }}</span>
            
            <span class="label-text ms-3">State:</span>
            <span class="value-text">{{ strtoupper($student_detail->state ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Mobile: (Father)</span>
            <span class="value-text">{{ strtoupper($student_detail->father_phone ?? '') }}</span>
            
            <span class="label-text ms-2">(Mother)</span>
            <span class="value-text">{{ strtoupper($student_detail->mother_phone ?? '') }}</span>
            
            <span class="label-text ms-2">(Child)</span>
            <span class="value-text">{{ strtoupper($student_detail->phone ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">E-mail (Parent/Student):</span>
            <span class="value-text">{{ strtoupper($student_detail->email ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">School Name & Address:</span>
            <span class="value-text">{{ strtoupper($student_detail->school_name_address ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">Present Standard:</span>
            <span class="value-text">{{ strtoupper($student_detail->standard ?? '') }}</span>
            
            <span class="label-text ms-3">Marks Obtained (Previous class):</span>
            <span class="value-text" style="flex-grow: 0; min-width: 60px;">{{ strtoupper($student_detail->previous_marks_percentage ?? '') }}</span>
            <span class="label-text">%</span>
        </div>

        <div class="field-row">
            <span class="label-text">Marks Obtained (Previous Class): Science & Mathematics Agg.</span>
            <span class="value-text" style="flex-grow: 0; min-width: 50px;">
                @if(!empty($student_detail->science_marks) && !empty($student_detail->maths_marks))
                    {{ number_format(($student_detail->science_marks + $student_detail->maths_marks) / 2, 2) }}
                @endif
            </span>
            <span class="label-text">%</span>
            
            <span class="label-text ms-2">(Science)</span>
            <span class="value-text" style="flex-grow: 0; min-width: 50px;">{{ strtoupper($student_detail->science_marks ?? '') }}</span>
            
            <span class="label-text ms-2">(Mathematics)</span>
            <span class="value-text" style="flex-grow: 0; min-width: 50px;">{{ strtoupper($student_detail->maths_marks ?? '') }}</span>
        </div>

        <div class="field-row">
            <span class="label-text">How did you found out about {{ explode(' ', $adminlogin->business_name ?? 'Ascent')[0] }}?:</span>
            <span class="value-text">{{ strtoupper($student_detail->source ?? '') }}</span>
        </div>

        <!-- Custom Fields -->
        @if(!empty($customFields) && count($customFields) > 0)
            @foreach($customFields as $field)
                <div class="field-row">
                    <span class="label-text">{{ $field->field_name }}:</span>
                    <span class="value-text">{{ strtoupper($field->value ?? '') }}</span>
                </div>
            @endforeach
        @endif
    </div>

    <!-- BOTTOM SIGNATURE AREA -->
    <div class="row signature-section">
        <div class="col-6">
            <div class="field-row" style="width: 250px;">
                <span class="label-text">Date:</span>
                <span class="value-text">
                    {{ !empty($student_detail->admission_date) ? date('d-m-Y', strtotime($student_detail->admission_date)) : '' }}
                </span>
            </div>
        </div>
        <div class="col-6 text-end text-center d-flex flex-column align-items-end justify-content-end">
            <p class="mb-5 me-5 fw-bold">Yours Sincerely,</p>
            <div style="border-top: 1px solid #000; width: 200px;"></div>
            <p class="mt-1 fw-bold" style="width: 200px; text-align: center;">(Signature of the Parent)</p>
        </div>
    </div>

</div>

</body>
</html>