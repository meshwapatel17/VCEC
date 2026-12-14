<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Card 3</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <style>
        .id-card {
            width: 300px;
            height: 500px;
            background: url('/public/idcframe3.png') no-repeat center center;
            background-size: cover;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
        }

        .id-card h3 {
            margin-top: 10px;
            font-weight: bold;
        }

        .id-card .institute-logo img {
            width: 80px;
            height: auto;
        }

        .id-card .student-photo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-top: 10px;
        }

        .id-card .student-info {
                text-align: -webkit-left;
            margin-top: 15px;
        }

        .id-card .student-info p {
            margin: 5px 0;
        }
        p{
            color: #000000 !important;
            font-size:14px;
            font-weight:400;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="height: 80vh;">
         <div class="id-card" id="staff_dwonload_id">
            <div class="institute-logo">
                <img src="{{$studentID->inst_logo ?? 'https://placehold.co/80x80/png'}}" alt="Institute Logo">
            </div>
            <h5 style="color:{{$studentID->header_color ?? '#ffffff'}};    margin-bottom: 0px;">{{ ucwords($studentID->card_title ?? '') }}</h5>
            <div class="student-photo">
                <img src="{{$studentID->photo ?? 'https://placehold.co/100x100/png'}}" alt="Student Photo">
            </div>
                            <h3 class="mt-2" style="color: #000000;font-size:17px;"> {{ ucwords($studentID->name ?? '') }}</h3>

            <div class="student-info">
                <p class="mb-0 mt-0"><strong>Class:</strong> {{$studentID->standard ?? ''}}</p>
                @if($affiliate_id =="2790")
                <p class="mb-0 mt-0"><strong>Course:</strong> {{$studentID->section ?? ''}}</p>
                @else
                <p class="mb-0 mt-0"><strong>Section:</strong> {{$studentID->section ?? ''}}</p>
                @endif
                <p class="mb-0 mt-0"><strong>DOB:</strong> {{$studentID->dob ?? ''}}</p>
                <p class="mb-0 mt-0"><strong>Mobile:</strong> {{$studentID->phone ?? ''}}</p>
                <p class="mb-0 mt-0"><strong>Email:</strong> {{$studentID->email ?? ''}}</p>
                
                
                 @if($affiliate_id =="2790")
                <p class="mb-0 mt-0" style="    font-size: 10px;"><strong>Address:</strong> {{$studentID->address ?? ''}}</p>
                @else
                <p class="mb-0 mt-0"><strong>Address:</strong> {{$studentID->address ?? ''}}</p>
                @endif
            </div>
        </div>
    </div>
    
       <div class="col-md-12 text-center mt-3  mb-2">
                <button class="btn btn-primary" id="download" style="">Download PDF</button>
            </div>
</body>
   <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
    <script>
      window.onload = function() {
        document.getElementById("download").addEventListener("click", () => {
          const invoice = this.document.getElementById("staff_dwonload_id");
          console.log(invoice);
          console.log(window);
          var opt = {
            margin: 1,
            filename: 'studentcard.pdf',
            image: {
              type: 'jpeg',
              quality: 0.98
            },
            html2canvas: {
              scale: 2
            },
            jsPDF: {
              unit: 'mm',
              format: [270, 297],
              orientation: 'portrait'
            }
          };
          html2pdf().from(invoice).set(opt).save();
        })
      }
    </script>
</html>
