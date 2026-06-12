@extends('layouts.app')
@section('title', 'Terms of Use – Legal Disclaimer & User Agreement | AUM Securities')

@section('meta_description', 'Review the Terms of Use governing access to AUM Securities’ website and services. Understand user rights, responsibilities, and compliance guidelines.')

@section('meta')
    <meta name="description" content="Review the Terms of Use governing access to AUM Securities’ website and services. Understand user rights, responsibilities, and compliance guidelines.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Terms Of Use
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Terms Of Use</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Terms of Use – User Agreement & Service Conditions</h1>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'disclaimer' ? 'active' : '' }}" href="{{ route('disclaimer') }}">Disclaimer</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'terms_of_use' ? 'active' : '' }}" href="{{ route('terms_of_use') }}">Terms Of Use</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rules_and_regulations' ? 'active' : '' }}" href="{{ route('rules_and_regulations') }}">Rules & Regulations</a></li>
                <li><a class="{{ Route::currentRouteName() == 'disclosure' ? 'active' : '' }}" href="{{ route('disclosure') }}">Disclosure</a></li>
                <li><a class="{{ Route::currentRouteName() == 'grievances' ? 'active' : '' }}" href="{{ route('grievances') }}">Grievances</a></li>
                <li><a class="{{ Route::currentRouteName() == 'sebi_scores' ? 'active' : '' }}" href="{{ route('sebi_scores') }}">SEBI Scores</a></li>
            </ul>
        </div>
    </section>
    <section class="knowledge-list-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="open-account-info">
                    	<p>
                    		The Client shall immediately notify the Member in writing, delivered via-e-mail and Registered AD, if the Client becomes aware of any loss, theft or unauthorized use of the Client's Security code (s) and account number or any failure by the Client to receive the confirmation of an execution including the contract note for the same; or any receipt by the Client of confirmation of an order and/or execution which the Client did not place; or any inaccurate information in the Client's account balances, securities position, or transaction history. In the case where the Client notifies such loss, theft or unauthorized use of the Client's Security code (s) password and account number to the Member, it shall suspend the use of the account of the Client, however the Client shall be responsible and liable for all transaction that are carried out by using the Client password. When any of the above circumstances occur, neither the Member nor any of its officers, directors, employees, agents or subsidiaries will have any responsibility or liability to the Client or to any other person whose claim may arise through the Client with respect to any circumstance described above.
                    	</p>
                    	
                    	<strong>Password Protection</strong>
                    	<p>
                    	    We give you a unique user name and two passwords for transaction purposes. When you place an order we ask you for the transaction password, which authenticates your identity from our highly secured database. The system also has a feature, which automatically expires your transaction password in 30 days. This would mean we force you to change your password every month for ensuring high security for all your transactions. You can also change your password online at any time. In addition, you can use the Log Off button located throughout the site to securely exit your account without closing your browser.
                    	</p>
                    	
                    	<strong>Internet Scanners and Intrusion Detection System</strong>
                    	<p>
                    	    The system maintains a database of attack signatures which is continuously updated and against which it will scan all incoming traffic to detect any malicious activity or hacking attempts into the site. In the event of a possible attack, it will terminate that session, log the attack details and also alert the administrator.
                    	</p>
                    	
                    	<strong>Identity Protection</strong>
                    	<p>
                    	    Please do not reply/respond to any communication, including email, SMS or phone call informing you that your accounts will be closed unless you provide your personal information by responding to such communication or other email address/website/mobile number/phone number, or any communication requiring furnishing of any information personal or otherwise, and representing to be from AUM Securities Pvt. Ltd.
                    	</p>
                    	<p>
                    	    Avoid sending or furnishing personal and financial information on email. Also prior to providing any information (financial or personal) on a website, verify the bonafides of the website, its address and of the owners/operators of such websites. Make sure that the URL (Uniform Resource Locator) that appears in the "address" or "location" box on your browser window is the one you wish to access.
                    	</p>
                    	
                    	<strong>Surveillance</strong>
                    	<p>
                    	    AUM Securities Pvt. Ltd. has a very scientific risk management system in place. The company has a separate surveillance and monitoring department, where highly efficient and experienced personnel are in charge of close monitoring of terminal operations throughout the trading hours. Each and every branch/franchisee is under continuous watch as regards exposures, margins, timely payment of cash and shares, turnover, mark to market profits/losses and so on.
                    	</p>
                    	<p>
                    	    If you do not agree to any of the terms mentioned in this agreement, you should exit the site.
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