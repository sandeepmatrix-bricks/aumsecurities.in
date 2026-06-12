@extends('layouts.app')
@section('title', 'Regulatory Disclosures & Compliance Statements | AUM Securities')

@section('meta_description', 'Mandatory regulatory disclosures and compliance information published under SEBI and exchange guidelines, ensuring transparency and ethical market practices.')

@section('meta')
    <meta name="description" content="Mandatory regulatory disclosures and compliance information published under SEBI and exchange guidelines, ensuring transparency and ethical market practices.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Disclosure
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Disclosure</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Disclosures – Regulatory & Compliance</h1>
    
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
                    		Research Reports that are published by AUM Securities Private Limited (hereinafter referred to as “ASPL”) are for private circulation only. ASPL is a registered Research Analyst under SEBI (Research Analyst) Regulations, 2014 having Registration no. INH000001766. ASPL is also a registered Stock Broker with National Stock Exchange of India Limited , BSE Limited ,Metropolitan Stock Exchange of India Limited , Multi Commodity Exchange of India Limited , National Commodity and Derivative Exchange Limited and Indian Commodity Exchange Limited in cash and Equity and Commodities derivatives segments.
                    	</p>
                    	<p>
                    		ASPL has other business divisions with independent research teams separated by Chinese walls, and therefore may, at times, have different or contrary views on stocks and markets.
                    	</p>
                    	<p>
                    		ASPL or its associates have not been debarred / suspended by SEBI or any other regulatory authority for accessing / dealing in securities Market. ASPL, its associates or analyst or his relatives do not hold any financial interest (Except Investment) in the subject company. ASPL or its associates or Analyst do not have any conflict or material conflict of interest at the time of publication of the research report with the subject company. ASPL or its associates or Analyst or his relatives may or may not hold beneficial ownership of 1% or more in the subject company at the end of the month immediately preceding the date of publication of this research report.
                    	</p>
                    	<p>
                    		ASPL or its associates / analyst has not received any compensation / managed or co-managed public offering of securities of the company covered by Analyst during the past twelve months. ASPL or its associates have not received any compensation or other benefits from the company covered by Analyst or third party in connection with the research report. Analyst has not served as an officer, director or employee of Subject Company . ASPL / analyst has not been engaged in market making activity of the subject company.
                    	</p>
                    	<p>
                    		<b>Analyst Certification:</b> The research analysts and authors of these reports, hereby certify that the views expressed in this research report accurately reflects my/our personal views about the subject securities, issuers, products, sectors or industries. It is also certified that no part of the compensation of the analyst(s) was, is, or will be directly or indirectly related to the inclusion of specific recommendations or views in this research. The analyst(s) principally responsible for the preparation of this research report and has taken reasonable care to achieve and maintain independence and objectivity in making any recommendations.
                    	</p>
                    	
                    	<strong>Disclaimer</strong>
                    	<p>
                    	    This report is for the personal information of the authorized recipient and does not construe to be any investment, legal or taxation advice to you. ASPL is not soliciting any action based upon it. Nothing in this research shall be construed as a solicitation to buy or sell any security or product, or to engage in or refrain from engaging in any such transaction. In preparing this research, we did not take into account the investment objectives, financial situation and particular needs of the reader.
                    	</p>
                    	<p>
                    	    This research has been prepared for the general use of the clients of ASPL and must not be copied, either in whole or in part, or distributed or redistributed to any other person in any form. If you are not the intended recipient you must not use or disclose the information in this research in any way. Though disseminated to all the customers simultaneously, not all customers may receive this report at the same time. ASPL will not treat recipients as customers by virtue of their receiving this report. This report is not directed or intended for distribution to or use by any person or entity resident in a state, country or any jurisdiction, where such distribution, publication, availability or use would be contrary to law, regulation or which would subject ASPL & its group companies to registration or licensing requirements within such jurisdictions.
                    	</p>
                    	<p>
                    	    The report is based on the information obtained from sources believed to be reliable, but we do not make any representation or warranty that it is accurate, complete or up-to-date and it should not be relied upon as such. We accept no obligation to correct or update the information or opinions in it. ASPL or any of its affiliates or employees shall not be in any way responsible for any loss or damage that may arise to any person from any inadvertent error in the information contained in this report. ASPL or any of its affiliates or employees do not provide, at any time, any express or implied warranty of any kind, regarding any matter pertaining to this report, including without limitation the implied warranties of merchantability, fitness for a particular purpose, and non-infringement. The recipients of this report should rely on their own investigations.
                    	</p>
                    	<p>
                    	    This information is subject to change without any prior notice. ASPL reserves its absolute discretion and right to make or refrain from making modifications and alterations to this statement from time to time. Nevertheless, ASPL is committed to providing independent and transparent recommendations to its clients, and would be happy to provide information in response to specific client queries.
                    	</p>
                    	<p>
                    	    Before making an investment decision on the basis of this research, the reader needs to consider, with or without the assistance of an adviser, whether the advice is appropriate in light of their particular investment needs, objectives and financial circumstances. There are risks involved in securities trading. The price of securities can and does fluctuate, and an individual security may even become valueless. International investors are reminded of the additional risks inherent in international investments, such as currency fluctuations and international stock market or economic conditions, which may adversely affect the value of the investment. Opinions expressed are subject to change without any notice. Neither the company nor the director or the employees of ASPL accept any liability whatsoever for any direct, indirect, consequential or other loss arising from any use of this research and/or further communication in relation to this research. Here it may be noted that neither ASPL, nor its directors, employees, agents or representatives shall be liable for any damages whether direct or indirect, incidental, special or consequential including lost revenue or lost profit that may arise from or in connection with the use of the information contained in this report.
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