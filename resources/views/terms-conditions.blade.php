@extends('layouts.app')
@section('title', 'Terms and Conditions | User Agreement | AUM Securities')

@section('meta_description', 'Read AUM Securities’ Terms and Conditions outlining user rights, platform usage policies, and compliance obligations for investors and traders.')

@section('meta')
    <meta name="description" content="Read AUM Securities’ Terms and Conditions outlining user rights, platform usage policies, and compliance obligations for investors and traders.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
Terms & Conditions                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Terms & Conditions                    </h2>
</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Terms & Conditions</h1>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                
                <li><a class="{{ Route::currentRouteName() == 'policies_and_procedures' ? 'active' : '' }}" href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'terms_conditions' ? 'active' : '' }}" href="{{ route('terms_conditions') }}">Terms & Conditions</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_acceptance_policy' ? 'active' : '' }}" href="{{ route('client_acceptance_policy') }}">Client Acceptance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_code_modification_policy' ? 'active' : '' }}" href="{{ route('client_code_modification_policy') }}">Client Code Modification Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'inactive_trading_account_policy' ? 'active' : '' }}" href="{{ route('inactive_trading_account_policy') }}">Inactive Trading Account Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'sorm_policy' ? 'active' : '' }}" href="{{ route('sorm_policy') }}">SORM Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'pre_funded_policy' ? 'active' : '' }}" href="{{ route('pre_funded_policy') }}">Pre Funded Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'risk_management_policy' ? 'active' : '' }}" href="{{ route('risk_management_policy') }}">Risk Management Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'voluntary_freeze_policy' ? 'active' : '' }}" href="{{ route('voluntary_freeze_policy') }}">Voluntary Freeze Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'kyc_aml_policy' ? 'active' : '' }}" href="{{ route('kyc_aml_policy') }}">KYC AML Policy</a></li>
                
                <li><a class="{{ Route::currentRouteName() == 'refund_policy' ? 'active' : '' }}" href="{{ route('refund_policy') }}">Refund Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'aml.cmf' ? 'active' : '' }}" href="{{ route('aml.cmf') }}">AML & CFT Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'surveillance.policy' ? 'active' : '' }}" href="{{ route('surveillance.policy') }}">Surveillance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'good.till.cancelled' ? 'active' : '' }}" href="{{ route('good.till.cancelled') }}">Good till Cancelled Policy</a></li>
            </ul>
        </div>
    </section>
    
    <section class="knowledge-list-wrap">
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="open-account-info">
                <p>· The promotional offer is being managed by AUM Securities Pvt. Ltd. (ASPL)</p>
                <p>· This offer entitles you to trade with 0 brokerage charged across all segments for the first 3 months from the date of account opening.</p>
                <p>· All new accounts opened are eligible for Free AMC for the first 3 months from the date of account activation.</p>
                <p>· This offer can only be availed once per user.</p>
                <p>· Family account trades cannot be clubbed together for this offer.</p>
                <p>· This offer is not valid for staff accounts.</p>
                <p>· If the account is transferred to any branch/franchise/remisier after opening an online account, all the above-mentioned schemes and offers will not be applicable.</p>
                <p>· Brokerage will not exceed the SEBI prescribed limit.</p>
                <p>· Statutory Levies and Taxes will be levied to the clients as prescribed by the regulators.</p>
                <p>· ASPL reserves the right, in its absolute discretion, to change, alter or discontinue the offer and alter the terms and conditions from time to time with prior communication to the client via email.</p>
                <p>· In case of any dispute, the decision of ASPL management will be final and binding.</p>
                <p>· Investment in the securities market is subject to market risk. Please read all the related documents carefully before investing.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="knowledge-sidebar">
                <div class="adv-img">
                    <img src="{{asset('public/frontend/images/adv.png')}}" class="img-fluid" style="width:100%;">
                </div>
                <div class="sidebar-form-wrap">
                    <div class="banner-form">
                        <h3>Maximise Your Returns with <span>Zero Brokerage*</span></h3>
                        <h5>Get started</h5>
                        <form action="{{ route('send_account_enquiry') }}" method="post">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-lg-12 col-md-12 col-sm-12 left-column">
                                    <div class="left-content">
                                        <div class="form-group">
                                            <input type="text" placeholder="Mobile Number*" name="mobile_no" oninput="validate_mobile_number(this);" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="message-btn">
                                <button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An Account</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </section>
    
    <style>
        .custom-bullet 
        {
            list-style-type: none;
        }
        
        .custom-bullet::before 
        {
            content: "•";
            color: #116A9A;
            margin-right: 5px;
        }
    </style>
@endsection