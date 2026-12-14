@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)
@extends('Admin.student.master') 
@section('testcontent')
@php 


$student_details = DB::table('app_program_enquiries')->where('is_admission','=','1')->where('admission_status','=','1')->where('id',$student_login->id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($student_details->name, 0, 1));

 $zoom_setting = DB::table('affiliate_zoom_setting')->where('affiliate_id',$student_login->affiliate_id)->first(); 



@endphp
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.4/main.min.css' rel='stylesheet' />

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
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  /* border: 0px solid #ddd; */
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #6c757d;
  color: white;
}

nav{
   display:none !important;  
    
}

.zoomfull{
    
    display:none !important;
}
</style>    

 <div class="layout-page">
<input type="hidden" id="username"   value="{{$student_login->name}}"  />
<input type="hidden" id="email"   value="{{$student_login->email}}"  />
<input type="hidden" id="zoomId"   value="{{$zoom_setting->zoomId}}"  />
<input type="hidden" id="zoomSecret"   value="{{$zoom_setting->zoomSecret}}"  />

   <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;
    font-weight: 300;
    color: #000000;">{{$formattedDateTime}} </h2>

                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
      
           <!-- Style Switcher -->
          <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <i class='bx bx-sm'></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                  <span class="align-middle"><i class='bx bx-sun me-2'></i>Light</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                  <span class="align-middle"><i class="bx bx-moon me-2"></i>Dark</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                  <span class="align-middle"><i class="bx bx-desktop me-2"></i>System</span>
                </a>
              </li>
            </ul>
          </li>
       
           
          <!-- / Style Switcher-->
          
          <li>&emsp;</li>
          <li>&emsp;</li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow"  style="color: #ffffff;
    border-radius: 50%;
    background: #696cff;padding:3px;" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar ">
                        
                      <span style="font-size:25px;display: block;text-align:center;">{{$firstLetter ?? 'A'}}</span>
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                  
                    
                  
                    <li>
                      <a class="dropdown-item btn_logout" href="javascript:void(0);" >
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
           
           <div class="card p-3"> 
           <h3 style="  font-size: 25px;margin-bottom:4px;
  padding-top: 15px;">My Meetings <span style="font-size:17px;">({{count(($meetings))}}) </span></h3>
    @if(count(($meetings)) == '0')
    
  
    @else
<br>

 <div class="row">

    

  @foreach ($meetings as $meeting)
  <div class="col-lg-4">
  
  <div class=" card mb-2" style="border: 2px solid;padding:8px;">
    
        
   <input type="hidden" id="meetingId" value="{{ $meeting['id'] }}">
   
  
  <div class="card-body" style="padding: 0px;">
    <h3 class="card-title" style="font-size: 20px;
  font-weight: bold;
  color: black;">Topic :  {{ $meeting['topic'] }}</h3>
    
    <ul class="list-group" style="font-weight: 600;background-color:unset !important;">
  <li class="list-group-item" style="background-color:unset !important;">Meeting id : {{ $meeting['id'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">start time : {{ $meeting['start_time'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">Duration : {{ $meeting['duration'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">Created_at : {{ $meeting['created_at'] }}</li>
</ul>

    <a href="javascript:void(0);" class=" mt-1 btn btn-primary join_meeting" data-meeting_id="{{ $meeting['id'] }}" data-password="{{ $meeting['passcode'] }}"  style="font-size: 18px;
  width: -webkit-fill-available;">Join Meeting</a>
  </div>
   </div>
   </div>
   @endforeach
  </div>
  

   
   @endif

 
      
       </div>


            </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        
        <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script src="https://source.zoom.us/3.10.0/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/lodash.min.js"></script>

    <!-- For Client View -->
    <script src="https://source.zoom.us/zoom-meeting-3.10.0.min.js"></script>




    <script>
    $(document).ready(function(){
    
    
      $('.join_meeting').click(function () {
             
             
             var meeting_id = $(this).data('meeting_id');
             var password = $(this).data('password');
             var username = $('#username').val();
            var email = $('#email').val();
              var zoomId = $('#zoomId').val();
            var zoomSecret = $('#zoomSecret').val();
             
          
             
               $('#layout-menu').addClass('zoomfull');
             
      
              ZoomMtg.prepareWebSDK();
        
              var sdkKey = zoomId;   // cliendid 
              var meetingNumber = meeting_id;  
              var passWord = password; 
              var role = 1;
              var userName = username;
              var userEmail = email;
              var registrantToken = ''; 
              var zakToken = ''; 
              var leaveUrl = '/student/zoom-meeting';  
              
              
              fetch('/get-signature', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              },
              body: JSON.stringify({
                meetingNumber: meeting_id,  // Pass the meeting number dynamically
                role: role,
                   zoomSecret:zoomSecret,
                sdkKey:zoomId
                // Pass the role (1 for host, 0 for participant)
              })
            })
            .then((response) => response.json())
            .then((data) => {
             
             
             document.getElementById('zmmtg-root').style.display = 'block';

            ZoomMtg.init({
              leaveUrl: leaveUrl,
              patchJsMedia: true,
              leaveOnPageUnload: false,
              success: (success) => {
                console.log(success);
                ZoomMtg.join({
                  signature: data.signature,
                  sdkKey: sdkKey,
                  meetingNumber: meetingNumber,
                  passWord: passWord,
                  userName: userName,
                  userEmail: userEmail,
                  tk: registrantToken,
                  zak: zakToken,
                  success: (success) => {
                    console.log(success);
                  },
                  error: (error) => {
                    console.log(error); 
                  },
                });
              },
              error: (error) => {
                console.log(error);  
              }
            });
             
              
            })
            .catch((error) => {
              console.log(error);  // Handle errors
            });
       
             
             
      });
           
            
    });
     
     

 
    



            
      
    </script>
@endsection
@endforeach
@else
<script>
  window.location = "{{ url('student/login')}}";
</script> 
@endif