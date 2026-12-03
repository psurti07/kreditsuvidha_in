@extends('layouts.front')
@push('css')
<link rel="stylesheet" href="{{ asset('front/calc/commoncalculator.css') }}">
<link rel="stylesheet" href="{{ asset('front/calc/emicalculator.css') }}">
<link rel="stylesheet" href="{{ asset('front/calc/calcstyle.css') }}">
<link rel="stylesheet" href="{{ asset('front/css/custom.css') }}">
@endpush
@push('style-css')
@endpush
@section('content')
<section id="hero-7" class="hero-section bg--blue-400 bg--scroll position-relative">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-md-6 col-lg-6 col-12">
                <div class="hero-7-txt text-start">
                    <div class="cbox-1 ico-10 mb-3 d-inline-block rounded-pill py-1 px-2 title-top-wrap bg-white">
                        <div class="cbox-1-ico rounded-pill d-flex">
                            <span
                                class="bg--yellow-300 rounded-pill bg-badge d-flex align-items-center justify-content-center me-2 text-dark s-12 w-700 title-top text-upperacase">New</span><span class="text-dark s-12 lh-lg w-700">Loans from 15+ NBFC partners
                        </div>
                    </div>

                    <h1 class="s-45 w-800">Aapke Sapno Ka Saathi, Aapka Apna <br> <span
                            class="color--blue-500 ks-yellow-underline ">KreditSuvidha</span></h1>
                    <p class="mb-20 color--black">Unlock smart tools and insights to manage your money, grow your savings and spend with confidence.</p>

                    <div>
                        <a href="{{ route('loan.agent.main') }}" class="btn r-04 btn--theme hover--tra-black last-link me-2 mb-lg-0 mb-3"> <span>Check your loan offer</span>


                        </a>
                        <a href="#" class="btn btn-white btn-sm">Calculate EMI</a>
                    </div>

                    <div class="statistic-5-wrapper mt-5">
                        <div class="row">
                            <div class="col-lg-10 ms-0 me-auto">
                                <div class="row row-cols-2 row-cols-md-3">
                                    <div class="col sec-1 staticts-1">
                                        <div id="sb-5-1" class="text-start mb-0">
                                            <div class="statistic-block">
                                                <div class="statistic-digit">
                                                    <h2 class="s-30 w-700 mb-5 color--black">
                                                        <span class="count-element">4000</span>+
                                                    </h2>
                                                </div>
                                                <div class="statistic-txt">
                                                    <h5 class="s-14 w-500 color--black">Happy Customer</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col sec-2 staticts-1">
                                        <div id="sb-5-3" class="text-start mb-0">
                                            <div class="statistic-block">
                                                <div class="statistic-digit">
                                                    <h2 class="s-30 w-700 mb-5 color--black">
                                                        <span class="count-element">3.5</span>Cr+
                                                    </h2>
                                                </div>
                                                <div class="statistic-txt">
                                                    <h5 class="s-14 w-500 color--black">Disbursal</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col sec-3 staticts-1">
                                        <div id="sb-5-2" class="text-start mb-0">
                                            <div class="statistic-block">
                                                <div class="statistic-digit">
                                                    <h2 class="s-30 w-700 mb-5 color--black">
                                                        <span class="count-element">8</span>+
                                                    </h2>
                                                </div>
                                                <div class="statistic-txt">
                                                    <h5 class="s-14 w-500 color--black">NBFC Partners</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-12">
                <div class="hero-7-img d-flex justify-content-center align-items-start mb-md-0 mb-15">
                    <img src="{{ asset('front/images/home-image.png') }}" alt="kreditsuvidha" class="img-fluid p-0">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Partners section start  -->
<section id="integrations-2" class="pt-40 pb-40 integrations-section bg--blue-500">
    <div class="container">

        @php
        $lists = nbfcsList();
        @endphp
        <div class="bank-crousel">
            <div class="row">
                <div class="col text-center">
                    <div class="owl-carousel brands-carousel-6 emi-carousel">
                        {!! $lists['carousel'] !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Our Partners section end  -->




<section class="py-80 ct-02 content-section division bg--blue-400" id="about">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="txt-block me-lg-4">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">About KreditSuvidha</span>
                        </div>
                    </div>
                    <h2 class="s-40 mb-5 w-800">Your Trusted Loan and Financial Consultation Partner in <span
                            class="color--blue-500 ks-yellow-underline">Surat</sapn>
                    </h2>
                    <p>KreditSuvidha is a loan facilitation and consultation partner based in Surat, Gujarat. We help salaried professionals, self-employed individuals and business owners find the right loan from our network of 15+ RBI-registered NBFCs.</p>
                    <p>Instead of visiting lender after lender, you share your details once. Our consultants compare eligibility, interest rates and tenure, then guide you to the offer that fits your budget.</p>
                    <a href="{{ route('loan.agent.main') }}" class="btn r-04 btn--theme hover--tra-black last-link"> <span>Talk to an expert</span>


                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="fbox-wrapper">
                    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-1">

                        <div class="col">
                            <div class="fbox-8 bg--yellow-100 fb-2 r-16 d-flex product-card">
                                <div class="fbox-ico ico-25">
                                    <div class="shape-ico color--theme bg--blue-400 p-10 pb-0 r-12 lh-1">
                                        <span class="flaticon-home"></span>
                                    </div>
                                </div>

                                <div class="fbox-txt ms-3">
                                    <h4 class="s-18 w-700">Vision</h4>
                                    <p>
                                        To empower financial dreams by making premium financial consultation accessible to all.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-2 mt-lg-0 mt-1">
                        <div class="col">
                            <div class="fbox-8 bg--yellow-100 fb-2 r-16 h-100 product-card  d-lg-block d-flex">
                                <div class="fbox-ico ico-25">
                                    <div class="shape-ico color--theme bg--blue-400 p-10 pb-0 r-12 lh-1">
                                        <span class="flaticon-file color--blue-500"></span>
                                    </div>
                                </div>

                                <div class="fbox-txt ms-lg-0 ms-3">
                                    <h4 class="s-18 w-700">Mission</h4>
                                    <p>
                                        We work hard every day to build products and services that meet our customers' real needs.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="fbox-8 bg--yellow-100 fb-2 r-16 h-100 product-card d-lg-block d-flex">
                                <div class="fbox-ico ico-25">
                                    <div class="shape-ico color--theme bg--blue-400 p-10 pb-0 r-12 lh-1">
                                        <span class="flaticon-download "></span>
                                    </div>
                                </div>

                                <div class="fbox-txt ms-lg-0 ms-3">
                                    <h4 class="s-18 w-700">Values </h4>
                                    <p>
                                        Transparency, integrity, and long-term trust guide every recommendation we make.
                                    </p>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
</section>


<section id="features-2" class="pt-0 pb-80 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">Loan types</span>
                        </div>
                    </div>
                    <h2 class="s-28 mb-5 w-800">Loan Options We Help You <span class="color--blue-500 ks-yellow-underline">Get</span></h2>
                    <p class="s-16 color--grey mt-0">Explore loan options for personal, business, and home financing needs.</p>
                </div>
            </div>
        </div>
        <div class="fbox-wrapper">
            <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-3">
                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Personal loan</h5>

                        <p class="process-description color--grey s-14">
                            Unsecured loans for medical needs, travel, weddings or debt consolidation. Quick approval, minimal documents and flexible tenures up to 5 years.
                        </p>
                        <a href="#" class="color--blue-500 w-700"> Apply for a personal loan</a>
                    </div>
                </div>

                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Business loan</h5>
                        <p class="process-description color--grey s-14">
                            Working capital, machinery and expansion funding for MSMEs, traders and textile businesses in Surat and Gujarat. GST-based options available.
                        </p>
                        <a href="#" class="color--blue-500 w-700"> Apply for a business loan</a>
                    </div>
                </div>

                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Home loan</h5>
                        <p class="process-description color--grey s-14">
                            Buy, build or renovate with competitive rates and long repayment periods. We help with eligibility checks and balance transfers.
                        </p>
                        <a href="#" class="color--blue-500 w-700"> Apply for a home loan</a>
                    </div>
                </div>
                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Loan against property</h5>
                        <p class="process-description color--grey s-14">
                            Unlock the value of your residential or commercial property at lower rates than unsecured credit, for business or personal goals.
                        </p>
                        <a href="#" class="color--blue-500 w-700">Check LAP eligibility</a>
                    </div>
                </div>
                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Vehicle loan</h5>
                        <p class="process-description color--grey s-14">
                            Finance a new or used car, two-wheeler or commercial vehicle with quick sanction and doorstep documentation support.
                        </p>
                        <a href="#" class="color--blue-500 w-700"> Get a vehicle loan</a>
                    </div>
                </div>
                <div class="col">
                    <div class="process-card h-100 bg-white border-light r-20 p-4 text-start">

                        <h5 class="w-700">Loan balance transfer</h5>
                        <p class="process-description color--grey s-14">
                            Move your existing loan to a lender with a lower rate and cut your total interest outgo. We compare before you switch.
                        </p>
                        <a href="#" class="color--blue-500 w-700"> Compare rates</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Intro section starts -->
<section id="products" class="pt-80  pb-0 features-section division bg--blue-500">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--yellow-500 ms-2">Our process</span>
                        </div>
                    </div>
                    <h2 class="s-28 mb-5 w-700 color--white">How Your Loan Application <span
                            class="color--blue-500">Works </span></h2>
                    <p class="s-16 color--white mt-0">Six clear steps from enquiry to money in your account.</p>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-6 align-items-center">
                <div class="loan-process-section">

                    <div class="loan-process-timeline">


                        <div class="loan-process-step active">

                            <div class="loan-step-number">
                                01
                            </div>

                            <div class="loan-step-content">
                                <h4>Share your requirement</h4>
                                <p>
                                    Tell us the loan type, amount and tenure you need.
                                </p>
                            </div>

                        </div>


                        <div class="loan-process-step">

                            <div class="loan-step-number">
                                02
                            </div>

                            <div class="loan-step-content">
                                <h4>Free consultation</h4>
                                <p>
                                    An expert reviews your income, credit score and goals.
                                </p>
                            </div>

                        </div>


                        <div class="loan-process-step">

                            <div class="loan-step-number">
                                03
                            </div>

                            <div class="loan-step-content">
                                <h4>Document submission</h4>
                                <p>
                                    Upload KYC and income proofs securely.
                                </p>
                            </div>

                        </div>


                        <div class="loan-process-step">

                            <div class="loan-step-number">
                                04
                            </div>

                            <div class="loan-step-content">
                                <h4>Bank Verification</h4>
                                <p>
                                    We verify your details securely with our banking partners.
                                </p>
                            </div>

                        </div>


                        <div class="loan-process-step">

                            <div class="loan-step-number">
                                05
                            </div>

                            <div class="loan-step-content">
                                <h4>Compare and choose</h4>
                                <p>
                                    Pick the offer with the best rate and terms.
                                </p>
                            </div>

                        </div>

                        <div class="loan-process-step">

                            <div class="loan-step-number">
                                06
                            </div>

                            <div class="loan-step-content">
                                <h4>Sanction and disbursal</h4>
                                <p>
                                    Sign digitally and receive funds in your bank account.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


            </div>
            <div class="col-12 col-lg-6 mt-lg-0 mt-4">
                <div class="img-block right-column text-center">
                    <img class="img-fluid light-theme-img"
                        src="{{ asset('front/images/mobile-img.png') }}" alt="feature-image">
                </div>
            </div>
        </div>
    </div>

</section>
<!-- Products Intro section ends -->


<!-- Quick and swift steps section starts -->
<section id="features-3" class="py-80 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-12 mb-lg-0 mb-3">
                <div class="h-100 bg-white border-light r-22 p-4">
                    <div class="section-title mb-20 text-start">
                        <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                            <div class="cbox-1-ico rounded-pill w-700"><i
                                    class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">Why choose us</span>
                            </div>
                        </div>

                        <h3 class="s-28 mb-5 w-800 color--blue-400">What Makes <span>KreditSuvidha</span> <br> Emerge as the <br>Best?</h3>
                        <p class="s-14 color--grey mt-0">At KreditSuvidha, we are defined by our commitment to:</p>
                    </div>
                    <div class="ik-mission-list">
                        <div class="fbox-ico mb-0">
                            <div class="shape-ico">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        <div class="fbox-txt">
                            <h4>Effective Collaboration With Top NBFCs</h4>
                        </div>
                    </div>

                    <div class="ik-mission-list">
                        <div class="fbox-ico mb-0">
                            <div class="shape-ico">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        <div class="fbox-txt">
                            <h4>Expert Financial Consultation</h4>
                        </div>
                    </div>

                    <div class="ik-mission-list">
                        <div class="fbox-ico mb-0">
                            <div class="shape-ico">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        <div class="fbox-txt">
                            <h4>Easy Application Process</h4>
                        </div>
                    </div>

                    <div class="ik-mission-list">
                        <div class="fbox-ico mb-0">
                            <div class="shape-ico">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        <div class="fbox-txt">
                            <h4>Impeccable Subscription Benefits</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-7 col-12">
                <div class="fbox-wrapper">
                    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-2">
                        <div class="col">
                            <div class="process-card process-blog h-100 bg-white border-light r-22 p-4">
                                <div class="process-card-header d-flex align-items-start justify-content-between mb-20">

                                    <h3 class="process-number display-4 w-800 lh-1"> 01</h3>
                                </div>
                                <h6 class="s-16">Trusted NBFC Network</h6>
                                <p class="process-description text-dark s-14">
                                    Enjoy highly customised loans and services made possible by our industry connections.
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="process-card process-blog h-100 bg-white border-light r-22 p-4">
                                <div class="process-card-header d-flex align-items-start justify-content-between mb-20">

                                    <h3 class="process-number display-4 w-800 lh-1"> 02</h3>
                                </div>
                                <h6 class="s-16">Consultation That Cares</h6>
                                <p class="process-description text-dark s-14">
                                    Get one-on-one guidance from certified financial experts, whenever you need it.
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="process-card process-blog h-100 bg-white border-light r-22 p-4">
                                <div class="process-card-header d-flex align-items-start justify-content-between mb-20">

                                    <h3 class="process-number display-4 w-800 lh-1"> 03</h3>
                                </div>
                                <h6 class="s-16">Client-First Approach</h6>
                                <p class="process-description text-dark s-14">
                                    Our team works as an extension of you — every recommendation is built around your goals.
                                </p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="process-card process-blog h-100 bg-white border-light r-22 p-4">
                                <div class="process-card-header d-flex align-items-start justify-content-between mb-20">

                                    <h3 class="process-number display-4 w-800 lh-1">04</h3>
                                </div>
                                <h6 class="s-16"> Client-First Approach</h6>
                                <p class="process-description text-dark s-14">
                                    Your application is processed digitally; everything happens online with zero paperwork.
                                </p>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Quick and swift steps section end -->
<!-- eligibility calculator starts -->
<section id="features-21" class="pt-0 pb-80 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">EMI Calculator</span>
                        </div>
                    </div>
                    <h2 class="s-28 mb-5 w-800">Plan your monthly <span class="color--blue-500 ks-yellow-underline">Repayment</span></h2>
                    <p class="s-16 color--grey mt-0">Calculate your indicative monthly EMI.</p>
                </div>
            </div>
        </div>
        <div class="p-30 bg--white-100 shadow border-grey-1 r-20">
            <div class="row">
                <div class="col-md-7 order-first order-md-2">
                    <div id="emicalculatorinnerformwrapper">
                        <form id="emicalculatorform" class="comment-form">
                            <div class="form-horizontal" id="emicalculatorinnerform">
                                <div class="row">
                                    <!-- Loan Amount slider section starts -->
                                    <div class="col-md-12">
                                        <div class="row form-group lamount flex-display align-items-center">
                                            <label class="col-6 control-label s-18 w-500" for="loanamount">Loan
                                                amount</label>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text color--purple-500">₹</span>
                                                        </div>
                                                        <input class="form-control custm-box w-400" id="loanamount"
                                                            name="loanamount" value="10,00,000" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loanamountslider"></div>
                                        <div id="loanamountsteps" class="steps">
                                            <span class="tick" style="left: 0%;">| <br>
                                                <span class="marker">50K</span>
                                            </span>
                                            <span class="tick d-none d-sm-block" style="left: 12.5%;">| <br>
                                                <span class="marker">10L</span>
                                            </span>
                                            <span class=tick style="left: 25%;">| <br>
                                                <span class=marker>20L</span>
                                            </span>
                                            <span class="tick d-none d-sm-block" style="left: 37.5%;">| <br>
                                                <span class="marker">30L</span>
                                            </span>
                                            <span class="tick" style="left: 50%;">| <br>
                                                <span class="marker">40L</span>
                                            </span>
                                            <span class="tick d-none d-sm-block" style="left: 62.5%;">| <br>
                                                <span class="marker">50L</span>
                                            </span>
                                            <span class="tick" style="left: 75%;">| <br>
                                                <span class="marker">60L</span>
                                            </span>
                                            <span class="tick d-none d-sm-block" style="left: 87.5%;">| <br>
                                                <span class="marker">70L</span>
                                            </span>
                                            <span class="tick" style="left: 100%;">| <br>
                                                <span class="marker">80L</span>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Loan Amount slider section ends -->
                                    <!-- Interest Rate slider section starts -->
                                    <div class="col-md-12 mt-100">
                                        <div class="row form-group lint flex-display align-items-center">
                                            <label class="col-6 s-18 w-500 control-label" for="loaninterest">Interest
                                                rate</label>
                                            <div class="col-6">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input class="form-control custm-box w-400" id="loaninterest"
                                                        name="loaninterest" value="10.5" type="text">
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loaninterestslider"></div>
                                        <div id="loanintereststeps" class="steps">
                                            <span class="tick" style="left: 0%;">| <br>
                                                <span class="marker">5</span>
                                            </span>
                                            <span class="tick" style="left: 16.67%;">| <br>
                                                <span class="marker">7.5</span>
                                            </span>
                                            <span class="tick" style="left: 33.34%;">| <br>
                                                <span class="marker">10</span>
                                            </span>
                                            <span class="tick" style="left: 50%;">| <br>
                                                <span class="marker">12.5</span>
                                            </span>
                                            <span class="tick" style="left: 66.67%;">| <br>
                                                <span class="marker">15</span>
                                            </span>
                                            <span class="tick" style="left: 83.34%;">| <br>
                                                <span class="marker">17.5</span>
                                            </span>
                                            <span class="tick" style="left: 100%;">| <br>
                                                <span class="marker">20</span>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Interest Rate slider section ends -->
                                    <!-- Loan Tenure slider section starts -->
                                    <div class="col-md-12 mt-100">
                                        <div class="row form-group lterm flex-display align-items-center">
                                            <label class="col-6 s-18 w-500 control-label" for="loanterm">Select EMI
                                                option</label>
                                            <div class="col-6">
                                                <div class="loantermwrapper">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend d-none">
                                                            <label class="s-14 input-group-text">
                                                                <input type="radio" class="mr-5"
                                                                    name="loantenure" id="loanyears"
                                                                    value="loanyears" tabindex="4"
                                                                    autocomplete="off"><span class="s-14">Yr</span>
                                                            </label>
                                                        </div>
                                                        <input class="form-control custm-box-2 w-400" id="loanterm"
                                                            name="loanterm" value="20" type="text">
                                                        <div class="input-group-prepend">
                                                            <label class="s-14 input-group-text months-input">
                                                                <input type="radio" class="mr-5 d-none"
                                                                    name="loantenure" id="loanmonths"
                                                                    value="loanmonths" tabindex="5"
                                                                    autocomplete="off" checked="checked">
                                                                <span class="s-14">Months</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loantermslider"></div>
                                        <div id="loantermsteps" class="steps">
                                            <span class="tick" style="left: 0%;">| <br>
                                                <span class="marker">0</span>
                                            </span>
                                            <span class="tick" style="left: 16.67%;">| <br>
                                                <span class="marker">5</span>
                                            </span>
                                            <span class="tick" style="left: 33.33%;">| <br>
                                                <span class="marker">10</span>
                                            </span>
                                            <span class="tick" style="left: 50%;">| <br>
                                                <span class="marker">15</span>
                                            </span>
                                            <span class="tick" style="left: 66.67%;">| <br>
                                                <span class="marker">20</span>
                                            </span>
                                            <span class="tick" style="left: 83.33%;">| <br>
                                                <span class="marker">25</span>
                                            </span>
                                            <span class="tick" style="left: 100%;">| <br>
                                                <span class="marker">30</span>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Loan Tenure slider section ends -->
                                </div>
                            </div>
                            <input id="loanproduct" name="loanproduct" value type="hidden">
                            <input id="loanstartdate" name="loanstartdate" value type="hidden">
                            <input id="loanyearformat" name="loanyearformat" value type="hidden">
                            <input id="loandata" name="loandata" value type="hidden">
                            <input id="calcversion" name="calcversion" value=4.0 type="hidden">
                        </form>
                        <div class="row gutter-left gutter-right d-none">
                            <div id="emipaymentsummary" class="col-sm-5 col-md-6 no-gutter-left no-gutter-right">
                                <div id="emiamount">
                                    <h4>Loan EMI</h4>
                                    <p>₹ <span>24,959</span>
                                    </p>
                                </div>
                                <div id="emitotalinterest">
                                    <h4>Total Interest Payable</h4>
                                    <p>₹ <span>34,90,279</span>
                                    </p>
                                </div>
                                <div id="emitotalamount" class="column-last">
                                    <h4>Total Payment <br>(Principal + Interest) </h4>
                                    <p>₹ <span>59,90,279</span>
                                    </p>
                                </div>
                            </div>
                            <div id="emipiechart"
                                class="d-none no-gutter-left no-gutter-right col-sm-7 col-md-6 highcharts-container">
                            </div>
                        </div>
                    </div>
                </div>
                {{-- display none graph and list of emi's start --}}
                <div id="emipaymentdetails" class="d-none">
                    <form class="gutter-left gutter-right form-horizontal">
                        <div class="row form-group" id="emipaymentscheduleheader">
                            <label class="col-md-4 col-lg-5 control-label" for="startmonthyear">Schedule showing EMI
                                payments starting from</label>
                            <div class="col-md-4 col-lg-3">
                                <div class="input-group">
                                    <input class="form-control" id="startmonthyear" name="startmonthyear" value
                                        type="text">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-3 form-group lyearformat">
                                <select class="form-control" tabindex="15" name="yearformat" id="yearformat">
                                    <option value="calendaryear" selected="selected">Calendar Year wise</option>
                                    <option value="financialyear">Financial Year wise</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div id="emibarchart" class="hidden-ts highcharts-container"></div>
                    <div id="emipaymenttable"></div>
                </div>
                {{-- display none graph and list of emi's end --}}
                <div class="col-md-5 order-last order-md-2 emi-details">
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="p-4 text-center border-bottom">
                                <h6 class="card-title mb-3">Your monthly instalment:</h6>
                                <h2 class="mb-0 text-center s-40 color--purple-500" id="emiamount">₹<span>888</span>
                                </h2>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted s-15">Total interest</span>
                                    <span id="emitotalinterest">₹<span>656</span></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted s-15">Principal amount</span>
                                    <span id="principalamount">₹<span>10,000</span></span>
                                </div>
                                <hr style="border:1px dashed grey">
                                <div class="d-flex justify-content-between mb-4">
                                    <span class="s-16">Total amount</span>
                                    <span id="emitotalamount">₹<span>10,000</span></span>
                                </div>
                                <a href="{{ route('self.apply.main') }}"
                                    class="btn btn--green-400 hover--tra-black w-100">Apply for loan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- eligibility calculator ends -->



<section id="features-2" class="pt-0 pb-80 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">Before you apply</span>
                        </div>
                    </div>
                    <h2 class="s-28 mb-5 w-800">Loan Eligibility & Required <span class="color--blue-500 ks-yellow-underline">Documents</span></h2>
                    <p class="s-16 color--grey mt-0">Know the eligibility criteria and required documents before applying.</p>
                </div>
            </div>
        </div>

        <div class="fbox-wrapper">
            <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-2">
                <div class="col">
                    <div class="h-100 bg-white border-grey  border r-18 p-4">
                        <div class="d-flex align-items-center mb-20">
                            <div class="process-card-header d-flex align-items-start justify-content-between">

                            </div>
                            <h6 class="s-16 mb-0 w-700 color--blue-400">Basic eligibility</h6>
                        </div>
                        <div class="column-right content-section-main">

                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Age 21 to 60 years</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Indian resident with stable income</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">CIBIL score of 700+ preferred</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-0">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Minimum 6 months in current job, or 2 years in business</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 bg-white border-grey  border r-18 p-4">
                        <div class="d-flex align-items-center mb-20">
                            <div class="process-card-header d-flex align-items-start justify-content-between">

                            </div>
                            <h6 class="s-16 mb-0 w-700 color--blue-400">Documents you will need</h6>
                        </div>
                        <div class="column-right content-section-main">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">PAN card and Aadhaar</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Last 3 to 6 months of bank statements</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Salary slips or last 2 years of ITR</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-0">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">GST returns and business proof, for business loans</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonioals section starts -->
<section id="reviews-1" class="pt-0 pb-80 reviews-section bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                        <div class="cbox-1-ico rounded-pill w-700"><i
                                class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">Testimonials</span>
                        </div>
                    </div>
                    <h2 class="s-28 mb-5 w-800">What Our Clients <span class="color--blue-500 ks-yellow-underline">Say</span></h2>
                    <p class="s-16 color--grey mt-0">Discover what our clients share about their experience with us.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 col-md-3">
                <div class="review-1 ik-rating-card">

                    <div class="ik-rating-content">

                        <h2 class="ik-rating-number">4.9</h2>

                        <div class="star-rating ik-rating-stars">
                            <span class="flaticon-star"></span>
                            <span class="flaticon-star"></span>
                            <span class="flaticon-star"></span>
                            <span class="flaticon-star"></span>
                            <span class="flaticon-star"></span>
                        </div>

                        <p class="ik-rating-label">Customer Reviews</p>

                    </div>

                </div>
            </div>
            <div class="col-lg-10 col-md-9
            ">
                <!-- Testimonials carousel start  -->
                @include('partials.front.testimonials')
                <!-- Testimonials carousel end  -->
            </div>
        </div>
    </div>
</section>
<!-- Testimonioals section ends -->

<!-- Contact Start -->

<section id="faqs-3" class="pt-0 pb-80 faqs-section bg--blue-400">
    <div class="container">
        <div class="faqs-3-questions">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-4 col-xl-4">
                    <div class="section-title mb-40 text-lg-start text-center">
                        <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                            <div class="cbox-1-ico rounded-pill w-700"><i
                                    class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">FAQ</span>
                            </div>
                        </div>
                        <h2 class="s-28 mb-5 w-800">Frequently Asked Questions About <span class="color--blue-500 ks-yellow-underline">Loans</span></h2>
                        <p class="s-16 color--grey mt-0">Got questions? Here are answers to what people ask most.</p>
                    </div>
                </div>
                <div class="col-12 col-lg-8 col-xl-8">
                    <div class="accordion-wrapper">
                        <ul class="accordion">
                            <li class="accordion-item mb-2 r-16 border">
                                <div class="accordion-thumb">
                                    <h6 class="s-16 w-500">What documents are required to apply for a loan?</h6>
                                </div>
                                <div class="accordion-panel">
                                    <div class="accordion-panel-item">
                                        <div class="faqs-2-answer">
                                            <p>Generally you need basic KYC (Aadhaar and PAN), income proof or bank statements, and address proof. The exact list depends on the lender and is shown during your application.</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion-item mb-2 r-16 border">
                                <div class="accordion-thumb">
                                    <h6 class="s-16 w-500">Is my personal and financial data secure?</h6>
                                </div>
                                <div class="accordion-panel">
                                    <div class="accordion-panel-item">
                                        <div class="faqs-2-answer">
                                            <p>The eligibility requirements for a personal loan are as follows:</p>
                                            <p><strong>For Salaried Professionals:</strong></p>
                                            <div class="ps-2">
                                                <p>&bull; Minimum Age: 21 Years </p>
                                                <p>&bull; Minimum Salary: Rs.15,000 Per Month (Should reflect in bank
                                                    statement) </p>
                                                <p>&bull; Minimum Job Duration: 1 Year</p>
                                            </div>
                                            <p><strong>For Self-Employed Individuals:</strong></p>
                                            <div class="ps-2">
                                                <p>&bull; Minimum Age: 21 Years</p>
                                                <p>&bull; Income Tax Return Of Minimum 1 Year</p>
                                                <p>&bull; Minimum Business Duration: 1 Year</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion-item mb-2 r-16 border">
                                <div class="accordion-thumb">
                                    <h6 class="s-16 w-500">How long does loan disbursal take?
                                    </h6>
                                </div>
                                <div class="accordion-panel">
                                    <div class="accordion-panel-item">
                                        <div class="faqs-2-answer">
                                            <p>The following are the general documents required when applying for a
                                                personal loan.</p>
                                            <p><strong>For Salaried:</strong></p>
                                            <div class="ps-2">
                                                <p>&bull; Aadhaar Card</p>
                                                <p>&bull; PAN Card</p>
                                                <p>&bull; Residence Proof: Rent agreement or Utility bills</p>
                                                <p>&bull; Bank Statement</p>
                                                <p>&bull; Income Proof: Salary Slips or Form 16</p>
                                            </div>
                                            <p><strong>For Self-Employed:</strong></p>
                                            <div class="ps-2">
                                                <p>&bull; Aadhaar Card</p>
                                                <p>&bull; PAN Card</p>
                                                <p>&bull; Residence Proof: Rent agreement or Utility bills</p>
                                                <p>&bull; Bank Statement</p>
                                                <p>&bull; Balance Sheet</p>
                                                <p>&bull; Income Computation</p>
                                                <p>&bull; Service Tax Registration, License, Registration Certificate
                                                </p>
                                                <p>&bull; Income Tax Returns</p>
                                            </div>
                                            <p>Based on your profile and the guidelines, the lender may request
                                                additional documents.</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion-item mb-2 r-16 border">
                                <div class="accordion-thumb">
                                    <h6 class="s-16 w-500">Is there any fee for checking my loan eligibility?</h6>
                                </div>
                                <div class="accordion-panel">
                                    <div class="accordion-panel-item">
                                        <div class="faqs-2-answer">
                                            <p>Yes, your credit score is an important factor in the loan application
                                                process. It is one of the most important factors lenders use to
                                                determine your creditworthiness.</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion-item mb-2 r-16 border">
                                <div class="accordion-thumb">
                                    <h6 class="s-16 w-500">Can I prepay my loan early?</h6>
                                </div>
                                <div class="accordion-panel">
                                    <div class="accordion-panel-item">
                                        <div class="faqs-2-answer">
                                            <p>To improve your chances, maintain a good credit score, have consistent
                                                income, and provide accurate documentation during the application
                                                process.</p>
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
</section>
<section id="contact" class="bg--blue-400 pb-80">
    <div class="contact-form-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-lg-10 m-auto">
                    <div class="section-title mb-40 text-center">
                        <div class="cbox-1 ico-10 mb-2 title-text-top d-inline-block py-1">
                            <div class="cbox-1-ico rounded-pill w-700"><i
                                    class="fas fa-circle fa-xs color--yellow-300 me-2"></i><span class="color--blue-500 ms-2">Drop us a message</span>
                            </div>
                        </div>
                        <h2 class="s-28 mb-5 w-800">We'd Love To <span class="color--blue-500 ks-yellow-underline">Help You</span></h2>
                        <p class="s-16 color--grey mt-0">Fill in your details and our team will get back to you shortly.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6 col-xl-5 form-right-main order-md-1 order-2">
                    <div class="contact-left p-4 h-100">
                        <div class="section-title mb-40 text-start">

                            <h2 class="s-28 mb-5 color--white">Get in touch </h2>
                            <p class="s-14 color--white mt-0">Our team responds within 24 hours.</p>
                        </div>
                        <div class="row gy-3 gx-3">
                            <div class="col-md-12 col-12">
                                <div class="contact-form-left">
                                    <div class="address-item mb-0">
                                        <div class="address-text bg-transparent">
                                            <h6 class="color--white">Location</h6>
                                            <p class="address-txt color--white">{{ env('COMPANY_ADDRESS') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="contact-form-left">
                                    <div class="address-item mb-0">
                                        <div class="address-text bg-transparent">
                                            <h6 class="color--white"> Call us </h6>
                                            <p class="address-txt color--white"><a
                                                    href="tel:{{ str_ireplace(' ', '', env('COMPANY_MOBILE')) }}">{{ env('COMPANY_MOBILE') }}</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="contact-form-left">
                                    <div class="address-item mb-0">
                                        <div class="address-text bg-transparent">
                                            <h6 class="color--white"> Email </h6>
                                            <p class="address-txt color--white"><a
                                                    href="mailto:{{ str_ireplace(' ', '', env('COMPANY_SUPPORT_MAIL')) }}">{{ env('COMPANY_SUPPORT_MAIL') }}</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-6 col-xl-7 m-auto contact-form-right  order-lg-2 order-1">
                    <div class="h-100 p-4 bg--white-100 form-right-main">
                        <div class="card-body">

                            <form method="post" action="{{ route('front.contact.us.store') }}"
                                class="contact-form career-form" enctype="multipart/form-data">
                                <div class="row gx-2 gy-2">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group form-floating">
                                            <label for="firstname" class="position-static p-0 w-500 color--black s-14">Full
                                                Name *</label>
                                            <input id="form_name" name="fullname" type="text"
                                                class="form-control name mb-0 py-0 r-12" placeholder="">
                                        </div>
                                        @component('components.ajax-error', ['field' => 'fullname'])
                                        @endcomponent
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group form-floating">
                                            <label for="form_mobile"
                                                class="position-static p-0 w-500 color--black s-14">Mobile *</label>
                                            <input id="form_mobile" type="text" name="mobile"
                                                class="numeric-input mb-0 py-0 r-12 form-control mobile" placeholder=""
                                                minlength="10" maxlength="10" inputmode="numeric">
                                        </div>
                                        @component('components.ajax-error', ['field' => 'mobile'])
                                        @endcomponent
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group form-floating">
                                            <label for="form_email"
                                                class="position-static p-0 w-500 color--black s-14">Email *</label>
                                            <input id="form_email" type="email" name="email"
                                                class="mb-0 py-0 r-12 form-control email" placeholder="">
                                        </div>
                                        @component('components.ajax-error', ['field' => 'email'])
                                        @endcomponent
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group form-floating">
                                            <label for="form_subject"
                                                class="position-static p-0 w-500 color--black s-14">Subject *</label>
                                            <input id="form_subject" type="text" name="subject"
                                                class="mb-0 py-0 r-12 form-control subject" placeholder="">
                                        </div>
                                        @component('components.ajax-error', ['field' => 'subject'])
                                        @endcomponent
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group form-floating">
                                            <label for="form_message"
                                                class="position-static p-0 w-500 color--black s-14">Message *</label>
                                            <textarea id="form_message" name="desc" class="mb-0 pt-3 r-12 form-control message" placeholder=""
                                                style="height: 150px"></textarea>
                                        </div>
                                        @component('components.ajax-error', ['field' => 'desc'])
                                        @endcomponent
                                    </div>
                                    <div class="col-12 text-start">
                                        <!-- <button type="submit" class="s-14 btn btn--green-400 hover--tra-black submit"
                                            id="submit-btn"></button> -->

                                        <!-- <button type="submit" class="custom-btn me-2">
                                                    <span class="custom-btn-text text-black">Submit Request</span>

                                                    <span class="custom-btn-icon">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </span>
                                                </button> -->
                                        <button type="submit" class="c btn r-04 btn--theme hover--tra-black last-link submit" id="submit-btn">
                                            <span class="custom-btn-text color--white">Submit Request</span>


                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Contact End -->




{{-- Wlecome message modal show here --}}
@if ($msg->status == 1)
<div class="modal fade myModal" id="exampleModalCenter" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row p-3">
                    <p>{!! $msg->content ?? 'N/A' !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('script-src')
<script type="text/javascript" src="{{ asset('front/calc/calccore.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('front/calc/mouse.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('front/calc/slider.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('front/calc/commoncalculator.js') }}"></script>
<script type="text/javascript" src="{{ asset('front/calc/emicalculator.js') }}"></script>
@endpush

@push('scripts')
<script src="{{ asset('front/js/home.js') }}" type="text/javascript"></script>
@if ($msg->status == 1)
<script>
    $(document).ready(function() {
        setTimeout(function() {
            $(".myModal:not(.auto-off)").modal("show");
        }, 3600);
    })
</script>
@endif

<script>
    const routes = {
        'selfapply': "{{ route('self.apply.send.otp') }}",
    };

    document.addEventListener('DOMContentLoaded', () => {
        const faqs = document.querySelectorAll('#faq-container li');
        const loadMoreButton = document.getElementById('load-more-faq');
        const viewLessButton = document.getElementById('view-less-faq');
        let visibleCount = 5; // Number of FAQs initially shown
        const batchSize = 5; // Number of FAQs to show on each click

        // Initial setup: Show the first 7 FAQs
        faqs.forEach((faq, index) => {
            if (index >= visibleCount) {
                faq.style.display = 'none';
            }
        });

        // Event listener for Load More button
        loadMoreButton.addEventListener('click', () => {
            const hiddenFaqs = Array.from(faqs).filter(faq => faq.style.display === 'none');
            for (let i = 0; i < batchSize && i < hiddenFaqs.length; i++) {
                hiddenFaqs[i].style.display = 'list-item';
            }

            // Show the "View Less" button once more items are displayed
            if (hiddenFaqs.length > 0) {
                viewLessButton.style.display = 'inline-block';
            }

            // Hide the "Load More" button if no more FAQs to show
            if (hiddenFaqs.length <= batchSize) {
                loadMoreButton.style.display = 'none';
            }
        });

        // Event listener for View Less button
        viewLessButton.addEventListener('click', () => {
            faqs.forEach((faq, index) => {
                if (index >= visibleCount) {
                    faq.style.display = 'none';
                }
            });

            // Reset button visibility
            loadMoreButton.style.display = 'inline-block';
            viewLessButton.style.display = 'none';
        });
    });

    $(document).ready(function() {
        $(".contact-form").submit(function(e) {
            let status = document.activeElement.innerHTML;
            e.preventDefault();
            if (status) {
                $('.ajax-error').html('');
                let data = new FormData(this);
                $.ajax({
                    url: $(this).attr("action"),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'POST',
                    data: data,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $("#submit-btn").html(
                            '<span class="spinner-border spinner-border-sm"></span> Submit Request '
                        )
                        $("#submit-btn").attr('disabled', true);
                    },
                    success: function(result) {
                        $(this).attr("disabled", false);
                        if (result.type === 'SUCCESS') {
                            toastr.success(result.message);
                            setTimeout(function() {
                                location.reload();
                            }, 3000);
                        } else {
                            toastr.error(result.message);
                            $('#submit-btn').html('Submit Request');
                            $('#submit-btn').attr('disabled', false);
                        }
                    },
                    error: function(error) {
                        $(this).attr("disabled", false);
                        let errors = error.responseJSON.errors,
                            errorsHtml = '';
                        $.each(errors, function(key, value) {
                            errorsHtml = '<strong>' + value[0] + '</strong>';
                            $('.' + key).html(errorsHtml);
                        });
                        $('#submit-btn').html('Submit Request');
                        $('#submit-btn').attr('disabled', false);
                    }
                });
            }
        });
    });
</script>
@endpush