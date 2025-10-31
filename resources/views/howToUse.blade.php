@extends('layout/master')

@section('title', 'How To Use')

@section('content')

	<div class="container mt-5">

		<h4>Why I need To Register Account?</h4>
		<p>If you want to upload post, You will need to register account first.
			@if(!session('username'))
				<br><a href="{{url('/user/register')}}">Resigter Your Account Here!</a>
			@endif
		</p>

		<h4 class="mt-5">What is Credit Point?</h4>
		<p>You can upload a post or make your post special by using the Credit Points. Uploading a post will cost 15,000 Credit Points and make Spcecial Post will cost 30,000 Credit Points.<br> <b><i>Note: If you just registered your new account, You will get 10 free posts to upload.(150,000 Kyats)</i></b>
			@if(session('username'))
				<br><a href="{{url('/user/buy/credit/page')}}"> You can buy credit point here!</a></p>
			@endif

		<h4 class="mt-5">What is Special Post?</h4>
		<p>Special Posts are the most priortize posts and get the most viewer's attention.You can make your post Special when you're uploading a new post or by editing your post.
			@if(session('username'))
				<br><a href="{{url('/user/show/myAccount/page',session('username'))}}">You can change your posts to Special Posts right here!</a>
			@endif
		</p>

		<h4 class="mt-5">How To Change Language</h4>
		<p>If you want to change Burmese language, You can click ျမန္မာ to change Burmese language. If you want to change English language, You can click EN to change English language.</p>

	</div>

@endsection