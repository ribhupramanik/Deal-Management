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
                            <h1>Enter Email</h1 </div>
                        </div>
                        <div class="dsp1-rtbtm">
                            <div class="dsh-edt-outr">
                                <div class="dash-edt-sec mb-0">
                                    <form action="{{ route('front.forgot_password.send_otp') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12 ">
                                                <div class="saf-inpt-box">
                                                    <input type="email" name="email" placeholder="Enter here" value="">
                                                    <label for="">Enter Email</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="das-edt-ppr-ftr">
                                            <button type="submit" class="sign-btn">
                                                Send OTP <img
                                                    src="{{ asset('safurns-html/html/images/arrow-viewDeals.png') }}"
                                                    alt="">
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>

@include('safurns-html.html.include.footer')