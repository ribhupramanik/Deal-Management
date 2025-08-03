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
@if(session('message'))
  <div class="alert alert-info">
    {{ session('message') }}
  </div>
@endif

<!--Page Heading-->
<div class="vd_title-section clearfix">
  <div class="vd_panel-header vd-header-wbtn">
    <h1>Manage Customers</h1>
    <!-- <a href="edit-customer.html"><i class="fa fa-plus-circle" aria-hidden="true"></i>Add Sales Employee</a> -->
  </div>
</div>
<!--Page Heading END-->

<!--containt area-->
<div class="vd_content-section clearfix">

  <!--Search Area-->
  <div class="panel widget light-widget">
    <div class="panel-body">
      <form class="form-horizontal" action="{{ route('customers.index') }}" method="GET" role="search">
        <div class="form-group mb_none">
          <div class="col-sm-3">
            <div class="label-wrapper"><label class="control-label">Keyword</label></div>
            <div class="vd_input-wrapper no_padd_left">
              <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Name, Email, Phone"
                class="required">
            </div>
          </div>

          <div class="col-sm-3">
            <div class="label-wrapper"><label class="control-label">Status</label></div>
            <div class="vd_input-wrapper">
              <select name="status">
                <option value="">Select</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="unverified" {{ request('status') == 'unverified' ? 'selected' : '' }}>Unverified</option>
              </select>
            </div>
          </div>

          <div class="col-sm-3">
            <div class="label-wrapper"><label class="control-label">From Date</label></div>
            <div class="vd_input-wrapper">
              <input type="date" name="from_date" value="{{ request('from_date') }}" class="frm_box_style">
            </div>
          </div>

          <div class="col-sm-3">
            <div class="label-wrapper"><label class="control-label">To Date</label></div>
            <div class="vd_input-wrapper">
              <input type="date" name="to_date" value="{{ request('to_date') }}" class="frm_box_style">
            </div>
          </div>

          <div class="col-sm-6 btn_mtop">
            <button class="btn vd_bg-green vd_white rmss" type="submit">Submit</button>

            <a href="{{ route('customers.index') }}" class="btn btn-danger" style="margin-left: 10px;">
              Reset
            </a>

            <a href="{{ route('customers.export', request()->all()) }}" class="btn btn-success">
              Export to Excel
            </a>
          </div>
      </form>
      <form action="{{ route('customers.import') }}" method="POST" enctype="multipart/form-data" style="">
        @csrf
        <div class="col-sm-4 btn_mtop cursor-upload">
          <input type="file" id="upload_excel_file" name="import_file" class="inputfile inputfile-1"
            accept=".xlsx,.xls,.csv" required onchange="updateFileName(this)">
          <label class="more-imgs" for="upload_excel_file">Click Here To Upload Excel File
            <img src="{{ asset('jdmea-admin/img/upload.png') }}" alt="">
          </label>
          <div id="file-name-display" style="margin-top: 5px; color: #333; font-weight: bold;"></div>
        </div>
        <button type="submit" class="btn btn-primary btn_mtop">Import Users</button>
      </form>

    </div>
  </div>
</div>
<!--Search Area-->

<!--table area main-->
<div class="panel widget light-widget">
  <div class="panel-body">

    <!--TABLE-->
    <div class="table_01 table">
      <div class="row amnt-tble">
        <div class="cel_area amunt cess">User Id</div>
        <div class="cel_area amunt cess">First Name</div>
        <div class="cel_area amunt cess">Last Name</div>
        <div class="cel_area amunt cess">Email</div>
        <div class="cel_area amunt cess">Phone</div>
        <div class="cel_area amunt cess">Joining Date</div>
        <div class="cel_area amunt cess">Status</div>
        <div class="cel_area amunt cess">Action</div>
      </div>

      <!--table row-1-->
      @forelse($users as $user)
      <div class="row small_screen2 for_bg_color_01">
      <div class="cel_area amunt-detail cess"> <span class="hide_big">User ID</span> <span
        class="sm_size">{{ $user->id }}</span></div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">First Name</span> <span
        class="sm_size">{{ $user->fname }}</span></div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Last Name</span> <span class="sm_size">
        {{ $user->lname }}</span></div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Email</span> <span
        class="sm_size">{{ $user->email }}</span></div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Phone</span> <span class="sm_size">
        {{ $user->phone_number }}</span> </div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Joining Date</span> <span
        class="sm_size">{{ $user->created_at->format('d M Y h:i A') }}</span></div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Status</span>{{ $user->status ?? 'N/A' }}
      </div>
      <div class="cel_area amunt-detail cess"> <span class="hide_big">Action</span>
        <a href="javascript:void(0);" class="css-tooltip-top color-blue delete-user"
        data-url="{{ route('customers.delete', $user->id) }}"> <span>Delete</span> <i class="fa fa-trash"
          aria-hidden="true"></i></a>
        <a href="{{ route('customers.view', $user->id) }}" class="css-tooltip-top color-blue"> <span>View</span> <i
          class="fa fa-eye" aria-hidden="true"></i></a>
        <a href="{{ route('customers.toggleBlock', $user->id) }}" class="css-tooltip-top color-blue"
        onclick="return confirm('Are you sure you want to {{ $user->status === 'inactive' ? 'unblock' : 'block' }} this user?')">
        <span> {{ $user->status === 'inactive' ? 'Unblock' : 'Block' }} </span>
        <i class="fa {{ $user->status === 'inactive' ? 'fa-circle-o' : 'fa-ban' }}" aria-hidden="true"></i>
        </a>
      </div>
      </div>
    @empty
      <tr>
      <td colspan="8" class="text-center">No users found.</td>
      </tr>
    @endforelse
    </div>
    <!--TABLE END-->

    <!--Pagination-->
    <div class="pagination">
      <li>{{ $users->links() }}</li>

    </div>
    <!--Pagination-->

  </div>
</div>
<!--table area main-->

</div>
<!--containt Box END-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Display Session Message -->
<script>
  @if(session('message'))
    Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('message') }}',
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK'
    });
  @endif
</script>

<script>
  function updateFileName(input) {
    const fileName = input.files.length > 0 ? input.files[0].name : '';
    document.getElementById('file-name-display').textContent = fileName;
  }
</script>

<script>
  $(document).ready(function () {
    $('.delete-user').on('click', function () {
      let url = $(this).data('url');

      Swal.fire({
        title: 'Are you sure?',
        text: "This action will delete the user!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    });
  });
</script>

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')