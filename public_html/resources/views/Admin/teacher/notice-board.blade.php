@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 
$notices = DB::table('app_program_noticeboard')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get(); 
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
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;color:black;">Notice List</b>
                <a href="javascript:void(0);" class="btn btn-primary btn-sm add_new">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Topic</th>
                      <th> Notice</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($notices as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->topic}}</td>
                      <td>{{$data->notice}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-topic="{{$data->topic}}" data-notice="{{$data->notice}}" class="edit">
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
          <div class="modal-dialog">
            <div class="modal-content">
                           <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <input type="hidden" name="id" id="id" value="">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" id="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" id="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Edit Modal-->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                  <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
              <b style="font-size:18px;">Notice List</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm add_new">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'notice_board']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Topic</th>
                    <th>Expired On</th>
                    <th> Notice</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($notices as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->topic}}</td>
                    <td>{{$data->expiry_date}}</td>
                    <td>{{$data->notice}}</td>
                    <td>{{$data->created_at}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-expiry_date="{{$data->expiry_date}}" data-topic="{{$data->topic}}" data-notice="{{$data->notice}}" class="edit">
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
        <div class="modal-dialog">
          <div class="modal-content">
                         <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Topic</label>
                        <input class="form-control" type="text" name="topic" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input class="form-control" type="date" name="expiry_date" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Notice</label>
                        <textarea name="notice" class="form-control required" rows="3" placeholder=""></textarea>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Add Modal -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Topic</label>
                        <input class="form-control" type="text" name="topic" id="topic" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input class="form-control" type="date" name="expiry_date" id="expiry_date" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Notice</label>
                        <textarea name="notice" id="notice" class="form-control required" rows="3" placeholder=""></textarea>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Edit Modal-->
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
              <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove">Done</button>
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
              <b style="font-size:18px;">Notice List</b>
              <a href="javascript:void(0);"  class="btn btn-primary btn-sm add_new">Add New+</a>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Topic</th>
                    <th>Expired On</th>
                    <th> Notice</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody> @foreach($notices as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->topic}}</td>
                    <td>{{$data->expiry_date}}</td>
                    <td>{{$data->notice}}</td>
                    <td>{{$data->created_at}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" data-id="{{$data->id}}" data-expiry_date="{{$data->expiry_date}}" data-topic="{{$data->topic}}" data-notice="{{$data->notice}}" class="edit">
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
        <div class="modal-dialog">
          <div class="modal-content">
                          <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Topic</label>
                        <input class="form-control" type="text" name="topic" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input class="form-control" type="date" name="expiry_date" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Notice</label>
                        <textarea name="notice" class="form-control required" rows="3" placeholder=""></textarea>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Add Modal -->
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Topic</label>
                        <input class="form-control" type="text" name="topic" id="topic" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input class="form-control" type="date" name="expiry_date" id="expiry_date" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="col-md-12 form-group mb-2">
                        <label class="form-label">Notice</label>
                        <textarea name="notice" id="notice" class="form-control required" rows="3" placeholder=""></textarea>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--Edit Modal-->
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
                <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="POST" id="delete_yes">
              <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;color:black;">Notice List</b>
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
                      <th>Topic</th>
                      <th> Notice</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($notices as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->topic}}</td>
                      <td>{{$data->notice}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-topic="{{$data->topic}}" data-notice="{{$data->notice}}" class="edit">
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
          <div class="modal-dialog">
            <div class="modal-content">
                   <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" disabled id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <input type="hidden" name="id" id="id" value="">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" id="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" id="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Edit Modal-->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                   <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
        <div class="container-fluid">
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;color:black;">Notice List</b>
                <a href="javascript:void(0);"  class="btn btn-primary btn-sm all_plan_modal">Add New+</a>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Topic</th>
                      <th> Notice</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($notices as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td>{{$data->topic}}</td>
                      <td>{{$data->notice}}</td>
                      <td>{{$data->created_at}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled data-id="{{$data->id}}" data-topic="{{$data->topic}}" data-notice="{{$data->notice}}" class="edit">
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
        </div>
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                            <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="add_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Add Modal -->
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
           <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Notice </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                      <input type="hidden" name="id" id="id" value="">
                      <div class="row">
                        <div class="form-group mb-2 col-md-12">
                          <label class="form-label">Topic</label>
                          <input class="form-control" type="text" name="topic" id="topic" title="letters only" required placeholder=" " />
                          <span class="Error"></span>
                        </div>
                        <div class="col-md-12 form-group mb-2">
                          <label class="form-label">Notice</label>
                          <textarea name="notice" id="notice" class="form-control required" rows="3" placeholder=""></textarea>
                        </div>
                        <div class="form-group mb-2 contact-btn pl-3">
                          <button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Edit Modal-->
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="delete_yes">
                <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                  <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
          url: "{{url('add_notice_board')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_form').modal('hide');
            swal("Notice  Added  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Call Log not Submited", "error");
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
          url: "{{url('delete_notice_board')}}",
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
        var topic = $(this).attr("data-topic");
        var expiry_date = $(this).attr("data-expiry_date");
        var notice = $(this).attr("data-notice");
        $('#id').val(id);
        $('#topic').val(topic);
        $('#expiry_date').val(expiry_date);
        $('#notice').val(notice);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_notice_board')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Parcel  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Call Log not Submited", "error");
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
window.location = "{{ url('staff/login')}}";
</script> @endif