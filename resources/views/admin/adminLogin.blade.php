@extends('layout/master')

@section('title', 'Admin Login')

@section('content')
	
	<div class="container mt-5" align="center" style="padding: 3%; border-radius: 4%; background: #fafafa;">
		<div class="col-md-8 col-md-offset-2" align="left">
			<h2>Admin Login</h2>
			<hr class="bg-success w-100">
			<form method="POST">
				<input type="hidden" name="_token" value="{{csrf_token()}}">
				@foreach($errors->all() as $error)
					<p class="alert alert-danger">{{$error}}</p>
				@endforeach
				@if(session('loginFail'))
					<p class="alert alert-danger">{{session('loginFail')}}</p>
				@endif
			  <div class="form-group mt-4" align="left">
			    <label for="username">Username</label>
			    <input type="text" class="form-control" name="adminUsername" id="username" placeholder="Enter Username">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="password">Password</label>
			    <input type="password" class="form-control" name="adminPassword" id="password" placeholder="Enter Password">
			   </div>
			  	<button type="submit" class="btn btn-outline-success mt-4 w-100">Login</button>
			</form>
		</div>
	</div>

@endsection