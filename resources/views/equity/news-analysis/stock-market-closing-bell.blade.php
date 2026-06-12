@extends('layouts.app')

@section('title', 'Stock Market Closing Today | Daily Market Wrap & Highlights – AUM Securities')

@section('meta_description', 'Track the stock market closing today: Nifty, Sensex, sector trends, major stock movements, and daily market highlights — updated by AUM Securities.')

@section('meta')
    <meta name="description" content="Track the stock market closing today: Nifty, Sensex, sector trends, major stock movements, and daily market highlights — updated by AUM Securities.">
@endsection
@section('content')
<style>
.heading {
    position: relative;
    display: block;
    line-height: 1;
    font-size: 20px;
    font-weight: 700;
    margin: 4px 0px;
    color: #116a9a;
}

</style>

    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text heading">
                         Equity – News Analysis- Closing Bell
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>News Analysis</a></li>
                            <li><a>Closing Bell</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Stock Market Closing Bell – End-of-Day Market Summary</h1>
    
    <section class="discription">
        <div class="container">
            <p>Curious to know how the market wrapped up the day? Our <b>stock market closing bell</b> updates bring you an informative summary of the key movements, sector performance and the major changes in the market throughout the day. Staying updated with the <b>stock market closing today<b> helps you to make smart decisions for the next day and future as well</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_news_today' ? 'active' : '' }}" href="{{ route('stock_market_news_today') }}">Hot Stocks</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_opening_bell' ? 'active' : '' }}" href="{{ route('stock_market_opening_bell') }}">Opening Bell</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_midday_review' ? 'active' : '' }}" href="{{ route('stock_market_midday_review') }}">Midday Review</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_closing_bell' ? 'active' : '' }}" href="{{ route('stock_market_closing_bell') }}">Closing Bell</a></li>
                <li><a class="{{ Route::currentRouteName() == 'other_stock_market_news' ? 'active' : '' }}" href="{{ route('other_stock_market_news') }}">Other Market</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_corporate_news' ? 'active' : '' }}" href="{{ route('stock_market_corporate_news') }}">Corporate News</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_pulse_news' ? 'active' : '' }}" href="{{ route('stock_market_pulse_news') }}">Market Pulse</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_economy_news' ? 'active' : '' }}" href="{{ route('stock_market_economy_news') }}">Economy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'company_quarterly_results' ? 'active' : '' }}" href="{{ route('company_quarterly_results') }}">Company Result</a></li>
                <li><a class="{{ Route::currentRouteName() == 'fii_data_trading_nse_bse' ? 'active' : '' }}" href="{{ route('fii_data_trading_nse_bse') }}">FII Position</a></li>
                <li><a class="{{ Route::currentRouteName() == 'global_stock_market_news' ? 'active' : '' }}" href="{{ route('global_stock_market_news') }}">Global Markets</a></li>
                <li><a class="{{ Route::currentRouteName() == 'current_affairs_and_political_news' ? 'active' : '' }}" href="{{ route('current_affairs_and_political_news') }}">Current Affairs & Politics</a></li>
            </ul>
        </div>
    </section>
    
    <section class="knowledge-list-wrap stock-market-news">
    	<div class="container">
    		<div class="row">
    			<div class="btn-box text-right mb-5"><a href="javascript:void(0);" class="theme-btn btn-one"><span>Rss Feed</span></a>
    			</div>
    			<div class="knowledge-text">
    				<ul class="accordion-box" id="news_data_container">
    					
    					
    				</ul>
    			</div>
    			<div class="link-box centred mt-4">
    				<ul class="pagination clearfix">
    					<li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                        <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                        <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
    				</ul>
    			</div>
    		</div>
    	</div>
    	
    </section>
        			

    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch News
				const news_data_container = document.getElementById('news_data_container');
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
					let api_url;
					
					api_url = `https://news.accordwebservices.com/News/GetNewsSection?Top=&PageNo=${page}&PageSize=${items_per_page}&SecId=4&SubSecId=42&NewsID=&FromDate=&ToDate=&Fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const total_news = data.Table;
		
		                if(total_news.length > 0)
		                {
							const newsHTML = total_news.map(news => {
							    
							    const news_date_string = news.Newsdate;
                                const news_date = new Date(news_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = news_date.getDate();
                                const month_index = news_date.getMonth();
                                const year = news_date.getFullYear();
                                const formatted_date = `${month_names[month_index]}-${day}-${year}`;
                                
							    return `
    								<li class="accordion block">
                						<div class="acc-btn">
                							<div class="icon-box"><i class="flaticon-plus"></i></div>
                							<span>${formatted_date}</span>
                							<h4>${news.Heading}</h4>
                						</div>
                						<div class="acc-content">
                							<div class="text">
                								${news.Details}
                							</div>
                						</div>
                					</li>
                                `;
                            }).join('');
			
							news_data_container.innerHTML = newsHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    news_data_container.innerHTML = '<li class="accordion block"><div class="acc-btn"><h4 style="color: red; text-align:center;">No Data Found</h4></div></li>';
		                }
					})
					.catch(error => {
						console.error('Error fetching data:', error);
					});
				}
				
				prev_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    if(current_page > 1) 
                    {
                        current_page--;
                        fetch_data(current_page);
                    }
                });
        
                next_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    current_page++;
                    fetch_data(current_page);
                });
				
				fetch_data(current_page);
		});
	</script>
	 <section class="faq-section">
<div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

<!-- Q2 -->
<!-- Accordion Item 1 -->
<div class="accordion-item" >
    <h2 class="accordion-header" id="headingMarketClose">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMarketClose" aria-expanded="false" aria-controls="collapseMarketClose">
            What time does the stock market close today?
        </button>
    </h2>
    <div id="collapseMarketClose" class="accordion-collapse collapse" aria-labelledby="headingMarketClose" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            When it comes to the stock market closing today, time plays a vital role in building strategies and taking necessary decisions before the closing time.  
            <br><br>
            • The regular trading hours for the Indian stock market are from 9:15 AM to 3:30 PM (IST).  
            <br>
            • Both the NSE and BSE follow the same schedule for equity trading.  
            <br>
            • After 3:30 PM, the post-closing session runs until 4:00 PM, allowing traders to place orders at the closing price.  
            <br>
            • Special market days or holidays may affect this schedule, so it’s essential to stay updated.  
            <br><br>
            For precise market timings and end-of-day analysis, AUM Securities offers real-time insights and trading support tailored to every investor.
        </div>
    </div>
</div>

<!-- Accordion Item 2 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingClosingPrice">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClosingPrice" aria-expanded="false" aria-controls="collapseClosingPrice">
            How is the closing price determined?
        </button>
    </h2>
    <div id="collapseClosingPrice" class="accordion-collapse collapse" aria-labelledby="headingClosingPrice" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Understanding how the stock market closing today is calculated can give the traders a better picture of the end-of-day positions.  
            <br><br>
            • The closing price is not the last traded price; it is the calculated average of the final minutes trading session.  
            <br>
            • For equities, it’s typically based on a weighted average of trades between 3:00 PM and 3:30 PM.  
            <br>
            • This ensures a more stable and fair representation of the stock’s value at close.  
            <br>
            • It helps avoid manipulation and reflects a truer market sentiment.  
            <br><br>
            With tools and research provided by AUM Securities, investors can analyse price patterns and make smarter, data-backed decisions.
        </div>
    </div>
</div>

<!-- Accordion Item 3 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingAfterClose">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAfterClose" aria-expanded="false" aria-controls="collapseAfterClose">
            Can I place orders after market close?
        </button>
    </h2>
    <div id="collapseAfterClose" class="accordion-collapse collapse" aria-labelledby="headingAfterClose" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Even if the market is closed, the traders and investors can stay active with post-trading strategies.  
            <br><br>
            • Yes, orders can be placed during the post-market session (3:40 PM to 4:00 PM).  
            <br>
            • These orders are usually matched at the closing price of the stock.  
            <br>
            • While volume is lower, it can be useful for adjusting positions or planning next-day trades.  
            <br>
            • Some brokers also allow AMO (After Market Orders) for execution the following day.  
            <br><br>
            AUM Securities offers seamless order placement tools and support, ensuring you never miss an opportunity during or after market hours.
        </div>
    </div>
</div>

<!-- Accordion Item 4 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingInstitutional">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInstitutional" aria-expanded="false" aria-controls="collapseInstitutional">
            How do institutional investors influence the last hour?
        </button>
    </h2>
    <div id="collapseInstitutional" class="accordion-collapse collapse" aria-labelledby="headingInstitutional" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            The final hour of the stock market closing time often witnesses heightened fluctuations, largely due to the institutional investors.  
            <br><br>
            • Institutional players like mutual funds and FIIs usually execute bulk trades near closing to minimise price volatility.  
            <br>
            • Their actions can cause noticeable swings in stock prices and index levels.  
            <br>
            • These trades often reflect rebalancing portfolios, reacting to news, or meeting regulatory requirements.  
            <br>
            • Retail investors should monitor this hour closely for potential entry or exit signals.  
            <br><br>
            For real-time market movements and expert analysis, AUM Securities equips investors with insights into institutional trends and strategies.
        </div>
    </div>
</div>

<!-- Accordion Item 5 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingClosingBell">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClosingBell" aria-expanded="false" aria-controls="collapseClosingBell">
            How can I get reliable updates about the equity closing bell today?
        </button>
    </h2>
    <div id="collapseClosingBell" class="accordion-collapse collapse" aria-labelledby="headingClosingBell" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            To stay on top of the stock market closing today, getting timely and accurate updates is key.  
            <br><br>
            • Use trusted trading platforms or financial news apps for end-of-day summaries.  
            <br>
            • Follow the NSE/BSE official websites for verified closing data and announcements.  
            <br>
            • Many brokers offer push notifications or reports on equity closing prices and market highlights.  
            <br>
            • Subscribing to a reliable research desk ensures you receive expert insights, not just numbers.  
            <br><br>
            At AUM Securities, clients benefit from prompt closing bell updates, market analysis, and actionable reports—all tailored to your investment goals.
        </div>
    </div>
</div>




    </div>
</div>
</section>
@endsection