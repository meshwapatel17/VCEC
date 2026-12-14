@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')

@php 
     $adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first(); 

$url_slug=$adminlogin->url_slug;
$affiliate_manage_home=DB::table('app_program_affiliate_manage_home')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$premuim = DB::table('app_program_affiliate_account')->where('url_slug',$adminlogin->url_slug)->first();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$home_aboutus=DB::table('app_program_home_aboutus')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$home_watchus=DB::table('app_program_home_watchus')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$data_counter=DB::table('app_program_home_datacounter')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$choose_us=DB::table('app_program_home_chooseus')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$our_mission=DB::table('app_program_home_mission')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$plan1 = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$banner_data=DB::table('app_program_affiliate_manage_home')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

@endphp

  <!-- Begin Page Content -->
  <div class="layout-page">
          <!-- Navbar -->

      

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">


<div class=" mb-4">


<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
<li class="nav-item" role="presentation">
    <button class="nav-link tabs_button active" id="pills-homepage-tab" data-bs-toggle="pill" data-bs-target="#pills-homepage" type="button" role="tab" aria-controls="pills-homepage" aria-selected="false">Home Page</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link  tabs_button" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">About Us</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link tabs_button" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Choose Us</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link tabs_button" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Data Counter</button>
  </li>
 
  <li class="nav-item" role="presentation">
    <button class="nav-link tabs_button" id="pills-mission-tab" data-bs-toggle="pill" data-bs-target="#pills-mission" type="button" role="tab" aria-controls="pills-mission" aria-selected="false">Mission</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link tabs_button" id="pills-watch-tab" data-bs-toggle="pill" data-bs-target="#pills-watch" type="button" role="tab" aria-controls="pills-watch" aria-selected="false">Watch Us</button>
  </li>
</ul>
<div class="tab-content" id="pills-tabContent" style="padding:unset;">


<div class="tab-pane fade " id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">

  

<div class="card" style="    width: -webkit-fill-available;
                        padding: 15px;">
                        <h3 class="mt-2" ><b style="font-size:18px;">About Us</b></h3>

                    <form method="post" id="home_about" enctype="multipart/form-data"> 
                    @csrf 
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                              <fieldset>
                               <input type="hidden" name="id" value="{{$home_aboutus->id ?? ''}}"/>
                         <div class="row">
                               <div class="col-sm-12">
                                 <div class="mb-3">
                              <label class="form-label" for="">Banner</label>
                                  @if(($plan) == null)
                                                  <div  class="btn_lock4">
                  <a href="javascript:void(0);" class="btn_lock4">  
                <span> <input class="form-control form-control-sm btn_lock4" type="text" name="banner"  readonly  placeholder="Choose Image"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                
                            

                              @else
                                @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
                           <input class="form-control form-control-sm " name="banner" type="file" accept="image/*" placeholder="Text . . ." />

                           @else
                           @endif
                              @endif
                          </div>
                          </div>
                          </div>
                        <div class="row">
                        <div class="col-sm-6">
                        <div class="mb-3">
                        <label class="form-label" for="">About Us Heading </label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->heading ?? ''}}" name="heading" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-6">
                        <div class="mb-3">
                        <label class="form-label" for="">About Us Description</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->description ?? ''}}" name="description" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        </div>
                        
                        
                        <div class="row">
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label class="form-label" for="">About Us Point 1</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point1 ?? ''}}" name="point1" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label class="form-label" for="">About Us Point 2</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point2 ?? ''}}" name="point2" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        <div class="col-sm-4">
                        <div class="mb-3">
                        <label class="form-label" for="">About Us Point 3</label>
                        <input class="form-control form-control-sm" value="{{$home_aboutus->point3 ?? ''}}" name="point3" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                        </div>
                        </div>
                        
                        
                        <div class="flex" style="gap:5px;">
                        <button type="submit" class="btn  btn-primary" id="btn_about">Publish</button>
                        </div>

                          
                        
                         
                        </fieldset>
                    </form>
              
              </div>
</div>

  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">

    <div class="card" style="    width: -webkit-fill-available;
              padding: 15px;">
                                      <h3 class="mt-2" ><b style="font-size:18px;">Choose Us</b></h3>

             <form method="post" id="home_choose" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                
                
                <input type="hidden" name="id" value="{{$affiliate_manage_home->id ?? ''}}">
            
                <fieldset>

                  <div class="row">
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 1</label>
                        <input class="form-control form-control-sm" value="{{$choose_us->heading1 ?? ''}}" required name="heading1" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 2</label>
                        <input class="form-control form-control-sm"value="{{$choose_us->heading2 ?? ''}}" required name="heading2" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 3</label>
                        <input class="form-control form-control-sm" value="{{$choose_us->heading3 ?? ''}}" required name="heading3" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>
                  <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Description 1</label>
                          <input class="form-control form-control-sm"value="{{$choose_us->description1 ?? ''}}" required name="description1" type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Description 2</label>
                          <input class="form-control form-control-sm" value="{{$choose_us->description2 ?? ''}}" required name="description2" type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Description 3</label>
                          <input class="form-control form-control-sm"value="{{$choose_us->description3  ?? ''}}" required  name="description3" type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Icon 1</label>
                              @if(($plan) == null)
                            <div  class="btn_lock4">
                  <a href="javascript:void(0);" class="btn_lock4">  
                <span> <input class="form-control form-control-sm" type="text" name="image1"   readonly  placeholder="Choose Image"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                                @else

                                  @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
                                                              <input class="form-control form-control-sm" name="image1" type="file" accept="image/*" placeholder="text . . ." >

                        @else
                        @endif
                          @endif
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Icon 2</label>
                           @if(($plan) == null)
                                        <div  class="btn_lock4">
                  <a href="javascript:void(0);" class="btn_lock4">  
                <span> <input class="form-control form-control-sm" type="text" name="image1"   readonly  placeholder="Choose Icon2"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                
                       @else
                         @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
             
                                       <input class="form-control form-control-sm" name="image2" type="file"  accept="image/*" placeholder="text . . ." >

                @else
                @endif
                       @endif
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Icon 3</label>
                           @if(($plan) == null)
                                     <div  class="btn_lock4">
                  <a href="javascript:void(0);" class="btn_lock4">  
                <span> <input class="form-control form-control-sm" type="text" name="image1"   readonly  placeholder="Choose Icon3"  style="height:45px;line-height:35px;">
                <img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>
                
                </div>
                
                        
                       @else
                @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
  <input class="form-control form-control-sm" name="image3" type="file" accept="image/*" placeholder="text . . ." >
                
                       @else
                       @endif
                       @endif
                        </div>
                      </div>
                      
                    </div>
                    <div class="flex" style="gap:5px;">
                      <button type="submit" class="btn btn-primary" id="btn_choose">Publish</button>
                          <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                    </div>
                
                
                </fieldset>
              </form>
            </div>


  </div>


<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">

   <div class="card" style="    width: -webkit-fill-available;
               padding: 15px;">
                <h3 class="mt-2" ><b style="font-size:18px;">Data Counter</b></h3>
                
              <form method="post" id="home_datacounter">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
              
                
                <input type="hidden" name="id" value="{{$affiliate_manage_home->id ?? ''}}">
            
                <fieldset>
              
                  
                  <div class="row">
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 1</label>
                        <input class="form-control form-control-sm" value="{{$data_counter->heading1  ?? ''}}" required name="heading1" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 2</label>
                        <input class="form-control form-control-sm" value="{{$data_counter->heading2  ?? ''}}" required type="text" name="heading2" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 3</label>
                        <input class="form-control form-control-sm" value="{{$data_counter->heading3  ?? ''}}" required type="text" name="heading3" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading 4</label>
                        <input class="form-control form-control-sm" value="{{$data_counter->heading4  ?? ''}}" required type="text" name="heading4" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  </div>
                  
                    <h3 class="choose" disabled>Data Number</h3>
                    <div class="row">
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for="">Counter 1</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->counter1  ?? ''}}" required name="counter1" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for="">Counter 2</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->counter2  ?? ''}}" required name="counter2" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for="">Counter 3</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->counter3  ?? ''}}" required  name="counter3" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for="">Counter 4</label>
                          <input class="form-control form-control-sm"  value="{{$data_counter->counter4  ?? ''}}" required name="counter4" type="text" placeholder="1 2 3..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for=""> Description 1</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->description1  ?? ''}}" required name="description1" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for=""> Description 2</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->description2  ?? ''}}" required name="description2" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for="">Description 3</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->description3  ?? ''}}" required name="description3" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="mb-3">
                          <label class="form-label" for=""> Description 4</label>
                          <input class="form-control form-control-sm" value="{{$data_counter->description4  ?? ''}}" required name="description4" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                        </div>
                        <div class="d-flex" style="gap:5px;">
                     <button type="submit" class="btn btn-primary" id="btn_counter">Publish</button>
                      <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                </div>
                  
                
                  
                  
                </fieldset>
              </form>
            </div>
</div>


<div class="tab-pane fade show active" id="pills-homepage" role="tabpanel" aria-labelledby="pills-homepage-tab">

 <div class="card" style="    width: -webkit-fill-available;
              padding: 15px;">
                <h3 class="mt-2" ><b style="font-size:18px;">Modify Home Page</b></h3>
              <form method="post" id="home_form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
            
                
                <input type="hidden" name="id" value="{{$affiliate_manage_home->id ?? ''}}">
            
                <fieldset>
                  <div class="mb-3">
                    <label class="form-label" for="">Header Text</label>
                    <input class="form-control form-control-sm" value="{{$affiliate_manage_home->header_text ?? ''}}" type="text"  name="header_text" placeholder="Text . . ." required style="height:45px;line-height:35px;">
                  </div>
                  <div class="mb-3">
                    <label class="form-label" for="">Header Description</label>
                    <input class="form-control form-control-sm" id="summernote"  value="{{$affiliate_manage_home->description ?? ''}}" type="text"  name="description"  placeholder="Text . . ." style="height:45px;line-height:35px;">
                  </div>
                  <div class="row">
            
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Header Image 1</label>
                        @if(($plan) == null)
                                    <div  class="btn_lock1" style="cursor:pointer;">
              <a href="javascript:void(0);" class="btn_lock1" >    <span> <input class="form-control form-control-sm" type="text" name="image1"  readonly  placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>      
                </div>
                          @else
                     

                          @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
                            <input class="form-control form-control-sm" type="file" accept="image/*" name="image1"   placeholder="">
                          @else
                        <div  class="btn_lock1" style="cursor:pointer;">
              <a href="javascript:void(0);" class="btn_lock1" >    <span> <input class="form-control form-control-sm" type="text" name="image1"  readonly  placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                
                </a>      
                </div>
                @endif
                @endif
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Header Image 2</label>
                        @if(($plan) == null)
                       <div  class="btn_lock2">
                                <a href="javascript:void(0);" class="btn_lock2">  <span> <input class="form-control form-control-sm" type="text" name="image2"  readonly  placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                          
                          </a>
                          </div> 
                       
                          @else
                          @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial")
                          <input class="form-control form-control-sm" type="file" accept="image/*" name="image2"   placeholder="" >
                         @else
                         
                         
                         @endif
                            
                          @endif
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="mb-3">
                        <label class="form-label" for="">Header Image 3</label>
                        @if(($plan) == null)
                       <div  class="btn_lock3">
                  <a href="javascript:void(0);"  class="btn_lock3"> 
                  <span > <input class="form-control form-control-sm" type="text" name="image3"   readonly placeholder="Choose Image" style="height:45px;line-height:35px;"><img src="https://img.icons8.com/color/20/000000/lock--v1.png"/ style="float: right;margin-top: -27px;margin-right: 12px;"></span>
                  </a>
                  </div>
                      


                      @else
                       @if($plan->package === "Premium" || $plan->package === "Start-Up Plan" || $plan->package === "Sell_Course_Startup" || $plan->package === "Free Trial" )
                    <input class="form-control form-control-sm" type="file" accept="image/*" name="image3"   placeholder="" >

                
                  
                  @else
                  
                  @endif
                        @endif
                      </div>
                    </div>
                    
                    
                  </div>
                  <div class="flex" style="gap:5px;">
                  <button type="submit" class="btn btn-primary"  id="btn_home">Publish</button>
                      <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                      </div>
                </fieldset>
              </form>
            </div>
</div>

<div class="tab-pane fade" id="pills-mission" role="tabpanel" aria-labelledby="pills-mission-tab">
  
  <div class="card" style="    width: -webkit-fill-available;
              padding: 15px;">
                              <h3 class="mt-2" ><b style="font-size:18px;">Our Mission</b></h3>

              <form method="post" id="home_mission" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">

                
                <input type="hidden" name="id" value="{{$affiliate_manage_home->id ?? ''}}">

                <fieldset>

                  <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading</label>
                        <input class="form-control form-control-sm" value="{{$our_mission->heading  ?? ''}}" name="heading" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Description</label>
                        <input class="form-control form-control-sm" value="{{$our_mission->description  ?? ''}}" name="description" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    
                  </div>
                  <div class="row">
                    <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="">Banner</label>
                          <input class="form-control form-control-sm"  name="banner" type="file"  accept="image/*"  placeholder="text . . ." >
                        
                      </div>
                    </div>
                  </div>
                  
                  
                    <div class="row">
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Heading 1</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->heading1  ?? ''}}" name="heading1" type="text" placeholder="text ..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Heading 2</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->heading2  ?? ''}}" name="heading2" type="text" placeholder="text..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Heading 3</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->heading3  ?? ''}}" name="heading3" type="text" placeholder="text..." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                    
                    </div>
                    <div class="row">
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for=""> Description 1</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->description1  ?? ''}}" name="description1" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for=""> Description 2</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->description2  ?? ''}}" name="description2" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="mb-3">
                          <label class="form-label" for="">Description 3</label>
                          <input class="form-control form-control-sm"value="{{$our_mission->description3  ?? ''}}" name="description3" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                        </div>
                      </div>
                    
                    </div>
                    <div class="d-flex" style="gap:5px;">
                    
                              <button type="submit" class="btn btn-primary" id="btn_mission">Publish</button>
                          <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                  </div>
                
            
                </fieldset>
              </form>
            </div>
</div>


<div class="tab-pane fade" id="pills-watch" role="tabpanel" aria-labelledby="pills-watch-tab">
              
<div class="card" style="    width: -webkit-fill-available;
              padding: 15px;">
              <h3 class="mt-2" ><b style="font-size:18px;">Watch Us</b></h3>
              <form method="post" id="home_watch" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">

                
                <input type="hidden" name="id" value="{{$home_watchus->id ?? ''}}">
            
                <fieldset>
              

                  
                    <div class="row">
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label class="form-label" for="">Heading</label>
                        <input class="form-control form-control-sm" value="{{$home_watchus->heading  ?? ''}}" name="heading" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    
                      <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label" for="">Youtube Video URL</label>
                        <input class="form-control form-control-sm"  value="{{$home_watchus->thumbnail  ?? ''}}"  name="video_url" type="text" placeholder="text . . ." style="height:45px;line-height:35px;">
                      </div>
                      <span style="color:red;">Video URL should be like this - https://www.youtube.com/watch?v=YGxkFx5OVmU</span>
                    </div>
                
                        </div>
                    <div class="d-flex" style="gap:10px;">
                        <button type="submit" class="btn btn-primary" id="btn_watch">Publish</button>
                        <a href="https://partner.digitalclassworld.com/{{$url_slug}}"  class="btn btn-primary">Preview</a>
                        </div>
                  
                
                  
                  
                
                  
                </fieldset>
              </form>
            </div>

</div>

</div>




</div>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
// Modify Home Page



$('#home_form').submit(function(e){

$("#btn_home").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/header')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
       
    swal("Good job!", "Data Updated Successfully", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


$("#btn_home").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_home").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

// Manage About Us



// Manage Data Counter


$('#home_datacounter').submit(function(e){

$("#btn_datacounter").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/datacounter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success");

$("#btn_datacounter").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_datacounter").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

// Manage About Us



$('#home_about').submit(function(e){

$("#btn_about").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/aboutus')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success");

$("#btn_about").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_about").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

// Manage Choose Us

// Manage Mission



$('#home_mission').submit(function(e){

$("#btn_mission").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/homemission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success");

$("#btn_mission").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_mission").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

// Manage Watch Us

$('#home_choose').submit(function(e){

$("#btn_choose").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/homechooseus')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success");

$("#btn_choose").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_choose").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

// Manage Mission



$('#home_watch').submit(function(e){

$("#btn_watch").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/homewatch')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Data Updated Successfully", "success");

$("#btn_watch").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_watch").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});


function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

   $(".btn_lock1").click(function() {
          $("#getstartupmodal").modal('show');
   });
   
   $(".btn_lock2").click(function() {
          $("#getstartupmodal").modal('show');
   });
   
   $(".btn_lock3").click(function() {
          $("#getstartupmodal").modal('show');
   });
   
   $(".btn_lock4").click(function() {
     
          $("#getstartupmodal").modal('show');
   });


//Delete Banner

 $('#delete_banner').submit(function(e){

$("#course_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/deletebanner')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{

  swal("Good job!", "Banner Deleted Successfully", "success");

$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");


$('#mySuccess').modal('show');
$("#a_proceed_next").attr("href", "https://evaluation.carsonclick.com/evaluation-rating/"+data);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
$("#course_btn").prop('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});

});

$(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
  });
  
</script>

 </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection
@endforeach
@else
<script>window.location = "{{ url('staff/login')}}";</script>    
@endif