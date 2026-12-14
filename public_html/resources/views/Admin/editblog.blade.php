@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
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


            
            
          <div class="card" style="width:-webkit-fill-available;padding:10px;">
          
              <fieldset>
              <h3 class="counter" style="font-size:18px;">Edit Blog</h3>
              <form method="post" id="blog_form">

         @csrf
           <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
           <input type="hidden" name="id" value="{{$editblog->id}}">
           
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*" placeholder="text ...">
                      </div>
                      <div class="img">
                        <img src="{{$editblog->banner}}" style="height:150px;width:150px;" alt="" style="object-fit: contain;" >
                      </div>
                    </div>
               
                  <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Blogger Name</label>
                        <input class="form-control form-control-sm" value="{{$editblog->blogger_name}}"  name="blogger_name"  type="text" placeholder="text . . .">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading </label>
                        <input class="form-control form-control-sm" value="{{$editblog->heading}}"  name="heading"  type="text" placeholder="text . . .">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for=""> Description</label>
                        <input class="form-control form-control-sm" value="{{$editblog->desceription}}"  name="desceription" type="text" placeholder="text . . .">
                      </div>
                    </div>
                
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label class="form-label" for="">Paragraph</label>
                        <textarea  class="form-control "       name="paragraph"  style="height:120px;">{{$editblog->paragraph}}</textarea>
                      </div>
                    </div>
              
                 
                  </div>
                
              
              
                  <button type="submit" class="btn btn-primary" id="btn_blog">Update</button>
                  </form>
              </fieldset>
                </div>
                
                
                
                
              

            
      
  
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script>


  // ADD FAQ Question Answer




  $('#blog_form').submit(function(e){

$("#btn_blog").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/updateblog')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{


  

swal("Good job!", "Blog Updated Successfully", "success", {
button: "OK",
}).then((value) => {
window.location = "/digitalclass/addblog";
});
 

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Blog not Updated", "error");
$("#btn_blog").prop('disabled', false);


}
});

});


 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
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