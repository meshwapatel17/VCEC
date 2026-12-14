@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
 @php $premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first(); 
 $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first(); 

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
 $zoom_setting = DB::table('affiliate_zoom_setting')->where('affiliate_id',$adminlogin->id)->first(); 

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
   
    .dt-button{
        
        float:right;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }html, body {
  min-width: 0 !important;
}

#zmmtg-root {
  display: none;
  min-width: 0 !important;
}

nav{
   display:none !important;  
    
}

.zoomfull{
    
    display:none !important;
}

.float{
    
   display:none !important;  
}

</style>

 <div class="layout-page">
          <!-- Navbar -->

<input type="hidden" id="username"   value="{{$adminlogin->business_name}}"  />
<input type="hidden" id="email"   value="{{$adminlogin->email}}"  />
<input type="hidden" id="zoomId"   value="{{$zoom_setting->zoomId}}"  />
<input type="hidden" id="zoomSecret"   value="{{$zoom_setting->zoomSecret}}"  />
 

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
           
           <div class="card p-3"> 
           <h3 style="  font-size: 25px;
  padding-top: 15px;">My Meetings <span style="font-size:17px;">({{count(($meetings))}}) <span>     <button type="button" class="btn btn-primary" style="  float: right;
  margin-top: -10px;" data-bs-toggle="modal" data-bs-target="#CreateMeetingModal">
 Create New Meeting
</button></span></span></h3>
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
  color: black;">Topic :  {{ $meeting['topic'] }} <span>  <span class="deleteMeeting" data-id="{{$meeting['id']}}" style="float: right;margin-bottom:5px;"><img width="25" height="25" src="https://img.icons8.com/pastel-glyph/25/trash.png" alt="trash"/></span></span></h3>
    
    <ul class="list-group" style="font-weight: 600;background-color:unset !important;">
  <li class="list-group-item" style="background-color:unset !important;">Meeting id : {{ $meeting['id'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">start time : {{ $meeting['start_time'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">Duration : {{ $meeting['duration'] }}</li>
  <li class="list-group-item" style="background-color:unset !important;">Created_at : {{ $meeting['created_at'] }}</li>
</ul>

    <a href="javascript:void(0);" class=" mt-1 btn btn-primary join_meeting" data-meeting_id="{{ $meeting['id'] }}" data-password="{{ $meeting['passcode'] }}"  style="font-size: 18px;
  width: -webkit-fill-available;">Start Meeting</a>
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
       
        
<!-- Modal -->
<div class="modal fade" id="CreateMeetingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottm:2px solid #cccccc;">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Create New Meeting</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form id="createMeetingForm" action="javascript:void(0);" method="POST">
          <div class="row">
              
              <div class="col-12">
                  
                  <div class="mb-2">
                          <label for="topic">Topic:</label>
        <input type="text" id="topic" class="form-control" name="topic" required>
                      
                  </div>
                  <div class="mb-2">
                       <label for="start_time">Start Time (ISO 8601):</label>
        <input type="date" id="start_time" class="form-control" name="start_time" placeholder="2024-12-10T10:00:00Z">
                      
                  </div>
                  <div class="mb-2">
                        <label for="duration">Duration (minutes):</label>
        <input type="number" id="duration" class="form-control" name="duration" required>
                      
                  </div>
            
            
                  <div class="mb-2">
                <button type="button" class="btn btn-primary" id="btn_create_meeting">Submit</button>
                      
                  </div>
              </div>
              
          </div>

        </form>

      </div>
  
    </div>
  </div>
</div>

<div id="meetingSDKElement">
   
</div>

  <!--Edit Modal-->
  
  <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    
           
      <div class="modal-body">
         
              <input type="hidden" id="deletemeetingId" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="deleteyesbtn">Done</button>
      </div>
       
     
</div>
    </div>
  </div>

 </div>


<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script src="https://source.zoom.us/3.10.0/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/3.10.0/lib/vendor/lodash.min.js"></script>

    <!-- For Client View -->
    <script src="https://source.zoom.us/zoom-meeting-3.10.0.min.js"></script>




    <script>
    $(document).ready(function(){
    
     //create meeting
     $('#btn_create_meeting').click(function (e) {
          
                
                const formData = {
                    topic: $('#topic').val(),
                    agenda: $('#agenda').val(),
                    start_time: $('#start_time').val(),
                    duration: $('#duration').val(),
                    type: 2, // Scheduled meeting
                };
                
                $('#btn_create_meeting').css('disabled','true');

                $.ajax({
                    url: '/zoom/meetings', // Laravel route
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function (response) {
                        
                        swal("Meeting Created", "Meeting Created Successfully", "success").then(() => {
                            location.reload();
                        });
                        
                       
                    },
                    error: function (xhr) {
                       
                    }
                });
            });
            
    //delete meeting
      $('.deleteMeeting').click(function () {
          
          
          var id = $(this).attr("data-id");
       
          $('#deletemeetingId').val(id);
          
          $('#deleteModal').modal('show')
          
          
                
            });
            
            
      $('#deleteyesbtn').click(function () {
          
          
    const meetingId = $('#deletemeetingId').val();
    
 
                
                var formData = new FormData();
              
                formData.append('meetingId', meetingId); // additional data
                
                $.ajax({
                    type: "POST",
                  url: "/delete_meeting",
                  data: formData,
                  processData: false,
                  contentType: false,
                  dataType: 'json',
                  encode: true,
                    success: function (response) {
                                  $('#deleteModal').modal('hide')

                       swal("Meeting Deleted", "Meeting Deleted Successfully", "success").then(() => {
                            location.reload();
                        });

                  
                    },
                    error: function (xhr) {
                     
                    }
                });
          
          
                
            });
            
            
            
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
              var leaveUrl = '/zoom/meeting';  
              
              
              fetch('/get-signature', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              },
              body: JSON.stringify({
                meetingNumber: meeting_id,  // Pass the meeting number dynamically
                role: role,                    // Pass the role (1 for host, 0 for participant)
                zoomSecret:zoomSecret,
                sdkKey:zoomId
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
                   // console.log(success);
                  },
                  error: (error) => {
                   // console.log(error); 
                  },
                });
              },
              error: (error) => {
                //console.log(error);  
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
window.location = "{{ url('admin/login')}}";
</script> @endif