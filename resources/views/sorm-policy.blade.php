@extends('layouts.app')
@section('title', 'SORM Policy – Surveillance and Risk Management Framework | AUM Securities')

@section('meta_description', 'Read AUM Securities’ SORM Policy outlining surveillance systems and risk management protocols for ensuring market integrity and investor protection.')

@section('meta')
    <meta name="description" content="Read AUM Securities’ SORM Policy outlining surveillance systems and risk management protocols for ensuring market integrity and investor protection.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Security Operations and Risk management Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>SORM Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">SORM Policy – System and Order Risk Management Framework</h1>
    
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
                            <strong>Brief</strong><br>
                            SEBI issued Notification no. LAD-NRO/GN/2010-11/21/29390 dated December 10, 2010 according to which, following categories of associated persons associated with a registered stock broker/trading member/clearing member in any recognized stock exchanges, who are involved in, or deal with any of the following:
<br>
a.Assets or Funds of investors or clients<br>
b.Redressal of investor grievances<br>
c.Internal control or risk management<br>
d.Activities having a bearing on operational risk<br>

shall obtain the valid certification of NISM Series VII - Securities Operation and Risk Management (SORM) within two years from the date of such notification. Simultaneously, whenever the company employs any associated person specified as mentioned above, the said associated person shall obtain valid certification of NISM Series VII – Securities Operation and Risk Management (SORM) within one year from the date of his / her employment.
<br>
Definition - Associated Person
<br>
“Associated Person” means a principal or employee of an intermediary or an agent or distributor or other natural person engaged in the securities business and includes an employee of a foreign institutional investor or a foreign venture capital investor working in India.
<br>
<strong>Exemption</strong>
<br>
For this purpose, the company considers following activities as basic elementary level / clerical level.<br>
<table class="table table-bordered">
    <thead>
      <tr>
        <th>Sr No</th>
        <th>Internal Control or Risk Management</th>
        <th>Redressal	of	Investor Grievances</th>
        <th>Activities having a being on operational risk and dealing with assets of funds of investors of clients</th>
        
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>In-warding or collateral’s /Cheques</td>
        <td>In-warding of complaints</td>
        <td>Person	performing	maker entries</td>
      </tr>
      <tr>
        <td>2</td>
        <td>Person	performing market entries</td>
        <td>Seeking	documents from clients</td>
        <td>Maker entry in the database</td>
      </tr>
      <tr>
        <td>3</td>
        <td>Maker entry in the database</td>
        <td>Person	performing maker entries</td>
        <td>Preparing of MIS</td>
      </tr>
      <tr>
        <td>4</td>
        <td>Photocopying, printouts,	scanning of documents</td>
        <td>Maker	entry	in	the database</td>
        <td>Generating of reports, Files</td>
      </tr>
      <tr>
        <td>5</td>
        <td>Preparing	of	MIS</td>
        <td>Photocopying, printouts, scanning of documents</td>
        <td>Photocopying,	printouts, scanning of documents</td>
      </tr>
      <tr>
        <td>6</td>
        <td>Sending of letters / reports to clients, Exchanges, SEBI</td>
        <td>Preparing of MIS</td>
        <td>Dispatching	documents	to clients</td>
      </tr>
      <tr>
        <td>7</td>
        <td>Attending Calls, etc.</td>
        <td>Sending of letters / reports to clients, Exchanges,	SEBI updation, data entry, uploading on SCORES</td>
        <td>Sending of letters / reports to clients, Exchanges, SEBI</td>
      </tr>
      <tr>
        <td>8</td>
        <td>--</td>
        <td>Attending calls, etc.</td>
        <td>Attending calls, etc.</td>
      </tr>
    </tbody>
  </table>
  <br>
  However, any of the work (as stated herein above) being performed by such persons, obtaining, NISM- SORM Certification shall be optional provided that they are supervised by his / her supervisor who shall have to obtain / continue to have NISM – SORM Certification or such other prescribed certification at all times.
<br>In case of any query, employees are requested to obtain clarification from the Compliance Officer of the Company.
  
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