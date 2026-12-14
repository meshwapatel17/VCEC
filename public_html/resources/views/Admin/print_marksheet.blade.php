<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Marksheet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
        <link rel="icon" type="image/png" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">
      <link rel="shortcut icon" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">
      <link rel="apple-touch-icon" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', Arial, sans-serif;
            color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .main-container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            padding: 20px;
        }

        .marksheet-wrapper {
            width: 100%;
            max-width: 800px;
            margin: 0 auto; /* Perfectly centers the card on screen and in PDF */
            background: #fff;
            padding: 30px;
            border: 2px solid #000;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            position: relative;
            box-sizing: border-box;
        }

        /* Strong academic borders */
        .table-bordered { border: 2px solid #000 !important; }
        .table-bordered td, .table-bordered th { border: 1px solid #000 !important; vertical-align: middle; }
        
        .header-title { font-size: 26px; font-weight: 800; text-transform: uppercase; color: #000; letter-spacing: 1px; }
        .header-subtitle { font-size: 18px; font-weight: 600; text-transform: uppercase; color: #444; text-decoration: underline; }
        
        .student-info-section { border-bottom: 2px solid #000; border-top: 2px solid #000; padding: 10px 0; margin-bottom: 15px; }
        .info-text { font-size: 14px; margin-bottom: 3px; }
        .info-label { font-weight: 700; text-transform: uppercase; display: inline-block; width: 110px; }
        
        .marks-table th { background-color: #f8f9fa !important; font-size: 12px; text-transform: uppercase; padding: 8px; }
        .marks-table td { font-size: 14px; padding: 6px 10px; }
        
        .signature-line { border-top: 1px solid #000; width: 80%; margin: 0 auto; margin-top: 45px; padding-top: 5px; font-size: 12px; font-weight: 700; text-transform: uppercase; }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            width: 50%;
            z-index: 0;
            pointer-events: none;
        }

        .content-z { position: relative; z-index: 1; }

        @media print {
            body { background-color: #fff; display: block; }
            .main-container { padding: 0; max-width: 100%; }
            .marksheet-wrapper { box-shadow: none; border: 2px solid #000; margin: 0 auto; width: 100%; max-width: 100%; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        
        <!-- Print Button -->
        <div class="text-center mb-3 no-print">
            <button class="btn btn-primary px-4 py-2 fw-bold shadow-sm" id="print_btn">
                Download / Print Marksheet
            </button>
        </div>

        <div class="marksheet-wrapper" id="marksheet_div">
            
            <!-- Optional Watermark -->
            @if(!empty($school_detail->logo))
                <img src="{{ $school_detail->logo }}" class="watermark" alt="watermark">
            @endif

            <div class="content-z">
                
                <!-- 1. HEADING: Logo, Institute Name, Test Name -->
                <div class="text-center mb-3">
                    @if(!empty($school_detail->logo))
                        <img src="{{ $school_detail->logo }}" style="max-height: 85px; max-width: auto; margin-bottom: 8px;" alt="Institute Logo">
                    @endif
                    <h1 class="header-title mb-1">{{ $school_detail->business_name ?? $mark_detail->board_name ?? 'INSTITUTE NAME' }}</h1>
                    <h2 class="header-subtitle mb-0">{{ $mark_detail->examination_name ?? 'EXAMINATION / TEST NAME' }}</h2>
                </div>

                <!-- 2. HEADING: Student Name, Date, and other details -->
                <div class="student-info-section row mx-0 bg-light">
                    <div class="col-7">
                        <div class="info-text"><span class="info-label">Student Name</span> : <span class="fw-bold">{{ strtoupper($student_detail->name ?? 'N/A') }}</span></div>
                        <div class="info-text"><span class="info-label">Father's Name</span> : {{ strtoupper($student_detail->father_name ?? 'N/A') }}</div>
                        <div class="info-text mb-0"><span class="info-label">Mother's Name</span> : {{ strtoupper($student_detail->mother_name ?? 'N/A') }}</div>
                    </div>
                    <div class="col-5">
                        <div class="info-text"><span class="info-label" style="width: 70px;">Date</span> : <span class="fw-bold">{{ !empty($mark_detail->exam_date) ? \Carbon\Carbon::parse($mark_detail->exam_date)->format('d M Y') : (!empty($mark_detail->created_at) ? \Carbon\Carbon::parse($mark_detail->created_at)->format('d M Y') : \Carbon\Carbon::now()->format('d M Y')) }}</span></div>
                        <div class="info-text"><span class="info-label" style="width: 70px;">Roll No</span> : <span class="fw-bold">{{ $student_detail->roll_no ?? 'N/A' }}</span></div>
                        <div class="info-text mb-0"><span class="info-label" style="width: 70px;">Class/Sec</span> : {{ strtoupper($student_detail->standard ?? '') }} {{ !empty($student_detail->section) ? '('.strtoupper($student_detail->section).')' : '' }}</div>
                    </div>
                </div>

                <!-- Marks Table Section -->
                <table class="table table-bordered marks-table mb-3">
                    <thead class="text-center">
                        <tr>
                            <th width="10%">S.NO</th>
                            <th width="50%" class="text-start">SUBJECTS</th>
                            <th width="20%">MAX MARKS</th>
                            <th width="20%">MARKS OBTAINED</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $index => $sub)
                            <tr>
                                <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                <td class="text-start fw-bold">{{ strtoupper($sub['subject_name'] ?? '') }}</td>
                                <td class="text-center">{{ $sub['max_mark'] ?? '-' }}</td>
                                <td class="text-center">{{ $sub['obtained_theory'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">No marks data recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-light fw-bold text-center" style="border-top: 2px solid #000;">
                        <tr>
                            <td colspan="2" class="text-end pe-3">GRAND TOTAL</td>
                            <td>{{ $total_max }}</td>
                            <td class="text-success">{{ $total_obtained }}</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Result Section -->
                <div class="row mb-4 align-items-center border border-2 border-dark mx-0 py-2 bg-light">
                    <div class="col-6 text-start">
                        <h5 class="mb-0 fw-bold" style="font-size: 15px;">PERCENTAGE: {{ number_format($percentage, 2) }}%</h5>
                    </div>
                    <div class="col-6 text-end">
                        <h5 class="mb-0 fw-bold" style="font-size: 15px;">RESULT: 
                            <span class="{{ $result_status == 'PASS' ? 'text-success' : 'text-danger' }}">{{ $result_status }}</span>
                        </h5>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="row text-center mt-4 pt-2">
                    <div class="col-4">
                        <div class="signature-line">Class Teacher</div>
                    </div>
                    <div class="col-4">
                        <div class="signature-line">Exam Controller</div>
                    </div>
                    <div class="col-4">
                        <div class="signature-line">Principal / Director</div>
                    </div>
                </div>

                <!-- Legal Notes -->
                <div class="mt-4 pt-2 border-top">
                    <p style="font-size: 11px; color: #555; margin-bottom: 3px;"><strong>Disclaimer:</strong></p>
                    <p style="font-size: 9px; color: #777; margin-bottom: 1px;">1. This is a computer-generated document directly from the institutional database.</p>
                    <p style="font-size: 9px; color: #777; margin-bottom: 0;">2. Any unauthorized alteration, forgery, or falsification of the content of this document is strictly prohibited.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $('#print_btn').click(function(){
            const marksheet = document.getElementById("marksheet_div");
            
            var btn = $(this);
            var originalText = btn.text();
            btn.text('Generating PDF...').prop('disabled', true);

            var opt = {
                margin: [0.4, 0.4, 0.4, 0.4], // Balanced uniform margins so it centers properly
                filename: 'Marksheet_{{ $student_detail->roll_no ?? "Student" }}.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: { scale: 2, useCORS: true }, 
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().from(marksheet).set(opt).toPdf().get('pdf').then(function(pdf) {
                var pdfBlobUrl = pdf.output('bloburl'); 
                var printWindow = window.open(pdfBlobUrl, '_blank'); 
                
                printWindow.onload = function() {
                    printWindow.print(); 
                };
                
                btn.text(originalText).prop('disabled', false);
            });
        });
    </script>
</body>
</html>