@extends('layout/master')

@section('title', 'Credit Requests')

@section('content')

<div class="container-fluid">
	{{csrf_field()}}
	<h2 class="mt-5">Credit Point Requests</h2>
	<hr class="bg-danger mb-4" style="width: 70%;" align="left">
	@if(session('approved'))
	<p class="alert alert-success">{{session('approved')}}</p>
	@endif
	<div style="height: 450px; overflow: scroll;">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>Name</th>
					<th>Phone</th>
					<th>Request Amount</th>
					<th>Requested Date</th>
					<th>Approve</th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<th>Name</th>
					<th>Phone</th>
					<th>Request Amount</th>
					<th>Requested Date</th>
					<th>Approve</th>
				</tr>
			</tfoot>
			<tbody>
				@foreach(array_reverse($requests) as $request)
				<tr>
					<td>{{$request->name}}</td>
					<td>{{$request->phone}}</td>
					<td>{{$request->credit_points}}</td>
					<td>{{$request->created_at}}</td>
					<td>
						{{-- <a href="{{action('myController@approveRequest', $request->id, App->getLocale() )}}"
						class="btn btn-success">Approve</a> --}}
						<a href="{{"/$locale/user/buy/credit/request/page/$request->id"}}"
							class="btn btn-success">Approve</a>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>

	<h2 class="mt-5">Credit Point Requests History</h2>
	<hr class="bg-danger mb-4" style="width: 70%;" align="left">
	<div style="height: 450px; overflow: scroll;">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>Name</th>
					<th>Phone</th>
					<th>Request Amount</th>
					<th>Requested Date</th>
					<th>Approved?</th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<th>Name</th>
					<th>Phone</th>
					<th>Request Amount</th>
					<th>Requested Date</th>
					<th>Approved?</th>
				</tr>
			</tfoot>
			<tbody>
				@foreach(array_reverse($requestHistory) as $request)
				<tr>
					<td>{{$request->name}}</td>
					<td>{{$request->phone}}</td>
					<td>{{$request->credit_points}}</td>
					<td>{{$request->created_at}}</td>
					@if($request->approved == 0)
					<td>No</td>
					@endif
					@if($request->approved == 1)
					<td>Yes</td>
					@endif
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>
@endsection