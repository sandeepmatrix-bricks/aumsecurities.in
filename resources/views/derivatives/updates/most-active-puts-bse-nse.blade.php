@extends('layouts.app')
@section('title', 'Most Active Put Options – NSE & BSE Derivatives | AUM Securities')

@section('meta_description', 'Explore the most active put options across NSE and BSE. Track real-time derivative market activity and identify potential hedging or trading opportunities.')

@section('meta')
    <meta name="description" content="Explore the most active put options across NSE and BSE. Track real-time derivative market activity and identify potential hedging or trading opportunities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Most Active Puts
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Most Active Puts</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Most Active Put Options – High-Volume Put Contracts on NSE & BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Track the most actively traded put options in the market. This section highlights put options with the highest trading volumes, providing insights into popular strike prices and potential opportunities for bearish trades.</p>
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
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=OPT&Symbol=${symbol}&ExpDate=&OptType=P&Rtype=vol&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else
					    {
					        var symbol = "";
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=${option}&Symbol=${symbol}&ExpDate=&OptType=P&Rtype=vol&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=FUT&Symbol=${symbol}&ExpDate=&OptType=&Rtype=vol&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					    }
					    else
					    {
					        var symbol = "";
					        
					        api_url = `https://derivatives.accordwebservices.com/Derivative/GetMarketWatch?InstName=${future}&Symbol=${symbol}&ExpDate=&OptType=&Rtype=vol&Top=&PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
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