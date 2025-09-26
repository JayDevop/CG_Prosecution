@extends('public.layouts.publicLayout')

@section('styles')
    <style>

    </style>
@endsection

@section('content')
    <main class="main-area fix">
        <section class="slider__area-three">
            <div class="swiper-container fix slider-active-three">
                <div class="swiper-wrapper">
                    @foreach ($sliders as $slider)
                        <div class="swiper-slide slider__bg-four"
                            style="background-image: url('{{ route('file.show', $slider->filepath) }}');">
                        </div>
                    @endforeach
                </div>

                <div class="nav-box">
                    <div class="swiper-button-prev"><span class="icon fa-classic fa-solid fa-arrow-left"></span></div>
                    <div class="swiper-button-next"><span class="icon fa-classic fa-solid fa-arrow-right"></span></div>
                </div>
            </div>
        </section>


        <section class="marquee__area-three">
            <div class="slider__marquee clearfix marquee-wrap-two marquee-wrap-four">
                <div class="marq">
                    <div class="marq-1">
                        <p>{{ __('content.latest') }}</p>
                    </div>
                    <div class="marq-2">
                        <div class="marquee_mode marquee__group">
                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>Tender :</span> Tender for sale of unusable books as waste. Date
                                    20.06.2025</a>
                            </h6>
                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>News :</span> Advertisement of Civil Judge (Junior Division) Vacancy for Year
                                    2024 Advisor</a>
                            </h6>
                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>Orders :</span> Regarding cancellation of advertisement number 5803</a>
                            </h6>


                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>Recruitment Rule :</span> Tender for sale of unusable books as waste. Date
                                    20.06.2025</a>
                            </h6>
                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>Circular :</span> Advertisement of Civil Judge (Junior Division) Vacancy for
                                    Year 2024 Advisor</a>
                            </h6>
                            <h6 class="marquee__item marquee__item-two">
                                <a href="#"><img src="assets/img/icons/star.svg" alt="">
                                    <span>Orders:</span> Regarding cancellation of advertisement number 5803</a>
                            </h6>

                        </div>
                    </div>

                </div>


            </div>
        </section>

        <section class="content-box-1">
            <div class="container">
                <div class="row">

                    <div class="col-lg-7 col-md-12">
                        <div class="home-about">
                            <h1>{{ __('content.about_us') }}</h1>
                            {!! $about_us_short ?? '-' !!}
                            <a href="{{ route('public.aboutUsPage') }}" class="btn btn-sm btn-custom">
                                {{ __('content.read_more') }}
                            </a>
                        </div>
                    </div>


                    <div class="col-lg-5 col-md-12">
                        <div class="minister-box">

                            <div class="poli poli-cm">
                                <div class="img-b">
                                    <img src="assets/img/governor.jpg">
                                </div>

                                <div class="txt-b">
                                    <h4>Shri Ramen Deka</h4>
                                    <h6>Hon. Governor, C.G.</h6>
                                </div>
                            </div>

                            <div class="poli poli-cm">
                                <div class="img-b">
                                    <img src="assets/img/chief-minister.jpg">
                                </div>

                                <div class="txt-b">
                                    <h4>Shri Vishnu Deo Sai</h4>
                                    <h6>Hon. Chief Minister, C.G.</h6>
                                </div>
                            </div>

                            @foreach ($directorDetails as $data)
                                <div class="poli">
                                    <div class="img-b">
                                        <img src="{{ route('gallery.show', $data->image_path) }}"
                                            alt="{{ $data->fullname }}">
                                    </div>

                                    <div class="txt-b">
                                        <h4>{{ $data->fullname }}</h4>
                                        <h6>{{ $data->designation_display }}</h6>
                                    </div>
                                </div>
                            @endforeach
                            {{--
                            <div class="poli">
                                <div class="img-b">
                                    <img src="assets/img/Director.jpeg">
                                </div>

                                <div class="txt-b">
                                    <h4>Name</h4>
                                    <h6>Designation</h6>
                                </div>
                            </div> --}}
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="info-section">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3">

                        <div class="tender">
                            <div class="title-box">
                                <h3>{{ __('content.tenders') }}</h3>
                                <a href="{{ url('about-us') }}">{{ __('content.view_all') }}</a>
                            </div>

                            <div class="myWrapper">
                                <div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">

                        <div class="important">
                            <div class="title-box">
                                <h3>{{ __('content.rti') }}</h3>
                                <a href="#">{{ __('content.view_all') }}</a>
                            </div>

                            <div class="impLinks">
                                <div>
                                    <div class="notify">
                                        <a href="#">Annual Report</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Administrative Report</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Department Manual</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Recruitment Rules</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Authorised Priest / Padri (Christian Marriage)</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Administrative Report</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Department Manual</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Recruitment Rules</a>
                                    </div>

                                    <div class="notify">
                                        <a href="#">Authorised Priest / Padri (Christian Marriage)</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">

                        <div class="notification">
                            <div class="title-box">
                                <h3>{{ __('content.important_links') }}</h3>
                                <a href="#">{{ __('content.view_all') }}</a>
                            </div>

                            <div class="myWrapper">
                                <div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="col-lg-3">

                        <div class="notification" style="background: #ef9424">
                            <div class="title-box">
                                <h3>{{ __('content.notice_board') }}</h3>
                                <a href="#">{{ __('content.view_all') }}</a>
                            </div>

                            <div class="myWrapper">
                                <div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                    <div class="notify">
                                        <h6>2024</h6>
                                        <a>Establishment of Courts of District Judges, Civil Judge (Senior Division) and
                                            Civil Judge (Junior Division) in Civil District Dt. 30.07.2024</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>




                </div>
            </div>
        </section>

        <div class="brand__area">
            <div class="container">
                <div class="swiper-container brand-active fix">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="brand-item">
                                <img src="assets/img/logo/my-gov.webp" alt="img">
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="brand-item">
                                <img src="assets/img/logo/data-gov.webp" alt="img">
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="brand-item">
                                <img src="assets/img/logo/digital-india.webp" alt="img">
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="brand-item">
                                <img src="assets/img/logo/inc-ind.webp" alt="img">
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="brand-item">
                                <img src="assets/img/logo/india-gov.webp" alt="img">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('scripts')
    <script></script>
@endsection
