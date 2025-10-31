@extends('layout/master')

@section('title', 'Agent Details')

@section('content')

<div class="container mt-3">
	<div class="row mt-5">
		<div class="col">
			<img class="img-fluid rounded" src="{{asset('storage/'.$agentDetail->img)}}">
		</div>
		<div class="col">
			<h3 class="text-secondary mb-5">{{ucwords($agentDetail->name)}}'s Details</h3>
			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Name</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{ucwords($agentDetail->name)}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Phone</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{$agentDetail->phone}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Email</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{$agentDetail->email}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Total Sale Posts</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{count($salePosts)}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Total Rent Posts</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{count($rentPosts)}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Total Posts</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{count($allPosts)}}</h5>
				</div>
			</div>

			<div class="row mb-4">
				<div class="col-md-3 mb-2">
					<h5 class="mt-3 text-danger" style="display: inline;">Address</h5>
				</div>
				<div class="col-md-8">
					<h5 style="display: inline;">{{$agentDetail->address}}</h5>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="container mt-5">
	<ul class="nav nav-tabs">
		<li class="nav-item mt-4">
			<a class="nav-link active" href='{{url("/$locale/user/agent/detail/page/".$agentDetail->id)}}'>All Post</a>
		</li>
		@if (count($sale) > 0)
		<li class="nav-item mt-4">
			<a class="nav-link" href='{{url("/$locale/user/agent/detail/sell/page/".$agentDetail->id)}}'>Sale Posts</a>
		</li>
		@endif

		@if (count($sale) > 0)
		<li class="nav-item mt-4">
			<a class="nav-link" href='{{url("/$locale/user/agent/detail/rent/page/".$agentDetail->id)}}'>Rent Posts</a>
		</li>
		@endif
	</ul>

	<h3 class="text-secondary mt-4">{{ucwords($agentDetail->name)}}'s All Posts</h3>

	<div class="mt-4 mb-4 bg-light p-4 rounded shadow-sm">
		<h4 class="text-secondary">Total Posts ({{$agentDetail->total_posts}})</h4>
		<h4 class="text-secondary mt-3">Sale Posts ({{count($sale)}})</h4>
		<h4 class="text-secondary mt-3">Soldout Posts ({{count($soldout)}})</h4>
		<h4 class="text-secondary mt-3">Rent Posts ({{count($rent)}})</h4>
		<h4 class="text-secondary mt-3">Rentout Posts ({{count($rentout)}})</h4>
	</div>

	<div class="row">
		@if(!session('specialPost') && count($specialPost) > 0)
		<div class="col-12 mt-4 mb-1">
			<h3>{{ucwords($agentDetail->name)}}'s Special Posts</h3>
		</div>
		@foreach($specialPost as $post)
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<a href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
				style="text-decoration: none; color: #000;">
				<div class="card mt-2 property_card">
					@if(unserialize($post->imgs) == null)
					<img class="card-img-top img-fluid" src="{{asset("/imgs/noImg.png")}}" />
					@endif @if(unserialize($post->imgs) != null)
					<img class="card-img-top img-fluid" src="{{asset("/storage/".unserialize($post->imgs)[0])}}" />
					@endif
					<div class="card-body">
						<h3 class="card-title">{{$post->title}}</h3>
						<ul class="property_info">
							<li><strong>Location:</strong> {{$post->township}}, {{$post->region}}</li>
							<li><strong>Type:</strong> {{$post->type}}</li>
							<li><strong>Price:</strong> Kyats {{$post->price}} Lakhs</li>
						</ul>
					</div>
					<div class="card-footer">
						<span class="badge badge-primary">{{$post->bedroom}} &nbsp;<i class="fas fa-bed"></i></span>
						<span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i class="fas fa-bath"></i></span>
						@if($post->specialPost == "Yes")
						<span class="badge badge-danger">FEATURED</span>
						@endif
						<span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i> {{$post->views}}</span>
					</div>
				</div>
			</a>
		</div>
		@endforeach
		@endif
	</div>

	<div class="container text-center mt-3">
		{{$specialPost->links()}}
	</div>

	@if(!session('normal'))
	<div class="row">
		@if (count($posts) > 0)
		<div class="col-12 mt-4 mb-1">
			<h3>{{ucwords($agentDetail->name)}}'s Normal Posts</h3>
		</div>
		@endif
		@foreach($posts as $post)
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<a href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
				style="text-decoration: none; color: #000;">
				<div class="card mt-2 property_card">
					@if(unserialize($post->imgs) == null)
					<img class="card-img-top img-fluid" src="{{asset("/imgs/noImg.png")}}" />
					@endif @if(unserialize($post->imgs) != null)
					<img class="card-img-top img-fluid" src="{{asset("/storage/".unserialize($post->imgs)[0])}}" />
					@endif
					<div class="card-body">
						<h3 class="card-title">{{$post->title}}</h3>
						<ul class="property_info">
							<li><strong>Location:</strong> {{$post->township}}, {{$post->region}}</li>
							<li><strong>Type:</strong> {{$post->type}}</li>
							<li><strong>Price:</strong> Kyats {{$post->price}} Lakhs</li>
						</ul>
					</div>
					<div class="card-footer">
						<span class="badge badge-primary">{{$post->bedroom}} &nbsp;<i class="fas fa-bed"></i></span>
						<span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i class="fas fa-bath"></i></span>
						<span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i> {{$post->views}}</span>
					</div>
				</div>
			</a>
		</div>
		@endforeach
	</div>
	@endif

</div>

<div class="container text-center mt-3">
	{{$posts->links()}}
</div>

@endsection