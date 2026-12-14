@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$content_type = DB::table('app_program_content_type')->where('affiliate_id',$adminlogin->id)->get(); 
$content_data = DB::table('app_program_content_data')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get(); 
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
           
<body>
     @if($plan === null) 
     <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
        <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Uploaded Content</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm  add_new">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Content Type</th>
                      <th>Uploaded File</th>
                      <th>Youtube Link</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($content_data as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->content_type}}</td>
                      <td>
                        <img src="{{$data->Uploaded_file}}" width="80" />
                      </td>
                      <td>{{$data->youtube_link}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-content_type="{{$data->content_type}}" data-Uploaded_file="{{$data->Uploaded_file}}" data-youtube_link="{{$data->youtube_link}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="add_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" disabled id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="edit_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" id="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <br>
                          <img src="" width="80" value="" id="Uploaded_file" />
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" id="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
      ">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" id="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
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
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                  <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a>
    @else 
    @if($plan->package === "Premium")
    <section class="main" style="">
      <!-- Begin Page Content -->
      <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Uploaded Content</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm  add_new">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'content_data']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Content Type</th>
                    <th>Uploaded File</th>
                    <th>Youtube Link</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($content_data as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->content_type}}</td>
                    <td>
                      <img src="{{$data->Uploaded_file}}" width="80" />
                    </td>
                    <td>{{$data->youtube_link}}</td>
                    <td>{{$data->created_at}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-content_type="{{$data->content_type}}" data-Uploaded_file="{{$data->Uploaded_file}}" data-youtube_link="{{$data->youtube_link}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="post" id="add_form">
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                         <label class="form-label">Content Type</label>
                        <select class="form-control" name="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Upload File</label>
                        <input class="form-control" type="file" accept="image/*" name="Uploaded_file" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-2">
                         <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
">Or</label>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Youtube Link</label>
                        <input class="form-control" type="text" name="youtube_link" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Add Modal -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="post" id="edit_form">
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                         <label class="form-label">Content Type</label>
                        <select class="form-control" name="content_type" id="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Upload File</label>
                        <br>
                        <img src="" width="80" value="" id="Uploaded_file" />
                        <input class="form-control" type="file" accept="image/*" name="Uploaded_file" id="Uploaded_file" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-2">
                         <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
      ">Or</label>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Youtube Link</label>
                        <input class="form-control" type="text" name="youtube_link" id="youtube_link" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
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
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove" >Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Delete Modal-->
    </section>
    @elseif($plan->package === "Free Trial") 
    <section class="main" style="">
      <!-- Begin Page Content -->
     <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Uploaded Content</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm  add_new">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Content Type</th>
                    <th>Uploaded File</th>
                    <th>Youtube Link</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($content_data as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->content_type}}</td>
                    <td>
                      <img src="{{$data->Uploaded_file}}" width="80" />
                    </td>
                    <td>{{$data->youtube_link}}</td>
                    <td>{{$data->created_at}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-content_type="{{$data->content_type}}" data-Uploaded_file="{{$data->Uploaded_file}}" data-youtube_link="{{$data->youtube_link}}" class="edit">
                        <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                      </a>
                      <a href="javascript:void(0);" data-id="{{$data->id}}" class="delete">
                        <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                      </a>
                    </td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="post" id="add_form">
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                         <label class="form-label">Content Type</label>
                        <select class="form-control" name="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Upload File</label>
                        <input class="form-control" type="file" accept="image/*" name="Uploaded_file" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-2">
                         <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
">Or</label>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Youtube Link</label>
                        <input class="form-control" type="text" name="youtube_link" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Add Modal -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="post" id="edit_form">
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-12">
                         <label class="form-label">Content Type</label>
                        <select class="form-control" name="content_type" id="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Upload File</label>
                        <br>
                        <img src="" width="80" value="" id="Uploaded_file" />
                        <input class="form-control" type="file" accept="image/*" name="Uploaded_file" id="Uploaded_file" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-2">
                         <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
      ">Or</label>
                      </div>
                      <div class="form-group mb-2 col-md-5">
                         <label class="form-label">Youtube Link</label>
                        <input class="form-control" type="text" name="youtube_link" id="youtube_link" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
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
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove" >Done</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Delete Modal-->
    </section> 
    @elseif($plan->package === "Start-Up Plan") 
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;color:black;">Uploaded Content</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm ifstartup">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Content Type</th>
                      <th>Uploaded File</th>
                      <th>Youtube Link</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($content_data as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->content_type}}</td>
                      <td>
                        <img src="{{$data->Uploaded_file}}" width="80" />
                      </td>
                      <td>{{$data->youtube_link}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-content_type="{{$data->content_type}}" data-Uploaded_file="{{$data->Uploaded_file}}" data-youtube_link="{{$data->youtube_link}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>

        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="add_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" disabled id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="edit_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" id="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <br>
                          <img src="" width="80" value="" id="Uploaded_file" />
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" id="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
      ">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" id="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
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
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                  <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a> 
    @else 
    <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
      
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Uploaded Content</b>
                <a href="javascript:void(0);" class="btn btn-primary btn-sm  add_new">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Content Type</th>
                      <th>Uploaded File</th>
                      <th>Youtube Link</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($content_data as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->content_type}}</td>
                      <td>
                        <img src="{{$data->Uploaded_file}}" width="80" />
                      </td>
                      <td>{{$data->youtube_link}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-content_type="{{$data->content_type}}" data-Uploaded_file="{{$data->Uploaded_file}}" data-youtube_link="{{$data->youtube_link}}" class="edit">
                          <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1" />
                        </a>
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" class="delete">
                          <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash" />
                        </a>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
    
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="add_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" disabled id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Content  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="post" id="edit_form">
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                           <label class="form-label">Content Type</label>
                          <select class="form-control" name="content_type" id="content_type" aria-label="Default select example"> @foreach($content_type as $data) <option value="{{$data->name}}">{{$data->name}}</option> @endforeach </select>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Upload File</label>
                          <br>
                          <img src="" width="80" value="" id="Uploaded_file" />
                          <input class="form-control" type="file" accept="image/*" name="Uploaded_file" id="Uploaded_file" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 col-md-2">
                           <label class="form-label" style="    margin-top: 35px;
    justify-content: center;
    display: grid;
      ">Or</label>
                        </div>
                        <div class="form-group mb-2 col-md-5">
                           <label class="form-label">Youtube Link</label>
                          <input class="form-control" type="text" name="youtube_link" id="youtube_link" title="letters only" placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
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
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                  <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove" >Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Delete Modal-->
      </section>
    </a> 
    @endif
    @endif
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      $('.add_new').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add_content_data')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Content   Added  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      $('.delete').on('click', function(e) {
        var id = $(this).attr("data-id");
        $('#deleted_id').val(id);
        $('#deleteModal').modal('show');
      });
      // Delete Yes 
      $('#delete_yes').submit(function(e) {
        $("#remove").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_content_data')}}",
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
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Data not deleted ", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      // Update Call Logs
      $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var content_type = $(this).attr("data-content_type");
        var youtube_link = $(this).attr("data-youtube_link");
        var Uploaded_file = $(this).attr("data-Uploaded_file");
        $('#id').val(id);
        $('#content_type').val(content_type);
        $('#youtube_link').val(youtube_link);
        $('#Uploaded_file').attr('src', Uploaded_file);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_content_data')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Data  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      
      
     
   $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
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