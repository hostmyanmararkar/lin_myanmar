@extends('layout/myanmarMaster')

@section('title', 'Buy Credit Points')

@section('content')

	<div class="container mt-5">
		<form method="POST">
			{{csrf_field()}}
			<h2 align="center">ခရက္ဒစ္ပြိဳင့္ဝယ္ရန္</h2>
		<hr style="width: 100%; background: #aaf;">

		<p class="text-danger mt-5" align="center" style="font-size: 20px;">(၁ ခရက္ဒစ္ပိြဳင့္ = ၁ က်ပ္)</p>

		@foreach($creditPoints as $creditPoint)
			<p class="mt-5" style="font-size: 18px;">သင္၏ခရက္ဒစ္ပိြဳင့္ = {{$creditPoint->credit_points}}</p>
		@endforeach
		
		@if(isset($points))
			<?php $topay = $points+($points*0.05); ?>
			<p class="mt-5" style="font-size: 18px;background-color: red;padding: 10px; display: block; margin: 0 auto;color: white;margin: 10px 0;"> သင္ေပးေခ်ရန္ ရွိေသာ စုစုေပာင္းေငြမွာ  = {{$topay}}</p>
			
		@endif

		<p class="alert alert-info">သင္ဝယ္ယူလိုေသာခရက္ဒစ္ပြိဳင့္ေရအတြက္ကိုေရြးခ်ယ္ပါ။ သင္၏ဖုန္းနံပါတ္ျဖည့္ပါ။ ျပီးလ်ွင္သင္နွင့္အဆင္ေျပေသာ Bank အေကာင့္သို့ခရက္ဒစ္ပိြဳင့္အေရအတြက္အတိုင္းေငြလြွဲပါ။ သင္လြွေသာေငြေရာက္လာပါက ခရက္ဒစ္ပြိဳင့္မ်ားသင့္ထံေပးပါမည္။ (သင္ဝယ္ရန္နွိပ္ျပီးပါကအခ်ိန္တိုအတြင္းသင့္ထံဖုန္းဆက္အတည္ျပဳပါမည္။ )
		<br><br><b>CB Pay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- 0142-6001-0001-8128</b>
		    <br><b>KBZ Pay &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- 0073-0100-7023-59901</b>
		    <br><b>AYA iBanking &nbsp;&nbsp;- 0020-2010-1006-9973</b>
		    <br><b>Wave Money &nbsp;&nbsp;&nbsp;- 959-5063-983</b>

		@if($errors)
			@foreach($errors->all() as $error)
				<p class="alert alert-danger">{{$error}}</p>
			@endforeach
		@endif

		<p class="mt-4">ခရက္ဒစ္ပြိ ုင့္အေရအတြက္</p>
		<select name="points" class="form-control">
			<option value="15000">၁၅၀၀၀ ပိြဳင့္</option>
			<option value="30000">၃၀၀၀၀ ပိြဳင့္</option>
			<option value="45000">၄၅၀၀၀ ပိြဳင့္</option>
			<option value="60000">၆၀၀၀၀ ပိြဳင့္</option>
			<option value="90000">၉၀၀၀၀ ပိြဳင့္</option>
			<option value="150000">၁၅၀၀၀၀ ပိြဳင့္</option>
			<option value="225000">၂၂၅၀၀၀ ပိြဳင့္</option>
			<option value="300000">၃၀၀၀၀၀ ပိြဳင့္</option>
			<option value="450000">၄၅၀၀၀၀ ပိြဳင့္</option>
			<option value="600000">၆၀၀၀၀၀ ပိြဳင့္</option>
			<option value="750000">၇၅၀၀၀၀ ပိြဳင့္</option>
			<option value="900000">၉၀၀၀၀၀ ပိြဳင့္</option>
			<option value="1050000">၁၀၅၀၀၀၀ ပိြဳင့္</option>
		</select>
		<p class="mt-4">ဆက္သြယ္ရန္ဖုန္း</p>
		<input class="form-control" type="number" name="phoneNumber" placeholder="သင့္ကိုဆက္သြယ္ရန္ဖုန္းနံပါတ္ရုက္ထည့္ပါ">
		<button class="btn btn-outline-success w-100 mt-5" type="submit">ဝယ္ရန္</button>

			<div class="alert alert-warning mt-5 d-none">
				<p>ခရက္ဒစ္ပြိ ုင့္ဝယ္ယူရာတြင္ ကုန္သြယ္ခြန္ ၅ % ေပးေဆာင္ရပါမည္ ။</p>
			</div>
		</form>
	</div>

@endsection