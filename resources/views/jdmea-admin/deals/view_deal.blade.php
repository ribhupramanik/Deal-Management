@include('jdmea-admin.include.header')

@include('jdmea-admin.include.navbar')

@include('jdmea-admin.include.sidebar')

@include('jdmea-admin.include.breadcrumbs')



<div class="vd_title-section clearfix">
    <div class="vd_panel-header">
        <h1 class="heading_btn">View Deal</h1>
        <a href="{{ route('deals_view') }}" class="custom_btnn">Back</a>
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
                        <p><span class="titel-span">Invoice Raised To </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->invoice_raised_to}} </span> </p>
                        <p><span class="titel-span">Invoice Raised By </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->invoice_raised_by}} </span> </p>
                        <p><span class="titel-span">Bill Amount </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->bill_amount}} </span> </p>
                        <p><span class="titel-span">Discounted Ammount </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->discounted_amount}} </span> </p>
                        <p><span class="titel-span">Deal Maturity Date </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->deal_maturity_date}} </span> </p>
                        <p><span class="titel-span">Investment Risk Percentage </span> <span
                                class="deta-span"><strong>:</strong>
                                {{$deal->investment_risk_percentage}}% </span> </p>
                        <p><span class="titel-span">Bill Number </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->bill_number}} </span> </p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="titel-span">Company Profile </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->company_profile}} </span> </p>
                        <p><span class="titel-span">Exporter Turn Over 1 </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->exporter_turn_over_1}} </span> </p>
                        <p><span class="titel-span">Exporter Turn Over 2 </span> <span class="deta-span"><strong>:</strong>
                                {{$deal->exporter_turn_over_2}} </span> </p>
                        <p><span class="titel-span"> Bill </span> <span class="deta-span"><strong>:</strong>
                                @if($deal->upload_bill)
                                    <a href="{{ asset('storage/' . $deal->upload_bill) }}" target="_blank">View</a>
                                @else
                                    N/A
                                @endif
                            </span> </p>
                        <p><span class="titel-span">Cheque </span> <span class="deta-span"><strong>:</strong>
                                @if($deal->upload_cheque)
                                    <a href="{{ asset('storage/' . $deal->upload_cheque) }}" target="_blank">View</a>
                                @else
                                    N/A
                                @endif </span> </p>
                        <p><span class="titel-span">Exporter Profile </span> <span class="deta-span"><strong>:</strong>
                                @if($deal->upload_exporter_profile)
                                    <a href="{{ asset('storage/' . $deal->upload_exporter_profile) }}" target="_blank">View</a>
                                @else
                                    N/A
                                @endif </span> </p>
                        <p><span class="titel-span">Qr Code </span> <span class="deta-span"><strong>:</strong>
                                @if($deal->upload_qr_code)
                                    <a href="{{ asset('storage/' . $deal->upload_qr_code) }}" target="_blank">View</a>
                                @else
                                    N/A
                                @endif </span> </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@include('jdmea-admin.include.footer')