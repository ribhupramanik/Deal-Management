@include('jdmea-admin.include.header')

@include('jdmea-admin.include.navbar')

@include('jdmea-admin.include.sidebar')

@include('jdmea-admin.include.breadcrumbs')


<!--Page Heading-->
<div class="vd_title-section clearfix">
    <div class="vd_panel-header"
        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <h1 style="margin: 0;">Deals</h1>
        <a href="{{ route('deals.create') }}" class="btn btn-primary">Add New Deal</a>
    </div>
</div>

<!--Page Heading END-->

<!--Containr Area-->
<div class="vd_content-section clearfix">
    <div class="panel widget light-widget">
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
    </div>
    <!-- Deals Table -->
    <div class="panel widget light-widget">
        <div class="panel-body">

            <div class="table_01 table" id="dealsTable">
                <div class="row amnt-tble">
                    <div class="cel_area amunt cess">Bill Number</div>
                    <div class="cel_area amunt cess">Bill Amount ₹</div>
                    <div class="cel_area amunt cess">Discounted Amount ₹</div>
                    <div class="cel_area amunt cess">Invoice Raised To</div>
                    <div class="cel_area amunt cess">Invoice Raised By</div>
                    <div class="cel_area amunt cess">Deal Maturity Date</div>
                    <div class="cel_area amunt cess">Investment Risk %</div>
                    <div class="cel_area amunt cess">Status</div>
                    <div colspan="2" class="cel_area amunt cess">Actions</div>

                </div>
                @forelse($deals as $deal)
                    <div class="row small_screen2 for_bg_color_01">
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->bill_number }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->bill_amount }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->discounted_amount }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->invoice_raised_to }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->invoice_raised_by }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span class="sm_size">{{ $deal->deal_maturity_date }}</span>
                        </div>
                        <div class="cel_area amunt-detail cess"><span
                                class="sm_size">{{ $deal->investment_risk_percentage }}</span></div>

                        <div class="cel_area amunt-detail cess">
                            <span class="badge 
                                    @if($deal->status === 'active') bg-success
                                    @elseif($deal->status === 'inactive') bg-warning
                                    @elseif($deal->status === 'booked') bg-primary
                                    @elseif($deal->status === 'completed') bg-info
                                    @else bg-secondary @endif">
                                {{ ucfirst($deal->status) }}
                            </span>
                        </div>

                        <div class="cel_area amunt-detail cess"><span class="sm_size">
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
    $(document).on('click', '.delete-deal', function (e) {
        e.preventDefault();
        var link = $(this).attr("href");

        Swal.fire({
            title: '<span style="font-size: 24px;">Are you sure?</span>',
            html: '<span style="font-size: 18px;">This deal will be permanently deleted!</span>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link;
            }
        });
    });
</script>

@include('jdmea-admin.include.footer')
@include('sweetalert::alert')