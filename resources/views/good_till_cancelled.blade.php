@extends('layouts.app')
@section('title', 'Good Till Cancelled (GTC) Order Policy – Trading Instructions | AUM Securities')

@section('meta_description', 'Understand the Good Till Cancelled (GTC) order validity policy for trading on NSE and BSE. Learn how to place long-duration orders efficiently with AUM Securities.')

@section('meta')
    <meta name="description" content="Understand the Good Till Cancelled (GTC) order validity policy for trading on NSE and BSE. Learn how to place long-duration orders efficiently with AUM Securities.">
@endsection
@section('content')


    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Good till Cancelled Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Good till Cancelled Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Good Till Cancelled (GTC) Orders – Smart Order Validity for Active Traders</h1>
    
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
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>Good till Cancelled Policy</strong></h3><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>BACKGROUND</strong></h5><br><br>
                    <p>
                        Exchanges vide it’s circular NSE/INSP/62528 dated June 21, 2024 and 20240622-2 dated June 22, 2024. Pertaining to ‘Policy on Handling of Good Till Cancelled Orders offered by Members to Clients’ mandated trading members to formulate a policy in case they offer “Good Till Cancelled” / “Good Till Triggered” orders or orders of similar type.
                    </p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>SCOPE:</strong></h5><br><br>
                    <p>
                        The Exchanges have stated that the policy shall include – 
                    </p>
                    <p class="custom-bullet custom-ul">Details of Good Till Cancelled/Good Till Triggered/orders of similar type provided by member including its validity.</p>
                    <p class="custom-bullet custom-ul">Manner of handling of such orders in case of corporate actions (e.g. cancellation, price reset, retaining, etc. for the unexecuted orders).</p>
                    <p class="custom-bullet custom-ul">Provide timeline within which the member shall intimate their clients about details of upcoming corporate actions applicable for such unexecuted orders of clients, which shall not be later than one day prior to the ex-date of the corporate action.</p>
                    <br>

                    <p class="custom-ul"><strong style="border-bottom: 2px solid black;">Details of Good Till Cancelled/Good Till Triggered/orders –</strong></p><br>

                    <p>
                        <strong> a.</strong> The GTDt feature is available to all users who have a valid and active trading account for Equity and Derivative segment. Users must comply with the terms and conditions set forth by the trading platform and the regulatory authorities governing equities and derivatives trading. All securities in BSE & NSE except securities in debt segment, NCD, Bonds and illiquid securities are eligible for placing GTDt orders.
                    </p>
                    <p class="custom-ul1">i. Clients can also place GTDt Buy and Sell (sell - Open position only) order under E-Margin Product.</p>
                    <p class="custom-ul1">ii. Stop loss orders can also be placed with GTDt validity.</p>
                    <p class="custom-ul1">iii. Clients can modify the quantity or limit price of a GTDt order. Clients can modify the order only when the order is in 'Ordered status' (during market hours) or 'Requested status' (after market hours). “GTDt Blocked” orders cannot be modified but can only be cancelled.</p>
                    <p class="custom-ul1">iv. Orders with GTDt validity can be placed both during the market hours as well as post market hours.</p>

                    <br>
                    <p>
                        <strong>b. Order Validity</strong><br><br>
                        The GTDt order will remain and be carried forward in the system over a period of time until:
                    </p>
                    <p class="custom-ul1">The order is fully executed; or</p>
                    <p class="custom-ul1">The order is withdrawn or cancelled; or</p>
                    <p class="custom-ul1">The order is automatically and permanently cancelled as provided in clauses below; or</p>
                    <p class="custom-ul1">The expiry of the order or the validity period of 180 days, whichever is earlier.</p>

                    <br>
                    <p>
                        <strong>c. Order Expiry and Validity</strong><br><br>
                        - The GTD order expiry date is mandatory and must be submitted with the order entry.<br>
                        - The number of valid days for the GTD order depends on expiry date or on execution / cancellation / system rejection / margin or price changes and other operational or market risks. The maximum validity period of an order is:
                    </p>
                    <p class="custom-ul1">180 days from the date of placing the order; or</p>
                    <p class="custom-ul1">Expiry date of an order; whichever is earlier.</p>

                    <br>
                    <p>
                        <strong>d. Automatic Cancellation of Orders</strong><br><br>
                        The GTDt orders will be cancelled automatically and permanently when any of the following events occur:
                    </p>
                    <p class="custom-ul1">a) The order value of the GTD order exceeds the available trading limit when the order is released to the Exchange.</p>
                    <p class="custom-ul1">b) Trading limit or balance is insufficient for the GTD order at the point of release to the Exchange.</p>
                    <p class="custom-ul1">c) The specific counter in relation to the GTD order is suspended from trading or due to the impact of corporate action.</p>
                    <p class="custom-ul1">d) The price of the GTD order is outside the range of price limit.</p>
                    <p class="custom-ul1">e) At the end of the last business day upon the expiry date.</p>
                    
                    <br>
                    <p>
                        <strong>e.</strong>
                        GTDt is an order facility through which a client can place buy and sell limit orders in shares, index futures & index options specifying the period for which the order instruction is valid. The period selected by the client shall be within the maximum validity date defined by KSSB. Since the client has the right to define the validity date (“order validity date”), this order type is called a Good Till Date (GTDt) order.
                    </p>
                    
                    <p><br>
                        <strong>f.</strong>
                        All existing and new clients of KSSB who are eligible to trade in Equity Cash product & Derivatives can avail GTDt facility for order placement.
                    </p>
                    
                    <br>
                    <p>
                        <strong>g. </strong>
                        The facility of placing a GTDt order is available in Equity Cash product, Index futures, Index Options, and E-Margin (MTF) product only. It is not available for other products like Margin, Spot, etc. As and when GTDt orders are introduced in new segments, the same shall be displayed through the KSSB website and subsequently updated in the policy.
                    </p>
                    
                    <br>
                    <p>
                        <strong>h.</strong>
                        GTDt orders can only be placed by specifying a limit price. GTDt orders cannot be placed at market price.
                    </p>
                    
                    <br>
                    <p>
                        <strong>i. </strong>
                        If a GTDt order is not executed for the entire quantity, KSSB is authorised to place fresh orders for the unexecuted quantity for the client on subsequent trading days till the entire quantity is executed or till the validity expires, whichever is earlier. This feature permits the client to specify the number of days during which the client intends to place the orders.
                    </p>
                    
                    <br>
                    <p>
                        <strong>j. </strong>
                        Client shall ensure that necessary funds/margins are available to place GTDt orders in their account for the unexecuted quantity of the order.
                    </p>
                    
                    <br>
                    <p>
                        <strong>k. </strong>
                        In case the GTDt order validity date falls on a non-trading day, the order is expired by KSSB on the last trading day which falls prior to such order valid date which is a non-trading day. Post the expiry, the status of the GTDt order is updated as Expired (Closed).
                    </p>
                    
                    <br>
                    <p>
                        <strong>l. </strong>
                        Once a client has placed a GTDt order, KSSB will place orders for the unexecuted quantity of the GTDt order for all the days during the validity period or till the quantity is fully executed or cancelled or rejected due to any reason. Clients may log in only to check the status of such orders.
                    </p>
                    
                    <br>
                    <p>
                        <strong>m. </strong>
                        For the unexecuted quantity, orders shall be placed daily as overnight orders during the validity period, i.e., until the order validity date is less than or equal to the next trade date provided such GTDt order remains unexecuted and is not cancelled, nor rejected due to any reason. The orders would be placed on these dates provided they are trading days.
                    </p>
                    <br>
                        <h5 class="custom-ul3"><strong style="border-bottom: 2px solid black;"> 1. Client Responsibilities</strong></h5><br>
                    <p>
                        The GTDt order will not be checked and rejected by the system for any Corporate Actions (e.g., Capital Reduction, Capital Restructuring, Right Issue, Bonus, and Split etc.) announced during the validity period of the GTDt order. It is the duty and responsibility of the Client to monitor Corporate Actions for their GTDt order and cancel or amend the order if required, as Corporate Actions normally involve change of price and/or quantity on ex-date. KSSB shall not be liable or held responsible for any failure to provide such notifications or any consequences arising therefrom.<br>
                        Users are responsible for ensuring the accuracy and completeness of the order details, including the GTDt expiration date. The GTDt order requires cash/(Limit) up front, and the Client must ensure that there is sufficient cash (Limit).
                    </p>
                    
                    <br>
                    
                    <h5 class="custom-ul3"><strong style="border-bottom: 2px solid black;"> 2. Handling of GTDt orders in case of corporate actions :</strong></h5><br>
                    <p>
                        Post Corporate Action, GTDt orders will be validated against DPR (Daily Price Range) sent by the exchange. Before revalidating the order for next trading day (post corporate action), the system will check for circuit limits and daily price range and would validate orders only within the circuit limit and daily price ranges.<br>
                        The orders which fail in circuit check and daily price range for the next day pumping would be kept in system in “GTDt Blocked” status for retry on subsequent trading day.
                    </p>
                    
                    <br>
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>POLICY COMMUNICATION</strong></h5><br><br>
                    <p>
                        The said policy shall be made part of the Account Opening Form/Kit under heading “Policy on Handling of Good Till Cancelled Orders of Client” of Policy and Procedures document and shall also be displayed on the website.
                    </p>
                    
                    <br>
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong> POLICY REVIEW</strong></h5><br><br>
                    <p>
                        The said policy shall be reviewed on an annual basis or when you are require.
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
        list-style-type: none;
        padding-left: 40px;
        margin-bottom: 0.5rem;
        position: relative;
    }

    .custom-ul1::before {
        content: "–";
        position: absolute;
        left: 20px;
        color: #116A9A;
    }

    .custom-ul2 {
        list-style-type: disc;
        padding-left: 60px;
        margin-bottom: 1rem;
    }

    .custom-ul li {
        margin-bottom: 5px;
    }
    
    .custom-ul3 {
        padding-left: 60px;
    }
</style>

@endsection
