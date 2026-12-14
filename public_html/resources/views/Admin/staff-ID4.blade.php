<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff ID Card 4</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <style>
        .id-card {
            width: 300px;
            height: 500px;
            background: url('/public/staff-frame4.png') no-repeat center center;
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
                text-align: center;
            margin-top: 10px;
        }

        .id-card .student-info p {
            margin: 2px 0;
        }
        p{
            color: #000000 !important;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="height: 80vh;">
        <div class="id-card" id="staff_dwonload_id">
            <div class="institute-logo" style="  margin-top: 14px;">
                <img src="{{$staffID->inst_logo ?? 'https://placehold.co/80x80/png'}}" alt="Institute Logo">
            </div>
            <h3 style="color:{{$staffID->header_color ?? '#ffffff'}}">Staff ID Card</h3>
            <div class="student-photo">
                <img src="{{$staffID->staff_photo ?? 'https://placehold.co/100x100/png'}}" alt="Student Photo">
            </div>
                            <h3 style="color: #000000;font-size:20px;margin-bottom: 0px;"> {{ ucwords($staffID->staff_name ?? '') }}</h3>
                            <p style="font-weight:600;margin-bottom: 0rem;">( {{ ucwords($staffID->designation ?? '') }} )</p>

            <div class="student-info">
                <p><strong>Id:</strong> {{$staffID->staff_id ?? ''}}</p>
                <p><strong>Department:</strong> {{$staffID->department ?? ''}}</p>
                <p><strong>Mob:</strong> {{$staffID->phone ?? ''}}</p>
                <p><strong>DOB:</strong> {{ \Carbon\Carbon::parse($staffID->dob ?? '')->format('d M Y') }}</p>
            </div>
        </div>
    </div>
    
       <div class="col-md-12 text-center  mb-2">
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
            filename: 'staffidcard.pdf',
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
