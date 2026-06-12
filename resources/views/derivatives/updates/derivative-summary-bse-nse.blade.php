@extends('layouts.app')
@section('title', 'Derivative Market Summary – NSE & BSE Futures & Options | AUM Securities')

@section('meta_description', 'View the daily derivative market summary for NSE and BSE. Access futures and options data, market turnover, and open interest trends in one place.')

@section('meta')
    <meta name="description" content="View the daily derivative market summary for NSE and BSE. Access futures and options data, market turnover, and open interest trends in one place.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        F&O Summary
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>F&O Summary</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">Derivative Market Summary – Futures & Options Overview (NSE/BSE)</h1>
    
    <section class="discription">
        <div class="container">
            <p>Get a comprehensive overview of the derivatives market with our Derivative Summary. This section includes key statistics on trading volumes, open interest, and price changes across various derivative instruments, providing a snapshot of market activity.</p>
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
                                        <th>Instrument Type</th>
                                        <th>Underlying</th>
                                        <th>Expiry Date</th>
                                        <th>Strike Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Opt. Type</th>
                                        <th>LTP(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>OI</th>
                                        <th>Contact Traded(Nos.)</th>
                                        <th>Turnover(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>
                                        <th>Market Lot</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="10">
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
		        const stock_data_container = document.getElementById('stock_data_container');
		        const loader_row = document.getElementById('loader_row');
		        
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
				    let api_url;
					
					api_url = `https://derivatives.accordwebservices.com/Derivative/GetDerivativeSummary?InstName=&Symbol=&ExpDate=&OptType=&StkPrice=&Top=&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
                                
							    //  Expiry Date
							    const open_date_string = stock.ExpDate;
                                const open_date = new Date(open_date_string);
                                
                                const open_date_day = open_date.getDate();
                                const open_date_month_index = open_date.getMonth();
                                const open_date_year = open_date.getFullYear();
                                const formatted_expiry_date = `${open_date_day}-${month_names[open_date_month_index]}-${open_date_year}`;
                                
                                var change_percent = parseFloat(stock.Change).toFixed(2);
                                
                                return `
    								<tr>
                                        <td>${stock.InstName}</td>
                                        <td>${stock.Symbol}</td>
                                        <td>${formatted_expiry_date}</td>
                                        <td>${stock.StrikePrice}</td>
                                        <td>${stock.OptType}</td>
                                        <td>${stock.LTP}</td>
                                        <td>${stock.OI}</td>
                                        <td>${stock.Qty}</td>
                                        <td>${stock.TurnOver}</td>
                                        <td>${stock.mktlot}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="10" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="10" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
		});
	</script>
@endsection