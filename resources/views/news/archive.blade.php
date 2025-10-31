@extends('layout.master')

@php
$cat_name = __($category->category_name);
@endphp
@section('title', $cat_name)

@section('content')
<div class="container">
    <div class="row mt-5 news">
        @foreach ($news as $item)
        <div class="col-md-4 mt-4">
            <div class="card">
                <a href="{{"/$locale/news/$item->id"}}" class="text-danger"><img src="/storage/{{$item->image}}"
                        class="card-img-top" alt="{{$item->title}}"></a>
                <div class="card-body">
                    <h5 class="card-title"><a href="{{"/$locale/news/$item->id"}}"
                            class="text-danger">{{$item->title}}</a>
                    </h5>
                    <p class="card-text">{!! (strlen($item->body)) > 150 ? substr($item->body, 0, 150).'...' :
                        $item->body
                        !!}</p>
                    <a href="{{"/$locale/news/$item->id"}}" class="btn lmm-red-bg btn-sm">Read More</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection