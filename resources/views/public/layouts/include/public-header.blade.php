 <style>
    body.hi .tgmenu__nav-left-contact {
    font-size: 30px; /* bigger font for Hindi */
}
 </style>
 <header>
     <div class="tg-header__top">
         <div class="container custom-container">
             <div class="row align-items-center">
                 <div class="col-lg-3 col-md-3">
                     <div class="tg-header__top-info">
                         <ul class="list-wrap">
                             <li>cgprosecution.cg@gov.in</li>
                         </ul>
                     </div>
                 </div>
                 <div class="col-lg-9 col-md-9 top-acc">

                     <div class="tg-header__top-info">
                         <ul class="list-wrap">
                             <li><i class="fa-solid fa-forward-step"></i>{{ __('content.skip_to_main_content') }}</li>

                         </ul>
                     </div>

                     <div class="h5_nh_header-top-user">
                         <a href="#"><span>A-</span></a>
                         <a href="#"><span>A</span></a>
                         <a href="#"><span>A+</span></a>
                     </div>

                     <ul class="list-wrap lang">
                         <li><a href="{{ url()->current() }}?locale=en">Eng</a></li>
                         <li>/</li>
                         <li><a href="{{ url()->current() }}?locale=hi">हिन्दी</a></li>
                     </ul>
                     <a href="{{ url('auth/login') }}" class="smal-btn">{{ __('content.login') }}
                        <i class="fa-solid fa-right-to-bracket"></i></a>
                 </div>
             </div>
         </div>
     </div>
     <div id="header-fixed-height"></div>
     <div id="sticky-header" class="tg-header__area tg-header__area-seven">
         <div class="container custom-container">
             <div class="tgmenu__wrap">
                 <nav class="tgmenu__nav">
                     <div class="tgmenu__nav-left">
                         <div class="logo">
                             <a href="{{ url('/') }}"><img src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo"></a>
                         </div>
                         <div class="tgmenu__nav-left-contact">
                             <a href="{{ url('/') }}">{{ __('content.website_dept') }}</a>
                             <span>{{ __('content.website_dept_sub') }}</span>
                         </div>
                     </div>

                     <div class="tgmenu__action tgmenu__action-seven">
                         <div class="minister-box">

                             @foreach ($cm_governor_pic as $person)
                                 <div class="poli">
                                     <div class="img-b">
                                         <img src="{{ route('gallery.show', $person->cm_image) }}"
                                             alt="{{ $person->name }}">
                                     </div>

                                     <div class="txt-b">
                                         <h4>{{ $person->name }}</h4>
                                         <h6>{{ $person->designation_display }}</h6>
                                     </div>
                                 </div>
                             @endforeach


                         </div>
                         <div class="mobile-nav-toggler"><i class="tg-flaticon-menu"></i></div>
                 </nav>
             </div>
         </div>
         <div class="menu-bar">
             <div class="container-fluid">
                 <div class="row">
                     <div class="col-lg-12">



                         <div class="tgmenu__navbar-wrap tgmenu__main-menu d-none d-lg-flex">
                             <ul class="navigation">

                                 <li><a href="#">{{ __('content.home') }}</a></li>

                                 <li class="menu-item-has-children">
                                     <a href="#">{{ __('content.about_us') }}</a>
                                     <ul class="sub-menu">
                                         <li><a
                                                 href="{{ route('public.historyConstitution') }}">{{ __('content.history_constitution') }}</a>
                                         </li>
                                         <li><a href="#">{{ __('content.organization_chart') }}</a></li>
                                         <li class="menu-item-has-children">
                                             <a href="#">{{ __('content.organizational_setup') }}</a>
                                             <ul class="sub-menu">
                                                 <li><a href="#">{{ __('content.setup') }}</a></li>
                                                 <li><a href="#">{{ __('content.pay_scale') }}</a></li>
                                             </ul>
                                         </li>
                                         <li><a href="#">{{ __('content.aims_objectives') }}</a></li>
                                     </ul>
                                 </li>

                                 <li class="menu-item-has-children">
                                     <a href="#">{{ __('content.notice_board') }}</a>
                                     <ul class="sub-menu">
                                         <li><a href="#">{{ __('content.latest_news') }}</a></li>
                                         <li class="menu-item-has-children">
                                             <a href="#">{{ __('content.recruitment') }}</a>
                                             <ul class="sub-menu">
                                                 <li><a href="#">{{ __('content.recruitment_rules') }}</a></li>
                                                 <li><a href="#">{{ __('content.appointment_orders') }}</a></li>
                                                 <li><a href="#">{{ __('content.training_program') }}</a></li>
                                             </ul>
                                         </li>
                                         <li><a href="#">{{ __('content.acr_channel') }}</a></li>
                                         <li><a href="#">{{ __('content.gradation_list') }}</a></li>
                                         <li class="menu-item-has-children">
                                             <a href="#">{{ __('content.letters_orders') }}</a>
                                             <ul class="sub-menu">
                                                 <li><a href="#">{{ __('content.law') }}</a></li>
                                                 <li><a href="#">{{ __('content.leave') }}</a></li>
                                                 <li><a href="#">{{ __('content.departmental_enquiry') }}</a>
                                                 </li>
                                                 <li><a href="#">{{ __('content.others') }}</a></li>
                                                 <li><a href="#">{{ __('content.writ') }}</a></li>
                                             </ul>
                                         </li>
                                         <li class="menu-item-has-children">
                                             <a href="#">{{ __('content.act_case_law') }}</a>
                                             <ul class="sub-menu">
                                                 <li><a href="#">{{ __('content.acts_rules') }}</a></li>
                                                 <li><a href="#">{{ __('content.case_law') }}</a></li>
                                             </ul>
                                         </li>
                                     </ul>
                                 </li>

                                 <li><a href="#">{{ __('content.photo_gallery') }}</a></li>

                                 <li class="menu-item-has-children">
                                     <a href="#">{{ __('content.rti') }}</a>
                                     <ul class="sub-menu">
                                         <li><a href="#">{{ __('content.rti_details') }}</a></li>
                                         <li><a href="#">{{ __('content.officer_details') }}</a></li>
                                     </ul>
                                 </li>

                                 <li><a href="#">{{ __('content.contact_us') }}</a></li>
                             </ul>
                         </div>


                     </div>
                 </div>
             </div>
         </div>
     </div>


     <!-- Mobile Menu  -->
     <div class="tgmobile__menu">
         <nav class="tgmobile__menu-box">
             <div class="close-btn"><i class="tg-flaticon-close-1"></i></div>
             <div class="nav-logo">
                 <a href="index.html"><img src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo"></a>
             </div>

             <div class="tgmobile__menu-outer">

             </div>
         </nav>
     </div>
     <div class="tgmobile__menu-backdrop"></div>
     <!-- End Mobile Menu -->

 </header>
