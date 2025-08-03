@include('jdmea-admin.include.header')
@include('jdmea-admin.include.navbar')
@include('jdmea-admin.include.sidebar')
@include('jdmea-admin.include.breadcrumbs')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-info">
        {{ session('success') }}
    </div>
@endif

<!--Page Heading-->
<div class="vd_title-section clearfix">
    <div class="vd_panel-header vd-header-wbtn">
        <h1>Manage Blogs</h1>
        <a href="{{ route('blog.create') }}" class="btn btn-primary">Add New Blog</a>
    </div>
</div>
<!--Page Heading END-->

<!--containt area-->
<div class="vd_content-section clearfix">

    <div class="panel widget light-widget">
        <div class="panel-body">
            <form class="form-horizontal" action="{{ route('blog.index') }}" method="GET" role="search">
                <div class="form-group mb_none">

                    <div class="col-sm-3">
                        <div class="label-wrapper">
                            <label class="control-label">Keyword</label>
                        </div>
                        <div class="vd_input-wrapper no_padd_left">
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                placeholder="Title, Created By" class="required frm_box_style">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="label-wrapper">
                            <label class="control-label">Status</label>
                        </div>
                        <div class="vd_input-wrapper">
                            <select name="status" class="frm_box_style">
                                <option value="">Select</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="label-wrapper">
                            <label class="control-label">From Date</label>
                        </div>
                        <div class="vd_input-wrapper">
                            <input type="date" name="from_date" value="{{ request('from_date') }}"
                                class="frm_box_style">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="label-wrapper">
                            <label class="control-label">To Date</label>
                        </div>
                        <div class="vd_input-wrapper">
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="frm_box_style">
                        </div>
                    </div>

                    <div class="col-sm-4 btn_mtop">
                        <button class="btn vd_bg-green vd_white rmss" type="submit">Submit</button>
                        <a href="{{ route('blog.index') }}" class="btn btn-danger" style="margin-left: 10px;">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>


    <!--table area main-->
    <div class="panel widget light-widget">
        <div class="panel-body">
            <!--TABLE-->
            <div class="table_01 table">
                <div class="row amnt-tble">
                    <div class="cel_area amunt cess">ID</div>
                    <div class="cel_area amunt cess">Title</div>
                    <div class="cel_area amunt cess">Created By</div>
                    <div class="cel_area amunt cess">Created At</div>
                    <div class="cel_area amunt cess">Status</div>
                    <div class="cel_area amunt cess">Actions</div>
                </div>

                @forelse($blogs as $blog)
                    <div class="row small_screen2 for_bg_color_01">
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $blog->id }}</span></div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $blog->title }}</span></div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $blog->creator->name ?? 'N/A' }}</span></div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $blog->created_at->format('d M Y') }}</span></div>

                        <div class="cel_area amunt-detail cess">
                            <span class="sm_size">{{ ucfirst($blog->status) }}</span>
                        </div>

                        <div class="cel_area amunt-detail cess">
                            <a href="{{ route('blog.show', $blog->id) }}" class="css-tooltip-top color-blue">
                                <span>View</span> <i class="fa fa-eye"></i>
                            </a>

                            <a href="{{ route('blog.toggleStatus', $blog->id) }}" class="css-tooltip-top color-blue"
                                onclick="return confirm('Are you sure you want to {{ $blog->status === 'active' ? 'deactivate' : 'activate' }} this blog?')">
                                <span>{{ $blog->status === 'active' ? 'Inactive' : 'Active' }}</span>
                                <i class="fa {{ $blog->status === 'active' ? 'fa-ban' : 'fa-circle-o' }}"></i>
                            </a>

                            <a href="javascript:void(0);" class="css-tooltip-top color-blue delete-blog"
                                data-url="{{ route('blog.delete', $blog->id) }}">
                                <span>Delete</span> <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="row">
                        <div class="cel_area amunt-detail cess text-center" colspan="5">No blogs found.</div>
                    </div>
                @endforelse
            </div>
            <!--TABLE END-->

            <!--Pagination-->
            <div class="pagination">
                {{ $blogs->links() }}
            </div>
            <!--Pagination-->
        </div>
    </div>
    <!--table area main-->
</div>
<!--containt Box END-->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-blog').forEach(button => {
            button.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This blog will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    });
</script>

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')