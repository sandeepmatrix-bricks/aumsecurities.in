@extends('layouts.app')
@section('title', ' UNAUTHENTIC NEWS CIRCULATION   ')

@section('meta_description', 'The purpose of this policy is to Protect Investors by avoiding/restricting the unauthenticated
news circulation related to various scrips by the Company’s Employees/Temporary Staff or
other dealing person and by company Infrastructure without adequate caution. ')

@section('meta')
    <meta name="description" content="A scanned signature of an authorized person 
                        used on physical documents instead of the actual handwritten signature, while 
                        maintaining the validity of the document.">
@endsection
@section('content')

    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                       Policy on Unauthentic New Circulation
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Policy on Unauthentic New Circulation</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Policy on Unauthentic New Circulation</h1>
    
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
                                <li><a class="{{ Route::currentRouteName() == 'unauthentic_new_circulation' ? 'active' : '' }}" href="{{ route('unauthentic_new_circulation') }}">Unauthentic New Circulation</a></li>

                <li><a class="{{ Route::currentRouteName() == 'facsimile_scanned_signature' ? 'active' : '' }}" href="{{ route('facsimile_scanned_signature') }}">FACSIMILE / SCANNED SIGNATURE </a></li>
                <li><a class="{{ Route::currentRouteName() == 'outsourcing_of_any_function' ? 'active' : '' }}" href="{{ route('outsourcing_of_any_function') }}">Policy on outsourcing of any function</a></li>
                <li><a class="{{ Route::currentRouteName() == 'management_of_conflict_of_interests' ? 'active' : '' }}" href="{{ route('management_of_conflict_of_interests') }}">Policy on Management of Conflict of Interests</a></li>

            </ul>
        </div>
    </section>
    
<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">

                    <h3><strong>Policy for Unauthenticated News Circulation</strong></h3>
                    <br>

                    <p>
                        The purpose of this policy is to protect investors by avoiding and restricting
                        the circulation of unauthenticated news related to various scrips by the
                        Company’s Directors, Officers, Employees, Temporary Staff, Voluntary Workers
                        or any other dealing persons, as well as through the Company’s infrastructure,
                        without adequate caution.
                    </p>

                    <p>
                        It has been observed that market-related news circulated through blogs, chat
                        forums, emails or other communication platforms without adequate caution
                        may cause considerable damage to the normal functioning and behavior of the
                        securities market and may distort the price discovery mechanism.
                    </p>

                    <p>
                        As per the Code of Conduct for Stock Brokers under the SEBI (Stock Brokers and
                        Sub-Brokers) Regulations, 1992 and SEBI Circular No. Cir/ISD/1/2011 dated
                        March 23, 2011, all SEBI-registered market intermediaries are required to have
                        an internal code of conduct governing the conduct of their employees.
                        In view of the same, the Company has implemented this policy for
                        communication through various modes.
                    </p>

                    <p><strong>Prohibited Activities</strong></p>
                    <ul>
                        <li>
                            Circulation of unauthenticated or unverified news related to any scrips
                            through blogs, chat forums, emails or any other medium.
                        </li>
                        <li>
                            Encouraging, originating or circulating rumors or unverified information
                            obtained from clients, industry sources, trade circles or any other source
                            without proper verification.
                        </li>
                        <li>
                            Forwarding any market-related news received through official or personal
                            email, blogs or any other medium without prior review and approval of the
                            Compliance Officer.
                        </li>
                    </ul>

                    <p>
                        All Directors, Officers, Employees, Temporary Staff and Voluntary Workers of
                        the Company are required to strictly adhere to this internal code of conduct
                        and control mechanisms.
                    </p>

                    <p><strong>Access Control</strong></p>
                    <p>
                        Access to chat forums and messenger sites is restricted. Only senior officials,
                        including Directors, the Compliance Officer and Managers, are permitted to
                        access such platforms. Logs of such access shall be treated as official records
                        and maintained by the Compliance Officer.
                    </p>

                    <p>
                        Any market-related information or news received by staff through official or
                        personal email shall be forwarded or communicated only after the same has
                        been reviewed and approved by the Compliance Officer.
                    </p>

                    <p>
                        Any employee or staff member who fails to comply with this policy shall be
                        deemed to have violated the provisions of the SEBI Act, Rules and Regulations
                        and shall be liable for disciplinary action as deemed appropriate by the Company.
                    </p>

                    <p>
                        This policy may be modified, amended or altered from time to time to ensure
                        compliance with applicable regulatory requirements and guidelines.
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>




    <style>
       .knowledge-list-wrap {
    line-height: 1.7;
    font-size: 14px;
}

.knowledge-list-wrap h3 {
    margin-bottom: 15px;
}

.knowledge-list-wrap h4 {
    margin-top: 25px;
    margin-bottom: 10px;
}

.knowledge-list-wrap ul,
.knowledge-list-wrap ol {
    margin-left: 20px;
}

    </style>
@endsection