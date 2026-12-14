@php
$receiptNo = !empty($invoice->manual_receipet)
    ? $invoice->manual_receipet
    : ($invoice->receipet_no ?? '');

$receiptDate = !empty($invoice->date)
    ? \Carbon\Carbon::parse($invoice->date)->format('d-m-Y')
    : '-';

$nextDueDate = !empty($student_details->next_due_date)
    ? \Carbon\Carbon::parse($student_details->next_due_date)->format('d-m-Y')
    : null;

$submittedFee = (float) ($invoice->submited_fee ?? 0);
$transportAmount = (float) ($invoice->transport_amount ?? 0);
$otherAmount = (float) ($invoice->other_amount ?? 0);
$fineAmount = (float) ($invoice->fines ?? 0);
$grandTotalAmount = (float) ($grand_total ?? (
    $submittedFee + $transportAmount + $otherAmount + $fineAmount
));

$transactionLabel = !empty($invoice->cheque_no)
    ? 'Cheque No.'
    : 'Transaction ID';

$transactionValue = !empty($invoice->cheque_no)
    ? $invoice->cheque_no
    : ($invoice->transaction_id ?? '-');

$logo = $adminlogin->logo ?? '';
$studentCopyEnabled = (int) ($invoice->student_copy ?? 0) === 1;



@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>Payment Receipt #{{ $receiptNo }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root{
            --receipt-primary:{{ $adminlogin->color ?? '#5f63f2' }};
            --receipt-primary-dark:#3137a8;
            --receipt-bg:#f5f7fb;
            --receipt-surface:#ffffff;
            --receipt-heading:#172033;
            --receipt-text:#526076;
            --receipt-muted:#8a94a6;
            --receipt-border:#dfe5ee;
            --receipt-success:#168c60;
            --receipt-danger:#d64a62;
        }

        *{
            box-sizing:border-box;
        }

        html,
        body{
            margin:0;
            padding:0;
            background:var(--receipt-bg);
            font-family:'Inter',sans-serif;
            color:var(--receipt-text);
        }

        body{
            padding:24px;
        }

        .receipt-page{
            width:100%;
            max-width:820px;
            margin:0 auto;
        }

        .receipt-actions{
            margin-bottom:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            flex-wrap:wrap;
        }

        .receipt-btn{
            min-height:42px;
            padding:10px 16px;
            border:0;
            border-radius:11px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            color:#fff;
            background:linear-gradient(
                135deg,
                var(--receipt-primary),
                var(--receipt-primary-dark)
            );
            font:700 13px 'Inter',sans-serif;
            cursor:pointer;
            box-shadow:0 10px 24px rgba(56,61,185,.18);
        }

        .receipt-btn.secondary{
            color:var(--receipt-heading);
            background:#fff;
            border:1px solid var(--receipt-border);
            box-shadow:none;
        }

        .receipt-sheet{
            width:100%;
            background:#fff;
            box-shadow:0 22px 60px rgba(16,24,40,.12);
        }

        .receipt-copy{
            position:relative;
            min-height:520px;
            padding:26px 28px 22px;
            overflow:hidden;
            border:1px solid var(--receipt-border);
            background:#fff;
        }

        .receipt-copy + .receipt-copy{
            border-top:2px dashed #bfc7d3;
        }

        .receipt-copy::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:7px;
            background:linear-gradient(
                90deg,
                var(--receipt-primary),
                var(--receipt-primary-dark)
            );
        }

        .receipt-copy-label{
            position:absolute;
            top:18px;
            right:22px;
            padding:6px 10px;
            border-radius:999px;
            color:var(--receipt-primary);
            background:#eef0ff;
            font-size:9px;
            font-weight:800;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .receipt-header{
            padding-top:8px;
            display:grid;
            grid-template-columns:90px minmax(0,1fr) 170px;
            gap:18px;
            align-items:center;
        }

        .receipt-logo{
            width:86px;
            height:86px;
            display:grid;
            place-items:center;
            overflow:hidden;
            border:1px solid var(--receipt-border);
            border-radius:16px;
            background:#fff;
        }

        .receipt-logo img{
            width:100%;
            height:100%;
            padding:7px;
            object-fit:contain;
        }

        .receipt-institute{
            min-width:0;
        }

        .receipt-institute h1{
            margin:0;
            color:var(--receipt-heading);
            font-size:24px;
            line-height:1.2;
            font-weight:800;
            letter-spacing:-.03em;
        }

        .receipt-institute p{
            margin:7px 0 0;
            color:var(--receipt-muted);
            font-size:11px;
            line-height:1.55;
        }

        .receipt-meta{
            padding:14px;
            border:1px solid var(--receipt-border);
            border-radius:14px;
            background:#f8fafc;
        }

        .receipt-meta-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
            padding:4px 0;
        }

        .receipt-meta-row span{
            color:var(--receipt-muted);
            font-size:9px;
            font-weight:700;
            text-transform:uppercase;
        }

        .receipt-meta-row strong{
            color:var(--receipt-heading);
            font-size:10px;
            text-align:right;
        }

        .receipt-title{
            margin-top:20px;
            padding:11px 14px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            border-radius:13px;
            color:#fff;
            background:linear-gradient(
                135deg,
                var(--receipt-primary),
                var(--receipt-primary-dark)
            );
        }

        .receipt-title h2{
            margin:0;
            font-size:15px;
            font-weight:800;
            letter-spacing:.02em;
            text-transform:uppercase;
        }

        .receipt-title span{
            font-size:10px;
            font-weight:700;
            opacity:.9;
        }

        .receipt-student-grid{
            margin-top:16px;
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:12px;
        }

        .receipt-info-card{
            padding:14px;
            border:1px solid var(--receipt-border);
            border-radius:13px;
            background:#fff;
        }

        .receipt-info-title{
            margin-bottom:8px;
            color:var(--receipt-muted);
            font-size:9px;
            font-weight:800;
            letter-spacing:.06em;
            text-transform:uppercase;
        }

        .receipt-info-row{
            display:grid;
            grid-template-columns:92px minmax(0,1fr);
            gap:8px;
            padding:4px 0;
        }

        .receipt-info-row span{
            color:var(--receipt-muted);
            font-size:10px;
        }

        .receipt-info-row strong{
            min-width:0;
            color:var(--receipt-heading);
            font-size:10px;
            overflow-wrap:anywhere;
        }

        .receipt-table-wrap{
            margin-top:16px;
            overflow:hidden;
            border:1px solid var(--receipt-border);
            border-radius:13px;
        }

        .receipt-table{
            width:100%;
            border-collapse:collapse;
        }

        .receipt-table th{
            padding:10px;
            color:#667085;
            background:#f3f5f8;
            border-bottom:1px solid var(--receipt-border);
            font-size:9px;
            font-weight:800;
            letter-spacing:.04em;
            text-transform:uppercase;
            text-align:left;
        }

        .receipt-table td{
            padding:10px;
            border-bottom:1px solid #edf0f4;
            color:var(--receipt-text);
            font-size:10px;
            vertical-align:middle;
        }

        .receipt-table tbody tr:last-child td{
            border-bottom:0;
        }

        .receipt-table .amount{
            color:var(--receipt-heading);
            font-weight:800;
            text-align:right;
            white-space:nowrap;
        }

        .receipt-summary{
            margin-top:16px;
            display:grid;
            grid-template-columns:minmax(0,1fr) 270px;
            gap:16px;
            align-items:start;
        }

        .receipt-notes{
            padding:14px;
            border:1px solid var(--receipt-border);
            border-radius:13px;
            background:#fbfcff;
        }

        .receipt-notes p{
            margin:0 0 7px;
            color:var(--receipt-text);
            font-size:10px;
            line-height:1.6;
        }

        .receipt-notes p:last-child{
            margin-bottom:0;
        }

        .receipt-notes strong{
            color:var(--receipt-heading);
        }

        .receipt-totals{
            padding:14px;
            border:1px solid var(--receipt-border);
            border-radius:13px;
            background:#fff;
        }

        .receipt-total-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
            padding:6px 0;
            color:var(--receipt-text);
            font-size:10px;
        }

        .receipt-total-row strong{
            color:var(--receipt-heading);
        }

        .receipt-total-row.grand{
            margin-top:5px;
            padding-top:11px;
            border-top:1px solid var(--receipt-border);
            color:var(--receipt-primary);
            font-size:13px;
            font-weight:800;
        }

        .receipt-footer{
            margin-top:16px;
            padding-top:13px;
            display:grid;
            grid-template-columns:minmax(0,1fr) 180px;
            gap:16px;
            align-items:end;
            border-top:1px solid var(--receipt-border);
        }

        .receipt-footer-text{
            color:var(--receipt-muted);
            font-size:9px;
            line-height:1.65;
        }

        .receipt-signature{
            min-height:62px;
            display:flex;
            flex-direction:column;
            justify-content:flex-end;
            text-align:center;
        }

        .receipt-signature-line{
            border-top:1px solid #8e99aa;
            padding-top:5px;
            color:var(--receipt-heading);
            font-size:9px;
            font-weight:700;
        }

        .receipt-watermark{
            position:absolute;
            right:20px;
            bottom:22px;
            color:rgba(95,99,242,.045);
            font-size:54px;
            font-weight:800;
            transform:rotate(-18deg);
            pointer-events:none;
            user-select:none;
        }

        .mobile_receipet{
            display:none;
        }

        @media(max-width:700px){
            body{
                padding:10px;
            }

            .receipt-copy{
                padding:22px 16px 18px;
            }

            .receipt-header{
                grid-template-columns:70px minmax(0,1fr);
            }

            .receipt-logo{
                width:68px;
                height:68px;
            }

            .receipt-meta{
                grid-column:1/-1;
            }

            .receipt-student-grid,
            .receipt-summary,
            .receipt-footer{
                grid-template-columns:1fr;
            }

            .receipt-copy-label{
                top:12px;
                right:12px;
            }

            .receipt-institute h1{
                font-size:18px;
            }
        }

        @media(max-width:768px){
            .print_click{
                display:none;
            }

            .mobile_receipet{
                display:inline-flex;
            }
        }

        @media print{
            @page{
                size:A4 portrait;
                margin:8mm;
            }

            html,
            body{
                background:#fff;
            }

            body{
                padding:0;
            }

            .receipt-actions{
                display:none !important;
            }

            .receipt-page{
                max-width:none;
            }

            .receipt-sheet{
                box-shadow:none;
            }

            .receipt-copy{
                page-break-inside:avoid;
                break-inside:avoid;
            }
        }
    </style>
</head>

<body>
    <input
        type="hidden"
        id="student_copy"
        value="{{ $studentCopyEnabled ? 1 : 0 }}"
    >

    <div class="receipt-page">
        <div class="receipt-actions">
            <button
                type="button"
                class="receipt-btn secondary"
                onclick="window.print()"
            >
                Print Receipt
            </button>

            <button
                type="button"
                class="receipt-btn print_click"
                id="downloadReceipt"
            >
                Download PDF
            </button>

            @if(!empty($invoice->download_url))
                <a
                    href="{{ $invoice->download_url }}"
                    class="receipt-btn mobile_receipet"
                    download
                >
                    Download Receipt
                </a>
            @else
                <button
                    type="button"
                    class="receipt-btn mobile_receipet"
                    id="mobileReceipt"
                    data-id="{{ $invoice->id }}"
                >
                    Download Receipt
                </button>
            @endif
        </div>

        <div class="receipt-sheet" id="invoice">
@php($copyLabel = 'Office Copy')
<section class="receipt-copy">
    <span class="receipt-copy-label">{{ $copyLabel }}</span>

    <div class="receipt-header">
        <div class="receipt-logo">
            @if(!empty($logo))
                <img
                    src="{{ $logo }}"
                    alt="{{ $adminlogin->business_name ?? 'Institute Logo' }}"
                    crossorigin="anonymous"
                >
            @endif
        </div>

        <div class="receipt-institute">
            <h1>{{ $adminlogin->business_name ?? 'Institute Name' }}</h1>

            <p>
                {{ $adminlogin->business_address ?? '' }}
            </p>
        </div>

        <div class="receipt-meta">
            <div class="receipt-meta-row">
                <span>Receipt No.</span>
                <strong>#{{ $receiptNo ?: '-' }}</strong>
            </div>

            <div class="receipt-meta-row">
                <span>Receipt Date</span>
                <strong>{{ $receiptDate }}</strong>
            </div>

            <div class="receipt-meta-row">
                <span>Payment Mode</span>
                <strong>{{ $invoice->payment_mode ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="receipt-title">
        <h2>Payment Receipt</h2>
        <span>Fee Payment Confirmation</span>
    </div>

    <div class="receipt-student-grid">
        <div class="receipt-info-card">
            <div class="receipt-info-title">Student Details</div>

            <div class="receipt-info-row">
                <span>Student Name</span>
                <strong>{{ ucwords($student_details->name ?? '-') }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Roll Number</span>
                <strong>{{ $student_details->roll_no ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Course / Class</span>
                <strong>{{ $standard ?? '-' }}</strong>
            </div>
        </div>

        <div class="receipt-info-card">
            <div class="receipt-info-title">Contact & Payment</div>

            <div class="receipt-info-row">
                <span>Email</span>
                <strong>{{ $student_details->email ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Mobile</span>
                <strong>{{ $student_details->phone ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>{{ $transactionLabel }}</span>
                <strong>{{ $transactionValue ?: '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="receipt-table-wrap">
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Reference</th>
                    <th>Payment Type</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Course / Tuition Fee</td>
                    <td>{{ $standard ?? '-' }}</td>
                    <td>{{ $invoice->payment_mode ?? '-' }}</td>
                    <td class="amount">
                        ₹{{ number_format($submittedFee, 2) }}
                    </td>
                </tr>

                @if($transportAmount > 0)
                    <tr>
                        <td>Transport Fee</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($transportAmount, 2) }}
                        </td>
                    </tr>
                @endif

                @if($otherAmount > 0)
                    <tr>
                        <td>Other Amount</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($otherAmount, 2) }}
                        </td>
                    </tr>
                @endif

                @if($fineAmount > 0)
                    <tr>
                        <td>Fine</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($fineAmount, 2) }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="receipt-summary">
        <div class="receipt-notes">
            @if(!empty($invoice->remark))
                <p>
                    <strong>Remark:</strong>
                    {{ $invoice->remark }}
                </p>
            @endif

            @if($nextDueDate)
                <p>
                    <strong>Next Due Date:</strong>
                    {{ $nextDueDate }}
                </p>
            @endif

           
                <p>
                    <strong>Website:</strong>
                      <a href="https://ascentinstitute.co.in" target="_blank">https://ascentinstitute.co.in</a>
                </p>
           

            <p>
                <strong>Note:</strong>
                Once a fee is submitted, it cannot be refunded.
            </p>
        </div>

        <div class="receipt-totals">
            <div class="receipt-total-row">
                <span>Outstanding Fee</span>
                <strong>₹{{ number_format((float) ($final_due ?? 0), 2) }}</strong>
            </div>

            @if((float) ($due_transport_fee ?? 0) > 0)
                <div class="receipt-total-row">
                    <span>Due Transport Fee</span>
                    <strong>
                        ₹{{ number_format((float) $due_transport_fee, 2) }}
                    </strong>
                </div>
            @endif

            <div class="receipt-total-row grand">
                <span>Total Paid</span>
                <strong>
                    ₹{{ number_format($grandTotalAmount, 2) }}
                </strong>
            </div>
        </div>
    </div>

    <div class="receipt-footer">
        <div class="receipt-footer-text">
            This is a computer-generated receipt and does not require a
            signature. Please retain this receipt for future reference.
        </div>

        <div class="receipt-signature">
            <div class="receipt-signature-line">
                Authorized Signatory
            </div>
        </div>
    </div>

    <div class="receipt-watermark">PAID</div>
</section>


            @if($studentCopyEnabled)
@php($copyLabel = 'Student Copy')
<section class="receipt-copy">
    <span class="receipt-copy-label">{{ $copyLabel }}</span>

    <div class="receipt-header">
        <div class="receipt-logo">
            @if(!empty($logo))
                <img
                    src="{{ $logo }}"
                    alt="{{ $adminlogin->business_name ?? 'Institute Logo' }}"
                    crossorigin="anonymous"
                >
            @endif
        </div>

        <div class="receipt-institute">
            <h1>{{ $adminlogin->business_name ?? 'Institute Name' }}</h1>

            <p>
                {{ $adminlogin->business_address ?? '' }}
            </p>
        </div>

        <div class="receipt-meta">
            <div class="receipt-meta-row">
                <span>Receipt No.</span>
                <strong>#{{ $receiptNo ?: '-' }}</strong>
            </div>

            <div class="receipt-meta-row">
                <span>Receipt Date</span>
                <strong>{{ $receiptDate }}</strong>
            </div>

            <div class="receipt-meta-row">
                <span>Payment Mode</span>
                <strong>{{ $invoice->payment_mode ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="receipt-title">
        <h2>Payment Receipt</h2>
        <span>Fee Payment Confirmation</span>
    </div>

    <div class="receipt-student-grid">
        <div class="receipt-info-card">
            <div class="receipt-info-title">Student Details</div>

            <div class="receipt-info-row">
                <span>Student Name</span>
                <strong>{{ ucwords($student_details->name ?? '-') }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Roll Number</span>
                <strong>{{ $student_details->roll_no ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Course / Class</span>
                <strong>{{ $standard ?? '-' }}</strong>
            </div>
        </div>

        <div class="receipt-info-card">
            <div class="receipt-info-title">Contact & Payment</div>

            <div class="receipt-info-row">
                <span>Email</span>
                <strong>{{ $student_details->email ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>Mobile</span>
                <strong>{{ $student_details->phone ?? '-' }}</strong>
            </div>

            <div class="receipt-info-row">
                <span>{{ $transactionLabel }}</span>
                <strong>{{ $transactionValue ?: '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="receipt-table-wrap">
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Reference</th>
                    <th>Payment Type</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Course / Tuition Fee</td>
                    <td>{{ $standard ?? '-' }}</td>
                    <td>{{ $invoice->payment_mode ?? '-' }}</td>
                    <td class="amount">
                        ₹{{ number_format($submittedFee, 2) }}
                    </td>
                </tr>

                @if($transportAmount > 0)
                    <tr>
                        <td>Transport Fee</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($transportAmount, 2) }}
                        </td>
                    </tr>
                @endif

                @if($otherAmount > 0)
                    <tr>
                        <td>Other Amount</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($otherAmount, 2) }}
                        </td>
                    </tr>
                @endif

                @if($fineAmount > 0)
                    <tr>
                        <td>Fine</td>
                        <td>-</td>
                        <td>{{ $invoice->payment_mode ?? '-' }}</td>
                        <td class="amount">
                            ₹{{ number_format($fineAmount, 2) }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="receipt-summary">
        <div class="receipt-notes">
            @if(!empty($invoice->remark))
                <p>
                    <strong>Remark:</strong>
                    {{ $invoice->remark }}
                </p>
            @endif

            @if($nextDueDate)
                <p>
                    <strong>Next Due Date:</strong>
                    {{ $nextDueDate }}
                </p>
            @endif

         
                <p>
                    <strong>Website:</strong>
                    <a href="https://sushivclasses.com" target="_blank">https://sushivclasses.com</a>
                </p>
            

            <p>
                <strong>Note:</strong>
                Once a fee is submitted, it cannot be refunded.
            </p>
        </div>

        <div class="receipt-totals">
            <div class="receipt-total-row">
                <span>Outstanding Fee</span>
                <strong>₹{{ number_format((float) ($final_due ?? 0), 2) }}</strong>
            </div>

            @if((float) ($due_transport_fee ?? 0) > 0)
                <div class="receipt-total-row">
                    <span>Due Transport Fee</span>
                    <strong>
                        ₹{{ number_format((float) $due_transport_fee, 2) }}
                    </strong>
                </div>
            @endif

            <div class="receipt-total-row grand">
                <span>Total Paid</span>
                <strong>
                    ₹{{ number_format($grandTotalAmount, 2) }}
                </strong>
            </div>
        </div>
    </div>

    <div class="receipt-footer">
        <div class="receipt-footer-text">
            This is a computer-generated receipt and does not require a
            signature. Please retain this receipt for future reference.
        </div>

        <div class="receipt-signature">
            <div class="receipt-signature-line">
                Authorized Signatory
            </div>
        </div>
    </div>

    <div class="receipt-watermark">PAID</div>
</section>

            @endif
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            const invoice = document.getElementById('invoice');
            const downloadButton = document.getElementById('downloadReceipt');
            const mobileButton = document.getElementById('mobileReceipt');

            const pdfOptions = {
                margin: [4, 4, 4, 4],
                filename: 'payment-receipt-{{ $receiptNo }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    allowTaint: false,
                    scrollX: 0,
                    scrollY: 0,
                    backgroundColor: '#ffffff'
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                },
                pagebreak: {
                    mode: ['avoid-all', 'css', 'legacy'],
                    avoid: ['.receipt-copy']
                }
            };

            downloadButton?.addEventListener('click', function () {
                const originalText = this.textContent;

                this.disabled = true;
                this.textContent = 'Generating PDF...';

                html2pdf()
                    .set(pdfOptions)
                    .from(invoice)
                    .save()
                    .finally(() => {
                        this.disabled = false;
                        this.textContent = originalText;
                    });
            });

            mobileButton?.addEventListener('click', function () {
                const button = this;
                const originalText = button.textContent;
                const receiptId = button.dataset.id;

                button.disabled = true;
                button.textContent = 'Preparing...';

                html2pdf()
                    .set(pdfOptions)
                    .from(invoice)
                    .outputPdf('blob')
                    .then(function (pdfBlob) {
                        const formData = new FormData();

                        formData.append('pdf', pdfBlob, 'receipt.pdf');
                        formData.append('id', receiptId);
                        formData.append(
                            '_token',
                            '{{ csrf_token() }}'
                        );

                        return fetch(
                            "{{ url('download/fee_receipt') }}",
                            {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: formData
                            }
                        );
                    })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Unable to save receipt.');
                        }

                        return response.json();
                    })
                    .then(function (response) {
                        if (!response.success || !response.data) {
                            throw new Error('Download URL not returned.');
                        }

                        const link = document.createElement('a');
                        link.href = response.data;
                        link.download = 'payment-receipt-{{ $receiptNo }}.pdf';

                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                    })
                    .catch(function (error) {
                        console.error(error);
                        alert('Unable to download receipt. Please try again.');
                    })
                    .finally(function () {
                        button.disabled = false;
                        button.textContent = originalText;
                    });
            });
        })();
    </script>
</body>
</html>
