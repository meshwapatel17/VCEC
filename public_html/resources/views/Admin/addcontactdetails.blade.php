@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.master')
@section('main_material')
@php
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
           @media only screen and (max-width: 600px) {
        
     #main{
         margin-top:6rem;
     }   
    }
    </style>
</head>
<body>
     @if(($plan->package) === "Premium")
<section id="main">
      <div class="container" style="margin-top:3rem;">
        <div class="row">
          <div class="card" style="width: 50rem;">
          <form method="post" id="contact_form" enctype="multipart/form-data">
           @csrf
              <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
              <h3 class="counter" disabled>Add Contact Us Details</h3>
           
               
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*"  placeholder="text ..." required>
                      </div>
                    </div>
                    <div>
                    
                  <div class="row">
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for="">Email </label>
                        <input class="form-control form-control-sm" name="email" type="email" placeholder="Email . . ." required>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for=""> Phone</label>
                        <input class="form-control form-control-sm" name="phone" type="text" placeholder="1 2 3 . . ." required>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for=""> location</label>
                        <input class="form-control form-control-sm" name="location" type="text" placeholder="text . . ." required>
                      </div>
                    </div>
                 
                  </div>

                 
                  
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Embed Map</label>
                        <input class="form-control form-control-sm" name="map" type="text" placeholder="URL ..." required>
                      </div>
                    </div>
                    
                   
                  </div>
              
                  <button type="submit" class="btn btn-primary" id="btn_contact">Submit</button>
                </div>
                  </div>
              
              </fieldset>
            </form>
          </div>
        </div>
      </div>
    </section>
    @else
<section id="main" style="pointer-events: none;">
      <div class="container" style="margin-top:3rem;">
        <div class="row">
          <div class="card" style="width: 50rem;">
          <form method="post" id="contact_form" enctype="multipart/form-data">
           @csrf
              <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
              <h3 class="counter" disabled>Add Contact Us Details</h3>
           
               
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Banner</label>
                        <input class="form-control form-control-sm" name="banner" type="file" accept="image/*" placeholder="text ..." required>
                      </div>
                    </div>
                    <div>
                    
                  <div class="row">
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for="">Email </label>
                        <input class="form-control form-control-sm" name="email" type="email" placeholder="Email . . ." required>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for=""> Phone</label>
                        <input class="form-control form-control-sm" name="phone" type="text" placeholder="1 2 3 . . ." required>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label for=""> location</label>
                        <input class="form-control form-control-sm" name="location" type="text" placeholder="text . . ." required>
                      </div>
                    </div>
                 
                  </div>

                 
                  
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="">Embed Map</label>
                        <input class="form-control form-control-sm" name="map" type="text" placeholder="URL ..." required>
                      </div>
                    </div>
                    
                   
                  </div>
              
                  <button type="submit" class="btn btn-primary" id="btn_contact">Submit</button>
                </div>
                  </div>
              
              </fieldset>
            </form>
          </div>
        </div>
      </div>
    </section>
@endif
    <script src="https://code.jquery.com/jquery-3.6.2.min.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
<script>
  // ADD FAQ Question Answer




$('#contact_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/addcontact')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Contacts Details Successfully", "success");

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});

</script>
    
</body>
</html>


@endsection
@endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif