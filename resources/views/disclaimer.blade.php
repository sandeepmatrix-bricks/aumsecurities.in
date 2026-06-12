@extends('layouts.app')
@section('title', 'Disclaimer – Investment Risk & Policy Information | AUM Securities')

@section('meta_description', 'Read the official disclaimer outlining investment risks, data accuracy, and regulatory compliance policies for all products and services offered by AUM Securities.')

@section('meta')
    <meta name="description" content="Read the official disclaimer outlining investment risks, data accuracy, and regulatory compliance policies for all products and services offered by AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Disclaimer
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Disclaimer</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Disclaimer – AUM Securities Terms, Policies & Legal Information</h1>
    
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
                    		You agree and understand that the information and material contained in this website implies and constitutes your consent to the terms and conditions mentioned below. You also agree that AUM SECURITIES PRIVATE LIMITED (ASPL) can modify or alter the terms and conditions of the use of this service without any liability.
                    	</p>
                    	<p>
                    		ASPL reserves the right to decide the criteria based on which customers would be allowed to avail its services. The content of the site and the interpretation of data are solely the personal views of the contributors.
                    	</p>
                    	<p>
                    		ASPL reserves the right to make modifications and alterations to the content of the website. Users are advised to use the data for the purpose of information only and rely on their own judgments while making investment decisions. The investments discussed or recommended may not be suitable for all investors.
                    	</p>
                    	<p>
                    		ASPL does not guarantee the timeliness, accuracy or quality of the electronic content. The content of the website cannot be copied, reproduced, republished, uploaded, posted, transmitted or distributed for any non-personal use without obtaining prior permission from ASPL. We reserve the right to terminate the accounts of subscribers/customers, who violate the proprietary rights, in addition to necessary legal action.
                    	</p>
                    	<p>
                    	    ASPL and its owners/affiliates are not liable for damages (monetary or otherwise) caused by any performance, failure of performance, error, omission, interruption, deletion, defect, delay in transmission or operations, computer virus, communications line failure, and unauthorized access to the personal accounts.
                    	</p>
                    	<p>
                    	    ASPL is not responsible for any technical failure or malfunctioning of the software or delays of any kind. We are also not responsible for non-receipt of registration details or e-mails. Users shall bear all responsibility of keeping the password secure. ASPL is not responsible for the loss or misuse of the password. ASPL is not responsible for the content of any of the linked sites. By providing access to other web-sites ASPL is neither recommending nor endorsing the content available in the linked websites. You agree that the information gathered from your profile will be used to enhance your experience on the website. We will not rent or sell the profile/contents to any third party. In case of a contest or a promotion scheme, we will not share the user profile with the sponsors In the event of necessary credit checks and collection of payments, ASPL can disclose such information to other authorities in good faith.
                    	</p>
                    	<p>
                    	    The client may transmit orders and other instructions to ASPL or the sub-broker/authorized person, as applicable, via telephone at the designated contact number, in writing, through the designated email, or by personally visiting the designated office. The client hereby acknowledges and agrees that ASPL or the exchange shall not be liable for the non-execution of any orders resulting from the suspension, interruption, or malfunction of online or offline trading services, disruptions or congestion in communication networks, hardware or software issues, or any electronic trading failures beyond the control of AUM Securities Private Limited or the exchange.
                    	</p>
                    	<p>
                    	    ASPL will use all or any part of the service and change terms without any obligation ASPL is not in any manner answerable, responsible or liable to any person or persons for any acts of omissions or commission, errors, mistakes and/or partners, agents, associates, etc., of any of the Rules, regulations, bye-laws of the Exchanges as BSE, NSE, MCX or SEBI Act or any other laws in force from time to time.
                    	</p>
                    	<p>
                    	    ASPL is not answerable, responsible or liable for any information on this website or for any services rendered by our employees, our servants and us. This website is for the exclusive purpose of transactions to be carried out within the territorial jurisdiction of India and all such transactions shall be governed by the laws in India. Notice is hereby given that Non-Resident Indians (NRI's) and Foreign Nationals accessing this web site and opting to transact thereon shall do so after due verification at their end of their eligibility to do so.
                    	</p>
                    	<p>
                    	    ASPL undertakes no responsibility for such pre-eligibility of qualification on part of Non-Resident Indians (NRI's) or Foreign Nationals to transact on this website. If you do not agree to any of the terms mentioned in this agreement, you should exit the site.
                    	</p>
                    	<p>
                    	    Investment in Securities market are subject to market risks. Read all the related documents carefully before investing. Please read the Do’s and Don’ts Prescribed by the Commodity Exchange before trading. Opening of account will not guarantee allotment of shares in IPO. Investors are requested to do their own due diligence before investing in any IPO. The securities quoted are exemplary and are not recommendatory. BSE Member ID: 3300; NSE MEMEBR ID: 08066; CDSL Member ID: XXXX; MCX Member ID: XXXX Mutual Fund ARN: 295791; Mutual Fund Investments are subject to market risks. Please read the offer documents carefully before Investing.” Regd. Office: 806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097.
                    	</p>
                    	
                    	<!--<h2 class="wow fadeInUp animated mT50">Terms & Conditions for Insurance with Account Opening</h2>
                    	<p class="custom-bullet">
                    	    The personal insurance cover of Rs 50,000 for accidental and Rs 5,00,000 cover in the case of death, will last for a period of one year from the date of account opening.
                    	</p>
                    	<p class="custom-bullet">
                    	    The client can claim the insurance amount subject to Rs 50,000 in a year or till the amount gets exhausted, whichever is earlier.
                    	</p>
                    	<p class="custom-bullet">
                    	    Conditions applied include:
                    	</p>
                    	<p>
                    	    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>1.</b> An individual opening an account with AUM Securities should be above 18 and less than 65 years of age.
                    	</p>
                    	<p>
                    	    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>2.</b> A credit of Rs 5,000 should be maintained for 7 working days from the day the Trading Account is activated.
                    	</p>-->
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