@extends('layouts.app')
@section('title', 'Daily Top Gainers NSE/BSE – Derivatives & Stock Moves | AUM Securities')

@section('meta_description', 'Find the highest-gaining stocks on India’s NSE & BSE exchanges, compare derivatives activity, and access timely insights for smarter stock trading with AUM Securities.')

@section('meta')
    <meta name="description" content="Find the highest-gaining stocks on India’s NSE & BSE exchanges, compare derivatives activity, and access timely insights for smarter stock trading with AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        NSE BSE Top Gainers
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Top Gainers</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="discription">
        
        <div class="container">
            <h1>
                Top Gainers (Derivatives) – Best Performing F&O Contracts
            </h1><br>
            <p>Track the top-performing contracts in the derivatives market with live updates provided by AUM Securities on NSE and BSE top gainers. This webpage highlights the highest-gaining futures and options, including key insights from the <b>Nifty option chain, Sensex option chain,</b> and <b>overall option chain NSE </b>data.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'most_active_contracts_bse_nse' ? 'active' : '' }}" href="{{ route('most_active_contracts_bse_nse') }}">Most Active Contracts</a></li>
                <li><a class="{{ Route::currentRouteName() == 'all_index_futures_price' ? 'active' : '' }}" href="{{ route('all_index_futures_price') }}">All Index Futures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_top_gainers' ? 'active' : '' }}" href="{{ route('nse_bse_top_gainers') }}">Top Gainers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'top_losers' ? 'active' : '' }}" href="{{ route('top_losers') }}">Top Losers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'top_value' ? 'active' : '' }}" href="{{ route('top_value') }}">Top Value</a></li>
                <li><a class="{{ Route::currentRouteName() == 'top_volume' ? 'active' : '' }}" href="{{ route('top_volume') }}">Top Volume</a></li>
            </ul>
        </div>
    </section>
    
    <section class="discription">
        <div class="container">
            <p>Top NSE gainers are those stocks that witness heavy upward movement in their prices on a given day. These are generally calculated in percentage terms in comparison with the previous day’s close. AUM Securities shares information on top NSE gainers to help understand the market movements better.</p>
        </div>
    </section>
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="options" value="OPT" checked>
                    				<label class="form-check-label" for="options">OPTIONS</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="futures" value="FUT">
                    				<label class="form-check-label" for="futures">FUTURES</label>
                    			</div>
                    		</div>
                    		<div class="col" id="option_section">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="option_selection" id="option_selection">
                    				<option value="OPT" selected="selected">All Options</option>
                    				<option value="OPTSTK">Stock Options</option>
                    				<option value="OPTIDX">Index Options</option>
                    				<option value="NIFTY">NIFTY Options</option>
                    				<option value="BANKNIFTY">BANKNIFTY Options</option>
                    				<option value="NIFTYIT">NIFTYIT Options</option>
                    			</select>
                    		</div>
                    		<div class="col" id="future_section" style="display:none;">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="future_selection" id="future_selection">
                    				<option value="FUT" selected="selected">All Futures</option>
                    				<option value="FUTSTK">Stock Futures</option>
                    				<option value="FUTIDX">Index Futures</option>
                    				<option value="NIFTY">NIFTY Futures</option>
                    				<option value="BANKNIFTY">BANKNIFTY Futures</option>
                    				<option value="NIFTYIT">NIFTYIT Futures</option>
                    			</select>
                    		</div>
                    	</form>
                    </div>
                </div>
                <div class="tabs-content" id="sebi_section">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Instrument Type</th>
                                        <th>Symbol</th>
                                        <th>Expiry Date</th>
                                        <th>Option Type</th>
                                        <th>Today's Change(%)</th>
                                        <th>Volume</th>
                                        <th>Volume(Contract Wise)</th>
                                        <th>Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>
                                        <th>Open Interest</th>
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
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>
        </div>
    </section>
    
    <style>
        .loader 
        {
            border: 16px solid #f3f3f3; /* Light grey */
            border-top: 16px solid #3498db; /* Blue */
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            margin: 20px auto; /* Center the loader */
        }
    
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <!-- F&O Derivatives NSE/BSE Top Gainers Section -->
     <section class="faq-section">
<div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">
            

                <div class="accordion" id="foDerivativesFaqs">

                    <!-- Accordion Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv1" aria-expanded="false" aria-controls="collapseDeriv1">
                                What is F&O derivatives, and how are they used in the Indian stock market?
                            </button>
                        </h2>
                        <div id="collapseDeriv1" class="accordion-collapse collapse" aria-labelledby="headingDeriv1" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Futures and Options (F&O) are financial derivatives that derive their value from an underlying asset like stocks or indices. In India, these instruments are widely used by traders for speculation, hedging, and risk management.
                                <br><br>
                                • Futures contracts obligate the buyer or seller to transact the underlying asset at a predetermined price on a future date.
                                <br>
                                • Options give the buyer the right, but not the obligation, to buy or sell the underlying at a fixed price before expiry.
                                <br>
                                • Traders use F&O to protect their portfolios from market volatility or to profit from expected market movements.
                                <br>
                                • In India, F&O trading is primarily carried out on the NSE and BSE, where highly liquid instruments like Nifty, Bank Nifty, and major stocks are actively traded.
                                <br><br>
                                AUM Securities helps retail and professional traders to access and trade in F&O derivatives seamlessly, backed by real-time data and insights.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv2" aria-expanded="false" aria-controls="collapseDeriv2">
                                How are derivative trading opportunities identified from the option chain?
                            </button>
                        </h2>
                        <div id="collapseDeriv2" class="accordion-collapse collapse" aria-labelledby="headingDeriv2" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                The option chain offers a structured snapshot of market sentiment through strike prices, volumes, and open interest — all crucial for spotting trading opportunities.
                                <br><br>
                                • Look for unusual open interest build-up or sudden spikes in volume at specific strike prices to identify potential breakout or reversal zones.
                                <br>
                                • A high put-call ratio (PCR) may signal bullish sentiment, while a low PCR might indicate bearishness.
                                <br>
                                • Compare the price action of the underlying with option chain trends — divergence can indicate possible trend reversals.
                                • <br>
                                A cluster of open interest at certain strikes can act as support or resistance zones.
                                <br><br>
                                AUM Securities offers detailed option chain tools to help you uncover actionable trading opportunities in real time.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv3" aria-expanded="false" aria-controls="collapseDeriv3">
                                How to use option chain data for intraday trading in derivatives?
                            </button>
                        </h2>
                        <div id="collapseDeriv3" class="accordion-collapse collapse" aria-labelledby="headingDeriv3" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Intraday traders rely on option chain data to make quick, informed decisions during the trading day.
                                <br><br>
                                • Track real-time changes in OI and volume at different strikes to spot evolving momentum.
                                <br>
                                • Use nifty option chain data to watch ATM and near-ATM strikes for fast price movements and volatility spikes.
                                <br>
                                • Rising price with rising OI indicates strength; falling price with rising OI may suggest intraday weakness.
                                <br>
                                • Spot early moves by identifying fast increases in OI or significant shifts in the option chain NSE.
                                <br><br>
                                AUM Securities offers fast, actionable option chain analytics, ideal for intraday F&O traders.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv4" aria-expanded="false" aria-controls="collapseDeriv4">
                                What is the role of option chain analysis in F&O trading strategies?
                            </button>
                        </h2>
                        <div id="collapseDeriv4" class="accordion-collapse collapse" aria-labelledby="headingDeriv4" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Option chain analysis is essential for constructing effective trading strategies in the F&O segment.
                                <br><br>
                                • Helps choose optimal strike prices for buying/selling options based on OI, premiums, and implied volatility (IV).
                                <br>
                                • Critical for designing strategies like straddles, strangles, or spreads using nifty option chain or Option Chain Sensex data.
                                <br>
                                • Assists in tracking sentiment and detecting when reversals or breakouts may occur.
                                <br>
                                • By monitoring changes in the option chain NSE, traders adapt their F&O strategies in real time.
                                <br><br>
                                AUM Securities offers intuitive tools for building and executing F&O trading strategies with real-time option chain insights.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv5" aria-expanded="false" aria-controls="collapseDeriv5">
                                How do open interest (OI) and implied volatility (IV) impact option chain analysis?
                            </button>
                        </h2>
                        <div id="collapseDeriv5" class="accordion-collapse collapse" aria-labelledby="headingDeriv5" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Both open interest (OI) and implied volatility (IV) play a crucial role in interpreting the option chain.
                                <br><br>
                                • OI shows how many contracts are open — high OI = strong participation and possible price zones of interest.
                                <br>
                                • Rising OI with price signals confidence in the trend; falling price with rising OI might indicate a bearish buildup.
                                <br>
                                • IV represents market expectations of volatility — high IV inflates option premiums; low IV reduces them.
                                <br>
                                • Monitoring IV across strikes in the option chain NSE or nifty option chain helps in selecting cost-effective strategies.
                                <br><br>
                                Accessing detailed OI and IV data is easy with AUM Securities, enabling traders to make data-driven derivative decisions.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv6" aria-expanded="false" aria-controls="collapseDeriv6">
                                What tools are available to analyse derivatives, option chains, and top gainer trends?
                            </button>
                        </h2>
                        <div id="collapseDeriv6" class="accordion-collapse collapse" aria-labelledby="headingDeriv6" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                Several digital tools support traders in analysing derivatives, option chains, and market leaders.
                                <br><br>
                                • Option chain tools help filter and sort data by strike, expiry, OI, and IV.
                                <br>
                                • Derivative scanners and top gainer tools help spot high-momentum stocks or indices during the day.
                                <br>
                                • Platforms display real-time data for option chains and option chain Sensex, ideal for strategy planning.
                                <br>
                                • Heatmaps, PCR indicators, and volatility tools provide deeper market insight.
                                <br><br>
                                AUM Securities offers a full suite of tools to monitor derivative activity, top movers and interpret option chains effectively.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingDeriv7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDeriv7" aria-expanded="false" aria-controls="collapseDeriv7">
                                How frequently does the NSE option chain data get updated during market hours?
                            </button>
                        </h2>
                        <div id="collapseDeriv7" class="accordion-collapse collapse" aria-labelledby="headingDeriv7" data-bs-parent="#foDerivativesFaqs">
                            <div class="accordion-body fw-semibold">
                                The option chain NSE is updated throughout the trading day, reflecting current market conditions.
                                <br><br>
                                • The NSE refreshes option chain data approximately every 3–5 minutes during active trading hours.
                                <br>
                                • For nifty option chains and stock options, traders monitor live changes in OI, IV, and premiums.
                                <br>
                                • Rapid changes in the option chain of the Sensex can signal shifts in institutional positioning.
                                <br>
                                • High-frequency traders use platforms like AUM Securities for faster access to live data and analytics.
                                <br><br>
                                With real-time market feeds, AUM Securities ensures you always have updated option chain insights during trading hours.
                            </div>
                        </div>
                    </div>

                </div><!-- End Accordion -->

            </div>
        </div>

</section>

    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch News
		        const options_selection = document.getElementById('options');
				const futures_selection = document.getElementById('futures');
				const option_selection = document.getElementById('option_selection');
				const future_selection = document.getElementById('future_selection');
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
		        
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
				    const options_futures = options_selection.checked ? options_selection.value : futures_selection.value;
				    
    					
					let api_url;
					
					if(options_futures == "OPT")
					{
					    const option = option_selection.value;
					    
					    option_section.style.display = "block";
					    future_section.style.display = "none";
					    
					    if(option == "NIFTY" || option == "BANKNIFTY" || option == "NIFTYIT")
					    {
					        var symbol = option;
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=OPT&Symbol=${symbol}&ExpDate=&OptType=&Rtype=G&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else
					    {
					        var symbol = "";
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=${option}&Symbol=${symbol}&ExpDate=&OptType=&Rtype=G&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					}
					else if(options_futures == "FUT")
					{
					    const future = future_selection.value;
					    
					    future_section.style.display = "block";
					    option_section.style.display = "none";
					    
					    if(future == "NIFTY" || future == "BANKNIFTY" || future == "NIFTYIT")
					    {
					        var symbol = future;
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=FUT&Symbol=${symbol}&ExpDate=&OptType=&Rtype=G&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else
					    {
					        var symbol = "";
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=${future}&Symbol=${symbol}&ExpDate=&OptType=&Rtype=G&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					}
					
					loader_row.style.display = 'table-row';
                    stock_data_container.innerHTML = '';
                    stock_data_container.appendChild(loader_row);
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const stocks = data.Table;
						
						if(stocks.length > 0) 
		                {
							const stocksHTML = stocks.map((stock, index) => {
							    
							    const reporting_date_string = stock.ExpDate;
                                const reporting_date = new Date(reporting_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = reporting_date.getDate();
                                const month_index = reporting_date.getMonth();
                                const year = reporting_date.getFullYear();
                                const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                                
							    var todays_change = parseFloat(stock.FaOchg).toFixed(2);
							    var value = parseFloat(stock.Value).toFixed(2);
							    var net_value = parseFloat(stock.NET_VALUE).toFixed(2);
							    var todays_difference = parseFloat(stock.FaOdiff).toFixed(2);
							    var ltp = parseFloat(stock.LTP).toFixed(2);
							    
							    const row_id = index + 1;
                                const target_id = `row-${row_id}`;
							    
							    return `
    								<tr data-bs-toggle="collapse" data-bs-target="#${target_id}">
                                        <td><i class="fa-solid fa-plus"></i> ${stock.InstName}</td>
                                        <td>${stock.Symbol}</td>
                                        <td>${formatted_expiry_date}</td>
                                        <td>${stock.OptType}</td>
                                        <td>${todays_change}</td>
                                        <td>${stock.Qty}</td>
                                        <td>${stock.QtyCnt}</td>
                                        <td>${value}</td>
                                        <td>${stock.OI}</td>
                                    </tr>
                                    <tr class="collapse accordion-collapse" id="${target_id}" data-bs-parent=".table">
                                        <td> 
                                            <p>Strike Price: ${stock.StrikePrice}</p>
                                            <p>LTP: ${ltp}</p>
                                            <p>Today's Change: ${todays_difference}</p>
                                        </td>
                                    </tr>
                                `;
							    
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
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
				
				fetch_data(1);
				
				options_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
    			
    			futures_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
				
				option_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
    			
    			future_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
		});
	</script>
@endsection