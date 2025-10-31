@extends('layout/master')

@section('title', 'All Posts')

@section('content')
<div class="container" style="margin-top: 3%;">
<h2 class="mt-5">Posts Details&nbsp;&nbsp;&nbsp;(Total : {{count($posts)}} Posts)</h2>
    <hr class="bg-danger mb-4" style="width: 70%;" align="left">
    <div style="table-responsive">
    <table id="mytable1" class="display responsive nowrap" style="width:100%">
          <thead>
            <tr>
              <th>Edit</th>
              <th>Post Owner</th>
              <th>Title</th>
              <th>Contract Type</th>
              <th>Type</th>
              <th>Price</th>
              <th>Bedroom</th>
              <th>Bathroom</th>
              <th>Region</th>
              <th>Township</th>
              <th>Phone</th>
              <th>Special Post</th>
              <th>Views</th>
              <th>Created At</th>
              <th>Description</th>
            </tr>
          </thead>

          <tfoot>
            <tr>
              <th>Edit</th>
              <th>Post Owner</th>
              <th>Title</th>
              <th>Contract Type</th>
              <th>Type</th>
              <th>Price</th>
              <th>Bedroom</th>
              <th>Bathroom</th>
              <th>Region</th>
              <th>Township</th>
              <th>Phone</th>
              <th>Special Post</th>
              <th>Views</th>
              <th>Created At</th>
              <th>Description</th>
            </tr>
          </tfoot>
        </table>
    </div>
</div>

<div class="container">
    <h2 class="mt-5">Total Posts With Regions</h2>
    <hr class="bg-danger mb-4" style="width: 70%;" align="left">

    <div class="table-responsive">
      <table id="" class="stripe" style="width:100%">
        <thead>
          <tr>
            <th>Yangon</th>
            <th>Mandalay</th>
            <th>Bago</th>
            <th>Ayeyarwady</th>
            <th>Magway</th>
            <th>Sagaing</th>
            <th>Tanintharyi</th>
            <th>Shan</th>
            <th>Kayin</th>
            <th>Mon</th>
            <th>Rakhine</th>
            <th>Chin</th>
            <th>Kachin</th>
            <th>Kayah</th>
          </tr>
        </thead>
        <tbody>
          <td>{{count($yangon)}}</td>
          <td>{{count($mandalay)}}</td>
          <td>{{count($bago)}}</td>
          <td>{{count($ayeyarwady)}}</td>
          <td>{{count($magway)}}</td>
          <td>{{count($sagaing)}}</td>
          <td>{{count($tanintharyi)}}</td>
          <td>{{count($shan)}}</td>
          <td>{{count($kayin)}}</td>
          <td>{{count($mon)}}</td>
          <td>{{count($rakhine)}}</td>
          <td>{{count($chin)}}</td>
          <td>{{count($kachin)}}</td>
          <td>{{count($kayah)}}</td>
        </tbody>
        <tfoot>
          <tr>
            <th>Yangon</th>
            <th>Mandalay</th>
            <th>Bago</th>
            <th>Ayeyarwady</th>
            <th>Magway</th>
            <th>Sagaing</th>
            <th>Tanintharyi</th>
            <th>Shan</th>
            <th>Kayin</th>
            <th>Mon</th>
            <th>Rakhine</th>
            <th>Chin</th>
            <th>Kachin</th>
            <th>Kayah</th>
          </tr>
        </tfoot>
      </table>
    </div>

</div>


@endsection

@section('script')
<script>

$(document).ready(function() {
    $('table.stripe').DataTable( {
        "paging":   false,
        "ordering": false,
        "info":     false
    } );
} );

$(document).ready(function() {
    $("#mytable1").DataTable({
        processing: true,
        serverSide: true,
        ajax:{
            url: "/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/admin/allPost/page",
        },
        
        columns: [
            {
                data: "edit",
                name: "edit",
                class: "edit text-center",
                orderable: false,
                searchable: false
            },
            {
                data: "post_owner",
                name: "post_owner",
                class: "post_owner text-center",
                defaultContent: null
            },
            {
                data: "title",
                name: "title",
                class: "title text-center",
                defaultContent: null
            },
            {
                data: "contract_type",
                name: "contract_type",
                class: "contract_type text-center",
                defaultContent: null
            },
            {
                data: "type",
                name: "type",
                class: "type text-center",
                defaultContent: null
            },
            {
                data: "price",
                name: "price",
                class: "price text-center",
                defaultContent: null
            },
            {
                data: "bedroom",
                name: "bedroom",
                class: "bedroom text-center",
                defaultContent: null
            },
            {
                data: "bathroom",
                name: "bathroom",
                class: "bathroom text-center",
                defaultContent: null
            },
            {
                data: "region",
                name: "region",
                class: "region text-center",
                defaultContent: null
            },
            {
                data: "township",
                name: "township",
                class: "township text-center",
                defaultContent: null
            },
            {
                data: "phone",
                name: "phone",
                class: "phone text-center",
                defaultContent: null
            },
            {
                data: "specialPost",
                name: "specialPost",
                class: "specialPost text-center",
                defaultContent: null
            },
            {
                data: "views",
                name: "views",
                class: "views text-center",
                defaultContent: null
            },
            {
                data: "created_at",
                name: "created_at",
                class: "created_at text-center",
                defaultContent: null
            },
            {
                data: "description",
                name: "description",
                class: "description text-center",
                defaultContent: null
            }
        ],
        language: {
            paginate: {
                previous: "«",
                next: "»"
            },
            lengthMenu: "Show  _MENU_",
            info: "Showing _START_ to _END_ of _TOTAL_",
            zeroRecords: "<strong>No Post Found.</strong>",
            infoEmpty: "<strong>No Post available</strong>"
        }
    });
});



</script>
@endsection