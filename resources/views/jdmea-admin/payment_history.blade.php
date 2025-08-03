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
    <div class="vd_panel-header"
        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <h1 style="margin: 0;">Transaction Details</h1>

    </div>
</div>

<!--Page Heading END-->

<!--Containr Area-->
<div class="vd_content-section clearfix">
    <div class="panel widget light-widget">
        <div class="panel-body">
            <form class="form-horizontal" action="{{ route('payment.history') }}" method="GET">
                <div class="form-group mb_none">
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">User Name</label></div>
                        <div class="vd_input-wrapper no_padd_left" id="first-name-input-wrapper">
                            <input type="text" name="fname" value="{{ request('fname') }}" class="required"
                                placeholder="User First Name">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">Deal ID</label></div>
                        <div class="vd_input-wrapper no_padd_left" id="first-name-input-wrapper">
                            <input type="text" name="deal_id" value="{{ request('deal_id') }}" placeholder="Deal ID">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">From Date</label></div>
                        <div class="vd_input-wrapper no_padd_left" id="first-name-input-wrapper">
                            <input type="date" name="start_date" class="frm_box_style calander_icn  hasDatepicker"
                                value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">To Date</label></div>
                        <div class="vd_input-wrapper no_padd_left" id="first-name-input-wrapper">
                            <input type="date" name="end_date" class="frm_box_style calander_icn  hasDatepicker"
                                value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">Invoice Raised To</label></div>
                        <div class="vd_input-wrapper no_padd_left" id="first-name-input-wrapper">
                            <input type="text" name="invoice_raised_to" value="{{ request('invoice_raised_to') }}"
                                placeholder="Invoice Raised To">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="label-wrapper"><label class="control-label">Transaction Type</label></div>
                        <div class="vd_input-wrapper" id="first-name-input-wrapper">
                            <select name="type">
                                <option value="">All</option>
                                <option value="Online" {{ request('type') == 'Online' ? 'selected' : '' }}>Online</option>
                                <option value="Offline" {{ request('type') == 'Offline' ? 'selected' : '' }}>Offline
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4 btn_mtop">
                        <button class="btn vd_bg-green vd_white rmss" type="submit">Search</button>
                        <a href="{{ route('payment.history') }}" class="btn btn-danger">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Deals Table -->
    <div class="panel widget light-widget">
        <div class="panel-body">

            <div class="table_01 table" id="dealsTable">
                <div class="row amnt-tble">
                    <div class="cel_area amunt cess">Payment ID</div>
                    <div class="cel_area amunt cess">User ID</div>
                    <div class="cel_area amunt cess">User</div>
                    <div class="cel_area amunt cess">Deal ID</div>
                    <div class="cel_area amunt cess">Invoice Raised To</div>
                    <div class="cel_area amunt cess">Amount ₹</div>
                    <div class="cel_area amunt cess">Transaction Type</div>
                    <div class="cel_area amunt cess">Purchase Date</div>
                    <div class="cel_area amunt cess">Status</div>

                    {{-- <div colspan="2" class="cel_area amunt cess">Actions</div> --}}

                </div>
                @forelse($payments as $payment)
                    <div class="row small_screen2 for_bg_color_01">
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{$payment->id }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{$payment->user_id }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{$payment->user->fname ?? 'N/A'  }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{$payment->deal_id }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $payment->invoice_raised_to }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $payment->amount }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $payment->type }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ \Carbon\Carbon::parse($payment->date)->format('d M Y') }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"> <span
                                class="badge bg-{{ $payment->status === 'Success' ? 'success' : 'danger' }}">
                                {{ $payment->status }}</span>
                        </div>


                        {{-- <div class="cel_area amunt-detail cess"><span class="sm_size">
                                <a href="{{ route('deals.edit', $deal->id) }}"
                                    class="css-tooltip-top color-blue"><span>Edit</span><i class="fa fa-pencil"
                                        aria-hidden="true"></i></a>

                                <a href="{{ route('deals.destroy', $deal->id) }}"
                                    class="css-tooltip-top color-blue delete-deal" data-id="{{ $deal->id }}">
                                    <span>Delete</span><i class="fa fa-trash" aria-hidden="true"></i>
                                </a>

                                <a href="{{ route('deals.view', $deal->id) }}"
                                    class="css-tooltip-top color-blue"><span>View</span><i class="fa fa-eye"
                                        aria-hidden="true"></i></a>
                            </span></div> --}}
                    </div>
                @empty
                    <div class="cel_area amunt cess"></div>
                    <div class="cel_area amunt-detail cess"> <span> No deals found.</span>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

</div>



@include('jdmea-admin.include.footer')
@include('sweetalert::alert')