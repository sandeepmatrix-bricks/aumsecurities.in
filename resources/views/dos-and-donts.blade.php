@extends('layouts.app')
@section('title', 'Investor Do’s and Don’ts – Safe Trading Guidelines | AUM Securities')

@section('meta_description', 'Follow essential investor do’s and don’ts to ensure secure and compliant trading. AUM Securities promotes transparent and responsible investing practices.')

@section('meta')
    <meta name="description" content="Follow essential investor do’s and don’ts to ensure secure and compliant trading. AUM Securities promotes transparent and responsible investing practices.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Dos & Don'ts
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Dos & Don'ts</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Investor Do’s and Don’ts – Essential Guidelines for Safe Market Participation</h1>
    
    <section class="knowledge-list-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="open-account-info">
                        <h2 class="wow fadeInUp animated">Dos and Don'ts While Dealing With Investment Advisor</h2>
                        
                        <h4 class="wow fadeInUp animated">Dos</h4>
                    	<p>
                    		1. Always deal with SEBI registered Investment Advisers.
                    	</p>
                    	<p>
                    		2. Check for SEBI registration number. Please refer to the list of all SEBI registered Investmen Advisers which is available on SEBI website in the following link: <a href="https://www.sebi.gov.in/sebiweb/other/OtherAction.do?doRecognisedFpi=yes&intmId=13" target="_blank">https://www.sebi.gov.in/sebiweb/other/OtherAction.do?doRecognisedFpi=yes&intmId=13</a>
                    	</p>
                    	<p>
                    		3. Ensure that the Investment Adviser has a valid registration certificate.
                    	</p>
                    	<p>
                    		4. Pay only advisory fees to your Investment Adviser. Make payments of advisory fees throug banking channels only and maintain duly signed receipts mentioning the details of you payments.
                    	</p>
                    	<p>
                    	    5. Always ask for your risk profiling before accepting investment advice. Insist that Investment Adviser provides advisory strictly on the basis of your risk profiling and take into account available investment alternatives.
                    	</p>
                    	<p>
                    	    6. Ask all relevant questions and clear your doubts with your Investment Adviser before acting on advice.
                    	</p>
                    	<p>
                    	    7. Assess the risk-return profile of the investment as well as the liquidity and safety aspects before making investments.
                    	</p>
                    	<p>
                    	    8. Insist on getting the terms and conditions in writing duly signed and stamped. Read these terms and conditions carefully particularly regarding advisory fees, advisory plans, category of recommendations etc. before dealing with any Investment Adviser.
                    	</p>
                    	<p>
                    	    9. Be vigilant in your transactions.
                    	</p>
                    	<p>
                    	    10. Approach the appropriate authorities for redressal of your doubts/grievances. Inform SEBI about Investment Advisers offering assured or guaranteed returns.
                    	</p>
                    	
                    	<h4 class="wow fadeInUp animated mT50">Don'ts</h4>
                    	<p>
                    	    11. Do not deal with unregistered entities.
                    	</p>
                    	<p>
                    	    12. Don't fall for stock tips offered under the pretext of investment advice.
                    	</p>
                    	<p>
                    	    13. Do not give your money for investment to the Investment Adviser.
                    	</p>
                    	<p>
                    	    14. Don't fall for the promise of indicative or exorbitant or assured returns by the Investment Advisers. Don't let greed overcome rational investment decisions.
                    	</p>
                    	<p>
                    	    15. Don't get carried away by luring advertisements or market rumours.
                    	</p>
                    	<p>
                    	    16. Avoid doing transactions only on the basis of phone calls or messages from any Investment Adviser or its representatives.
                    	</p>
                    	<p>
                    	    17. Don't take decisions just because of repeated messages and calls by Investment Advisers.
                    	</p>
                    	<p>
                    	    18. Do not fall prey to limited period discount or other incentive, gifts, etc. offered by Investment Advisers.
                    	</p>
                    	<p>
                    	    19. Don't rush into making investments that do not match your risk taking appetite and investment goals.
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