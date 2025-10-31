@extends('layout/myanmarMaster')

@section('title', 'Login Page')

@section('content')

	<div class="container mt-5" align="center" style="padding: 3%; border-radius: 4%; background: #fafafa;">
		<div class="col-md-8 col-md-offset-2" align="left">
			<h3>Login ဝင္ရန္</h3>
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
			    <label for="username">Username (အေကာင့္အမည္)</label>
			    <input type="text" class="form-control" name="username" id="username" placeholder="အေကာင့္အမည္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="password">Password</label>
			    <input type="password" class="form-control" name="password" id="password" placeholder="Password ထည့္သြင္းပါ">
			   </div>
			  	<button type="submit" class="btn btn-dark mt-4 w-100">Login လုပ္ရန္</button>
			  	<p class="mt-5">အေကာင့္မရွိေသးပါကအေကာင့္ဖြင့္ရန္<br><a href="{{url('myanmar/user/register')}}">ဒီေနရာကိုနွိပ္ပါ</a></p>
			</form>
		</div>
	</div>

@endsection