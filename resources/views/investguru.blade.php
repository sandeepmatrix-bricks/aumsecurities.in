@extends('layouts.app')
@section('title', 'AUM Securities: InvestGuru – Portfolio & Wealth Management Advisor')

@section('meta_description', 'InvestGuru by AUM Securities offers expert portfolio management, wealth management insights, and personalized investment advisory support to help you build and optimize your investment portfolio.')

@section('meta')
    <meta name="description" content="InvestGuru by AUM Securities offers expert portfolio management, wealth management insights, and personalized investment advisory support to help you build and optimize your investment portfolio.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					InvestGuru
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>InvestGuru</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    
    
   <section class="discription">
        <div class="container">
            
             <h1>
                InvestGuru – Smart Investment Tools & Market Insights
            </h1><br>
            
            <p>
                <br>
                Are you confused by the market noise and wondering whom to trust for market knowledge and <b>wealth management?</b> You are not alone; the world is filled with market buzzwords with thousands of pieces of advice, which can make right decisions overwhelming.  
                <br><br>
                <span style="display: inline-block; width: 100%;">This is where we step in.</span>   

                AUM Securities’ InvestGuru is your personal <b>investment advisor</b> for smarter investing. It’s designed for anyone who wants to grow their money, protect their wealth, and build a secure financial future.  
                <br><br>
                Instead of normal tips, InvestGuru gives you clear, actionable insights. You will find easy-to-understand resources, expert guidance and tools that will help you to manage your <b>investment portfolio</b>, track performance, and make decisions with the right confidence. From <b>investment management</b> to hands-on <b>portfolio management</b>, InvestGuru simplifies the process, so you can focus on your goals.  
                <br><br>
                Ready to take control of your investments? Let’s get started. 
            </p>

        </div>
    </section><br>
    <section class="trading-section sec-pad invest-guru-sec">
    	<div class="container">
    	    <!--<section class="discription">-->
        	<!--    <div class="container">-->
         <!--           <p>Don’t know how to start or navigate your personal finance journey? InvestGuru is here to educate and guide you on the basics of investing, where to invest, and why financial planning is essential for a secure future.</p>-->
         <!--       </div>-->
         <!--   </section><br>-->
    		<div class="sec-title light mb-3">
    			<h2><span>Personal Finance – Basics  </span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('why_should_you_invest') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/invest.png')}}" alt="Investment icon representing financial planning and wealth creation"></div>
    						<p>Why Should you invest?</p>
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
    				<a href="{{ route('where_should_you_invest') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Where to invest.png')}}" alt="Where to invest icon showing multiple investment options"></div>
    						<p>Where should you invest?</p>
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
    				<a href="{{ route('why_should_purchase_insurance') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Purchase Insurance.png')}}" alt="Insurance purchase icon representing protection and risk coverage"></div>
    						<p>Why should I purchase insurance?</p>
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
    			<h2><span>Personal Finance – Getting Started </span></h2>
    		</div>
    		<div class="row clearfix investing-guru">
    			<div class="col-lg-3 col-md-6 col-sm-12 trading-block investguru-sec">
    				<a href="{{ route('stocks') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="00ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Stocks.png')}}" alt="Stocks investment icon representing equity market"></div>
    						<p>Stocks</p>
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
    				<a href="{{ route('bonds') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="300ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Bonds.png')}}" alt="Bonds icon representing fixed-income investment options"></div>
    						<p>Bonds</p>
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
    				<a href="{{ route('real_estate') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Real Estate.png')}}" alt="Real estate investment icon showing property growth"></div>
    						<p>Real Estate</p>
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
    				<a href="{{ route('gold') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/Gold.png')}}" alt="Gold investment icon symbolizing safe-haven assets"></div>
    						<p>Gold</p>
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
    				<a href="{{ route('insurance') }}" class="trading-block-one wow fadeInUp animated" data-wow-delay="600ms"
    					data-wow-duration="1500ms">
    					<div class="inner-box">
    						<div class="icon-box"><img src="{{asset('public/frontend/images/icons/investguru/insurence.png')}}" alt="Insurance icon representing financial protection"></div>
    						<p>Insurance</p>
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
    
    
    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">Features of InvestGuru</h2>
        
            <p class="equity-text">
               InvestGuru offers a range of features to support your journey in financial growth and <b>investment management</b>:  
            </p>
            
            <h3 class="equity-subtitle mt-4">1. Learning Modules and Guides</h3>
            <p class="equity-text">Step-by-step blogs and articles on the basics of investments, financial planning, asset classes, and many more.</p>

            <h3 class="equity-subtitle mt-4">2. Market Insight and Updates</h3>
            <p class="equity-text">Important news and fluctuations of the markets and the stocks explained properly on time with the latest trends and updates.</p>

            <h3 class="equity-subtitle mt-4">3. Tools & Calculators</h3>
            <p class="equity-text">Projection tools, risk assessment features, and asset allocation models to help you plan your investments smartly.</p>

            <h3 class="equity-subtitle mt-4">4. Portfolio Tracking & Alerts</h3>
            <p class="equity-text">Track your holdings, set triggers or alerts when conditions change, and stay on top of performance with the trend.</p>
            
            <p class="equity-text">
               These features work together to make <b>wealth management</b> more accessible. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4">How does InvestGuru helps you?</h2><br>
            
            
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Wealth Management</h3>
            <p class="equity-text">InvestGuru steps beyond just helping you choose the correct investments; it is also about supporting your journey for financial growth. With a focus on long-term wealth management, the platform provides practical insights on asset allocation, tax planning, <b>portfolio management</b> and budgeting.  </p>

            <h3 class="equity-subtitle custom-bullet-heading mt-4">Investment Management</h3>
            <p class="equity-text">Making the right investment choices starts with having the right plan. InvestGuru offers structured guidance to help you allocate your capital across equities, fixed income, and alternative assets based on your financial goals and risk profile. It acts as a steady hand, helping you adapt your strategy as markets shift, making <b>investment management</b> both simple and strategic.</p>

            <h3 class="equity-subtitle custom-bullet-heading mt-4">Portfolio Management</h3>
            <p class="equity-text">A strong portfolio isn’t built in a snap; it is carefully thought and designed to reflect your goals, timeline, and risk tolerance. InvestGuru introduces best practices in <b>portfolio management</b>, helping you diversify effectively, monitor performance, and rebalance when necessary</p>

            <h3 class="equity-subtitle custom-bullet-heading mt-4">Building an Investment Portfolio</h3>
            <p class="equity-text">InvestGuru helps you build a personalised <b>investment portfolio</b> that fits your financial goals. By analysing how different assets work together, it helps you reduce risk and increase returns. You'll learn how to diversify smartly, select the right combination of investments, and adjust as your goals or market conditions change.</p>
            
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Acting as Your Investment Advisor</h3>
            <p class="equity-text">While InvestGuru is a digital platform, it functions much like a trusted <b>investment advisor</b>. It doesn’t just tell you what to do; it explains why certain choices may suit your goals. With customised recommendations, alerts, and easy-to-digest insights, you stay informed and in control. It's a smart, unbiased guide to help you make confident investment decisions.</p>
            
            
          </div>
    </section>
    
        <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

             

    <!-- 1 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                How to start investing with a small amount?
            </button>
        </h2>
        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>Starting your investment does not require a big amount; small and baby steps lead to big gains in the future. At AUM Securities, we help you to achieve your financial goals and begin your investment portfolio with confidence.</p>
                <br>
                <p class="custom-bullet">Set clear goals for the future, like saving for a home or retirement plans.</p>
                <p class="custom-bullet">Choose a beginner-friendly option like mutual funds or SIPs.</p>
                <p class="custom-bullet">Focus on consistency rather than rapid investing.</p>
                <p class="custom-bullet">Take guidance from a seasoned investment advisor to avoid mistakes.</p>
                <p>With us, a small start can grow into a solid wealth management plan over a period.</p>
            </div>
        </div>
    </div>

    <!-- 2 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                What is portfolio diversification and why is it important?
            </button>
        </h2>
        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>Portfolio diversification is spreading your investments across various asset classes to reduce the risk. AUM Securities helps to build a balanced investment portfolio customised to your needs.</p>
                <br>
                <p class="custom-bullet">Avoid putting all your money in one type of investment.</p>
                <p class="custom-bullet">Mix stocks, bonds, mutual funds, and other assets.</p>
                <p class="custom-bullet">Helps reduce losses when one market segment performs poorly.</p>
                <p class="custom-bullet">Builds long-term stability in your financial plan.</p>
                <p>Diversification is key to smart investment management, and we make it simple for you at AUM Securities.</p>
            </div>
        </div>
    </div>

    <!-- 3 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                How do I choose the right investments for my financial goals?
            </button>
        </h2>
        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>Choosing the right investment depends on your life goals, risk comfort, and timeline. At AUM Securities, our investment advisors make the process smoother for you.</p>
                <br>
                <p class="custom-bullet">Define your short-term and long-term financial goals.</p>
                <p class="custom-bullet">Know your risk tolerance (low, moderate, or high).</p>
                <p class="custom-bullet">Match your investments to your timeline and needs.</p>
                <p class="custom-bullet">Review and adjust regularly with expert support.</p>
                <p>AUM Securities ensures your investment portfolio grows in line with your personal goals and future plans.</p>
            </div>
        </div>
    </div>

    <!-- 4 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                What are wealth management, investment management, and portfolio management? What is the difference between them?
            </button>
        </h2>
        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>These terms are linked, but they focus on different parts of your financial life. AUM Securities offers all three under one roof to manage and grow your finances.</p>
                <br>
                <p class="custom-bullet">Wealth management is a complete financial planning service including taxes, retirement, estate, and investment planning.</p>
                <p class="custom-bullet">Investment management focuses on choosing and handling specific investments like stocks, bonds, and funds.</p>
                <p class="custom-bullet">Portfolio management ensures all your investments work together as a strategy, based on your goals and risk profile.</p>
                <p>All three services aim to increase and protect your financial assets over time. With AUM Securities, you get expert help across all levels—from building your investment portfolio to full-scale wealth management.</p>
            </div>
        </div>
    </div>

    <!-- 5 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading5">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                Do I need a professional to manage my investments, or can I self-manage?
            </button>
        </h2>
        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>You can handle your investments on your own, but using the help of a professional or investment advisor can help you to guide properly and manage the risks to reduce costly mistakes. At AUM Securities we offer expert investment management support.</p>
                <br>
                <p class="custom-bullet">Professionals understand markets, risks, and timing.</p>
                <p class="custom-bullet">They help match investments to your life goals.</p>
                <p class="custom-bullet">Avoid emotional decisions with objective advice.</p>
                <p class="custom-bullet">Save time and gain peace of mind with guidance.</p>
                <p>A seasoned investment advisor from AUM Securities can help you make confident choices with your money.</p>
            </div>
        </div>
    </div>

    <!-- 6 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading6">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                What benefits are included under wealth management?
            </button>
        </h2>
        <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>Wealth management is a complete service that goes beyond just investing. AUM Securities offers tailored financial care through a comprehensive approach.</p>
                <br>
                <p class="custom-bullet">Strategic planning for retirement, tax-saving, and estate transfer.</p>
                <p class="custom-bullet">Investment advice tailored to your financial goals.</p>
                <p class="custom-bullet">Risk management and insurance planning.</p>
                <p class="custom-bullet">Ongoing financial reviews and updates.</p>
                <p>With AUM Securities, wealth management means your entire financial life is covered and aligned with your future goals.</p>
            </div>
        </div>
    </div>

    <!-- 7 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading7">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                How is my investment portfolio constructed?
            </button>
        </h2>
        <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>At AUM Securities we create your investment portfolio according to your financial plans, risk tolerance, and timeline using portfolio management strategies.</p>
                <br>
                <p class="custom-bullet">First, we assess your financial goals and risk comfort.</p>
                <p class="custom-bullet">Then we select suitable investment options like equities, mutual funds, or bonds.</p>
                <p class="custom-bullet">Diversify your holdings to reduce overall risk.</p>
                <p class="custom-bullet">Monitor and adjust regularly to stay aligned with market changes.</p>
                <p>With AUM Securities, your portfolio is professionally managed to grow with your needs, using smart investment management principles.</p>
            </div>
        </div>
    </div>

   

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
@endsection