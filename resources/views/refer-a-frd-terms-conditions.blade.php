@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                Terms & Conditions (For Refer a Friend)
               </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>                Terms & Conditions (For Refer a Friend)
                    </h2>
</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                
                <li><a class="{{ Route::currentRouteName() == 'policies_and_procedures' ? 'active' : '' }}" href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'terms_conditions' ? 'active' : '' }}" href="{{ route('terms_conditions') }}">Terms & Conditions</a></li>
                <li><a class="{{ Route::currentRouteName() == 'refer_a_frd_terms_conditions' ? 'active' : '' }}" href="{{ route('refer_a_frd_terms_conditions') }}">Refer a Friend Terms & Conditions</a></li>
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

        <!-- Terms & Conditions Section -->
<div class="terms-conditions mt-4">
    <h3 style="font-size: 22px; font-weight: 700; margin-bottom: 15px; color: #333;">
    </h3>

    <h4 style="font-size: 18px; font-weight: 600; margin-top: 20px; margin-bottom: 10px;">
        Referral Program – Terms & Conditions
    </h4>
    <p>By participating in the AUM Securities “Refer & Earn” Program, you agree to the following terms and conditions:</p>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">Eligibility</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">The referral program is open to all registered AUM Securities clients with an active trading/demat account.</p></li>
        <li><p class="custom-bullet">Referees (friends/family you refer) must be new customers who do not have an existing or previously closed account with AUM Securities.</p></li>
    </ul>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">Referral Reward</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">For each successful account opening using your referral link/code, you will receive a reward of <strong>250 points</strong> credited to your account.</p></li>
        <li><p class="custom-bullet">An account is considered “successful” only after full KYC verification and activation.</p></li>
    </ul>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">Earnings on Trades (Optional)</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">Referrers may earn <strong>10% of brokerage</strong> generated by their referrals for a lifetime, subject to the chosen sharing plan.</p></li>
        <li><p class="custom-bullet">This earning is valid only as long as both accounts remain active and compliant.</p></li>
    </ul>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">Reward Credit &amp; Payout</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">Referral rewards will be credited within 30 working days after successful account activation.</p></li>
        <li><p class="custom-bullet">AUM Securities reserves the right to adjust, withhold, or reverse rewards in case of fraudulent, duplicate, or invalid referrals.</p></li>
    </ul>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">Limitations</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">Self-referrals are strictly prohibited.</p></li>
        <li><p class="custom-bullet">The program cannot be combined with any other promotional offer unless explicitly stated.</p></li>
        <li><p class="custom-bullet">AUM Securities reserves the right to set a cap on the maximum referral rewards per client, if necessary.</p></li>
    </ul>

    <h5 style="font-size: 16px; font-weight: 600; margin-top: 15px;">General Conditions</h5>
    <ul style="list-style: none; padding-left: 0; color: #555;">
        <li><p class="custom-bullet">AUM Securities reserves the right to amend, modify, or terminate the referral program at any time without prior notice.</p></li>
        <li><p class="custom-bullet">Any disputes are subject to the jurisdiction of applicable courts as per company policy.</p></li>
        <li><p class="custom-bullet">By participating, you acknowledge that you have read, understood, and agreed to these terms.</p></li>
    </ul>
</div>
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