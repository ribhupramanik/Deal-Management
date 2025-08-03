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
          <h4>Sign up your account</h4>
        </text>
        <em>
          <img src="{{ asset('safurns-html/html/images/signup-mn.png') }}" alt="">
        </em>
      </div>
      <div class="sign-ppr-rt">
        <div class="sgn-ppr-hdr">
          <h1>Sign up</h1>
          <h6>Sign up to enjoy the feature of Safurns</h6>
        </div>
        <form action="{{ route('front.register') }}" method="POST">
          @csrf
          <div class="saf-inpt-box">
            <input type="text" name="fname" placeholder="Please Enter Your First Name">
            <label for="">Frist Name (name according to PAN card)</label>
          </div>
          <div class="saf-inpt-box">
            <input type="text" name="mname" placeholder="Please Enter Your Middle Name">
            <label for="">Middle Name (name according to PAN card)</label>
          </div>
          <div class="saf-inpt-box">
            <input type="text" name="lname" placeholder="Please Enter Your Last Name">
            <label for="">Last Name (name according to PAN card)</label>
          </div>
          <div class="saf-inpt-box">
            <input type="email" name="email" placeholder="Please Enter Your Email address">
            <label for="">Email Address</label>
          </div>
          <div class="saf-inpt-box">
            <input type="text" name="phone_number" placeholder="Please Enter Your Phone Number">
            <label for="">Phone Number</label>
          </div>
          <div class="saf-inpt-box">
            <input type="password" class="" name="password" id="password" autocomplete="current-password"
              placeholder="Please Enter Your password" />
            <i class="fa fa-eye-slash" aria-hidden="true" id="togglePassword"></i>
            <label for="">Password</label>
          </div>
          <!-- captcha -->
          <div class="captcha">
            <div class="spinner">
              <label>
                <input type="checkbox" required>
                <!-- onclick="$(this).attr('disabled','disabled');" disabled="disabled" -->
                <span class="checkmark"><span>&nbsp;</span></span>
              </label>
            </div>
            <div class="text">I'm not a robot</div>
            <div class="logs">
              <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png">
              <p>reCAPTCHA</p>
              <small>Privacy - Terms</small>
            </div>
          </div>
          <!-- captcha -->
          <p class="by-signing">By signing up, I agree to Safurns trading llp <a href="#">Privacy Policy</a> and <a
              href="#">Terms
              & Conditions</a></p>
          <button class="sign-btn" type="submit">Sign up <img src="images/arrow-viewDeals.png" alt=""></button>
          <p class="alrd-logd">Already have an account? <a href="{{ route('front.login.view') }}">Login</a></p>
        </form>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
@include('safurns-html.html.include.footer')