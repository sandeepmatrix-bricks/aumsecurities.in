@extends('layouts.app')
@section('title', ' Policy on outsourcing of any function ')

@section('meta_description', 'A scanned signature of an authorized person 
                        used on physical documents instead of the actual handwritten signature, while 
                        maintaining the validity of the document.')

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
                       Policy on outsourcing of any function  
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Policy on outsourcing of any function  </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Policy on outsourcing of any function  </h1>
    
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
                    <h3><strong>Policy on Outsourcing of Functions</strong></h3>
                    <br>

                    <p>
                        As we are newly re-enabled company and as our operations are very small.  We do not avail any services outsources by any 3rd party agency.  
                    </p>

                    <p>
                        Proper policy will be prepared as per norms laid down by SEBI/BSE/NSE and will be presented to the board of directors as and when require.
                    </p>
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