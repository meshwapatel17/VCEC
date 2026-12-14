@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 

$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

@endphp
<style>
 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
    @media only screen and (max-width: 768px) {
     
           .dt-button{
           display:none !important;
       } 
       
   }
   @media only screen and (min-width: 768px) {
     
           .mobile_excel{
         display:none !important;
     }
      }
    .container{
        padding:unset !important;
    }
   }
</style>
 <div class="layout-page">
          <!-- Navbar -->

      




          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body> 
    <section class="main" style="">
      <!-- Begin Page Content -->
      <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:16px;"> Setup Fee of <span style="font-size:22px;">  {{$student_detail->name}} [{{$student_detail->admission_no ?? ''}}] </span></b>
            </h3>
            <div class="card-body">
              <div class="contact_form">
                <form method="post" id="add_form"> 
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                <input type="hidden" name="id" value="{{$student_detail->id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Fee Type</label>
                     <select class="form-control" name="fee_type" aria-label="Default select example"> 
    <option disabled {{ empty($student_detail->fee_type) ? 'selected' : '' }}>Select</option> 
    <option value="One-Time" {{ ($student_detail->fee_type ?? '') == 'One-Time' ? 'selected' : '' }}>One-Time</option> 
    <option value="EMI" {{ ($student_detail->fee_type ?? '') == 'EMI' ? 'selected' : '' }}>EMI</option> 
</select>

                    </div>
             
                
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Total Fee</label>
                      <input class="form-control" type="number" name="total_fee" value="{{$student_detail->total_fee ?? ''}}" required />
                      <span class="Error"></span>
                    </div>
                  
                    <div class="form-group mb-2 mt-3 contact-btn pl-3">
                      <button type="submit" class="btn  btn-primary" id="btn_contact">Update Now</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
           
           
           @if($student_detail->fee_type == 'EMI')
        <!-- DataTales Example -->
        <div class="card shadow mb-4">

          <div class="card-header py-3">
            <h3 class="mt-2" style="">
              <b style="font-size:18px;">Create EMI</b>

            </h3>
            <div class="row">
            <form id="emi_form">
    @csrf
    <input type="hidden" name="affiliate_id" value="{{ $student_detail->affiliate_id }}">
    <input type="hidden" name="student_id" value="{{ $student_detail->id }}">
    <input type="hidden" name="total_fee" id="total_fee" value="{{ $student_detail->total_fee}}">

    <div class="row">
        @if($emi_details && count($emi_details) > 0)
            <div class="col-md-12">
                <h5>Existing EMI Schedule <a href="javascript:void(0);" style="float:right;" class="btn btn-sm btn-danger delete_emi" data-student_id="{{$student_detail->id}}" >Delete All EMI</a></h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Due Date</th>
                            <th>Amount (₹)</th>
                            <th>Status</th>
                            <th>Pay</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($emi_details as $index => $emi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <input type="date" name="due_date[]" class="form-control" value="{{ \Carbon\Carbon::parse($emi->due_date)->format('Y-m-d') }}" required>
                                    <input type="hidden" name="emi_id[]" value="{{ $emi->id }}">
                                    <input type="hidden" name="paid_status[]" value="{{ $emi->paid_status }}">
                                </td>
                                <td>
                                    <input type="number" name="amount[]" class="form-control"  value="{{ $emi->submited_fee }}" required>
                                </td>
<td>
    @if($emi->paid_status == 'unpaid')
        <span class="badge bg-warning text-white">Pending</span>
    @else
        <span class="badge bg-success">Paid</span>
    @endif
</td>


<td>
    
     @if($emi->paid_status == 'unpaid')
  
  <a href="javascript:void(0);" class="btn btn-sm btn-primary pay_fee" data-id="{{$emi->id}}" data-submited_fee="{{$emi->submited_fee}}" data-due_date="{{$emi->due_date}}">Collect</a>
  
  @else
  
   <a href="javascript:void(0);" class="btn btn-sm btn-success">Paid</a>
  @endif 
    
    
</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
       <div class="form-group mb-2 col-md-6">
    <label class="form-label">EMI Start Date</label>
    <input class="form-control" type="date" id="emi_start_date" required />
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">EMI Duration (Months)</label>
    <select class="form-control" name="emi_months" id="emi_months" required>
        <option selected disabled>Select EMI of Month</option>
        @for($i = 2; $i <= 24; $i++)
            <option value="{{ $i }}">{{ $i }} Months</option>
        @endfor
    </select>
</div>
<div id="emi_schedule" class="col-md-12 mt-3"></div>

        @endif

        <div class="form-group mb-2 mt-2 col-md-12">
            <button type="submit" class="btn btn-success">
                {{ $emi_details ? 'Update EMI Plan' : 'Submit EMI Plan' }}
            </button>
        </div>
    </div>
</form>


                
            </div>
                                             

          </div>
          
        </div>
        
        @endif
      <!-- /.container-fluid -->
    
         <!--Delete Modal-->
          <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                                        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <form method="POST" id="delete_yes" action="javascript:void(0);">
                  <div class="modal-body"> @csrf <input type="hidden" name="student_id" id="deleted_id" value="" />
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                    <p class="text-center" style="color:black;font-weight:400;font-size:18px;">Are you sure to delete all EMI, this will result of loose all fee detail to this student</p>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!--Delete Modal-->
          
                    <div class="modal fade" id="SchedulefeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Collect Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="emifee_form">
                        <input type="hidden" name="id" id="fees_id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                        <fieldset>
                          <div class="row">
                           
                         
                             <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="collecting_amount"  name="submited_fee" readonly type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                          
                          
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" type="date" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Reciept No. </label>
                                <input class="form-control" name="receipet_no" type="text" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for=""> Payment Mode</label>
                                <select class="form-control" name="payment_mode" id="selecetion_payment_mode" required aria-label="Default select example">
                                  <option value="Online">Online</option>
                                  <option value="Offline">Offline</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="row" id="payment_selected_option"></div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control " name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
                            </div>
                             
                               
                            <div class="col-sm-12">
                              <div class="form-check mb-2">
  <input class="form-check-input" type="checkbox" value="1" name="student_copy">
  <label class="form-check-label" for="flexCheckDefault">
  Do you want to generated student copy ?
  </label>
</div>
                            </div>
                            
                            
                          </div>
                         
                          
                         
                          <button type="submit" class="btn btn-primary mt-3" id="btn_fee_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

    </section> 

 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
    
    
    
    // Run this when the DOM is fully loaded

document.addEventListener("DOMContentLoaded", function () {
    const tuitionInput = document.querySelector('input[name="tuition_fees"]');
    const otherInput = document.querySelector('input[name="other_amount"]');
    const discountInput = document.querySelector('input[name="discountonfee"]');
    const discountPercentInput = document.querySelector('input[name="discount_percentage"]');
    const finalFeeInput = document.querySelector('input[name="total_fee"]');

    function calculateFinalFee() {
        const tuition = parseFloat(tuitionInput.value) || 0;
        const other = parseFloat(otherInput.value) || 0;
        let discount = parseFloat(discountInput.value) || 0;

        const total = tuition + other - discount;
        finalFeeInput.value = total >= 0 ? total : 0;
    }

    function updateDiscountAmountFromPercent() {
        const tuition = parseFloat(tuitionInput.value) || 0;
        const other = parseFloat(otherInput.value) || 0;
        const total = tuition + other;

        const discountPercent = parseFloat(discountPercentInput.value) || 0;
        const discount = (total * discountPercent) / 100;

        discountInput.value = discount.toFixed(0);
        calculateFinalFee();
    }

    function updateDiscountPercentFromAmount() {
        const tuition = parseFloat(tuitionInput.value) || 0;
        const other = parseFloat(otherInput.value) || 0;
        const total = tuition + other;

        const discount = parseFloat(discountInput.value) || 0;
        const percent = total > 0 ? (discount / total) * 100 : 0;

        discountPercentInput.value = percent.toFixed(2);
        calculateFinalFee();
    }

    // Recalculate final fee and update percentage when discount amount changes
    discountInput.addEventListener('input', updateDiscountPercentFromAmount);

    // Update discount amount when percentage changes
    discountPercentInput.addEventListener('input', updateDiscountAmountFromPercent);

    // Update both when tuition or other fees change
    [tuitionInput, otherInput].forEach(input => {
        input.addEventListener('input', function () {
            updateDiscountAmountFromPercent(); // recalculate both amount and final fee
        });
    });
});



// Create Emi 

document.addEventListener("DOMContentLoaded", function () {
    const emiStartDateInput = document.getElementById('emi_start_date');
    const emiMonthsSelect = document.getElementById('emi_months');
    const finalFeeInput = document.querySelector('input[name="total_fee"]');
    const emiScheduleDiv = document.getElementById('emi_schedule');

    function addMonthsToDate(dateStr, monthsToAdd) {
        const date = new Date(dateStr);
        const newMonth = date.getMonth() + monthsToAdd;
        date.setMonth(newMonth);
        return date.toISOString().slice(0, 10);
    }

    // Function to generate EMI schedule
    function generateEmiSchedule() {
        const months = parseInt(emiMonthsSelect.value);
        const startDate = emiStartDateInput.value;
        const totalFee = parseFloat(finalFeeInput.value) || 0;

        if (!months || !startDate || totalFee <= 0) {
            emiScheduleDiv.innerHTML = "<p class='text-danger'>Select a valid EMI start date, months and enter a valid Final Fee.</p>";
            return;
        }

        const monthlyAmount = (totalFee / months).toFixed(0);
        let html = `<h5>EMI Schedule (₹${monthlyAmount} x ${months})</h5>`;

        for (let i = 0; i < months; i++) {
            const dueDate = addMonthsToDate(startDate, i);

            html += `
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label>Installment ${i + 1} Due Date</label>
                        <input type="date" name="due_date[]" class="form-control" value="${dueDate}" required />
                    </div>
                    <div class="col-md-6">
                        <label>Amount</label>
                        <input type="text" name="amount[]" class="form-control" value="${monthlyAmount}" required />
                    </div>
                </div>
            `;
        }

        emiScheduleDiv.innerHTML = html;
    }

    emiStartDateInput.addEventListener('change', generateEmiSchedule);
    emiMonthsSelect.addEventListener('change', generateEmiSchedule);
});

// End Create EMI

            const { jsPDF } = window.jspdf;



      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('setup_student_fee')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
           
                          swal("Fee Setup Done Successfully", "", "success")
    .then(() => {
        location.reload(); // Reload the current page
    });

            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
     
   


 // AJAX Form Submission
document.getElementById('emi_form').addEventListener('submit', function (e) {
    e.preventDefault();

    const totalFee = parseFloat(document.getElementById('total_fee').value);
    const amountInputs = document.querySelectorAll('input[name="amount[]"]');

    let totalEmi = 0;
    amountInputs.forEach(input => {
        totalEmi += parseFloat(input.value || 0);
    });

    if (totalFee !== totalEmi) {
        swal("Mismatch", `Total EMI amount (₹${totalEmi}) must be equal to the Total Fee (₹${totalFee}).`, "error");
        return;
    }

    const formData = new FormData(this);

    fetch("/store-emi-fee", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            swal("EMI saved successfully!", "", "success").then(() => {
                location.reload();
            });
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => {
        console.error("Error submitting EMI form:", err);
    });
});

  
  
  // Delete EMI  delete_emi
  
      $('.delete_emi').on('click', function(e) {
            var id = $(this).attr("data-student_id");
            $('#deleted_id').val(id);
            $('#deleteModal').modal('show');
          });
          
          
           $('#delete_yes').submit(function(e) {
            $("#remove").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('delete_all_emi')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#deleteModal').modal('hide');
                swal("Data Deleted  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
                $("#remove").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "Data not deleted ", "error");
                $("#remove").prop('disabled', false);
              }
            });
          });
          
          // Pay Fee 
          
            $('.pay_fee').on('click', function(e) {
            var id = $(this).attr("data-id");
            var due_date = $(this).attr("data-due_date");
            var submited_fee = $(this).attr("data-submited_fee");
            
          
            $('#fees_id').val(id);
            $('#collecting_amount').val(submited_fee);
            $('#SchedulefeeModal').modal('show');
          });
          
  
  
        // Get the select element by its id
              var selectElement = document.getElementById('selecetion_payment_mode');
              // Add a change event listener to the select element
              selectElement.addEventListener('change', function(){
                  // Get the selected option value
                  var selectedOption = selectElement.value;
                  if (selectedOption == "Online") {
                    $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label" class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control" name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                        $('#cheque_no_div').html(''); 
                        $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_idsss" required  type="text">'); 
                        }
                        else if (selectedOption == "Offline") {
                          $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_idsss"  type="text">'); 
                          $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"    class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"   name = "online_offline_payment_option"    id = "online_offline_payment_option" > <option value = "CASH" > CASH </option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                            // cheque function 
                            var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                            console.log(cheqyesselectElement);
                            cheqyesselectElement.addEventListener('change', function() {
                                var chequeselectedOption = cheqyesselectElement.value;
                                if (chequeselectedOption == "CHEQUE") {
                                 $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_idsss"  required type="text">'); 
                                  $('#cheque_no_div').html('<label class = "form-label"    class = "control-label mb-10" > Cheque No. </label> <input class = "form-control"   type = "text"   name = "cheque_no" />');
                                  }
                                  else {
                                    $('#cheque_no_div').html('');
                                    
                                     $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control "  name="transaction_idsss" required type="text">'); 
                                  }
                                });
                            }
                            else {
                              $('#payment_selected_option').html('');
                            }
                          });
                        // already select
                        var selectElement = document.getElementById('selecetion_payment_mode');
                        var selectedOption = selectElement.value;
                        if (selectedOption == "Online") {
                          $('#payment_selected_option').html('<div class = "col-lg-12" ><label class = "form-label"    class = "control-label mb-10" >Select Option<small style = "color:green;"></label><select class = "form-control"    name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                          }
                          else if (selectedOption == "Offline") {
                            $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"  class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"  name = "online_offline_payment_option"  id = "online_offline_payment_option" > <option value = "CASH" > CASH < /option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                              // cheque function 
                              var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                              
                              cheqyesselectElement.addEventListener('change', function() {
                                  var chequeselectedOption = cheqyesselectElement.value;
                                  if (chequeselectedOption == "CHEQUE") {
                                    $('#cheque_no_div').html('<label class = "form-label"  class = "control-label mb-10" > Cheque No. </label>');
                                    }
                                    else {
                                      $('#cheque_no_div').html('');
                                    }
                                  });
                              }
                              else {
                                $('#payment_selected_option').html('');
                              }
                              
                               // End already select
                               
                               
                               
        $('#emifee_form').submit(function(e) {
        $("#btn_fee_received").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('student_submit_emi')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
           
          
            swal("Fee Submited  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });
           $('#emifee_form')[0].reset();
           
           $('#SchedulefeeModal').modal('hide');

            $("#btn_fee_received").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_fee_received").prop('disabled', false);
          }
        });
      });
    </script>
  </body>

            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>

@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('staff/login')}}";
</script> @endif