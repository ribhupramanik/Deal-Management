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
        <h1 style="margin: 0;">Manage Completed Deals</h1>
    </div>
</div>

<!--Page Heading END-->

<!--Containr Area-->
<div class="vd_content-section clearfix">
    {{-- <div class="panel widget light-widget">
        <div class="panel-body">
            <form class="form-horizontal" action="{{ route('deals_view') }}" method="GET">
                <div class="form-group mb_none">
                    <div class="col-md-3">
                        <div class="label-wrapper"><label class="control-label">Bill Number</label></div>
                        <div class="vd_input-wrapper no_padd_left">
                            <input type="text" name="bill_number" value="{{ request('bill_number') }}"
                                placeholder="Search by Bill Number">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="label-wrapper"><label class="control-label">Bill Amount</label></div>
                        <div class="vd_input-wrapper no_padd_left">
                            <input type="text" name="bill_amount" value="{{ request('bill_amount') }}"
                                placeholder="Search by Bill Amount">
                        </div>
                    </div>
                    <div class="col-sm-6 btn_mtop">
                        <button class="btn vd_bg-green vd_white rmss" type="submit" id="submit-register"
                            name="submit-register">Submit</button>
                        <a href="{{ route('deals_view') }}" class="btn btn-danger" style="margin-left: 10px;">
                            Reset
                        </a>
                        <a href="{{ route('deals.export', request()->only('bill_number', 'bill_amount')) }}"
                            class="btn btn-success">
                            Export to Excel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}
    <!-- Deals Table -->
    <div class="panel widget light-widget">
        <div class="panel-body">

            <div class="table_01 table" id="dealsTable">
                <div class="row amnt-tble">
                    <div class="cel_area amunt cess">Deal ID</div>
                    <div class="cel_area amunt cess">User</div>
                    <div class="cel_area amunt cess">Bill Amount</div>
                    <div class="cel_area amunt cess">Discounted Amount</div>
                    <div class="cel_area amunt cess">Purchase Date</div>
                    <div class="cel_area amunt cess">Deal Maturity Date</div>
                    <div class="cel_area amunt cess">Status</div>
                    <div class="cel_area amunt cess">Actions</div>

                </div>
                @forelse($deals as $deal)
                    <div class="row small_screen2 for_bg_color_01">
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{$deal->id}}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $deal->latestPayment->user->fname ?? 'N/A'  }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->bill_amount }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->discounted_amount }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $deal->payment && $deal->payment->date ? \Carbon\Carbon::parse($deal->payment->date)->format('d M Y') : 'N/A' }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $deal->payment && $deal->deal_maturity_date ? \Carbon\Carbon::parse($deal->deal_maturity_date)->format('d M Y') : 'N/A' }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">
                                @if($deal->payment && $deal->payment->in_out === 'in')
                                    <span class="badge bg-success">Deal Completed</span>
                                @else
                                    <span class="badge bg-warning">Deal Not Completed</span>
                                @endif</span>
                        </div>

                        <div class="cel_area amunt-detail cess"><span class="sm_size">
                                {{-- Payment Button for Non-Completed Deals --}}
                                @if($deal->payment && $deal->payment->in_out !== 'in')
                                    <a href="javascript:void(0);" class="css-tooltip-top color-blue make-payment"
                                        data-deal-id="{{ $deal->id }}" data-payment-id="{{ $deal->payment->id ?? '' }}"
                                        data-user-name="{{ $deal->latestPayment->user->fname ?? 'User' }}"
                                        data-bill-amount="{{ $deal->bill_amount }}">
                                        <span>Make Payment</span> <i class="fa fa-inr"></i>
                                    </a>
                                @endif

                                {{-- Export to PDF for Completed Deals --}}
                                @if($deal->status === 'completed')
                                    <a href="{{ route('deals.exportPdf', $deal->id) }}" class="css-tooltip-top color-blue">
                                        <span>Export PDF</span> <i class="fa fa-file-pdf-o"></i>
                                    </a>
                                @endif

                                {{-- View Button --}}
                                <a href="{{ route('deals.viewCompleted', $deal->id) }}" class="css-tooltip-top color-blue">
                                    <span>View</span><i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </span></div>
                    </div>
                @empty
                    <p>No deals found.</p>
                @endforelse
            </div>

        </div>
    </div>

</div>
<!--Containr Area END-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('click', '.make-payment', function () {
        const dealId = $(this).data('deal-id');
        const paymentId = $(this).data('payment-id');
        const userName = $(this).data('user-name');
        const billAmount = $(this).data('bill-amount');

        Swal.fire({
            title: 'Confirm Payment',
            text: `Are you sure you want to pay the ${billAmount} to ${userName}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Pay Now',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('admin.deals.markPaid') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        deal_id: dealId,
                        payment_id: paymentId
                    },
                    success: function (response) {
                        Swal.fire('Success', response.message, 'success').then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire('Error', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });
</script>

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')