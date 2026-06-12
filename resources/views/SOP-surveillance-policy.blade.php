@extends('layouts.app')
@section('title', 'Surveillance Policy | Market Monitoring & Compliance | AUM Securities')

@section('meta_description', 'Review AUM Securities’ surveillance policy outlining trade monitoring, fraud prevention, and investor protection measures for fair market practices.')

@section('meta')
    <meta name="description" content="Review AUM Securities’ surveillance policy outlining trade monitoring, fraud prevention, and investor protection measures for fair market practices.">
@endsection
@section('content')

    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                       SOP Surveillance Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>SOP Surveillance Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">SOP Surveillance Policy – Trading Monitoring & Compliance Framework</h1>
    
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
                <li><a class="{{ Route::currentRouteName() == 'pmla.policy' ? 'active' : '' }}" href="{{ route('pmla.policy') }}">PMLA Policy</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'SOP_surveillance.policy' ? 'active' : '' }}" href="{{ route('SOP_surveillance.policy') }}">SOP Surveillance Policy</a></li>

            </ul>
        </div>
    </section>
    
    
    <section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>Standard Operating Procedure (SOP) for Processing Surveillance Alerts for Depository Participant</strong></h3><br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Objective</strong></h5><br><br>
                    <p>To define the standard procedure for managing and processing surveillance alerts, generated both at the Depository Participant (DP) end and by Depository, ensuring timely, effective, and secure handling of alerts.</p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Scope</strong></h5><br><br>
                    <p>This SOP applies to all surveillance alerts generated through Depository or internally by the DP. It establishes guidelines for alert generation parameters, response timelines, escalation procedures, and regular review requirements.</p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Roles and Responsibilities</strong></h5><br><br>
                    <p><strong>Compliance Officer</strong></p>
                    <p>Oversees SOP adherence, reviews alert parameters periodically, and ensures process improvement.</p><br>

                    <p><strong>Alert Processor (Maker)</strong></p>
                    <p>Identifies, reviews, and initiates the first level of alert handling.</p><br>

                    <p><strong>Checker</strong></p>
                    <p>Conducts secondary review to validate alert handling and ensures actions meet compliance standards.</p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Alert Generation Parameters</strong></h5><br><br>
                    <p><b>High-Value Transaction:</b> Alerts for transactions exceeding a predefined threshold.</p>
                    <p><b>Transaction in Suspended ISIN: </b>Transactions involving securities under suspension.</p>
                    <p><b>Simultaneous Changes in KYC and Demographic Details:</b> When both KYC and personal details change in close proximity.</p>
                    <p><b>High-Value Transactions Post-Demographic Change:</b> Large transactions following recent updates to account information.</p>
                    <p><b>Considerable Increase in Pledge Invocation: </b>A significant rise in pledging securities within a short time.</p>
                    <p><b>Considerable Increase in Pledge:</b> Substantial growth in securities pledged by the account holder.</p>
                    <p><b>Account Closed Shortly After Opening:</b> Accounts closed soon after being established.</p>
                    <p><b>Off-Market Transfers Following Demographic Changes: </b>Transfers post-changes in account information.</p>
                    <p><b>Off-Market Transfers Around Lock-In Period for Preferential Allottees:</b> Transfers occurring during sensitive lock-in periods.</p>
                    <p><b>Multiple Demat Accounts with Common Contact Details:</b> Multiple accounts linked by:</p>
                    <ul class="custom-ul">
                        <li>- Mobile number</li>
                        <li>- Bank details</li>
                        <li>- PAN</li>
                        <li>- Email address</li>    </ul>

                    <p><b>Alert for multiple demat accounts opened with same demographic details:</b> Alert for accounts opened with same PAN / mobile number / email id / bank account no. / address considering the existing demat accounts held with the DP.</p>
                    
                    <p>Alert for communication (emails/letters) sent on registered Email id / address of clients are getting bounced.</p>
                    
                    <p>Frequent changes in details of demat account such as, address, email id, mobile number, Authorized Signatory, POA holder etc.</p>
                    
                    <p>Frequent Off-Market transfers by a client in a specified period.</p>
                    
                    <p>Off-market transfers not commensurate with the income / Net worth of the client.</p>
                    
                    <p>Pledge transactions not commensurate with the income / Net worth of the client.</p>
                    
                    <p>Off-market transfers (High Value) immediately after modification of details in demat account.</p>
                    
                    <p>Review of reasons of off-market transfers provided by client for off-market transfers vis-à-vis profile of the client e.g. transfers with reason code Gifts with consideration, frequent transfers with reason code Gifts/Donation to unrelated parties, frequent transfers with reason code off-market sales.</p>
                    
                    <p>Alert for newly opened accounts wherein sudden increase in transaction activities in short span of time and suddenly holding in demat account becomes zero or account becomes dormant after some time.</p>
                    
                    <p>Any other alerts and mechanism in order to prevent and detect any type of market manipulation activity carried out by their clients.</p>

                
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Procedures for Processing Alerts</strong></h5><br><br>
                    <p><strong><b>Alert Identification:</b></strong> Alerts are automatically generated by Depository or DP's internal systems based on predefined parameters.</p>
                    <p><strong><b>Initial Review (Maker):</b></strong> The Maker verifies alert details and assesses severity (low, medium, high).</p>
                    <p><strong><b>Investigation and Response:</b></strong> Conduct an initial investigation, potentially contacting the relevant account holders for verification.</p>
                    <p><strong><b>Final Review (Checker):</b></strong> Checker validates the actions taken by the Maker and confirms closure or escalation of the alert as necessary.</p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Escalation Procedure</strong></h5><br><br>
                    <p>Specific escalation paths depend on alert type and severity, with contacts for:</p>
                    <ul class="custom-ul">
                        <li>- Immediate Supervisors</li>
                        <li>- Compliance Officer</li>
                    </ul><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Time-lines for Response</strong></h5><br><br>
                    <p><b>Time-lines are as follows:</b></p>
                    <ul class="custom-ul">
                        <li>- Initial review within 24 hours</li>
                        <li>- Investigation and response within 3 business days</li>
                        <li>- Final closure within 45 business days or sooner if required</li>
                    </ul><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Periodic Review</strong></h5><br><br>
                    <p>The Compliance Officer reviews the SOP and alert parameters quarterly to ensure compliance and operational effectiveness.</p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Maker-Checker Mechanism</strong></h5><br><br>
                    <p>The DP follows a Maker-Checker approach, with actions by the Maker validated by the Checker to ensure oversight and compliance.</p><br>
                </div>
            </div>
        </div>
    </div>
</section>

    <style>
        .custom-bullet {
            list-style-type: none;
        }
    
        .custom-bullet::before {
            content: "•";
            color: #116A9A;
            margin-right: 5px;
            padding-left: 30px;
        }
    
        .table th, .table td {
            vertical-align: middle;
        }
    
        .custom-ul {
            list-style-type: disc;
            padding-left: 20px;
            margin-bottom: 1rem;
        }
        
        .custom-ul1 {
            list-style-type: disc;
            padding-left: 40px;
            margin-bottom: 1rem;
        }
        
        .custom-ul2 {
            list-style-type: disc;
            padding-left: 60px;
            margin-bottom: 1rem;
        }
    
        .custom-ul li {
            margin-bottom: 5px;
        }
    </style>
@endsection