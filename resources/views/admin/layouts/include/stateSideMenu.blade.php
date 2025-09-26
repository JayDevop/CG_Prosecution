<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="#" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="100">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="#" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="50">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="100">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>
    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('admin.dashboardState') }}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-widgets">Dashboard</span>
                    </a>
                </li>




                {{-- CM, State, Admin --}}
                @if (in_array(session('user_level_id'), [1, 2, 3]))
                    {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('admin.dashboardState') }}">
                       <i class="ri-home-2-fill"></i> <span data-key="t-widgets">Home</span>
                    </a>
                </li> --}}
                @endif

                {{-- State, Admin --}}
                @if (in_array(session('user_role_id'), [1, 2]))
                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('admin.report') }}">
                            <i class="ri-layout-grid-line"></i> <span data-key="t-widgets">Innovation List (old)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('admin.formOldEntry') }}">
                            <i class="ri-layout-grid-line"></i> <span data-key="t-widgets">Add Innovation (old)</span>
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="#utilityReports" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="utilityReports">
                            <i class="ri-honour-fill"></i> <span data-key="t-maps">Utility Reports</span>
                        </a>

                        <div class="collapse menu-dropdown" id="utilityReports">
                            <ul class="nav nav-sm flex-column">

                            </ul>
                        </div>
                    </li> --}}

                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('admin.reportCards') }}">
                            <i class="ri-layout-grid-line"></i> <span data-key="t-maps">Notice Board</span>
                        </a>
                    </li> --}}

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarFormUi" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarFormUi">
                            <i class="ri-notification-3-fill"></i> <span data-key="t-maps">Notice Board</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarFormUi">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.addNotification') }}">
                                        <i class="ri-notification-3-line"></i> <span data-key="t-widgets">Add New</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.viewNotifications') }}">
                                        <i class="ri-notification-3-line"></i> <span data-key="t-widgets">View Notifications</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarEvents" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarEvents">
                            <i class="ri-calendar-event-fill"></i>
                            <span data-key="t-events">Events</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarEvents">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('event.eventCreate') }}">
                                        <i class="ri-add-box-line"></i>
                                        <span data-key="t-add-event">Add Event</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('event.eventList') }}">
                                        <i class="ri-list-unordered"></i>
                                        <span data-key="t-event-list">Event List</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="#" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="galleriesAndParkMenu">
                            <i class="ri-image-line"></i> <span data-key="t-maps">Galleries & Park</span>
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="#aboutUsMenu" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="aboutUsMenu">
                            <i class="ri-shield-user-line"></i> <span data-key="t-maps">About Us</span>
                        </a>

                        <div class="collapse menu-dropdown" id="aboutUsMenu">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.sliderList') }}">
                                        <i class="ri-image-line"></i> <span data-key="t-widgets">Upload Sliders</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.aboutUs') }}">
                                        <i class="ri-edit-line"></i> <span data-key="t-widgets">Edit About</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li> --}}
                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('gallery.list') }}">
                            <i class="ri-image-fill"></i> <span data-key="t-maps">Image Gallery</span>
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('admin.biodataList') }}">
                            <i class="ri-shield-user-line"></i> <span data-key="t-maps">Who's who</span>
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarMapsUsers" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarMapsUsers">
                            <i class="ri-honour-fill"></i> <span data-key="t-maps">Page Manage</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarMapsUsers">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.aboutUs') }}">
                                        <i class="ri-shield-user-line"></i> <span data-key="t-widgets">About Us</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('showCMProfile') }}">
                                        <i class="ri-shield-user-line"></i> <span data-key="t-widgets">Who's who</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.sliderList') }}">
                                        <i class="ri-image-line"></i> <span data-key="t-widgets">Image Slider</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('gallery.list') }}">
                                        <i class="ri-image-fill"></i> <span data-key="t-maps">Image Gallery</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.videoGalleryList') }}">
                                        <i class="ri-video-line"></i> <span data-key="t-widgets">Video Gallery</span>
                                    </a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.rtiOfficerDetails') }}">
                                        <i class="ri-article-line"></i> <span data-key="t-widgets">Right To
                                            Information</span>
                                    </a>
                                </li> --}}
                                <li class="nav-item">
                                    <a class="nav-link menu-link"
                                        href="{{ route('contactUs', ['locale' => app()->getLocale()]) }}">
                                        <i class="ri-add-box-line"></i> <span data-key="t-widgets">Contact Us</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.ticketPriceList') }}">
                                        <i class="ri-ticket-line"></i> <span data-key="t-widgets">Edit Ticket</span>
                                    </a>
                                </li>

                                {{-- <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.directorMessageList') }}">
                                        <i class="ri-message-3-line"></i> <span data-key="t-widgets">Director's Message</span>
                                    </a>
                                </li> --}}
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#sidebarMapsUsers1" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarMapsUsers1">
                            <i class="ri-honour-fill"></i> <span data-key="t-maps">Uploads</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarMapsUsers1">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="{{ route('admin.rtiOfficerDetails') }}">
                                        <i class="ri-shield-user-line"></i> <span data-key="t-widgets">Report
                                            Upload</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link menu-link" href="#">
                                        <i class="ri-image-line"></i> <span data-key="t-widgets">Orgniztion
                                            Chart</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
