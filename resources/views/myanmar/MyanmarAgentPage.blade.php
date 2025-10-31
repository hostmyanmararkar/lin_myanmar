@extends('layout/myanmarMaster')

@section('title', 'Agents')

@section('content')

	<style type="text/css">
		#myCard{
			transition: 0.3s;
		}	
		#myCard:hover{
			box-shadow: 0px 0px 25px #000;
		}

		div, select, option, button{
			font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
		}
	</style>

	<div class="container-fluid">
		<div class="mb-4 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
			<h1 class="text-white">Advertisement Area</h1>
		</div>
		<form method="POST">
			<div class="row mt-5">
				<div class="col-md-7">
					{{csrf_field()}}
					<div class="input-group">
						<input class="form-control" type="text" name="agent" id="agent" placeholder="အက်ိဳးေဆာင္ရွာရန္">
						<button class="btn btn-dark" type="submit" style="border-radius: 0px !important;"><i class="fas fa-search"></i></button>
					</div>
				</div>
			</div>
		</form>
		
		<div class="row mt-2">
			<div class="col-md-7">	
				@if(!session('agents'))
					@foreach($users->reverse() as $user)
						<a href="{{action('myanmarController@MyanmarShowAgentDetailPage', $user->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						            @if($user->img == null)
						                <div class="row">
						                	<div class="col-md-6">
						                	    <div style="height: 300px;">
						                		<img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img>
						                		</div>
						                	</div>
						                
						            @endif
						            @if($user->img != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            		    <div style="height: 300px;">
						            			<img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.$user->img)}}"></img>
						            			</div>
						            		</div>
						            @endif
							           	<div class="col-md-6">
							           		<div class="card-body">
								                <h4 class="card-title text-danger" style="font-weight: normal;">{{$user->name}}</h4>
								                <p class="mt-4"><i class="fas fa-phone-volume"></i>&nbsp;{{substr($user->phone, 0, 14)}}</p>
								                <p>{{substr($user->email, 0, 50)}}</p>
								                <p>{{substr($user->address, 0, 250)}}</p>
							            	</div>
							           	</div>
						         	</div>
						        </div>
						    </div>
						</a>
					@endforeach
				@endif

				@if(session('agents'))
					@foreach(session('agents')->reverse() as $agent)
						@if($agent->is_admin == 0)
							<a href="{{action('myController@showAgentDetailPage', $agent->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						            @if($agent->img == null)
						                <div class="row">
						                	<div class="col-md-5">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						                
						            @endif
						            @if($agent->img != null)
						            	<div class="row">
						            		<div class="col-md-5">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.$agent->img)}}"></img>
						            		</div>
						            @endif
							           	<div class="col-md-7">
							           		<div class="card-body">
								                <h4 class="card-title text-danger" style="font-weight: normal;">{{$agent->name}}</h4>
								                <p class="mt-4"><i class="fas fa-phone-volume"></i>&nbsp;{{substr($agent->phone, 0, 14)}}</p>
								                <p>{{substr($agent->email, 0, 50)}}</p>
								                <p>{{substr($agent->address, 0, 250)}}</p>
							            	</div>
							           	</div>
						         	</div>
						        </div>
						    </div>
						</a>
						@endif
					@endforeach
				@endif
			</div>
			<div class="col-md-4 mt-5">
				<div class="row">
					<div class="col-md-12">
						<div class="d-none" style="background: #000; padding: 50px;" align="center">
							<h1 class="text-white">Advertisement Area</h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt-5">
		{{$users->render()}}
	</div>

	<script type="text/javascript">
		$(function(){
			$( "#q" ).autocomplete({
			  	source: "search/autocomplete",
			  	minLength: 3,
			  	select: function(event, ui) {
			$('#q').val(ui.item.value);
		}
	});
	</script>
		
@endsection