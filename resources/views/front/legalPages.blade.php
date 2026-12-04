@extends('layouts.front')
@push('css')
<link href="{{ asset('front/css/custom.css') }}" rel="stylesheet" type="text/css" />
@endpush
@push('style-css')
@endpush
@section('content')
<section class="page-hero-section">
    <div class="page-hero-section-overlay bg--blue-400 bg--scroll">
        <div class="container">
            <div class="row align-items-center">
                <!-- <div class="col-md-12 text-center">
                    <div class="left-column">
                        <h2 class="s-28 mb-5"></h2>
                        <p class="s-16 mt-0"></p>
                    </div>
                </div> -->
                <div class="col-md-6 col-lg-6 mb-lg-0 mb-3 mt-md-0 mt-3">

                    <div class="me-md-4 me-0">
                     <div class="cbox-1 ico-10 mb-3 bg--blue-300 d-inline-block title-top-wrap rounded-pill p-2">
                            <div class="cbox-1-ico rounded-pill d-flex color--blue-500 s-10 bg-transparent">
                                <i class="fas fa-shield-alt me-3 fa-xs color--blue-500 lh-lg"></i><span>Legal
                            </div>
                        </div>
                        <h2 class="s-45 w-700">{{ $mainTitle }} </h2>


                        <p class="s-16 color--grey mb-20">{{ $subTitle }}</p>
                        <div class="column-right content-section-main mb-4 gx-5">

                            <div class="cbox-1 ico-10 mb-3 bg--blue-500 d-inline-block rounded-pill py-1 px-2 title-top-wrap">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--white"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--white fa-xs lh-lg">About 6 min read</p>
                                    </div>
                                </div>
                            </div>
                            <div class="cbox-1 ico-10 mb-3 bg--blue-500 d-inline-block rounded-pill py-1 px-2 title-top-wrap">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--white"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--white fa-xs lh-lg">14 sections</p>
                                    </div>
                                </div>
                            </div>
                            <div class="cbox-1 ico-10 mb-3 bg--blue-500 d-inline-block rounded-pill py-1 px-2 title-top-wrap">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--white"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--white fa-xs lh-lg">Applies to all users</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-12">
                    <div class="hero-7-img d-flex justify-content-center align-items-start mt-0">
                        <img src="{{ asset('front/images/home-img.png') }}" alt="kreditsuvidha" class="img-fluid p-0">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="privacy-page" class="py-60 division bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="border p-4 r-16 bg-white">
                    {!! $description !!}
                </div>
            </div>
        </div>
    </div>
</section>


 
@endsection
@push('script-src')
@endpush
@push('scripts')
@endpush