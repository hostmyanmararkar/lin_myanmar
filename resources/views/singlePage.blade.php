@extends('layout.master')
@section('title', $page->title)

@section('description')
{!! (strlen($page->body)) > 150 ? substr($page->body, 0, 150).'...' : $page->body !!}
@endsection

@section('content')
<div class="container">
    <div class="row mt-5">
        <div class="col-md-8">
            <h1>{{$page->title}}</h1>
            <div>{!! $page->body !!}</div>
        </div>
        <div class="col-md">
            @include('news.sidebar')
        </div>
    </div>
</div>
@endsection