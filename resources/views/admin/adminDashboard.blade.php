@extends('layout/master')

@section('title', 'Admin Dashboard')

@section('content')
  
  <div class="container">
    <h2 class="mt-5">User Details&nbsp;&nbsp;&nbsp;(Total : {{count($users)}} Users)</h2>
    <hr class="bg-danger mb-4" style="width: 70%;" align="left">
    <div style="table-responsive">
      <table class="display responsive nowrap" style="width:100%">
          <thead>
            <tr>
              <th>Edit</th>
              <th>Name</th>
              <th>Email</th>
              <th>Is_Admin</th>
              <th>Password</th>
              <th>Credit Points</th>
              <th>Free Posts</th>
              <th>Total Posts</th>
              <th>Soldout Posts</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Is_Admin</th>
              {{-- <th>Password</th> --}}
              <th>Credit Points</th>
              <th>Free Posts</th>
              <th>Total Posts</th>
              <th>Soldout Posts</th>
              <th>Created At</th>
            </tr>
          </tfoot>
          <tbody>
            @foreach($users as $user)
                <tr>
                  <td>{{$user->id}}</td>
                  <td>{{$user->name}}</td>
                  <td>{{$user->email}}</td>
                  <td>{{$user->is_admin}}</td>
                  {{-- <td>{{$user->real_password}}</td> --}}
                  <td>{{$user->credit_points}}</td>
                  <td>{{$user->free_post}}</td>
                  <td>{{$user->total_posts}}</td>
                  <td>{{$user->soldout_post}}</td>
                  <td>{{$user->created_at}}</td>
                </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
  <!--<div class="container alert-warning" style="margin-top: 7%; padding: 50px;">-->
  <!--  <div align="center">-->

  <!--  </div>-->
  <!--</div>-->

@endsection

@section('script')
<script>
$(document).ready(function() {
    $('table.display').DataTable( {
        stateSave: true
    } );
    new $.fn.dataTable.FixedHeader( table );
} );
</script>
@endsection