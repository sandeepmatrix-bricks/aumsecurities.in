@extends('layouts.app')
@section('title', 'Earnings Calendar India – Company Quarterly Results & Market Insights | AUM Securities')

@section('meta_description', 'Stay updated with India’s latest company quarterly results and earnings calendar. Track performance, financial announcements, and market-moving updates with AUM Securities.')

@section('meta')
    <meta name="description" content="Stay updated with India’s latest company quarterly results and earnings calendar. Track performance, financial announcements, and market-moving updates with AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Company Result News
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>News Analysis</a></li>
                            <li><a>Company Results</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="discription">
        <div class="container">
            <h1>
                Company Quarterly Results – Earnings Reports & Performance
            </h1><br>
            <p>Stay informed with AUM Securities' comprehensive <b>company earnings calendar</b> for <b>India</b>, offering timely updates on quarterly financial results from leading NSE and BSE-listed and other companies to plan your financial growth. </p>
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
    				<ul class="pagination clearfix" id="pagination">
    					<li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                        <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                        <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
    				</ul>
    			</div>
    		</div>
    	</div>
    </section>
      <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

               <div class="accordion" id="riskFaqs">

   
    <!-- Q2 -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
            What is a “company earnings calendar”?
        </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                At AUM Securities, we provide a regularly updated company earnings calendar for India to help investors track when companies are expected to announce their results. 
            </p><br>
            <p class="custom-bullet">It’s a schedule that lists the dates when publicly listed companies plan to release their quarterly or annual results.</p>
            <p class="custom-bullet">It helps investors know which companies are reporting and when, so they can prepare in advance.</p>
            <p class="custom-bullet">The calendar usually includes information like reporting date, time, and company name.</p>
            <p class="custom-bullet">It’s a useful tool to monitor market-moving events that could affect stock prices.</p>
            <p>We offer this as a part of our investor tools at AUM Securities to help you to stay informed and make timely decisions.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            Why is the earnings calendar important for investors?
        </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                The company earnings calendar India offered by AUM Securities is essential for investors who want to plan their trades around the result announcements.
            </p><br>
            <p class="custom-bullet">Company results can impact stock prices significantly — both positively and negatively.</p>
            <p class="custom-bullet">Knowing when results are coming helps you manage risk and avoid sudden surprises.</p>
            <p class="custom-bullet">It allows you to align your strategy with expected news from specific sectors or companies.</p>
            <p class="custom-bullet">Active traders and long-term investors both benefit from timing their actions with these announcements.</p>
            <p>We ensure that our clients have early access to earning dates to stay one step ahead.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            How often do companies report quarterly results in India?
        </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                At AUM Securities, we help you follow the quarterly earnings cycle for listed Indian companies throughout the financial year.
            </p><br>
            <p class="custom-bullet">Companies in India are required to report their financial results every quarter — four times a year.</p>
            <p class="custom-bullet">These quarters are based on the financial year: Q1 (Apr–Jun), Q2 (Jul–Sep), Q3 (Oct–Dec), and Q4 (Jan–Mar).</p>
            <p class="custom-bullet">Quarterly reports include key updates on revenue, profit, margins, and outlook.</p>
            <p class="custom-bullet">This regular reporting ensures transparency and gives investors timely insights into a company’s performance.</p>
            <p>Using our company earnings calendar can help you stay updated with each reporting period without missing a beat.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            When (which months) do quarterly results typically come out?
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                With AUM Securities; calendar, you can easily track when Indian companies release their results during each quarter.
            </p><br>
            <p class="custom-bullet">Q1 results are usually announced in July.</p>
            <p class="custom-bullet">Q2 results typically come out in October.</p>
            <p class="custom-bullet">Q3 results are released around January.</p>
            <p class="custom-bullet">Q4 results and full-year numbers are generally published in April or May.</p>
            <p>These months mark the busiest periods for investors following the company earnings calendar in India, and we help you stay prepared for each season.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingFive">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
            Will the company release results during trading hours or aftermarket hours?
        </button>
    </h2>
    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                At AUM Securities, we help investors know the exact timing of result announcements listed in the company earnings calendar India.
            </p><br>
            <p class="custom-bullet">Companies in India can release results either during market hours or after the market closes.</p>
            <p class="custom-bullet">Some prefer to release results after hours to avoid sudden volatility during live trading.</p>
            <p class="custom-bullet">Larger companies may announce results on weekends or public holidays too.</p>
            <p class="custom-bullet">It’s always good to check the exact date and time on our calendar before planning your trades.</p>
            <p>We always keep this information up to date to keep you informed.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingSix">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
            How should I compare the current quarter’s results with past quarters or the same quarter last year?
        </button>
    </h2>
    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                At AUM Securities, we encourage investors to use a consistent approach when evaluating results listed in the company earnings calendar India.
            </p><br>
            <p class="custom-bullet">Compare year-on-year (YoY) performance to see how the company did compared to the same quarter last year.</p>
            <p class="custom-bullet">Look at quarter-on-quarter (QoQ) data to track progress from the previous quarter.</p>
            <p class="custom-bullet">Review trends in revenue, profit margins, and costs over multiple quarters.</p>
            <p class="custom-bullet">Always read the management commentary for context — numbers alone don’t tell the full story.</p>
            <p>By using our insights and data, you can do more than just track dates; you can interpret results with clarity.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
            Is it safer to trade before or after the results are published?
        </button>
    </h2>
    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#earningsFaqs">
        <div class="accordion-body">
            <p>
                At AUM Securities, we advise our investors to be careful of timing when trading around the company earnings calendar in India.
            </p><br>
            <p class="custom-bullet">Before results, there’s more uncertainty, but also greater potential for price swings if the outcome is unexpected.</p>
            <p class="custom-bullet">After results, you have clarity, but prices may already reflect the news — good or bad.</p>
            <p class="custom-bullet">Conservative investors often prefer to wait for results before making big moves.</p>
            <p class="custom-bullet">Risk-tolerant traders may take positions ahead of time, hoping to benefit from surprise earnings.</p>
        </div>
    </div>
</div>




              
              
                
            </div>
	    </div>
	    </div>
    </section>
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    
		    const news_data_container = document.getElementById('news_data_container');
		   
		    const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;
			
			function fetch_data(page) 
			{
				let api_url;
				
				api_url = `https://news.accordwebservices.com/News/Get_Company_Results?FromDate=&ToDate=&PageNo=${page}&PageSize=${items_per_page}&SortExp=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const total_news = data.Table;
	
	                if(total_news.length > 0)
	                {
						const newsHTML = total_news.map(news => {
						    
						    const news_date_string = news.DT_TM;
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
            							<h4>${news["Company Name"]}</h4>
            						</div>
            						<div class="acc-content">
            							<div class="text">
            								${news.QtrText}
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
			
			fetch_data(1);
			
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
		});
	</script>
@endsection