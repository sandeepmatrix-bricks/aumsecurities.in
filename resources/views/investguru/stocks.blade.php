@extends('layouts.app')
@section('title', 'Buy & Trade Indian Shares – Secure Equity Platform | AUM Securities')

@section('meta_description', 'Start trading Indian shares confidently with AUM Securities’ research-backed insights, seamless trading experience, and secure equity investment platform.')

@section('meta')
    <meta name="description" content="Start trading Indian shares confidently with AUM Securities’ research-backed insights, seamless trading experience, and secure equity investment platform.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Stocks
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('investguru') }}">InvestGuru</a></li>
    						<li><a>Stocks</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="platform-style-two alternat-2 investguru-detail">
    	<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-42.png')}});"></div>
    	<div class="container">
    		<div class="upper-box">
    			<div class="sec-title">
    				<!-- <span class="sub-title">About Us</span> -->
    				<h1>Stocks – Live Market Data, Prices & Company Insights</h1>
    			</div>
    			<section class="discription">
                    <div class="container">
                        <p>
                            Investing in the stock market can be a rewarding way to grow your wealth, but it also comes with risks. Here are the basics to help you get started:
                        </p>
                    </div>
                </section>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/19931742_6193707.svg')}}" class="investguru-img" alt="Stock market illustration with charts and analytics"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Understanding Stocks</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Stock:</b> A share in the ownership of a company, representing a claim on part of the company’s assets and earnings.
    							</p>
    							<p>
    							    <b>Stock Market:</b> A marketplace where stocks (shares of ownership in businesses) are bought and sold.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/9150403_4087399.svg')}}" class="investguru-img" alt="Team collaboration illustration for investment decision-making"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Types of Stocks</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Common Stocks:</b> Give shareholders voting rights but no guarantee of dividend payments.
    							</p>
    							<p>
    							    <b>Preferred Stocks:</b> Generally, they have no voting rights but have a higher claim on assets and earnings than common shares, usually with fixed dividends.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/7533487_3688241.svg')}}" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>How to Invest in Stocks</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Direct Stock Purchase:</b> Buying shares directly through a brokerage.
    							</p>
    							<p>
    							    <b>Mutual Funds:</b> Pooled funds managed by professionals that invest in a diversified portfolio of stocks.
    							</p>
    							<p>
    							    <b>Exchange-Traded Funds (ETFs):</b> Similar to mutual funds but trade like a stock on an exchange.
    							</p>
    							<p>
    							    <b>Robo-Advisors:</b> Automated platforms offering low-cost investment management.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/20058467_6238608.svg')}}" class="investguru-img" alt="Portfolio diversification illustration with multiple investment options"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Stock Market Indices</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Dow Jones Industrial Average (DJIA):</b> 30 large publicly-owned companies based in the U.S.
    							</p>
    							<p>
    							    <b>S&P 500:</b> 500 of the largest companies listed on stock exchanges in the U.S.
    							</p>
    							<p>
    							    <b>Nasdaq Composite:</b> Includes more than 3,000 stocks, heavily weighted towards technology companies.
    							</p>
    							<p>
    							    <b>Nifty 50:</b> 50 large publicly-owned companies based in the India.
    							</p>
    							<p>
    							    <b>Sensex:</b> 30 large publicly-owned companies based in the India.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/20289418_6272287.svg')}}" class="investguru-img" alt="Market performance analysis illustration with graphical elements"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Basic Strategies</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Buy and Hold:</b> Purchasing stocks and holding them for a long period, regardless of market fluctuations.
    							</p>
    							<p>
    							    <b>Diversification:</b> Spreading investments across various assets to reduce risk.
    							</p>
    							<p>
    							    <b>Value Investing:</b> Choosing stocks that appear to be trading for less than their intrinsic value.
    							</p>
    							<p>
    							    <b>Growth Investing:</b> Investing in companies expected to grow at an above-average rate compared to other companies.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12176829_4935730.svg')}}" class="investguru-img" alt="Financial growth illustration with charts and upward trends"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Key Metrics and Terms</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Market Capitalization (Market Cap):</b> The total market value of a company's outstanding shares.
    							</p>
    							<p>
    							    <b>Earnings Per Share (EPS):</b> A company’s profit divided by the outstanding shares of its common stock.
    							</p>
    							<p>
    							    <b>Price-to-Earnings Ratio (P/E Ratio):</b> A valuation ratio of a company’s current share price compared to its per-share earnings.
    							</p>
    							<p>
    							    <b>Dividend Yield:</b> A company’s annual dividend is divided by its share price.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/23991117_6895862.svg')}}" class="investguru-img" alt="Business illustration showing investment planning and analysis"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Risks and Considerations</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Market Risk:</b> The risk of losses due to factors that affect the overall performance of the financial markets.
    							</p>
    							<p>
    							    <b>Company-Specific Risk:</b> Risks associated with a particular company.
    							</p>
    							<p>
    							    <b>Liquidity Risk:</b> The risk that an investor might not be able to buy or sell a stock quickly without affecting the stock’s price.
    							</p>
    							<p>
    							    <b>Inflation Risk:</b> The risk that inflation will erode the purchasing power of returns.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12083074_Wavy_Bus-03_Single-06.svg')}}" class="investguru-img" alt="Illustration of a person analyzing financial data"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Getting Started</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Set Financial Goals:</b> Determine what you are investing for (retirement, a home, education, etc.).
    							</p>
    							<p>
    							    <b>Risk Tolerance:</b> Assess how much risk you are willing to take.
    							</p>
    							<p>
    							    <b>Open a Brokerage Account:</b> Choose a reputable brokerage and open an account.
    							</p>
    							<p>
    							    <b>Consider Professional Advice:</b> A financial advisor can provide personalised advice.
    							</p>
    							<p>
    							    <b>Research:</b> Learn about the stocks or funds you are interested in investing in.
    							</p>
    							<p>
    							    <b>Start Small:</b> Begin with a small investment to get familiar with the market dynamics.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/10044568_4117753.svg')}}" class="investguru-img" alt="Savings and investment illustration representing financial security"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Continuous Learning</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Read Books:</b> Consider classic investment books like "The Intelligent Investor" by Benjamin Graham, “Common stocks, Uncommon Profit” by Philip Fisher., “The Alchemy of Finance” by George Soros, “Fooled by Randomness” and by Nassim Taleb.
    							</p>
    							<p>
    							    <b>Follow Market News:</b> Stay updated with financial news from credible sources.
    							</p>
    							<p>
    							    By understanding these basics and continuously educating yourself, you can make informed decisions and manage the risks associated with investing in the stock market.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    
    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">What are stocks?</h2>
        
            <p class="equity-text">
              Stocks, also known as equities, represent ownership in a company. When you buy stocks in the <b>Indian stock market</b>, you eventually become a shareholder, owning a portion of that company. This ownership grants you certain rights, such as voting on corporate decisions and receiving a share of the company's profits in the form of dividends. For anyone entering the <b>Indian Share market</b>, this is the foundational concept of <b>share market investment</b>.  
            </p>
            
            <h2 class="equity-title text-center mb-4">Types of Stocks</h2>
            
            <h3 class="equity-subtitle mt-4">1. Common Stocks:</h3>
            <p class="equity-text">Common stocks represent ownership in a company, providing investors with voting rights at shareholder meetings. While dividends are not guaranteed, common stockholders may receive a share of the company's profits. </p>

            <h3 class="equity-subtitle mt-4">2. Preferred Stocks:</h3>
            <p class="equity-text">Preferred stocks grant holders higher priority in receiving dividends and have a stronger claim on the company's assets. However, they typically come with limited or no voting rights in company decisions.</p>

            <h3 class="equity-subtitle mt-4">3. Blue-Chip Stocks:</h3>
            <p class="equity-text">Blue-chip stocks belong to well-established, financially sound companies with a history of stable performance. Investors often choose these stocks in the <b>share market business</b> for their stability and lower volatility compared to riskier alternatives. </p>

            <h3 class="equity-subtitle mt-4">4. Dividend Stocks:</h3>
            <p class="equity-text">Dividend stocks are issued by companies that consistently distribute a portion of their profits to shareholders. <b>Market investment</b> seekers often opt for these stocks to enjoy a steady income stream in addition to potential capital appreciation. </p>
            
            <h3 class="equity-subtitle mt-4">5. Growth Stocks:</h3>
            <p class="equity-text">Growth stocks belong to companies with a high potential for revenue and earnings growth. These companies usually reinvest profits into expansion and innovation, offering minimal or no dividends. </p>
           
            <h3 class="equity-subtitle mt-4">6. Value Stocks:</h3>
            <p class="equity-text">Value stocks are shares of companies believed to be trading below their intrinsic value. Investors in value stocks anticipate that the market will eventually recognise the true value of the company, leading to price appreciation, and a key goal in stock investment strategies. </p>
           
            <h3 class="equity-subtitle mt-4">7. Cyclical Stocks:</h3>
            <p class="equity-text">Cyclical stocks are sensitive to economic cycles, with their performance influenced by economic ups and downs. These are common in industries like automotive, construction, and travel; areas that fluctuate in the <b>trending share market.</b></p>
           
            <h3 class="equity-subtitle mt-4">8. Defensive Stocks:</h3>
            <p class="equity-text">Defensive stocks belong to industries less affected by economic downturns, such as healthcare and utilities. These stocks are considered more resilient due to steady demand for their products or services in various economic conditions in the <b>stock market in India.</b></p>
           
            

            
            <h2 class="equity-title text-center mt-4">A Guide to Actions and Strategies</h2><br>
            
            
            <h3 class="equity-subtitle mt-4">1. Buying Stocks:</h3>
            <p class="equity-text">Investors start by purchasing stocks of promising companies through brokerage accounts, using market orders, limit orders, or stop orders. This is one of the initial steps in <b>learning share market practices.</b></p>

            <h3 class="equity-subtitle mt-4">2. Selling Stocks:</h3>
            <p class="equity-text">Selling stocks in the <b>Indian stock market</b> is essential for realising profits or minimising losses. <b>Stock market experts</b> employ market orders, limit orders, or stop-loss orders to strategically manage their sell transactions, requiring a clear plan and responsiveness to market changes. </p>

            <h3 class="equity-subtitle mt-4">3. Dividend Investing:</h3>
            <p class="equity-text">Companies distributing profits through dividends attract investors looking for regular income. Dividend investing is a core part of <b>share market investment</b> that involves strategically selecting stocks with attractive dividend yields, providing a steady stream of cash flow alongside potential growth. </p>

            <h3 class="equity-subtitle mt-4">4. Short Selling:</h3>
            <p class="equity-text">Experienced and risk-tolerant investors engage in short selling by selling borrowed stocks, aiming to buy them back at a lower price. This <b>stock market trading</b> strategy enables profiting from declining stock prices, demanding a thorough understanding of associated risks. </p>
            
            <h3 class="equity-subtitle mt-4">5. Options Trading:</h3>
            <p class="equity-text">Options trading offers the right to buy or sell a stock at a predetermined price. It's a versatile strategy for hedging, income generation, or speculating on price movements, commonly utilised by more advanced investors.</p>
           
            <h3 class="equity-subtitle mt-4">6. Day Trading:</h3>
            <p class="equity-text">Day traders capitalise on short-term price fluctuations with multiple trades in a single day. This high-paced <b>share market business</b> strategy requires constant market monitoring, technical analysis, and a disciplined approach, offering potential rewards but carrying higher risks. </p>
           
            <h3 class="equity-subtitle mt-4">7. Long-Term Investing:</h3>
            <p class="equity-text">Long-term investing involves holding onto stocks for extended periods, focusing on potential growth. This patient approach requires fundamental analysis and a belief in the company's long-term prospects, being less concerned with short-term market fluctuations in the <b>Indian Stock market.</b></p>
           
            <h3 class="equity-subtitle mt-4">8. Portfolio Diversification:</h3>
            <p class="equity-text">Diversifying a portfolio mitigates risks by spreading investments across different asset classes and sectors. It aims to reduce the impact of poor-performing stocks, achieving a balance between risk and return for enhanced portfolio stability.</p>
          
            <h3 class="equity-subtitle mt-4">9. Research and Analysis:</h3>
            <p class="equity-text">Informed decision-making is crucial. Investors conduct thorough research on companies, industry trends, and market conditions, employing fundamental and technical analysis to identify opportunities and risks associated with their investments. The ones <b>learning the share market</b> should prioritise research to become a <b>stock market expert.</b></p>
          
            <h3 class="equity-subtitle mt-4">10. Monitoring and Adjusting:</h3>
            <p class="equity-text">Regularly monitoring the portfolio is vital. Investors stay informed, reassess goals, and adjust positions based on changing market conditions or stock performance, ensuring their portfolio aligns with their overall strategy.</p>
             
             
             
             
            <h2 class="equity-title text-center mb-4">Why Invest in Stocks?</h2>
            
            <h3 class="equity-subtitle mt-4">1. Potential for High Returns:</h3>
            <p class="equity-text">The <b>Indian share market</b> offers the potential for significant returns, historically outperforming other options like bonds and savings accounts. Despite risks, the allure of substantial long-term gains attracts investors seeking growth. </p>

            <h3 class="equity-subtitle mt-4">2. Ownership in Profitable Companies:</h3>
            <p class="equity-text">Stock investors become partial owners of companies, gaining voting rights and a share of profits through dividends. This direct ownership aligns financial interests with the success of well-established and profitable businesses. </p>

            <h3 class="equity-subtitle mt-4">3. Diversification for Risk Management:</h3>
            <p class="equity-text">Stocks provide a diverse range of investment options in the <b>Indian share market</b>, allowing investors to spread risk across different sectors and industries. Diversification helps mitigate the impact of poor-performing <b>market investments</b> and shields against volatility. </p>

            <h3 class="equity-subtitle mt-4">4. Liquidity and Accessibility:</h3>
            <p class="equity-text">Stocks are highly liquid assets, easily bought or sold in financial markets. Their accessibility caters to a broad range of investors, providing flexibility to adjust portfolios based on changing conditions or financial goals. </p>
            
            <h3 class="equity-subtitle mt-4">5. Beat Inflation:</h3>
            <p class="equity-text">Stocks have the potential to outpace inflation, protecting and growing wealth over time. By historically providing returns exceeding inflation rates, stocks serve as a valuable tool for staying ahead of the eroding effects of inflation.</p>
           
            <h3 class="equity-subtitle mt-4">6. Long-Term Wealth Building:</h3>
            <p class="equity-text">While subject to short-term fluctuations, the stock market generally exhibits positive long-term growth. Investing in stocks with a long-term perspective capitalises on compounding, where reinvested earnings generate additional returns, facilitating substantial wealth building over time. </p>
           

            <p class="equity-text">Whether you're just beginning your journey or looking to boost your strategy, understanding the <b>Indian stock market</b>, mastering <b>stock market trading</b>, and focusing on <b>share market investment</b> can empower you to make smarter financial decisions. For consistent success, rely on continuous learning, diversification, and disciplined investing, and consider the guidance of a <b>stock market expert</b> when needed. </p>
           
            
            
          </div>
    </section>
        <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
           

              

   
   <div class="accordion" id="stockMarketFaqs">

    <!-- 1 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingOneSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseOneSM" aria-expanded="false" aria-controls="collapseOneSM">
                What is the Indian stock market and how it works?
            </button>
        </h2>
        <div id="collapseOneSM" class="accordion-collapse collapse" aria-labelledby="headingOneSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>The Indian stock market is where companies list their shares for public investment, helping them raise capital while giving investors a chance to grow their wealth.</p>
                <br>
                <p class="custom-bullet">Trades happen on exchanges like NSE and BSE, regulated by SEBI.</p>
                <p class="custom-bullet">Share prices move based on demand, performance, and market sentiment.</p>
                <p class="custom-bullet">Investors use brokers to buy and sell shares.</p>
                <p class="custom-bullet">Returns depend on market timing, research, and long-term strategy.</p>
                <p>At AUM Securities, we simplify stock market investment in India with expert research and reliable trading platforms.</p>
            </div>
        </div>
    </div>

    <!-- 2 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwoSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwoSM" aria-expanded="false" aria-controls="collapseTwoSM">
                What is intraday trading, positional trading, and delivery-based investing?
            </button>
        </h2>
        <div id="collapseTwoSM" class="accordion-collapse collapse" aria-labelledby="headingTwoSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>These are common ways people approach the Indian share market, each aligned to different goals and timeframes.</p>
                <br>
                <p class="custom-bullet">Intraday trading is the buying and selling of shares within the same day.</p>
                <p class="custom-bullet">Positional trading holds shares for several days or weeks, based on trends.</p>
                <p class="custom-bullet">Delivery-based investing means buying shares to hold long-term.</p>
                <p class="custom-bullet">Each style carries different levels of risk and reward.</p>
                <p>AUM Securities offers tools and insights to support all types of stock market trading strategies.</p>
            </div>
        </div>
    </div>

    <!-- 3 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingThreeSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseThreeSM" aria-expanded="false" aria-controls="collapseThreeSM">
                Is investing in the stock market safe? What are the risks?
            </button>
        </h2>
        <div id="collapseThreeSM" class="accordion-collapse collapse" aria-labelledby="headingThreeSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>While investing in the share market, a business can give good returns; it also comes with some risks.</p>
                <br>
                <p class="custom-bullet">Stock prices can rise or fall due to news, global events, or company results.</p>
                <p class="custom-bullet">Poor decisions or emotional trading can lead to losses.</p>
                <p class="custom-bullet">Market volatility is common, especially in the short term.</p>
                <p class="custom-bullet">Long-term investment often helps balance out short-term risks.</p>
                <p>With AUM Securities, you gain access to trusted advice for safer share market investment decisions.</p>
            </div>
        </div>
    </div>

    <!-- 4 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFourSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseFourSM" aria-expanded="false" aria-controls="collapseFourSM">
                How to stay updated with market trends?
            </button>
        </h2>
        <div id="collapseFourSM" class="accordion-collapse collapse" aria-labelledby="headingFourSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>Being informed is key to making better choices in the trending share market.</p>
                <br>
                <p class="custom-bullet">Read financial news and follow updates from credible sources.</p>
                <p class="custom-bullet">Use market apps and tools to monitor your investments.</p>
                <p class="custom-bullet">Follow market analysis from experts and research reports.</p>
                <p class="custom-bullet">Attend webinars and workshops to improve your knowledge.</p>
                <p>AUM Securities keeps you updated with insights and tools to follow the latest market investment trends.</p>
            </div>
        </div>
    </div>

    <!-- 5 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFiveSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseFiveSM" aria-expanded="false" aria-controls="collapseFiveSM">
                What is a bull market and a bear market?
            </button>
        </h2>
        <div id="collapseFiveSM" class="accordion-collapse collapse" aria-labelledby="headingFiveSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>These terms explain the general mood and direction of the stock market.</p>
                <br>
                <p class="custom-bullet">A bull market means prices are rising and investor confidence is high.</p>
                <p class="custom-bullet">A bear market means falling prices and more cautious investors.</p>
                <p class="custom-bullet">Bull markets reflect strong economic conditions.</p>
                <p class="custom-bullet">Bear markets often signal uncertainty or downturns.</p>
                <p>With AUM Securities, you get expert support to invest smartly during both bull and bear phases of the Indian share market.</p>
            </div>
        </div>
    </div>

    <!-- 6 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSixSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseSixSM" aria-expanded="false" aria-controls="collapseSixSM">
                What are circuit breakers / upper circuit and lower circuit in Indian stock exchanges?
            </button>
        </h2>
        <div id="collapseSixSM" class="accordion-collapse collapse" aria-labelledby="headingSixSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>These are control mechanisms in the Indian stock market to manage extreme volatility.</p>
                <br>
                <p class="custom-bullet">Upper circuit is the maximum daily price rise allowed for a stock.</p>
                <p class="custom-bullet">Lower circuit is the maximum fall allowed in a day.</p>
                <p class="custom-bullet">Circuit breakers halt trading when indices move beyond set levels.</p>
                <p class="custom-bullet">These rules help reduce panic and protect investor interest.</p>
                <p>At AUM Securities, we alert clients in real-time so they can trade confidently in the regulated stock market trading environment.</p>
            </div>
        </div>
    </div>

    <!-- 7 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSevenSM">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseSevenSM" aria-expanded="false" aria-controls="collapseSevenSM">
                How does inflation affect stock returns?
            </button>
        </h2>
        <div id="collapseSevenSM" class="accordion-collapse collapse" aria-labelledby="headingSevenSM" data-bs-parent="#stockMarketFaqs">
            <div class="accordion-body">
                <p>Inflation impacts your stock market investment by influencing prices, costs, and interest rates.</p>
                <br>
                <p class="custom-bullet">High inflation reduces purchasing power and can affect company profits.</p>
                <p class="custom-bullet">It may lead to higher interest rates, affecting borrowing and growth.</p>
                <p class="custom-bullet">Certain sectors perform better during inflation than others.</p>
                <p class="custom-bullet">Long-term market investment usually helps beat inflation.</p>
                <p>AUM Securities helps you build a smart, inflation-aware stock market investment in India with expert-led strategies.</p>
            </div>
        </div>
    </div>

</div>

   



              
              
                
            </div>
	    </div>
	    </div>
    </section>

@endsection