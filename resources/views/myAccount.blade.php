@extends('layout/master')

@section('title', 'My Account')

@section('content')

    <style type="text/css">
    
        .titleSpan{
            font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
        }
    
    </style>

	
		<div class="container-fluid mt-5">
			<div class="mt-3 d-none" style="background: #000; padding: 50px;" align="center">
				<h1 class="text-white">Advertisement Area</h1>
			</div>
			<h2 class="text-secondary mt-5" style="font-family: Berlin Sans FB;">Your Account Details</h2>
			<hr class="bg-dark" align="left" style="width: 85%;">
			<div class="row">
				<div class="col-md-6 mt-5">
					<img class="img-fluid" src="{{asset('storage/'.$spec->img)}}">
				</div>
				<div class="col-md-6 mt-5" style="font-family: Raleway;">
					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Name</h4>
						</div>
						<div class="col-md-8">
							<h5 class="titleSpan" style="display: inline;">{{$spec->name}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Phone</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->phone}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Email</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->email}}</h5>
						</div>
					</div>

					<!-- <div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Password</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->real_password}}</h5>
						</div>
					</div> -->

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Address</h4>
						</div>
						<div class="col-md-8">
							<h5 class="titleSpan" style="display: inline;">{{$spec->address}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Credit Points</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->credit_points}}</h5>
							<a class="btn btn-sm btn-success mb-2 ml-2" href="{{url('user/buy/credit/page')}}">Buy Credit Points</a>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Free Posts Left</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->free_post}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h4 class="mt-3 text-danger" style="display: inline;">Total Posts</h4>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->total_posts}}</h5>
						</div>
					</div>
				</div>
			</div>
		</div>
	

	<div class="container mt-5">
		<div class="mb-3 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
			<h1 class="text-white">Advertisement Area</h1>
		</div>
		<ul class="nav nav-tabs">
		
		  <li class="nav-item mt-4">
		    <a class="nav-link active" href="{{url('/user/show/myAccount/page/'.$spec->name)}}">All Post</a>
		  </li>
		  <li class="nav-item mt-4">
		    <a class="nav-link" href="{{url('/user/show/myAccount/page/sell/page/'.$spec->name)}}">Sale Posts</a>
		  </li>
		  <li class="nav-item mt-4">
		    <a class="nav-link" href="{{url('/user/show/myAccount/page/soldout/page/'.$spec->name)}}">Soldout Posts</a>
		  </li>
		  <li class="nav-item mt-4">
		    <a class="nav-link" href="{{url('/user/show/myAccount/page/rent/page/'.$spec->name)}}">Rent Posts</a>
		  </li>
		  <li class="nav-item mt-4">
		    <a class="nav-link" href="{{url('/user/show/myAccount/page/rentout/page/'.$spec->name)}}">Rentout Posts</a>
		  </li>
		  <li class="nav-item mt-4">
		    <a class="nav-link" href="{{url('/user/show/myAccount/page/favourite/page/'.$spec->name)}}">Favourite Posts</a>
		  </li>
		  
		</ul>

		<h2 class="text-secondary mt-5" style="font-family: Berlin Sans FB;">Yours All Posts</h2>
	    <hr class="bg-dark">

	    <div class="mt-4 bg-light" style="padding: 1%;">
				<h4 class="text-secondary" style="font-family: Berlin Sans FB;">Total Posts ({{count($allPost)}})</h4>
		    	<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Sale Posts ({{count($sale)}})</h4>
		    	<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Soldout Posts ({{count($soldout)}})</h4>
				<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Rent  Posts ({{count($rent)}})</h4>
		   		<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Rentout Posts ({{count($rentout)}})</h4>
		   		<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Favourite Posts ({{count($favourite)}})</h4>
	    </div>

        <div class="row" align="left">
        	@if(!session('specialPost'))
		        @foreach($specialPost->reverse() as $post)
		            <div class="col-md-10" id="myCard">
		                <a id="myParent" href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                	    <div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
						            		</div>
						            @endif
							        <div class="col-md-6">
							           	<div class="card-body">
								            <b><span class="card-title titleSpan" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                            <br><br>
    								        <span>{{$post->township}}&nbsp;,&nbsp;&nbsp;{{$post->region}}</span>
    			                            <p class="mt-2">{{$post->type}}</p>
    			                            <p class="mt-2">Kyats&nbsp;&nbsp;{{$post->price}}&nbsp;Lakhs</p>
    			                            <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
    			                            <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
			                                @if($post->specialPost == "Yes")
			                                    <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special Post</span>
			                                @endif
							           	</div>
							        </div>
						        </div>
						    </div>
						</div>
					</a>
		        </div>
		        @endforeach
	        @endif
	    </div>
	</div>

	<div class="container mt-5">
		{{$specialPost->render()}}
	</div>
	
@endsection