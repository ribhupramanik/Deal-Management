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

<section class="signup-page position-relative">
    <div class="container">
        <div class="signup-paper">
            <div class="sign-ppr-lft">
                <text>
                    <h2>Welcome to Safurns</h2>
                    <h4>Login your account</h4>
                </text>
                <em>
                    <img src="{{ asset('safurns-html/html/images/login-main.png') }}" alt="">
                </em>
            </div>
            <div class="sign-ppr-rt login-ppr-rt">
                <div class="sgn-ppr-hdr">
                    <h1>OTP Please</h1>
                    <h6>Please Enter The OTP sent to your Phone number to verify your account.</h6>
                </div>
                <form action="{{ route('front.forgot_password.verify_otp.submit', ['id' => $id]) }}" method="POST">
                    @csrf
                    <div class="saf-inpt-box">
                        <input type="text" name="otp" placeholder="Enter OTP">
                        <label for="">Please Enter The OTP sent to your Phone number</label>
                    </div>
                    <button class="sign-btn" type="submit">Submit <img src="images/arrow-viewDeals.png" alt=""></button>
                </form>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
@include('safurns-html.html.include.footer')