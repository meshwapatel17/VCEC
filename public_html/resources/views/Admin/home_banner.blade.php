@if(Session::get('admin_login'))
 @php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp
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
     $homebanner= DB::table('app_program_home_banner')->where('affiliate_id',$adminlogin->id)->first();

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
   
   
            .custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 30px;
  }
  
  .custom-switch input { 
    opacity: 0;
    width: 0;
    height: 0;
  }
  
  .custom-switch-indicator {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: red;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  .custom-switch-indicator:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 5px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
  }
  
  
  
  input:checked + .custom-switch-indicator:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
  }
  
  /* Rounded sliders */
  .custom-switch-indicator {
    border-radius: 34px;
  }
  
  .custom-switch-indicator:before {
    border-radius: 50%;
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
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;"> Add Home Banner</b>
            </h3>
            <div class="card-body">
              <div class="contact_form">
                <form method="post" id="add_form">
                     @csrf
                     <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                                     <div class="row">
                       {{-- Banners 1 to 10 --}}
                       @for($i = 1; $i <= 10; $i++)
                       <div class="form-group mb-3 col-md-4">
                         <label class="form-label"><b>Banner {{ $i }}</b> <small class="text-muted">(1270x300)px</small></label>
                         <input class="form-control" type="file" accept="image/*" name="banner{{ $i }}" />
                         @if($homebanner && !empty($homebanner->{'banner'.$i}))
                         <hr>
                         <img src="{{ $homebanner->{'banner'.$i} }}" style="height:100px;width:100%;object-fit:cover;border-radius:6px;margin-top:5px;" />
                         <small class="text-success">&#10003; Uploaded</small>
                         @endif
                       </div>
                       @endfor

                       {{-- URLs 1 to 10 --}}
                       @for($i = 1; $i <= 10; $i++)
                       <div class="form-group mb-2 col-md-4">
                         <label class="form-label">URL {{ $i }} <small class="text-muted">(for Banner {{ $i }})</small></label>
                         <input class="form-control" type="text" name="url{{ $i }}" value="{{ $homebanner->{ 'url'.$i} ?? '' }}" placeholder="https://" />
                       </div>
                       @endfor

                       <div class="form-group mb-2 col-md-12 mt-2">
                         <button type="submit" class="btn btn-primary px-4" id="btn_contact">
                           <span class="spinner-border spinner-border-sm" style="display:none;"></span>
                           &nbsp; Publish Banners
                         </button>
                       </div>
                   </div>
                 </form>
              </div>
            </div>
          </div>
        </div>

      
     
    </section>

 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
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
          url: "{{url('add_home_banner')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
swal("Banner Added Successfully", "", "success").then(() => {
    location.reload();
});
           $('#add_form')[0].reset();

            view_income_api(currentPage);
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
 
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif