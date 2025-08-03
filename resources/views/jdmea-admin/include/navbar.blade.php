<body id="dashboard" class="full-layout nav-right-hide nav-right-start-hide nav-top-fixed responsive clearfix"
    data-active="dashboard" data-smooth-scrolling="1">

    <div class="vd_body">
        <!-- Header Start -->
        <header class="header-1" id="header">
            <div class="vd_top-menu-wrapper">
                <div class="container ">

                    <!--Header left-->
                    <div class="vd_top-nav vd_nav-width">
                        <div class="vd_panel-header">
                            <div class="logo"> <a href="{{ url('/admin') }}"><img alt=""
                                        src="{{asset('safurns-html/html/images/logo.png')}}"></a>
                            </div>
                            <div class="vd_panel-menu  hidden-sm hidden-xs"
                                data-intro="<strong>Minimize Left Navigation</strong><br/>Toggle navigation size to medium or small size. You can set both button or one button only. See full option at documentation."
                                data-step=1>
                                <span class="nav-medium-button menu" data-toggle="tooltip" data-placement="bottom"
                                    data-original-title="Medium Nav Toggle" data-action="nav-left-medium"> <i
                                        class="fa fa-bars"></i>
                                </span>
                                <span class="nav-small-button menu" data-toggle="tooltip" data-placement="bottom"
                                    data-original-title="Small Nav Toggle" data-action="nav-left-small"> <i
                                        class="fa fa-ellipsis-v"></i>
                                </span>
                            </div>

                            <!--for mobile-->
                            <div class="vd_panel-menu left-pos visible-sm visible-xs">
                                <span class="menu" data-action="toggle-navbar-left"> <i
                                        class="fa fa-ellipsis-v"></i></span>
                            </div>

                            <!--for mobile-->
                            <div class="vd_panel-menu visible-sm visible-xs">
                                <span class="menu visible-xs" data-action="submenu"> <i class="fa fa-bars"></i></span>
                            </div>

                        </div>
                    </div>

                    <!--Header right-->
                    <div class="vd_container">
                        <div class="row">
                            <div class="col-sm-7 col-xs-12 right_position_add">

                                <div class="vd_mega-menu-wrapper">
                                    <div class="vd_mega-menu pull-right">
                                        <ul class="mega-ul">

                                            <!--Notification Dropdown-->
                                            <li id="top-menu-3" class="one-icon mega-li">
                                                <a href="index.php" class="mega-link" data-action="click-trigger">
                                                    <span class="mega-icon"><i class="fa fa-bell"
                                                            aria-hidden="true"></i></span>
                                                    <span class="badge vd_bg-red">51</span>
                                                </a>
                                                <div class="vd_mega-menu-content  width-xs-3 width-sm-4  center-xs-3 left-sm"
                                                    data-action="click-target">
                                                    <div class="child-menu">
                                                        <div class="title"> Notifications</div>
                                                        <div class="content-list">
                                                            <div data-rel="scroll">
                                                                <ul class="list-wrapper pd-lr-10">
                                                                    <li>
                                                                        <a href="#">
                                                                            <div class="menu-icon vd_yellow"><i
                                                                                    class="fa fa-suitcase"></i></div>
                                                                            <div class="menu-text"> Someone has give you
                                                                                a
                                                                                surprise
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">12 Minutes
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                    </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_blue"><i
                                                                                    class=" fa fa-user"></i></div>
                                                                            <div class="menu-text"> Change your user
                                                                                profile
                                                                                details
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">1
                                                                                        Hour 20 Minutes Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_red"><i
                                                                                    class=" fa fa-cogs"></i></div>
                                                                            <div class="menu-text"> Your setting is
                                                                                updated
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">12 Days
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_green"><i
                                                                                    class=" fa fa-book"></i></div>
                                                                            <div class="menu-text"> Added new article
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">19 Days
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_green"><img alt=""
                                                                                    src="img/avatar.jpg"></div>
                                                                            <div class="menu-text"> Change Profile Pic
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">20 Days
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_red"><i
                                                                                    class=" fa fa-cogs"></i></div>
                                                                            <div class="menu-text"> Your setting is
                                                                                updated
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">12 Days
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                    <li> <a href="#">
                                                                            <div class="menu-icon vd_green"><i
                                                                                    class=" fa fa-book"></i></div>
                                                                            <div class="menu-text"> Added new article
                                                                                <div class="menu-info"><span
                                                                                        class="menu-date">19 Days
                                                                                        Ago</span>
                                                                                </div>
                                                                            </div>
                                                                        </a> </li>
                                                                </ul>
                                                            </div>
                                                            <div class="closing text-center" style=""> <a href="#">See
                                                                    All
                                                                    Notifications <i
                                                                        class="fa fa-angle-double-right"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>

                                            <!--User Dropdown-->
                                            <li id="top-menu-profile" class="profile mega-li">
                                                <a href="#" class="mega-link" data-action="click-trigger">
                                                    <span class="mega-image"> <img src="img/avatar.jpg" alt="" />
                                                    </span>
                                                    <span class="mega-name">{{ Auth::user()->name ?? 'Admin' }} <i
                                                            class="fa fa-caret-down fa-fw"></i>
                                                    </span>
                                                </a>
                                                <div class="vd_mega-menu-content  width-xs-2  left-xs left-sm"
                                                    data-action="click-target">
                                                    <div class="child-menu">
                                                        <div class="content-list content-menu">
                                                            <ul class="list-wrapper pd-lr-10">
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-user"></i>
                                                                        </div>
                                                                        <div class="menu-text">Email Setting</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-trophy"></i>
                                                                        </div>
                                                                        <div class="menu-text">Payment Setting</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">S3 Setting</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Products</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-user"></i>
                                                                        </div>
                                                                        <div class="menu-text">Add User</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-trophy"></i>
                                                                        </div>
                                                                        <div class="menu-text">Manage User</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Customers</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Incomplete</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">In Progress</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Archives</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Reports-1</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Reports-2</div>
                                                                    </a> </li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-envelope"></i>
                                                                        </div>
                                                                        <div class="menu-text">Reports-3</div>
                                                                    </a> </li>
                                                                <li class="line"></li>
                                                                <li> <a href="#">
                                                                        <div class="menu-icon"><i
                                                                                class=" fa fa-sign-out"></i>
                                                                        </div>
                                                                        <form action="{{ route('logout') }}"
                                                                            method="POST"> @csrf
                                                                            <div class="menu-text">
                                                                                <button type="submit"
                                                                                    class="btn btn-link">Sign
                                                                                    Out</button>
                                                                            </div>
                                                                        </form>
                                                                    </a> </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <!-- Header Ends -->