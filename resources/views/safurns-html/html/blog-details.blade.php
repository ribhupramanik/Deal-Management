@include('safurns-html.html.include.header')
@include('safurns-html.html.include.navbar')

<section class="blog-banner blog-deet-banner position-relative">
  <div class="container">
    <div class="blog-banner-txt p-0">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('front.blogs.index') }}">Blog</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<div class="blog-deet-inr">
  <div class="container">
    <div class="row align-items-stretch">
      <div class="col-lg-8 col-md-8">
        <div class="blog-deet-lft">
          <em class="mn-blog-img">
            <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('safurns-html/html/images/default-blog.png') }}" alt="">
          </em>
          <div class="blglft-text">
            <div class="who-posted">
              <div class="who-nm-dt">
                <div class="whonm">
                  <em><img src="{{ asset('safurns-html/html/images/user-blg.png') }}" alt=""></em>
                  <h5>Posted by : <b>{{ $blog->creator->name ?? 'Admin' }}</b></h5>
                </div>
                <div class="whodt">
                  <h6>Published on : {{ \Carbon\Carbon::parse($blog->created_at)->format('jS F, Y') }}</h6>
                </div>
              </div>
              <span class="post-blw">
                <svg width="786" height="15" viewBox="0 0 786 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M0 1H77L89 14L102 1H786" stroke="#888B8F" stroke-opacity="0.2" />
                </svg>
              </span>
            </div>

            <div class="what-posted">
              <h3>{{ $blog->title }}</h3>
              <p>{!! $blog->description !!}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4 col-md-4">
        <div class="blog-deet-rt">
          <div class="blog-deet-rt-inr">
            <h2>Recent Posts Blog</h2>
            <div class="blg-rcnt-list">
              @foreach($recentBlogs as $recent)
              <a href="{{ route('front.user.blog.show', $recent->id) }}" class="blg-rcnt-bx">
                <em><img src="{{ $recent->image ? asset('storage/' . $recent->image) : asset('safurns-html/html/images/default-blog.png') }}" alt=""></em>
                <text>
                  <h3>{{ \Illuminate\Support\Str::limit($recent->title,) }}</h3>
                  <h6>{{ \Carbon\Carbon::parse($recent->created_at)->format('jS F, Y') }}</h6>
                </text>
              </a>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('safurns-html.html.include.footer')
