<!DOCTYPE html>
<html lang="bn" dir="ltr">

<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
    	<meta name="author" content="safedev-technologies">
    	<meta name="csrf-token" content="{{ csrf_token() }}">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
		<!-- Title -->
		<title>{{__('এডমিন প্যানেল')}} - {{ $gs->title ?? 'safedev-technologies' }}</title>
		<!-- favicon -->
		<link rel="shortcut icon" href="{{$gs->favicon ? asset_image('assets/images/'.$gs->favicon) : asset_image('assets/images/safedev-favicon.png')}}" type="image/x-icon">
		<!-- Bootstrap -->
		<link href="{{asset_image('assets/admin/css/bootstrap.min.css')}}" rel="stylesheet" />
		<!-- Fontawesome -->
		<link rel="stylesheet" href="{{asset_image('assets/admin/css/fontawesome.css')}}">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<!-- icofont -->
		<link rel="stylesheet" href="{{asset_image('assets/admin/css/icofont.min.css')}}">
		<link rel="stylesheet" href="{{asset_image('assets/admin/css/jquery-ui.css')}}">
		<!-- Sidemenu Css -->
		<link href="{{asset_image('assets/admin/plugins/fullside-menu/css/dark-side-style.css')}}" rel="stylesheet" />
		<link href="{{asset_image('assets/admin/plugins/fullside-menu/waves.min.css')}}" rel="stylesheet" />

		<link href="{{asset_image('assets/admin/css/plugin.css')}}" rel="stylesheet" />

		<link href="{{asset_image('assets/admin/css/jquery.tagit.css')}}" rel="stylesheet" />
    	<link rel="stylesheet" href="{{ asset_image('assets/admin/css/bootstrap-coloroicker.css') }}">
		<link rel="stylesheet" href="{{ asset_image('assets/admin/css/datetimepicker.css') }}">
		<link rel="stylesheet" href="{{ asset_image('assets/admin/css/bootstrap-tagsinput.css') }}">
				
		<link href="{{asset_image('assets/admin/css/tagify.css')}}" rel="stylesheet"/>

		<!-- Main Css -->

		<!-- stylesheet -->
		@if(DB::table('admin_languages')->where('is_default','=',1)->first()->rtl == 1)

		<link href="{{asset_image('assets/admin/css/rtl/style.css')}}" rel="stylesheet"/>
		<link href="{{asset_image('assets/admin/css/rtl/custom.css')}}" rel="stylesheet"/>
		<link href="{{asset_image('assets/admin/css/rtl/responsive.css')}}" rel="stylesheet" />
		<link href="{{asset_image('assets/admin/css/common.css')}}" rel="stylesheet" />

		@else

		<link href="{{asset_image('assets/admin/css/style.css')}}" rel="stylesheet"/>
		<link href="{{asset_image('assets/admin/css/custom.css')}}" rel="stylesheet"/>
		<link href="{{asset_image('assets/admin/css/responsive.css')}}" rel="stylesheet" />
		<link href="{{asset_image('assets/admin/css/common.css')}}" rel="stylesheet" />
		@endif

		<link href="{{asset_image('assets/admin/css/admin-pro.css')}}" rel="stylesheet" />
		@include('admin.partials.pro-styles')

		<style>
		.gocover{display:none!important}
		.submit-loader{display:none!important}
		.page, .page body, .page input, .page textarea, .page select, .page button, .page label, .page .table {
			font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif !important;
		}
		/* Sidebar — highest priority fixes */
		.page #sidebar.nav-sidebar,
		.page #sidebar.nav-sidebar ul.components{background:#1e1e1e!important}
		.page #sidebar.nav-sidebar{align-self:stretch!important;min-height:calc(100vh - 64px)!important}
		.page #sidebar.nav-sidebar a,
		.page #sidebar.nav-sidebar a span,
		.page #sidebar.nav-sidebar a i,
		.page #sidebar.nav-sidebar i{text-shadow:none!important;-webkit-text-fill-color:unset!important}
		.page #sidebar.nav-sidebar>ul.components>li>a{color:#e2e8f0!important;font-weight:600!important}
		.page #sidebar.nav-sidebar ul.collapse li>a,
		.page #sidebar.nav-sidebar ul.collapse li>a span{color:#cbd5e1!important;font-size:.82rem!important;font-weight:500!important}
		.page #sidebar.nav-sidebar ul.collapse li>a i,
		.page #sidebar.nav-sidebar ul.collapse li>a span i,
		.page #sidebar.nav-sidebar ul.collapse li>a .fas,
		.page #sidebar.nav-sidebar ul.collapse li>a .fab,
		.page #sidebar.nav-sidebar ul.collapse li>a .far,
		.page #sidebar.nav-sidebar ul.collapse li>a .fa{font-family:"Font Awesome 5 Free","Font Awesome 5 Brands"!important;font-weight:900!important;font-style:normal!important;display:inline-block!important;min-width:18px!important;width:18px!important;font-size:.85rem!important;color:#fec418!important;transform:none!important;visibility:visible!important;opacity:1!important;-webkit-font-smoothing:antialiased}
		.page #sidebar.nav-sidebar ul.collapse li>a i.fab,
		.page #sidebar.nav-sidebar ul.collapse li>a span i.fab{font-family:"Font Awesome 5 Brands"!important;font-weight:400!important}
		.page #sidebar.nav-sidebar ul.collapse li>a i::before,
		.page #sidebar.nav-sidebar ul.collapse li>a span i::before{font-family:inherit!important;font-weight:inherit!important;display:inline-block!important}
		#sidebar ul>li>ul>li a{display:flex!important;align-items:center!important;justify-content:flex-start!important}
		#sidebar ul>li>ul>li a:hover span{color:#fff!important}
		.page #sidebar.nav-sidebar ul.collapse li>a:hover,
		.page #sidebar.nav-sidebar ul.collapse li>a:hover span,
		.page #sidebar.nav-sidebar ul.collapse li>a:hover i{color:#fff!important;background:rgba(254,196,24,.18)!important}
		.page #sidebar.nav-sidebar ul.collapse li.active>a,
		.page #sidebar.nav-sidebar ul.collapse li.active>a span,
		.page #sidebar.nav-sidebar ul.collapse li.active>a i{color:#1e1e1e!important;background:#fec418!important}
		</style>

		@yield('styles')
		@stack('styles')

	</head>
	<body>
		<div class="page">
			<div class="page-main">
				<!-- Header Menu Area Start -->
				<div class="header">
					<div class="container-fluid">
						<div class="d-flex justify-content-between align-self-center">
							<a class="admin-logo d-inline-flex align-items-center" style="gap:10px;text-decoration:none;" href="{{ route('admin.dashboard') }}">
								<img src="{{$gs->logo ? asset_image('assets/images/logo/'.$gs->logo) : asset_image('assets/images/logo/safedev-logo.png')}}" alt="{{ $gs->title ?? 'safedev-technologies' }}" style="height:40px;width:auto;border-radius:8px;">
								<span style="font-weight:700;font-size:1.05rem;letter-spacing:-0.02em;color:#ffffff;">{{ $gs->title ?: 'safedev-technologies' }}</span>
							</a>
							<div class="menu-toggle-button">
								<a class="nav-link" href="javascript:;" id="sidebarCollapse">
									<div class="my-toggl-icon">
											<span class="bar1"></span>
											<span class="bar2"></span>
											<span class="bar3"></span>
									</div>
								</a>
							</div>

							<div class="right-eliment">
								<ul class="list">

									<li class="bell-area">
							
										<div class="dropdown-menu">
											<div class="dropdownmenu-wrapper" data-href="" id="order-notf-show">
										</div>
										</div>
									</li>

									<li class="login-profile-area">
										<a class="dropdown-toggle-1" href="javascript:;">
											<div class="user-img">
												@php
													$adminUser = Auth::guard('admin')->user();
												@endphp
												<img src="{{ ($adminUser?->photo) ? asset_image('assets/images/admin/'.$adminUser->photo) : asset_image('assets/images/noimage.png') }}" alt="">
											</div>
										</a>
										<div class="dropdown-menu">
											<div class="dropdownmenu-wrapper">
												<ul>
													<h5>{{ __('Welcome!') }}</h5>
													<li>
														<a href="{{route('admin.profile')}}"><i class="fas fa-user"></i> {{ __('Edit Profile') }}</a>
													</li>
													<li>
														<a href="{{route('admin.password')}}"><i class="fas fa-cog"></i> {{ __('Change Password') }}</a>
													</li>
													<li>
														<a href="{{ route('admin.logout') }}"><i class="fas fa-power-off"></i> {{ __('Logout') }}</a>
													</li>
												</ul>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<!-- Header Menu Area End -->
				<div class="wrapper">
					<!-- Side Menu Area Start -->
					<nav id="sidebar" class="nav-sidebar">
						<ul class="list-unstyled components" id="accordion">
							<li>
								<a href="{{ route('admin.dashboard') }}" class="wave-effect"><i class="fa fa-home mr-2"></i>{{ __('Dashboard') }}</a>
							</li>
							@if(Auth::guard('admin')->user()?->IsSuper())
								@include('partial.admin-role.super')
							@else
								@include('partial.admin-role.normal')
							@endif
						</ul>

					</nav>
					<!-- Main Content Area Start -->
					@yield('content')
					<!-- Main Content Area End -->
					</div>
				</div>
			</div>

			<script>
				var mainurl = "{{url('/')}}/";
				var gs = '{{$gs}}'
			</script>
		<!-- Dashboard Core -->
		<script src="{{asset_image('assets/admin/js/vendors/jquery-1.12.4.min.js')}}"></script>
        <script src="{{asset_image('assets/admin/js/vendors/vue.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/vendors/bootstrap.min.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/jqueryui.min.js')}}"></script>
		<!-- Fullside-menu Js-->
		<script src="{{asset_image('assets/admin/plugins/fullside-menu/jquery.slimscroll.min.js')}}"></script>
		<script src="{{asset_image('assets/admin/plugins/fullside-menu/waves.min.js')}}"></script>

		<script src="{{asset_image('assets/admin/js/plugin.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/Chart.min.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/tag-it.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/nicEdit.js')}}"></script>
        <script src="{{asset_image('assets/admin/js/bootstrap-colorpicker.min.js') }}"></script>
        <script src="{{asset_image('assets/admin/js/notify.js') }}"></script>

        <script src="{{asset_image('assets/admin/js/jquery.canvasjs.min.js')}}"></script>

		<script src="{{asset_image('assets/admin/js/load.js')}}"></script>
		<!-- Custom Js-->
		<script src="{{asset_image('assets/admin/js/custom.js')}}"></script>
		<!-- AJAX Js-->
		<script src="{{asset_image('assets/admin/js/myscript.js')}}"></script>
		<!--bootstrap-taginput-->
		<script src="{{asset_image('assets/admin/js/bootstrap-tagsinput.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/jquery.validate.min.js')}}"></script>
		<script src="{{asset_image('assets/admin/js/additional-methods.min.js')}}"></script>
		
		{{-- <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
		{!! Toastr::message() !!} --}}
		
		<script src="{{asset_image('assets/admin/js/datetimepicker.js')}}"></script>
	
		<script src="{{asset_image('assets/admin/js/newspaper.js')}}"></script>
		<script>
			if (window.jQuery && $.fn.dataTable) {
				$.extend(true, $.fn.dataTable.defaults, {
					language: { processing: 'Loading...' }
				});
			}
			document.addEventListener('DOMContentLoaded', function () {
				document.querySelectorAll('.content-area:not(.admin-dashboard)').forEach(function (el) {
					el.classList.add('adm-pro');
				});
			});
		</script>
		@include('admin.partials.media-picker-modal')
		@yield('scripts')
		@stack('scripts')


	</body>

</html>
