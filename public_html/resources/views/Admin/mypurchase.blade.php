@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$enquiry = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->get();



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
          nav{
        display:none !important; 
     }
       
   }
   @media only screen and (min-width: 768px) {
     
           .mobile_excel{
         display:none !important;
     }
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

            <div class="container flex-grow-1 container-p-y">
           
 <section class="main" style="">

   
   
    
    
     <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;"><b style="font-size:18px;">Billing & Account</b></h3>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                            <th>Plan</th>
                                            <th>Transaction id</th>
                                            
                                            <th>Payment Mode</th> 
                                            <th>Subscription Date</th> 
                                            <th>Validity(Days)</th> 
                                            <th>Expire On</th> 
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
                                    
      
      @foreach($enquiry as $key=>$data) 
      <tr>
          <td>{{$key+1}}</td>
          <td class="text-center">{{$data->package}}</td>
          <td class="text-center">{{$data->transaction_id}}</td>
          <td class="text-center">{{$data->payment_method}}</td>
          <td class="text-center">{{$data->created_at}}</td>
          <td class="text-center">{{$data->validity }}</td>
          <td class="text-center">{{$data->expiry}}</td>
        </tr>
        @endforeach
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

</section>

            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>


@endsection
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif