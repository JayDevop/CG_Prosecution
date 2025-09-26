@extends('public.layouts.publicLayout')

@section('styles')
    <style>

    </style>
@endsection

@section('content')
   <!-- main-area -->
    <main class="main-area fix">


        <!-- breadcrumb-area -->
        <section class="breadcrumb__area">
            <div class="breadcrumb__bg " style="background-image: url(assets/img/slider/slide-2.jpg);"></div>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb__content">
                            <h2 class="title">{{ __('content.about_us') }}</h2>
                            <nav class="breadcrumb">
                                <span property="itemListElement" typeof="ListItem">
                                    <a href="{{ url('/') }}">{{ __('content.home') }}</a>
                                </span>
                                <span class="breadcrumb-separator"><i class="fas fa-angle-right"></i></span>
                                <span property="itemListElement" typeof="ListItem">{{ __('content.about_us') }}</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <section class="inner-page-main-pd">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                         {!! $intro ?? '-' !!}
                    </div>
                </div>
            </div>
        </section>





    </main>
    <!-- main-area-end -->
@endsection
@section('scripts')
    <script></script>
@endsection
