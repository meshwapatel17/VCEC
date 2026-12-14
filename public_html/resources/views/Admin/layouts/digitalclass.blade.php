
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title')</title>

    <link rel="preconnect" href="https://digitalclassworld.com" />
    <link rel="dns-prefetch" href="https://digitalclassworld.com" />

    <meta name="robots" content="noindex,nofollow">

    <meta name="title" content="@yield('title')">
    <meta name="description" content="@yield('description')">
    <meta name="author" content="Digital Class">
    <meta name="copyright" content="©2024 - https://digitalclassworld.com"/>
    <meta property="og:url" content="https://digitalclassworld.com"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="@yield('title')"/>
    <meta property="og:description" content="@yield('description')"/>
    <meta property="og:locale" content="en_US" />
    <meta property="og:image:type" content="image/png"/>
    <meta property="og:image" content="@yield('og_image')">

    <meta name="facebook-domain-verification" content="biu33voqhl16by3tfy727g9k1gs0lw" />
    

    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title"content="@yield('title')" />
    <meta name="twitter:description" content="@yield('description')" />
    <meta name="twitter:url" content="https://digitalclassworld.com/">
    <meta name="twitter:site" content="@DigitalClassIN" />
    <meta name="twitter:creator" content="@DigitalClassIN" />
       <link rel="apple-touch-icon" sizes="57x57" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
  <link rel="apple-touch-icon" sizes="60x60" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
  <link rel="shortcut icon" href="https://ik.imagekit.io/2wtn9m5bl/digital_class_images/favicon.ico">
	<!-- Dark mode -->
	<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>
<script type="text/javascript" id="zsiqchat">var $zoho=$zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode: "siq3c86578d6bfd0b4a82dce54f217c6adccc67fe44a81ecd5ea804fff6fe659328", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript";s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zohopublic.in/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);</script>
	<!-- Favicon -->
	<link rel="shortcut icon" href="https://cdn.digitalclassworld.com/public/assets/img/favicon.ico">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap">

	<!-- Plugins CSS -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
	<link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/navbar.scss">
	<link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/tiny-slider.css">
	<link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/glightbox.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-7N7LGGGWT1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-7N7LGGGWT1');
	</script>

<style>
    .blink{
        margin-top:5px;
    height: 20px;
   background-color: #ff6620;
   -webkit-border-radius: 5px;
   border-radius: 5px;
   border: none;
   color: #FFFFFF;
   cursor: pointer;
   display: inline-block;
   font-family: Arial;
   font-size: 10px;
   padding: 2px 6px;
   text-align: center;
   text-decoration: none;
   -webkit-animation: glowing 1500ms infinite;
   -moz-animation: glowing 1500ms infinite;
   -o-animation: glowing 1500ms infinite;
   animation: glowing 1500ms infinite;
   
}
.blink_text:after{
    content: "";
    background-color: #ff6f61;
    -webkit-animation: styles__pulse___1AYvD 1.6s infinite;
    
    
    
}
@-webkit-keyframes glowing {
  0% { background-color: #ff6620; -webkit-box-shadow: 0 0 3px #ff6620; }
  50% { background-color: #ff6620; -webkit-box-shadow: 0 0 40px #ff6620; }
  100% { background-color: #ff6620; -webkit-box-shadow: 0 0 3px #ff6620; }
}

@-moz-keyframes glowing {
  0% { background-color: #B20000; -moz-box-shadow: 0 0 3px #B20000; }
  50% { background-color: #ff6620; -moz-box-shadow: 0 0 40px #ff6620; }
  100% { background-color: #B20000; -moz-box-shadow: 0 0 3px #B20000; }
}

@-o-keyframes glowing {
  0% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
  50% { background-color: #ff6620; box-shadow: 0 0 40px #ff6620; }
  100% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
}

@keyframes glowing {
  0% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
  50% { background-color: #FF0000; box-shadow: 0 0 40px #FF0000; }
  100% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
}

#search-results{
    display:none;
    
}
</style>
</head>

@php
$user_id = "";
if (!isset($_COOKIE["user_id"])) {
} else {
    $user_id = $_COOKIE["user_id"];
}


$categoryall = DB::table("dc_elearn_categories")
    ->join('dc_elearn_course', 'dc_elearn_categories.id', '=', 'dc_elearn_course.category_id')
    ->where("dc_elearn_categories.status", "=", "active")
    ->where("dc_elearn_course.status", "=", "active")
    ->orderBy("dc_elearn_categories.name")
    ->select('dc_elearn_categories.*')
    ->distinct()
    ->limit(18)
    ->get();

@endphp
<input type="hidden" id="user_id"  value="{{$user_id ?? '' }}"  />
<body>
<div class="navbar-top navbar-dark bg-light d-none d-xl-block py-2 mx-2 mx-md-4 rounded-bottom-4">
 <div class="container">
    <div class="d-lg-flex justify-content-lg-between align-items-center">
      <!-- Navbar top Left-->
      <!-- Top info -->
      <ul class="nav align-items-center justify-content-center">
        <li class="nav-item " >
          <a class="nav-link" href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_header&utm_medium=main_domain">
            Sell Course
            </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/why-join-us?utm_source=home_header&utm_medium=main_domain">
            List Business</a>
        </li>
        
        <li class="nav-item d-flex">
  <a class="nav-link" href="https://digitalclassworld.com/partner-program?utm_source=home_header&amp;utm_medium=main_domain" >SAAS Solution</a>
  <div class="blink"> NEW </div>
</li>
 <li class="nav-item">
          <a class="nav-link" href="https://affiliate.digitalclassworld.com/signup?utm_source=home_header&utm_medium=main_domain">
            Affiliate Partner</a>
        </li>
 <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/advertise-with-us">
            Advertise With Us</a>
        </li>

<li class="me-3">
   
</li>
<li class="me-3">
   
</li>
<li class="me-3">
   
</li>
<li class="me-3">
   
</li>
<li class="me-3">
          <div class="dropdown ">
        				<p style="margin-bottom: -1px;
    color:#ff6620;font-weight: 400;" class="">#CompareKaroPhirBuyKaro</p>

</div>
</li>
      </ul>
      <!-- Navbar top Right-->
      <div class="nav d-flex align-items-center justify-content-center">
          

        <!-- Language -->
        <div class="dropdown me-3">
          <a class="nav-link " href="https://play.google.com/store/apps/details?id=com.horizzon.vcec">
            <img src="https://img.icons8.com/material-outlined/16/30363c/iphone-x.png" alt="Download app">Download App </a>
        </div>
        <!-- Top social -->
        <ul class="list-unstyled d-flex mb-0">
          <li>
            <a class="px-2 nav-link" href="https://www.facebook.com/digitalclassin/">
              <i class="fab fa-facebook"></i>
            </a>
          </li>
          <li>
            <a class="px-2 nav-link" href="https://www.instagram.com/digitalclassin/">
              <i class="fab fa-instagram"></i>
            </a>
          </li>
          <li>
            <a class="px-2 nav-link" href="https://twitter.com/digitalclassin">
              <i class="fab fa-x"></i>
            </a>
          </li>
          <li>
            <a class="ps-2 nav-link" href="https://www.linkedin.com/company/digitalclassin/">
              <i class="fab fa-linkedin-in"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Header START -->
<header class="navbar-light navbar-sticky header-static">
	<!-- Nav START -->
	<nav class="navbar navbar-expand-xl" style="border-bottom:1px solid #ebebeb;">
		<div class="container px-3">
			<!-- Logo START -->
		 <a href="/admin" class="app-brand-link">
              <img src="{{$adminlogin->logo ?? 'https://admission-partner-program.digitalclassworld.in/storage/logo/63e21949381d5.png'}}"  style="  
    max-height: 65px;" />
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
			<!-- Logo END -->

			<!-- Responsive navbar toggler -->
			<button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-animation">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</button>

			<!-- Main navbar START -->
			<div class="navbar-collapse w-100 collapse" style="z-index: 999999;"  id="navbarCollapse">

				<!-- Nav category menu START -->
				<ul class="navbar-nav navbar-nav-scroll">
					<!-- Nav item 1 Demos -->
					<li class="nav-item dropdown dropdown-menu-shadow-stacked">
						<a  style="display:flex;"  class="nav-link bg-primary bg-opacity-10 rounded-3 text-primary px-3 py-3 py-xl-0" href="#" id="categoryMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="bi bi-ui-radios-grid me-2"></i><span>Category</span></a>
						<ul class="dropdown-menu" aria-labelledby="categoryMenu">

							<!-- Dropdown submenu -->
							 @foreach($categoryall as $data )
							 @php($url_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($data->name))))
							<li class="dropdown-submenu dropend">
								<a  data-url="https://digitalclassworld.com/courses/search/?q={{ $url_slug }}?source=topic" class="dropdown-item dropdown-toggle category_click" href="https://digitalclassworld.com/courses/search/?q={{$url_slug}}?source=topic">{{$data->name}}</a>
								<ul class="dropdown-menu dropdown-menu-start" data-bs-popper="none">
								                                @php($subcategory = DB::table('dc_elearn_sub_categories')
                ->join('dc_elearn_course', 'dc_elearn_course.sub_category_id', '=', 'dc_elearn_sub_categories.id')
                ->select('dc_elearn_sub_categories.*')
                ->distinct()
                ->where('dc_elearn_course.status','=','active')
                ->where('dc_elearn_sub_categories.category_id', $data->id)
                ->where('dc_elearn_sub_categories.status','=','active')
                ->get())
                
                                    @foreach($subcategory as $subdata)
                                    @php($url_subslug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($subdata->name))))
									<li> <a class="dropdown-item" href="https://digitalclassworld.com/e-learning/courses/{{$subdata->id}}/{{$url_subslug}}">{{$subdata->name}}</a> </li>
								     @endforeach
								</ul>
							</li>
							@endforeach
						
						</ul>
					</li>
				</ul>
				<!-- Nav category menu END -->
	<!-- Nav Search START -->
				<div class="nav my-3 my-xl-0 px-4 flex-nowrap align-items-center" style="max-width:-webkit-fill-available;width:-webkit-fill-available;">
					<div class="nav-item w-100" style="width:-webkit-fill-available;">
						<form class="position-relative">
							<input class="form-control pe-5 bg-transparent" id="search_data" type="text" placeholder="Compare & Buy Courses, Live Classes, Browse Instituttions, Find your educational needs" aria-label="Search">
							<button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" type="submit">
								<i class="fas fa-search fs-6 "></i>
							</button>
							<ul id="search-results"  style="width:-webkit-fill-available;padding-left: 0rem;box-shadow: 0 1px 3px 0 rgb(36 39 44 / 15%); border: 1px solid #ebebeb; background: #ffffff; margin: auto; position: absolute; z-index: 999999;"></ul>

						</form>
						
					</div>
				</div>
				<!-- Nav Main menu START -->
				<ul class="navbar-nav navbar-nav-scroll ms-auto" style="    display: flex;
    margin-right: 2rem;
    gap: 25px;
    flex-direction: row;
    justify-content: center;
}">
				
				
				
					<li class="nav-item ">
					    <a href="https://digitalclassworld.com/cart" style="display: flex;">
						<img  class="light-mode-item" width="35" height="35" src="https://img.icons8.com/fluency-systems-filled/35/shopping-cart.png" alt="shopping-cart"/>
						<img  class="dark-mode-item" width="35" height="35" src="https://img.icons8.com/fluency-systems-filled/35/ffffff/shopping-cart.png" alt="shopping-cart"/>
						<span id="cart_count" style="font-size: 12px;  border-radius: 50px;  padding: 0px 5px;height:17px;margin-top: -8px;background:#0cbc87;color:#ffffff;">{{$addtocount ?? '0'}}</span>
					</a>
					</li>
					<li class="nav-item">
					    <a href="https://digitalclassworld.com/wishlist" style="display: flex;">
					      
					<img class="light-mode-item" width="35" height="35" src="https://img.icons8.com/ios-filled/35/hearts.png" alt="hearts"/>
					<img  class="dark-mode-item" width="35" height="35" src="https://img.icons8.com/ios-filled/35/ffffff/hearts.png" alt="hearts"/>
						<span id="wishlist_count" style=" font-size: 12px; border-radius: 50px;  padding: 0px 5px;height:17px;margin-top: -8px;background:#0cbc87;color:#ffffff;">{{$addtowish ?? '0'}}</span>
					</a>
					</li>

				
				</ul>
				<!-- Nav Main menu END -->

			
				<!-- Nav Search END -->
			</div>
			<!-- Main navbar END -->

			<!-- Profile START -->
			<div class="dropdown ms-1 ms-lg-0">
			    @if($user_id)
			    
			    @php($user_details=DB::table('dc_elm_users')->where('id',$user_id)->first())
                @php($splitName = explode(' ', $user_details->username, 2))
                @php($first_name = $splitName[0])
                @php($last_name = !empty($splitName[1]) ? $splitName[1] : '')
                
                @php($my_frst_char = mb_substr($first_name,0,1,"UTF-8"))
			    
				<a class="avatar avatar-sm p-0 rounded-circle" href="#" style="background:#0cbc87;color:#ffffff;" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
					<!--<img  src="https://eduport.webestica.com/assets/images/avatar/01.jpg" alt="avatar">-->
					<span style="padding:11px;top: -7px;
    position: absolute;    font-size: 22px;font-weight:600;" >{{$my_frst_char}}</span>
				</a>
				<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
					<!-- Profile info -->
					<li class="px-3 mb-3">
						<div class="d-flex align-items-center">
							
							<div>
								<a class="h6" href="#">{{$user_details->username}}</a>
								<p class="small m-0">{{$user_details->email}}</p>
							</div>
						</div>
					</li>
					<li> <hr class="dropdown-divider"></li>
					<!-- Links -->
					<li><a class="dropdown-item" href="https://digitalclassworld.com/student-dashboard"><i class="bi bi-person fa-fw me-2"></i>Dashboard</a></li>
					<li><a class="dropdown-item bg-danger-soft-hover" id="btn_logout" href="javascript:void(0);" ><i class="bi bi-power fa-fw me-2"></i>Sign Out</a></li>
					<li> <hr class="dropdown-divider"></li>
						<li><a class="dropdown-item" href="https://digitalclassworld.com/e-learning/tutor-login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Seller Account </a></li>
						<li><a class="dropdown-item" href="/admin/login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Partner Account </a></li>
						<li><a class="dropdown-item" href="https://digitalclassworld.com/business-listing/login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Listing Account </a></li>
						<li><a class="dropdown-item" href="https://affiliate.digitalclassworld.com/signup?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Affiliate Account </a></li>
				<!--<li> <hr class="dropdown-divider"></li>-->
					<!-- Dark mode options START -->
					<!--<li>-->
					<!--	<div class="bg-light dark-mode-switch theme-icon-active d-flex align-items-center p-1 rounded mt-2">-->
					<!--		<button type="button" class="btn btn-sm mb-0" data-bs-theme-value="light">-->
					<!--			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">-->
					<!--				<path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>-->
					<!--				<use href="#"></use>-->
					<!--			</svg> Light-->
					<!--		</button>-->
					<!--		<button type="button" class="btn btn-sm mb-0" data-bs-theme-value="dark">-->
					<!--			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">-->
					<!--				<path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>-->
					<!--				<path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>-->
					<!--				<use href="#"></use>-->
					<!--			</svg> Dark-->
					<!--		</button>-->
					<!--		<button type="button" class="btn btn-sm mb-0 active" data-bs-theme-value="auto">-->
					<!--			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">-->
					<!--				<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>-->
					<!--				<use href="#"></use>-->
					<!--			</svg> Auto-->
					<!--		</button>-->
					<!--	</div>-->
					<!--</li> -->
					<!-- Dark mode options END-->
				</ul>
			
				@else
					<a class="avatar avatar-sm p-0" href="#" id="profileDropdown" role="button" data-bs-auto-close="outside" data-bs-display="static" data-bs-toggle="dropdown" aria-expanded="false">
					<img class="avatar-img rounded-circle" width="35" height="35" src="https://img.icons8.com/material-rounded/35/user.png" alt="user"/>
				</a>
				<ul class="dropdown-menu dropdown-animation dropdown-menu-end shadow pt-3" aria-labelledby="profileDropdown">
					<!-- Profile info -->
				
			
						<li><a class="dropdown-item" href="https://digitalclassworld.com/login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Student Account </a></li>
						<li><a class="dropdown-item" href="https://digitalclassworld.com/e-learning/tutor-login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Seller Account </a></li>
						<li><a class="dropdown-item" href="/admin/login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Partner Account </a></li>
						<li><a class="dropdown-item" href="https://digitalclassworld.com/business-listing/login?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Listing Account </a></li>
						<li><a class="dropdown-item" href="https://affiliate.digitalclassworld.com/signup?utm_source=topmenu&utm_medium=main_domain"><i class="bi bi-person fa-fw me-2"></i>Affiliate Account </a></li>
				
					<li> <hr class="dropdown-divider"></li>
					<li>
						<div class="bg-light dark-mode-switch theme-icon-active d-flex align-items-center p-1 rounded mt-2">
							<button type="button" class="btn btn-sm mb-0" data-bs-theme-value="light">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-sun fa-fw mode-switch" viewBox="0 0 16 16">
									<path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
									<use href="#"></use>
								</svg> Light
							</button>
							<button type="button" class="btn btn-sm mb-0" data-bs-theme-value="dark">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars fa-fw mode-switch" viewBox="0 0 16 16">
									<path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z"/>
									<path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
									<use href="#"></use>
								</svg> Dark
							</button>
							<button type="button" class="btn btn-sm mb-0 active" data-bs-theme-value="auto">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch" viewBox="0 0 16 16">
									<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
									<use href="#"></use>
								</svg> Auto
							</button>
						</div>
					</li> 
					<!-- Dark mode options END-->
				</ul>
				@endif
			</div>
			<!-- Profile START -->
		</div>
	</nav>
	<!-- Nav END -->
		<nav class="navbar navbar-expand-xl nav-category">
  <div class="container px-0">
    <!-- Responsive navbar toggler -->
    <button class="navbar-toggler m-auto w-100" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse2" aria-controls="navbarCollapse2" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-grid-fill"></i> Browse All </button>
    <!-- Main navbar START -->
    <div class="navbar-collapse  collapse" id="navbarCollapse2">
      <!-- Nav Main menu START -->
      <ul class="navbar-nav navbar-nav-scroll mx-auto">
        <!-- Nav item 1 link -->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/search-courses">All Courses</a>
        </li>
        <!-- Navmitem 2 link -->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/websites">Ed-tech Companies</a>
        </li>
        <!-- Nav item 3 link -->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/coaching-institutes">Institutes</a>
        </li>
         <!-- Nav item 4 link-->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/schools">Schools</a>
        </li>
        <!-- Nav item 5 link-->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/schools">Colleges</a>
        </li>
        <!-- Nav item 5 link-->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/educational-apps">Educational Apps</a>
        </li>
        <!-- Nav item 5 link-->
        <li class="nav-item">
          <a class="nav-link" href="https://digitalclassworld.com/business-listing/youtube-channels">Youtube Channels</a>
        </li>
      </ul>
    </div>
    <!-- Main navbar END -->
  </div>
</nav>

</header>
<!-- Header END -->

<!-- **************** MAIN CONTENT START **************** -->

@yield('content')


<!-- =======================
Footer START -->
<footer class="pt-5">
	<div class="container">
		<!-- Row START -->
		<div class="row g-4">

			<!-- Widget 1 START -->
			<div class="col-lg-3">
				<!-- logo -->
				<a class="me-0" href="index.html">
					<img class="light-mode-item " style="width:150px;" src="https://digitalclassworld.com/public/dclogo.png" alt="logo">
					<img class="dark-mode-item"  style="width:150px;"  src="https://digitalclassworld.com/public/dclogo.png" alt="logo">
				</a>
				<p class="my-3">India's Trusted Educational Marketplace</p>
				<!-- Social media icon -->
				<ul class="list-inline mb-0 mt-3">
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-facebook" href="https://www.facebook.com/digitalclassin/"><i class="fab fa-fw fa-facebook-f"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-instagram" href="https://www.instagram.com/digitalclassin/"><i class="fab fa-fw fa-instagram"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-twitter" href="https://twitter.com/digitalclassin"><i class="fab fa-fw fa-x"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-linkedin" href="https://www.linkedin.com/company/digitalclassin/"><i class="fab fa-fw fa-linkedin-in"></i></a> </li>
				</ul>
			</div>
			<!-- Widget 1 END -->

			<!-- Widget 2 START -->
			<div class="col-lg-6">
				<div class="row g-4">
					<!-- Link block -->
					<div class="col-6 col-md-4">
						<h5 class="mb-2 mb-md-4">Browse More</h5>
						<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/schools">Schools</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/colleges">Colleges</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/websites">Websites</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/youtube-channels">Youtube Channels</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/educational-apps">Educational Apps</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/coaching-institutes">Coaching Institutes</a></li>
							<li class="nav-item"><a class="nav-link" href="https://www.digitalclassworld.com/blog/">Blogs</a></li>
						</ul>
					</div>
									
					<!-- Link block -->
					<div class="col-6 col-md-4">
						<h5 class="mb-2 mb-md-4">For Education Providers</h5>
						<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_footer&utm_medium=main_domain">Sell Courses</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/why-join-us?utm_source=home_footer&utm_medium=main_domain">List Business</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/partner-program?utm_source=home_footer&utm_medium=main_domain">SAAS Solution</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/advertise-with-us?utm_source=home_footer&utm_medium=main_domain">Advertise with Us</a></li>
						</ul>
					</div>

					<!-- Link block -->
					<div class="col-6 col-md-4">
						<h5 class="mb-2 mb-md-4">Accounts</h5>
						<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/signup?utm_source=home_footer&utm_medium=main_domain">Student Account</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_footer&utm_medium=main_domain">Seller Account</a></li>
							<li class="nav-item"><a class="nav-link" href="/admin/login?utm_source=home_footer&utm_medium=main_domain">Partner Account</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/business-listing/why-join-us?utm_source=home_footer&utm_medium=main_domain">Listing Account</a></li>
							<li class="nav-item"><a class="nav-link" href="https://affiliate.digitalclassworld.com/signup?utm_source=home_footer&utm_medium=main_domain">Affiliate Account</a></li>
						</ul>
					</div>
				</div>
			</div>
			<!-- Widget 2 END -->

			<!-- Widget 3 START -->
			<div class="col-lg-3">
				<h5 class="mb-2 mb-md-4">Need Help?</h5>
				<!-- Time -->
					<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/e-learning/connect-with-us">Contact Us</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/privacy/">Privacy & Policy</a></li>
							<li class="nav-item"><a class="nav-link" href="https://digitalclassworld.com/terms-and-conditions">Terms & Conditions</a></li>
							<li class="nav-item"><a  class="nav-link" href="tel:123456789" style="color: #333333;font-weight: 400;    font-size: 14px;">support@digitalclassworld.com</a>
</li>

						</ul>
						
						<ul>
						</ul>
			

			
				<div class="row g-2 mt-2">
					<!-- Google play store button -->
					<div class="col-6 col-sm-4 col-md-3 col-lg-6">
						<a href="https://play.google.com/store/apps/details?id=com.horizzon.vcec"> <img src="https://eduport.webestica.com/assets/images/client/google-play.svg" alt=""> </a>
					</div>
				
				</div> <!-- Row END -->
			</div> 
			<!-- Widget 3 END -->
		</div><!-- Row END -->

		<!-- Divider -->
		<hr class="mt-4 mb-0">

		<!-- Bottom footer -->
		<div class="py-3">
			<div class="container px-0">
				<div class="d-lg-flex justify-content-between align-items-center py-3 text-center text-md-left">
					<!-- copyright text -->
					<div class="text-body text-primary-hover"> Copyrights &copy;2024 Digital Class World</div>
					<!-- copyright links-->
					<div class="justify-content-center mt-3 mt-lg-0">
						<ul class="nav list-inline justify-content-center mb-0">
							<li class="list-inline-item">
							<img src="https://digitalclassworld.com/public/assets/newimg/Payment.jpg" style="    height: 50px;" />
							</li>
						
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" ></script>

<!-- Bootstrap JS -->
<script src="https://digitalclassworld.com/public/assets2024/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="https://digitalclassworld.com/public/assets2024/tiny-slider.js"></script>
<script src="https://digitalclassworld.com/public/assets2024/purecounter_vanilla.js"></script>

<!-- Template Functions -->
<script src="https://digitalclassworld.com/public/assets2024/functions.js"></script>

<script>
let user_ip='';
function generateCookie() {
  const existingCookie = getCookie('myCookie');

  if (!existingCookie) {
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let cookieValue = '';

    for (let i = 0; i < 50; i++) {
      const randomIndex = Math.floor(Math.random() * characters.length);
      cookieValue += characters.charAt(randomIndex);
    }

    const expirationDate = new Date();
     expirationDate.setFullYear(expirationDate.getFullYear() + 10);

    const expires = 'expires=' + expirationDate.toUTCString();
    document.cookie = 'myCookie=' + cookieValue + '; ' + expires + '; path=/';

    // Set user_ip variable
    user_ip = cookieValue;
   

    // console.log('New cookie generated: ' + document.cookie);
    console.log('User IP:', user_ip); // Log user_ip immediately
  } else {
    // Use the existing cookie value and set user_ip variable
    user_ip = existingCookie;
    
    console.log('Cookie already exists: ' + existingCookie);
    console.log('User IP:', user_ip); // Log user_ip immediately
 
  }
}

function getCookie(name) {
  const cookies = document.cookie.split('; ');
  for (let i = 0; i < cookies.length; i++) {
    const cookie = cookies[i].split('=');
    if (cookie[0] === name) {
      return cookie[1];
    }
  }
  return null;
}
    $(document).ready(function() {
      
 
 
  generateCookie();

 wishlist_count();
cartcourse_count();

   });
const inputSearch = document.getElementById('search_data');
inputSearch.onkeyup = function() {
const query = inputSearch.value;
   var formData = new FormData();
      formData.append('search', query);
      if(query.length === 0){
          $("#search-results").css('display', 'none');
      }else{
          
      }
      if(query.length >3){
          
$.ajax({
    type: "POST",
    url: "https://digitalclassworld.com/search-courses-new",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json',
    encode: true,
    success: function(data) {
        $("#search-results").html('');
        $("#search-results").css('display', 'block');

            result = data.data;
           
            result.forEach(function(data) {
                if(data.course_final_amount != '0'){
                $("#search-results").append('<li class="list-group-item link-class" style="padding: 5px;border-bottom: 1px solid #ebebeb;"><a href="https://digitalclassworld.com/e-learning/courses/' +
                    ((data.sub_category_id) + "/" + (createSlug(data.sub_name))) +
                    '" style="color: #000000;font-size:14px;font-weight:400;padding:15px;text-transform: capitalize;"><span style="float:right;">₹' + Math.round(data.course_final_amount) + '&ensp;<del>₹' + data.course_price + '</del>&ensp;<span style="color:#28a745;font-weight:400;">' + Math.round(data.course_discount) + '% off</span>&ensp;</span>' +
                    data.course_name.substr(0, 45) +
                    "</a></li>");
                }else{
                
                alert("hi");
            }
            });
           
        
    },
    error: function(errResponse) {
        // Handle error
    }
});

      
      }else{
          
          
      }

};

function createSlug(str) {
  return str
  .toLowerCase()
    .replace(/\s+/g, '-') // Replace spaces with hyphens
    .replace(/[^\w\-]+/g, '') // Remove non-word characters
    .replace(/\-\-+/g, '-') // Replace multiple hyphens with single hyphen
    .replace(/^-+/, '') // Trim hyphens from the start of the string
    .replace(/-+$/, ''); // Trim hyphens from the end of the string
}
window.addEventListener('load', function () {


});

function wishlist_count(){
    
    var user_id= $('#user_id').val();
    formData = new FormData();
    formData.append("user_ip", user_ip);
    formData.append("user_id", user_id);
    
    $.ajax({
        type: "POST",
        url: 'https://digitalclassworld.com/api_wishlist_count', 
        data: formData, 
        processData: false, 
        contentType: false, 
        dataType: 'json', 
        encode: true, 
        success: function(response) { 
         


var wish_count= response.data;
 $('#wishlist_count').text(wish_count);
         


        },
        error: function(errResponse) {
        
        }
    });
}
function cartcourse_count(){
    
    var user_id= $('#user_id').val();
    formData = new FormData();
    formData.append("user_ip", user_ip);
    formData.append("user_id", user_id);
    
    $.ajax({
        type: "POST",
        url: 'https://digitalclassworld.com/api_cartcourse_count', 
        data: formData, 
        processData: false, 
        contentType: false, 
        dataType: 'json', 
        encode: true, 
        success: function(response) { 
         
console.log(response);

var new_cart_count= response.data;

 $('#cart_count').text(new_cart_count);
         


        },
        error: function(errResponse) {
        
        }
    });
}

// Logout

// Function to handle logout button click
$("#btn_logout").click(function () {
    
    var user_id=$('#user_id').val();
    
      var formData = new FormData();
      formData.append('user_id', user_id);
    
    $.ajax({
    type: "POST",
    url: "https://digitalclassworld.com/delete_user_id_cookie",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json',
    encode: true,
    success: function(data) {
        
        swal("Logout Successful", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});
       
    },
    error: function(errResponse) {
        // Handle error
    }
});
    
    
});

$(".category_click").click(function () {
    var url = $(this).data('url');
    
    window.location.href = url;
});
</script>
</body>
</html>