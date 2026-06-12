@extends('layouts.app')
@section('title', 'Inactive Trading Account Policy | Reactivation Guidelines | AUM Securities')

@section('meta_description', 'Understand AUM Securities’ policy for inactive trading accounts. Learn about reactivation procedures, compliance steps, and account maintenance requirements.')

@section('meta')
    <meta name="description" content="Understand AUM Securities’ policy for inactive trading accounts. Learn about reactivation procedures, compliance steps, and account maintenance requirements.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Inactive Trading Account Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Inactive Trading Account Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Inactive Trading Account Policy – Rules, Reactivation & Compliance</h1>
    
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
                            <strong>POLICY ON INACTIVE TRADING ACCOUNTS</strong><br>
(Framed in accordance with NSE & BSE circulars dated 10th February 2020 and 1st December 2020)
This policy outlines the procedures for classifying and reactivating inactive trading accounts for non-institutional clients. It is not applicable to institutional clients
                            </p>
                            <p>
                                <strong>Definition of Inactive Trading Accounts</strong><br>
                                An inactive trading account is one in which no trades have been conducted across any exchange for a continuous period of 12 months. If a client does not trade in any segment or exchange, they are registered for within 12 months, the account will be classified as inactive and flagged as "Inactive" in both the back office and the exchange's UCC database.
Once deactivated, the client cannot place orders in any trading segments.
                            </p>
                            <p>
                               <strong>1. Reactivation of Inactive Accounts</strong><br> 
                               <strong>Category 1: Reactivation within 12 months (No IPV Required)</strong><br>
                               
                            </p>
                            <p>
                               Clients seeking reactivation within 12 months of their account being flagged as inactive can choose one of the following methods:<br>
a. Email Submission<br>
send a reactivation request from the registered email ID using the specified format (Annexure-1A) to kyc@aumsecurities.in.
b. Physical Submission<br>
submit a signed modification form with self-attested supporting documents and the reactivation form (Annexure-1B).
Optional: Clients may opt for eKYC reactivation without submitting physical documents.
Illustration: If an account is marked inactive on 1st January 2020, and the client seeks reactivation on 25th October 2020 (or any date before 31st December 2020), this process applies. 
                            </p>
                            <p>
                               <strong>Category 2: Reactivation after 12 months (IPV Required)</strong> <br>
                               For accounts inactive for more than 12 months, the following documentation is required:<br>
                               a. No Change in KYC Details<br>
                               1.Fresh documentation, including:<br>
*Self-attested address proof<br>
*Self-attested PAN card<br>
*Reactivation form (Annexure-2A)<br>
2.In-Person Verification (IPV) conducted by a CBL employee.<br>
                            </p>
                            <p>
                               <strong>b. Change in KYC Details</strong><br>
1.A signed modification form with self-attested supporting documents, along with the reactivation form (Annexure-2B).<br>
2.IPV conducted by a CBL employee.<br>
Illustration: If an account is flagged inactive on 1st January 2020, and the client seeks reactivation on or after 2nd January 2021, this process applies.<br>
Note: If the client has conducted transactions through CBL (e.g., IPO/Mutual Fund subscriptions or DP operations) during the inactivity period, fresh documentation, due diligence, and IPV may not be required.<br>
Optional: Clients may opt for eKYC reactivation instead of submitting physical documents.<br>

2. Transactions in Inactive Accounts<br>
Trades executed in inactive accounts may incur penalties from exchanges. Both the client and employees involved in such transactions will be subject to appropriate penalties.
<br>
3. Exchange Compliance<br>
The accurate status of client codes must be updated in the UCC database before executing any trades.
<br>
4. Return of Client Assets<br>
Inactive clients' assets must be settled on a monthly or quarterly basis as per their preference. Unsettled securities or funds due to non-traceability of clients will be transferred to the Client Bank or Client Collateral Demat account. A proper audit trail of client follow-ups must be maintained.
<br>
5. Exemption from Reporting<br>
Members are exempt from reporting the weekly securities holding and the monthly upload of client funds and securities balances for inactive accounts.
<br>
6. Closure of Inactive Accounts<br>
Accounts may be closed in the following scenarios:<br>
1.Client-Initiated Closure:<br>
Upon receiving a written request from the client to close their account, provided all dues are cleared.<br>
2.Company-Initiated Closure:<br>
The company may initiate closure by issuing a 30-day notice to the client, following which outstanding dues, if any, will be recovered. 
                            </p>
                            
                            
                            
                            <p>
                                <strong>Policy for Granting Further Exposures:</strong><br><br>
                                <span class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Pre-requisite:</strong> Exposure is only granted after successful reactivation of the dormant account.
                                </span><br>
                                <span class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Margin-Based Limits:</strong> Limits are provided based on available free ledger balance or collateral (after haircuts).
                                </span><br>
                                <span class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Restrictions:</strong> No fresh exposure is allowed if there is a ledger debit balance for more than five trading days.
                                </span><br>
                                <span class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Discretion:</strong> The brokerage firm reserves the right to allow or disallow positions in specific segments (e.g., illiquid derivatives).
                                </span>
                            </p>
                            
                            <p>
                                <strong>Steps for Re-activating and Re-initiating Exposure:</strong><br><br>
                                <span style="font-size:16px; margin-left:15px;">
                                    <strong>1. Request Submission:</strong> Client sends a formal, signed, or email request for activation.
                                </span><br>
                                <span style="font-size:16px; margin-left:15px;">
                                    <strong>2. Due Diligence:</strong> Brokerage verifies the identity and updates KYC information.
                                </span><br>
                                <span style="font-size:16px; margin-left:15px;">
                                    <strong>3. Risk Assessment:</strong> The risk department reviews the reason for inactivity, if necessary.
                                </span><br>
                                <span style="font-size:16px; margin-left:15px;">
                                    <strong>4. Activation & Limit Allocation:</strong> Account is activated, and exposure limits are set based on current margin/collateral, such as up to 4 times the available credit balance in some cases.
                                </span>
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