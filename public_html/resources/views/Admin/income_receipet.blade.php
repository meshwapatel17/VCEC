
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>


 <style>
    body {
    margin: 0;
    font-family: Roboto, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
    font-weight: 400;
    line-height: 1.5385;
    color: #333;

    }
    
    .container-fluid{
        
        max-width:600px;
    }

.receipt-container {
    max-width: 100%;  /* Ensure it scales to the mobile width */
    margin: 0 auto;   /* Center the receipt on the screen */
    padding: 10px;    /* Add some padding */
    border: 1px solid #e1e1e1; /* Add border for clarity */
    background-color: #fff;
}

.receipt-header {
    text-align: center; /* Center align the logo and institute name */
}

.receipt-header img {
    max-width: 60%;  /* Ensure the logo scales well on small screens */
    height: auto;    /* Maintain aspect ratio */
}

.receipt-header h3 {
    font-size: 1.2rem;  /* Responsive text size */
    margin-bottom: 10px;
}


        .card {
            background-color: #fff;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: .1875rem;
        }

        .invoice-header {
            background-color: rgba(0, 0, 0, .02);
            border-bottom: 1px solid rgba(0, 0, 0, .125);
            padding: 10px;
            text-align: center;
        }

        .card-body {
            padding: 1rem;
        }

        .table th, .table td {
            text-align: center;
        }

        .btn {
            background-color: #2196f3;
            color: #fff;
        }

        @media (max-width: 576px) {
            .invoice-header h6 {
                font-size: 16px;
            }

            .card-body p {
                font-size: 14px;
            }

            .table {
                font-size: 14px;
            }
        }
        
           @media only screen and (max-width: 768px) {
     
        .print_click{
           display:none !important;
       }
     
       
   }
        @media only screen and (min-width: 968px) {
     
        .mobile_receipet{
           display:none !important;
       }
       
        }
        
        .table>:not(caption)>*>* {
  padding: .3rem .1rem !important;
  
        }
        p {
            font-size:15px;
  margin-top: 0;
  margin-bottom: 0rem;
}
 table {
        border-collapse: collapse;
        width: 100%;
    }
    table, th, td, tr {
        border: 1px solid black !important;
    }
    th, td {
        border: 1px solid black !important;
        font-size:15px;
        padding: 8px;
        text-align: left;
    }
    </style>
</head>

<body>
 <div class="container-fluid d-flex justify-content-center mt-3 mb-3">
        <div class="row w-100">
            <div class="col-12">
                <div  id="invoice" >
                <div class="card mb-3"  style="padding: 5px;  border: 1px solid #212529;">
                  
                    <div class="card-body">
                       <div class="receipt-container" style="  border: 1px solid #212529;">
                            <div class="receipt-header">
                                <h3>{{$adminlogin->business_name}}</h3>
                                <img src="{{$adminlogin->logo}}" style="height:70px;" alt="Institute Logo" />
                                <hr>
                                <h4 style="text-decoration: underline;">Income Receipt</h4>
                            </div>
                            <div class="d-flex" style="justify-content: space-between;">
                               
                              <div class="receipt-details">
                            
                                <br>
                                <p class="mb-0 " style="  margin-top: -7px;">Receipt no.: <span style="font-weight:bold;">#{{$invoice->id ?? ''}}</span></p>
                                <p class="mb-0" style="  margin-top: -7px;">Date: <span style="font-weight:bold;">{{ \Carbon\Carbon::parse($invoice->date)->format('d-m-Y') }}</span></p>
                              


                            </div>
                            </div>
                          
                        </div>

                        <!-- Table for transaction details -->
                        <div class="table-responsive" >
                            <table class="table table-bordered" style="  border:1px solid #212529;margin-bottom:0rem;">
                                <thead>
                                    <tr>
                                        <th>Income (Title)</th>
                                       
                                        <th>Receiver Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{$invoice->name ?? ''}}</td>
                                        <td>{{$invoice->invoice_no}}</td>
                                        <td>₹ {{$invoice->amount}}</td>
                                    </tr>
                                   
                                 
                                   
                                </tbody>
                            </table>
                             <div class="d-md-flex justify-content-md-end">
                            <table class="table w-auto" style="margin-bottom:0rem;">
                                <tbody>
                                    <tr>
                                       
                                        <th>Total:</th>
                                        <td style="font-weight:bold;">₹ {{$invoice->amount ?? ''}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                           
                        </div>

                        <!-- Total amount -->
                       
                      
                         <p class="text-muted text-center mt-2 " style="margin-bottom: -8px;"><strong>Note: </strong>1.This is a computer-generated receipt and does not require a signature.</p>
                    </div>
                </div>
                <div class="card" style="padding: 5px;  border: 1px solid #212529;">
                  
                    <div class="card-body">
                       <div class="receipt-container" style="  border: 1px solid #212529;">
                            <div class="receipt-header">
                                <h3>{{$adminlogin->business_name}}</h3>
                                <img src="{{$adminlogin->logo}}" style="height:70px;" alt="Institute Logo" />
                                <hr>
                                 <h4 style="text-decoration: underline;">Income Receipt</h4>
                            </div>
                            <div class="d-flex" style="justify-content: space-between;">
                               
                              <div class="receipt-details">
                            
                                <br>
                                <p class="mb-0 " style="  margin-top: -7px;">Receipt no.: <span style="font-weight:bold;">#{{$invoice->id ?? ''}}</span></p>
                                <p class="mb-0" style="  margin-top: -7px;">Date: <span style="font-weight:bold;">{{ \Carbon\Carbon::parse($invoice->date)->format('d-m-Y') }}</span></p>
                              


                            </div>
                            </div>
                          
                        </div>

                        <!-- Table for transaction details -->
                        <div class="table-responsive" >
                            <table class="table table-bordered" style="  border:1px solid #212529;margin-bottom:0rem;">
                                <thead>
                                    <tr>
                                        <th>Income (Title)</th>
                                       
                                        <th>Receiver Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{$invoice->name ?? ''}}</td>
                                        <td>{{$invoice->invoice_no}}</td>
                                        <td>₹ {{$invoice->amount}}</td>
                                    </tr>
                                   
                                 
                                   
                                </tbody>
                            </table>
                             <div class="d-md-flex justify-content-md-end">
                            <table class="table w-auto" style="margin-bottom:0rem;">
                                <tbody>
                                    <tr>
                                       
                                        <th>Total:</th>
                                        <td style="font-weight:bold;">₹ {{$invoice->amount ?? ''}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                           
                        </div>

                        <!-- Total amount -->
                       
                      
                         <p class="text-muted text-center mt-2 " style="margin-bottom: -8px;"><strong>Note: </strong>1.This is a computer-generated receipt and does not require a signature.</p>
                    </div>
                </div>
                </div>
            </div>

            <!-- Download Button -->
            <div class="col-12 text-center mt-2">
                <button class="btn print_click" id="print_click">Print Receipt</button>
                @if(!empty($invoice->download_url))
                <a href="{{$invoice->download_url}}" class="btn btn-success mobile_receipet" download >Print Receipt</a>
                @else
                <button class="btn btn-success mobile_receipet" data-id="{{$invoice->id}}">Print Receipt</button>
                
                @endif
            </div>
        </div>
    </div><script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

   <script>
$('.print_click').click(function() {
  const invoice = document.getElementById("invoice");

  var opt = {
    margin: 0.5,
    filename: 'receipt.pdf',
    image: {
      type: 'jpeg',
      quality: 0.98
    },
    html2canvas: {
      scale: 2
    },
    jsPDF: {
      unit: 'mm',
      format: 'a4',
      orientation: 'portrait'
    }
  };

  html2pdf().from(invoice).set(opt).toPdf().get('pdf').then(function(pdf) {
    var totalPages = pdf.internal.getNumberOfPages();
    for (var i = 1; i <= totalPages; i++) {
      pdf.setPage(i);
      pdf.setFontSize(10);
      pdf.text('Page ' + i + ' of ' + totalPages, pdf.internal.pageSize.width - 20, pdf.internal.pageSize.height - 10);
    }

    var pdfBlobUrl = pdf.output('bloburl'); // Generate a blob URL for the PDF
    var printWindow = window.open(pdfBlobUrl, '_blank'); // Open the PDF in a new tab
    printWindow.onload = function() {
      printWindow.print(); // Automatically trigger the print dialog
    };
  });
});



// Mobile Receipet

$('.mobile_receipet').click(function(){
    const invoice = document.getElementById("invoice");
    var opt = {
        margin: 0.5,
        filename: 'receipt.pdf', // Temporary name
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    // Store the clicked element reference
    var button = $(this); 

    html2pdf().from(invoice).set(opt).toPdf().get('pdf').then(function(pdf) {
        // Convert PDF to Blob and send via AJAX
        const blob = pdf.output('blob');
        
        var id = button.data('id');  // Use the stored reference
    

        // Create FormData to send to Laravel
        const formData = new FormData();
        formData.append('pdf', blob, 'invoice.pdf');
        formData.append('id', id);  // Use the extracted ID

        $.ajax({
            url: "{{url('download/fee_receipt')}}",  // Adjust the route
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                      const link = document.createElement('a');
                    link.href = response.data; // The URL of the saved PDF
                    link.download = 'receipt.pdf'; // File name to download
                    document.body.appendChild(link);
                    link.click(); // Simulate a click on the link to trigger the download
                    document.body.removeChild(link); 
                }
            }
        });
    });
});


        
      
    </script>
</body>

</html>

