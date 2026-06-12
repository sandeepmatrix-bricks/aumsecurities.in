@extends('layouts.app')
@section('title', 'IPO Investment in India | Apply for Upcoming & Ongoing IPOs – AUM Securities')

@section('meta_description', 'Track upcoming and ongoing IPOs, check issue details, and apply securely with AUM Securities. Simplify IPO investment with real-time insights and expert guidance.')

@section('meta')
    <meta name="description" content="Track upcoming and ongoing IPOs, check issue details, and apply securely with AUM Securities. Simplify IPO investment with real-time insights and expert guidance.">
@endsection

@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					IPO
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>IPO</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    

    <section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    	    
    		<div class="sec-title light mb-3">
    		    <h1>IPO (Initial Public Offer)</h1><br>
    			<h2><span>IPO Issues</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('current_issues_ipo_bse_nse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/Current Issues.png')}}" alt="Current IPO Issues Icon"></div>
    						<p>Current Issues</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('forthcoming_ipo_issues') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/Forthcoming Issues.png')}}" alt="Upcoming IPO Issues Icon"></div>
    						<p>Forthcoming Issues</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('closed_ipo_issues') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/Closed Issues.png')}}" alt="Closed IPO Issues Icon"></div>
    						<p>Closed Issues</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('new_listings_ipo_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/New Listings.png')}}" alt="New IPO Listings Icon"></div>
    						<p>New Listings</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    		</div>
    		<div class="sec-title light mb-3">
    			<h2><span>Performance</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('best_performers_ipo_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/Best Performance.png')}}" alt="Best Performing IPOs Icon"></div>
    						<p>Best Performance</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('ipo_performance_nse_bse') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/IPO Performance.png')}}" alt="IPO Performance Icon"></div>
    						<p>IPO Performance</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    		</div>
    		<div class="sec-title light mb-3">
    			<h2><span>News & Analysis</span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('nse_bse_ipo_news') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/IPO News.png')}}" alt="IPO News and Updates Icon"></div>
    						<p>IPO News</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('ipo_performance_research') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/IPO Analysis.png')}}" alt="IPO Analysis Icon"></div>
    						<p>IPO Analysis</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('ipo_draft_prospectus') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/Draft Prospectus.png')}}" alt="Draft Red Herring Prospectus Icon"></div>
    						<p>Draft Prospectus</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="https://ibbs.bseindia.com" target="_blank" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/ipo/IPO Bidding.png')}}" alt="IPO Bidding Icon"></div>
    						<p>IPO Bidding</p>
    						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_4243_171381" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="28">
                                    <rect width="28" height="28" fill="#C4C4C4"></rect>
                                </mask>
                                <g mask="url(#mask0_4243_171381)">
                                    <path d="M16.3332 21L14.6998 19.3083L18.8415 15.1667H4.6665V12.8333H18.8415L14.6998 8.69167L16.3332 7L23.3332 14L16.3332 21Z" fill="#5B6471"></path>
                                </g>
                            </svg>
    					</div>
    				</a>
    			</div>
    		</div>
    	</div>
    </section>
    <!--<section class="CTA-sec">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <h1>Get in touch with our expert financial advisors for your investment and insurance requirements.</h1>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/telephone.png')}}"/>Number: +91 8355843430</h4>-->
    <!--            <h4><img src="{{asset('public/frontend/images/investguru/big-envelope.png')}}"/>Support Email: info@aumsecurities.in</h4>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    
    <section class="fo-section py-4" style="background-color: #f8faff;">
      <div class="container">
    
        <h2 class="equity-title text-center mb-4">What is an IPO?</h2>
    
        <p class="equity-text">
          An IPO, i.e., Initial Public Offering, is a process through which a private company enters the share markets and lists its stocks on stock exchange and offers them to the public for the first time. By investing in an IPO, you get access to its growth journey before it hits the secondary market.  
        </p>

        <p class="equity-text">
          <b>IPO investment in India</b> has become a preferred choice for both new and experienced investors seeking <b>wealth creation opportunities</b>.
        </p>
    
        <br>
        <h2 class="equity-title text-center mb-4">Who Can Invest in IPOs in India?</h2>
    
        <p class="equity-text">
          Almost anyone with a Demat account and a PAN card can invest in <b>IPOs in India.</b> Here’s a quick overview:
        </p>
    
        <h3 class="equity-subtitle mt-4">Retail Individual Investors (RII)</h3>
        <p class="custom-bullet">
          Individuals applying for IPO shares worth up to <b>₹2 lakh</b>.
        </p>
    
        <h3 class="equity-subtitle mt-4">High-Net-Worth Individuals (HNI)</h3>
        <p class="custom-bullet">
          Investors looking to apply for shares worth more than ₹2 lakh.
        </p>
    
        <h3 class="equity-subtitle mt-4">Qualified Institutional Buyers (QIBs)</h3>
        <p class="custom-bullet">
          Includes institutions such as mutual funds, banks, insurance companies, and pension funds.
        </p>
    
        <h3 class="equity-subtitle mt-4">Employees and Existing Shareholders</h3>
        <p class="custom-bullet">
          Some IPOs offer special reservation or discount quotas for company employees or existing stakeholders.
        </p>
    
        <br>
        <h2 class="equity-title text-center mb-4">Benefits of IPO Investment</h2>
    
        <p class="equity-text">
          Investing in IPOs offers various advantages:
        </p>
    
        <p class="custom-bullet"><b>Early Entry:</b> Get on the ground level of the promising companies.</p>
        <p class="custom-bullet"><b>High Growth Potential:</b> Many IPOs deliver strong post-listing gains.</p>
        <p class="custom-bullet"><b>Diversification:</b> Add new sectors or industries to your portfolio.</p>
        <p class="custom-bullet"><b>Regulated Market:</b> IPOs are strictly regulated by SEBI, ensuring transparency.</p>
        <p class="custom-bullet"><b>Price Advantage:</b> Sometimes IPO shares are offered at lower valuations compared to post-listing prices.</p>
    
        <p class="equity-text mt-3">
          Make the most of these benefits with expert guidance from <b>AUM Securities</b> — your trusted partner for <b>IPO investment in India</b>.
        </p>
    
        <br>
        <h2 class="equity-title text-center mb-4">Why Apply for an IPO with <span class="text-gradient">AUM Securities</span>?</h2>
    
        <p class="equity-text">
          At AUM Securities, we make your <b>IPO investment journey</b> simple, secure, and successful.
        </p>
    
        <h3 class="equity-subtitle mt-4">Expert IPO Research</h3>
        <p class="custom-bullet">
          Access to in-depth IPO analysis, company reviews, and subscription trends.
        </p>
    
        <h3 class="equity-subtitle mt-4">Personalised Advice</h3>
        <p class="custom-bullet">
          We help match IPO opportunities to your financial goals.
        </p>
    
        <h3 class="equity-subtitle mt-4">Real-Time Alerts</h3>
        <p class="custom-bullet">
          Never miss an IPO with timely updates on opening dates, price bands, and allotments.
        </p>
    
        <h3 class="equity-subtitle mt-4">Easy Application Process</h3>
        <p class="custom-bullet">
          Apply for IPO online via UPI or ASBA — in just a few clicks.
        </p>
    
        <h3 class="equity-subtitle mt-4">SEBI-Registered & Trusted</h3>
        <p class="custom-bullet">
          Invest with confidence through a fully compliant and regulated platform.
        </p>
    
        
    
      </div>
    </section>
    
    <!-- === IPO Investment Workflow Section === -->
    <section class="fo-workflow-sec py-5" style="background-color:#cbe0f4;">
      <div class="container">
        <h2 class="text-center mb-5" style="font-size:28px; font-weight:700; background:linear-gradient(90deg,#1C6A9D 0%,#7A356B 98%); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
          How to Apply for an IPO in India
        </h2>
    
        <div class="timeline-horizontal d-flex flex-wrap justify-content-between align-items-start">
    
          <!-- Step 1 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-user-plus"></i>
            </div>
            <h5>Step 1</h5>
            <p>Open a Demat & Trading Account with AUM Securities.</p>
          </div>
    
          <!-- Step 2 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-search-dollar"></i>
            </div>
            <h5>Step 2</h5>
            <p>Browse ongoing IPOs and choose one that fits your goals.</p>
          </div>
    
          <!-- Step 3 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-clipboard-check"></i>
            </div>
            <h5>Step 3</h5>
            <p>Sell or hold based on your strategy once the company is listed. </p>
          </div>
    
         
        </div>
    
        <div class="mt-5">
          <p>
            Join thousands of smart investors across India who trust <b>AUM Securities</b> for their <b>IPO investments.</b>
          </p>
        </div>
      </div>
    </section>
<div class="faq-section mt-5">
    <h4>FAQs</h4>
    <div class="accordion" id="riskFaqs">

        <!-- Q1 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    What is an IPO (Initial Public Offering)?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    An IPO, or an Initial Public Offering, is the first time a private company offers its shares to the public and gets listed on a stock exchange in India.  
                    <br><br>
                    • It allows a company to raise capital from retail and institutional investors.  
                    <br>
                    • Once listed, the company’s shares can be freely bought and sold in the open market.  
                    <br>
                    • IPOs provide investors an opportunity to invest early in a growing company.  
                    <br>
                    • The process is regulated by SEBI (Securities and Exchange Board of India).  
                    <br><br>
                    AUM Securities helps investors access and apply for IPOs with ease, making IPO investment in India more convenient and transparent.  
                </div>
            </div>
        </div>

        <!-- Q2 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Why do companies issue an IPO?
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    Companies issue an IPO mainly to raise funds, improve visibility, and unlock value for early stakeholders.  
                    <br><br>
                    •  helps raise capital for expansion, debt repayment, or new projects.  
                    <br>
                    • Going public increases the company’s credibility and market presence.  
                    <br>
                    • It gives early investors and promoters a chance to partially exit their holdings.  
                    <br>
                    • Public companies often find it easier to raise future funds via equity.  
                    <br><br>
                    At AUM Securities, we guide investors through IPO investment opportunities from companies looking to grow and go public in India.  
                </div>
            </div>
        </div>

        <!-- Q3 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    How does the IPO process work in India?
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    The IPO process in India follows a structured plan governed by SEBI, ensuring transparency and investor protection.  
                    <br><br>
                    • The company files a Draft Red Herring Prospectus (DRHP) with SEBI for approval.  
                    <br>
                    • Once approved, the IPO dates and price band are announced.  
                    <br>
                    • Investors apply via ASBA (Applications Supported by Blocked Amount) through banks or brokers.  
                    <br>
                    • Allotment is done, and shares are credited to demat accounts before listing.  
                    <br><br>
                    AUM Securities simplifies the process of IPO for investors by providing seamless access to IPO through a trusted platform.  
                </div>
            </div>
        </div>

        <!-- Q4 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    What is the difference between a fixed-price IPO and a book-building IPO?
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    Both are the methods used to price IPO shares, but they differ in how the share price is determined and disclosed.  
                    <br><br>
                    • In a fixed-price IPO, the price is announced in advance and remains the same for all applicants.  
                    <br>
                    • In a book-building IPO, a price band is provided, and investors bid within the range.  
                    <br>
                    • The final price in book-building is determined based on demand and investor interest.  
                    <br>
                    • Book-building is the more common method used for larger IPOs in India today.  
                    <br><br>
                    AUM Securities helps you to understand IPO types and how to invest confidently based on your preferences.  
                </div>
            </div>
        </div>

        <!-- Q5 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    What documents are required to apply for an IPO?
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    To apply for an IPO in India, you’ll need a few essential documents and accounts to complete the application process.  
                    <br><br>
                    • A PAN card for identity verification.  
                    <br>
                    • A demat account to receive allocated shares.  
                    <br>
                    • A linked bank account with an ASBA facility to block funds.  
                    <br>
                    • A trading account (if you plan to sell shares after listing).  
                    <br><br>
                    With AUM Securities, you get end-to-end support in opening accounts and applying for IPO investments without any hassle.  
                </div>
            </div>
        </div>

        <!-- Q6 -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    Can I apply for multiple lots in an IPO?
                </button>
            </h2>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
                <div class="accordion-body">
                    Yes, you can apply for more than one lot in an IPO, but there are certain rules and limits to keep in mind.  
                    <br><br>
                    • Retail investors can apply for up to ₹2 lakh worth of shares in most IPOs.  
                    <br>
                    • A “lot” is the minimum number of shares you must apply for, and you can bid in multiples.  
                    <br>
                    • Submitting multiple applications from the same PAN may lead to rejection.  
                    <br>
                    • Higher bids don’t guarantee allotment, as it depends on overall subscription.  
                    <br><br>
                    At AUM Securities, we guide you on bidding smartly within the rules for better chances of IPO allotment in India.  
                </div>
            </div>
        </div>

    </div>
</div>


@endsection