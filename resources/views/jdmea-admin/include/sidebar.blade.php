<div class="content">
    <div class="container">
        <!--Main left panel-->
        <div class="vd_navbar vd_nav-width vd_navbar-tabs-menu vd_navbar-left">

            <div class="navbar-menu clearfix">
                <!--Open all menu-->
                <div class="vd_panel-menu hidden-xs">
                    <span data-original-title="Expand All" data-toggle="tooltip" data-placement="bottom"
                        data-action="expand-all" class="menu"
                        data-intro="<strong>Expand Button</strong><br/>To expand all menu on left navigation menu."
                        data-step=4>
                        <i class="fa fa-sort-amount-asc"></i>
                    </span>
                </div>
                <h3 class="menu-title hide-nav-medium hide-nav-small"></h3>

                <!--left panel menu-->
                <div class="vd_menu">
                    <ul>
                        <li><a href="{{ url('/admin') }}" class=""> <span class="menu-icon"><i class="fa fa-area-chart"
                                        aria-hidden="true"></i></span><span class="menu-text">Dashboard</span></a></li>

                        <li><a href="{{ route('deals_view') }}" class=""> <span class="menu-icon"><i
                                        class="fa fa-area-chart" aria-hidden="true"></i></span><span
                                    class="menu-text">Deal Management</span></a></li>

                        <li><a href="{{ route('deals.completed') }}" class=""> <span class="menu-icon"><i
                                        class="fa fa-area-chart" aria-hidden="true"></i></span><span
                                    class="menu-text">Manage Completed Deals</span></a></li>

                        <li><a href="{{ route('payment.history') }}" class=""> <span class="menu-icon"><i
                                        class="fa fa-area-chart" aria-hidden="true"></i></span><span
                                    class="menu-text">Transactions</span></a></li>
                        {{-- <li><a href="manage-subadmin.html" class=""> <span class="menu-icon"><i
                                        class="fa fa-user-plus" aria-hidden="true"></i></span><span
                                    class="menu-text">Manage
                                    Sub-Admin</span></a></li>
                        <li><a href="manage-sales-employee.html" class=""> <span class="menu-icon"><i
                                        class="fa fa-briefcase" aria-hidden="true"></i></span><span
                                    class="menu-text">Manage Sales Employee</span></a>
                        </li>
                        <li><a href="manage-car-make.html" class=""> <span class="menu-icon"><i class="fa fa-truck"
                                        aria-hidden="true"></i></span><span class="menu-text">Manage Car Make</span></a>
                        </li>
                        <li><a href="manage-car-model.html" class=""> <span class="menu-icon"><i class="fa fa-truck"
                                        aria-hidden="true"></i></span><span class="menu-text">Manage Car
                                    Model</span></a></li>
                        <li><a href="manage-cars.html" class=""> <span class="menu-icon"><i class="fa fa-car"
                                        aria-hidden="true"></i></span><span class="menu-text">Manage Cars</span></a>
                        </li>
                        <li><a href="manage-enquiry.html" class=""> <span class="menu-icon"><i
                                        class="fa fa-question-circle" aria-hidden="true"></i></span><span
                                    class="menu-text">Manage Enquiry</span></a></li>
                        <li><a href="manage-orders.html" class=""> <span class="menu-icon"><i class="fa fa-cube"
                                        aria-hidden="true"></i></span><span class="menu-text">Manage Orders</span></a>
                        </li> --}}
                        <li><a href="{{ route('customers.index') }}" class=""> <span class="menu-icon"><i
                                        class="fa fa-users" aria-hidden="true"></i></span><span class="menu-text">Manage
                                    Customers</span></a></li>
                        <li> <a href="javascript:void(0);" class="" data-action="click-trigger"> <span
                                    class="menu-icon"><i class="fa fa-folder" aria-hidden="true"></i></span>
                                <span class="menu-text">Content Management</span> <span class="menu-badge"><span
                                        class="badge vd_bg-black-30"><i class="fa fa-angle-down"></i></span></span></a>
                            <div class="child-menu" data-action="click-target">
                                <ul>
                                    <li> <a href="{{ route('blog.index') }}"> <span class="menu-text">Manage
                                                Blogs</span>
                                        </a>
                                    </li>
                                    <li> <a href="content-management.html"> <span class="menu-text">Content Mangement
                                                System</span>
                                        </a> </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
                <!--left panel menu ends-->

            </div>
        </div>
        <!--Main left panel end-->