@extends('layouts.app')
@section('title', 'Voluntary Freeze Policy | Investor Account Security | AUM Securities')

@section('meta_description', 'Understand the Voluntary Freeze Policy designed to safeguard your demat and trading accounts. Protect your investments against unauthorized transactions.')

@section('meta')
    <meta name="description" content="Understand the Voluntary Freeze Policy designed to safeguard your demat and trading accounts. Protect your investments against unauthorized transactions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Voluntary Freeze Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Voluntary Freeze Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <h1 style="margin-top:30px; margin-left:80px;">Voluntary Freeze Policy </h1>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                
                <li><a class="{{ Route::currentRouteName() == 'policies_and_procedures' ? 'active' : '' }}" href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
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
                    	<p>
                    	    @php
                                $full_url = url('/');
                                
                                $parsed_url = parse_url($full_url);
                                
                                $domain_and_path = $parsed_url['host'] . (isset($parsed_url['path']) ? $parsed_url['path'] : '');
                            @endphp
                            <strong>Policy on Voluntary Freezing of Online Trading Accounts</strong><br>
<br><strong>1. Introduction</strong><br>
This policy outlines the procedures for the voluntary freezing of trading accounts for clients of AUM Securities Private Limited (ASPL), in accordance with SEBI and Exchange Circulars.

<br><strong>2. Purpose</strong><br>
The purpose of this policy is to provide ASPL clients with clear guidance on the process, modes, timelines, and details for freezing their trading accounts in cases of suspected or unauthorized activity.

<br><strong>3. Scope and Applicability</strong><br>
This policy applies to all ASPL clients who wish to voluntarily freeze their online trading accounts.

<br><strong>4. Review</strong><br>
This policy is part of ASPL’s Risk Management Policy and will be reviewed annually by the Board of Directors or earlier if required to ensure alignment with regulatory changes.                            
<br><strong>5. Procedure to Freeze Online Trading Account</strong><br>  
a. By Sending a mail to our support team
<br>
* Send a mail to our support team, mail ID: support@aumsecurities.in
<br>
* Mention necessary identity verification details in the mail.
<br>
* Once verified, the agent will process the account freeze request.
<br>
b. By Calling the Dedicated Support Line<br>
* Contact ASPL’s support team at 022-69366600 (available from 8:30 AM to 5:30 PM, excluding Sundays and public holidays).<br>
* Provide necessary identity verification details to the support agent.<br>
* Once verified, the agent will process the account freeze request.<br>

<strong>6. Procedure to Unfreeze Online Trading Account</strong><br>
* Clients can call ASPL’s dedicated support line at 022-69396600 and follow the agent’s instructions.<br>
* After completing due diligence and validations, the account will be unfrozen within approximately 30 minutes.<br>
* Once unfrozen, clients can resume trading through both online and offline modes, including call-and-trade or the AP terminal.<br>
<strong>7. Important Points to Note</strong><br>
a. Clients are advised to close all open positions before submitting a freeze request.<br>
b. Accounts will be blocked within 15 minutes of receiving the freeze request.<br>
c. Confirmation of the freeze, along with instructions to unfreeze, will be sent via email and SMS.<br>
d. All pending orders, whether online or offline, will be canceled automatically, and trading access will be disabled.<br>
e. Clients will receive details of any open positions, including contract expiry information, within an hour of freezing the account.<br>
f. While frozen, clients can log in for exploratory purposes but will not be able to place trades.<br>
g. New SIPs will not be executed during the freeze period.<br>
h. Clients can add or withdraw funds but cannot modify their profiles.<br>
i. It is recommended to change the login password immediately after freezing the account (via Settings → Change password).<br>
j. Open positions can be managed by calling ASPL’s support line at 022-69396600.<br>
k. In case of an MTM (Mark-to-Market) breach of 80% or above, all open positions will be auto-squared off per ASPL’s risk management policy.<br>
l. If there is a margin shortfall, positions will be squared off to cover the shortfall.<br>
m. Negative account balances will result in the sale of investments to recover the owed amount.<br>
n. Intraday positions will be auto-squared off per ASPL’s intraday product policy.    <br>                        
<strong>8. Clarifications</strong><br>
a. Freezing Scope: Freezing is limited to online access. Risk management activities of ASPL will not be restricted, and clients must adhere to the existing risk policy.<br>
b. Exchange Records: A freeze request does not constitute marking the Unique Client Code (UCC) as inactive in exchange records.<br>
c. Account Accessibility: Clients can access their accounts while frozen, but trading and profile modification will remain restricted.<br>
d. Cancellation of Freeze Requests: Once a freeze request is submitted, it cannot be canceled. However, clients can place an unfreeze request by calling 022-69396600.<br>

<strong>9. Circular References</strong><br>
a. SEBI/HO/MIRSD/POD-1/P/CIR/2024/4 dated January 12, 2024<br>
b. NSE/INSP/61529 dated April 08, 2024<br>
c. BSE notice 20240408-12 dated April 08, 2024<br>
d. MCX/INSP/218/2024 dated April 09, 2024<br>
e. NCDEX/COMPLIANCE-025/2024 dated April 09, 2024     <br>                       
                            </p>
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
        										<!--<div class="form-group">
        											<input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
        										</div>-->
        									</div>
        								</div>
        							</div>
        							<!--<div class="check-box">-->
        							<!--	<input class="check" type="checkbox" id="checkbox1" checked>-->
        							<!--	<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>-->
        							<!--</div>-->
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