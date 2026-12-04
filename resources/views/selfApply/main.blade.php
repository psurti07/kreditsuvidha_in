@extends('layouts.selfapply')
@push('css')
{{-- write or link your css file and styles tag here --}}
<link href="{{ asset('front/css/custom.css') }}" rel="stylesheet" type="text/css" />
<style>
    .resend-otp-div a.disabled {
        pointer-events: none;
        cursor: not-allowed;
    }

    .bank-crousel {
        display: block !important;
    }

    .radio:checked {
        background: #0e5281;
        border-color: #0e5281;
    }

    .testimonials-carousel .owl-item img {
        width: 100% !important;
    }

    @media screen and (max-width: 767px) {
        .hero-section {
            padding-top: 10px !important;
        }
    }

    .input-group-text {

        border: none;
        background-color: #F6F9FF !important;
        border: 1px solid #E1E8EE !important;
        line-height: 1.3;
        border-radius: 12px !important;
        width: 58px;
        height: 58px;
        justify-content: center;
    }

    .request-form .form-control:focus {
        background-color: #f5f6f8;
        border-color: #f5f6f8;
        border: none;
    }

    @media screen and (max-width:991px) {
        .input-group-text {
            padding: 1.06rem 1.06rem;
        }
    }

    @media screen and (min-width:992px) and (max-width:1199px) {
        .input-group-text {
            padding: 1rem 1rem;
            margin-top: 1px;
        }
    }
</style>
@endpush
@section('content')
<section id="hero-201" class="hero-section-wrap bg--blue-500 bg--scroll position-relative py-60">
    <div class="container">
        <div class="row d-flex align-items-start">
            <div class="col-12 col-md-12 col-lg-6 mb-lg-0 mb-3 order-lg-1 order-2">

                <div class="me-md-4 me-0">
                    <div class="cbox-1 ico-10 mb-3 d-inline-block rounded-pill py-1 px-2 title-top-wrap bg-white">
                        <div class="cbox-1-ico rounded-pill d-flex">
                            <span
                                class="bg--yellow-300 rounded-pill bg-badge d-flex align-items-center justify-content-center me-2 text-dark s-12 w-700 title-top text-uppercase">Fast</span><span class="text-dark s-12 lh-lg w-700">Instant approvals · Minimal paperwork
                        </div>
                    </div>
                    <h2 class="s-45 w-700 color--white">Business loans up <br> to <span class="text-dark title-text">₹1,00,000</span> <br>in minutes</h2>


                    <p class="s-16 color--white mb-20">Experience a seamless loan application process with instant approvals, minimal paperwork, and competitive rates.</p>
                    <div class="column-right content-section-main mb-0 gx-5">

                        <div class="loan-feature-wrapper">

                            <div class="cbox-1 ico-10 title-top-wrap">
                                <div class="d-flex align-items-center">
                                    <span class="flaticon-check end-0 color--green-500"></span>

                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--grey fa-xs lh-lg">
                                            100% Secure
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="cbox-1 ico-10 title-top-wrap">
                                <div class="d-flex align-items-center">
                                    <span class="flaticon-check end-0 color--green-500"></span>

                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--grey fa-xs lh-lg">
                                            5 Min Approval
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="cbox-1 ico-10 title-top-wrap">
                                <div class="d-flex align-items-center">
                                    <span class="flaticon-check end-0 color--green-500"></span>

                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--grey fa-xs lh-lg">
                                            5,000+ Happy Clients
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 col-lg-6 order-lg-2 order-12 mb-lg-0 mb-3">
                <div id="hero-8-form" class="border border-primary r-30 bg-white card-right">
                    <h4 class="s-20 w-800 mb-1 color--snow">Check your personal loan offer</h4>
                    <p class="s-16 mt-0">Complete your details to see available lending options.</p>

                    <form method="post" action="{{ route('self.apply.send.otp') }}"
                        class="request-form save-form-1 needs-validation" novalidate>

                        <input type="hidden" name="loan_type" id="personalloan" value="1" class="radio" checked>
                        <input type="hidden" name="acc_type" value="1" id="acc_type">
                        <input type="hidden" name="user_type" value="1" id="user_type">
                        <div class="row g-2">
                            <div class="bg--blue-300 p-3 r-14 border">
                                <div class="col-md-12">
                                    <div class="range">
                                        <div class="range__value form-group-range">
                                            <div class="form-group-range flex-column">
                                                <p class="mb-0 text-grey mt-0">Loan amount you need</p>

                                                <span class="text-black"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="range">
                                        <div class="form-group range__slider">
                                            <input type="range" step="10000">
                                            <input type="hidden" id="loanAmount" value="" name="loan_amount">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between required-price">
                                        <p class="text-uppercase mb-0 mt-2 s-10">₹50,000</p>
                                        <p class="text-uppercase mb-0 mt-2 s-10">₹10,00,000</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="input-group mt-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text me-2 r-12 border border-light text-black w-700"
                                            id="basic-addon1">+91</span>
                                    </div>
                                    <input type="text" name="mobile" id="mobile"
                                        class="numeric-input form-control name" placeholder="Enter Your Mobile*"
                                        autocomplete="off" required maxlength="10" minlength="10"
                                        inputmode="numeric">
                                </div>
                                @component('components.ajax-error', ['field' => 'mobile'])
                                @endcomponent
                            </div>

                        </div>

                        <p class="mb-0 s-14 text-start text-dark"><input type="checkbox" name="tandc"
                                id="tandc" class="custom-control-input mb-0 me-2" value="1" checked
                                required><small>I agree to the
                                <a href="{{ route('front.terms.conditions') }}" target="_blank"
                                    class="text-dark text-decoration-none">Terms of Use</a> and <a
                                    href="{{ route('front.privacy.policy') }}" class="text-dark text-decoration-none"
                                    target="_blank">Privacy Policy</a></small></p>
                        <p class="mb-0 s-14 text-start text-dark"><input type="checkbox" name="tandc"
                                id="tandc" class="custom-control-input mb-0 me-2" value="1" checked
                                required><small>(Optional) I agree to receive offers by SMS, call and email.</small></p>

                        <div class="col-md-12 form-btn mt-3">
                            <button type="submit" id="checkmodal"
                                class="btn btn--theme hover--tra-black submit">Apply
                                Now <span class="fbox-ico ico-10"> <span
                                        class="flaticon-right-arrow  ico-20 ms-1"></span></span></button>
                        </div>
                        <div class="col-md-12"><span class="text-danger" id="usererrormsg"></span></div>
                        <p class="s-12 mb-0">Kreditsuvidha is not a lender. Offers, rates and approval are decided by
                            partner NBFCs.</p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="features-2" class="py-60 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">

                    <h2 class="s-28 mb-5 w-800">Flexible loans for <span class="color--blue-500">every chapter of life</span></h2>
                    <p class="s-16 color--grey mt-0">Check if you meet the basic requirements before applying.</p>
                </div>
            </div>
        </div>

        <div class="fbox-wrapper">
            <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-2">
                <div class="col">
                    <div class="bg-white border-grey  border r-18 p-4">
                        <div class="d-flex align-items-center mb-20">
                            <div class="process-card-header d-flex align-items-start justify-content-between">
                                <span class="process-check bg--blue-400">
                                    <i class="fas fa-user-alt color--blue-500"></i>
                                </span>
                            </div>
                            <h6 class="s-16 ms-2 mb-0">Salaried applicants</h6>
                        </div>
                        <div class="eligibility-details">

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Minimum Age
                                </div>
                                <div class="eligibility-value">
                                    21 Years
                                </div>
                            </div>

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Minimum Salary
                                </div>
                                <div class="eligibility-value">
                                    Rs. 15,000/month
                                </div>
                            </div>

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Job Stability
                                </div>
                                <div class="eligibility-value">
                                    1 Year
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="bg-white border-grey  border r-18 p-4">
                        <div class="d-flex align-items-center mb-20">
                            <div class="process-card-header d-flex align-items-start justify-content-between">
                                <span class="process-check bg--blue-400">
                                    <i class="fas fa-user-alt color--blue-500"></i>
                                </span>
                            </div>
                            <h6 class="s-16 ms-2 mb-0">Self-employed applicants</h6>
                        </div>
                        <div class="eligibility-details">

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Minimum Age
                                </div>
                                <div class="eligibility-value">
                                    21 Years
                                </div>
                            </div>

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Minimum Salary
                                </div>
                                <div class="eligibility-value">
                                    Rs. 15,000/month
                                </div>
                            </div>

                            <div class="eligibility-row">
                                <div class="eligibility-label">
                                    Job Stability
                                </div>
                                <div class="eligibility-value">
                                    1 Year
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features-3" class="py-60 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
           
                    <div class="section-title mb-40">

                        <h2 class="s-28 mb-5 w-800">Why thousands trust <span class="color--blue-500">KreditSuvidha</span></h2>
                        <p class="s-16 color--grey mt-0">Simplified loan applications with dedicated support.</p>
                    </div>
               
            </div>
        </div>
        <div class="fbox-wrapper">
            <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-4">
                <div class="col">
                    <div class="process-card process-blog h-100 bg-white border-grey  border r-18 p-4">
                        <div class="process-card-header d-flex align-items-start justify-content-between mb-20">

                            <span class="process-check bg--blue-400">
                                <i class="fas fa-mobile-alt color--blue-500"></i>
                            </span>

                        </div>
                        <h6 class="s-20">Instant Approvals</h6>
                        <p class="process-description text-dark s-14">
                            Get your loan approved in just 5 minutes with our AI-powered verification system.
                        </p>
                    </div>
                </div>

                <div class="col">
                    <div class="process-card process-blog h-100 bg-white border-grey  border r-18 p-4">
                        <div class="process-card-header d-flex align-items-start justify-content-between mb-20">
                            <span class="process-check bg--blue-400">
                                <i class="fas fa-user-check color--blue-500"></i>
                            </span>

                        </div>
                        <h6 class="s-20">100% Secure</h6>
                        <p class="process-description text-dark s-14">
                            Bank-grade security and RBI-compliant processes keep your data safe.
                        </p>
                    </div>
                </div>

                <div class="col">
                    <div class="process-card process-blog h-100 bg-white border-grey  border r-18 p-4">
                        <div class="process-card-header d-flex align-items-start justify-content-between mb-20">
                            <span class="process-check bg--blue-400">
                                <i class="fas fa-play color--blue-500"></i>
                            </span>

                        </div>
                        <h6 class="s-20">Flexible Repayment</h6>
                        <p class="process-description text-dark s-14">
                            Choose EMI plans that fit your budget. No hidden charges, complete transparency.
                        </p>
                    </div>
                </div>

                <div class="col">
                    <div class="process-card process-blog h-100 bg-white border-grey  border r-18 p-4">
                        <div class="process-card-header d-flex align-items-start justify-content-between mb-20">
                            <span class="process-check bg--blue-400">
                                <i class="fas fa-user-shield color--blue-500"></i>
                            </span>

                        </div>
                        <h6 class="s-20">24/7 Availability</h6>
                        <p class="process-description text-dark s-14">
                            Apply anytime, anywhere. Our platform is always ready for you.
                        </p>
                    </div>
                </div>


            </div>
        </div>
    </div>
</section>

<section class="ks-loan-steps py-60 bg--blue-400">
    <div class="ks-steps-container">

         <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
           
                    <div class="section-title mb-40">

                        <h2 class="s-28 mb-5 w-800">Six steps to<span class="color--blue-500">your money</span></h2>
                        <p class="s-16 color--grey mt-0">From mobile number to approval in one smooth flow.</p>
                    </div>
               
            </div>
        </div>

        <!-- Steps Grid -->
        <div class="ks-steps-grid">

            <!-- Step 1 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-blue">
                    1
                </div>

                <div class="ks-step-content">
                    <h3>Enter mobile</h3>
                    <p>Verify instantly</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-dark">
                    2
                </div>

                <div class="ks-step-content">
                    <h3>Share details</h3>
                    <p>Basic info only</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-blue">
                    3
                </div>

                <div class="ks-step-content">
                    <h3>Get offers</h3>
                    <p>Matched to your profile</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-dark">
                    4
                </div>

                <div class="ks-step-content">
                    <h3>Receive funds</h3>
                    <p>Quick disbursal</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-blue">
                    5
                </div>

                <div class="ks-step-content">
                    <h3>Get offers</h3>
                    <p>Matched to your profile</p>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="ks-step-item">
                <div class="ks-step-number step-dark">
                    6
                </div>

                <div class="ks-step-content">
                    <h3>Receive funds</h3>
                    <p>Quick disbursal</p>
                </div>
            </div>

        </div>

    </div>
</section>

<section id="features-2" class="py-60 features-section division bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">

                    <h2 class="s-28 mb-5 w-800">Business Loan Document <span class="color--blue-500">Requirements</span></h2>
                    <p class="s-16 color--grey mt-0">Keep your essential documents ready before applying.</p>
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
                            <h6 class="s-16 mb-0 w-700 color--blue-400">Identity and address</h6>
                        </div>
                        <div class="column-right content-section-main">

                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">PAN card</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Aadhaar card</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Passport or voter ID (optional)</p>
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
                            <h6 class="s-16 mb-0 w-700 color--blue-400">Income and banking</h6>
                        </div>
                        <div class="column-right content-section-main">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">3 to 6 months of bank statements</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Salary slips, or last 2 years of ITR</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-1 mb-2">
                            <div class="cbox-1 ico-10 mb-2">
                                <div class="d-flex">
                                    <span class="flaticon-check end-0 color--blue-300"> </span>
                                    <div class="cbox-1-txt ms-2 text-start">
                                        <p class="my-0 color--dark s-14">Business proof for self-employed</p>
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

<section class="ks-comparison-section bg--blue-400 py-60">
    <div class="ks-comparison-container">
        <div class="container">
    <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <h2 class="s-28 mb-5 w-800">Going alone vs <span class="color--blue-500">with KreditSuvidha</span></h2>
                    <p class="s-16 color--grey mt-0">Explore a more guided approach to personal loans with KreditSuvidha.</p>
                </div>
            </div>
        </div>

        <div class="ks-comparison-table">
            <div class="ks-comparison-header">
                <div class="ks-comparison-cell ks-header-left">
                    Searching alone
                </div>
                <div class="ks-comparison-cell ks-header-right">
                    With KreditSuvidha
                </div>
            </div>
            <div class="ks-comparison-row">
                <div class="ks-comparison-cell ks-comparison-left">
                    <span class="ks-cross-icon">&times;</span>
                    <span>Check lenders one by one</span>
                </div>
                <div class="ks-comparison-cell ks-comparison-right">
                    <span class="ks-check-icon">&#10003;</span>
                    <span>Trusted NBFC partners in one place</span>
                </div>
            </div>
            <div class="ks-comparison-row">
                <div class="ks-comparison-cell ks-comparison-left">
                    <span class="ks-cross-icon">&times;</span>
                    <span>Unsure which documents to keep</span>
                </div>
                <div class="ks-comparison-cell ks-comparison-right">
                    <span class="ks-check-icon">&#10003;</span>
                    <span>Minimal paperwork</span>
                </div>
            </div>
            <div class="ks-comparison-row">
                <div class="ks-comparison-cell ks-comparison-left">
                    <span class="ks-cross-icon">&times;</span>
                    <span>Confusing terms &amp; hidden fees</span>
                </div>
                <div class="ks-comparison-cell ks-comparison-right">
                    <span class="ks-check-icon">&#10003;</span>
                    <span>Transparent EMI plans</span>
                </div>
            </div>
            <div class="ks-comparison-row">
                <div class="ks-comparison-cell ks-comparison-left">
                    <span class="ks-cross-icon">&times;</span>
                    <span>No one to ask</span>
                </div>
                <div class="ks-comparison-cell ks-comparison-right">
                    <span class="ks-check-icon">&#10003;</span>
                    <span>Advisors who guide you</span>
                </div>
            </div>
        </div>
        </div>
    
    </div>
</section>

<section id="faqs-3" class="py-60 faqs-section bg--blue-400">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-10">
                <div class="section-title mb-40">
                    <h2 class="s-28 mb-5 w-800">Questions, <span class="color--blue-500">answered</span></h2>
                    <p class="s-16 color--grey mt-0">Still unsure?</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 col-12 m-auto">
                <div class="accordion-wrapper">
                    <ul class="accordion">
                        <li class="accordion-item mb-3 border r-14">
                            <div class="accordion-thumb">
                                <h6 class="s-16 w-700">What documents are required to apply for a loan?</h6>
                            </div>
                            <div class="accordion-panel">
                                <div class="accordion-panel-item">
                                    <div class="faqs-2-answer">
                                        <p>No, Kreditsuvidha is a digital loan marketplace connecting applicants with
                                            partner NBFCs.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion-item mb-3 border r-14">
                            <div class="accordion-thumb">
                                <h6 class="s-16 w-700">Is my personal and financial data secure?</h6>
                            </div>
                            <div class="accordion-panel">
                                <div class="accordion-panel-item">
                                    <div class="faqs-2-answer">
                                        <p>Salaried and self-employed individuals may apply, subject to lender
                                            eligibility criteria.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion-item mb-3 border r-14">
                            <div class="accordion-thumb">
                                <h6 class="s-16 w-700">How long does loan disbursal take?</h6>
                            </div>
                            <div class="accordion-panel">
                                <div class="accordion-panel-item">
                                    <div class="faqs-2-answer">
                                        <p>Identity proof, address proof, PAN card, and income proof may be required as
                                            per lender policies.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion-item mb-3 border r-14">
                            <div class="accordion-thumb">
                                <h6 class="s-16 w-700">Is there any fee for checking my loan eligibility?</h6>
                            </div>
                            <div class="accordion-panel">
                                <div class="accordion-panel-item">
                                    <div class="faqs-2-answer">
                                        <p>Processing timelines depend on documentation, verification, and lender
                                            policies.</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion-item mb-0 border r-14">
                            <div class="accordion-thumb">
                                <h6 class="s-16 w-700">Can I prepay my loan early?</h6>
                            </div>
                            <div class="accordion-panel">
                                <div class="accordion-panel-item">
                                    <div class="faqs-2-answer">
                                        <p>The impact depends on the type of credit enquiry conducted by the lending
                                            partner.</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


<section id="newsletter-1" class="newsletter-section pt-0 pb-80 bg--blue-400 py-60">
    <div class="newsletter-overlay">
        <div class="container">
            <div class="newsletter-wrap bg--blue-500 r-32">
                <div class="row d-flex align-items-center row-cols-1 row-cols-lg-1 py-70 p-5">
                    <div class="col">
                        <div class="newsletter-txt text-center">
                            <h4 class="s-34 w-700 color--white">Take the Next Step Towards <br> Your Business Loan</h4>
                            <p class="color--grey">Explore loan options based on your eligibility.</p>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-btn mt-3">
                            <button type="submit" id="checkmodal"
                                class="btn btn--theme hover--tra-black submit m-auto ">Check Loan Options <span
                                    class="fbox-ico ico-10"> <span
                                        class="flaticon-right-arrow  ico-20 ms-1"></span></span></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-20 shape--06 bg--blue-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <div class="form-holder">
                    <div class="contact-form-notice">
                        <p class="s-14">
                            <strong>Important Note : </strong> We ask our customers to make payments ONLY on our website
                            kreditsuvidha.in and NOT through any other source, directly or indirectly.
                        </p>
                        <p class="s-14">
                            <strong>Disclaimer : </strong> kreditsuvidha Private Limited is not a lender or financial
                            institution. We do not provide loans or make credit decisions. All loan approvals, interest
                            rates, fees, and disbursal are handled by third-party lenders/NBFCs. We do not guarantee
                            loan approval, disbursal, or specific loan terms. The amount paid is only for the service
                            charge. We are not lenders and do not guarantee any loan approval. Loan approval,
                            disbursement/sanction is entirely dependent on NBFC criteria.
                        </p>
                        <p class="s-14">
                            <strong>PRE-APPLICATION NOTE : </strong>Users are advised to read our terms and conditions
                            and policies before proceeding/applying/registration.
                        </p>
                        <p class="s-14">
                            <strong>Registered Office Address:</strong> {{ env('COMPANY_ADDRESS') }} <br /> Mobile:
                            {{ env('COMPANY_MOBILE') }} | Email: {{ env('INFO_EMAIL') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- otp modal -->

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content p-30 border-radius-10">
            <form action="{{ route('self.apply.verify.otp') }}" method="post"
                class="request-form save-form-2 needs-validation" novalidate>
                <div class="modal-body">
                    <div class="row">
                        <h6 class="s-26 w-600 mb-5">Verify your mobile</h6>
                        <p class="s-16 mb-3">We've sent a 4 digit OTP to
                            <span class="text-success w-600">+91 <span class="text-success w-600"
                                    id="mobileNumber"></span>
                                <a href="javascript:;" class="edit-phoneNumber" title="Edit Phone number">
                                    <svg width="40px" height="18px" viewBox="0 0 24.00 24.00" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" stroke="#949494">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0" />
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"
                                            stroke="#CCCCCC" stroke-width="0.43200000000000005" />
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M15.4998 5.50067L18.3282 8.3291M13 21H21M3 21.0004L3.04745 20.6683C3.21536 19.4929 3.29932 18.9052 3.49029 18.3565C3.65975 17.8697 3.89124 17.4067 4.17906 16.979C4.50341 16.497 4.92319 16.0772 5.76274 15.2377L17.4107 3.58969C18.1918 2.80865 19.4581 2.80864 20.2392 3.58969C21.0202 4.37074 21.0202 5.63707 20.2392 6.41812L8.37744 18.2798C7.61579 19.0415 7.23497 19.4223 6.8012 19.7252C6.41618 19.994 6.00093 20.2167 5.56398 20.3887C5.07171 20.5824 4.54375 20.6889 3.48793 20.902L3 21.0004Z"
                                                stroke="#949494" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </g>
                                    </svg>
                                </a>
                            </span>
                        </p>
                        <div class="otp-form text-start">
                            <label for="firstname" class="position-static p-0 w-500 mb-2">Enter
                                OTP</label>
                            <div class="otp-container">
                                <input type="text" class="otp-input" pattern="\d" maxlength="1"
                                    inputmode="numeric">
                                <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled
                                    inputmode="numeric">
                                <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled
                                    inputmode="numeric">
                                <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled
                                    inputmode="numeric">
                                {{-- <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                                    <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled> --}}
                            </div>
                        </div>
                        <span class="mt-2 s-12 text-success" id="msg">
                            <input type="hidden" id="verificationCode" name="otp" readonly>
                            <input type="hidden" id="acc_type" name="acc_type" readonly value="1">
                            <input class="form-check-input" value="1" type="hidden" id="flexCheckDefault1"
                                checked name="allow_sms" />
                            <input class="form-check-input" value="1" type="hidden" id="flexCheckDefault"
                                checked name="accept_tnc" />
                            <span class="text-danger f-w-400" id="invalidOtp" style="font-size:14px"></span>
                            @component('components.ajax-error', ['field' => 'otp'])
                            @endcomponent
                    </div>
                    <div class="row color--black resend-otp-div">
                        <div class="col-lg-6">
                            <p class="s-12 mt-0">Didn’t receive the code? <a href="javascript:;" id="resendOtp"
                                    class="text-success">Resend OTP</a>&nbsp;<span id="timer"
                                    class="text-success">(00:15)</span></p>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group form-floating">
                                <div class="d-flex align-items-center justify-content-end">
                                    <div class="color--theme">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="title-text color--theme bg-transparent">
                                        <p class="fw-bold mb-0 ms-1 mt-0 color--theme s-14">Encrypted</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <button type="submit" id="otpBtn"
                    class="btn btn--theme hover--theme submit mt-3 w-100 rounded-pill">Verify OTP <span
                        class="fbox-ico ico-10"> <span
                            class="flaticon-right-arrow  ico-20 ms-1"></span></span></button>
            </form>
        </div>
    </div>
</div>
<!-- <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content p-30 border-radius-10">
                    <form action="{{ route('self.apply.verify.otp') }}" method="post"
                        class="request-form save-form-2 needs-validation" novalidate>
                        <div class="modal-body">
                            <div class="row">
                                <p class="s-24">OTP Verification</p>
                                <p class="s-16">Enter the 4 digit OTP received on your mobile <br />
                                    <span class="text-success w-600">+91 <span class="text-success w-600"
                                            id="mobileNumber"></span>
                                        <a href="javascript:;" class="edit-phoneNumber" title="Edit Phone number">
                                            <svg width="40px" height="18px" viewBox="0 0 24.00 24.00" fill="none"
                                                xmlns="http://www.w3.org/2000/svg" stroke="#949494">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0" />
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"
                                                    stroke="#CCCCCC" stroke-width="0.43200000000000005" />
                                                <g id="SVGRepo_iconCarrier">
                                                    <path
                                                        d="M15.4998 5.50067L18.3282 8.3291M13 21H21M3 21.0004L3.04745 20.6683C3.21536 19.4929 3.29932 18.9052 3.49029 18.3565C3.65975 17.8697 3.89124 17.4067 4.17906 16.979C4.50341 16.497 4.92319 16.0772 5.76274 15.2377L17.4107 3.58969C18.1918 2.80865 19.4581 2.80864 20.2392 3.58969C21.0202 4.37074 21.0202 5.63707 20.2392 6.41812L8.37744 18.2798C7.61579 19.0415 7.23497 19.4223 6.8012 19.7252C6.41618 19.994 6.00093 20.2167 5.56398 20.3887C5.07171 20.5824 4.54375 20.6889 3.48793 20.902L3 21.0004Z"
                                                        stroke="#949494" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </g>
                                            </svg>
                                        </a>
                                    </span>
                                </p>
                                <div class="otp-form">
                                    <div class="otp-container">
                                        <input type="text" class="otp-input" pattern="\d" maxlength="1">
                                        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                                        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                                        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                                    </div>
                                </div>
                                <span class="mt-2 s-12 text-success" id="msg">
                                    <input type="hidden" id="verificationCode" name="otp" readonly>
                                    <input class="form-check-input" value="1" type="hidden" id="flexCheckDefault1" checked
                                        name="allow_sms" />
                                    <input class="form-check-input" value="1" type="hidden" id="flexCheckDefault" checked
                                        name="accept_tnc" />
                                    <span class="text-danger f-w-400" id="invalidOtp" style="font-size:14px"></span>
                                    @component('components.ajax-error', ['field' => 'otp'])
    @endcomponent
                            </div>
                            <div class="row color--black resend-otp-div">
                                <p class="s-12">Didn’t receive the code? <a href="javascript:;" id="resendOtp"
                                        class="text-success">Resend OTP</a>&nbsp;<span id="timer"
                                        class="text-success">(00:15)</span></p>
                            </div>
                        </div>
                        <button type="submit" id="otpBtn" class="btn btn--theme hover--tra-black submit mt-3">Verify OTP</button>
                    </form>
                </div>
            </div>
        </div> -->
@endsection
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const personalLoan = document.getElementById("personalloan");
        const businessLoan = document.getElementById("businessloan");

        const userTypeSelect = document.getElementById("user_type");
        const options = userTypeSelect.querySelectorAll("option");

        function toggleUserTypeOptions() {
            let type = "personal";
            if (businessLoan && businessLoan.checked) type = "business";

            // Show/Hide options based on loan type
            options.forEach(option => {
                if (option.dataset.loan === type) {
                    option.style.display = "block";
                } else {
                    option.style.display = "none";
                }
            });

            // If current selected option is hidden, select first visible one
            const selectedOption = userTypeSelect.options[userTypeSelect.selectedIndex];
            if (selectedOption.style.display === "none") {
                const firstVisible = [...options].find(opt => opt.style.display !== "none");
                if (firstVisible) userTypeSelect.value = firstVisible.value;
            }
        }

        // Run on load
        toggleUserTypeOptions();

        // Run on change
        if (personalLoan) personalLoan.addEventListener("change", toggleUserTypeOptions);
        if (businessLoan) businessLoan.addEventListener("change", toggleUserTypeOptions);
    });
</script>

<script>
    const sendOtpUrl = @json(route('self.apply.send.otp'));
</script>
<!-- write or link your script file and script tag here -->
<script src="{{ asset('front/js/loanAgent.js') }}"></script>
<script>
    window.onscroll = function() {
        const btn = document.getElementById("goTopBtn");
        btn.style.display = (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) ? "block" :
            "none";
    };

    // Scroll to top smoothly
    function goToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>
@endpush