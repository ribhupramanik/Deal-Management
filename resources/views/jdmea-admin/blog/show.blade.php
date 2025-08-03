@include('jdmea-admin.include.header')
@include('jdmea-admin.include.navbar')
@include('jdmea-admin.include.sidebar')
@include('jdmea-admin.include.breadcrumbs')

@if(session('message'))
    <div class="alert alert-info">
        {{ session('message') }}
    </div>
@endif

<!-- Page Heading -->
<div class="vd_title-section clearfix">
    <div class="vd_panel-header">
        <h1 class="heading_btn">View Blog</h1>
        <a href="{{ route('blog.index') }}" class="custom_btnn">Back</a>
    </div>
</div>
<!-- Page Heading END -->

<!-- Content Section -->
<div class="vd_content-section clearfix">
    <div class="panel widget light-widget panel-bd-left">
        <div class="panel-body boxx_min_height1">
            <div class="row">
                <div class="col-md-12">
                    <h4 class="fultxt">Blog Details</h4>
                    <div class="row align-items-center details-row">
                        <div class="col-md-3">
                            @if($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog Image" class="sub-ad-img"
                                    style="width: 100%; height: auto;">
                            @else
                                <p>No image uploaded.</p>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <p><span class="titel-span">Title</span> <span class="deta-span"><strong>:</strong>
                                    {{ $blog->title }}</span></p>
                            <p><span class="titel-span">Created By</span> <span class="deta-span"><strong>:</strong>
                                    {{ $blog->creator->name ?? 'N/A' }}</span></p>
                            <p><span class="titel-span">Created At</span> <span class="deta-span"><strong>:</strong>
                                    {{ $blog->created_at->format('d M Y h:i A') }}</span></p>
                            <p><span class="titel-span">Status</span> <span class="deta-span"><strong>:</strong>
                                    {{ ucfirst($blog->status) }}</span></p>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h4 class="fultxt">Blog Description</h4>
                        </div>
                        <div class="col-md-12">
                            <div class="blog-description"
                                style="border: 1px solid #ddd; padding: 15px; background: #f9f9f9;">
                                {!! $blog->description !!}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Content Section END -->

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')