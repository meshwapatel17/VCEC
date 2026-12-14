@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
$income_head = DB::table('app_program_income_head')->where('affiliate_id',$adminlogin->id)->get();
$incomes = DB::table('app_program_incomes')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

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
    .dt-button{
        
        float:right;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }
</style>

 <div class="layout-page">
          <!-- Navbar -->

       

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
           
   <body>
    
    <section class="main" style="">
      <!-- Begin Page Content -->
      <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" >
              <b style="font-size:18px;"> Import Student Admission </b>
            </h3>
             @if($adminlogin->id == '2834')
         <p><span style="font-size:20px;font-weight:bold;"> Field Details : </span> <span>1.Sr no.| 2.Admission No. |3.Roll No. | 4. Course | 5.Section | 6.First Name |  7. Last Name | 8.Email | 9.Phone | 10. Address | 11. Gender | 12. Admission Date | 13. Total Fee | 14. Father Name | 15. Father Name | 16. Mother Name | 17. Mother Phone | 18. Login Id | 19. Login Password
         | 20. DOB</span></p>
         
         @else
         <p><span style="font-size:20px;font-weight:bold;"> Field Details : </span> <span>1.Sr no.| 2.Admission No. |3.Roll No. | 4. Course | 5.Section | 6. Name | 7.Email | 8.Phone | 9. Address | 10. Gender | 11. Admission Date | 12. Total Fee | 13. Father Name | 14. Father Name | 15. Mother Name | 16. Mother Phone | 17. Login Id | 18. Login Password
         | 19. DOB</span></p>
         
         @endif

            <div class="card-body">
              <div class="contact_form">
                <form method="post" action="javascript:void(0);" id="add_form"> 
                @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row">
                  
                    <div class="form-group mb-2 col-md-6">
                      <input class="form-control" type="file" name="file_import" required />
                    </div>
                
          
                    <div class="form-group mb-2 contact-btn pl-3">
                      <button type="submit" class="btn btn-primary" id="btn_contact">Submit Now</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- DataTales Example -->
      <!-- /.container-fluid -->
  

    </section>
    

    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('import_admission')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Data Imported Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_contact").prop('disabled', false);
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
window.location = "{{ url('admin/login')}}";
</script> @endif