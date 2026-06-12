@extends('layouts.app')
@section('title', 'Client Code Modification Policy – Trade Amendment Guidelines | AUM Securities')

@section('meta_description', 'Review AUM Securities’ Client Code Modification Policy detailing rules, timelines, and compliance measures for correcting trading code errors.')

@section('meta')
    <meta name="description" content="Review AUM Securities’ Client Code Modification Policy detailing rules, timelines, and compliance measures for correcting trading code errors.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Client Code Modification Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Client Code Modification Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Client Code Modification Policy – Rules, Process & Guidelines</h1>
    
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
                            Stock Exchanges provide a facility to modify client code after the trade has been executed to rectify any error or wrong data entry at the time of punching orders. However, such Client Code Modification is subject to certain guidelines issued by SEBI and the Stock Exchanges in this regard.

                                “Error Trades” means the trades which will be modified / to be modified / allowed, to be modified subject to guidelines of the SEBI / Stock Exchanges and this policy. The Exchange has provided the facility of client code modification only with a view to rectify genuine errors.
                                
                                The facility is mainly to provide a system for modification of client codes in case of genuine errors in punching / placing the orders. It is to be used as an exception and not a routine. To prevent misuse of the facility Stock Exchanges levy penalty / fine for all non-institutional client code modifications.
                                
                                This policy is applicable to all Client Code Modifications carried out / to be carried out in any of the client accounts, subject to guidelines issued by the SEBI / Stock Exchanges from time to time, in any segment of any exchange of which the company is a member.
                                
                                The following client code modifications would be considered as genuine modifications, provided there is no consistent pattern in such modifications:
                                
                                a. Where original client code/name and modified client code/name are similar to each other but such modifications are not repetitive.
                                
                                b. Where original client code and modified client code belong to a family. (Family for this purpose means spouse, dependent parents, dependent children and HUF)

                                However, there may also be a need to resort to client code modification in following situations:
                                
                                a. Punching error / typing error of client codes due to any genuine error or mistake in order entry, while punching the order, by any of dealer.
                                
                                b. Trade entered for wrong client due to any miscommunication from the client/ authorized representative of the client.
                                
                                The facility for Client Code Modification can be used only in case of Error Trade and the Client Code Modification shall be carried out only after obtaining approval of any of the Designated Directors of the Company and in their absence that of Compliance Officer subject to the process as may be prescribed by SEBI / Stock Exchange.
                                
                                However, it needs to be reiterated that in all cases adequate precautions need to be taken while placing/executing orders so as to minimize the need for resorting to client code modification.
                                
                                The penalty or fine, if any, levied on the Company for any wrong trade due to any miscommunication from the client / authorized representative of the client shall be borne by the client.
                    		
                    		
                    		    <br><br>

                                <strong>Online Client Code Modification:</strong> <br>
                                Online client code modification is permitted exclusively for rectifying genuine punch or typing errors, requiring strict authorization from senior management, compliance officers, or directors, and is not for routine use. Such modifications must follow exchange-mandated, board-approved policies, often involving designated error accounts, detailed documentation, and, for non-institutional clients, penalties from stock exchanges. 
        
                                <br><br>
                                <p style="font-weight:bold; font-size:16px;">Key Requirements for Online Client Code Modification:</p>

                                <p class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Authorized Personnel Only:</strong> Modification rights are restricted to corporate managers, compliance officers, or directors, never to branch staff, sub-brokers, or authorized persons.
                                </p>
                                <p class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Approval & Process:</strong> Modifications require approval from the Senior Management or Head of Dealing after reviewing the genuineness of the error.
                                </p>
                                <p class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Documentation:</strong> A detailed, maintained, and auditable record (Error Log/Register) is required for every modification, documenting the error code, correct code, security, quantity, and client name.
                                </p>
                                <p style="font-size:16px;">
                                    <strong>Genuine Error Criteria:</strong> Acceptable modifications include swapping codes between similar names or correcting typing errors, provided they are not repetitive.
                                </p>
                                <p class="custom-bullet" style="font-size:16px; margin-left:15px;">
                                    <strong>Exchange Compliance:</strong> The process must adhere to SEBI and stock exchange guidelines (e.g., NSE/BSE) regarding error accounts.
                                </p>

                            		
                    		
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