<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
      <title>Login</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
      <style>
         label{
         font-family:Poppins;
         }
         .form {
         border-top-left-radius: 30px;
         border-top-right-radius: 30px;     
         left: 0px;     
         height: -webkit-fill-available;     
         position: absolute;
         top: 25%;    
         display: flex;
         flex-direction: column;
         gap: 10px;
         background-color: #ffffff;
         padding: 30px;
         width: -webkit-fill-available;;
         font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
         }
         ::placeholder {
         font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
         }
         .form button {
         align-self: flex-end;
         }
         .flex-column > label {
         color: #151717;
         font-weight: 600;
         }
         .inputForm {
         border: 1.5px solid #ecedec;
         border-radius: 10px;
         height: 50px;
         display: flex;
         align-items: center;
         padding-left: 10px;
         transition: 0.2s ease-in-out;
         }
         .input {
         margin-left: 10px;
         border-radius: 10px;
         border: none;
         width: 85%;
         height: 100%;
         background: transparent;
         }
         .input:focus {
         outline: none;
         }
         .inputForm:focus-within {
         border: 1.5px solid #2d79f3;
         }
         .flex-row {
         display: flex;
         flex-direction: row;
         align-items: center;
         gap: 10px;
         justify-content: space-between;
         }
         .flex-row > div > label {
         font-size: 14px;
         color: black;
         font-weight: 400;
         }
         .span {
         font-size: 14px;
         margin-left: 5px;
         color: #2d79f3;
         font-weight: 500;
         cursor: pointer;
         }
         .button-submit {
         font-family: 'Poppins';          
         margin: 20px 0 10px 0;
         background-color: #673AB7;
         border: none;
         color: white;
         font-size: 16px;
         font-weight: 500;
         border-radius: 3px;
         height: 40px;
         width: 100%;
         cursor: pointer;
         }
         .p {
         font-family: 'Poppins';           
         text-align: center;
         color: black;
         font-size: 14px;
         margin: 5px 0;
         text-align: center;
         }
         .btn {
         margin-top: 10px;
         width: 100%;
         height: 50px;
         border-radius: 10px;
         display: flex;
         justify-content: center;
         align-items: center;
         font-weight: 500;
         gap: 10px;
         border: 1px solid #ededef;
         background-color: white;
         cursor: pointer;
         transition: 0.2s ease-in-out;
         }
         .btn:hover {
         border: 1px solid #2d79f3;
         ;
         }
         .spinner {
         width: 16px;
         height: 16px;
         border: 2px solid #ccc;
         border-top: 2px solid #333;
         border-radius: 50%;
         display: inline-block;
         animation: spin 0.8s linear infinite;
         margin-right: 8px;
         vertical-align: middle;
         }
         @keyframes spin {
         0% {
         transform: rotate(0deg);
         }
         100% {
         transform: rotate(360deg);
         }
         }
         .toast {
         background-color: #333;
         color: #fff;
         padding: 10px 20px;
         border-radius: 5px;
         margin-bottom: 10px;
         opacity: 0;
         transition: opacity 0.3s ease, transform 0.3s ease;
         transform: translateY(-20px);
         }
         .toast.show {
         opacity: 1;
         transform: translateY(0);
         }
      </style>
   </head>
   <body style="background: #f1f1f19c;">
      <div id="toast-container" style="position: fixed; top: 10px; right: 10px; z-index: 9999;"></div>
      <h3 style="font-family: poppins;font-size: 25px;font-weight: 500;text-align: center;margin: 0px;padding-top: 10%;padding-bottom:2%;color: #673ab7;">Login Here.</h3>
      <small style="font-family: poppins;position: absolute;left: 15%;">Welcome back you've been missed</small>
      <div class="container">
         <form class="form"  action="javascript:void:void(0);" >
            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}" />
            <div class="flex-column">
               <label>Email </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="text" class="input" name="email" id="email" placeholder="Enter your Email">
            </div>
            <div class="flex-column">
               <label>Password </label>
            </div>
            <div class="inputForm">
               <svg  height="20" viewBox="-64 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg">
                  <path d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0"></path>
                  <path d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0"></path>
               </svg>
               <input type="password" class="input" id="password" name="password"  placeholder="Enter your Password">
               <svg style="margin-right: 15px;" viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                  <path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"></path>
               </svg>
            </div>
            <div class="flex-row">
               <div>
                  <input type="checkbox">
                  <label style="position: absolute;padding-left: 5px;padding-top: 1px;">Remember me </label>
               </div>
               <a class="span" href="{{url('android/admin/forget-password')}}" style="color: #673ab7;">Forgot password?</a>
            </div>
            <button class="button-submit" type="button" id="btn__login">
            <span class="spinner" style="display: none;"></span> Sign In
            </button>

            <p class="p" style="position: absolute;bottom: 15px;left: 18%;">Don't have an account? <a class="span" href="{{url('android/admin/signup')}}" style="color: #673ab7;">Sign Up</a>
         </form>
         </p>
      </div>
   </body>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>   <script>
      $("#btn__login").click(function () {
      if (validation()) {
        const spinner_button = this; // Set the spinner_button inside the click handler
        const spinner = spinner_button.querySelector('.spinner'); // Access spinner only after spinner_button is set
      
        // Show the spinner and disable the button
        spinner.style.display = 'inline-block';
        spinner_button.disabled = true;
      
        login(spinner, spinner_button); // Pass spinner and button to login
      } else {
        showtoast("Validation failed!");
      }
      });
      
      function login(spinner, spinner_button) {
      var fd = new FormData();
      fd.append('email', $("#email").val());
      fd.append('password', $("#password").val());
      fd.append('_token', $("#_token").val());
      
      $.ajax({
        type: "POST",
        url: "{{route('admin_login')}}",
        data: fd,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function (data) {
          if (data.success === "1") {
            var len = data.data.length;
            for (var i = 0; i < len; i++) {
              var id = data.data[i]['id'];
              var name = data.data[i]['name'];
              var contact = data.data[i]['contact'];
            }
      
           
              window.location = "https://partner.digitalclassworld.com/android/admin";
            
          } else {
            spinner.style.display = 'none'; // Hide spinner
            spinner_button.disabled = false; // Re-enable button
            showtoast("INVALID PASSWORD!");
          }
        },
        error: function (errResponse) {
          console.log(errResponse);
          spinner.style.display = 'none'; // Hide spinner
          spinner_button.disabled = false; // Re-enable button
        },
      });
      }
      
      function validation() {
            if ($("#email").val() == "") {
              showtoast("Email Required");
              return false;
            } else if ($("#password").val() == "") {
              showtoast("Password Required");
              return false;
            } else {
              return true;
            }
          }
          
      function showtoast(message) {
      const container = document.getElementById('toast-container');
      
      // Create toast element
      const toast = document.createElement('div');
      toast.className = 'toast';
      toast.textContent = message;
      
      // Append toast to container
      container.appendChild(toast);
      
      // Show toast
      setTimeout(() => {
        toast.classList.add('show');
      }, 100); // Delay for transition
      
      // Hide and remove toast after 3 seconds
      setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
          container.removeChild(toast);
        }, 300); // Match transition duration
      }, 3000);
      }
      
   </script>
</html>