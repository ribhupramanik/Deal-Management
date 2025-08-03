@include('safurns-html.html.include.header')
@include('safurns-html.html.include.navbar')

{{-- <section class="active-inr ">
    <div class="container">
        <div class="actv-inr-ppr">
            <div class="actv-ppr-inr">
                <div class="actv-tbbox">
                    <div class="actv-tblft">
                        <em><img src="{{ asset('safurns-html/html/images/ad1.png') }}" alt=""></em>
                        <a href="#" class="mkpay">Make Payment
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M1 7C0.447715 7 0 7.44772 0 8C0 8.55228 0.447715 9 1 9L1 7ZM15.7071 8.70711C16.0976 8.31658 16.0976 7.68342 15.7071 7.29289L9.34315 0.928932C8.95262 0.538408 8.31946 0.538408 7.92893 0.928932C7.53841 1.31946 7.53841 1.95262 7.92893 2.34315L13.5858 8L7.92893 13.6569C7.53841 14.0474 7.53841 14.6805 7.92893 15.0711C8.31946 15.4616 8.95262 15.4616 9.34315 15.0711L15.7071 8.70711ZM1 9L15 9V7L1 7L1 9Z"
                                    fill="white" />
                            </svg>
                        </a>
                    </div>
                    <div class="actb-rt">
                        <div class="actb-rt-hdr">
                            <h3> <a href="{{ route('invoice.details', ['id' => $deal->id]) }}">
                                    {{ $deal->invoice_raised_to }}
                                </a>.</h3>
                            <h5>BILL No. : {{$deal->bill_number}} </h5>
                        </div>
                        <ul class="actb-lst">
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text>
                                    <h6>Bill Amount</h6>
                                    <h6>{{$deal->bill_amount}}</h6>
                                </text>
                            </li>
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text>
                                    <h6>Investment Raised</h6>
                                    <h6>₹ {{$deal->invoice_raised_by}}</h6>
                                </text>
                            </li>
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text>
                                    <h6>Deal Maturity Date</h6>
                                    <h6> {{$deal->deal_maturity_date}}</h6>
                                </text>
                            </li>
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text class="color-red">
                                    <h6>Investment Risk</h6>
                                    <h6>{{$deal->investment_risk_percentage}}%</h6>
                                </text>
                            </li>
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text>
                                    <h6>Discounted Amount</h6>
                                    <h6> {{$deal->discounted_amount}}</h6>
                                </text>
                            </li>
                            <li>
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.8327 3.25L4.87435 9.20833L2.16602 6.5" stroke="#0AAA80"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <text>
                                    <h6>On time payment</h6>
                                    <h6>100%</h6>
                                </text>
                            </li>
                        </ul>
                    </div>
                </div>


            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
</section> --}}

<section class="active-inr"
    style="min-height: 50vh; display: flex; justify-content: center; align-items: center; background-color: #f8f9fa;">
    <div class="actv-tbbox"
        style="width: 90%; max-width: 1200px; background: #fff; border-radius: 12px; box-shadow: 0 0 15px rgba(0,0,0,0.1); padding: 30px; display: flex; justify-content: space-between; gap: 20px;">

        <!-- Column 1: Image + Button -->
        <div class="col-1" style="text-align: center; flex: 1;">
            <img src="{{ asset('safurns-html/html/images/ad1.png') }}" alt="Deal Image"
                style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
            <a href="#" class="mkpay" data-deal-id="{{ $deal->id }}" data-amount="{{ $deal->discounted_amount }}"
                data-invoice_raised_to=" {{ $deal->invoice_raised_to }}"
                style="display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; background-color: #0AAA80; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">
                Make Payment
                <svg width="16" height="16" style="margin-left: 6px;" viewBox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1 7C0.447715 7 0 7.44772 0 8C0 8.55228 0.447715 9 1 9L1 7ZM15.7071 8.70711C16.0976 8.31658 16.0976 7.68342 15.7071 7.29289L9.34315 0.928932C8.95262 0.538408 8.31946 0.538408 7.92893 0.928932C7.53841 1.31946 7.53841 1.95262 7.92893 2.34315L13.5858 8L7.92893 13.6569C7.53841 14.0474 7.53841 14.6805 7.92893 15.0711C8.31946 15.4616 8.95262 15.4616 9.34315 15.0711L15.7071 8.70711ZM1 9L15 9V7L1 7L1 9Z"
                        fill="white" />
                </svg>
            </a>
        </div>

        <!-- Column 2: Title + Bill No -->
        <div class="col-2" style="text-align: center; flex: 1;">
            <h3 style="margin-bottom: 10px;">
                <a href="{{ route('invoice.details', ['slug' => $deal->slug]) }}"
                    style="text-decoration: none; color: #333;">
                    {{ $deal->invoice_raised_to }}
                </a>
            </h3>
            <h5>BILL No. : {{ $deal->bill_number }}</h5>
        </div>

        <!-- Column 3: Deal Info -->
        <div class="col-3" style="flex: 2;">
            <ul class="actb-lst" style="list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 12px;">
                <li style="flex: 1 1 45%;">
                    <h6>Bill Amount: ₹ {{ $deal->bill_amount }}</h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Investment Raised: ₹ {{ $deal->invoice_raised_by }}</h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Deal Maturity Date: {{ $deal->deal_maturity_date }}</h6>
                </li>
                <li style="flex: 1 1 45%; color: red;">
                    <h6>Investment Risk: {{ $deal->investment_risk_percentage }}%</h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Discounted Amount: ₹{{ $deal->discounted_amount }}</h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>On Time Payment: 100%</h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Bill:
                        @if($deal->upload_bill)
                            <a href="{{ asset('storage/' . $deal->upload_bill) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Cheque:
                        @if($deal->upload_cheque)
                            <a href="{{ asset('storage/' . $deal->upload_cheque) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>Exporter Profile:
                        @if($deal->upload_exporter_profile)
                            <a href="{{ asset('storage/' . $deal->upload_exporter_profile) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </h6>
                </li>
                <li style="flex: 1 1 45%;">
                    <h6>QR Code:
                        @if($deal->upload_qr_code)
                            <a href="{{ asset('storage/' . $deal->upload_qr_code) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </h6>
                </li>
            </ul>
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