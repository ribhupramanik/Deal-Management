@include('jdmea-admin.include.header')
@include('jdmea-admin.include.navbar')
@include('jdmea-admin.include.sidebar')
@include('jdmea-admin.include.breadcrumbs')

<div class="vd_title-section clearfix">
    <div class="vd_panel-header">
        <h1 class="heading_btn">View Deal</h1>
        <a href="{{ route('deals.completed') }}" class="custom_btnn">Back</a>
    </div>
</div>

<div class="vd_content-section clearfix">
    <div class="panel widget light-widget panel-bd-left">
        <div class="panel-body boxx_min_height1">
            <div class="row orderr">
                <div class="col-md-12">
                    <h4 class="fultxt">Deal Details</h4>
                </div>
                @if (isset($deal))
                    <div class="col-md-6">
                        <p><span class="titel-span">User First Name</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->latestPayment->user->fname ?? 'N/A' }} </span> </p>
                        <p><span class="titel-span">User Last Name</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->latestPayment->user->lname ?? 'N/A' }} </span> </p>
                        <p><span class="titel-span">Invoice Raised To</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->payment->invoice_raised_to ?? 'N/A' }} </span> </p>
                        <p><span class="titel-span">Bill Amount</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->bill_amount }} </span> </p>
                        <p><span class="titel-span">Discounted Amount</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->discounted_amount }} </span> </p>
                        <p><span class="titel-span">Purchase Date</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->payment->date ?? 'N/A' }} </span> </p>
                        <p><span class="titel-span">Maturity Date</span> <span class="deta-span"><strong>:</strong>
                                {{ $deal->deal_maturity_date }} </span> </p>
                        <p><span class="titel-span">Status</span> <span class="deta-span"><strong>:</strong>
                                @if($deal->payment && $deal->payment->in_out === 'in')
                                    Deal Completed
                                @else
                                    Deal Not Completed
                                @endif
                            </span> </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('jdmea-admin.include.footer')