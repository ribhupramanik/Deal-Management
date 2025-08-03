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

<section class="active-banner position-relative">
  <img src="{{asset('safurns-html/html/images/active-banner.png') }}" alt="" class="actvbnr-img position-absolute">
  <div class="container">
    <div class="acbnr-inr">
      <h1>Deals</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Active Deals</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<section class="active-inr">
  <div class="container">
    <div class="actv-inr-ppr">
      <nav>
        <div class="nav nav-tabs active-navs" id="nav-tab" role="tablist">
          <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
            type="button" role="tab" aria-controls="nav-home" aria-selected="true">
            <h6>Deals</h6>
            <p>14 deals</p>
          </button>
        </div>
      </nav>
      <div class="tab-content active-tab-pane" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"
          tabindex="0">
          <div class="actv-tab-paper">
            <h6 class="lvdl">Recent Live Deals
              <svg width="13" height="9" viewBox="0 0 13 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M7.76244 8.75785C7.59551 8.59641 7.51538 8.40134 7.52205 8.17264C7.52929 7.94395 7.61637 7.74888 7.78331 7.58744L10.1413 5.30717H0.834671C0.598181 5.30717 0.399808 5.22969 0.239551 5.07471C0.0798503 4.92027 0 4.7287 0 4.5C0 4.2713 0.0798503 4.07946 0.239551 3.92448C0.399808 3.77004 0.598181 3.69282 0.834671 3.69282H10.1413L7.76244 1.39238C7.59551 1.23094 7.51204 1.0391 7.51204 0.816861C7.51204 0.595157 7.59551 0.403587 7.76244 0.242152C7.92937 0.0807173 8.12775 0 8.35756 0C8.58682 0 8.78491 0.0807173 8.95185 0.242152L12.7705 3.93498C12.8539 4.01569 12.9132 4.10314 12.9483 4.19731C12.9827 4.29148 13 4.39238 13 4.5C13 4.60762 12.9827 4.70852 12.9483 4.80269C12.9132 4.89686 12.8539 4.9843 12.7705 5.06502L8.93098 8.77803C8.77796 8.92601 8.58682 9 8.35756 9C8.12775 9 7.92937 8.91928 7.76244 8.75785Z"
                  fill="#808DA0" />
              </svg>
              <span>Deals</span>
            </h6>
            <form method="GET" action="{{ route('user.deals') }}" class="mb-4">
              <div class="row">
                <div class="col-md-4">
                  <input type="text" name="invoice_raised_to" class="form-control" placeholder="Invoice Raised To"
                    value="{{ request('invoice_raised_to') }}">
                </div>
                <div class="col-md-4">
                  <input type="text" name="bill_number" class="form-control" placeholder="Bill Number"
                    value="{{ request('bill_number') }}">
                </div>
                <div class="col-md-4">
                  <button type="submit" class="btn btn-success">Search</button>
                  <a href="{{ route('user.deals') }}" class="btn btn-danger">Reset</a>
                </div>
              </div>
            </form>
            <div class="actv-ppr-inr">
              @forelse($deals as $deal)
          <div class="actv-tbbox">
          <div class="actv-tblft">
            <em><img src="{{ asset('safurns-html/html/images/ad1.png') }}" alt=""></em>
            <a href="#" class="mkpay" data-deal-id="{{ $deal->id }}" data-amount="{{ $deal->discounted_amount }}"
            data-invoice_raised_to=" {{ $deal->invoice_raised_to }}">Make
            Payment
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
              d="M1 7C0.447715 7 0 7.44772 0 8C0 8.55228 0.447715 9 1 9L1 7ZM15.7071 8.70711C16.0976 8.31658 16.0976 7.68342 15.7071 7.29289L9.34315 0.928932C8.95262 0.538408 8.31946 0.538408 7.92893 0.928932C7.53841 1.31946 7.53841 1.95262 7.92893 2.34315L13.5858 8L7.92893 13.6569C7.53841 14.0474 7.53841 14.6805 7.92893 15.0711C8.31946 15.4616 8.95262 15.4616 9.34315 15.0711L15.7071 8.70711ZM1 9L15 9V7L1 7L1 9Z"
              fill="white" />
            </svg>
            </a>
          </div>
          <div class="actb-rt">
            <div class="actb-rt-hdr">
            <h3> @isset($deal->slug)
          <a href="{{ route('invoice.details', ['slug' => $deal->slug]) }}">
          {{ $deal->invoice_raised_to }}
          </a>
        @endisset.
            </h3>
            <h5>BILL No. : {{$deal->bill_number}} </h5>
            </div>
            <ul class="actb-lst">
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text>
              <h6>Bill Amount</h6>
              <h6>{{$deal->bill_amount}}</h6>
              </text>
            </li>
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text>
              <h6>Investment Raised</h6>
              <h6>₹ {{$deal->invoice_raised_by}}</h6>
              </text>
            </li>
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text>
              <h6>Deal Maturity Date</h6>
              <h6> {{$deal->deal_maturity_date}}</h6>
              </text>
            </li>
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text class="color-red">
              <h6>Investment Risk</h6>
              <h6>{{$deal->investment_risk_percentage}}%</h6>
              </text>
            </li>
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text>
              <h6>Discounted Amount</h6>
              <h6> {{$deal->discounted_amount}}</h6>
              </text>
            </li>
            <li>
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" />
              </svg>
              <text>
              <h6>On time payment</h6>
              <h6>100%</h6>
              </text>
            </li>
            </ul>
          </div>
          </div>
        @empty
          <p>No deals found.</p>
        @endforelse

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    $('.mkpay').on('click', function (e) {
      e.preventDefault();

      let dealId = $(this).data('deal-id');
      let amount = $(this).data('amount');
      let invoice_raised_to = $(this).data('invoice_raised_to');

      if (confirm("Are you sure you want to make payment?")) {
        $.ajax({
          url: "{{ route('front.make.payment') }}",
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}",
            deal_id: dealId,
            amount: amount,
            invoice_raised_to: invoice_raised_to,
            type: "Online" // or dynamically choose
          },
          success: function (response) {
            alert(response.message);
            location.reload();
          },
          error: function (xhr) {
            alert("Payment failed. Please try again.");
          }
        });
      }
    });
  });
</script>
@include('safurns-html.html.include.footer')