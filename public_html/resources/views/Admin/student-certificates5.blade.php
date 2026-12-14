
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate-5</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>


@php


$institute_detail=DB::table('app_program_affiliate_account')->where('id',$certificate->affiliate_id)->first();
@endphp
    <style>
    
.cursive {
  /*font-family: 'Pinyon Script', cursive;*/
}

.sans {
  font-family: 'Open Sans', sans-serif;
}

.bold {
  font-weight: bold;
}

.block {
  display: block;
}

.underline {
  border-bottom: 1px solid #777;
  padding: 5px;
  margin-bottom: 15px;
}

.margin-0 {
  margin: 0;
}

.padding-0 {
  padding: 0;
}

.pm-empty-space {
  /*height: 40px;*/
  width: 100%;
}

body {
  padding: 20px 0;
  background: #ccc;
}

.pm-certificate-container {
  position: relative;
  width: 900px;
  
  /*background-color: #618597;*/
  padding: 30px;
  color: #333;
  font-family: 'Inter', sans-serif;
}

  

   .pm-certificate-block {
      width: 900px;
      height: 180px;
      position: relative;
      left: 50%;
      margin-left: -325px;
      margin-top: 40px;
    }

    

    .pm-certificate-title {
      position: relative;
      top: 40px;

     
    }
 h2 {
        font-size: 34px !important;
      }
    .pm-certificate-body {
        width: 900px;
     background-image: url('/public/certificate-sample5.png');
            background-size: cover;
            

    }

      .certificate-content {
            margin-top:25px;
            padding: 40px;
            border-radius: 10px;
            position: relative;
            z-index: 1;
        }
        .certificate-header {
            text-align: center;
            margin-bottom: 5px;
        }
        .certificate-header h1 {
            font-size: 32px;
            font-weight: bold;
            color: #225599;
        }
        .certificate-header h2 {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        .certificate-header p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .certificate-body {
                padding: 15px;
            margin: 10px 0;
        }
        .certificate-body p {

            font-size: 16px;
            line-height: 1.5;
            color: #333;
        }
        .student-photo {
            position: absolute;
            top: 85px;
            left: 100px;
        }
        .student-photo img {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }
        .institute-logo {
            position: absolute;
            top: 30px;
            left: 50px;
        }
        .institute-logo img {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }
        .certificate-footer {
padding-right:60px;
padding-left:60px;
            text-align: right;
            margin-top: 30px;
        }
        .certificate-footer .signature {

padding-left:60px;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .certificate-footer .date {
            font-size: 14px;
            margin-bottom: 5px;
        }


</style>
</head>
<body>

<section style="margin-top:-15px;">
 
      
      

  <div class="container pm-certificate-container" id="invoice"> 
  
    
    <div class="pm-certificate-border col-xs-12"  >
    

      <div class="row pm-certificate-body">
          
          <div class="certificate-content">
        <div class="institute-logo">
           <!--<img src="{{$institute_detail->logo ?? 'https://via.placeholder.com/100'}}" alt="Institute Logo">-->
        </div>

       <div class="certificate-header">

            <h1 style="color:{{$certificate->title_color}};  margin-top: 40px;">{{ strtoupper($certificate->certificate_title) ?? 'CERTIFICATE NAME' }}</h1>
            <h2 class="mb-3" style="font-size: 25px !important;
    margin-left: 10rem !important;
    margin-right: 10rem !important;">{{$institute_detail->business_name ?? 'Your Institute Name'}}</h2>
            <p class="mb-3">{{$institute_detail->address ?? 'Your Institute Address'}}</p>
            <p><strong>Session:</strong> {{$certificate->session ?? '2024 - 2025'}}</p>
        </div>

        <div class="student-photo">
            <img src="{{$institute_detail->logo ?? 'https://via.placeholder.com/100'}}" alt="Institute Logo">
        </div>

      <div class="certificate-body">
            <p class="text-center"><strong>Admission No.: </strong>{{$certificate->admission_no ?? 'ADM/2024/1'}}</p>
            <p class="text-center">This is to certify that Master/Kumari <strong>{{$certificate->name ?? 'Name'}}</strong>,<br> Son/Daughter of Shri <strong>Mr. {{$certificate->father_name ?? 'Name'}}</strong>, was/is a bonafide student of this school<br> studying in class <strong>{{$certificate->standard ?? 'X'}}</strong> during the date <strong>{{$certificate->date ?? 'Date'}}</strong>.<br> His/Her Date of Birth as per the records is <strong>{{$certificate->dob ?? 'DOB'}}</strong>. His/Her character was/is found <strong>Good</strong>.</p>
        </div>
 <div class="certificate-footer">
            <p class="date">Date: {{$certificate->date ?? 'Name'}}</p>
            <p class="signature">PRINCIPAL</p>
        </div>
    </div>

      </div>

    </div>
    
      
  </div>
  
  
</section>

<br>
    <div class="col-md-12 text-center mt-3 mb-2">
                <button class="btn btn-primary" id="download" style="">Download PDF</button>
            </div>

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
