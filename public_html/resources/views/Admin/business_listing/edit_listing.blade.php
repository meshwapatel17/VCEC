@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent') 
@php 
$category=DB::table('dc_affiliate_category_list')->where('status','=','active')->get();

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

@endphp

    <link href="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    <style>
      .bottom_border {
        border-bottom: 2px solid blue;
      }

      .contentStep1 {
        display: block;
      }

      .contentStep2 {
        display: none;
      }

      .contentStep3 {
        display: none;
      }

      .contentStep4 {
        display: none;
      }

      .select2-container {
        width: -webkit-fill-available !important;
      }

      .select2-container--default .select2-selection--single {
        height: 40px !important;
      }

      .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #444;
        line-height: 40px !important;
      }

      input[type="text"]::placeholder {
        /* Firefox, Chrome, Opera */
        color: black;
      }

      input[type="email"]:-ms-input-placeholder {
        /* Internet Explorer 10-11 */
        color: black;
      }

      label {
        color: black;
      }

      footer {
        display: none;
      }
      
       @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
    </style>

 <div class="layout-page">
          <!-- Navbar -->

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
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">{{$formattedDateTime}} </h2>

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
       
              @if(!empty($plan))
                 <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
              @else
                   <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
          @endif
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
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/purchase">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                          <span class="flex-grow-1 align-middle">Billing</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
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

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
               <div class="container-xxl flex-grow-1 container-p-y">
  <body>

      <div class="card mb-2" style="padding:15px;">
        <br>
        <h4>Edit Your Institute</h4>
        <br>
        <form method="POST" enctype="multipart/form-data" id="upload_form" action="javascript:void(0);" style="      border: 2px solid #ebebeb;  background: #fff;
         ">
          <input id="_token" name="_token" value="{{ csrf_token() }}" type="hidden">
          <input id="lister_id" name="lister_id" value="{{$institutes->lister_id}}" type="hidden">
          <input id="school_id" name="school_id" value="{{$institutes->id}}" type="hidden">
          <div class="row" style="margin:1rem;">
            <div class="col-lg-3 col_margin">
              <img src="{{$institutes->logo}}" style="
               display: block;
               margin: auto;

               width: 250px;
               height: 250px;

               " id="output" alt="">
              <input type="file" id="logo" name="logo" accept="image/*" class="hidden" onchange="loadFile(event)" />
            </div>
          </div>
          <br>
          <br>
          <div class="row" style="margin:1rem;">
            <div class="col">
              <div class="group">
                <input type="text" class="form-control" id="school_name" name="school_name" value="{{$institutes->school_name}}">
                </span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Institute Name <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col">
              <div class="group">
                <input type="text" class="form-control" id="short_description" name="short_description" maxlength="140" value="{{$institutes->short_description}}">
                </span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Short Description <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col">
              <div class="group">
                <textarea class="form-control" id="full_description" name="full_description" rows="4" maxlength="8000">{{$institutes->full_description}}</textarea>
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Full Description <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <label class="form-label" for="demo_class" style="font-weight:bold;display: contents;">Demo class offered ? <span style="color:red;">*</span>
                </label>
                <select class="form-control custom-select d-block w-100
                  " id="demo_class" name="demo_class" style="font-size: 15px;
                  color: #795548;border: none;
                  border-bottom: 1px solid #e3e8eb;">
                  <option selected value="{{$institutes->demo_class_offered}}">{{$institutes->demo_class_offered}}</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <label class="form-label" for="payment_mode" style="font-weight:bold;display: contents;">Accepted payment methods? <span style="color:red;">*</span>
                </label>
                <select class="form-control select2" multiple id="payment_mode" name="payment_mode" style="font-size: 15px;
               color: #795548;border: none;
               border-bottom: 1px solid #e3e8eb;">
                  <option selected value="{{$institutes->payment_mode}}">{{$institutes->payment_mode}}</option>
                  <option>Cash</option>
                  <option>Cheque</option>
                  <option>Credit Card</option>
                  <option>Debit Card</option>
                  <option>Online Banking</option>
                  <option>UPI</option>
                  <option>EMI facility</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <label class="form-label" for="language_known" style="font-weight:bold;display: contents;">Teaching Language <span style="color:red;">*</span>
                </label>
                <select class="form-control select2" multiple id="language_known" name="language_known" style="font-size: 15px;
            color: #795548;border: none;
            border-bottom: 1px solid #e3e8eb;">
                  <option selected value="{{$institutes->language_known}}">{{$institutes->language_known}}</option>
                  <option>Bengali</option>
                  <option>Chinese</option>
                  <option>Dutch</option>
                  <option>English</option>
                  <option>French</option>
                  <option>German</option>
                  <option>Gujarati</option>
                  <option>Hindi</option>
                  <option>Italian</option>
                  <option>Japanese</option>
                  <option>Kanadda</option>
                  <option>Korean</option>
                  <option>Marathi</option>
                  <option>Malyalam</option>
                  <option>Nepali</option>
                  <option>Odia</option>
                  <option>Portuguese</option>
                  <option>Punjabi</option>
                  <option>Romanian</option>
                  <option>Russian</option>
                  <option>Sindhi</option>
                  <option>Spanish</option>
                  <option>Tamil</option>
                  <option>Telugu</option>
                  <option>Thai</option>
                  <option>Turkish</option>
                  <option>Urdu</option>
                  <option>Vietnamese</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="date" class="form-control" id="since" name="since" value="{{$institutes->since}}" style="    width: -webkit-fill-available;" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode 
																				< 123) || (event.charCode==32)" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Since <span style="color:red;">*</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <label class="form-label" for="course_material" style="font-weight:bold;">Course material providing ? <span style="color:red;">*</span>
                </label>
                <select class="form-control custom-select d-block w-100
         " id="course_material" name="course_material" style="font-size: 15px;
         color: #795548;border: none;
         border-bottom: 1px solid #e3e8eb;">
                  <option selected value="{{$institutes->course_material}}">{{$institutes->course_material}}</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <label class="form-label" for="total_students" style="font-weight:bold;">Total Students Till Date <span style="color:red;">*</span>
                </label>
                <select class="form-control custom-select d-block w-100
      " id="total_students" name="total_students" style="font-size: 15px;
      color: #795548;border: none;
      border-bottom: 1px solid #e3e8eb;">
                  <option selected value="{{$institutes->course_material}}">{{$institutes->total_students}}</option>
                  <option value="200 - 500">200 - 500</option>
                  <option value="500 - 1000">500 - 1000</option>
                  <option value="1000 - 3000">1000 - 3000</option>
                  <option value="3000 - 5000">3000 - 5000</option>
                  <option value="5000+">5000+</option>
                </select>
              </div>
            </div>
          </div>
          <h6 style="margin:1rem;font-weight:bold;">Contact information</h6>
          <br>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="alt_email" name="alt_email" value="{{$institutes->email}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Email <span style="color:red;">*</span>
                </label>
              </div>
            </div>
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input id="alt_contact" class="form-control" name="alt_contact" value="{{$institutes->contact}}" style="    width: -webkit-fill-available;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" maxlength="11" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Contact <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <h6 style="margin:1rem;font-weight:bold;">Business Address</h6>
          <br>
          <div class="row" style="margin:1rem;">
            <div class="col">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="street_address" name="street_address" value="{{$institutes->street_address}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Street address <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" readonly id="pincode" name="pincode" value="{{$institutes->pincode}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Pincode <span style="color:red;">*</span>
                </label>
              </div>
            </div>
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" readonly id="area" name="area" value="{{$institutes->area}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Area <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" readonly id="city" name="city" value="{{$institutes->city}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">City <span style="color:red;">*</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" readonly id="state" name="state" value="{{$institutes->state}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">State <span style="color:red;">*</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" readonly id="country" name="country" value="{{$institutes->country}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Country <span style="color:red;">*</span>
                </label>
              </div>
            </div>
          </div>
          <br>
          <h6 style="margin:1rem;font-weight:bold;">Add your Website OR Application (Optional)</h6>
          <br>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="website" name="website" value="{{$institutes->website_url}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Wesbite <span style="color:#424242;">(Optional)</span>
                </label>
              </div>
            </div>
            <div class="col-lg-6 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="app_url" name="app_url" value="{{$institutes->app_url}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Application URL <span style="color:#424242;">(Optional)</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;">
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="twitter_url" name="twitter_url" value="{{$institutes->twitter_url}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Twitter URL <span style="color:#424242;">(Optional)</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="facebook_url" name="facebook_url" value="{{$institutes->facebook_url}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Facebook URL <span style="color:#424242;">(Optional)</span>
                </label>
              </div>
            </div>
            <div class="col-lg-4 col_margin">
              <div class="group" style="    width: -webkit-fill-available;">
                <input type="text" class="form-control" id="youtube_url" name="youtube_url" value="{{$institutes->youtube_url}}" style="    width: -webkit-fill-available;" />
                <span class="highlight"></span>
                <span class="bar"></span>
                <label class="form-label" style="font-weight:bold;">Youtube URL <span style="color:#424242;">(Optional)</span>
                </label>
              </div>
            </div>
          </div>
          <div class="row" style="margin:1rem;"></div>
          <div class="row" style="margin:1rem;">
            <div class="col">
              <h6 style="width: max-content;"></h6>
            </div>
            <div class="col">
              <!--  <button class="btn btn-primary" id="btn_preview" type="button" style="background: #f23c33;
border-color: #f23c33;    width: max-content;    float: right;margin-left:1rem;">Preview</button>
-->
              <button class="btn btn-primary" id="btn_publish" type="submit" style="background: #f23c33;
border-color: #f23c33;width: max-content;    float: right;">Update</button>
            </div>
          </div>
      </div>
      </form>
      </div>
   
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/js/select2.full.min.js"></script>
    <script src="https://digitalclassworld.com/business-listing/public/dist/js/select2-data.js"></script>
    <script type="text/javascript">
      var info;
      $(document).ready(function() {
        var options1 = {
          'maxCharacterSize': 4000,
          'originalStyle': 'originalTextareaInfo',
          'warningStyle': 'warningTextareaInfo',
          'warningNumber': 500,
          'displayFormat': '#input/#max'
        };
      });
      var loadFile = function(event) {
        var reader = new FileReader();
        reader.onload = function() {
          var output = document.getElementById('output');
          output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
        console.log(reader);
      };
      $('#btn_publish').click(function() {
        if (validation()) {
          var fd = new FormData();
          fd.append('_token', $("#_token").val());
          fd.append('lister_id', $("#lister_id").val());
          fd.append('school_id', $("#school_id").val());
          fd.append('school_name', $("#school_name").val());
          fd.append('short_description', $("#short_description").val());
          fd.append('full_description', $("#full_description").val());
          fd.append('email', $("#alt_email").val());
          fd.append('contact', $("#alt_contact").val());
          fd.append('street_address', $("#street_address").val());
          fd.append('pincode', $("#pincode").val());
          fd.append('area', $("#area").val());
          fd.append('city', $("#city").val());
          fd.append('state', $("#state").val());
          fd.append('country', $("#country").val());
          fd.append('website', $("#website").val());
          fd.append('app_url', $("#app_url").val());
          fd.append('twitter_url', $("#twitter_url").val());
          fd.append('facebook_url', $("#facebook_url").val());
          fd.append('youtube_url', $("#youtube_url").val());
          var selectedValues1 = $('#language_known').val();
          var selectedValues2 = $('#payment_mode').val();
          fd.append('since', $("#since").val());
          fd.append('language_known', selectedValues1);
          fd.append('payment_mode', selectedValues2);
          fd.append('total_students', $("#total_students option:selected").val());
          fd.append('course_material', $("#course_material option:selected").val());
          fd.append('demo_class', $("#demo_class option:selected").val());
          var file_data = $("#logo").prop("files")[0];
          fd.append('logo', file_data);
          $.ajax({
            type: "POST",
            url: "{{ url('seller_institute_edit')}}",
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            encode: true,
            success: function(data) {
              if (data == 1) {
                swal("Deatils  Updated  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  window.location.href = "https://partner.digitalclassworld.com/business-listing/home";
                });
              } else {
                swal("Somthing Went Wrong!", "error");
              }
            },
            error: function(errResponse) {
              swal("Somthing Went Wrong!", "error");
            }
          });
        } else {}
      });

      function validation() {
        var phone = $("#alt_contact").val();
        var email = $("#alt_email").val();
        var regemail = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
        if ($("#school_name").val() == "") {
          showtoast("Institute Name Required");
          return false;
        } else if ($("#short_description").val() == "") {
          showtoast("Short Description Required");
          return false;
        } else if ($("#full_description").val() == "") {
          showtoast("Full Description Required");
          return false;
        } else if ($("#alt_email").val() == "") {
          showtoast("Email Required");
          return false;
        } else if (!email.match(regemail)) {
          showtoast("Not Valid Email");
          return false;
        } else if ($("#alt_contact").val() == "") {
          showtoast("Contact Required");
          return false;
        } else if (phone.length > 11 && phone.length < 10) {
          showtoast("Contact Not Valid");
          return false;
        } else if ($("#street_address").val() == "") {
          showtoast("Street Address Required");
          return false;
        } else {
          return true;
        }
      }
      
       $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
    </script>
  </body>
</div>

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection
@endforeach
@else <script>
  window.location = "{{ url('admin/login')}}";
</script>
@endif