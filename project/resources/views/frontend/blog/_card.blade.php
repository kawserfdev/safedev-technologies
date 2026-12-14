@php $cats = $post->category_list; @endphp
<div class="featured-imagebox featured-imagebox-post style3 bl-card">
  <div class="prt-authorbox">
    <img decoding="async" src="{{ $post->author_photo_url }}" width="100" height="100" alt="{{ $post->author_name }}" class="avatar avatar-100 photo" style="object-fit:cover">
    <div class="prt-user-name">
      <span class="prt-user prt-user-name-box"> {{ $byText ?? 'By' }} <span class="prt-author">{{ $post->author_name }} </span> </span>
      <div class="post-time-ago"> {{ optional($post->published_at)->diffForHumans() }}</div>
    </div>
  </div>
  <div class="featured-thumbnail">
    <a href="{{ $post->url }}"><img width="708" height="400" class="img-fluid border-rad_15" src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy"></a>
    <div class="prt-btn-waprre"><a href="{{ $post->url }}" aria-label="{{ $post->title }}"></a></div>
  </div>
  <div class="featured-content">
    <div class="post-header">
      <div class="post-meta">
        @foreach ($cats as $ci => $cat)
          <span class="prt-meta-line category"><a href="{{ route('front.blog.index', ['category' => $cat]) }}">{{ $cat }}{{ $ci < count($cats) - 1 ? ',' : '' }}</a></span>
        @endforeach
      </div>
      <div class="post-title featured-title"><h3><a href="{{ $post->url }}">{{ $post->title }}</a></h3></div>
    </div>
  </div>
</div>
