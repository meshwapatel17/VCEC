<!DOCTYPE html>
<html>
<head>
    <title>Marksheet</title>
      <meta name="robots" content="noindex,nofollow" />
  <meta name="csrf-token" content="3M3HyWf2yJOZMsC6S3WUgdrsCJzw4o12BCGss4FV">

    <link rel="apple-touch-icon" sizes="57x57" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
  <link rel="apple-touch-icon" sizes="60x60" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
  <link rel="shortcut icon" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
  
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12pt;
            margin: 40px;
            background: white;
        }
        .print-area {
            border: 5px solid #000; /* Double line border */
            padding: 20px;
            padding-top: 60px; /* Space for fixed print button */
            box-sizing: border-box;
            max-width: 210mm; /* A4 width */
            min-height: 297mm; /* A4 height */
            margin: auto;
            position: relative;
            background: transparent;
            background-repeat: no-repeat;
            background-position: center top;
            background-size: contain; /* Fit background image to width */
        }
        /* Uncomment and set url() to fix a background image for print */
.print-area {
    min-height: 297mm; /* A4 height */
    width: 210mm;      /* A4 width */
    background-image: url('{{ $marksheet_url ?? '' }}');
    background-repeat: no-repeat;
    background-position: center top;
    background-size: contain;
}


        table {
            border-collapse: collapse;
            width: 100%;
            table-layout: fixed;
        }
        td, th {
            border: 1px solid #C6C6C6;
            padding: 6px 8px;
            word-wrap: break-word;
        }
        .no-border {
            border: none !important;
        }
        .header-table td {
            border: none;
            vertical-align: top;
        }
        .title h1, .title h2 {
            margin: 0;
            text-align: center;
        }
        .section-space {
            margin: 16px 0;
        }
        .bg-gray {
            background-color: #EFEFEF;
        }
        .bg-lightgray {
            background-color: #F4F4F4;
        }
        .bold {
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }

        /* Print button fixed on top */
        .print-button {
               text-align: center;
               margin-bottom:15px;
        }
        .print-button button {
            padding: 6px 12px;
            font-size: 10pt;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .print-button button:hover {
            background-color: #45a049;
        }
        
@media print {
            body {
                background: white;
                margin: 0;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-button { display: none !important; }
            /* Hide default header/footer in browser */
            @page { margin: 0; }
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .print-area {
            border: 2px solid #000;
            padding: 24px;
            max-width: 210mm;
            min-height: 297mm;
            margin: auto;
            box-sizing: border-box;
        }



    </style>
</head>
<body>

    <!-- Fixed print button at top center -->
    <div class="print-button">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="print-area" id="printArea">


        <!-- Student Info Table -->
        <table style="margin-bottom: 20px; margin-top:14rem;">
            <tr>
                <td class="bg-gray" style="width: 100px;">Roll No</td>
                <td >{{ $student_detail->roll_no }}</td>
                <td class="bg-gray" style="width: 100px;">Class </td>
                <td >{{ $student_detail->standard }}</td>
            </tr>
            <tr>
                <td class="bg-gray">Name</td>
                <td>{{ strtoupper($student_detail->name) }}</td>
                <td class="bg-gray">Mother's Name</td>
                <td>{{ strtoupper($student_detail->mother_name) }}</td>
            </tr>
            <tr>
                <td class="bg-gray">Date of Birth</td>
                <td>{{ strtoupper($student_detail->dob) }}</td>
                <td class="bg-gray">Father's Name</td>
                <td>{{ strtoupper($student_detail->father_name) }}</td>
            </tr>
        </table>

        <!-- Marks Table -->
        @php
            $grand_total = 0;
            $obtained_total = 0;

            foreach($subjects as $sub){
                $grand_total += $sub->totalmark;
                $obtained_total += $sub->obtainmark;
            }

            $percentage = $grand_total > 0 ? round(($obtained_total / $grand_total) * 100, 2) : 0;
            $result = $percentage >= 33 ? 'Pass' : 'Fail';
        @endphp

        <table>
            <tr class="bg-lightgray">
                <th rowspan="2" style="width: 35%;">Subject</th>
                <th colspan="2" class="text-center">Marks Obtained</th>
            </tr>
            <tr class="bg-lightgray">
                <th class="text-center" style="width: 20%;">Total</th>
                <th class="text-center" style="width: 20%;">Obtained</th>
            </tr>

            @foreach($subjects as $data)
            <tr>
                <td>{{ strtoupper($data->subject) }}</td>
                <td class="text-center">{{ $data->totalmark }}</td>
                <td class="text-center">{{ $data->obtainmark }}</td>
            </tr>
            @endforeach

            <tr>
                <td class="bold">Result</td>
                <td class="text-center bold">{{ $result }}</td>
                <td class="text-center bold">{{ $obtained_total }} / {{ $grand_total }}</td>
            </tr>
            <tr>
                <td class="bold">Percentage</td>
                <td colspan="2" class="text-center bold">{{ $percentage }}%</td>
            </tr>
        </table>

        <!-- Signatures -->
        <div style="margin-top:50px;">
            <table style="width:100%; border:none;">
                <tr>
                    <td class="no-border text-left">
                        <p style="margin:60px 0 0 0;">________________________</p>
                        <p style="margin:5px; font-weight:bold;">Teacher’s Signature</p>
                    </td>
                    <td class="no-border text-right" style="text-align: right;">
                        <p style="margin:60px 0 0 0;">________________________</p>
                        <p style="margin:5px; font-weight:bold;">Principal’s Signature</p>
                    </td>
                </tr>
            </table>
        </div>

    </div>

</body>
</html>
