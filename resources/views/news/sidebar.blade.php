<h3>All Categories</h3>
<div class="list-group mt-3">
    @foreach ($categories as $category)
    <a class="list-group-item list-group-item-action"
        href="/{{$locale}}/news/category/{{$category->id}}">{{$category->category_name}}</a>
    {{-- <a href="#" class="list-group-item list-group-item-action disabled" tabindex="-1" aria-disabled="true">Vestibulum at eros</a> --}}
    @endforeach
</div>
<div class="mt-3">
    <div class="fb-page" data-href="https://www.facebook.com/lmprealestate" data-tabs="timeline, messages, events"
        data-width="350" data-height="" data-small-header="false" data-adapt-container-width="true"
        data-hide-cover="false" data-show-facepile="true">
        <blockquote cite="https://www.facebook.com/lmprealestate" class="fb-xfbml-parse-ignore"><a
                href="https://www.facebook.com/lmprealestate">Lin Myanmar Property</a></blockquote>
    </div>
</div>