@extends('layouts.app')
@section('title', 'Stock Market News Today – Market Analysis & Trading Insights | AUM Securities')

@section('meta_description', 'Get the latest stock market news today from AUM Securities: real-time market analysis, investment insights, trading strategies for beginners, swing and day trading updates, and expert stock commentary.')

@section('meta')
    <meta name="description" content="Get the latest stock market news today from AUM Securities: real-time market analysis, investment insights, trading strategies for beginners, swing and day trading updates, and expert stock commentary.">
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
                         Equity- News Analysis- Share market news today
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>News Analysis</a></li>
                            <li><a>Stock Market News</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Stock Market News Today – Latest Updates & Market Trends</h1>
    
    <section class="discription">
        <div class="container">
            <p>Stay ahead of the fluctuations with the <b>latest stock market news</b>. Our daily coverage delivers important updates 
            and useful insights into <b>market trends</b>, helping investors understand the shifts shaping the financial landscape. 
            We bring you the most relevant <b>market news of India</b> to you hassle-free. Dive in for expert analysis, timely updates, and everything you 
            need to make informed decisions in the dynamic world of <b>stock market news</b>. </p>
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

    	<div class="faq-section mt-5">
    <h4>Frequently Asked Questions</h4>
    <div class="accordion" id="riskFaqs">

     

<!-- Q2 -->
<!-- Accordion Item 1 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingReliability">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReliability" aria-expanded="false" aria-controls="collapseReliability">
            How reliable is stock market news, and how fast is it available?
        </button>
    </h2>
    <div id="collapseReliability" class="accordion-collapse collapse" aria-labelledby="headingReliability" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            In today’s fast-paced world, access to real-time market news is essential to take trading decisions smartly. Thanks to digital platforms and financial media, market news in India is now delivered in real-time, but the reliability often depends on the source.
            <br><br>
            • Reputed financial websites, regulatory announcements, and official company disclosures tend to be the most accurate.
            <br>
            • Social media and unofficial channels may offer speed but can lack credibility.
            <br>
            • Timely updates on market trends allow investors to react quickly, but verification is key before acting.
            <br>
            • Most credible stock market news today in India is available within minutes of major events or announcements.
            <br><br>
            AUM Securities ensures clients receive verified and timely updates to stay ahead in the market.
        </div>
    </div>
</div>

<!-- Accordion Item 2 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingGlobalImpact">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGlobalImpact" aria-expanded="false" aria-controls="collapseGlobalImpact">
            How do global markets (US, Europe, China) affect Indian equity trends?
        </button>
    </h2>
    <div id="collapseGlobalImpact" class="accordion-collapse collapse" aria-labelledby="headingGlobalImpact" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Global market movements affect the Indian equity trends significantly, especially in a globally connected era; these effects take place at a higher pace.
            <br><br>
            • What happens in the US, Europe, or China often echoes through the Indian markets the very next day.
            <br>
            • US Federal Reserve policy changes or tech stock movements often affect Indian IT and banking sectors.
            <br>
            • European economic performance impacts foreign institutional investor flows into Indian equities.
            <br>
            • China’s manufacturing and trade data influence commodity and metal stocks in India.
            <br><br>
            Monitoring market news in India today with a global lens helps anticipate local market reactions.
            <br><br>
            AUM Securities keeps a close watch on global cues to guide clients with informed investment strategies.
        </div>
    </div>
</div>

<!-- Accordion Item 3 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingTrends">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTrends" aria-expanded="false" aria-controls="collapseTrends">
            What is the difference between short-term vs long-term trends in the market today?
        </button>
    </h2>
    <div id="collapseTrends" class="accordion-collapse collapse" aria-labelledby="headingTrends" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Understanding short-term versus long-term market trends helps investors align their strategies with financial goals. Each serves different investment styles.
            <br><br>
            • Short-term trends (days to weeks) are driven by news, sentiment, and momentum.
            <br>
            • Long-term trends (months to years) reflect economic cycles, company fundamentals, and policy reforms.
            <br>
            • Daily stock market news often influences short-term traders more than long-term investors.
            <br>
            • Being aware of both helps balance risk and return in your investment approach.
            <br><br>
            At AUM Securities, we analyse both short- and long-term signals to support diverse investor profiles.
        </div>
    </div>
</div>

<!-- Accordion Item 4 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingPortfolioReview">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePortfolioReview" aria-expanded="false" aria-controls="collapsePortfolioReview">
            How often should I review my portfolio based on market news?
        </button>
    </h2>
    <div id="collapsePortfolioReview" class="accordion-collapse collapse" aria-labelledby="headingPortfolioReview" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Portfolio review frequency depends on your investment horizon, but staying aware of stock market news today in India is always beneficial.
            <br><br>
            • Long-term investors should review portfolios quarterly or during major market shifts.
            <br>
            • Short-term traders may benefit from weekly or even daily reviews.
            <br>
            • Sudden changes in market trends, policy, or global cues warrant immediate reassessment.
            <br>
            • Over monitoring can lead to emotional decisions, so balance is crucial.
            <br><br>
            AUM Securities provides periodic portfolio check-ins and alerts to ensure your investments stay aligned with market dynamics.
        </div>
    </div>
</div>

<!-- Accordion Item 5 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingAdvisory">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvisory" aria-expanded="false" aria-controls="collapseAdvisory">
            Do you provide customised alerts/advisory based on today’s market trends?
        </button>
    </h2>
    <div id="collapseAdvisory" class="accordion-collapse collapse" aria-labelledby="headingAdvisory" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Yes, AUM Securities offers personalised alerts and expert advisory tailored to the latest market news in India today. These services are designed to help investors make quick, confident decisions.
            <br><br>
            • Clients receive real-time updates on stocks, sectors, and economic developments.
            <br>
            • Advisory includes buy/sell suggestions based on technical and fundamental analysis.
            <br>
            • Alerts can be customised by sector, investment goals, or risk level.
            <br>
            • Focused insights ensure you don’t miss out on key opportunities amid fast-changing market trends.
            <br><br>
            We empower you to act swiftly and smartly in a dynamic market environment.
        </div>
    </div>
</div>

<!-- Accordion Item 6 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingReport">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReport" aria-expanded="false" aria-controls="collapseReport">
            Does AUM Securities issue a daily “market trend report”?
        </button>
    </h2>
    <div id="collapseReport" class="accordion-collapse collapse" aria-labelledby="headingReport" data-bs-parent="#riskFaqs">
        <div class="accordion-body" style="font-weight: bold;">
            Absolutely. AUM Securities provides a daily market trend report that captures essential stock market news, sector highlights, and trading insights.
            <br><br>
            • The report includes summaries of stock market news today in India, global market impact, and expert forecasts.
            <br>
            • It covers indices, sectoral movements, top gainers/losers, and volume analysis.
            <br>
            • Designed for both beginners and seasoned investors to make informed decisions.
            <br>
            • Delivered via email, app, or SMS – whichever suits your preference.
            <br><br>
            Stay updated and ahead with AUM’s daily analysis, crafted by seasoned market experts.
        </div>
    </div>
</div>







    </div>
</div>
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
					
					api_url = `https://news.accordwebservices.com/News/GetNewsSection?Top=&PageNo=${page}&PageSize=${items_per_page}&SecId=4&SubSecId=38&NewsID=&FromDate=&ToDate=&Fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
@endsection