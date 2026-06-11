<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>Job Seeker | Find Your Next Career</title>
	<meta name="description" content="Discover thousands of job opportunities from top employers. Search, apply, and advance your career with Job Seeker." />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css" integrity="sha512-Fm8kRNVGCBZn0sPmwJbVXlqfJmPC13zRsMElZenX6v721g/H7OukJd8XzDEBRQ2FSATK8xNF9UYvzsCtUpfeJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body data-instant-intensity="mousedown">
<header class="site-header">
	<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
		<div class="container">
			<a class="navbar-brand" href="{{ route('home') }}">Job<span>Seeker</span></a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link {{ Request::is('jobs*') ? 'active' : '' }}" href="{{ route('jobs') }}">Find Jobs</a>
					</li>
				</ul>
                <div class="d-flex align-items-center gap-2">
                @if (!Auth::check())
                    <a class="btn btn-outline-primary" href="{{ route('account.login') }}">Login</a>
                @else
                    @if(Auth::user()->role == 'admin')
                        <a class="btn btn-outline-primary" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <a class="btn btn-outline-primary" href="{{ route('account.profile') }}">Account</a>
                @endif
				    <a class="btn btn-primary" href="{{ route('account.createJob') }}">Post a Job</a>
                </div>
			</div>
		</div>
	</nav>
</header>

@yield('content')

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <form action="" method="post" id="profileImgForm" name="profileImgForm">
                <div class="mb-3">
                    <label for="image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" id="image" name="image">
                    <p class="text-danger" id="image-error"></p>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary mx-3">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
      </div>
    </div>
  </div>
</div>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="footer-brand">Job<span>Seeker</span></div>
                <p class="footer-text">Connecting talented professionals with leading employers. Find your next opportunity today.</p>
            </div>
            <div class="col-md-4">
                <div class="footer-links">
                    <h6>For Job Seekers</h6>
                    <a href="{{ route('jobs') }}">Browse Jobs</a>
                    <a href="{{ route('account.registration') }}">Create Account</a>
                    <a href="{{ route('account.login') }}">Sign In</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="footer-links">
                    <h6>For Employers</h6>
                    <a href="{{ route('account.createJob') }}">Post a Job</a>
                    <a href="{{ route('account.registration') }}">Register as Employer</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Job Seeker. All rights reserved.
        </div>
    </div>
</footer>
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
<script src="{{ asset('assets/js/instantpages.5.1.0.min.js') }}"></script>
<script src="{{ asset('assets/js/lazyload.17.6.0.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js" integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>

<script type="text/javascript">
    $('.textarea').trumbowyg();

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        }
    });

    $("#profileImgForm").submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            type: "post",
            url: '{{ route("account.updateProfileImg") }}',
            data: formData,
            dataType: "json",
            contentType: false,
            processData: false,
            success: function (response) {
                if(response.status == false){
                    var errors = response.errors;
                    if(errors.image){
                        $("#image-error").html(errors.image);
                    }
                }else{
                    window.location.href= '{{ url()->current() }}';
                }
            }
        });
    });
</script>

@yield('customJs')
</body>
</html>
