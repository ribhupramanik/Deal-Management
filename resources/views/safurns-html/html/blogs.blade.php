@include('safurns-html.html.include.header')
@include('safurns-html.html.include.navbar')

@if ($errors->any())
  <div class="alert alert-danger">
    <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
    </ul>
  </div>
@endif
@if(session('message'))
  <div class="alert alert-info">
    {{ session('message') }}
  </div>
@endif

<section class="blog-banner position-relative">
  <img src="{{asset('safurns-html/html/images/blog-bg.png')}}" alt="" class="blog-bnr-bg position-absolute">
  <img src="{{asset('safurns-html/html/images/blog-bnr-grph.png')}}" alt="" class="blog-bnr-grph position-absolute">
  <div class="container">
    <div class="blog-banner-txt">
      <h1>Blog</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Blog</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<section class="blog-paper">
  <div class="container">
    <div class="row align-items-stretch">

      @forelse($blogs as $blog)
      <div class="col-lg-4 col-md-6 col-sm-6">
      <a href="{{ route('front.user.blog.show', $blog->id) }}" class="blog-box">
        <div class="blog-box-top">
        <em>
          @if($blog->image)
        <img src="{{ asset('storage/' . $blog->image) }}" alt="">
      @else
        <img src="images/default-blog.png" alt="">
      @endif
        </em>
        <span class="blog-tag">{{ $blog->category ?? 'Uncategorized' }}</span>
        <text>
          <h4>{{ Str::limit($blog->title, 60) }}</h4>
          <p>{{ Str::limit(strip_tags($blog->description), 50) }}</p>
        </text>
        </div>
        <div class="blog-box-btm position-relative">
        <div class="bb-btm-inr">
          <em><img src="{{asset('safurns-html/html/images/user-blg.png')}}" alt=""></em>
          <text>
          <h5>Posted by : {{ $blog->creator->name ?? 'Admin' }}</h5>
          <h6>{{ \Carbon\Carbon::parse($blog->created_at)->format('d/m/Y') }}</h6>
          </text>
        </div>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M7 17L17 7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          <path d="M7 7H17V17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        </div>
      </a>
      </div>
    @empty
      <div class="col-12 text-center">
      <p>No blogs found.</p>
      </div>
    @endforelse

      {{-- PAGINATION (Optional if you use ->paginate() in controller) --}}
      {{-- <div class="col-12">
        {{ $blogs->links('pagination::bootstrap-4') }}
      </div> --}}

    </div>
  </div>
</section>





<!-- Footer -->
@include('safurns-html.html.include.footer')