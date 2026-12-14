<!DOCTYPE html>
<html>
<head>
         
    <title>Admit Card</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kalam&family=Poppins:wght@500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
<style type="text/css">
    * {
      padding: 0;
      margin: 0;
    }

    /*            body{padding: 0; margin:0; font-family: arial; color: #000; font-size: 14px; line-height: normal;}*/
    .tableone {}

    .tableone td {
      padding: 5px 10px
    }

    table.denifittable {
      border: 1px solid #999;
      border-collapse: collapse;
    }

    .denifittable th {
      padding: 10px 10px;
      font-weight: normal;
      border-collapse: collapse;
      border-right: 1px solid #999;
      border-bottom: 1px solid #999;
    }

    .denifittable td {
      padding: 10px 10px;
      font-weight: bold;
      border-collapse: collapse;
      border-left: 1px solid #999;
    }

    .mark-container {
      width: 1000px;
      position: relative;
      z-index: 2;
      margin: 0 auto;
      margin-top:30px;
      padding: 20px 30px;
    }

    .tcmybg {
      background: top center;
      background-size: 100% 100%;
      position: absolute;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 1;
    }
  </style>
</head>
<body>
  
    
  <div class="container-fluid">
<div class="mark-container mt-2" style="border:2px solid #373b3e;" id="print_div">
    <table cellpadding="0" cellspacing="0" width="100%">
      <tbody>
        <tr>
          <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%">
              <tbody>
                <tr>
                  <td valign="top" align="center" width="100">
                    <img src="{{$admit_design->left_logo}}" width="150" >
                  </td>
                  <td valign="top">
                    <table cellpadding="0" cellspacing="0" width="100%">
                      <tbody>
                        <tr>
                          <td valign="top" height="5"></td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                  <td width="100" valign="top" align="center">
                    <img src="{{$admit_design->right_logo}}" width="150" >
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
        <tr>
          <td valign="top" style="text-align: center; text-transform: capitalize; text-decoration: underline; font-weight: bold; padding-top: 5px;">{{$admit_design->exam_name}}</td>
        </tr>
        <tr>
          <td valign="top" height="10"></td>
        </tr>
        <tr>
          <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" style="text-transform: uppercase;">
              <tbody>
                <tr>
                  <td valign="top">
                    <table cellpadding="0" cellspacing="0" width="100%">
                      <tbody>
                        <tr>
                          <td valign="top" width="20%" style="padding-bottom: 10px;"> Roll Number</td>
                          <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>
                          <td valign="top" width="25%" style="font-weight: bold;padding-bottom: 10px;">{{$student_details->roll_no}}</td>
                          <td valign="top" width="20%" style="padding-bottom: 10px;"> Admission No</td>
                          <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>

                          <td valign="top" width="25%" style="font-weight: bold;padding-bottom: 10px;">{{$student_details->admission_no}}</td>
                        </tr>
                        <tr>
                          <td valign="top" style="padding-bottom: 10px;"> Candidates Name</td>
                         <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>

                          <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">{{$student_details->name}}</td>
                        </tr>
                        <tr></tr>
                        <tr>
                          <td valign="top" style="padding-bottom: 10px;">Father's Name</td>
                         <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>

                          <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">{{$student_details->father_name}}</td>
                        </tr>
                        <tr></tr>
                        <tr>
                          <td valign="top" style="padding-bottom: 10px;">School Name</td>
                        <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>

                          <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">{{$admit_design->school_name}}</td>
                        </tr>
                        <tr>
                          <td valign="top" style="padding-bottom: 10px;">Exam Center</td>
                        <td valign="top" width="5%" style="padding-bottom: 10px;"> -</td>

                          <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">{{$admit_design->exam_center}}</td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
        <tr>
          <td valign="top" height="10"></td>
        </tr>
        <tr>
          <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" class="denifittable">
              <tbody>
                <tr>
                  <th valign="top" style="text-align: center; text-transform: uppercase;">Subject</th>
                  <th valign="top" style="text-align: center; text-transform: uppercase;">Date</th>
                  <th valign="top" style="text-align: center; text-transform: uppercase;"> Time</th>
                  <th valign="top" style="text-align: center; text-transform: uppercase;">Duration</th>
                  <th valign="top" style="text-align: center; text-transform: uppercase;">Room No.</th>
                </tr>
                
                @foreach($exam_details as $data)
                <tr style="border-bottom:1px solid #ebebeb;">
                  <td valign="top" style="text-align: center;">{{$data->subject}}</td>
                  <td style="text-align: center;text-transform: uppercase;">{{$data->date}}</td>
                  <td style="text-align: center;text-transform: uppercase;">{{$data->start_time}}</td>
                  <td style="text-align: center;text-transform: uppercase;">{{$data->duration}}</td>
                  <td style="text-align: center;text-transform: uppercase;">{{$data->room_no}}</td>
                </tr>
                
             @endforeach
              </tbody>
            </table>
          </td>
        </tr>
        <tr>
          <td valign="top" height="5"></td>
        </tr>
        <tr>
          <td valign="top" height="20px"></td>
        </tr>
        <tr>
          <td align="right" valign="top">
            <table cellpadding="0" cellspacing="0" width="100%" style="text-align: center;">
              <tbody>
                <tr>
                  <td valign="top">
                    <img src="{{$admit_design->sign}}" width="100" height="38">
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  
  </div>
  <div class="mt-3" style="display: grid;justify-content: center;">
      
          <button class="btn btn-primary print_click"  id="print_click">Print</button>

  </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

   <script>
   $('.print_click').click(function(){
const invoice = document.getElementById("print_div");
          
          var opt = {
            margin: 1,
            filename: 'admitcard.pdf',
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
});
        
        
           $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
      
    </script>
    </body>
</html>
