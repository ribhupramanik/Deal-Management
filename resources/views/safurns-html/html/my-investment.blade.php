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


<section class="dash-paper">
  <div class="container">
    <div class="row align-items-stretch">
      <div class="col-lg-12">
        <div class="dash-ppr-right ">
          <div class="dp1-rttop">
            <div class="dp1-tophdr">
              <h1>My Investment</h1>
              <P>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</P>
            </div>
            <ul class="nav dsp1-nav nav-pills" id="pills-tab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                  type="button" role="tab" aria-controls="pills-home" aria-selected="true">Domestic Deals</button>
              </li>
            </ul>
          </div>
          <div class="dsp1-rtbtm p-0">
            <div class="tab-content" id="pills-tabContent">
              <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"
                tabindex="0">
                <h3 class="invst-hdr">Domestic Investment Deals</h3>
                @if($payments->isEmpty())
          <p>You haven't purchased any deals yet.</p>
        @else
              <div class="das-table invest-dash-table">
                <div class="dash-tbl-hdr table-row ">
                <div class="dash-tbl-cell w-15-4">Deal ID</div>
                <div class="dash-tbl-cell w-15-4">Invoice Raised To</div>
                <div class="dash-tbl-cell w-15">Payment Date</div>
                <div class="dash-tbl-cell w-18">Invested Amount</div>
                <div class="dash-tbl-cell w-15">Maturity Date</div>
                <div class="dash-tbl-cell w-19">Amount to be get</div>
                <div class="dash-tbl-cell w-11-3">Status</div>
                </div>
                @foreach($payments as $payment)
              <div class="dash-tbl-body table-row ">
              <div class="dash-tbl-cell w-15-4"><span class="hide-sm">Deal
              ID</span>{{ $payment->deal->id ?? 'N/A' }}</div>
              <div class="dash-tbl-cell w-15-4"><span class="hide-sm">Invoice Raised
              To</span>{{ $payment->invoice_raised_to ?? 'N/A' }}</div>
              <div class="dash-tbl-cell w-15"><span class="hide-sm">Payment
              Date</span>{{ \Carbon\Carbon::parse($payment->date)->format('d M Y') }}</div>
              <div class="dash-tbl-cell w-18"><span class="hide-sm">Invested
              Amount</span>₹{{ $payment->deal->discounted_amount ?? 'N/A' }}</div>
              <div class="dash-tbl-cell w-15"><span class="hide-sm">Maturity
              Date</span>{{ $payment->deal->deal_maturity_date ? \Carbon\Carbon::parse($payment->deal->deal_maturity_date)->format('d M Y') : 'N/A' }}
              </div>
              <div class="dash-tbl-cell w-19"><span class="hide-sm">Amount to be
              get</span>{{ $payment->deal->bill_amount ?? 'N/A' }}</div>
              <div class="dash-tbl-cell w-11-3"><span class="hide-sm">Status</span>
              @if($payment->in_out === 'in')
            <span class="ds-tbl-stat stat-grn">Deal Completed</span>
            @else
            <span class="ds-tbl-stat stat-warn">Not Matured</span>
            @endif
              </div>
              </div>
            @endforeach
              </div>
        @endif
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>



<!-- Footer -->
@include('safurns-html.html.include.footer')