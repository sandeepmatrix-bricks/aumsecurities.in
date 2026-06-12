@extends('layouts.app')
@section('title', ' Policy on Management of Conflict of Interests   ')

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
                       Internal Shortage Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>                       Internal Shortage Policy
   </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">                       Internal Shortage Policy
  </h1>
    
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
                <li><a class="{{ Route::currentRouteName() == 'internal_storage_policy' ? 'active' : '' }}" href="{{ route('internal_storage_policy') }}">                       Internal Shortage Policy
</a></li>

            </ul>
        </div>
    </section>
    
<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">

 <h3><strong>Internal Shortage Policy</strong></h3>



    <h4><strong>Internal Auction: </strong></h4>

    <p>
        As per the Exchange Settlement Norms the Pay in Obligation for securities are netted at member level and only net obligation is paid in to the exchange. It could be possible that within the members client, there could be opposite positions in the same scrips, which then, necessitates the internal adjustment/netting. In case a seller client fails to deliver which was to be paid out for the account of another of our clients, such a situation necessitates the Internal Auction. 
    </p>

    

    <p><strong>As per the present policy the methodology used for the internal shortage of the scrip traded is given below:</strong></p>
 <ul class="custom-ul">
        <p class="custom-bullet">1.	In case there is internal shortage there is a possibility that within the member client i.e. the buyer and seller are both Maverick  clients and the seller defaults in delivery due to which the buyer may not receive the shares on T+1, the price will be determined by auction/close out price of the scrip as informed by NSE for that settlement or 20% above the official closing price on the auction day whichever is higher or internal close out price which will be calculated at highest closing price prevailing in the NSE from the first day of the relevant trading period till the day of closing out plus 3% penalty and other statutory charges. </p>
        <p class="custom-bullet">2.	Close-Out Policy: If auctioning is not possible (e.g., due to valuation payment failure), the shortage is closed out at the auction rate, or in its absence, at a penalty rate (highest price from trading day to T+1/T+2, plus 3-5% or 20% above the closing price).
        <br>
        <br>
Please note that the above procedure is expected to change in case NSE makes any changes in their auction procedure.
<br>
<br>
Brokerage on Auction: The Member shall charge auction brokerage as applicable on value to all short sellers
</p>
        
    </ul>
  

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