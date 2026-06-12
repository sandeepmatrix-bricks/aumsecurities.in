@extends('layouts.app')
@section('title', 'Pre-Funded Policy – Client Fund Management Guidelines | AUM Securities')

@section('meta_description', 'Understand AUM Securities’ pre-funded policy detailing client fund handling, payment norms, and compliance procedures for transparent financial operations.')

@section('meta')
    <meta name="description" content="Understand AUM Securities’ pre-funded policy detailing client fund handling, payment norms, and compliance procedures for transparent financial operations.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Pre Funded Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Pre Funded Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Pre-Funded Account Policy</h1>
    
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
                            <strong>Policy on Pre-Funded Instruments</strong><br>
This policy is framed in accordance with SEBI Circular No. SEBI/MRD/SE/Cir-33/2003/27/08, dated August 27, 2003, which specifies the modes of receipt and payment of funds, including the acceptance of Demand Drafts by stockbrokers.
<br>At AUM Securities Private Limited (ASPL), a Member of the National Stock Exchange Ltd. and The Stock Exchange Mumbai, we do not accept funds from clients in the form of Pay Orders, Demand Drafts, Banker’s Cheques, or through internet banking channels unless specific conditions are met, as outlined below.
<br>
<strong>Policy Guidelines</strong><br>
<strong>1. General Provisions</strong><br>
While SEBI permits brokers to accept pre-funded instruments, such as Pay Orders, Demand Drafts, or Banker’s Cheques, it is critical to maintain an audit trail of funds to ensure compliance with SEBI regulations. This includes verifying the source of funds to prevent third-party transactions and unidentified money, which could compromise the integrity of the securities market.
<br>To address these requirements, ASPL adheres to the following guidelines:
<br>
<strong>2. Acceptance of Pre-Funded Instruments</strong>
<br>Pre-funded instruments will be accepted under the following conditions:
<br>a. Aggregate Value of ₹50,000 or More Per Day Per Client
<br>For instruments with an aggregate value of ₹50,000 or more in a single day, ASPL will accept the funds only if accompanied by proper verification from the issuing bank. This verification must confirm the name of the account holder and the bank account number debited for the issuance of the instrument.
<br>The verification may be provided through one of the following methods:
<br>1.Bank Certificate
<br>A certificate issued by the bank on its letterhead or plain paper, bearing the bank’s official seal.
<br>2.Requisition Slip
<br>A certified copy of the requisition slip (the portion retained by the bank) for issuing the instrument.
<br>3.Passbook/Bank Statement
<br>A certified copy of the passbook or bank statement showing the debit for the issuance of the instrument.
<br>4.Authentication on the Instrument
<br>Authentication of the bank account number debited and the account holder’s name, provided by the issuing bank on the reverse side of the instrument.
<br><strong>3. Audit Trail and Fund Verification</strong><br>
ASPL ensures that all funds received via pre-funded instruments or electronic transfers are traceable to the client. This includes:
* maintaining a complete audit trail of funds received.<br>
* verifying that the funds originate solely from the client’s account, in line with SEBI regulations.
<br>
By adhering to these guidelines, ASPL ensures compliance with regulatory requirements, promotes transparency, and safeguards the integrity of the securities market.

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