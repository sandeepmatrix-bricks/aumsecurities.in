@extends('layouts.app')
@section('title', 'Put-Call Ratio NSE & BSE | Market Sentiment Indicator – AUM Securities')

@section('meta_description', 'Check today’s put-call ratio for NSE and BSE to gauge market sentiment, options positioning and potential reversals. Get accurate derivatives indicators with AUM Securities.')

@section('meta')
    <meta name="description" content="Check today’s put-call ratio for NSE and BSE to gauge market sentiment, options positioning and potential reversals. Get accurate derivatives indicators with AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Put Call Ratio
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Put Call Ratio</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Put Call Ratio (PCR) – Live Options Sentiment for BSE/NSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Monitor the Put Call Ratio (PCR) to gauge market sentiment. This section provides the ratio of put options to call options traded, offering insights into whether the market is leaning towards bearish or bullish sentiments.</p>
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
                    		<div class="col" id="option_section">
                    			<label for="autoSizingInput" class="visually-hidden">Expiry</label>
                    			<select class="form-control" name="expiry_selection" id="expiry_selection">
                    				<option value="" selected="selected">All Expiry</option>
                    				<option value="2024.06.27">27 Jun 2024</option>
                    				<option value="2024.07.25">25 Jul 2024</option>
                    				<option value="2024.08.29">29 Aug 2024</option>
                    			</select>
                    		</div>
                    		<div class="col" id="option_section">
                    			<label for="autoSizingInput" class="visually-hidden">Report Type</label>
                    			<select class="form-control" name="report_type_selection" id="report_type_selection">
                    				<option value="OI" selected="selected">Open Interest</option>
                    				<option value="vol">Volume</option>
                    			</select>
                    		</div>
                    	</form>
                    </div>
                </div>
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Symbol</th>
                                        <th>Expiry Date</th>
                                        <th>Put</th>
                                        <th>Call</th>
                                        <th>Ratio</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="5">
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
		        const expiry_selection = document.getElementById('expiry_selection');
				const report_type_selection = document.getElementById('report_type_selection');
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
		        
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
			        const expiry = expiry_selection.value;
			        const report_type = report_type_selection.value;
					
					let api_url;
					
					api_url = `https://derivatives.accordwebservices.com/Derivative/GetPutCallRatio?Top=&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&ExpDate=${expiry}&ReportType=${report_type}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    const reporting_date_string = stock.ExpDate;
                                const reporting_date = new Date(reporting_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = reporting_date.getDate();
                                const month_index = reporting_date.getMonth();
                                const year = reporting_date.getFullYear();
                                const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                                
							    var ratio = parseFloat(stock.Ratio).toFixed(2);
							    
							    return `
    								<tr>
                                        <td>${stock.Symbol}</td>
                                        <td>${formatted_expiry_date}</td>
                                        <td>${stock.Put}</td>
                                        <td>${stock.Call}</td>
                                        <td>${ratio}</td>
                                    </tr>
                                `;
							    
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="5" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="5" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
				
				expiry_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
    			
    			report_type_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
		});
	</script>
@endsection