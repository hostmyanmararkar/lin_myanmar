@extends('layout/master')

@section('title', 'Agent Details')

@section('content')
	
	<style type="text/css">
	    .titleSpan{
            font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
        }
	</style>

	@foreach($agentDetail as $spec)
		<div class="container-fluid mt-2">
			<div class="mt-3 d-none" style="background: #000; padding: 50px;" align="center">
				<h1 class="text-white">Advertisement Area</h1>
			</div>

			<h3 class="text-secondary mt-5" style="font-family: Berlin Sans FB;">{{$spec->name}}'s Details</h3>
			<hr class="bg-dark" align="left" style="width: 85%;">

			<div class="row">
				<div class="col-md-6 mt-5">
					<img class="img-fluid" src="{{asset('storage/'.$spec->img)}}">
				</div>
				<div class="col-md-6 mt-5" style="font-family: Raleway;">

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">Name</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->name}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">Phone</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->phone}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-3 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">Email</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->email}}</h5>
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
							<h5 style="display: inline;">{{$spec->address}}</h5>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endforeach

	<div class="container mt-5">
		<div class="mb-3 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
			<h1 class="text-white">Advertisement Area</h1>
		</div>

	    <ul class="nav nav-tabs">
	    	@foreach($agentDetail as $spec)
				<li class="nav-item mt-4">
			    	<a class="nav-link" href="{{url("/$locale/user/agent/detail/page/".$spec->id)}}">All Post</a>
			  	</li>
			  	<li class="nav-item mt-4">
			    	<a class="nav-link" href="{{url("/$locale/user/agent/detail/sell/page/".$spec->id)}}">Sale Posts</a>
			  	</li>
			  	<li class="nav-item mt-4">
			    	<a class="nav-link active" href="{{url("/$locale/user/agent/detail/rent/page/".$spec->id)}}">Rent Posts</a>
			  	</li>
			@endforeach
		</ul>

		<h3 class="text-secondary mt-4" style="font-family: Berlin Sans FB;">{{$spec->name}}'s All Rent Posts</h3>
			<hr class="bg-dark" align="left" style="width: 85%;">

		<div class="mt-4 bg-light" style="padding: 1%;">
	    	@foreach($agentDetail as $spec)
				<h4 class="text-secondary mt-3" style="font-family: Berlin Sans FB;">Rent Posts ({{count($rent)}})</h4>
	    	@endforeach
	    </div>

        <div class="row" align="left">
        	@if(!session('normal'))
        		@if(!session('specialPost'))
		            @foreach($specialPost as $post)
		                <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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
			                                    <b><span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special Post</span></b>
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
	            @foreach($posts as $post)
		            <div class="col-md-10" id="myCard">
		                <a id="myParent" href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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
			                                    <b><span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special Post</span></b>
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
    	@if(session('pp'))
    		<h2 class="text-secondary" style="font-family: Berlin Sans FB;">{{session('pp')}}</h2>
    		<hr class="bg-dark">
    	@endif
	        <div class="row" align="left">
	        	@if(session('normal'))
	        		@if(session('specialPost'))
			            @foreach($specialPost as $post)
			                <div class="col-md-10" id="myCard">
			                    <a id="myParent" href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}" style="text-decoration: none; color: #000;">
								<div class="col-md-12" id="myCard">
							        <div class="card mt-5">
							           @if(unserialize($post->imgs) == null)
							                <div class="row">
							                	<div class="col-md-6">
							                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
							                	</div>
							            @endif
							            @if(unserialize($post->imgs) != null)
							            	<div class="row">
							            		<div class="col-md-6">
							            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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
				                                    <b><span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special Post</span></b>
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
			        
			        @foreach(array_reverse(session('normal')) as $post)
			            <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}" style="text-decoration: none; color: #000;">
								<div class="col-md-12" id="myCard">
							        <div class="card mt-5">
							           @if(unserialize($post->imgs) == null)
							                <div class="row">
							                	<div class="col-md-6">
							                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
							                	</div>
							            @endif
							            @if(unserialize($post->imgs) != null)
							            	<div class="row">
							            		<div class="col-md-6">
							            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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
				                                    <b><span class="text-danger float-right" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special Post</span></b>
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
	</div>
	
    <div class="container mt-5">
		{{$specialPost->render()}}
	</div>

@endsection