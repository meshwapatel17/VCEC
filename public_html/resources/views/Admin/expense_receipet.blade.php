<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Expense Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #212529;
        }
        
        .receipt-wrapper {
            max-width: 700px;
            margin: 40px auto;
        }

        /* Strong Outer Border */
        .receipt-card {
            background-color: #ffffff;
            padding: 40px;
            border: 2px solid #212529; /* Dark solid border */
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .receipt-logo {
            max-height: 80px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .business-name {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            letter-spacing: -0.5px;
        }

        .receipt-title {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 18px;
            text-decoration: underline;
            margin-top: 10px;
        }

        .meta-label {
            font-size: 12px;
            color: #555;
            font-weight: 600;
        }

        .meta-value {
            font-size: 15px;
            font-weight: 700;
            color: #000;
        }

        /* Solid Table Borders */
        .table {
            margin-bottom: 0;
            border: 1px solid #212529;
        }

        .table-bordered > :not(caption) > * > * {
            border: 1px solid #212529; /* Ensure inner cells have dark borders */
        }

        .table th {
            font-size: 13px;
            text-transform: uppercase;
            background-color: #f8f9fa !important;
            color: #212529;
            padding: 12px 8px;
            font-weight: 700;
            text-align: center;
        }

        .table td {
            padding: 12px 8px;
            vertical-align: middle;
            font-size: 15px;
            text-align: center;
        }

        /* Total Box styling to match the table */
        .total-row th {
            text-align: right;
            font-size: 16px;
            background-color: #fff !important;
        }
        
        .total-row td {
            font-size: 18px;
            font-weight: 700;
            background-color: #f8f9fa !important;
        }

        .footer-note {
            font-size: 12px;
            color: #555;
            margin-top: 30px;
            padding-top: 10px;
        }

        .action-buttons {
            margin-top: 20px;
        }

        @media print {
            body { background-color: white; }
            .receipt-wrapper { margin: 0; max-width: 100%; }
            .receipt-card { box-shadow: none; padding: 20px; border: 2px solid #000; }
            .action-buttons { display: none !important; }
            .table-bordered > :not(caption) > * > * { border: 1px solid #000 !important; }
        }
        
        @media only screen and (max-width: 768px) {
            .print_click { display: none !important; }
            .receipt-card { padding: 20px; }
        }

        @media only screen and (min-width: 769px) {
            .mobile_receipet { display: none !important; }
        }
    </style>
</head>

<body>
    <div class="container-fluid receipt-wrapper">
        
        <!-- Action Buttons -->
        <div class="action-buttons d-flex justify-content-end mb-3 gap-2">
            <button class="btn btn-primary px-4 print_click" id="print_click">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer me-2" viewBox="0 0 16 16" style="margin-top:-2px;">
                  <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                  <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                </svg>
                Print Receipt
            </button>
            
            @if(!empty($invoice->download_url))
                <a href="{{$invoice->download_url}}" class="btn btn-success mobile_receipet" download>Download PDF</a>
            @else
                <button class="btn btn-success mobile_receipet" data-id="{{$invoice->id}}">Download PDF</button>
            @endif
        </div>

        <!-- Printable Area -->
        <div id="invoice">
            <div class="receipt-card">
                
                <!-- Header -->
                <div class="text-center mb-4">
                    <img src="{{$adminlogin->logo}}" alt="Institute Logo" class="receipt-logo" />
                    <h2 class="business-name mb-1">{{$adminlogin->business_name}}</h2>
                    <div class="receipt-title">Expense Receipt</div>
                </div>
                
                <hr style="border-top: 2px solid #212529; opacity: 1;">

                <!-- Meta Details (Date & Receipt No) -->
                <div class="row mb-4 mt-3">
                    <div class="col-6 text-start">
                        <div class="meta-label">Receipt No:</div>
                        <div class="meta-value">#{{ str_pad($invoice->id ?? '0', 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="meta-label">Date:</div>
                        <div class="meta-value">{{ \Carbon\Carbon::parse($invoice->date)->format('d M, Y') }}</div>
                    </div>
                </div>

                <!-- Expense Details Table with Borders -->
                <div class="table-responsive mb-2">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="45%">Expense (Title)</th>
                                <th width="30%">Receiver Name</th>
                                <th width="25%">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{$invoice->name ?? 'N/A'}}</td>
                                <td>{{$invoice->invoice_no ?? '-'}}</td>
                                <td>₹ {{ number_format($invoice->amount, 2) }}</td>
                            </tr>
                            
                            <!-- Total Row attached directly to the table -->
                            <tr class="total-row">
                                <th colspan="2" class="text-end">Total Paid Amount:</th>
                                <td class="text-center text-success">₹ {{ number_format($invoice->amount ?? 0, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="footer-note text-center">
                    <p class="mb-0"><strong>Note:</strong> This is a computer-generated receipt and does not require a physical signature.</p>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        // Desktop Print/PDF Generation
        $('.print_click').click(function() {
            const invoice = document.getElementById("invoice");
            var opt = {
                margin: [0.5, 0.5, 0.5, 0.5], // Added slight margin for PDF bounds
                filename: 'Expense_Receipt_{{$invoice->id ?? ""}}.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            html2pdf().from(invoice).set(opt).toPdf().get('pdf').then(function(pdf) {
                var pdfBlobUrl = pdf.output('bloburl'); 
                var printWindow = window.open(pdfBlobUrl, '_blank'); 
                printWindow.onload = function() {
                    printWindow.print(); 
                };
            });
        });

        // Mobile Receipt Download
        $('.mobile_receipet').click(function(){
            const invoice = document.getElementById("invoice");
            var opt = {
                margin: [0.5, 0.5, 0.5, 0.5],
                filename: 'Expense_Receipt_{{$invoice->id ?? ""}}.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            var button = $(this); 
            var originalText = button.text();
            button.text('Generating...').prop('disabled', true);

            html2pdf().from(invoice).set(opt).toPdf().get('pdf').then(function(pdf) {
                const blob = pdf.output('blob');
                var id = button.data('id');  

                const formData = new FormData();
                formData.append('pdf', blob, 'invoice.pdf');
                formData.append('id', id);  

                $.ajax({
                    url: "{{url('download/fee_receipt')}}",  
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            const link = document.createElement('a');
                            link.href = response.data; 
                            link.download = 'Expense_Receipt_' + id + '.pdf'; 
                            document.body.appendChild(link);
                            link.click(); 
                            document.body.removeChild(link); 
                        }
                    },
                    complete: function() {
                        button.text(originalText).prop('disabled', false);
                    }
                });
            });
        });
    </script>
</body>
</html>