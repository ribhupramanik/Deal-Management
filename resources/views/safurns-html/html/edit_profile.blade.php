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
                <div class="dash-ppr-right">
                    <div class="dp1-rttop">
                        <div class="dp1-tophdr">
                            <h1>Edit Profile</h1>
                            <P>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</P>
                        </div>
                        <ul class="edit-topbtns">
                            <li><a href="" class="active">Basic information</a></li>
                            <li>
                                <a href="#" onclick="event.preventDefault(); 
                                document.getElementById('redirect_to_bank').value = 1;
                                document.getElementById('edit-profile-form').submit();">
                                    Bank Details
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="dsp1-rtbtm">
                        <div class="dsh-edt-outr">
                            <div class="dash-edt-sec">
                                <h4>Basic Information </h4>
                                <form id="edit-profile-form" action="{{ route('front.profile.update', $user->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="redirect_to_bank" id="redirect_to_bank" value="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4">
                                            <div class="saf-inpt-box">
                                                <input type="text" name="fname" id="fname" placeholder="Enter here"
                                                    value="{{ old('fname', $user->fname) }}">
                                                <label for="">Frist Name</label>
                                                @error('fname')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4">
                                            <div class="saf-inpt-box">
                                                <input type="text" name="mname" id="mname" placeholder="Enter here"
                                                    value="{{ old('mname', $user->mname) }}">
                                                <label for="">Middle Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4">
                                            <div class="saf-inpt-box">
                                                <input type="text" name="lname" id="lname" placeholder="Enter here"
                                                    value="{{ old('lname', $user->lname) }}">
                                                <label for="">Last Name</label>
                                                @error('lname')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="saf-inpt-box">
                                                <input type="email" name="email" id="email" placeholder="Enter here"
                                                    value="{{ old('email', $user->email) }}">
                                                <label for="">Email</label>
                                                @error('email')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="saf-inpt-box">
                                                <input type="text" name="phone_number" id="phone_number"
                                                    placeholder="Enter here"
                                                    value="{{ old('phone_number', $user->phone_number) }}">
                                                <label for="">Phone Number</label>
                                                @error('phone_number')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="saf-inpt-box frm-date">
                                                <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M19 9H1M14 1V5M6 1V5M5.8 21H14.2C15.8802 21 16.7202 21 17.362 20.673C17.9265 20.3854 18.3854 19.9265 18.673 19.362C19 18.7202 19 17.8802 19 16.2V7.8C19 6.11984 19 5.27976 18.673 4.63803C18.3854 4.07354 17.9265 3.6146 17.362 3.32698C16.7202 3 15.8802 3 14.2 3H5.8C4.11984 3 3.27976 3 2.63803 3.32698C2.07354 3.6146 1.6146 4.07354 1.32698 4.63803C1 5.27976 1 6.11984 1 7.8V16.2C1 17.8802 1 18.7202 1.32698 19.362C1.6146 19.9265 2.07354 20.3854 2.63803 20.673C3.27976 21 4.11984 21 5.8 21Z"
                                                        stroke="#232323" stroke-opacity="0.6" stroke-width="1.6"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <input type="text" name="dob" placeholder="YYYY-MM-DD"
                                                    value="{{ old('dob', \Carbon\Carbon::parse($user->dob)->format('Y-m-d')) }}"
                                                    id="datepicker1" class="w-date">
                                                <label for="">Date of Birth</label>
                                                @error('dob')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="saf-inpt-box">
                                                <select name="gender" id="gender">
                                                    <option value="">Select Gender</option>
                                                    <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                                    <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                                    <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                <label for="">Gender</label>
                                                @error('gender')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                            </div>
                            <div class="dash-edt-sec">
                                <h4>Address Information</h4>

                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4">
                                        <div class="saf-inpt-box">
                                            <select name="country" id="country">
                                                <option value="">Select Country</option>
                                                <option value="India" {{ old('country', $user->country) == 'India' ? 'selected' : '' }}>India</option>
                                                <option value="Pakistan" {{ old('country', $user->country) == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                                <option value="Bangladesh" {{ old('country', $user->country) == 'Bangladesh' ? 'selected' : '' }}>Bangladesh
                                                </option>
                                            </select>
                                            <label for="">Country</label>
                                            @error('country')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4">
                                        <div class="saf-inpt-box">
                                            <input type="text" id="state" name="state" placeholder="Enter here"
                                                value="{{ old('state', $user->state) }}">
                                            <label for="">State</label>
                                            @error('state')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4">
                                        <div class="saf-inpt-box">
                                            <input type="text" name="city" id="city" placeholder="Enter here"
                                                value="{{ old('city', $user->city) }}">
                                            <label for="">City</label>
                                            @error('city')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="edt-upload">
                                            <h5>Upload profile picture</h5>
                                            <label for="" class="upld-mn">
                                                <input type="file" name="profile_picture" id="profile_picture_input"
                                                    accept=".jpg, .jpeg, .png">
                                                <span>
                                                    Upload profile Picture
                                                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M21.0527 15.3496V19.3496C21.0527 19.88 20.842 20.3887 20.4669 20.7638C20.0919 21.1389 19.5832 21.3496 19.0527 21.3496H5.05273C4.5223 21.3496 4.01359 21.1389 3.63852 20.7638C3.26345 20.3887 3.05273 19.88 3.05273 19.3496V15.3496"
                                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M17.0527 8.34961L12.0527 3.34961L7.05273 8.34961"
                                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M12.0527 3.34961V15.3496" stroke="white"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                            </label>
                                            @error('profile_picture')
                                                <div class="text-danger mt-2">{{ $message }}</div>
                                            @enderror
                                            <div class="upldd-img">
                                                <em> <img id="preview_image"
                                                        src="{{ $user->profile_picture ? asset('uploads/profile_pictures/' . $user->profile_picture) : asset('images/dash-who.png') }}"
                                                        alt="Profile Picture Preview"
                                                        style="max-width: 150px; border-radius: 10px;"></em>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="das-edt-ppr-ftr">
                                    <button class=" sign-btn mx-0 sv-cont">Save Changes <img
                                            src="images/arrow-viewDeals.png" alt=""></button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
    $(document).ready(function () {
        $("#edit-profile-form").validate({
            rules: {
                fname: {
                    required: true
                },
                mname: {
                    required: false // middle name can be empty
                },
                lname: {
                    required: true
                },
                email: {
                    required: true,
                    email: true,
                    remote: {
                        url: "{{ route('front.email.check') }}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            user_id: "{{ $user->id }}"
                        }
                    }
                },
                phone_number: {
                    required: true
                },
                dob: {
                    required: true,
                    date: true
                },
                gender: {
                    required: true
                },
                country: {
                    required: true
                },
                state: {
                    required: true
                },
                city: {
                    required: true
                }
            },
            messages: {
                fname: "First name is required",
                lname: "Last name is required",
                email: {
                    required: "Email is required",
                    email: "Enter a valid email",
                    remote: "This email is already taken"
                },
                phone_number: "Phone number is required",
                dob: "Date of birth is required",
                gender: "Please select your gender",
                country: "Country is required",
                state: "State is required",
                city: "City is required"
            },
            errorElement: "div",
            errorPlacement: function (error, element) {
                error.addClass("text-danger");
                // Find the closest wrapper div for correct placement
                if (element.closest(".saf-inpt-box").length) {
                    error.appendTo(element.closest(".saf-inpt-box"));
                } else {
                    error.insertAfter(element);
                }
            }
        });
    });
</script>



<script>
    document.getElementById('profile_picture_input').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('preview_image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                preview.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<script>
    flatpickr("#datepicker1", {
        dateFormat: "Y-m-d", // e.g., 11 December 2002
        maxDate: "today"
    });
</script>
@include('safurns-html.html.include.footer')