<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bonafide Certificate</title>
           <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <style>
        .certificate-container {
            border: 6px solid black;
            
            margin: 20px auto;
            max-width: 800px;
        }
        .certificate-header {
            text-align: center;
            font-weight: bold;
        }
        .certificate-title {
            text-align: center;
            text-decoration: underline;
            margin: 16px 0;
            font-size: 1.5rem;
        }
        .certificate-body {
            line-height: 1.5;
            padding: 25px;
        }
        .certificate-footer {
            text-align: right;
            padding: 10px;
            
        }
        .divider {
            border-top: 4px solid black; /* Wider black border */
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="certificate-container" id="invoice">
        <div class="certificate-header">
            <img src="{{$adminlogin->logo ?? ''}}"  style="width:120px;"  />
            <h2 class="mb-1">{{$adminlogin->business_name ?? ''}}</h2>
            <p class="mb-1">{{$adminlogin->business_address ?? ''}}</p>
            <p>Office Mob. No: {{$adminlogin->contact ?? ''}} | Email: {{$adminlogin->email ?? ''}}</p>
            <div class="divider"></div>
            <p class="fw-bold " style="float:right;margin-right:5px;" >Date: {{ \Carbon\Carbon::parse($certificate->date ?? '')->format('d/m/Y') }}</p>
        </div>
        <br>
        <div class="certificate-title">
            <strong>{{ strtoupper($certificate->heading ?? '') }}</strong>

        </div>
        <div class="certificate-body">
            <p>This is to certify that Shri/Miss/Mrs. <strong>{{ strtoupper($certificate->student_name ?? '') }}</strong> appeared for the <strong> {{ strtoupper($certificate->appear_for ?? '') }} </strong> in our {{$adminlogin->business_name ?? ''}}, {{$adminlogin->business_address ?? ''}}.</p>
            <p>During the period : <strong>{{$certificate->period ?? ''}}</strong> .</p>
            <p class="mt-1" style="margin-left:90px;">{{$certificate->line_1 ?? ''}}</p>
            <p class="mb-1"><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($certificate->dob ?? '')->format('d/m/Y') }} </p>
            @if($adminlogin->id == '2682')
            <p><strong>NCVT Code:</strong> {{$certificate->line_2 ?? ''}}</p>
            @else
            <p><strong>MKCL No:</strong> {{$certificate->line_2 ?? ''}}</p>
            @endif
        </div>
        <div class="certificate-footer">
            <p class="mb-1" style="font-weight: bold;
  font-size: 20px;">{{ strtoupper($certificate->designation ?? '') }}</p>
            <p style="font-weight: bold;
  font-size: 20px;">{{ strtoupper($certificate->name ?? '') }}</p>
        </div>
    </div>
    <br>
    <div class="col-md-12 text-center mt-1 mb-2">
                <button class="btn btn-primary" id="download" style="">Download PDF</button>
            </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>

     <script>
window.onload = function () {
    document.getElementById("download")
        .addEventListener("click", () => {
        
            const invoice = document.getElementById("invoice");
            console.log(invoice);
            console.log(window);
            var opt = {
                margin: 0,
                filename: 'certificate.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 3 },
                jsPDF: { 
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'  // Set to 'portrait' for normal horizontal page
                }
            };
            html2pdf().from(invoice).set(opt).save();
        });
}



    </script>
</body>
</html>
