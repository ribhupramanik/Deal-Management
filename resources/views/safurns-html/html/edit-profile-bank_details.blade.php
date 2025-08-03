@include('safurns-html.html.include.header')

@include('safurns-html.html.include.navbar')



@if(session('message'))
  <div class="alert alert-info">
    {{ session('message') }}
  </div>
@endif


<section class="dash-paper">
  <div class="container">
    <div class="row align-items-stretch">
      <div class="col-lg-12">
        <div class="dash-ppr-right">
          <div class="dp1-rttop">
            <div class="dp1-tophdr">
              <h1>Edit Profile</h1>
              <P>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</P>
            </div>
            <ul class="edit-topbtns">
              <li><a href="{{ route('front.profile.edit', $user->id) }}">basic information</a></li>
              <li><a href="#" class="active">Bank Details</a></li>
            </ul>
          </div>
          <div class="dsp1-rtbtm">
            <div class="dsh-edt-outr">
              <div class="dash-edt-sec">
                <h4>Bank Acount Details</h4>
                <form id="bank-details-form" action="{{ route('front.profile.bank.update', $user->id) }}" method="POST">
                  @csrf
                  <div class="row">
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box">
                        <input type="text" name="bank_name" id="bank_name" placeholder="Enter here"
                          value="{{ old('bank_name', $user->bank_name) }}">
                        <label for="bank_name">Name of Bank (Enter as in your Passbook)</label>
                        @error('bank_name')
              <div class="text-danger">{{ $message }}</div>
            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box">
                        <input type="text" placeholder="Enter here" id="account_holder_name" name="account_holder_name"
                          value="{{ old('account_holder_name', $user->account_holder_name) }}">
                        <label for="account_holder_name">Account Holder Name (Enter as in your Passbook)</label>
                        @error('account_holder_name')
              <div class="text-danger">{{ $message }}</div>
            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box accnt-frm">
                        <input type="text" id="accountNumber" maxlength="19" placeholder="0000 0000 0000 0000"
                          name="account_number" value="{{ old('account_number', $user->account_number) }}" />
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M18.3337 6.29165C18.3337 6.84165 17.8837 7.29165 17.3337 7.29165H2.66699C2.11699 7.29165 1.66699 6.84165 1.66699 6.29165V6.28331C1.66699 4.37498 3.20866 2.83331 5.11699 2.83331L14.8753 2.83331C16.7837 2.83331 18.3337 4.38331 18.3337 6.29165Z"
                            fill="#CBD0DC" />
                          <path
                            d="M1.66699 9.54169L1.66699 13.7167C1.66699 15.625 3.20866 17.1667 5.11699 17.1667H14.8753C16.7837 17.1667 18.3337 15.6167 18.3337 13.7084V9.54169C18.3337 8.99169 17.8837 8.54169 17.3337 8.54169H2.66699C2.11699 8.54169 1.66699 8.99169 1.66699 9.54169ZM6.66699 14.375H5.00033C4.65866 14.375 4.37533 14.0917 4.37533 13.75C4.37533 13.4084 4.65866 13.125 5.00033 13.125H6.66699C7.00866 13.125 7.29199 13.4084 7.29199 13.75C7.29199 14.0917 7.00866 14.375 6.66699 14.375ZM12.0837 14.375H8.75033C8.40866 14.375 8.12533 14.0917 8.12533 13.75C8.12533 13.4084 8.40866 13.125 8.75033 13.125H12.0837C12.4253 13.125 12.7087 13.4084 12.7087 13.75C12.7087 14.0917 12.4253 14.375 12.0837 14.375Z"
                            fill="#CBD0DC" />
                        </svg>
                        <label for="accountNumber">Account Number</label>
                        @error('account_number')
              <div class="text-danger">{{ $message }}</div>
            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box accnt-frm">
                        <input type="text" id="accountNumber_confirmation" maxlength="19"
                          placeholder="0000 0000 0000 0000" name="account_number_confirmation" value="" />
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M18.3337 6.29165C18.3337 6.84165 17.8837 7.29165 17.3337 7.29165H2.66699C2.11699 7.29165 1.66699 6.84165 1.66699 6.29165V6.28331C1.66699 4.37498 3.20866 2.83331 5.11699 2.83331L14.8753 2.83331C16.7837 2.83331 18.3337 4.38331 18.3337 6.29165Z"
                            fill="#CBD0DC" />
                          <path
                            d="M1.66699 9.54169L1.66699 13.7167C1.66699 15.625 3.20866 17.1667 5.11699 17.1667H14.8753C16.7837 17.1667 18.3337 15.6167 18.3337 13.7084V9.54169C18.3337 8.99169 17.8837 8.54169 17.3337 8.54169H2.66699C2.11699 8.54169 1.66699 8.99169 1.66699 9.54169ZM6.66699 14.375H5.00033C4.65866 14.375 4.37533 14.0917 4.37533 13.75C4.37533 13.4084 4.65866 13.125 5.00033 13.125H6.66699C7.00866 13.125 7.29199 13.4084 7.29199 13.75C7.29199 14.0917 7.00866 14.375 6.66699 14.375ZM12.0837 14.375H8.75033C8.40866 14.375 8.12533 14.0917 8.12533 13.75C8.12533 13.4084 8.40866 13.125 8.75033 13.125H12.0837C12.4253 13.125 12.7087 13.4084 12.7087 13.75C12.7087 14.0917 12.4253 14.375 12.0837 14.375Z"
                            fill="#CBD0DC" />
                        </svg>
                        <label for="accountNumber_confirmation">Confirm Account Number</label>
                      </div>
                    </div>
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box">
                        <input type="text" name="ifsc_code" id="ifsc_code" placeholder="Enter here"
                          value="{{ old('ifsc_code', $user->ifsc_code) }}">
                        <label for="ifsc_code">IFSC Code</label>
                        @error('ifsc_code')
              <div class="text-danger">{{ $message }}</div>
            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6 ">
                      <div class="saf-inpt-box">
                        <input type="text" name="ifsc_code_confirmation" id="ifsc_code_confirmation"
                          placeholder="Enter here" value="">
                        <label for="ifsc_code_confirmation">Confirm IFSC Code</label>
                        @error('ifsc_code_confirmation')
              <div class="text-danger">{{ $message }}</div>
            @enderror
                      </div>
                    </div>
                  </div>

              </div>
            </div>

            <div class="das-edt-ppr-ftr">

              <button id="saveBankFormBtn" class="sign-btn mx-0 sv-cont">Save all Changes <img
                  src="{{asset('safurns-html/html/images/arrow-viewDeals.png')}}" alt=""></button>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- jQuery Validation Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
  integrity="sha512-0Nyh0F2XtMuHtTxIUC1Z/qLP5L7vqVOP3txV4EOK5HDESFQKYnmK8kYH8tO3Gi5nmz9Vi0zA1vT4an16rH5mVA=="
  crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script>
  window.addEventListener('DOMContentLoaded', function () {
    $(document).ready(function () {
      $("#bank-details-form").validate({
        rules: {
          bank_name: {
            required: true
          },
          account_holder_name: {
            required: true
          },
          account_number: {
            required: true,
            minlength: 10
          },
          account_number_confirmation: {
            required: true,
            equalTo: "#accountNumber"
          },
          ifsc_code: {
            required: true
          },
          ifsc_code_confirmation: {
            required: true,
            equalTo: "#ifsc_code"
          }
        },
        messages: {
          bank_name: "Bank name is required",
          account_holder_name: "Account holder name is required",
          account_number: {
            required: "Account number is required",
            minlength: "Account number should be at least 10 digits"
          },
          account_number_confirmation: {
            required: "Please confirm your account number",
            equalTo: "Account numbers do not match"
          },
          ifsc_code: {
            required: "IFSC Code is required"
          },
          ifsc_code_confirmation: {
            required: "Please confirm your IFSC Code",
            equalTo: "IFSC codes do not match"
          }
        },
        errorElement: "div",
        errorPlacement: function (error, element) {
          if (element.closest(".saf-inpt-box").length) {
            error.appendTo(element.closest(".saf-inpt-box"));
          } else {
            error.insertAfter(element);
          }
        }
      });

      // Submit form on clicking Save All Changes
      $('#saveBankFormBtn').on('click', function (e) {
        e.preventDefault();
        if ($("#bank-details-form").valid()) {
          $("#bank-details-form").submit();
        }
      });
    });
  });
</script>

<!-- Footer -->
@include('safurns-html.html.include.footer')