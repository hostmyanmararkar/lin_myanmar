@extends('layout/master')

@section('title', 'Buy Credit Points')

@section('content')

	<div class="container mt-5" style="font-family: Raleway;">
		<form method="POST">
			{{csrf_field()}}
			<h1 align="center">Buy Credit</h1>
		<hr style="width: 100%; background: #aaf;">
		<p class="text-danger mt-5" align="center" style="font-size: 20px;">(1 Credit = 1 Kyat)</p>
		@foreach($creditPoints as $creditPoint)
			<p class="mt-5" style="font-size: 18px;">Your Credit Points = {{$creditPoint->credit_points}}</p>
		@endforeach
		@if(isset($points))
			<?php $topay = $points+($points*0.05); ?>
			<p class="mt-5" style="font-size: 18px;background-color: red;padding: 10px; display: block; margin: 0 auto;color: white;margin: 10px 0;"> Total Amount To Pay  = {{$topay}}</p>
			
		@endif
		<p class="alert alert-info">Please select the Credit Points and insert your phone number. Then transfer money to the one of the following Bank account. Once your money have arrived to our account, we will add the credit points into your agent account. (We'll call you to confirm shortly after you hit the Submit To Buy button)
		    <br><br><b>CB Pay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- 0142-6001-0001-8128</b>
		    <br><b>KBZ Pay &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- 0073-0100-7023-59901</b>
		    <br><b>AYA iBanking &nbsp;&nbsp;- 0020-2010-1006-9973</b>
		    <br><b>Wave Money &nbsp;&nbsp;&nbsp;- 959-5063-983</b>
		@if($errors)
			@foreach($errors->all() as $error)
				<p class="alert alert-danger">{{$error}}</p>
			@endforeach
		@endif
		<p class="mt-4">Choose Credit Amount</p>
		<select name="points" class="form-control" style="font-family: Berlin Sans FB;">
			<option value="15000">15000 Points</option>
			<option value="30000">30000 Points</option>
			<option value="45000">45000 Points</option>
			<option value="60000">60000 Points</option>
			<option value="90000">90000 Points</option>
			<option value="150000">150000 Points</option>
			<option value="225000">225000 Points</option>
			<option value="300000">300000 Points</option>
			<option value="450000">450000 Points</option>
			<option value="600000">600000 Points</option>
			<option value="750000">750000 Points</option>
			<option value="900000">900000 Points</option>
			<option value="1050000">1050000 Points</option>
		</select>
		<p class="mt-4">Contact Phone Number</p>
		<input class="form-control" type="number" name="phoneNumber" placeholder="Enter Your Phone Number" style="font-family: Berlin Sans FB;">
		<button class="btn btn-outline-success w-100 mt-5" type="submit">Submit To Buy</button>

			<div class="alert alert-warning mt-5 d-none">
				<p>When purchasing Credit Points, 5 % amount of the total purchasing value is also be paid in addition as Commercial Tax.</p>
			</div>
		</form>
	</div>

@endsection