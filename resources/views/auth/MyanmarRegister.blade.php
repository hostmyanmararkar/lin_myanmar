@extends('layout/myanmarMaster')

@section('title', 'Register Page')

@section('content')

	<div class="container" align="center" style="padding: 3%; border-radius: 4%; background: #fafafa; margin-top: 5%;">
		<div class="col-md-8 col-md-offset-2" align="left">
			<h3>Register လုပ္ရန္</h3>
			<hr class="bg-success w-100">
			<form method="POST" enctype="multipart/form-data">
				{{csrf_field()}}
				@foreach($errors->all() as $error)
					<p class="alert alert-danger">{{$error}}</p>
				@endforeach
				@if(session('status'))
					<p class="alert alert-success">{{session('status')}}</p>
				@endif
				@if(session('fail'))
					<p class="alert alert-danger">{{session('fail')}}</p>
				@endif
				@if(session('nameUsed'))
					<p class="alert alert-danger">{{session('nameUsed')}}</p>
				@endif
				<p class="alert alert-success">အေကာင့္လုပ္ျပီးပါက ေျကာ္ျငာ ၁၀ အခမဲ့တင္ခြင့္ရမည္ (ျမန္မာေငြ ၁၅၀,၀၀၀ က်ပ္တန္ဖိုးရွိ) ။</p>
			  <div class="form-group mt-4" align="left">
			    <label for="username">Username (အေကာင့္အမည္)</label>
			    <input type="text" class="form-control" name="username" id="username" placeholder="အေကာင့္အမည္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="email">Email (အီးေမးလ္)</label>
			    <input type="email" class="form-control" name="email" id="email" placeholder="အီးေမးလ္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="phone">Phone (ဖုန္းနံပါတ္)</label>
			    <input type="text" class="form-control" name="phone" placeholder="ဖုန္းနံပါတ္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="img">သင့္ေအးဂ်င့္၏ဓာတ္ပံုတင္ရန္</label>
			    <input type="file" class="form-control" name="img" id="img" accept="image/*">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="password">Password ထည့္သြင္းပါ</label>
			    <input type="password" class="form-control" name="password" id="password" placeholder="Password ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="confirmPassword">Confirm Password</label>
			    <input type="password" class="form-control" name="passconfirm" id="confirmPassword" placeholder="တူညီေသာ Password ျပန္ရုိက္ထည့္ပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="address">Address (လိပ္စာ)</label>
			    <textarea class="form-control" rows="7" name="address" placeholder="လိပ္စာထည့္သြင္းပါ"></textarea>
			   </div>
			   
			  	<button type="submit" class="btn btn-dark mt-4 w-100">Register လုပ္ရန္</button>
			</form>
		</div>
	</div>

@endsection