@extends("layout/master")
@section("title", "Best Real Estate Website In Myanmar(Burma)")
@section("google", "ctn8zjMW2WpnnukNfEIfX0LjPZGued9wmQ7qlkI2jwQ")
@section("description", "Lin Myanmar Property: The Best Real Estate Website In Myanmar(Burma). Homes, Offices, Shops,
Lands, Industries For Rent And For Sell In
Myanmar(Burma)")
@section("content")
<div class="masterTop">
    <div class="myContents">
        <div class="container mt-5 banner-text">
            <h3 class="text-white text-center">Let us guide your home</h3>
            <div class="row">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4 mt-4">
                            <a href="{{url("/$locale/user/sell/page")}}" class="btn btn-dark w-100"
                                style="height: 45px;">
                                <?php echo __("Real Estates For Sales") ?>
                            </a>
                        </div>
                        <div class="col-md-4 mt-4">
                            <a href="{{url("/$locale/user/rent/page")}}" class="btn btn-light w-100"
                                style="height: 45px;">
                                <?php echo __("Real Estates For Rent") ?>
                            </a>
                        </div>
                        <div class="col-md-4 mt-4">
                            <a href="{{url("/$locale/user/agent/page")}}" class="btn btn-dark w-100"
                                style="height: 45px;">
                                <?php echo __("Real Estate Agents") ?>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        @if(!session("username"))
                        <div class="col-md-6 mt-4">
                            <a href="{{route("register", App()->getLocale())}}" class="btn btn-dark w-100"
                                style="height: 45px;">
                                <?php echo __("Register New Account") ?>
                            </a>
                        </div>
                        @endif @if(!session("username"))
                        <div class="col-md-6 mt-4 mb-4">
                            <a href="{{route('login', App()->getLocale())}}" class="btn btn-dark w-100"
                                style="height: 45px;">
                                <?php echo __("Login Your Account") ?>
                            </a>
                        </div>
                        @endif @if(session("username"))
                        <div class="col-md-6 mt-4">
                            <a href="{{url("/$locale/user/upload/post")}}" class="btn btn-dark w-100"
                                style="height: 45px;">Upload Advertisment</a>
                        </div>
                        @endif @if(session("username"))
                        <div class="col-md-6 mt-4 mb-4">
                            <a href="{{url("/$locale/user/buy/credit/page")}}" class="btn btn-dark w-100"
                                style="height: 45px;">Buy Credit Points</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5 text-center">
    <h2 style="font-family: Book Antiqua;">Discover home trends in your market</h2>
    <p class="w-80">
        Find and buy the best real estates with the best real estate agents in Myanmar(Burma)
    </p>
    <a href="{{url("/$locale/user/sell/page")}}" class="btn btn-dark btn-lg mt3" style="border-radius: 0px;">Tour the
        area Now</a>
</div>
<div class="mt-5 pt-5 pb-5 bg-lightgray">
    <div class="container">
        <div class="row">
            <div class="col-md">
                <h3 class="mb-3 text-center"><?php echo __("Today Properties To Buy")?></h3>
                <div id="normalP2B" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        @foreach ($toBuyToday as $tobuy)
                        <li data-target="#normalP2B" data-slide-to="{{$loop->index}}"
                            class="@if($loop->index == 0) active @endif"></li>
                        @endforeach
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($toBuyToday as $tobuy)
                        <div class="carousel-item @if($loop->index == 0) active @endif">
                            <img src="/storage/{{$tobuy->image}}" class="d-block w-100" alt="...">
                            <div class="carousel-caption d-md-block">
                                {{-- 
                        <h5>First slide label</h5>
                        --}}
                                {!! $tobuy->description !!}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev" href="#normalP2B" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#normalP2B" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
            <div class="col-md text-center">
                <h3 class="mb-3"><?php echo __("Today Properties To Rent")?></h3>
                <div id="specialP2B" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        @foreach ($toRentToday as $toRent)
                        <li data-target="#specialP2B" data-slide-to="{{$loop->index}}"
                            class="@if($loop->index == 0) active @endif"></li>
                        @endforeach
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($toRentToday as $toRent)
                        <div class="carousel-item @if($loop->index == 0) active @endif">
                            <img src="/storage/{{$toRent->image}}" class="d-block w-100" alt="...">
                            <div class="carousel-caption d-md-block">
                                {{-- 
                        <h5>First slide label</h5>
                        --}}
                                {!! $toRent->description !!}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev" href="#specialP2B" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#specialP2B" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="slides pt-5 pb-5 bg-light">
    <div class="container text-center">
        <h3 class="mb-4">Sponsored Ads</h3>
        <div id="image-slides" class="row carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @foreach ($imageSlides as $slide)
                <div class="carousel-item col-12 col-sm-6 col-md-4 col-lg-3 @if($loop->index == 0) active @endif">
                    <img class="img-fluid" src="/storage/{{$slide->image}}">
                </div>
                @endforeach
            </div>
            <a class="carousel-control-prev" href="#image-slides" role="button" data-slide="prev">
                <i class="fas fa-2x fa-chevron-circle-left"></i>
                {{-- <span class="carousel-control-prev-icon" aria-hidden="true"></span> --}}
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#image-slides" role="button" data-slide="next">
                <i class="fas fa-2x fa-chevron-circle-right"></i>
                {{-- <span class="carousel-control-next-icon" aria-hidden="true"></span> --}}
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>
<div class="slides pt-5 pb-5 bg-lightgray">
    <div class="container text-center">
        <h3 class="mb-4">Interviews</h3>
        <div id="video-slides" class="row carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @foreach ($videoSlides as $slide)
                @php
                // Getting only video code from url then convert to embed code
                $parts = parse_url($slide->video);
                if ($parts != Null) {
                parse_str($parts['query'], $query);
                $video_code = $query['v'];
                }
                @endphp
                <div class="carousel-item col-12 col-sm-6 col-md-4 col-lg-3 @if($loop->index == 0) active @endif">
                    <iframe style="width: 100%;" src="https://www.youtube.com/embed/{{$video_code}}" frameborder=0
                        allowfullscreen></iframe>
                </div>
                @endforeach
            </div>
            <a class="carousel-control-prev" href="#video-slides" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#video-slides" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>
<div class="container py-4 my-4">
    <h2 class="text-center">Special Properties For Sale</h2>
    <div class="row mt-4">
        @if(count($specialPost) > 0)
        @foreach($specialPost as $post)
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <a href="{{action("myController@postDetail", ["id" => $post->id, "locale" => App::getLocale()])}}"
                style="text-decoration: none; color: #000;">
                <div class="card mt-2 property_card">
                    @if(unserialize($post->imgs) == null)
                    <img class="card-img-top img-fluid" src="{{asset("/imgs/noImg.png")}}" />
                    @endif @if(unserialize($post->imgs) != null)
                    <img class="card-img-top img-fluid"
                        src="{{asset("/storage/".unserialize($post->imgs)[0])}}" />
                    @endif
                    <div class="card-body">
                        <h3 class="card-title">{{$post->title}}</h3>
                        <ul class="property_info">
                            <li><strong>Location:</strong> {{$post->township}}, {{$post->region}}</li>
                            <li><strong>Type:</strong> {{$post->type}}</li>
                            <li><strong>Price:</strong> Kyats {{$post->price}} Lakhs</li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <span class="badge badge-primary">{{$post->bedroom}} &nbsp;<i class="fas fa-bed"></i></span>
                        <span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i class="fas fa-bath"></i></span>
                        @if($post->specialPost == "Yes")
                        <span class="badge badge-danger">FEATURED</span>
                        @endif
                        <span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i> {{$post->views}}</span>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
        @endif
    </div>
    <div class="text-center">
        <a href="{{url("/$locale/user/sell/page")}}" class="btn btn-dark btn-lg mt-4" style="border-radius: 0px;">Search
            Properties For Sale</a>
    </div>
</div>
<div class="bg-light py-4 my-4">
    <h2 class="text-center">Special Properties For Rent</h2>
    <div class="container mt-4">
        <div class="row">
            @if(count($specialRent) > 0)
            @foreach($specialRent as $post)
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <a href="{{action("myController@postDetail", ["id" => $post->id, "locale" => App::getLocale()])}}"
                    style="text-decoration: none; color: #000;">
                    <div class="card mt-2 property_card">
                        @if(unserialize($post->imgs) == null)
                        <img class="card-img-top img-fluid" src="{{asset("/imgs/noImg.png")}}" />
                        @endif @if(unserialize($post->imgs) != null)
                        <img class="card-img-top img-fluid"
                            src="{{asset("/storage/".unserialize($post->imgs)[0])}}" />
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{$post->title}}</h3>
                            <ul class="property_info">
                                <li><strong>Location:</strong> {{$post->township}}, {{$post->region}}</li>
                                <li><strong>Type:</strong> {{$post->type}}</li>
                                <li><strong>Price:</strong> Kyats {{$post->price}} Lakhs</li>
                            </ul>
                        </div>
                        <div class="card-footer">
                            <span class="badge badge-primary">{{$post->bedroom}} &nbsp;<i class="fas fa-bed"></i></span>
                            <span class="badge badge-primary">{{$post->bathroom}} &nbsp;<i
                                    class="fas fa-bath"></i></span>
                            @if($post->specialPost == "Yes")
                            <span class="badge badge-danger">FEATURED</span>
                            @endif
                            <span class="badge badge-info"> &nbsp;<i class="fas fa-eye"></i>
                                {{$post->views}}</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
            @endif
        </div>
        <div class="text-center">
            <a href="{{url("/$locale/user/rent/page")}}" class="btn btn-dark btn-lg mt-4" style="border-radius: 0px;">
                Search Properties For Rent
            </a>
        </div>
    </div>
</div>
<div class="container" style="margin-top: 5%; width: 97%; padding: 1% 2% 4.5% 2%">
    <div class="row">
        <div class="col-md-5 mt-5">
            <h2 style="font-family: Book Antiqua;"><?php echo __("Partner with trusted talent")?></h2>
            <p class="mt-5" style="font-family: Raleway;">
                <?php echo __("Navigate the world of real estate with an expert you can trust. Our agents are leaders in their markets, consistently ranking highest in customer satisfaction and revenues in Myanmar(Burma).")?>
            </p>
            <a href="{{url("/$locale/user/agent/page")}}" class="btn btn-dark btn-lg" style="border-radius: 0px;">
                <?php echo __("Find Real Estate Agent Now")?>
            </a>
        </div>
        <div class="col-md-7">
            <img class="img-fluid mt-4" src="{{asset("imgs/bman.jpg")}}" style="border-radius: 2%;" />
        </div>
    </div>
</div>
@endsection