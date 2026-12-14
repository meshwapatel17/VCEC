
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate-1</title>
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
  width: 765px;
  height: 570px;
  /*background-color: #618597;*/
  padding: 30px;
  color: #333;
  font-family: 'Inter', sans-serif;
  /*box-shadow: 0 0 5px rgba(0, 0, 0, .5);*/
  /*background: -webkit-repeating-linear-gradient(
    45deg,
    #618597,
    #618597 1px,
    #b2cad6 1px,
    #b2cad6 2px
  );
  background: repeating-linear-gradient(
    90deg,
    #618597,
    #618597 1px,
    #b2cad6 1px,
    #b2cad6 2px
  );*/
  

  .outer-border {
    width: 794px;
    height: -webkit-fill-available;
    position: absolute;
    left: 50%;
    margin-left: -397px;
    /* top: 59%; */
    /* margin-top: -306px; */
    border: 2px solid #000000;
    
}
  .inner-border {
      padding:10px;
    width: 750px;
    height: 480px;
    position: absolute;
    left: 50%;
    margin-left: -375px;
    top: 54%;
    margin-top:-250px;
    border: 8px solid #000000;
  }

  .pm-certificate-border {
    position: relative;
    width: 764px;
    height: 450px;
    padding: 0;
    border: 1px solid #E1E5F0;
    background-color: rgba(255, 255, 255, 1);
    background-image: none;
    

    .pm-certificate-block {
      width: 764px;
      height: 180px;
      position: relative;
      
      margin-top: 40px;
    }

    

    .pm-certificate-title {
      position: relative;
      top: 40px;

      h2 {
        font-size: 34px !important;
      }
    }

    .pm-certificate-body {
     background-image: url('/public/blueframe1.png');
            background-size: cover;
            height: 530px;

      .pm-name-text {
        font-size: 20px;
      }
    }

    .pm-earned {
      margin: 15px 0 20px;
      .pm-earned-text {
        font-size: 20px;
      }
      .pm-credits-text {
        font-size: 15px;
      }
    }

    .pm-course-title {
      .pm-earned-text {
        font-size: 20px;
      }
      .pm-credits-text {
        font-size: 15px;
      }
    }

    .pm-certified {
      font-size: 12px;

      .underline {
        margin-bottom: 5px;
      }
    }

    .pm-certificate-footer {
     width: 650px;
    height: 120px;
    position: relative;
    left: 50%;
    margin-left: -325px;
    bottom: 0px;
    }
  }
}

</style>
</head>
<body>

<section style="margin-top:-15px;">
 
      
      

  <div class="container pm-certificate-container" id="invoice"> 
    <!--<div class="outer-border"></div>-->
    <!--<div class="inner-border"></div>-->
    
    <div class="pm-certificate-border col-xs-12"  >
      <div class="row pm-certificate-header">
      </div>

      <div class="row pm-certificate-body">
          
                <div class="pm-certificate-title cursive col-xs-12 text-center">
                  
                    <img src="{{$institute_detail->logo ?? ''}}"  width="120" /><br>
          <h2 style="
    margin-top: 20px;" style="color:{{$certificate->title_color ?? '#000000'}}">{{ strtoupper($certificate->certificate_title) ?? 'CERTIFICATE NAME' }}</h2>

        </div>
        <div class="pm-certificate-block">
            <div class="col-xs-12">
              <div class="row">
                <div class="col-xs-2"><!-- LEAVE EMPTY --></div>
                <div class="pm-certificate-name  margin-0 col-xs-8 text-center">
                    <span class="pm-earned-text padding-0 block cursive" style="    font-size: 20px;">This Certificates is Proudly awarded to</span>
                  <span class="pm-name-text bold" style="color:#dc3545;font-size: 30px;">{{$certificate->name ?? 'Student Name'}}</span>
                </div>
                <div class="col-xs-2"><!-- LEAVE EMPTY --></div>
              </div>
            </div>          

            <div class="col-xs-12">
              <div class="row">
                <div class="col-xs-2"><!-- LEAVE EMPTY --></div>
                <div class="pm-earned col-xs-8 text-center">
                  <span class="pm-earned-text padding-0 block cursive">Has earned grade {{$certificate->grade ?? 'A+'}} and Certificate of Completion for<br> {{$certificate->course_name ?? ''}} at
{{$institute_detail->business_name ?? ''}}</span>
                </div>
                <div class="col-xs-2"><!-- LEAVE EMPTY --></div>
                <div class="col-xs-12"></div>
              </div>
            </div>
            
          

       
        </div>       
        
        <div class="col-xs-12">
          <div class="row">
            <div class="pm-certificate-footer d-flex" style="gap:40px;justify-content: space-between;">
                <div class="col-xs-6 pm-certified col-xs-4 text-center">
                    <div class="d-flex" style="    align-items: end;gap:15px;">
                        <span>
                  <span class="pm-credits-text block sans" style="color:#dc3545;font-weight: 600;font-size: 15px;">{{$certificate->date ?? ''}}</span>
                  <span class="pm-empty-space block underline"></span>
                  <span class="bold block">Issued Date</span>
                  </span>
                
             
              </div>
                </div>
     
                <div class="col-xs-6 pm-certified col-xs-4 text-center">
                  <span class="pm-credits-text block sans"></span>
                  <span class="pm-empty-space block underline" style="    margin-top: 15px;"></span>
                  <span class="bold block">Authorized Signature</span>
                </div>
                  
            </div>
                <p style=" font-size:12px;   margin-top: -70px;
    text-align: center;
    color: black;">Certificate No: ({{$certificate->certificate_no}})</p>       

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
    const element = document.getElementById("invoice");

    const opt = {
      margin: 0,
      filename: 'certificate.pdf',
      image: { type: 'jpeg', quality: 1 },
      html2canvas: {
        scale: 4, // higher scale for better quality
        useCORS: true,
        scrollY: 0
      },
      jsPDF: {
        unit: 'pt',
        format: [842, 595], // landscape A4 in points (width, height)
        orientation: 'landscape'
      }
    };

    html2pdf().set(opt).from(element).save();
  });
};
</script>


    
</body>
</html>
