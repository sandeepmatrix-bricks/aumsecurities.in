@extends('layouts.app')
@section('title', 'Company Policies and Operational Procedures | AUM Securities')

@section('meta_description', 'Comprehensive documentation of internal policies, procedures, and compliance practices formulated under SEBI and exchange regulations to ensure transparent operations.')

@section('meta')
    <meta name="description" content="Comprehensive documentation of internal policies, procedures, and compliance practices formulated under SEBI and exchange regulations to ensure transparent operations.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Policies & Procedures
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Policies & Procedures</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Policies & Procedures – AUM Securities Compliance Framework</h1>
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
                        <h2 class="wow fadeInUp animated">Policies & Procedures Of AUM Securities Pvt. Ltd.</h2>
                        
                        <p>
                    		AUM Securities Pvt. Ltd. has specific Operational Policies & procedures in place for smooth operations & Risk management which are listed as follows: 
                    	</p>
                    	
                        <h4 class="wow fadeInUp animated">1. Refusal of orders for penny stocks:</h4>
                    	<p>
                    		A stock that trades at a price which is less then than Face or paid-up value is considered as penny stock. AUM Securities Pvt. Ltd. does not encourage trading in penny stocks or securities falling in T2T or Z group or illiquid stocks & reserves its right to refuse, prohibit or restrict or impose or vary limits on the orders that the client can place in all or some of the penny stocks and filiquid Stocks. Exchange provide the list of illiquid securities on a periodic basis & the same is available at the website of exchange.
                    	</p>
                    	<p>
                    		Under exceptional circumstances and considering merits on case to case basis, trading in penny stocks/T2T/Z GROUP/Eliquid Stocks may be allowed to clients subject to stringent verifications of the client's intentions and bona fide reasons given by intending clients. further trading limits will be allowed subject to history and financial details of the client, Intention of doing the trades and 100% upfront payment. The said trading limits may not be allowed to clients on a regular basis.
                    	</p>
                    	<p>
                    		AUM Securities Pvt. Ltd. reserves its rights to suspend the client account if it is observed that the client is indulging in trading activities only in penny stocks/T2T/Z GROUP/liquid stocks or carrying on any insider trading activity, without any reasons being given to the client.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">2. Setting up client's exposure limits:</h4>
                    	<p>
                    	    AUM Securities Pvt. Ltd. uses trading software provided by BSE LTD/NSE LTD, where feature of setting up individual client limit is not available hence AUM Securities Pvt. Ltd. will setup client exposure limits manually based on the relationship, track record, financial detail & credit worthiness of the client. Compliance officer of the AUM Securities Pvt. Ltd. will continuously monitor the limit & incase of any increase in the limit required then compliance officer would first check the need for doing so & would then increase the limits on the case to case basis at his own discretion. The exposure limit will defer from client to client at the discretion of the AUM Securities Pvt. Ltd..
                    	</p>
                    	<p>
                    	    AUM Securities Pvt. Ltd., may need to vary or to reduce the limits or impose restrictions urgently on the basis of AUM Securities Pvt. Ltd.'s risk perception and other factors consider relevant by AUM Securities Pvt. Ltd., AUM Securities Pvt. Ltd. may be unable to inform the client of such variation, reduction or imposition in advance. AUM Securities Pvt. Ltd. shall not be responsible for such variation, reduction or imposition or loss of opportunity by client or client's inability to place orders.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">3. Applicable brokerage rate:</h4>
                    	<p>
                    	    AUM Securities Pvt. Ltd. will charge brokerage to client at a rate mutually agreed between them subject to minimum brokerage of Rs. 50/- per scrip or minimum Rs. 100/- per contract which ever is higher, however brokerage will always be charged within the limit prescribed by SEBI/exchange, AUM Securities Pvt. Ltd. may specify different brokerages for executing transaction for different clients.
                    	</p>
                    	<p>
                    	    In addition to brokerage AUM Securities Pvt. Ltd. will charge other charges like Transaction charges, stamp duty, service tax, security transaction tax (STT), SEBI tumover charges etc. as may be applicable from time to time.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">4. Imposition of penalty/delayed payment charges by either party:</h4>
                    	<p>
                    	    AUM Securities Pvt. Ltd. reserves its right to pass on any penalty charged by SEBI/Exchange as a result of any violation or non-compliance Committed by the client with respect to submitting wrong KYC information, trading & position violations, indulging in price rigging, abnormal & circular trading, creating artificial market, doing financial transactions using trading systems of the exchange etc.
                    	</p>
                    	<p>
                    	    After the introduction of T+1 settlement pay-in & pay-out takes place much faster then it used to take place. As per rule though AUM Securities Pvt. Ltd. needs to collect at least 10% upfront margin before execution of trade but for sake of convenience AUM Securities Pvt. Ltd. is not collecting margin but will collect 100% payment on execution of trade or maximum by next day evening. Simultaneously AUM Securities Pvt. Ltd. will release pay-out cheques (unless otherwise requested by client to withheld the same) on day of pay-out or maximum within one working day of pay-out or as per applicable rules from time to time.
                    	</p>
                    	<p>
                    	    AUM Securities Pvt. Ltd. will charge delayed payment charges (DPC) @ 15% p.a. (subject to minimum of Rs. 50/- per scrip) on a daily basis on a sum due from date of trade to cheque realization date. The client understands that such DPC is deterrent in nature and as such AUM Securities Pvt. Ltd. can not be assumed to be financing/funding the client's settlement obligations.
                    	</p>
                    	<p>
                    	    AUM Securities Pvt. Ltd. reserves its right to change the DPC rate at its sole discretion without assigning any reason thereof. any change in DPC shall be communicated to client from time to time.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">5. The right to sell clients' securities or sell clients' positions, without giving notice to client, on account of non-payment of clients'dues</h4>
                    	<p>
                    	    The client shall ensure timely availability of funds/securities in form & manner at designated time & in designated bank & depository account for meeting his pary-in obligation of funds/securities.
                    	</p>
                    	<p>
                    	    AUM Securities Pvt. Ltd. reserves its rights to liquidateldose out all or any of the cilents' position without giving notice to the client for non- payment of margins or other amounts including the pay-in obligation, out standing debts etc & adjust the proceeds of such liquidations/close-out, if any against the client's liabilities/obligation, all such liquidations/closing out shall be done by AUM Securities Pvt. Ltd. on the best effort basis & while doing so, if any surplus left, the same will be credited to the client's account & any losses & financial charges on account of such liquidations/closing out shall be charged to & bome entirely by client.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">6. Shortages in obligations arising out of internal meeting of trades</h4>
                    	<p>
                    	    Internal shortages arises when both the buyer & seller of a scrip (Other then T2T & Z group) is clients of AUM Securities Pvt. Ltd. & the seller fails to deliver scrip to fulfill his settlement obligation.
                    	</p>
                    	<p>
                    	    In such case, AUM Securities Pvt. Ltd. will purchase the said scrip on T+3 day, which is the auction day on the exchange, on behalf of seller to make available the delivery of the said securities to the buyer.
                    	</p>
                    	<p>
                    	    If securities can not be purchased from the market due to any force majeure condition, then all shortages not bought-in are deemed to be closed out and short delivering seller client will be debited at the higher of highest price recorded in the scrip from the trading day on which the transaction took place up to a day prior to the day of auction i.e. pay-in day or 20% above the closing price on the day prior to the day of auction ie. pay-in day.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">7. Conditions under which client may not be allowed to take further position or the broker may close the existing position of the client</h4>
                    	<p>
                    	    The AUM Securities Pvt. Ltd., may at its sole discretion may reduce/restrict client to take further position or may close the existing position of client without any prior intimation/notice due to all or any of the following:-
                    	</p>
                    	<p>
                    	    a) Shortage of margin amount
                    	</p>
                    	<p>
                    	    b) Any restrictions in relation to volume of trading/outstanding business or margin stipulated by the exchange, clearing corporation/clearing house and/or the AUM Securities Pvt. Ltd..
                    	</p>
                    	<p>
                    	    c) Delay by clients in meeting his obligations/dues to AUM Securities Pvt. Ltd. and/or the clearing house
                    	</p>
                    	<p>
                    	    d) Observing/discovery any abnormal behavior/action/deed/trading pattern of the clients dealing with AUM Securities Pvt. Ltd., for example repeated cheque bouncing, frequent non-fulfillment of sell obligation etc
                    	</p>
                    	<p>
                    	    e) Any regulatory action taken by any regulatory authority on client
                    	</p>
                    	<p>
                    	    f) Abnormal volatility in the market or political/financial instability in the country
                    	</p>
                    	<p>
                    	    g) In view of impending price sensitive announcements by the exchange listed company
                    	</p>
                    	<p>
                    	    h) Scrip which is re listed and where the circuit filters are not applicable on the day of re listing
                    	</p>
                    	<p>
                    	    i) Any extra ordinary event warranting such action
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">8. Temporarily suspending or closing a client's account at the Client's request</h4>
                    	<p>
                    	    1. Client account will be temporarily suspended if a client fails to submit details pertaining to KYC or any other details sought by AUM Securities Pvt. Ltd. also AUM Securities Pvt. Ltd. will withheld funds and securities pay-out if AUM Securities Pvt. Ltd. has a reason to take such action which may arise due to the alerts generated by the surveillance system of the AUM Securities Pvt. Ltd.. The account of such clients will remain
                    	</p>
                    	<p>
                    	    2. Client's account will be temporarily closed at client's request when client will intimate the AUM Securities Pvt. Ltd. to do so in writing
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">9. Deregistering a client</h4>
                    	<p>
                    	    Client will be debarred from doing a business or client will be deregistered due to all or any one of the following:
                    	</p>
                    	<p>
                    	    a) If client fails to meet his financial obligations/dues to AUM Securities Pvt. Ltd.
                    	</p>
                    	<p>
                    	    b) The client become un-discharged insolvent
                    	</p>
                    	<p>
                    	    c) The client applies to be adjudicated as an insolvent
                    	</p>
                    	<p>
                    	    d) The client being declared a defaulter by any of the regulatory bodies of the country or under any law being in force
                    	</p>
                    	<p>
                    	    e) The client has found to be of unsound mind by a court of competent jurisdiction and the findings is in force
                    	</p>
                    	<p>
                    	    f) The client has been convicted by a court of any offence involving turpitude.
                    	</p>
                    	<p>
                    	    g) If client is found to be indulging (directly or indirectly) in to any act or carry out any transaction or any transactions which are in violation of Acts, Rules, Regulations, Bye-laws & circulars governing security transactions
                    	</p>
                    	<p>
                    	    h) If client fall to give any information which is elther required by the AUM Securities Pvt. Ltd./exchange/SEBI on the specific written direction of any statutory legal authority/regulatory authority
                    	</p>
                    	<p>
                    	    i) In case of dispute with any client due to any reason, AUM Securities Pvt. Ltd. will hold payments /securities of the client till AUM Securities Pvt. Ltd. satisfies itself or til arbitration award is awarded by arbitration bench of exchange/any court & such dient's account will not be reactivated by AUM Securities Pvt. Ltd.
                    	</p>
                    	<p>
                    	    j) If particulars/information/statements given by client in KYC are found to be Incorrect or false or untrue or misleading or misrepresenting or any particulars/ information/statements have been suppressed or omitted there from
                    	</p>
                    	<p>
                    	    k) The client makes voluntary written request to de-register himself
                    	</p>
                    	<p>
                    	    l) The death of the client
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">10. Treatment of inactive dormant account</h4>
                    	<p>
                    	    AUM Securities Pvt. Ltd. will treat client account as inactive if client has not executed a single trade in a year. Such dient's alc will be reactivated after due verification and on receiving a request letter from client to restart the business along with his/her latest financial details & a full cheque for the purchase he/she wants to make.
                    	</p>
                    	<p>
                    	    As AUM Securities Pvt. Ltd. makes payments to clients on T+1 basis and client being a known entity, AUM Securities Pvt. Ltd. will not hold payments of such clients.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">11. Disclosure-Pro-Account Trading</h4>
                    	<p>
                    	    As required by SEBI Circular No. SEBI/MRD/SE/Cir-42/2003 dated 19/11/2003, AUM Securities Pvt. Ltd., hereby discloses that it undertakes proprietary trading as well as client based trading from time to time.
                    	</p>
                    	<p>
                    	    The above policies & procedures are adopted by AUM Securities Pvt. Ltd. & are Subject to change/updation from time to time & cdients are requested to abide by the same
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">FOR AUM Securities Pvt. Ltd.</h4>
                    	<p>
                    	    sd/-
                    	</p>
                    	<p>
                    	    Director/Authorised Signatory
                    	</p>
                    	<p style="margin-top:100px;">
                    	    I/WE hereby acknowledge that I/WE have received, read & understood policies & procedures of <b>AUM Securities Pvt. Ltd.</b> with respect to dealing with them in security markets and state that I'we will strictly abide by the conditions laid in this policy. 
                    	</p>
                    	<p>
                    	    Also I/We agree not to call in to question the validity, enforceability & applicability of any provisions/clauses of this policy These policies & procedures may be amended unilaterally by <b>AUM Securities Pvt. Ltd.</b>, provided the amendment is inform to melus These policies & procedures shall always be read along with the agreement & shall be compulsorily referred to while deciding any disputes or claim between melus & <b>AUM Securities Pvt. Ltd.</b> before any regulator or arbitrator or court of law
                    	</p>
                    	
                    	<p style="margin-top:50px;">
                    	    Customer's signature (if partner. corporate or other signatory then attest with company seal)
                    	</p>
                    	<p>
                    	    Date:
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
        							<div class="check-box">
        								<input class="check" type="checkbox" id="checkbox1" checked>
        								<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>
        							</div>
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