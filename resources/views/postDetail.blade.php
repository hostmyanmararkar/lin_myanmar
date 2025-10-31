@extends('layout/master')

@section('title', 'Post Details')

@section('content')

<style type="text/css">
	.relatedPosts {
		font-weight: bold;
	}

	.description {
		font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
	}


	.titleHead {
		font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
	}
</style>

<div class="container mt-5" style="font-family: Raleway; font-size: 18px;">
	<div id="carouselExampleIndicators" class="carousel slide mb-4" data-ride="carousel" data-interval="2000">
		<div class="carousel-inner">
			<div class="carousel-item active" style="height: 500px;">
				<img class="img-fluid d-block mx-auto" src="{{asset('imgs/LMPImage.png')}}" alt="First slide">
				<div class="carousel-caption d-block">
					<button class="btn bg-white text-dark" data-src="{{asset('imgs/LMPImage.png')}}">View Image</button>
				</div>
			</div>
			@foreach($postDetails as $postDetail)
			@if(unserialize($postDetail->imgs) != "")
			@foreach(unserialize($postDetail->imgs) as $img)
			<div class="carousel-item">
				<img class="img-fluid d-block mx-auto" style="height: 500px;" src="{{asset('storage/'.$img)}}"
					alt="First slide">
				<div class="carousel-caption d-block">
					<button class="btn bg-white text-dark" data-src="{{asset('storage/'.$img)}}">View Image</button>
				</div>
			</div>
			@endforeach
			@endif
			@if(unserialize($postDetail->imgs) == "")
			<div class="row">
				<div class="col-md-6">
					<div class="carousel-item">
						<img class="img-fluid d-block mx-auto" style="height: 500px;" src="{{asset('imgs/noImg.png')}}"
							alt="First slide">
						<div class="carousel-caption d-block">
							<button class="btn bg-white text-dark" data-src="{{asset('imgs/noImg.png')}}">View
								Image</button>
						</div>
					</div>
				</div>
			</div>
			@endif
			@endforeach
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
			<span aria-hidden="true"><i class="fas fa-chevron-left text-danger" style="font-size: 50px;"></i></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
			<span aria-hidden="true"><i class="fas fa-chevron-right text-danger" style="font-size: 50px;"></i></span>
			<span class="sr-only">Next</span>
		</a>
	</div>

	@foreach($postDetails as $postDetail)
	<div class="row mt-5">
		<h2 class="col-4" style="font-family: Raleway;">Key Details</h2>

		<div class="col-8">
			<div class="row">
				<div class="col text-center">
					@if(isset($favourites) && count($favourites) > 0)
					<button class="btn btn-danger disabled">Favourited Item <span
							class="badge badge-pill badge-danger"></span></button>
					@else
					<form method="post" action="/{{$locale}}/addtofavourite" class="d-inline-block text-right">
						{{csrf_field()}}
						<input type="hidden" name="post_id" value="{{$postDetail->id}}">
						<input type="submit" name="atf" value="Add To Favourite" class="btn btn-outline-danger">
					</form>
					@endif
					@if(isset($success) && $success == 0)
					<div class="alert alert-danger alert-dismissible fade show d-inline-block justify-content-end"
						role="alert">
						<strong class="px-3">Please Login First! </strong>
						<a href="/user/login"> Login Here</a>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					@endif
				</div>

				@if (Auth::check())
				@if(Auth::user()->name === $postDetail->post_owner || Auth::user()->is_admin === 1)
				<div class="col text-center">
					<a href="{{"/$locale/user/post/edit/page/{$postDetail->id}"}}" class="btn btn-success"><i
							class="fas fa-edit"></i> Edit</a>
				</div>
				<div class="col text-center">
					<a href="{{"/$locale/property/$postDetail->id/delete"}}" class="del_prompt btn btn-danger"><i
							class="fas fa-trash"></i> Delete</a>
				</div>
				@if ($postDetail->soldout_post != 1)
					<div class="col text-center">
					<a href="{{"/$locale/property/$postDetail->id/sold"}}"
						class="del_prompt btn btn-warning">{{$postDetail->contract_type == 'Sell' ? 'Sold Out' : 'Rent Out'}}</a>
				</div>
				@endif
				@endif
				@endif
			</div>
		</div>
	</div>

	<hr class="bg-danger mb-3">
	<div class="mt-5">
		<div>
			<div class="row">
				<div class="col-md-12 mt-3">

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger mt-5 d-inline">Post ID&nbsp;<i class="fas fa-id-badge"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->id}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger mt-5 d-inline">Post Owner&nbsp;<i class="fas fa-user"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->post_owner}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Contract Type&nbsp;<i class="far fa-newspaper"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->contract_type}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Property Type&nbsp;<i class="fas fa-building"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->type}}</span>
						</div>
					</div>
					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Price&nbsp;<i class="fas fa-dollar-sign"></i></h4>
						</div>
						<div class="col-md-8">
							<span>Kyats&nbsp;{{$postDetail->price}}&nbsp;Lakhs</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Bedrooms&nbsp;<i class="fas fa-bed"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->bedroom}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Bathrooms&nbsp;<i class="fas fa-bath"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->bathroom}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Region&nbsp;<i class="fas fa-map"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->region}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Township&nbsp;<i class="fas fa-map-marker-alt"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->township}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Phone&nbsp;<i class="fas fa-phone-volume"></i></h4>
						</div>
						<div class="col-md-8">
							<span>{{$postDetail->phone}}</span>
						</div>
					</div>

					<div class="row mb-5">
						<div class="col-md-4 mb-2">
							<h4 class="text-danger d-inline">Description&nbsp;<i class="fas fa-info-circle"></i></h4>
						</div>
						<div class="col-md-8">
							<span class="zawgyi description">{{$postDetail->description}}</span>
						</div>
					</div>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</div>

@if (count($relatedPosts) > 0)
<div class="bg-light py-5">
	@foreach($relatedPosts as $name)
	<?php if($count == 1) break; ?>
	<h2 class="text-center">{{$name->post_owner}}'s Real Estates For Sale</h2>
	<?php $count++; ?>
	@endforeach

	<div class="container mt-4">
		<div class="row" align="left">
			@if(!session('specialPost') && !session('specialRent'))
			@foreach($relatedPosts as $post)
			<?php if($count == 6) break; ?>
			<div class="col-md-4 mt-1">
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
							<span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i
									class="fas fa-bath"></i></span>
							@if($post->specialPost == "Yes")
							<span class="badge badge-danger">FEATURED</span>
							@endif
							<span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i>
								{{$post->views}}</span>
						</div>
					</div>
				</a>
			</div>
			<?php $count++; ?>
			@endforeach
			@endif
		</div>
	</div>
</div>
@endif

@if (count($relatedRentPosts) > 0)
<div class="py-5">
	@foreach($nameOfRelatedRentPosts as $name)
	<h2 class="text-center">{{$name->post_owner}}'s Real Estates For Rent</h2>
	@endforeach

	<div class="container mt-4">
		<div class="row" align="left">
			@if(!session('specialPost') && !session('specialRent'))
			@foreach($relatedRentPosts as $post)
			<?php if($count == 6) break; ?>
			<div class="col-md-4 mt-1">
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
							<span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i
									class="fas fa-bath"></i></span>
							@if($post->specialPost == "Yes")
							<span class="badge badge-danger">FEATURED</span>
							@endif
							<span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i>
								{{$post->views}}</span>
						</div>
					</div>
				</a>
			</div>
			<?php $count++; ?>
			@endforeach
			@endif
		</div>
	</div>
</div>
@endif

<!-- Sell Modal -->
<div class="modal fade" id="soldOutModal" tabindex="-1" role="dialog" aria-labelledby="soldOutModal" aria-hidden="true">
	<form method="GET" action="{{"/$locale/property/$postDetail->id/sold_rent"}}">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Are you sure to make this post sold out?</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Yes</button>
				</div>
			</div>
		</div>
	</form>
</div>

<!-- Rent Modal -->
<div class="modal fade" id="rentOutModal" tabindex="-1" role="dialog" aria-labelledby="soldOutModal" aria-hidden="true">
	<form method="GET" action="{{"/$locale/property/$postDetail->id/sold_rent"}}">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Are you sure to make this post rent out?</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>
			</div>
		</div>
	</form>
</div>

<!-- Image Detail  -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
	aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
		<!-- <div class="modal-content"> -->
		<!-- <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div> -->
		<div class="modal-body">
			<img src="" id="imgDetail" class="img-fluid d-block mx-auto">
		</div>
		<!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
		<!-- </div> -->
	</div>
</div>
@endsection
@section('script')
<script type="text/javascript">
	$('#carouselExampleIndicators .carousel-caption button').click(function () {
		// body...
		// alert('ok');
		var img = $(this).data('src');
		// alert(img);
		$('#imgDetail').attr('src', img);
		$('#exampleModalCenter').modal('show');
	})
</script>
@endsection