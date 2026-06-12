@extends('layouts.app')
@section('title', 'NSE Nifty Futures Today – Live Prices, Trends & Nifty Trading | AUM Securities')

@section('meta_description', 'Trade Nifty futures with real-time prices, charts, margin details, and market insights. AUM Securities offers a secure, fast platform for Nifty trading and analysis.')

@section('meta')
    <meta name="description" content="Trade Nifty futures with real-time prices, charts, margin details, and market insights. AUM Securities offers a secure, fast platform for Nifty trading and analysis.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        NSE Nifty
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Nifty Futures</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="discription">
        <div class="container">
            
            <h1>
                NSE Nifty Futures – Live Futures Prices & Market Trend
            </h1><br>
                    
            <p>Keep up with the trend and the pace of the market with real-time insights into <b>Nifty trading </b>and <b>Nifty futures today </b>that help you to make correct decisions for derivatives. Here you can see a focused view on Nifty 50 futures and options activity, allowing traders to analyse price trends, open interest, and volume at a glance.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'get_quotes' ? 'active' : '' }}" href="{{ route('get_quotes') }}">Get Quotes</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_nifty_futures_india' ? 'active' : '' }}" href="{{ route('nse_nifty_futures_india') }}">Nifty Futures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'derivative_summary_bse_nse' ? 'active' : '' }}" href="{{ route('derivative_summary_bse_nse') }}">F&O Summary</a></li>
                <li><a class="{{ Route::currentRouteName() == 'fii_statistics_bse_nse' ? 'active' : '' }}" href="{{ route('fii_statistics_bse_nse') }}">FII Statistics</a></li>
                <li><a class="{{ Route::currentRouteName() == 'daily_settlement_price_bse_nse' ? 'active' : '' }}" href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>
                <li><a class="{{ Route::currentRouteName() == 'list_of_underlying_bse_nse' ? 'active' : '' }}" href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>
                <li><a class="{{ Route::currentRouteName() == 'put_call_ratio_bse_nse' ? 'active' : '' }}" href="{{ route('put_call_ratio_bse_nse') }}">Put Call Ratio</a></li>
                <li><a class="{{ Route::currentRouteName() == 'derivative_market_news' ? 'active' : '' }}" href="{{ route('derivative_market_news') }}">F&O News</a></li>
                <li><a class="{{ Route::currentRouteName() == 'most_active_calls_nse_bse' ? 'active' : '' }}" href="{{ route('most_active_calls_nse_bse') }}">Most Active Calls</a></li>
                <li><a class="{{ Route::currentRouteName() == 'most_active_puts_bse_nse' ? 'active' : '' }}" href="{{ route('most_active_puts_bse_nse') }}">Most Active Puts</a></li>
            </ul>
        </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Instrument</th>
                                        <th>Symbol</th>
                                        <th>Expiry Date</th>
                                        <th>Current Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>High(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Low(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Prev. Close(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Turnover(<i class="fa-solid fa-indian-rupee-sign"></i>in Lakhs)</th>
                                        <th>Contract Traded (Nos.)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="9">
                                            <div id="loader" class="loader"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>-->
        </div>
    </section>
      <section class="faq-section">
 
  <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

                    

                    <!-- Accordion Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv2" aria-expanded="false" aria-controls="collapseDeriv2">
                                What are Nifty Futures, and how are they beneficial?
                            </button>
                        </h2>
                        <div id="collapseDeriv2" class="accordion-collapse collapse" aria-labelledby="headingDeriv2" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Understanding Nifty Futures is important for anyone stepping into the world of Nifty trading. These are standardised derivative contracts that let traders speculate or hedge on the Nifty 50 index’s future value.
                                <br><br>
                                • Nifty Futures are contracts that derive value from the underlying Nifty 50 index. <br>
                                • They allow traders to profit from both rising and falling markets. <br>
                                • Hedgers use them to protect their stock portfolio from market volatility. <br>
                                • These contracts are liquid, making entry and exit smoother compared to some individual stocks. <br><br>
                                AUM Securities offers comprehensive access to Nifty futures today, along with tools and guidance to trade with confidence.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv3" aria-expanded="false" aria-controls="collapseDeriv3">
                                How do I check the live price of Nifty Futures today?
                            </button>
                        </h2>
                        <div id="collapseDeriv3" class="accordion-collapse collapse" aria-labelledby="headingDeriv3" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Tracking Nifty futures today in real-time is essential for making smart decisions during intraday or positional Nifty trading.
                                <br><br>
                                • Visit the AUM Securities Nifty Futures page for real-time pricing. <br>
                                • The platform displays live bid/ask prices, volume, and market depth. <br>
                                • You can also track changes in open interest and price movements. <br>
                                • Mobile and desktop-friendly tools are available for ease of access. <br><br>
                                Stay ahead in Nifty trading with live market insights from AUM Securities, designed to support timely decisions.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv4" aria-expanded="false" aria-controls="collapseDeriv4">
                                Is Nifty Futures trading suitable for beginners?
                            </button>
                        </h2>
                        <div id="collapseDeriv4" class="accordion-collapse collapse" aria-labelledby="headingDeriv4" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Many beginners are curious about Nifty trading, but it's important to understand the complexity before starting with Nifty futures today.
                                <br><br>
                                • Futures trading involves leverage, which can amplify gains but also risks. <br>
                                • Beginners should start with educational resources and simulated trading. <br>
                                • Understanding margin requirements and contract specifications is key. <br>
                                • A good broker like AUM Securities provides training and market research to ease the learning curve. <br><br>
                                With proper guidance and research tools from AUM Securities, beginners can gradually build confidence in trading.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv5" aria-expanded="false" aria-controls="collapseDeriv5">
                                How can I open a derivatives trading account for Nifty with AUM Securities?
                            </button>
                        </h2>
                        <div id="collapseDeriv5" class="accordion-collapse collapse" aria-labelledby="headingDeriv5" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Opening a derivatives account to start Nifty trading is hassle-free with AUM Securities.
                                <br><br>
                                • Visit the official AUM Securities website and navigate to the account opening section. <br>
                                • Submit required documents such as PAN, Aadhaar, bank proof, and a photo. <br>
                                • Complete e-KYC. <br>
                                • Once verified, you’ll get access to trade Nifty futures today via their platforms. <br><br>
                                AUM Securities simplifies the onboarding process, giving you access to the Nifty derivatives segment with full support.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv6" aria-expanded="false" aria-controls="collapseDeriv6">
                                What is the trading time for Nifty Futures in India?
                            </button>
                        </h2>
                        <div id="collapseDeriv6" class="accordion-collapse collapse" aria-labelledby="headingDeriv6" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Time plays a crucial role in Nifty trading, especially if you're tracking Nifty futures today for intraday opportunities.
                                <br><br>
                                • NSE trading hours for Nifty Futures are from 9:15 AM to 3:30 PM (Monday to Friday). <br>
                                • Pre-market sessions (9:00 AM–9:15 AM) are for order placement, but futures trading starts at 9:15 AM. <br>
                                • No trading on weekends and public holidays. <br>
                                • Keep an eye on global markets too, as they often influence Nifty movement. <br><br>
                                AUM Securities helps you stay informed about market timings and trends so you can plan your Nifty trading effectively.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv7" aria-expanded="false" aria-controls="collapseDeriv7">
                                Can I trade Nifty futures on mobile?
                            </button>
                        </h2>
                        <div id="collapseDeriv7" class="accordion-collapse collapse" aria-labelledby="headingDeriv7" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Yes, mobile-based Nifty trading is not just possible — it’s highly efficient, especially for tracking Nifty futures today.
                                <br><br>
                                • AUM Securities offers a mobile trading app with a clean, user-friendly interface. <br>
                                • You can check live prices, place trades, and manage positions anytime. <br>
                                • Alerts, watchlists, and charts are integrated for full control. <br>
                                • Ideal for both active traders and investors on the go. <br><br>
                                AUM Securities equips you with mobile tools that are user-friendly, so you never miss a Nifty trading opportunity.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 8 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv8" aria-expanded="false" aria-controls="collapseDeriv8">
                                Do you offer research or tips for Nifty trading?
                            </button>
                        </h2>
                        <div id="collapseDeriv8" class="accordion-collapse collapse" aria-labelledby="headingDeriv8" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Successful Nifty trading relies heavily on market insights. At AUM Securities, traders are supported with reliable information and analysis — especially helpful when navigating Nifty futures today.
                                <br><br>
                                • Access daily and weekly Nifty outlook reports. <br>
                                • Get technical and fundamental research for futures positions. <br>
                                • Stay updated with strategy tips, resistance/support levels, and global cues. <br>
                                • Tailored advice is available for both short-term traders and long-term investors. <br><br>
                                With AUM Securities, you’re not trading alone — their research helps guide your every move in the Nifty trading journey.
                            </div>
                        </div>
                    </div>

                </div> <!-- End Accordion -->

            </div>
         </section>


    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch News
		        const stock_data_container = document.getElementById('stock_data_container');
		        const loader_row = document.getElementById('loader_row');
		        
				/*const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;*/
			
				function fetch_data() 
				{
				    let api_url;
					
					api_url = `https://derivatives.accordwebservices.com/Derivative/GetQuotes?InstName=FUTIDX&Symbol=NIFTY&ExpDate=&OptType=&StkPrice=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					loader_row.style.display = 'table-row';
                    stock_data_container.innerHTML = '';
                    stock_data_container.appendChild(loader_row);
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const stocks = data.Table;
						
						if(stocks.length > 0) 
		                {
							const stocksHTML = stocks.map(stock => {
							    
							    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                
							    //  Open Date
							    const open_date_string = stock.EXPDATE;
                                const open_date = new Date(open_date_string);
                                
                                const open_date_day = open_date.getDate();
                                const open_date_month_index = open_date.getMonth();
                                const open_date_year = open_date.getFullYear();
                                const formatted_expiry_date = `${open_date_day}-${month_names[open_date_month_index]}-${open_date_year}`;
                                
                                var turnover = parseFloat(stock.TurnOver).toFixed(2);
                                
                                return `
    								<tr>
                                        <td>${stock.INSTNAME}</td>
                                        <td>${stock.SYMBOL}</td>
                                        <td>${formatted_expiry_date}</td>
                                        <td>${stock.LTP}</td>
                                        <td>${stock.HIGHPRICE}</td>
                                        <td>${stock.LOWPRICE}</td>
                                        <td>${stock.CLOSEPRICE}</td>
                                        <td>${stock.Turnover}</td>
                                        <td>${stock.TradedQtyCnt}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							/*current_page_element.textContent = page;*/
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="9" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="9" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
				
				/*prev_button.addEventListener('click', function (event) {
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
                });*/
				
				fetch_data();
		});
	</script>
@endsection