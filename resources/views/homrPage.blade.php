@extends('layout/master')

@section('title', 'Rent Page')

@section('content')

<div class="container">

	<div class="col-12"><h2 class="mt-4 mb-2">All Advertisements</h2></div>

	<div class="row">
		@foreach($posts as $post)
		<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
			<a href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
				style="text-decoration: none; color: #000;">
				<div class="col-md-12">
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
							<span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i
									class="fas fa-bath"></i></span>
							@if($post->specialPost == "Yes")
							<span class="badge badge-danger">FEATURED</span>
							@endif
							<span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i>
								{{$post->views}}</span>
						</div>
					</div>
				</div>
			</a>
		</div>
		@endforeach
	</div>
</div>
@endsection