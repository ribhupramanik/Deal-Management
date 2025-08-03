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
@if (session('success'))
  <div class="alert alert-success">
    <ul>
    <li>{{ session('success') }}</li>
    </ul>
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
          <h1>Login Please</h1>
          <h6>Please login to continue to your account.</h6>
        </div>
        <form action="{{ route('front.login') }}" method="POST">
          @csrf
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

          <a href="{{ route('front.forgot_password.form') }}" class="forgot">Forget your password</a>
          <button class="sign-btn" type="submit">Login <img src="images/arrow-viewDeals.png" alt=""></button>
          <p class="alrd-logd">Don't have an account? <a href="{{ route('front.register.view') }}">Signup</a></p>
        </form>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
@include('safurns-html.html.include.footer')