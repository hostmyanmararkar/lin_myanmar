@extends('layout/master')

@section('title', 'Agents')

@section('content')

<div class="row bg-dark py-4">
	<div class="container">
		<div class="col-12 text-center">
			<h1>Search agent!</h1>
			<form method="GET" class="mt-3" action="/{{$locale}}/user/agent/search">
				<div class="input-group">
					<input value="{{isset($_GET['agent']) ? $_GET['agent'] : ''}}" class="form-control" type="text"
						name="agent" id="agent" placeholder="Type agent name and press enter">
					<button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="container">
	<div class="row mt-2">
		@foreach($agents as $agent)
		<div class="col-md-3">
			<a href="{{action('myController@showAgentDetailPage', ['id' => $agent->id, 'locale' => App::getLocale()])}}"
				style="text-decoration: none; color: #000;">
				<div class="card property_card mt-3">
					@if($agent->img == null)
					<div class="row">
						<div class="col-md-12">
							<div style="height: 200px;">
								<img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}" />
							</div>
						</div>

						@endif
						@if($agent->img != null)
						<div class="row">
							<div class="col-md-12">
								<div style="height: 200px;">
									<img class="card-img-top img-fluid w-100 h-100"
										src="{{asset('/storage/'.$agent->img)}}" />
								</div>
							</div>
							@endif
							<div class="col-md-12">
								<div class="card-body">
									<h4 class="card-title text-danger titleSpan"
										style="font-family: Berlin Sans FB; font-weight: normal;">{{$agent->name}}</h4>
									<p class="mt-4" style="font-family: Raleway;"><i
											class="fas fa-phone-volume"></i>&nbsp;{{substr($agent->phone, 0, 14)}}</p>
									<p style="font-family: Raleway;">{{substr($agent->email, 0, 50)}}</p>
									<p class="titleSpan" style="font-family: Raleway;">
										{{substr($agent->address, 0, 250)}}</p>
								</div>
							</div>
						</div>
					</div>
			</a>
		</div>
		@endforeach

	</div>
</div>

<div class="container mt-5">
	{{$agents->render()}}
</div>

@endsection

{{-- @section('script')
<script type="text/javascript">
	$(function () {
		$("#q").autocomplete({
			source: "search/autocomplete",
			minLength: 3,
			select: function (event, ui) {
				$('#q').val(ui.item.value);
			}
		});
	});
</script>
@endsection --}}