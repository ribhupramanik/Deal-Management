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
                                    <form action="{{ route('front.reset_password.update', ['id' => $id]) }}"
                                        method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6 ">
                                                <div class="saf-inpt-box">
                                                    <input type="password" name="password" placeholder="Enter here"
                                                        id="password" value="">
                                                    <label for="">New Password</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 ">
                                                <div class="saf-inpt-box">
                                                    <input type="password" name="password_confirmation"
                                                        id="confirm_password" placeholder="Enter here" value="">
                                                    <label for="">Re Enter New Password</label>
                                                    <span id="password-error" class="text-danger"
                                                        style="font-size: 14px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="das-edt-ppr-ftr">
                                            <button type="submit" class="sign-btn sv-cont mx-0 ">
                                                Change Password <img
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector("form");
        const password = document.getElementById("password");
        const confirmPassword = document.getElementById("confirm_password");
        const errorSpan = document.getElementById("password-error");

        form.addEventListener("submit", function (e) {
            errorSpan.textContent = ''; // Clear previous error
            if (password.value !== confirmPassword.value) {
                e.preventDefault(); // Stop form from submitting
                errorSpan.textContent = "Passwords do not match.";
                confirmPassword.focus();
            }
        });
    });
</script>

@include('safurns-html.html.include.footer')