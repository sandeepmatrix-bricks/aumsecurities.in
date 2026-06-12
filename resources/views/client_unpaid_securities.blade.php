@extends('layouts.app')
@section('title', ' Policy of Client Unpaid Securities Pledge Account (CUSPA)   ')

@section('meta_description', 'Policy of Client Unpaid Securities Pledge Account (CUSPA)')

@section('meta')
    <meta name="description" content="Policy of Client Unpaid Securities Pledge Account (CUSPA)">
@endsection
@section('content')

    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                       Internal Storage Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>                       Policy of Client Unpaid Securities Pledge Account (CUSPA)
   </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">                       Policy of Client Unpaid Securities Pledge Account (CUSPA)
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
                <li><a class="{{ Route::currentRouteName() == 'internal_storage_policy' ? 'active' : '' }}" href="{{ route('internal_storage_policy') }}">                       Internal Storage Policy
</a></li>
<li><a class="{{ Route::currentRouteName() == 'client_unpaid_securities' ? 'active' : '' }}" href="{{ route('client_unpaid_securities') }}">  Policy of Client Unpaid Securities Pledge Account (CUSPA)
</a></li>

            </ul>
        </div>
    </section>
    
<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">

                    <h3><strong>Policy of Client Unpaid Securities Pledge Account (CUSPA)</strong></h3>

                    <h4><strong>1. Background and Purpose</strong></h4>
                    <p>
                        This SOP/Policy defines the processes for managing unpaid securities under the <strong>Clients’ Unpaid Securities Pledgee Account (CUSPA)</strong> framework at <strong>AUM Securities Pvt. Ltd.</strong>
                    </p>
                    <p>
                        It is aligned with the following regulatory circulars:
                        <ul>
                            <li>SEBI/HO/MIRSD/MIRSD-PoD-1/P/CIR/2022/153 (dated November 11, 2022)</li>
                            <li>SEBI/HO/MIRSD/MIRSD-PoD-1/P/CIR/2024/75 (dated June 5, 2024)</li>
                            <li>NSE circular NSE/INSP/61507 dated 05/04/2024</li>
                        </ul>
                        The purpose of this policy is to ensure regulatory compliance, safeguard client interests, and manage risks arising from unsettled trades.
                    </p>

                    <h4><strong>2. Scope</strong></h4>
                   <p> Scope This SOP/Policy applies to all equity settlement obligations (T+1) where a client has not provided sufficient funds to settle trades.
</p><p>To streamline the process of handling client securities and prevent misuse, SEBI has mandated brokers to open a Client Unpaid Securities Pledgee Account (CUSPA). 
</p>

                    <h4><strong>3. What is CUSPA?</strong></h4>
                    <p>
                       CUSPA, or Client Unpaid Securities Pledgee Account, is a special type of account maintained by trading members (brokers) at depositories (NSDL or CDSL). Its primary purpose is to hold unpaid securities purchased by clients who haven't completed the payment process.
</p>
                    <h4><strong>4. How does CUSPA work?</strong></h4>
                    <p>Here's a breakdown of the CUSPA mechanism:</p>
                    <ul class="custom-ul">
                        <li><strong>Transaction Initiation:</strong> An investor initiates a trade to buy securities.</li>
                        <li><strong>Settlement Obligation:</strong> The broker has a T+1 (settlement day) obligation to deliver the purchased securities to the investor's demat account.</li>
                        <li><strong>Payment Failure:</strong> : If the investor fails to make the required payment for the purchased securities within a specified timeframe (typically T+1days), the unfunded securities are transferred to the broker's CUSPA account.</li>
                        <li><strong>Auto-Pledge:</strong> These unfunded securities are automatically pledged in favour of the CUSPA account, essentially acting as collateral for the outstanding payment.</li>
                    </ul>

                    <h4><strong>5. Key Principles</strong></h4>
                    <ul class="custom-ul">
                        <li><strong>Pledge Coverage:</strong> Securities equal to 120% of the client’s debit balance are pledged into CUSPA. This could sometimes be more than 120% depending on market conditions, as decided by the Risk Management team.</li>
                        <li><strong>Automated Pledge:</strong>From February 24, 2025, clearing corporations directly credit securities into clients’ demat accounts; unpaid securities are simultaneously pledged in favour of AUM  CUSPA account.  </li>
                        <li><strong>Charges:</strong> Standard charges for pledge, unpledge, invocation, and liquidation apply.</li>
                        <li><strong>Client Rights:</strong>Clients may independently liquidate pledged securities at any time.</li>
                        <li><strong>Auto-Release:</strong> Uninvoked or unreleased pledges automatically release after seven working days, as per SEBI rules.</li>

                    </ul>
                        <p>At the time of securities pay-out settlement, If the Client fails to meet his fund obligation and securities are unpaid, the securities will be transferred to the buyer's demat account along with the creation of an auto-pledge in favour of AUM Securities Pvt. Ltd. (AUM) Client Unpaid Securities Pledgee Account (CUSPА).</p>
 <p>Pledge/Un-pledge charges shall be applicable and the client will be notified via email about their pledge/unpledged securities transactions. If the client fulfills the fund obligation within 5 trading days from the pay-out day (T+1+5), the securities will be unpledged and will be available as free balance in the client's demat account.  </p>
 <p>In the event of non-receipt of funds from the client against unpaid securities, AUM will liquidate the securities in the market on T+6 Day as per RMS Policy. </p>
 <p>Broker’s Industry Standards Forum (ISF) with respect to aforesaid provision and in consultation with SEBI, it is clarified that unpaid securities pledged in favor of CUSPA account of member (reduced by the appropriate haircut subject to minimum 20%) may be considered for collection and reporting of margin by member to the extent of debit balances in client ledger arising out of buying obligation of such securities.</p>
 <p>Prior intimation shall be sent one-day prior regarding CUSPA liquidation the extent of ledger debit. </p>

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