
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate-6</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>


@php


$institute_detail=DB::table('app_program_affiliate_account')->where('id',$certificate->affiliate_id)->first();
@endphp
    <style>



body {
  padding: 10px;
  background: #ccc;
}




   

    .pm-certificate-container {
    width: 750px; /* Match A4 width */
    font-family: 'Inter', sans-serif;
}

.pm-certificate-body {
    width: 794px;
    height: 1070px; /* Match A4 height */
    background-image: url('/public/frame666.png');
    background-size: cover;
    background-position: center;
}


      .certificate {
           
            padding: 50px;
            margin: 20px auto;
            font-family: 'Times New Roman', Times, serif;
          
            max-width: 900px;
            position: relative;
        }
        .certificate-header {
            text-align: center;
            font-size: 3.2rem;
            font-weight: bold;
            margin-bottom: 0px;
            color: #211e7f;
        }
        .certificate-headersub {
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0px;
              margin-top: -20px;
            color: red;
        }
        .certificate-subheader {
            text-align: center;
            font-size: 1.25rem;
            margin-bottom: 30px;
            color: #333;
        }
        .certificate-body {
            text-align: center;
            font-size: 1.5rem;
            line-height: 2.5rem;
            color: #000;
        }
        .certificate-footer {
            display: flex;
            justify-content: space-between;
            padding: 0 7px;
        }
        .signature {
            text-align: center;
            font-size: 1rem;
            color: #000;
        }
        .iso-info {
            text-align: center;
            margin-top: 0px;
            font-size: 1rem;
            color: #333;
        }
        .logo-space {
            position: absolute;
            left: 100px;
            width: 120px;
            height: 120px;
            border: 2px dashed #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #777;
        }

.custom-hr {
    border: none; /* Remove default styling */
    height: 5px; /* Increase the height */
    background-color: #0a58ca; /* Set the color */
    width: 95%; /* Adjust the width */
    margin: 0 auto; /* Center the line horizontally */
    border-radius: 5px; /* Optional: add rounded edges */
}


</style>
</head>
<body>

<section style="margin-top:-15px;">
 
      
      

  <div class="container pm-certificate-container" id="invoice"> 
  
    
    <div class="pm-certificate-border col-xs-12"  >
    

      <div class="row pm-certificate-body">
          
          <div class="certificate">
              <div class="row" style=" margin-bottom: -20px; margin-top: 20px;">
                  <div class="col-4">
                      
                       <div class="logo-space">
                <img src="/public/msme.png" style="width:150px;"    />
            </div>  
                  </div>
                  <div class="col-4">
                       <div class="main-logo" style="  display: flex
;
  justify-content: center;  margin-top: 5px;">
                <img src="/public/dsdlogo.png" style="width:200px;"    />
            </div>
                  </div>
                  <div class="col-4">
  <div class="certificate-subheader mt-3">
        <p  style="font-size: 16px;  margin-bottom: -5px;
  font-weight: 700;">REG.2016-0810-1178-0R</p>
                <p class="mt-0" style="font-size: 16px;
  font-weight: 700;">UDYAM-DL-03-0023486</p>
              
            </div>
                  </div>
                  
              </div>
         
            <div class="certificate-header">
                Digital Skill Development 
            </div>
            <div class="certificate-headersub">
                Computer Education 
            </div>
             <div class="iso-info">
                <p style="margin-top: -10px;  color: #0b1d98;
  font-size: 20px;
  font-weight: 600;">Regd. with Ministry of MSME, Govt. of India</p>
               <p style="margin-top: -10px;"><span style="border-radius: 20px;
  font-weight: 700;
  font-size: 20px;
  padding: 10px;
  color: #ffffff;
  width: max-content;
  background: #211e7f;">AN ISO : 9001:2015</span>
   </p> 
                <p class="d-flex" style="justify-content: center;gap:15px;">
                    <span><img  src="https://img.icons8.com/flat-round/25/FA5252/phone.png" alt="phone"/> <span style="  font-size: 18px;
  font-weight: 600;">9810996844,9711606369 </span> </span>
                     <span><img src="https://img.icons8.com/dusk/25/domain.png" alt="domain"/> <span style="  font-size: 18px;
  font-weight: 600;">www.dsdeducation.in</span> </span>
                </p>
               
            </div>
           <hr class="custom-hr">
<br>

<hr class="custom-hr">

            <div class="certificate-body mt-1">
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;">This is to Certify that</p>
 <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;"><strong> {{$certificate->name ?? 'Name'}}</strong></p>
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;">Son / Daughter / Wife of</p>
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;"><strong>Mr. {{$certificate->father_name ?? 'Name'}}</strong></p>
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;">has completed <strong>&ensp; </strong>Months Certificate by</p>
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;"><strong>{{strtoupper($certificate->standard) ?? ''}}</strong></p>
                <p style="font-style: italic;
  font-size: 27px;margin-bottom:8px;">from <strong>Branch. Rithala</strong></p>
            </div>
            <div class="certificate-footer">
                <div class="signature" style=" margin-left: 30px;margin-top: 10px;  text-align: start; ">
                    <p class="mb-0" style="  font-weight: 600;font-size: 15px;"><strong>CERTIFICATE NO. &ensp;:</strong> {{$certificate->certificate_no ?? 'No.'}} </p>
                    <p class="mb-0" style="  font-weight: 600;font-size: 15px;"><strong>ENROLLMENT NO. &ensp;:</strong> </p>
                    <p class="mb-0" style="  font-weight: 600;font-size: 15px;"><strong>ISSUE BY &ensp;&ensp;:</strong> </p>
                    <p class="mb-0" style="  font-weight: 600;font-size: 15px;"><strong>DATE OF ISSUE &ensp;:</strong> {{ \Carbon\Carbon::parse($certificate->date)->format('d/m/Y') }}</p>
                    <p class="mb-0" style="  font-weight: 600;font-size: 15px;"><strong>GRADE &ensp;:</strong> {{strtoupper($certificate->grade) ?? 'Name'}} </p>
                   
                </div>
                <div class="signature d-flex" style="padding-right:40px;margin-top: 90px;
  gap: 70px;">
                    <span>
                        <p style="font-style: italic;
  font-size: 22px;"><strong>Academic  Head</strong></p>
                
                        
                    </span>
                    <span>
                        <p style="font-style: italic;
  font-size: 22px;"><strong>Centre Director</strong></p>
                  
                        
                    </span>
                    
                </div>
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
    document.getElementById("download").addEventListener("click", () => {
        const invoice = document.getElementById("invoice");

        var opt = {
            margin: [10, 5, 10, 5], // More left/right margin to prevent cut-off
            filename: 'certificate.pdf',
            image: { type: 'jpeg', quality: 1 },
            html2canvas: { 
                scale: 2, // Increase scale for high quality
                useCORS: true,
                logging: false,
                allowTaint: false,
                width: invoice.scrollWidth, // Capture full width
                height: invoice.scrollHeight
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        html2pdf().set(opt).from(invoice).save();
    });
};



    </script>
    
</body>
</html>
