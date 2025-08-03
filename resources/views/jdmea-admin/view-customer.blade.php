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
  <div class="vd_panel-header">
    <h1 class="heading_btn">View Customer</h1>
    <a href="{{ route('customers.index') }}" class="custom_btnn">Back</a>
  </div>
</div>
<!--Page Heading END-->

<!--containt area-->
<div class="vd_content-section clearfix">

  <!---->
  <div class="panel widget light-widget panel-bd-left">
    <div class="panel-body boxx_min_height1">
      <div class="row orderr">
        <div class="col-md-12">
          <h4 class="fultxt">Personal Details</h4>
          <div class="row align-items-center details-row">
            <div class="col-md-2">
              @if($user->profile_picture)
          <img src="{{ asset('uploads/profile_pictures/' . $user->profile_picture) }}" alt="" class="sub-ad-img"
          style="width: 100%; height: auto;">
        @else
          <p>No profile picture uploaded.</p>
        @endif
            </div>
            <!-- <div class="col-md-8">
                          <p><span class="titel-span">Name</span> <span class="deta-span"><strong>:</strong>Jonathan Doe</span> </p>
                          <p><span class="titel-span">Phone Number</span> <span class="deta-span"><strong>:</strong>+91 123456789</span> </p>
                          <p><span class="titel-span">Email</span> <span class="deta-span"><strong>:</strong>jhondoe@gmail.com</span> </p>
                          <p><span class="titel-span">Status</span> <span class="deta-span"><strong>:</strong>Active</span> </p>
                        </div> -->
          </div>
        </div>
        <div class="col-md-6">
          <h4 class="fultxt">Personal Details</h4>
          <p><span class="titel-span">First Name</span> <span
              class="deta-span"><strong>:</strong>{{ $user->fname }}</span>
          </p>
          <p><span class="titel-span">Middle Name</span> <span
              class="deta-span"><strong>:</strong>{{ $user->mname ?? 'N/A' }}</span>
          </p>
          <p><span class="titel-span">Last Name</span> <span
              class="deta-span"><strong>:</strong>{{ $user->lname }}</span></p>
          <p><span class="titel-span">Email</span> <span class="deta-span"><strong>:</strong>{{ $user->email }}</span>
          </p>
          <p><span class="titel-span">Phone</span> <span
              class="deta-span"><strong>:</strong>{{ $user->phone_number }}</span></p>
        </div>
        <div class="col-md-6">
          <h4 class="fultxt">&nbsp; &nbsp;</h4>
          @php
      use Carbon\Carbon;
    @endphp
          <p><span class="titel-span">DOB</span> <span
              class="deta-span"><strong>:</strong>{{ $user->dob ? Carbon::parse($user->dob)->format('d M Y') : 'N/A'  }}</span>
          </p>
          <p><span class="titel-span">Gender</span> <span class="deta-span"><strong>:</strong>{{ $user->gender }}</span>
          </p>
          <p><span class="titel-span">Country</span> <span
              class="deta-span"><strong>:</strong>{{ $user->country }}.</span></p>
          <p><span class="titel-span">State</span> <span class="deta-span"><strong>:</strong>{{ $user->state }}.</span>
          </p>
          <p><span class="titel-span">City</span> <span class="deta-span"><strong>:</strong>{{ $user->city }}.</span>
          </p>
        </div>
      </div>

    </div>
  </div>


  <!--table area main-->

  <!--table area main-->

</div>
<!--containt Box END-->

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')