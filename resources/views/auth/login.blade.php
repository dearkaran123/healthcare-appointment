@extends('layouts.admin')
@section('admin-head')
	<title>Login - Healthcare Appointment</title>
	<meta content="" name="description" />
	<meta content="" name="keywords" />
@endsection
@section('content')
<div class="hold-transition login-page">
	<div class="login-box">
	  <div class="login-logo">
		<img src="{{ asset('assets/img/logo.png') }}" alt="" data-aos="fade-in" />
	  </div>
	  <div class="card">
		<div class="card-body login-card-body">
			<p class="login-box-msg">Login for Admin / Customer</p>
			
			<div class="container">
				<div class="row">
					@include('flash::message')
				</div>
			</div>
			
			<form class="form-horizontal" role="form" method="POST" action="{{ route('login') }}">
                {{ csrf_field() }}
				<div class="input-group mb-3 {{ $errors->has('email') ? ' has-error' : '' }}">
				  <input type="email" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus />
				  <div class="input-group-append">
					<div class="input-group-text">
					  <span class="fas fa-envelope"></span>
					</div>
				  </div>
				  @if ($errors->has('email'))
					<span class="help-block">
						<strong>{{ $errors->first('email') }}</strong>
					</span>
				  @endif
				</div>
				<div class="input-group mb-3 {{ $errors->has('password') ? ' has-error' : '' }}">
					<input type="password" class="form-control" placeholder="Password" name="password" required />
					<div class="input-group-append">
						<div class="input-group-text">
							<span class="fas fa-lock"></span>
						</div>
					</div>
					@if ($errors->has('password'))
						<span class="help-block">
							<strong>{{ $errors->first('password') }}</strong>
						</span>
					@endif
				</div>
				<div class="row">
				  <div class="col-8">
					<div class="icheck-primary">
					  <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} />
					  <label for="remember">
						Remember Me
					  </label>
					</div>
				  </div>
				  <!-- /.col -->
				  <div class="col-4">
					<button type="submit" class="btn btn-primary btn-block">Sign In</button>
				  </div>
				  <!-- /.col -->
				</div>
				<p><a class="btn btn-link" href="{{ route('password.request') }}">Forgot Your Password?</a> | <a class="btn btn-link" href="{{ route('register') }}">New Register?</a></p>
			</form>

		</div>
		<!-- /.login-card-body -->
	  </div>
	</div>
	<!-- /.login-box -->
</div>
@endsection
