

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
    box-shadow: 0px 0px 5px rgba(0,0,0,0.1); /* Subtle shadow */
    border-radius: 8px; /* Rounded corners for mobile friendliness */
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
        p {
  margin-top: 0;
  margin-bottom: 0rem;
}
    </style>
</head>

<body>
 <div class="container-fluid d-flex justify-content-center mt-3 mb-3">
        <div class="row w-100">
            <div class="col-12">
                <div class="card" id="invoice" style="padding: 5px;">
                    <div class="card-header invoice-header">
                        <h6 class="card-title">Payment Receipt</h6>
                    </div>
                    <div class="card-body">
                       <div class="receipt-container">
                            <div class="receipt-header">
                                <h3>{{$adminlogin->business_name}}</h3>
                                <img src="{{$adminlogin->logo}}" style="height:80px;" alt="Institute Logo" />
                            </div>
                            <div class="receipt-details">
                                <h4>Issued to:</h4>
                                <p>Name: <span style="font-weight:bold;">{{ ucwords($invoice->student_name) }}</span></p>
                                <p>Mob.: <span style="font-weight:bold;">{{$invoice->student_contact}}</span></p>
                                <p class="date">Date: <span style="font-weight:bold;">{{ \Carbon\Carbon::parse($invoice->sold_date)->format('d-m-Y') }}</span>
</p>
                            </div>
                        </div>

                        <!-- Table for transaction details -->
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Book Name</th>
                                        <th>Payment Method</th>
                                        <th>Transaction Id</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{$invoice->book_name ?? ''}}</td>
                                        <td>{{$invoice->payment_method ?? ''}}</td>
                                        <td>{{$invoice->transaction_id ?? ''}}</td>
                                        <td>₹ {{$invoice->price}}</td>
                                    </tr>
                                 
                                </tbody>
                            </table>
                        </div>

                        <!-- Total amount -->
                        <div class="d-md-flex justify-content-md-end">
                            <table class="table w-auto">
                                <tbody>
                                    <tr>
                                        <th>Total:</th>
                                        <td>₹ {{$invoice->price}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                     
                         <p class="text-muted text-center mb-0"><strong>Note: </strong>Once book sold can not be refunded.</p>
                        <p class="text-muted text-center ">This is a computer-generated receipt and does not require a signature.</p>
                    </div>
                </div>
            </div>

            <!-- Download Button -->
            <div class="col-12 text-center mt-2">
                <button class="btn btn-primary print_click" id="print_click">Download Receipt</button>
                @if(!empty($invoice->download_url))
                <a href="{{$invoice->download_url}}" class="btn btn-success " download >Download Receipt</a>
                @else
                <button class="btn btn-success mobile_receipet" data-id="{{$invoice->id}}">Download Receipt</button>
                
                @endif
            </div>
        </div>
    </div><script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

   <script>
$('.print_click').click(function() {
  const invoice = document.getElementById("invoice");

  var opt = {
    margin: 0.5, // Reduce margin if necessary
    filename: 'receipet.pdf',
    image: {
      type: 'jpeg',
      quality: 0.98
    },
    html2canvas: {
      scale: 2 // Increase scale for better quality
    },
    jsPDF: {
      unit: 'mm',
      format: 'a4', // Use a4 format to fit more content
      orientation: 'portrait'
    }
  };

  html2pdf().from(invoice).set(opt).toPdf().get('pdf').then(function (pdf) {
    var totalPages = pdf.internal.getNumberOfPages();
    for (var i = 1; i <= totalPages; i++) {
      pdf.setPage(i);
      pdf.setFontSize(10);
      pdf.text('Page ' + String(i) + ' of ' + String(totalPages), pdf.internal.pageSize.width - 20, pdf.internal.pageSize.height - 10);
    }
  }).save();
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

