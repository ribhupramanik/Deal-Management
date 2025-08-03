<header id="page-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid p-0">
                <a class="navbar-brand nav-logo" href="{{ url('/') }}"><img
                        src="{{ asset('safurns-html/html/images/logo.png') }}" alt="logo"></a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse mb-menu" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('front.blogs.index') }}">Blogs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.deals') }}">Deals</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('front.payment.history')}}">Payment History</a>
                        </li>
                        {{-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Active deals <span class="deals-dwArw"><i class="fa fa-angle-down"
                                        aria-hidden="true"></i></span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="#">Domestic Deals</a></li>
                                <li><a class="dropdown-item" href="#">Export Deals</a></li>
                            </ul>
                        </li> --}}
                    </ul>
                    <!-- nav-btn -->
                    <div class="profile-drop-area position-relative ms-auto" style="z-index: 9;">
                        @if(Auth::guard('front')->check())
                                            <h4 class="prfl-show profdropid">
                                                <em><img src="{{ Auth::guard('front')->user()->profile_picture
                            ? asset('uploads/profile_pictures/' . Auth::guard('front')->user()->profile_picture)
                            : asset('images/dash-who.png') }}" alt=""></em>
                                                <text>Hi, {{ Auth::guard('front')->user()->fname }}</text>
                                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3.75 5.625L7.5 9.375L11.25 5.625" stroke="#011A41" stroke-width="1.3"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </h4>
                                            <ul class="profile-list-toggle profdroplist position-absolute compp" style="display: none;">
                                                <li>
                                                    <a href="{{ route('front.profile.edit', Auth::guard('front')->user()->id) }}">
                                                        Edit Profile
                                                    </a>
                                                </li>


                                                <li>
                                                    <a href="{{  route('front.my_deals') }}">
                                                        My Investments
                                                    </a>
                                                </li>

                                                <li>
                                                    <a href="{{ route('front.forgot_password.form') }}">Change your password</a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('front.logout') }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit"
                                                            style="border:none; background:none; padding:0; color:inherit;">
                                                            Logout
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                        @else
                            <!-- Show nothing or login/register link if needed -->
                            <a href="{{ route('front.login.view') }}" class="btn btn-outline-success nav-btn1">Login</a>
                        @endif
                    </div>

                </div>
            </div>
        </nav>
    </div>

    <!-- <div class="skewed-bg"></div> -->
</header>