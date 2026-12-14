@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.master') 
@section('main_material')
@php 
$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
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
     .main{
             margin-top: 4.55rem;
     } 
      
  }
      @media only screen and (min-width: 768px) {
         
              .main{
           margin-left:7rem;
      }
     }
    </style>
  </head>
  <body>
                          @if(($plan) == !null)

    @if(($plan->package) === "Premium")
    <section class="main">
      <div class="container" style="margin-top:3rem;">
        <div class="row">
          <div class="card" style="">
            <form method="post" id="blog_form" enctype="multipart/form-data"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
                 <h3 class="mt-2" ><b style="">Blog Page Settings</b></h3>
                <div class="row">
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label for="">Banner</label>
                      <input class="form-control form-control-sm" name="banner" type="file" accept="image/*"  placeholder="text ..." style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for="">Heading </label>
                      <input class="form-control form-control-sm" name="heading" type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for=""> Description</label>
                      <input class="form-control form-control-sm" name="description" type="text" placeholder="text . . ." required  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <span>
                    <button type="submit" class="btn btn-primary" id="btn_form">Publish</button>
                    <a href="/digitalclass/addblog" class="btn btn-primary" style="float:right;">Add New Blog</a>
                  </span>
                </div>
          </div>
          </fieldset>
          </form>
        </div>
      </div>
      </div>
    </section>
    @else
      <a href="javascript:void(0);"  class="btn_lock"> 
    <section class="main"  >
      <div class="container" style="margin-top:3rem;">
        <div class="row">
          <div class="card" style="">
              <fieldset>
              <span class="d-flex" style="gap:10px;"><h3 class="mt-2" ><b style="">Blog Page Settings</b></h3>
                             <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: 3px;    ">
                               </span>
            <form method="post" id="blog_form" enctype="multipart/form-data" >
                 @csrf
                 <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">

                <div class="row">
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label for="">Banner</label>
                      <input class="form-control form-control-sm" name="banner" type="text" placeholder="Choose Image" disabled readonly style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for="">Heading </label>
                      <input class="form-control form-control-sm" name="heading" type="text" placeholder="text . . ." readonly required  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for=""> Description</label>
                      <input class="form-control form-control-sm" name="description" type="text" placeholder="text . . ." readonly  required  style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <span>
                    <button type="submit" class="btn btn-primary" id="btn_form">Publish</button>
                    
                  </span>
                </div>
          </div>
          </fieldset>
          </form>
        </div>
      </div>
      </div>
    </section>
    </a>
    
    @endif
    @else
        <section class="main"  style="pointer-events: none;">
      <div class="container" style="margin-top:3rem;">
        <div class="row">
          <div class="card" style="">
            <form method="post" id="blog_form" enctype="multipart/form-data"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
              <fieldset>
                <h3 class="counter" disabled>Blog Page</h3>
                                 <img src="https://img.icons8.com/color/50/000000/lock--v1.png"/ style=" height:30px;width:30px;margin-top: -px;    ">

                <div class="row">
                  <div class="col-sm-12">
                    <div class="mb-3">
                      <label for="">Banner</label>
                      <input class="form-control form-control-sm" name="banner" type="text" placeholder="Choose Image" disabled readonly style="height:45px;line-height:35px;">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for="">Heading </label>
                      <input class="form-control form-control-sm" name="heading" type="text" placeholder="text . . ." required readonly style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="mb-3">
                      <label for=""> Description</label>
                      <input class="form-control form-control-sm" name="description" type="text" placeholder="text . . ." required readonly style="height:45px;line-height:35px;">
                    </div>
                  </div>
                  <span>
                    <button type="submit" class="btn btn-primary" id="btn_form">Publish</button>
                    <a href="" class="btn btn-primary" style="float:right;">Add New Blog</a>
                  </span>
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
      // Manage Blog
      $('#blog_form').submit(function(e) {
        $("#btn_form").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/manage/blogpage')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Good job!", "Blog Added Successfully", "success");
            $("#btn_form").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not Updated ", "error");
            $("#btn_form").prop('disabled', false);
          }
        });
      });
  
  
   $(".btn_lock").click(function() {

         $("#399_modal").modal('show');
  });
    </script>
  </body>
</html> @endsection @endforeach @else <script>
  window.location = "{{ url('admin/login')}}";
</script> @endif