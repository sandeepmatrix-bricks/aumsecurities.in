<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
	<meta name="description" content="">
	<meta name="author" content="">

	<title>Home</title>
	<link rel="stylesheet" href="{{asset('public/assets/styles/style.min.css')}}">

	<!-- Waves Effect -->
	<link rel="stylesheet" href="{{asset('public/assets/plugin/waves/waves.min.css')}}">

</head>

<body>

    <div id="single-wrapper">
    	<form action="{{ route('login') }}" method="post" class="frm-single">
            @csrf
    		<div class="inside">
    			<div class="title"><strong>AUM Securities</strong></div>
    			<!-- /.title -->
    			<div class="frm-title">Login</div>
    			<!-- /.frm-title -->
    			<div class="frm-input"><input type="email" placeholder="Username" class="frm-inp form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus><i class="fa fa-user frm-ico"></i></div>
              
    			<div class="frm-input"><input type="password" placeholder="Password" class="frm-inp form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password"><i class="fa fa-lock frm-ico"></i></div>
    			<!-- /.frm-input -->
    			{{-- <div class="clearfix margin-bottom-20">
    				<div class="pull-left">
    					<div class="checkbox primary"><input type="checkbox" id="rememberme"><label for="rememberme">Remember me</label></div>
    				</div>
    				<div class="pull-right"><a href="page-recoverpw.html" class="a-link"><i class="fa fa-unlock-alt"></i>Forgot password?</a></div>
    			</div> --}}
    			
    			<button type="submit" class="frm-submit">Login<i class="fa fa-arrow-circle-right"></i></button>
    			
    			<!--<a href="page-register.html" class="a-link"><i class="fa fa-key"></i>New to AUM Securities? Register.</a>-->
    			<div class="frm-footer">AUM Securities © {{ date('Y') }}.</div>
    		</div>
    	</form>
	</div>

<script src="{{asset('public/assets/scripts/jquery.min.js')}}"></script>
<script src="{{asset('public/assets/scripts/modernizr.min.js')}}"></script>
<script src="{{asset('public/assets/plugin/bootstrap/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/plugin/nprogress/nprogress.js')}}"></script>
<script src="{{asset('public/assets/plugin/waves/waves.min.js')}}"></script>

<script src="{{asset('public/assets/scripts/main.min.js')}}"></script>
</body>
</html>








































