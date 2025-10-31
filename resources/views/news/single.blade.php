@extends('layout.master')
@section('title', $news->title)

@section('description')
{!! (strlen($news->body)) > 150 ? substr($news->body, 0, 150).'...' : $news->body !!}
@endsection

@section('content')
<div class="container">
    <div class="row mt-5">
        <div class="col-md-8">
            <h1>{{$news->title}}</h1>
            <img src="/storage/{{$news->image}}" class="news-image" alt="{{$news->title}}">
            <div>{!! $news->body !!}</div>
        </div>
        <div class="col-md">
            @include('news.sidebar')
        </div>
    </div>
</div>
@endsection