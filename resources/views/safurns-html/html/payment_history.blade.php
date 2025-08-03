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
            <div class="dp1-tophdr mb-0">
              <h1>Payment History</h1>
              <P>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</P>
            </div>
          </div>
          <div class="dsp1-rtbtm p-0">
            <div class="das-table">
              <div class="dash-tbl-hdr table-row ">
                <div class="dash-tbl-cell w-26">Deal ID</div>
                <div class="dash-tbl-cell w-26">Invoice Raise To</div>
                <div class="dash-tbl-cell w-25">Date</div>
                <div class="dash-tbl-cell w-23-7">Type</div>
                <div class="dash-tbl-cell w-17">Amount</div>
                <div class="dash-tbl-cell w-9">Status</div>
              </div>
              @foreach($payments as $payment)
          <div class="dash-tbl-body table-row ">
          <div class="dash-tbl-cell w-26"><span class="hide-sm">Deal ID</span>{{ $payment->deal_id }}</div>
          <div class="dash-tbl-cell w-26"><span class="hide-sm">Deal ID</span>{{ $payment->invoice_raised_to }}
          </div>
          <div class="dash-tbl-cell w-25"><span
            class="hide-sm">Date</span>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}</div>
          <div class="dash-tbl-cell w-23-7"><span class="hide-sm">Type</span>{{ $payment->type }}</div>
          <div class="dash-tbl-cell w-17"><span
            class="hide-sm">Amount</span>₹{{ number_format($payment->amount, 2) }}</div>
          <div class="dash-tbl-cell w-9"><span class="hide-sm">Status</span> <span
            class="ds-tbl-stat stat-{{ $payment->status === 'Success' ? 'grn' : 'red' }}">
            {{ $payment->status }}
            </span></div>
          </div>
        @endforeach
            </div>

            <nav aria-label="Page navigation example">
              <ul class="pagination blog-pagination">
                {{-- <li class="page-item  dash-prvnxt"><a class="page-link" href="#">
                    Previous
                  </a></li>
                <li class="page-item"><a class="page-link active" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li> --}}
                <li class="page-item  dash-prvnxt"><a class="page-link" href="#">
                    {{ $payments->links() }}
                  </a></li>
              </ul>
            </nav>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- Footer -->
@include('safurns-html.html.include.footer')